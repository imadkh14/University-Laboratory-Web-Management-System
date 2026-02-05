<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * EquipementModel - Gestion des équipements du laboratoire
 */
class EquipementModel extends Tdw_Model
{
    protected $table = 'equipements';
    protected $primaryKey = 'id';
    protected $fillable = ['nom', 'categorie', 'etat', 'emplacement'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Récupérer tous les équipements avec filtres
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['categorie'])) {
            $sql .= " AND categorie = :categorie";
            $params['categorie'] = $filters['categorie'];
        }

        if (!empty($filters['etat'])) {
            $sql .= " AND etat = :etat";
            $params['etat'] = $filters['etat'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (nom LIKE :search1 OR emplacement LIKE :search2)";
            $params['search1'] = '%' . $filters['search'] . '%';
            $params['search2'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY categorie, nom";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer un équipement par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Changer l'état d'un équipement
     */
    public function changeEtat($id, $etat)
    {
        return $this->update((int)$id, ['etat' => $etat]);
    }

    /**
     * Vérifier la disponibilité d'un équipement sur une période
     */
    public function isDisponible($equipement_id, $debut, $fin, $exclude_reservation_id = null)
    {
        $sql = "SELECT COUNT(*) as total FROM reservations 
                WHERE equipement_id = :equipement_id 
                AND statut = 'confirme'
                AND (
                    (debut <= :debut1 AND fin > :debut2) OR
                    (debut < :fin1 AND fin >= :fin2) OR
                    (debut >= :debut3 AND fin <= :fin3)
                )";

        $params = [
            'equipement_id' => $equipement_id,
            'debut1' => $debut,
            'debut2' => $debut,
            'debut3' => $debut,
            'fin1' => $fin,
            'fin2' => $fin,
            'fin3' => $fin
        ];

        if ($exclude_reservation_id) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $exclude_reservation_id;
        }

        $result = $this->fetch($sql, $params);
        return ($result['total'] == 0);
    }

    /**
     * Récupérer les réservations d'un équipement
     */
    public function getReservations($equipement_id, $filters = [])
    {
        $sql = "SELECT r.*, u.nom as utilisateur_nom, u.prenom as utilisateur_prenom 
                FROM reservations r
                INNER JOIN utilisateurs u ON r.utilisateur_id = u.id
                WHERE r.equipement_id = :equipement_id";
        $params = ['equipement_id' => $equipement_id];

        if (!empty($filters['statut'])) {
            $sql .= " AND r.statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['date_debut'])) {
            $sql .= " AND r.debut >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }

        $sql .= " ORDER BY r.debut DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Statistiques d'utilisation d'un équipement
     * CORRIGÉ: Calcul des heures uniquement sur les réservations confirmées
     */
    public function getStatistiquesUtilisation($equipement_id, $date_debut = null, $date_fin = null)
    {
        // Requête corrigée : les heures sont calculées uniquement sur les réservations confirmées
        $sql = "SELECT 
                    COUNT(*) as nb_reservations_total,
                    COUNT(CASE WHEN statut = 'confirme' THEN 1 END) as nb_confirme,
                    COUNT(CASE WHEN statut = 'en_attente' THEN 1 END) as nb_attente,
                    COUNT(CASE WHEN statut = 'annule' THEN 1 END) as nb_annule,
                    COALESCE(SUM(CASE WHEN statut = 'confirme' THEN TIMESTAMPDIFF(HOUR, debut, fin) ELSE 0 END), 0) as heures_totales
                FROM reservations 
                WHERE equipement_id = :equipement_id";

        $params = ['equipement_id' => $equipement_id];

        // Filtres de dates optionnels (non appliqués par défaut)
        if ($date_debut) {
            $sql .= " AND debut >= :date_debut";
            $params['date_debut'] = $date_debut;
        }

        if ($date_fin) {
            $sql .= " AND fin <= :date_fin";
            $params['date_fin'] = $date_fin;
        }

        $result = $this->fetch($sql, $params);

        // Garantir des valeurs non nulles
        // nb_reservations = nombre de réservations confirmées (pour l'affichage principal)
        return [
            'nb_reservations' => (int)($result['nb_confirme'] ?? 0),
            'nb_reservations_total' => (int)($result['nb_reservations_total'] ?? 0),
            'heures_totales'  => (int)($result['heures_totales'] ?? 0),
            'nb_confirme'     => (int)($result['nb_confirme'] ?? 0),
            'nb_attente'      => (int)($result['nb_attente'] ?? 0),
            'nb_annule'       => (int)($result['nb_annule'] ?? 0)
        ];
    }

    /**
     * Statistiques globales pour le rapport d'utilisation
     */
    public function getStatistiquesGlobales($filters = [])
    {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN etat = 'libre' THEN 1 ELSE 0 END) as nb_libre,
                    SUM(CASE WHEN etat = 'reserve' THEN 1 ELSE 0 END) as nb_reserve,
                    SUM(CASE WHEN etat = 'maintenance' THEN 1 ELSE 0 END) as nb_maintenance
                FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['categorie'])) {
            $sql .= " AND categorie = :categorie";
            $params['categorie'] = $filters['categorie'];
        }

        return $this->fetch($sql, $params);
    }

    /**
     * Statistiques par catégorie
     */
    public function getStatistiquesParCategorie()
    {
        $sql = "SELECT categorie, COUNT(*) as total,
                       SUM(CASE WHEN etat = 'libre' THEN 1 ELSE 0 END) as nb_libre,
                       SUM(CASE WHEN etat = 'reserve' THEN 1 ELSE 0 END) as nb_reserve,
                       SUM(CASE WHEN etat = 'maintenance' THEN 1 ELSE 0 END) as nb_maintenance
                FROM {$this->table}
                GROUP BY categorie
                ORDER BY total DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Taux d'occupation des équipements
     * CORRIGÉ: Calcul basé sur heures réellement réservées vs capacité réaliste
     * Formule: (heures réservées confirmées / heures ouvrables estimées) × 100
     */
    public function getTauxOccupation($date_debut = null, $date_fin = null)
    {
        // Requête pour récupérer les statistiques réelles de chaque équipement
        $sql = "SELECT 
                    e.id, 
                    e.nom, 
                    e.categorie, 
                    e.emplacement,
                    COALESCE((
                        SELECT SUM(TIMESTAMPDIFF(HOUR, r.debut, r.fin))
                        FROM reservations r
                        WHERE r.equipement_id = e.id
                        AND r.statut = 'confirme'
                    ), 0) as heures_utilisees,
                    (
                        SELECT COUNT(*)
                        FROM reservations r2
                        WHERE r2.equipement_id = e.id
                        AND r2.statut = 'confirme'
                    ) as nb_reservations,
                    (
                        SELECT COUNT(*)
                        FROM reservations r3
                        WHERE r3.equipement_id = e.id
                    ) as nb_demandes_total
                FROM {$this->table} e
                ORDER BY heures_utilisees DESC";

        $results = $this->fetchAll($sql);

        // Calcul du taux d'occupation basé sur une capacité réaliste
        // Hypothèse: 8h/jour × 22 jours ouvrés/mois × 12 mois = 2112h/an par équipement
        // OU utiliser le total des heures réservées de l'équipement le plus utilisé comme référence

        $maxHeures = 1; // Minimum pour éviter division par 0
        foreach ($results as $row) {
            if ($row['heures_utilisees'] > $maxHeures) {
                $maxHeures = $row['heures_utilisees'];
            }
        }

        // Capacité de référence = max(heures du plus utilisé × 1.5, 100h minimum)
        $capaciteReference = max($maxHeures * 1.5, 100);

        foreach ($results as &$row) {
            $row['heures_utilisees'] = (int)($row['heures_utilisees'] ?? 0);
            $row['nb_reservations'] = (int)($row['nb_reservations'] ?? 0);
            $row['nb_demandes_total'] = (int)($row['nb_demandes_total'] ?? 0);

            // Taux d'occupation = heures utilisées / capacité de référence
            // Plafonné à 100%
            $row['taux_occupation'] = min(100, round(($row['heures_utilisees'] / $capaciteReference) * 100, 1));

            // Ajouter des infos utiles pour le rapport
            $row['heures_disponibles'] = round($capaciteReference, 0);
        }

        return $results;
    }

    /**
     * Équipements les plus utilisés
     * CORRIGÉ: Compte toutes les réservations confirmées sans filtre de dates par défaut
     */
    public function getEquipementsPlusUtilises($limit = 10, $date_debut = null, $date_fin = null)
    {
        // REQUÊTE CORRIGÉE: Sous-requêtes pour éviter les problèmes de LEFT JOIN + WHERE
        $sql = "SELECT 
                    e.id, 
                    e.nom, 
                    e.categorie,
                    COALESCE((
                        SELECT COUNT(*)
                        FROM reservations r
                        WHERE r.equipement_id = e.id
                        AND r.statut = 'confirme'";

        $params = [];

        // Ajouter filtres de dates dans la sous-requête
        if ($date_debut) {
            $sql .= " AND r.debut >= :date_debut";
            $params['date_debut'] = $date_debut;
        }
        if ($date_fin) {
            $sql .= " AND r.fin <= :date_fin";
            $params['date_fin'] = $date_fin;
        }

        $sql .= "), 0) as nb_reservations,
                    COALESCE((
                        SELECT SUM(TIMESTAMPDIFF(HOUR, r2.debut, r2.fin))
                        FROM reservations r2
                        WHERE r2.equipement_id = e.id
                        AND r2.statut = 'confirme'";

        // Répéter les filtres pour la 2e sous-requête
        if ($date_debut) {
            $sql .= " AND r2.debut >= :date_debut2";
            $params['date_debut2'] = $date_debut;
        }
        if ($date_fin) {
            $sql .= " AND r2.fin <= :date_fin2";
            $params['date_fin2'] = $date_fin;
        }

        $sql .= "), 0) as heures_totales
                FROM {$this->table} e
                HAVING nb_reservations > 0
                ORDER BY nb_reservations DESC
                LIMIT " . (int)$limit;

        return $this->fetchAll($sql, $params);
    }

    /**
     * Statistiques globales rapides (sans filtre)
     */
    public function getStatsRapides()
    {
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM {$this->table}) as total_equipements,
                    (SELECT COUNT(*) FROM {$this->table} WHERE etat = 'libre') as nb_libre,
                    (SELECT COUNT(*) FROM {$this->table} WHERE etat = 'reserve') as nb_reserve,
                    (SELECT COUNT(*) FROM {$this->table} WHERE etat = 'maintenance') as nb_maintenance,
                    (SELECT COUNT(*) FROM reservations WHERE statut = 'confirme') as total_reservations_confirmees,
                    (SELECT COALESCE(SUM(TIMESTAMPDIFF(HOUR, debut, fin)), 0) FROM reservations WHERE statut = 'confirme') as heures_totales";

        return $this->fetch($sql);
    }

    /**
     * Équipements les plus utilisés (ancienne méthode conservée pour compatibilité)
     * @deprecated Utiliser getEquipementsPlusUtilises à la place
     */
    private function _getEquipementsPlusUtilisesOld($limit = 10, $date_debut = null, $date_fin = null)
    {
        $sql = "SELECT e.id, e.nom, e.categorie, 
                       COUNT(r.id) as nb_reservations,
                       COALESCE(SUM(TIMESTAMPDIFF(HOUR, r.debut, r.fin)), 0) as heures_totales
                FROM {$this->table} e
                LEFT JOIN reservations r ON e.id = r.equipement_id AND r.statut = 'confirme'";

        $params = [];
        $conditions = [];

        if ($date_debut) {
            $conditions[] = "r.debut >= :date_debut";
            $params['date_debut'] = $date_debut;
        }
        if ($date_fin) {
            $conditions[] = "r.fin <= :date_fin";
            $params['date_fin'] = $date_fin;
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " GROUP BY e.id, e.nom, e.categorie
                  ORDER BY nb_reservations DESC
                  LIMIT " . (int)$limit;

        return $this->fetchAll($sql, $params);
    }

    /**
     * Met à jour automatiquement les états (Libre <-> Réservé <-> Maintenance)
     */
    public function updateEtatsAutomatique()
    {
        // 1. Gérer les maintenances (Prioritaire)
        $sqlMaintenance = "UPDATE {$this->table} 
                           SET etat = 'maintenance' 
                           WHERE id IN (
                               SELECT equipement_id 
                               FROM maintenances 
                               WHERE debut <= NOW() AND fin > NOW()
                           )";
        $this->execute($sqlMaintenance);

        // Sortir de maintenance
        $sqlReleaseMaintenance = "UPDATE {$this->table} 
                                  SET etat = 'libre' 
                                  WHERE etat = 'maintenance' 
                                  AND id NOT IN (
                                      SELECT equipement_id 
                                      FROM maintenances 
                                      WHERE debut <= NOW() AND fin > NOW()
                                  )";
        $this->execute($sqlReleaseMaintenance);

        // 2. Gérer les réservations (Si pas en maintenance)
        $sqlResetReserve = "UPDATE {$this->table} 
                            SET etat = 'libre' 
                            WHERE etat = 'reserve'";
        $this->execute($sqlResetReserve);

        $sqlReserve = "UPDATE {$this->table} 
                       SET etat = 'reserve' 
                       WHERE id IN (
                           SELECT equipement_id 
                           FROM reservations 
                           WHERE debut <= NOW() 
                           AND fin > NOW() 
                           AND statut = 'confirme'
                       )
                       AND etat != 'maintenance'";

        $this->execute($sqlReserve);
    }
}
