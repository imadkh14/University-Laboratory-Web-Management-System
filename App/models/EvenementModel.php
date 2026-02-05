<?php

require_once __DIR__ . '/Tdw_model.php';

/**
 * EvenementModel - Gestion des événements
 */
class EvenementModel extends Tdw_Model
{
    protected $table = 'evenements';
    protected $primaryKey = 'id';
    protected $fillable = ['titre', 'description', 'contenu', 'type', 'date_evenement', 'est_public', 'est_ouvert'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Créer un événement avec règle métier
     */
    public function create(array $data)
    {
        // Règle métier : Si l'événement est créé dans le passé, il est automatiquement clos
        if (isset($data['date_evenement']) && strtotime($data['date_evenement']) < time()) {
            $data['est_ouvert'] = 0;
        }

        // Valeurs par défaut
        $data['est_public'] = $data['est_public'] ?? 1;
        $data['est_ouvert'] = $data['est_ouvert'] ?? 1;

        return parent::create($data);
    }

    /**
     * Récupérer tous les événements avec filtres
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT *, 
                       (SELECT COUNT(*) FROM inscriptions_evenement WHERE evenement_id = {$this->table}.id AND statut = 'inscrit') as nb_inscrits
                FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $filters['type'];
        }

        if (isset($filters['est_public'])) {
            $sql .= " AND est_public = :est_public";
            $params['est_public'] = $filters['est_public'] ? 1 : 0;
        }

        if (!empty($filters['futur'])) {
            $sql .= " AND date_evenement >= NOW()";
        }

        if (!empty($filters['passe'])) {
            $sql .= " AND date_evenement < NOW()";
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (titre LIKE :search_titre OR description LIKE :search_desc)";
            $params['search_titre'] = '%' . $filters['search'] . '%';
            $params['search_desc'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY date_evenement DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer un événement par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Mettre à jour avec règle métier
     */
    public function update(int $id, array $data)
    {
        // Règle métier : Si on essaie d'ouvrir l'événement, on vérifie la date
        if (isset($data['est_ouvert']) && $data['est_ouvert'] == 1) {
            $dateToCheck = $data['date_evenement'] ?? null;

            if (!$dateToCheck) {
                $current = $this->find($id);
                $dateToCheck = $current['date_evenement'];
            }

            if (strtotime($dateToCheck) < time()) {
                $data['est_ouvert'] = 0;
            }
        }

        return parent::update($id, $data);
    }

    /**
     * Récupérer les événements à venir
     */
    public function getEvenementsAvenir()
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE date_evenement >= NOW() 
                AND est_public = 1
                ORDER BY date_evenement ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Récupérer les inscrits à un événement
     */
    public function getInscrits($evenement_id)
    {
        $sql = "SELECT u.*, ie.date_inscription, ie.statut as statut_inscription 
            FROM utilisateurs u
            INNER JOIN inscriptions_evenement ie ON u.id = ie.utilisateur_id
            WHERE ie.evenement_id = :evenement_id 
            AND ie.statut = 'inscrit' 
            ORDER BY ie.date_inscription DESC";

        return $this->fetchAll($sql, ['evenement_id' => $evenement_id]);
    }

    /**
     * Inscrire un utilisateur à un événement
     */
    public function inscrire($evenement_id, $utilisateur_id)
    {
        $sqlCheck = "SELECT statut FROM inscriptions_evenement WHERE evenement_id = :eid AND utilisateur_id = :uid";
        $existing = $this->fetch($sqlCheck, ['eid' => $evenement_id, 'uid' => $utilisateur_id]);

        if ($existing) {
            return $this->accepterInscription($evenement_id, $utilisateur_id);
        }

        $sql = "INSERT INTO inscriptions_evenement (evenement_id, utilisateur_id, statut) 
                VALUES (:evenement_id, :utilisateur_id, 'inscrit')";
        return $this->execute($sql, [
            'evenement_id' => $evenement_id,
            'utilisateur_id' => $utilisateur_id
        ]);
    }

    /**
     * Accepter une inscription
     */
    public function accepterInscription($evenement_id, $utilisateur_id)
    {
        $sql = "UPDATE inscriptions_evenement 
                SET statut = 'inscrit' 
                WHERE evenement_id = :evenement_id 
                AND utilisateur_id = :utilisateur_id";
        return $this->execute($sql, [
            'evenement_id' => $evenement_id,
            'utilisateur_id' => $utilisateur_id
        ]);
    }

    /**
     * Désinscrire un utilisateur
     */
    public function desinscrire($evenement_id, $utilisateur_id)
    {
        $sql = "UPDATE inscriptions_evenement 
                SET statut = 'annule' 
                WHERE evenement_id = :evenement_id 
                AND utilisateur_id = :utilisateur_id";
        return $this->execute($sql, [
            'evenement_id' => $evenement_id,
            'utilisateur_id' => $utilisateur_id
        ]);
    }

    /**
     * Vérifier si un utilisateur est inscrit
     */
    public function estInscrit($evenement_id, $utilisateur_id)
    {
        $sql = "SELECT COUNT(*) as total FROM inscriptions_evenement 
                WHERE evenement_id = :evenement_id 
                AND utilisateur_id = :utilisateur_id 
                AND statut = 'inscrit'";
        $result = $this->fetch($sql, [
            'evenement_id' => $evenement_id,
            'utilisateur_id' => $utilisateur_id
        ]);
        return ($result['total'] > 0);
    }

    /**
     * Statistiques par type
     */
    public function getStatistiquesParType()
    {
        $sql = "SELECT type, COUNT(*) as total FROM {$this->table} GROUP BY type ORDER BY total DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Statistiques globales pour l'administration
     */
    public function getStatistiquesGlobales()
    {
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM {$this->table}) as total_evenements,
                    (SELECT COUNT(*) FROM {$this->table} WHERE date_evenement >= NOW()) as nb_a_venir,
                    (SELECT COUNT(*) FROM {$this->table} WHERE date_evenement < NOW()) as nb_passes,
                    (SELECT COUNT(*) FROM {$this->table} WHERE est_ouvert = 1 AND date_evenement >= NOW()) as nb_ouverts,
                    (SELECT COUNT(*) FROM inscriptions_evenement WHERE statut = 'inscrit') as total_inscriptions";

        return $this->fetch($sql);
    }

    /**
     * Événements à venir avec pagination
     */
    public function getEvenementsAvenirPagines(int $limit, int $offset)
    {
        $sql = "SELECT *, 
                (SELECT COUNT(*) FROM inscriptions_evenement WHERE evenement_id = {$this->table}.id AND statut = 'inscrit') as nb_inscrits
            FROM {$this->table} 
            WHERE date_evenement >= CURRENT_DATE 
            AND est_public = 1
            ORDER BY date_evenement ASC
            LIMIT :limit OFFSET :offset";

        $stmt = $this->connect()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compter les événements à venir
     */
    public function countEvenementsAvenir(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE date_evenement >= NOW() AND est_public = 1";
        $stmt = $this->connect()->query($sql);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Basculer l'état d'ouverture
     */
    public function toggleOuverture($id)
    {
        $current = $this->find((int)$id);
        if (!$current) return false;

        if (strtotime($current['date_evenement']) < time()) {
            return false;
        }

        $newState = ((int)$current['est_ouvert'] === 1) ? 0 : 1;
        return $this->update((int)$id, ['est_ouvert' => $newState]);
    }
}
