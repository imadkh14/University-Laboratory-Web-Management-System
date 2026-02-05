<?php

/**
 * AdminEquipeController - Gestion des équipes (admin)
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/EquipeModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../views/admin/equipes/VueEquipes.php';
require_once __DIR__ . '/../views/admin/equipes/VueEquipeCreate.php';
require_once __DIR__ . '/../views/admin/equipes/VueEquipeEdit.php';

class AdminEquipeController extends AdminBaseController
{
    private $equipeModel;
    private $userModel;
    private $resModel;

    public function __construct()
    {
        parent::__construct();
        $this->equipeModel = new EquipeModel();
        $this->userModel   = new UserModel();
        $this->resModel    = new ReservationModel();
    }

    public function equipes()
    {
        $search = $this->get('q', '');
        $sort   = $this->get('sort', 'recent');

        $allEquipes = $this->equipeModel->getAll();
        $equipesFiltrees = [];

        foreach ($allEquipes as $equipe) {
            $stats = $this->equipeModel->getStatistiques($equipe['id']);
            $equipe['nb_publications'] = $stats['nb_publications'] ?? 0;

            if ($search !== '' && stripos($equipe['nom'], $search) === false) {
                continue;
            }

            $equipesFiltrees[] = $equipe;
        }

        usort($equipesFiltrees, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'nom_asc':
                    return strcasecmp($a['nom'], $b['nom']);
                case 'nom_desc':
                    return strcasecmp($b['nom'], $a['nom']);
                default:
                    return strtotime($b['date_creation']) - strtotime($a['date_creation']);
            }
        });

        $vue = new VueEquipes([
            'titre'      => 'Gestion des Équipes',
            'parametres' => $this->getParametres(),
            'equipes'    => $equipesFiltrees,
            'search'     => $search,
            'sort'       => $sort,
            'user'       => $this->getAdminData()
        ]);
        $vue->afficher();
    }

    public function equipeDelete($id)
    {
        $this->equipeModel->delete($id);
        $this->redirect('/admin/equipes');
    }

    public function equipeCreate()
    {
        $allUsers = $this->userModel->getAll();
        $usersSansEquipe = array_values(array_filter($allUsers, fn($u) => empty($u['equipe_id'])));

        $vue = new VueEquipeCreate([
            'titre'      => 'Créer une équipe',
            'users'      => $usersSansEquipe,
            'parametres' => $this->getParametres(),
            'user'       => $_SESSION
        ]);
        $vue->afficher();
    }

    public function equipeStore()
    {
        if (!$this->post('nom')) {
            $this->errorRedirect('/admin/equipes/create', 'Le nom de l\'équipe est obligatoire.');
        }

        $data = [
            'nom'           => $this->post('nom'),
            'description'   => $this->post('description', ''),
            'date_creation' => $this->post('date_creation', date('Y-m-d')),
            'chef_id'       => $this->post('chef_id') ?: null
        ];

        $id = $this->equipeModel->create($data);
        $this->successRedirect("/admin/equipes/$id/edit", 'Équipe créée avec succès ! Vous pouvez maintenant ajouter des membres.');
    }

    public function equipeEdit($id)
    {
        $equipe = $this->equipeModel->getById($id);
        if (!$equipe) {
            $this->redirect('/admin/equipes');
        }

        // Traitement des actions POST
        if ($this->isPost()) {
            $message = $this->traiterEditionEquipe($id, $equipe);
            if ($message) {
                $this->successRedirect("/admin/equipes/$id/edit", $message);
            }
        }

        // Préparation des données
        $allUsers = $this->userModel->getAll();
        $usersSansEquipe = array_values(array_filter($allUsers, fn($u) => empty($u['equipe_id'])));
        $membres = $this->equipeModel->getMembres($id);
        $chefsPotentiels = array_merge($membres, $usersSansEquipe);

        $vue = new VueEquipeEdit([
            'titre'             => 'Modifier l\'équipe ' . $equipe['nom'],
            'equipe'            => $equipe,
            'users_dispo'       => $chefsPotentiels,
            'membres'           => $membres,
            'users_sans_equipe' => $usersSansEquipe,
            'pubs_liees'        => $this->equipeModel->getPublications($id),
            'reservations'      => $this->resModel->getByEquipeId($id),
            'parametres'        => $this->getParametres(),
            'user'              => $_SESSION
        ]);
        $vue->afficher();
    }

    private function traiterEditionEquipe($id, $equipe)
    {
        // Mise à jour des infos
        if (isset($_POST['update_infos'])) {
            $data = [
                'nom'         => $this->post('nom'),
                'description' => $this->post('description'),
                'chef_id'     => $this->post('chef_id') ?: null
            ];
            $this->equipeModel->update($id, $data);
            $this->successRedirect('/admin/equipes', 'Équipe mise à jour !');
        }

        // Gestion des membres
        if (isset($_POST['action_membre'])) {
            $membreId = $this->post('membre_id');
            $action   = $this->post('action_membre');

            if ($action === 'add' && $membreId) {
                $this->userModel->update($membreId, ['equipe_id' => $id]);
                return 'Membre ajouté à l\'équipe.';
            }
            if ($action === 'remove' && $membreId) {
                $this->userModel->update($membreId, ['equipe_id' => null]);
                return 'Membre retiré de l\'équipe.';
            }
        }

        return null;
    }
}
