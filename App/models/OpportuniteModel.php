<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * OpportuniteModel - Gestion des opportunités (stages, offres, etc.)
 */
class OpportuniteModel extends Tdw_Model
{
    protected $table = 'opportunites';
    protected $primaryKey = 'id';
    protected $fillable = ['type', 'titre', 'description', 'date_limite', 'email_contact', 'url_fichier'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Récupérer toutes les opportunités avec filtres
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['actives'])) {
            $sql .= " AND (date_limite IS NULL OR date_limite >= CURDATE())";
        }

        if (!empty($filters['expirees'])) {
            $sql .= " AND date_limite IS NOT NULL AND date_limite < CURDATE()";
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (titre LIKE :search OR description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY date_publication DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer une opportunité par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Récupérer les opportunités actives
     */
    public function getActives($type = null)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE date_limite IS NULL OR date_limite >= CURDATE()";
        $params = [];

        if ($type) {
            $sql .= " AND type = :type";
            $params['type'] = $type;
        }

        $sql .= " ORDER BY date_publication DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Statistiques par type
     */
    public function getStatistiquesParType()
    {
        $sql = "SELECT type, COUNT(*) as total FROM {$this->table} GROUP BY type ORDER BY total DESC";
        return $this->fetchAll($sql);
    }
}
