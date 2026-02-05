<?php

/**
 * AuthController - Contrôleur d'authentification et profil utilisateur
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/DocumentModel.php';
require_once __DIR__ . '/../models/PublicationModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../views/auth/VueLogin.php';
require_once __DIR__ . '/../views/auth/VueDashboard.php';
require_once __DIR__ . '/../views/auth/VueProfilEdit.php';

class AuthController extends BaseController
{
    private $userModel;
    private $docModel;
    private $pubModel;
    private $resModel;

    public function __construct()
    {
        parent::__construct();

        $this->userModel = new UserModel();
        $this->docModel  = new DocumentModel();
        $this->pubModel  = new PublicationModel();
        $this->resModel  = new ReservationModel();
    }

    // =========================================================================
    // AUTHENTIFICATION
    // =========================================================================

    /**
     * Affiche le formulaire de connexion
     */
    public function login()
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
        }

        $vue = new VueLogin([
            'titre'      => 'Connexion',
            'parametres' => $this->getParametres()
        ]);
        $vue->afficher();
    }

    /**
     * Traite la tentative d'authentification
     */
    public function authenticate()
    {
        $username = $this->post('username', '');
        $password = $this->post('password', '');

        $user = $this->userModel->getByUsername($username);

        if ($user) {
            // Vérifier le statut du compte
            if (isset($user['status']) && $user['status'] === 'SUSPENDED') {
                $this->afficherErreurLogin(
                    'Votre compte a été suspendu. Veuillez contacter l\'administrateur.',
                    $username
                );
                return;
            }

            // Vérifier le mot de passe
            $authenticatedUser = $this->userModel->authenticate($username, $password);

            if ($authenticatedUser) {
                $this->createSession($authenticatedUser);
                $this->redirect('/dashboard');
            }
        }

        $this->afficherErreurLogin('Identifiant ou mot de passe incorrect.', $username);
    }

    /**
     * Déconnexion
     */
    public function logout()
    {
        $this->destroySession();
        $this->redirect('/login');
    }

    // =========================================================================
    // TABLEAU DE BORD
    // =========================================================================

    /**
     * Affiche le tableau de bord de l'utilisateur
     */
    public function dashboard()
    {
        $this->requireAuth();
        $userId = $this->getUserId();

        $data = [
            'titre'        => 'Mon Tableau de Bord',
            'user'         => $this->userModel->getById($userId),
            'stats'        => $this->userModel->getStatistiques($userId),
            'projets'      => $this->userModel->getProjets($userId),
            'publications' => $this->pubModel->getAll(['auteur_id' => $userId]),
            'reservations' => $this->resModel->getHistoriqueUtilisateur($userId),
            'documents'    => $this->docModel->getByUserId($userId),
            'parametres'   => $this->getParametres()
        ];

        $vue = new VueDashboard($data);
        $vue->afficher();
    }

    // =========================================================================
    // ÉDITION DE PROFIL
    // =========================================================================

    /**
     * Affiche et traite le formulaire d'édition de profil
     */
    public function editProfil()
    {
        $this->requireAuth();
        $userId = $this->getUserId();

        $message = null;
        $messageType = null;

        if ($this->isPost()) {
            // Mise à jour des infos utilisateur
            if ($this->handleProfileUpdate($userId)) {
                $message = "Profil mis à jour.";
                $messageType = "success";
            }

            // Upload de document
            $uploadResult = $this->handleDocumentUpload($userId);
            if ($uploadResult['success']) {
                $message .= " Document ajouté avec succès.";
                $messageType = "success";
            } elseif ($uploadResult['error']) {
                $message = $uploadResult['error'];
                $messageType = "error";
            }
        }

        $vue = new VueProfilEdit([
            'titre'       => 'Modifier mon profil',
            'user'        => $this->userModel->getById($userId),
            'documents'   => $this->docModel->getByUserId($userId),
            'message'     => $message,
            'messageType' => $messageType,
            'parametres'  => $this->getParametres()
        ]);
        $vue->afficher();
    }

    // =========================================================================
    // GESTION DOCUMENTS
    // =========================================================================

    /**
     * Supprime un document de l'utilisateur
     */
    public function deleteDocument()
    {
        $this->requireAuth();

        if ($this->isPost()) {
            $docId = $this->post('doc_id');
            if ($docId) {
                $this->performDocumentDeletion($docId);
            }
        }

        $this->redirect('/dashboard');
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Affiche la page de login avec une erreur
     */
    private function afficherErreurLogin(string $error, string $username)
    {
        $vue = new VueLogin([
            'titre'        => 'Connexion',
            'error'        => $error,
            'old_username' => $username,
            'parametres'   => $this->getParametres()
        ]);
        $vue->afficher();
    }

    /**
     * Gère la mise à jour des infos du profil
     */
    private function handleProfileUpdate($userId): bool
    {
        $dataUser = [
            'email'             => $this->post('email'),
            'biographie'        => $this->post('biographie'),
            'domaine_recherche' => $this->post('domaine')
        ];

        // Gestion de la photo
        $photo = $this->file('photo');
        if ($photo && !empty($photo['name'])) {
            $photoPath = $this->uploadPhoto($photo);
            if ($photoPath) {
                $dataUser['url_photo'] = $photoPath;
                $_SESSION['user_photo'] = $photoPath;
            }
        }

        return (bool) $this->userModel->update($userId, $dataUser);
    }

    /**
     * Upload de la photo de profil
     */
    private function uploadPhoto(array $file): ?string
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $result = $this->handleUpload($file, 'photos', $allowedTypes, 2097152);

        return $result['success'] ? $result['path'] : null;
    }

    /**
     * Gère l'ajout d'un document
     */
    private function handleDocumentUpload($userId): array
    {
        $result = ['success' => false, 'error' => null];

        $file = $this->file('document');
        if (!$file || empty($file['name'])) {
            return $result;
        }

        $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'image/jpeg',
            'image/png'
        ];

        $uploadResult = $this->handleUpload($file, 'docs', $allowedMimes, 10485760); // 10MB

        if (!$uploadResult['success']) {
            $result['error'] = $uploadResult['error'] ?? "Erreur lors de l'upload.";
            return $result;
        }

        $docData = [
            'utilisateur_id' => $userId,
            'titre'          => $this->post('titre_doc', 'Document sans titre'),
            'type'           => $this->post('type_doc', 'autre'),
            'url_fichier'    => $uploadResult['path']
        ];

        if ($this->docModel->create($docData)) {
            $result['success'] = true;
        }

        return $result;
    }

    /**
     * Supprime physiquement et logiquement un document
     */
    private function performDocumentDeletion($docId)
    {
        $doc = $this->docModel->getById($docId);

        // Vérification de propriété
        if ($doc && $doc['utilisateur_id'] == $this->getUserId()) {
            // Suppression du fichier
            if (!empty($doc['url_fichier'])) {
                $this->deleteUpload($doc['url_fichier']);
            }
            // Suppression en BDD
            $this->docModel->delete($docId);
        }
    }
}
