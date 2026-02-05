<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * DocumentModel - Gestion des documents personnels
 */
class DocumentModel extends Tdw_Model
{
    protected $table = 'documents_perso';
    protected $primaryKey = 'id';
    protected $fillable = ['utilisateur_id', 'titre', 'type', 'url_fichier'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Récupérer tous les documents d'un utilisateur
     */
    public function getByUserId($utilisateur_id)
    {
        return $this->findAll(['utilisateur_id' => $utilisateur_id], 'date_ajout DESC');
    }

    /**
     * Récupérer un document par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Compter les documents d'un utilisateur
     */
    public function countByUser($utilisateur_id)
    {
        return $this->count(['utilisateur_id' => $utilisateur_id]);
    }
}
