<?php

/**
 * AdminController - Tableau de bord administration
 */

require_once __DIR__ . '/AdminBaseController.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/ProjetModel.php';
require_once __DIR__ . '/../models/PublicationModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../views/admin/VueAdminAccueil.php';

class AdminController extends AdminBaseController
{
    private $userModel;
    private $projetModel;
    private $pubModel;
    private $resModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel   = new UserModel();
        $this->projetModel = new ProjetModel();
        $this->pubModel    = new PublicationModel();
        $this->resModel    = new ReservationModel();
    }

    /**
     * Affiche le tableau de bord admin avec statistiques
     */
    public function index()
    {
        $stats = [
            'membres_actifs'   => $this->userModel->countAll(),
            'projets_en_cours' => $this->projetModel->countByStatut('en_cours'),
            'pubs_attente'     => $this->pubModel->countByStatut('soumis'),
            'res_conflits'     => $this->resModel->countByStatut('en_attente')
        ];

        $vue = new VueAdminAccueil([
            'titre'      => 'Administration - Tableau de bord',
            'parametres' => $this->getParametres(),
            'user'       => $this->getAdminData(),
            'stats'      => $stats
        ]);
        $vue->afficher();
    }
}
