<?php

/**
 * MembreController - Contrôleur des membres (côté public)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PublicationModel.php';
require_once __DIR__ . '/../models/DocumentModel.php';
require_once __DIR__ . '/../views/membres/VueMembres.php';
require_once __DIR__ . '/../views/membres/VueMembreDetail.php';

class MembreController extends BaseController
{
    private $userModel;
    private $pubModel;
    private $docModel;

    public function __construct()
    {
        parent::__construct();

        $this->userModel = new UserModel();
        $this->pubModel  = new PublicationModel();
        $this->docModel  = new DocumentModel();
    }

    // =========================================================================
    // ACTIONS PUBLIQUES
    // =========================================================================

    /**
     * Affiche la liste des membres avec filtres et tri.
     */
    public function liste()
    {
        $filters = $this->getFiltresRequete();
        $sort    = $this->getTriRequete();

        $membres = $this->userModel->getAll($filters);
        $this->trierMembres($membres, $sort);

        $data = [
            'titre'      => 'Membres du Laboratoire',
            'membres'    => $membres,
            'filters'    => $filters,
            'sort'       => $sort,
            'parametres' => $this->getParametres()
        ];

        $vue = new VueMembres($data);
        $vue->afficher();
    }

    /**
     * Affiche le profil détaillé d'un membre.
     */
    public function profil($id)
    {
        $membre = $this->userModel->getById($id);

        if (!$membre) {
            $this->redirect('/membres');
        }

        // Récupération des données enrichies
        $stats        = $this->userModel->getStatistiques($id);
        $publications = $this->getPublicationsMembre($id);
        $documents    = $this->docModel->getByUserId($id);

        $data = [
            'titre'        => $membre['prenom'] . ' ' . $membre['nom'],
            'membre'       => $membre,
            'stats'        => $stats,
            'publications' => $publications,
            'documents'    => $documents,
            'parametres'   => $this->getParametres()
        ];

        $vue = new VueMembreDetail($data);
        $vue->afficher();
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    private function getFiltresRequete(): array
    {
        return [
            'role'      => $this->get('role'),
            'equipe_id' => $this->get('equipe_id'),
            'search'    => $this->get('q')
        ];
    }

    private function getTriRequete(): string
    {
        return $this->get('sort', 'nom_asc');
    }

    /**
     * Récupère les publications d'un auteur avec co-auteurs
     */
    private function getPublicationsMembre($auteurId): array
    {
        $publications = $this->pubModel->getAll(['auteur_id' => $auteurId]);

        foreach ($publications as &$pub) {
            $pub['auteurs'] = $this->pubModel->getAuteurs($pub['id']);
        }

        return $publications;
    }

    private function trierMembres(array &$membres, string $sort): void
    {
        usort($membres, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'nom_asc':
                    return strcasecmp($a['nom'], $b['nom']);
                case 'nom_desc':
                    return strcasecmp($b['nom'], $a['nom']);
                default:
                    return strcasecmp($a['nom'], $b['nom']);
            }
        });
    }
}
