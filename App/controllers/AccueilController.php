<?php

/**
 * AccueilController - Contrôleur de la page d'accueil publique
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ActualiteModel.php';
require_once __DIR__ . '/../models/EvenementModel.php';
require_once __DIR__ . '/../models/PartenaireModel.php';
require_once __DIR__ . '/../views/home/VueAccueil.php';

class AccueilController extends BaseController
{
    private $actualiteModel;
    private $evenementModel;
    private $partenaireModel;

    public function __construct()
    {
        parent::__construct();

        $this->actualiteModel = new ActualiteModel();
        $this->evenementModel = new EvenementModel();
        $this->partenaireModel = new PartenaireModel();
    }

    /**
     * Affiche la page d'accueil
     */
    public function index()
    {
        $evenementsData = $this->getEvenementsAvenir();

        $data = [
            'titre' => 'Accueil - ' . ($this->getParametre('nom_laboratoire') ?? 'Laboratoire TDW'),
            'actualites_diaporama' => $this->getActualitesDiaporama(),
            'evenements_avenir' => $evenementsData['evenements'],
            'page_evenements' => $evenementsData['page'],
            'total_evenements' => $evenementsData['total'],
            'actualites_recentes' => $this->getActualitesRecentes(),
            'partenaires' => $this->getPartenaires(),
            'parametres' => $this->getParametres()
        ];

        $vue = new VueAccueil($data);
        $vue->afficher();
    }

    // ========================
    // MÉTHODES PRIVÉES
    // ========================

    /**
     * Actualités pour le diaporama
     */
    private function getActualitesDiaporama(): array
    {
        $actualites = $this->actualiteModel->getDiaporama();
        return $this->preparerActualites($actualites);
    }

    /**
     * Actualités récentes
     */
    private function getActualitesRecentes(): array
    {
        $actualites = $this->actualiteModel->getRecentes(3);
        return $this->preparerActualites($actualites);
    }

    /**
     * Événements à venir avec pagination
     */
    private function getEvenementsAvenir(int $limit = 3): array
    {
        $page = (int)$this->get('page', 1);
        if ($page < 1) $page = 1;

        $totalEvenements = $this->evenementModel->countEvenementsAvenir();
        $totalPages = (int)ceil($totalEvenements / $limit);

        if ($page > $totalPages && $totalPages > 0) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * $limit;

        $evenements = $this->evenementModel->getEvenementsAvenirPagines($limit, $offset);
        $evenementsPreparés = $this->preparerEvenements($evenements);

        return [
            'evenements' => $evenementsPreparés,
            'page' => $page,
            'total' => $totalEvenements
        ];
    }

    /**
     * Liste des partenaires
     */
    private function getPartenaires(): array
    {
        $partenaires = $this->partenaireModel->getAll();
        return $this->preparerPartenaires($partenaires);
    }

    // ========================
    // TRANSFORMATION DES DONNÉES
    // ========================

    private function preparerActualites(array $actualites): array
    {
        $result = [];
        foreach ($actualites as $actu) {
            $result[] = [
                'id' => $actu['id'],
                'titre' => $actu['titre'],
                'description_courte' => $actu['description'] ?? '',
                'contenu' => $actu['contenu'] ?? '',
                'type' => $actu['type'],
                'url_image' => $actu['url_image'],
                'date' => date('d/m/Y', strtotime($actu['cree_le'] ?? 'now'))
            ];
        }
        return $result;
    }

    private function preparerEvenements(array $evenements): array
    {
        $result = [];
        foreach ($evenements as $evt) {
            $result[] = [
                'id' => $evt['id'],
                'titre' => $evt['titre'],
                'description' => $evt['description'] ?? '',
                'contenu' => $evt['contenu'],
                'type' => $evt['type'],
                'nb_inscrits' => $evt['nb_inscrits'] ?? 0, 
                'est_public' => $evt['est_public'] ?? 1,   
                'date_evenement' => $evt['date_evenement']
            ];
        }
        return $result;
    }

    private function preparerPartenaires(array $partenaires): array
    {
        $result = [];
        foreach ($partenaires as $part) {
            $result[] = [
                'id' => $part['id'],
                'nom' => $part['nom'],
                'type' => $part['type'],
                'url_logo' => $part['url_logo'],
            ];
        }
        return $result;
    }
}
