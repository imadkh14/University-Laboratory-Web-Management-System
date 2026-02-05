<?php

/**
 * EvenementController - Contrôleur des événements (côté public)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/EvenementModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../views/evenements/VueEvenements.php';
require_once __DIR__ . '/../views/evenements/VueEvenementDetail.php';

class EvenementController extends BaseController
{
    private EvenementModel $evenementModel;
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();

        $this->evenementModel = new EvenementModel();
        $this->userModel = new UserModel();
    }

    /**
     * Liste des événements (publics pour visiteurs, tous pour membres)
     */
    public function index()
    {
        $userConnecte = $this->getUtilisateurConnecte();

        // Récupération des filtres
        $filters = [
            'search' => $this->get('q', ''),
            'type' => $this->get('type', ''),
            'periode' => $this->get('periode', 'futur'),
        ];

        // Si non connecté, on filtre uniquement les événements publics
        if (!$userConnecte) {
            $filters['est_public'] = true;
        }

        // Application des filtres de période
        if ($filters['periode'] === 'futur') {
            $filters['futur'] = true;
        } elseif ($filters['periode'] === 'passe') {
            $filters['passe'] = true;
        }

        $sort = $this->get('sort', 'date_asc');

        // Récupération et tri des événements
        $evenements = $this->evenementModel->getAll($filters);

        usort($evenements, function ($a, $b) use ($sort) {
            switch ($sort) {
                case 'date_desc':
                    return strtotime($b['date_evenement']) - strtotime($a['date_evenement']);
                case 'date_asc':
                default:
                    return strtotime($a['date_evenement']) - strtotime($b['date_evenement']);
            }
        });

        $statsParType = $this->evenementModel->getStatistiquesParType();

        $data = [
            'titre' => 'Événements scientifiques',
            'evenements' => $evenements,
            'filters' => $filters,
            'sort' => $sort,
            'stats' => $statsParType,
            'user_connecte' => $userConnecte,
            'parametres' => $this->getParametres()
        ];

        $vue = new VueEvenements($data);
        $vue->afficher();
    }

    /**
     * Détail d'un événement
     */
    public function show($id)
    {
        $evenement = $this->evenementModel->getById($id);
        $userConnecte = $this->getUtilisateurConnecte();

        if (!$evenement) {
            $this->redirect('/evenements');
        }

        // Si l'événement est privé et l'utilisateur n'est pas connecté
        if (!$evenement['est_public'] && !$userConnecte) {
            $this->setFlash('warning', 'Cet événement est réservé aux membres. Veuillez vous connecter.');
            $this->redirect('/login');
        }

        // Récupérer les inscrits
        $inscrits = $this->evenementModel->getInscrits($id);

        // Vérifier si l'utilisateur connecté est inscrit
        $estInscrit = false;
        if ($userConnecte) {
            $estInscrit = $this->evenementModel->estInscrit($id, $userConnecte['id']);
        }

        // Événements similaires
        $filtresSimilaires = [
            'type' => $evenement['type'],
            'futur' => true,
        ];
        if (!$userConnecte) {
            $filtresSimilaires['est_public'] = true;
        }
        $evenementsSimilaires = $this->evenementModel->getAll($filtresSimilaires);
        $evenementsSimilaires = array_filter($evenementsSimilaires, fn($e) => $e['id'] != $id);
        $evenementsSimilaires = array_slice($evenementsSimilaires, 0, 3);

        $flash = $this->getAllFlash();

        $data = [
            'titre' => $evenement['titre'] . ' - Événement',
            'evenement' => $evenement,
            'inscrits' => $inscrits,
            'nb_inscrits' => count($inscrits),
            'est_inscrit' => $estInscrit,
            'user_connecte' => $userConnecte,
            'evenements_similaires' => $evenementsSimilaires,
            'message' => $flash['success'] ?? $flash['error'] ?? $flash['warning'] ?? '',
            'messageType' => array_key_first($flash) ?? '',
            'parametres' => $this->getParametres()
        ];

        $vue = new VueEvenementDetail($data);
        $vue->afficher();
    }

    /**
     * Inscription à un événement
     */
    public function inscrire($id)
    {
        $userConnecte = $this->getUtilisateurConnecte();

        if (!$userConnecte) {
            $this->setFlash('error', 'Vous devez être connecté pour vous inscrire à un événement.');
            $this->redirect('/login');
        }

        $evenement = $this->evenementModel->getById($id);

        if (!$evenement) {
            $this->redirect('/evenements');
        }

        // Vérifier si l'événement est passé ou fermé
        if (strtotime($evenement['date_evenement']) < time() || !$evenement['est_ouvert']) {
            $this->setFlash('error', 'Les inscriptions pour cet événement sont closes.');
            $this->redirect('/evenements/' . $id);
        }

        // Vérifier si déjà inscrit
        if ($this->evenementModel->estInscrit($id, $userConnecte['id'])) {
            $this->setFlash('warning', 'Vous êtes déjà inscrit à cet événement.');
            $this->redirect('/evenements/' . $id);
        }

        // Inscription
        $result = $this->evenementModel->inscrire($id, $userConnecte['id']);

        if ($result) {
            $this->setFlash('success', 'Votre inscription a été enregistrée avec succès !');
        } else {
            $this->setFlash('error', 'Une erreur est survenue lors de l\'inscription.');
        }

        $this->redirect('/evenements/' . $id);
    }

    /**
     * Désinscription d'un événement
     */
    public function desinscrire($id)
    {
        $userConnecte = $this->getUtilisateurConnecte();

        if (!$userConnecte) {
            $this->redirect('/login');
        }

        $evenement = $this->evenementModel->getById($id);

        if (!$evenement) {
            $this->redirect('/evenements');
        }

        // Vérifier si l'événement est passé
        if (strtotime($evenement['date_evenement']) < time()) {
            $this->setFlash('error', 'Vous ne pouvez pas annuler votre inscription à un événement passé.');
            $this->redirect('/evenements/' . $id);
        }

        // Désinscription
        $result = $this->evenementModel->desinscrire($id, $userConnecte['id']);

        if ($result) {
            $this->setFlash('success', 'Votre inscription a été annulée.');
        } else {
            $this->setFlash('error', 'Une erreur est survenue.');
        }

        $this->redirect('/evenements/' . $id);
    }

    /**
     * Récupère l'utilisateur connecté
     */
    private function getUtilisateurConnecte(): ?array
    {
        if (!$this->isLoggedIn()) {
            return null;
        }
        return $this->userModel->getById($this->getUserId());
    }
}
