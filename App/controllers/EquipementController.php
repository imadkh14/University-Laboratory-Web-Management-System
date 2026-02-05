<?php

/**
 * EquipementController - Contrôleur des équipements (côté public)
 */

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/EquipementModel.php';
require_once __DIR__ . '/../models/ReservationModel.php';
require_once __DIR__ . '/../views/equipements/VueEquipements.php';
require_once __DIR__ . '/../views/equipements/VueEquipementDetail.php';

class EquipementController extends BaseController
{
    private $equipModel;
    private $resModel;

    public function __construct()
    {
        parent::__construct();

        $this->equipModel = new EquipementModel();
        $this->resModel   = new ReservationModel();

        // Mise à jour auto des états (Maintenance / Réservé / Libre)
        $this->equipModel->updateEtatsAutomatique();
    }

    // =========================================================================
    // ACTIONS PUBLIQUES
    // =========================================================================

    /**
     * Affiche la liste des équipements filtrés
     */
    public function liste()
    {
        $filters = $this->getFiltresRequete();
        $equipements = $this->equipModel->getAll($filters);

        // Catégories en dur pour éviter le bug du filtre vide
        $categories = ['Capteur', 'Imprimante', 'PC', 'Robot', 'Salle', 'Serveur'];

        $data = [
            'titre'       => 'Équipements & Ressources',
            'equipements' => $equipements,
            'filters'     => $filters,
            'categories'  => $categories,
            'parametres'  => $this->getParametres()
        ];

        $vue = new VueEquipements($data);
        $vue->afficher();
    }

    /**
     * Affiche le détail d'un équipement et gère la réservation
     */
    public function detail($id)
    {
        $equipement = $this->equipModel->getById($id);

        if (!$equipement) {
            $this->redirect('/equipements');
        }

        $message = null;
        $messageType = null;

        // --- TRAITEMENT DU FORMULAIRE (POST) ---
        if ($this->isPost()) {
            $result = $this->traiterReservation($id);
            $message = $result['message'];
            $messageType = $result['type'];

            // Rafraîchir les données de l'équipement si succès
            if ($messageType === 'success') {
                $equipement = $this->equipModel->getById($id);
            }
        }

        // --- PRÉPARATION DES DONNÉES VUE ---
        $stats = $this->equipModel->getStatistiquesUtilisation($id);
        $reservationsData = $this->getPlanningEtHistorique($id);

        $data = [
            'titre'       => $equipement['nom'],
            'equipement'  => $equipement,
            'stats'       => $stats,
            'planning'    => $reservationsData['planning'],
            'historique'  => $reservationsData['historique'],
            'message'     => $message,
            'messageType' => $messageType,
            'is_logged'   => $this->isLoggedIn(),
            'parametres'  => $this->getParametres()
        ];

        $vue = new VueEquipementDetail($data);
        $vue->afficher();
    }

    // =========================================================================
    // MÉTHODES PRIVÉES
    // =========================================================================

    /**
     * Traite la logique de réservation (Validation + Création)
     */
    private function traiterReservation($equipementId): array
    {
        // 1. Vérification connexion
        if (!$this->isLoggedIn()) {
            return ['message' => "Vous devez être connecté pour réserver.", 'type' => "error"];
        }

        // 2. Récupération données
        $date_debut  = $this->post('date_debut', '');
        $heure_debut = $this->post('heure_debut', '');
        $date_fin    = $this->post('date_fin', '');
        $heure_fin   = $this->post('heure_fin', '');

        // Construction DATETIME
        $debut = $date_debut . ' ' . $heure_debut . ':00';
        $fin   = $date_fin   . ' ' . $heure_fin . ':00';

        // 3. Validation des données
        $error = $this->validerReservation($equipementId, $date_debut, $heure_debut, $date_fin, $heure_fin, $debut, $fin);

        if ($error) {
            return ['message' => $error, 'type' => "error"];
        }

        // 4. Détection des conflits pour déterminer le statut
        $conflits = $this->resModel->detecterConflits($equipementId, $debut, $fin);
        $statut = empty($conflits) ? 'confirme' : 'en_attente';

        // 5. Création en base
        $dataRes = [
            'equipement_id'  => $equipementId,
            'utilisateur_id' => $this->getUserId(),
            'debut'          => $debut,
            'fin'            => $fin,
            'statut'         => $statut
        ];

        if ($this->resModel->create($dataRes)) {
            // Mise à jour immédiate des états
            $this->equipModel->updateEtatsAutomatique();

            if ($statut === 'confirme') {
                return ['message' => "Votre réservation a été confirmée automatiquement.", 'type' => "success"];
            } else {
                return ['message' => "Votre demande est en conflit avec une autre réservation. Elle est en attente de validation.", 'type' => "warning"];
            }
        } else {
            return ['message' => "Erreur technique lors de l'enregistrement.", 'type' => "error"];
        }
    }

    /**
     * Valide les règles métier pour une réservation
     */
    private function validerReservation($equipementId, $d_deb, $h_deb, $d_fin, $h_fin, $ts_debut, $ts_fin): ?string
    {
        if (empty($d_deb) || empty($h_deb) || empty($d_fin) || empty($h_fin)) {
            return "Veuillez remplir tous les champs.";
        }

        if (strtotime($ts_debut) < time()) {
            return "Vous ne pouvez pas réserver dans le passé.";
        }

        if (strtotime($ts_debut) >= strtotime($ts_fin)) {
            return "La date de fin doit être après la date de début.";
        }

        return null;
    }

    /**
     * Récupère les réservations et les sépare en deux tableaux (Futur/Passé)
     */
    private function getPlanningEtHistorique($equipementId): array
    {
        $allReservations = $this->equipModel->getReservations($equipementId);
        $planning = [];
        $historique = [];
        $now = date('Y-m-d H:i:s');

        foreach ($allReservations as $res) {
            if ($res['fin'] >= $now) {
                $planning[] = $res;
            } else {
                $historique[] = $res;
            }
        }

        return ['planning' => $planning, 'historique' => $historique];
    }

    /**
     * Récupère les filtres depuis l'URL
     */
    private function getFiltresRequete(): array
    {
        return [
            'categorie' => $this->get('categorie'),
            'etat'      => $this->get('etat'),
            'search'    => $this->get('q')
        ];
    }
}
