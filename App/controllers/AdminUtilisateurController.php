<?php

/**
 * AdminUtilisateurController - Gestion des utilisateurs (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/EquipeModel.php';
require_once __DIR__ . '/../views/admin/utilisateurs/VueUtilisateurs.php';
require_once __DIR__ . '/../views/admin/utilisateurs/VueUtilisateurEdit.php';

class AdminUtilisateurController extends AdminBaseController
{
    private $userModel;
    private $equipeModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel   = new UserModel();
        $this->equipeModel = new EquipeModel();
    }

    public function utilisateurs()
    {
        $filters = [
            'role'    => $this->get('role'),
            'search'  => $this->get('q'),
            'status'  => $this->get('status'),
            'grade'   => $this->get('grade'),
            'domaine' => $this->get('domaine'),
            'sort'    => $this->get('sort', 'nom_asc')
        ];

        $vue = new VueUtilisateurs([
            'titre'      => 'Gestion des utilisateurs',
            'parametres' => $this->getParametres(),
            'users'      => $this->userModel->getAll($filters),
            'filters'    => $filters,
            'grades'     => $this->userModel->getDistinctValues('grade'),
            'domaines'   => $this->userModel->getDistinctValues('domaine_recherche')
        ]);
        $vue->afficher();
    }

    //Afficher le formulaire de création d'un utilisateur
    public function utilisateurCreate()
    {
        $vue = new VueUtilisateurEdit([
            'titre'      => 'Ajouter un utilisateur',
            'parametres' => $this->getParametres(),
            'equipes'    => $this->equipeModel->getAll(),
            'is_edit'    => false
        ]);
        $vue->afficher();
    }

    //Enregistrer un nouvel utilisateur
    public function utilisateurStore()
    {
        // Vérification doublon email
        if ($this->userModel->getByEmail($this->post('email'))) {
            $this->afficherFormulaireAvecErreur(
                'Ajouter un utilisateur',
                $_POST,
                'Cette adresse email est déjà utilisée par un autre compte.',
                false
            );
            return;
        }

        $data = $this->getUserData();
        $data['password'] = password_hash($this->post('password'), PASSWORD_DEFAULT);

        // Upload photo
        $photo = $this->file('photo');
        if ($photo && $photo['error'] === UPLOAD_ERR_OK) {
            $photoPath = $this->uploadUserPhoto($photo);
            if ($photoPath) {
                $data['url_photo'] = $photoPath;
            }
        }

        $this->userModel->create($data);
        $this->redirect('/admin/utilisateurs');
    }

    //Afficher le formulaire d'édition d'un utilisateur
    public function utilisateurEdit($id)
    {
        $user = $this->userModel->getById($id);
        if (!$user) {
            $this->redirect('/admin/utilisateurs');
        }

        $vue = new VueUtilisateurEdit([
            'titre'      => 'Modifier un utilisateur',
            'parametres' => $this->getParametres(),
            'user'       => $user,
            'equipes'    => $this->equipeModel->getAll(),
            'is_edit'    => true
        ]);
        $vue->afficher();
    }

    //Mettre à jour un utilisateur existant
    public function utilisateurUpdate($id)
    {
        // Vérification doublon email
        $existingUser = $this->userModel->getByEmail($this->post('email'));
        if ($existingUser && $existingUser['id'] != $id) {
            $currentUser = $this->userModel->getById($id);
            $user = array_merge($currentUser, $_POST);
            $this->afficherFormulaireAvecErreur(
                'Modifier un utilisateur',
                $user,
                'Cette adresse email est déjà utilisée par un autre compte.',
                true
            );
            return;
        }

        $data = $this->getUserData();

        // Mot de passe (optionnel en édition)
        $password = $this->post('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Upload photo
        $photo = $this->file('photo');
        if ($photo && $photo['error'] === UPLOAD_ERR_OK) {
            $photoPath = $this->uploadUserPhoto($photo);
            if ($photoPath) {
                $data['url_photo'] = $photoPath;
            }
        }

        $this->userModel->update($id, $data);
        $this->redirect('/admin/utilisateurs');
    }

    public function utilisateurDelete($id)
    {
        // Empêcher auto-suppression
        if ($id == $this->getUserId()) {
            $this->redirect('/admin/utilisateurs');
        }

        $this->userModel->delete($id);
        $this->redirect('/admin/utilisateurs');
    }

    public function utilisateurToggleStatus($id)
    {
        // Empêcher auto-suspension
        if ($id == $this->getUserId()) {
            $this->redirect('/admin/utilisateurs');
        }

        $user = $this->userModel->getById($id);
        if ($user) {
            $newStatus = ($user['status'] === 'ACTIVE') ? 'SUSPENDED' : 'ACTIVE';
            $this->userModel->update($id, ['status' => $newStatus]);
        }
        $this->redirect('/admin/utilisateurs');
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Récupère les données utilisateur depuis POST
     */
    private function getUserData(): array
    {
        return [
            'username'           => $this->post('username'),
            'email'              => $this->post('email'),
            'nom'                => $this->post('nom'),
            'prenom'             => $this->post('prenom'),
            'role'               => $this->post('role'),
            'status'             => $this->post('status', 'ACTIVE'),
            'grade'              => $this->post('grade') ?: null,
            'domaine_recherche'  => $this->post('domaine_recherche') ?: null,
            'equipe_id'          => $this->post('equipe_id') ?: null,
            'poste_organigramme' => $this->post('poste_organigramme') ?: null
        ];
    }

    /**
     * Upload photo utilisateur
     */
    private function uploadUserPhoto(array $file): ?string
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $result = $this->handleUpload($file, 'photos', $allowedTypes, 2097152);
        return $result['success'] ? $result['path'] : null;
    }

    /**
     * Affiche le formulaire avec erreur
     */
    private function afficherFormulaireAvecErreur(string $titre, array $user, string $error, bool $isEdit)
    {
        $vue = new VueUtilisateurEdit([
            'titre'      => $titre,
            'parametres' => $this->getParametres(),
            'user'       => $user,
            'equipes'    => $this->equipeModel->getAll(),
            'error'      => $error,
            'is_edit'    => $isEdit
        ]);
        $vue->afficher();
    }
}
