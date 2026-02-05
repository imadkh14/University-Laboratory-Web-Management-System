<?php

/**
 * ActualiteController - Contrôleur des actualités (côté public)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ActualiteModel.php';
require_once __DIR__ . '/../views/home/VueActualites.php';
require_once __DIR__ . '/../views/home/VueActualiteDetail.php';

class ActualiteController extends BaseController
{
    private $actuModel;

    public function __construct()
    {
        parent::__construct();
        $this->actuModel = new ActualiteModel();
    }

    // =========================================================================
    // ACTIONS PUBLIQUES
    // =========================================================================

    /**
     * Affiche la liste des actualités (filtrée et triée)
     */
    public function liste()
    {
        $filters = $this->getFiltresRequete();
        $sort = $this->getTriRequete();

        $actualites = $this->getActualitesTraitees($filters, $sort);
        $typesStats = $this->actuModel->getStatistiquesParType();

        $data = [
            'titre'      => 'Toutes les Actualités',
            'actualites' => $actualites,
            'filters'    => $filters,
            'sort'       => $sort,
            'types'      => $typesStats,
            'parametres' => $this->getParametres()
        ];

        $vue = new VueActualites($data);
        $vue->afficher();
    }

    /**
     * Affiche le détail d'une actualité
     */
    public function detail($id)
    {
        $actualite = $this->actuModel->getById($id);

        if (!$actualite) {
            $this->redirect('/actualites');
        }

        $data = [
            'titre'      => $actualite['titre'],
            'actualite'  => $actualite,
            'parametres' => $this->getParametres()
        ];

        $vue = new VueActualiteDetail($data);
        $vue->afficher();
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Orchestre la récupération, le tri et la préparation des actualités
     */
    private function getActualitesTraitees(array $filters, string $sort): array
    {
        $actualites = $this->actuModel->getAll($filters);
        $this->trierActualites($actualites, $sort);
        return $this->preparerActualites($actualites);
    }

    /**
     * Récupère les filtres depuis l'URL
     */
    private function getFiltresRequete(): array
    {
        return [
            'type'   => $this->get('type'),
            'search' => $this->get('q')
        ];
    }

    /**
     * Récupère le paramètre de tri depuis l'URL
     */
    private function getTriRequete(): string
    {
        return $this->get('sort', 'date_desc');
    }

    /**
     * Transforme les données brutes en données prêtes pour la vue
     */
    private function preparerActualites(array $actualites): array
    {
        $result = [];

        foreach ($actualites as $actu) {
            $desc = $actu['description'] ?? '';
            if (empty($desc) && !empty($actu['contenu'])) {
                $desc = substr(strip_tags($actu['contenu']), 0, 150) . '...';
            }

            $result[] = [
                'id'                 => $actu['id'],
                'titre'              => $actu['titre'],
                'description_courte' => $desc,
                'type'               => $actu['type'],
                'url_image'          => $actu['url_image'],
                'date'               => $actu['cree_le']
            ];
        }

        return $result;
    }

    /**
     * Trie le tableau d'actualités par référence
     */
    private function trierActualites(array &$actus, string $sort): void
    {
        usort($actus, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'date_asc':
                    return strtotime($a['cree_le']) - strtotime($b['cree_le']);
                case 'titre_asc':
                    return strcasecmp($a['titre'], $b['titre']);
                case 'titre_desc':
                    return strcasecmp($b['titre'], $a['titre']);
                default: // date_desc
                    return strtotime($b['cree_le']) - strtotime($a['cree_le']);
            }
        });
    }
}
