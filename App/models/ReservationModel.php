<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * ReservationModel - Gestion des réservations d'équipements
 */
class ReservationModel extends Tdw_Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id';
    protected $fillable = ['equipement_id', 'utilisateur_id', 'debut', 'fin', 'statut'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Compter par statut
     */
    public function countByStatut($statut)
    {
        return $this->count(['statut' => $statut]);
    }

    /**
     * Récupérer toutes les réservations avec filtres
     */
    public function getAll($filters = [], $limit = null)
    {
        $sql = "SELECT r.*, 
                       e.nom as equipement_nom, e.categorie as equipement_categorie,
                       u.nom as utilisateur_nom, u.prenom as utilisateur_prenom
                FROM {$this->table} r
                INNER JOIN equipements e ON r.equipement_id = e.id
                INNER JOIN utilisateurs u ON r.utilisateur_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (e.nom LIKE :search OR u.nom LIKE :search OR u.prenom LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['categorie'])) {
            $sql .= " AND e.categorie = :categorie";
            $params['categorie'] = $filters['categorie'];
        }

        if (!empty($filters['utilisateur_id'])) {
            $sql .= " AND r.utilisateur_id = :utilisateur_id";
            $params['utilisateur_id'] = $filters['utilisateur_id'];
        }

        if (!empty($filters['equipement_id'])) {
            $sql .= " AND r.equipement_id = :equipement_id";
            $params['equipement_id'] = $filters['equipement_id'];
        }

        if (!empty($filters['statut'])) {
            $sql .= " AND r.statut = :statut";
            $params['statut'] = $filters['statut'];
        }

        if (!empty($filters['date_debut'])) {
            $sql .= " AND r.debut >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }

        if (!empty($filters['date_fin'])) {
            $sql .= " AND r.fin <= :date_fin";
            $params['date_fin'] = $filters['date_fin'];
        }

        $sql .= " ORDER BY r.debut DESC";

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }

        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer une réservation par ID avec détails
     */
    public function getById($id)
    {
        $sql = "SELECT r.*, 
                       e.nom as equipement_nom, e.categorie as equipement_categorie,
                       u.nom as utilisateur_nom, u.prenom as utilisateur_prenom, u.email as utilisateur_email
                FROM {$this->table} r
                INNER JOIN equipements e ON r.equipement_id = e.id
                INNER JOIN utilisateurs u ON r.utilisateur_id = u.id
                WHERE r.id = :id";
        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Confirmer une réservation
     */
    public function confirmer($id)
    {
        return $this->update((int)$id, ['statut' => 'confirme']);
    }

    /**
     * Annuler une réservation
     */
    public function annuler($id)
    {
        return $this->update((int)$id, ['statut' => 'annule']);
    }

    /**
     * Détecter les conflits de réservation
     */
    public function detecterConflits($equipement_id, $debut, $fin, $exclude_id = null)
    {
        $sql = "SELECT r.*, u.nom as utilisateur_nom, u.prenom as utilisateur_prenom
                FROM {$this->table} r
                INNER JOIN utilisateurs u ON r.utilisateur_id = u.id
                WHERE r.equipement_id = :equipement_id 
                AND r.statut IN ('confirme', 'en_attente')
                AND (
                    (r.debut <= :debut1 AND r.fin > :debut2) OR
                    (r.debut < :fin1 AND r.fin >= :fin2) OR
                    (r.debut >= :debut3 AND r.fin <= :fin3)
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

        if ($exclude_id) {
            $sql .= " AND r.id != :exclude_id";
            $params['exclude_id'] = $exclude_id;
        }

        return $this->fetchAll($sql, $params);
    }

    /**
     * Historique des réservations d'un utilisateur
     */
    public function getHistoriqueUtilisateur($utilisateur_id, $limit = 10)
    {
        $sql = "SELECT r.*, e.nom as equipement_nom, e.categorie as equipement_categorie
                FROM {$this->table} r
                INNER JOIN equipements e ON r.equipement_id = e.id
                WHERE r.utilisateur_id = :utilisateur_id
                ORDER BY r.debut DESC
                LIMIT :limit";

        $stmt = $this->connect()->prepare($sql);
        $stmt->bindValue(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Statistiques d'un utilisateur
     */
    public function getStatistiquesUtilisateur($utilisateur_id)
    {
        $sql = "SELECT 
                    COUNT(*) as nb_total,
                    SUM(CASE WHEN statut = 'confirme' THEN 1 ELSE 0 END) as nb_confirme,
                    SUM(CASE WHEN statut = 'annule' THEN 1 ELSE 0 END) as nb_annule
                FROM {$this->table} 
                WHERE utilisateur_id = :utilisateur_id";
        return $this->fetch($sql, ['utilisateur_id' => $utilisateur_id]);
    }

    /**
     * Réservations par équipe
     */
    public function getByEquipeId($equipe_id)
    {
        $sql = "SELECT r.*, 
                       e.nom as equipement_nom, e.categorie as equipement_categorie, e.emplacement as equipement_emplacement,
                       u.nom as utilisateur_nom, u.prenom as utilisateur_prenom
                FROM {$this->table} r
                INNER JOIN equipements e ON r.equipement_id = e.id
                INNER JOIN utilisateurs u ON r.utilisateur_id = u.id
                WHERE u.equipe_id = :equipe_id
                ORDER BY r.debut DESC";

        return $this->fetchAll($sql, ['equipe_id' => $equipe_id]);
    }

    /**
     * Statistiques globales des réservations pour le rapport
     * CORRIGÉ: Retourne toujours des valeurs non nulles, filtre optionnel
     */
    public function getStatistiquesGlobales($date_debut = null, $date_fin = null)
    {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN statut = 'confirme' THEN 1 ELSE 0 END) as nb_confirme,
                    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as nb_attente,
                    SUM(CASE WHEN statut = 'annule' THEN 1 ELSE 0 END) as nb_annule,
                    COALESCE(SUM(CASE WHEN statut = 'confirme' THEN TIMESTAMPDIFF(HOUR, debut, fin) ELSE 0 END), 0) as heures_totales
                FROM {$this->table} WHERE 1=1";
        $params = [];

        // Filtres de dates optionnels (ne sont PAS appliqués par défaut)
        if ($date_debut) {
            $sql .= " AND debut >= :date_debut";
            $params['date_debut'] = $date_debut;
        }
        if ($date_fin) {
            $sql .= " AND fin <= :date_fin";
            $params['date_fin'] = $date_fin;
        }

        $result = $this->fetch($sql, $params);

        // Garantir des valeurs non nulles pour éviter les erreurs d'affichage
        return [
            'total'         => (int)($result['total'] ?? 0),
            'nb_confirme'   => (int)($result['nb_confirme'] ?? 0),
            'nb_attente'    => (int)($result['nb_attente'] ?? 0),
            'nb_annule'     => (int)($result['nb_annule'] ?? 0),
            'nb_refuse'     => 0, // Statut non utilisé dans votre enum
            'heures_totales' => (int)($result['heures_totales'] ?? 0)
        ];
    }

    /**
     * Réservations par utilisateur (top utilisateurs)
     * CORRIGÉ: Pas de filtre de dates par défaut, valeurs garanties non nulles
     */
    public function getStatistiquesParUtilisateur($date_debut = null, $date_fin = null, $limit = 10)
    {
        $sql = "SELECT 
                    u.id, 
                    u.nom, 
                    u.prenom, 
                    u.email,
                    COUNT(r.id) as nb_reservations,
                    COALESCE(SUM(CASE WHEN r.statut = 'confirme' THEN 1 ELSE 0 END), 0) as nb_confirme,
                    COALESCE(SUM(CASE WHEN r.statut = 'annule' THEN 1 ELSE 0 END), 0) as nb_annule,
                    COALESCE(SUM(CASE WHEN r.statut = 'en_attente' THEN 1 ELSE 0 END), 0) as nb_attente,
                    COALESCE(SUM(CASE WHEN r.statut = 'confirme' THEN TIMESTAMPDIFF(HOUR, r.debut, r.fin) ELSE 0 END), 0) as heures_utilisees
                FROM utilisateurs u
                INNER JOIN {$this->table} r ON u.id = r.utilisateur_id
                WHERE 1=1";
        $params = [];

        // Filtres optionnels
        if ($date_debut) {
            $sql .= " AND r.debut >= :date_debut";
            $params['date_debut'] = $date_debut;
        }
        if ($date_fin) {
            $sql .= " AND r.fin <= :date_fin";
            $params['date_fin'] = $date_fin;
        }

        $sql .= " GROUP BY u.id, u.nom, u.prenom, u.email
                  HAVING nb_reservations > 0
                  ORDER BY nb_reservations DESC
                  LIMIT " . (int)$limit;

        $results = $this->fetchAll($sql, $params);

        // Garantir les types pour chaque résultat
        foreach ($results as &$row) {
            $row['nb_reservations'] = (int)$row['nb_reservations'];
            $row['nb_confirme'] = (int)$row['nb_confirme'];
            $row['nb_annule'] = (int)$row['nb_annule'];
            $row['nb_attente'] = (int)$row['nb_attente'];
            $row['heures_utilisees'] = (int)$row['heures_utilisees'];
        }

        return $results;
    }

    /**
     * Réservations par catégorie d'équipement
     * CORRIGÉ: Utilise sous-requêtes pour éviter le problème LEFT JOIN + WHERE
     */
    public function getStatistiquesParCategorie($date_debut = null, $date_fin = null)
    {
        // Construction dynamique des sous-requêtes avec filtres
        $dateFilter1 = "";
        $dateFilter2 = "";
        $params = [];

        if ($date_debut) {
            $dateFilter1 .= " AND r.debut >= :date_debut1";
            $dateFilter2 .= " AND r2.debut >= :date_debut2";
            $params['date_debut1'] = $date_debut;
            $params['date_debut2'] = $date_debut;
        }
        if ($date_fin) {
            $dateFilter1 .= " AND r.fin <= :date_fin1";
            $dateFilter2 .= " AND r2.fin <= :date_fin2";
            $params['date_fin1'] = $date_fin;
            $params['date_fin2'] = $date_fin;
        }

        $sql = "SELECT 
                    e.categorie,
                    COALESCE((
                        SELECT COUNT(*)
                        FROM {$this->table} r
                        WHERE r.equipement_id IN (SELECT id FROM equipements WHERE categorie = e.categorie)
                        {$dateFilter1}
                    ), 0) as nb_reservations,
                    COALESCE((
                        SELECT COUNT(*)
                        FROM {$this->table} r
                        WHERE r.equipement_id IN (SELECT id FROM equipements WHERE categorie = e.categorie)
                        AND r.statut = 'confirme'
                        {$dateFilter1}
                    ), 0) as nb_confirme,
                    COALESCE((
                        SELECT SUM(TIMESTAMPDIFF(HOUR, r2.debut, r2.fin))
                        FROM {$this->table} r2
                        WHERE r2.equipement_id IN (SELECT id FROM equipements WHERE categorie = e.categorie)
                        AND r2.statut = 'confirme'
                        {$dateFilter2}
                    ), 0) as heures_utilisees
                FROM equipements e
                GROUP BY e.categorie
                ORDER BY nb_reservations DESC";

        $results = $this->fetchAll($sql, $params);

        // Garantir les types
        foreach ($results as &$row) {
            $row['nb_reservations'] = (int)$row['nb_reservations'];
            $row['nb_confirme'] = (int)$row['nb_confirme'];
            $row['heures_utilisees'] = (int)$row['heures_utilisees'];
        }

        return $results;
    }

    /**
     * Réservations par mois (évolution temporelle)
     * CORRIGÉ: Recherche sur plusieurs années si aucune donnée cette année
     */
    public function getStatistiquesParMois($annee = null)
    {
        // Si pas d'année spécifiée, chercher l'année avec le plus de données
        if (!$annee) {
            $checkSql = "SELECT YEAR(debut) as annee, COUNT(*) as total 
                         FROM {$this->table} 
                         GROUP BY YEAR(debut) 
                         ORDER BY total DESC 
                         LIMIT 1";
            $check = $this->fetch($checkSql);
            $annee = $check['annee'] ?? date('Y');
        }

        $sql = "SELECT 
                    MONTH(debut) as mois,
                    COUNT(*) as nb_reservations,
                    COALESCE(SUM(CASE WHEN statut = 'confirme' THEN 1 ELSE 0 END), 0) as nb_confirme,
                    COALESCE(SUM(CASE WHEN statut = 'annule' THEN 1 ELSE 0 END), 0) as nb_annule
                FROM {$this->table}
                WHERE YEAR(debut) = :annee
                GROUP BY MONTH(debut)
                ORDER BY mois";

        return $this->fetchAll($sql, ['annee' => $annee]);
    }

    /**
     * Dernières réservations avec détails complets
     */
    public function getDernieresReservations($limit = 20, $filters = [])
    {
        $sql = "SELECT r.*, 
                       e.nom as equipement_nom, e.categorie as equipement_categorie,
                       u.nom as utilisateur_nom, u.prenom as utilisateur_prenom, u.email as utilisateur_email
                FROM {$this->table} r
                INNER JOIN equipements e ON r.equipement_id = e.id
                INNER JOIN utilisateurs u ON r.utilisateur_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['categorie'])) {
            $sql .= " AND e.categorie = :categorie";
            $params['categorie'] = $filters['categorie'];
        }

        if (!empty($filters['utilisateur_id'])) {
            $sql .= " AND r.utilisateur_id = :utilisateur_id";
            $params['utilisateur_id'] = $filters['utilisateur_id'];
        }

        if (!empty($filters['date_debut'])) {
            $sql .= " AND r.debut >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }

        if (!empty($filters['date_fin'])) {
            $sql .= " AND r.fin <= :date_fin";
            $params['date_fin'] = $filters['date_fin'];
        }

        $sql .= " ORDER BY r.debut DESC LIMIT " . (int)$limit;

        return $this->fetchAll($sql, $params);
    }
}
