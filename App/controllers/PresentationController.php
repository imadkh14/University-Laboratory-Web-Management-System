<?php

/**
 * PresentationController - Contrôleur de la page Présentation du laboratoire
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ProjetModel.php';
require_once __DIR__ . '/../models/EquipeModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../views/home/VuePresentation.php';

class PresentationController extends BaseController
{
    private $projetModel;
    private $equipeModel;
    private $userModel;

    public function __construct()
    {
        parent::__construct();

        $this->projetModel = new ProjetModel();
        $this->equipeModel = new EquipeModel();
        $this->userModel   = new UserModel();
    }

    // =========================================================================
    // ACTIONS PUBLIQUES
    // =========================================================================

    /**
     * Affiche la page de présentation (Labo, Organigramme, Équipes)
     */
    public function index()
    {
        $data = [
            'titre'        => 'Notre Laboratoire',
            'parametres'   => $this->getParametres(),
            'organigramme' => $this->userModel->getOrganigramme(),
            'equipes'      => $this->getEquipesCompletes(),
            'themes'       => $this->projetModel->getThemes()
        ];

        $vue = new VuePresentation($data);
        $vue->afficher();
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Récupère la liste des équipes et injecte le Chef et les Membres pour chacune.
     */
    private function getEquipesCompletes(): array
    {
        $equipes = $this->equipeModel->getAll();

        foreach ($equipes as &$eq) {
            $eq['chef']    = $this->userModel->getById($eq['chef_id']);
            $eq['membres'] = $this->userModel->getByEquipe($eq['id']);
        }
        unset($eq);

        return $equipes;
    }
}
