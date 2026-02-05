<?php

/**
 * OpportuniteController - Contrôleur des opportunités (côté public)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/OpportuniteModel.php';
require_once __DIR__ . '/../views/opportunites/VueOpportunites.php';

class OpportuniteController extends BaseController
{
    private OpportuniteModel $opportuniteModel;

    public function __construct()
    {
        parent::__construct();
        $this->opportuniteModel = new OpportuniteModel();
    }

    /**
     * Liste des opportunités
     */
    public function index()
    {
        // Récupération des filtres
        $filters = [
            'search' => $this->get('q', ''),
            'type'   => $this->get('type', ''),
            'statut' => $this->get('statut', 'actives')
        ];

        // Application du filtre statut
        if ($filters['statut'] === 'actives') {
            $filters['actives'] = true;
        } elseif ($filters['statut'] === 'expirees') {
            $filters['expirees'] = true;
        }

        $sort = $this->get('sort', 'date_desc');

        // Récupération des opportunités
        $opportunites = $this->opportuniteModel->getAll($filters);

        // Tri des résultats
        usort($opportunites, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'date_asc':
                    return strtotime($a['date_publication'] ?? '0') - strtotime($b['date_publication'] ?? '0');
                case 'limite_asc':
                    $limiteA = $a['date_limite'] ? strtotime($a['date_limite']) : PHP_INT_MAX;
                    $limiteB = $b['date_limite'] ? strtotime($b['date_limite']) : PHP_INT_MAX;
                    return $limiteA - $limiteB;
                case 'limite_desc':
                    $limiteA = $a['date_limite'] ? strtotime($a['date_limite']) : 0;
                    $limiteB = $b['date_limite'] ? strtotime($b['date_limite']) : 0;
                    return $limiteB - $limiteA;
                case 'date_desc':
                default:
                    return strtotime($b['date_publication'] ?? '0') - strtotime($a['date_publication'] ?? '0');
            }
        });

        // Statistiques par type
        $stats = $this->opportuniteModel->getStatistiquesParType();

        $data = [
            'titre'        => 'Opportunités',
            'opportunites' => $opportunites,
            'filters'      => $filters,
            'sort'         => $sort,
            'stats'        => $stats,
            'parametres'   => $this->getParametres()
        ];

        $vue = new VueOpportunites($data);
        $vue->afficher();
    }
}
