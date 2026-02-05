<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * ActualiteModel - Gestion des actualités
 */
class ActualiteModel extends Tdw_Model
{
    protected $table = 'actualites';
    protected $primaryKey = 'id';
    protected $fillable = ['titre', 'type', 'description', 'contenu', 'url_image', 'diaporama'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Récupérer toutes les actualités avec filtres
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
            $sql .= " AND (titre LIKE :search OR description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY cree_le DESC";

        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer une actualité par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Actualités récentes
     */
    public function getRecentes($limit = 5)
    {
        return $this->findAll([], 'cree_le DESC', $limit);
    }

    /**
     * Actualités pour diaporama
     */
    public function getDiaporama()
    {
        return $this->findAll(['diaporama' => 1], 'cree_le DESC');
    }

    /**
     * Définir le statut diaporama
     */
    public function setDiaporama($id, $status)
    {
        return $this->update((int)$id, ['diaporama' => (int)$status]);
    }

    /**
     * Par type
     */
    public function getByType($type, $limit = null)
    {
        $conditions = ['type' => $type];
        return $this->findAll($conditions, 'cree_le DESC', $limit);
    }

    /**
     * Statistiques par type
     */
    public function getStatistiquesParType()
    {
        $sql = "SELECT type, COUNT(*) as total 
                FROM {$this->table} 
                GROUP BY type 
                ORDER BY total DESC";
        return $this->fetchAll($sql);
    }

    /**
     * Pagination
     */
    public function getPaginated($page = 1, $perPage = 10, $filters = [])
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (titre LIKE :search OR description LIKE :search)";
            $params['search'] = "%" . $filters['search'] . "%";
        }

        $sql .= " ORDER BY cree_le DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->connect()->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
