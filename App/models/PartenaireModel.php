<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * PartenaireModel - Gestion des partenaires
 */
class PartenaireModel extends Tdw_Model
{
    protected $table = 'partenaires';
    protected $primaryKey = 'id';
    protected $fillable = ['nom', 'type', 'url_logo'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Récupérer tous les partenaires avec filtres
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND nom LIKE :search";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY type, nom";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer un partenaire par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Récupérer les projets d'un partenaire
     */
    public function getProjets($partenaire_id)
    {
        $sql = "SELECT p.* FROM projets p
                INNER JOIN projet_partenaires pp ON p.id = pp.projet_id
                WHERE pp.partenaire_id = :partenaire_id
                ORDER BY p.date_debut DESC";
        return $this->fetchAll($sql, ['partenaire_id' => $partenaire_id]);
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
