<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * ContactMessageModel - Gestion des messages de contact
 */
class ContactMessageModel extends Tdw_Model
{
    protected $table = 'contact_messages';
    protected $primaryKey = 'id';
    protected $fillable = ['sender_name', 'sender_email', 'subject', 'message', 'is_read'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Récupérer tous les messages avec filtres
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (isset($filters['is_read'])) {
            $sql .= " AND is_read = :is_read";
            $params['is_read'] = $filters['is_read'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (sender_name LIKE :search OR sender_email LIKE :search OR subject LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY sent_date DESC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer un message par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Marquer comme lu
     */
    public function marquerLu($id)
    {
        return $this->update((int)$id, ['is_read' => 1]);
    }

    /**
     * Marquer comme non lu
     */
    public function marquerNonLu($id)
    {
        return $this->update((int)$id, ['is_read' => 0]);
    }

    /**
     * Compter les messages non lus
     */
    public function countNonLus()
    {
        return $this->count(['is_read' => 0]);
    }
}
