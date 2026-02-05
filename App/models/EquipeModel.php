<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * EquipeModel - Gestion des équipes de recherche
 */
class EquipeModel extends Tdw_Model
{
    protected $table = 'equipes';
    protected $primaryKey = 'id';
    protected $fillable = ['nom', 'description', 'date_creation', 'chef_id'];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Récupérer toutes les équipes avec infos chef et nombre de membres
     */
    public function getAll()
    {
        $sql = "SELECT e.*, 
                       u.nom as chef_nom, u.prenom as chef_prenom, u.url_photo as chef_photo,
                       (SELECT COUNT(*) FROM utilisateurs WHERE equipe_id = e.id) as nb_membres
                FROM {$this->table} e 
                LEFT JOIN utilisateurs u ON e.chef_id = u.id 
                ORDER BY e.nom";
        return $this->fetchAll($sql);
    }

    /**
     * Récupérer une équipe par ID avec infos chef
     */
    public function getById($id)
    {
        $sql = "SELECT e.*, 
                       u.nom as chef_nom, u.prenom as chef_prenom, u.url_photo as chef_photo, u.email as chef_email
                FROM {$this->table} e 
                LEFT JOIN utilisateurs u ON e.chef_id = u.id 
                WHERE e.id = :id";
        return $this->fetch($sql, ['id' => $id]);
    }

    /**
     * Récupérer les membres d'une équipe
     */
    public function getMembres($equipe_id)
    {
        $sql = "SELECT * FROM utilisateurs 
                WHERE equipe_id = :id_filtre 
                ORDER BY 
                CASE 
                    WHEN id = (SELECT chef_id FROM {$this->table} WHERE id = :id_tri) THEN 0
                    ELSE 1
                END, nom, prenom";

        return $this->fetchAll($sql, [
            'id_filtre' => $equipe_id,
            'id_tri'    => $equipe_id
        ]);
    }

    /**
     * Ajouter un membre à une équipe
     */
    public function addMembre($equipe_id, $utilisateur_id)
    {
        $sql = "UPDATE utilisateurs SET equipe_id = :equipe_id WHERE id = :utilisateur_id";
        return $this->execute($sql, [
            'equipe_id' => $equipe_id,
            'utilisateur_id' => $utilisateur_id
        ]);
    }

    /**
     * Retirer un membre d'une équipe
     */
    public function removeMembre($utilisateur_id)
    {
        $sql = "UPDATE utilisateurs SET equipe_id = NULL WHERE id = :utilisateur_id";
        return $this->execute($sql, ['utilisateur_id' => $utilisateur_id]);
    }

    /**
     * Statistiques d'une équipe
     */
    public function getStatistiques($equipe_id)
    {
        $stats = [];

        // Nombre de membres
        $sql = "SELECT COUNT(*) as total FROM utilisateurs WHERE equipe_id = :id";
        $result = $this->fetch($sql, ['id' => $equipe_id]);
        $stats['nb_membres'] = $result['total'] ?? 0;

        // Nombre de publications
        $sql = "SELECT COUNT(DISTINCT p.id) as total FROM publications p
                INNER JOIN publication_auteur pa ON p.id = pa.publication_id
                INNER JOIN utilisateurs u ON pa.utilisateur_id = u.id
                WHERE u.equipe_id = :id";
        $result = $this->fetch($sql, ['id' => $equipe_id]);
        $stats['nb_publications'] = $result['total'] ?? 0;

        return $stats;
    }

    /**
     * Récupère les publications liées à l'équipe
     */
    public function getPublications($equipe_id)
    {
        // On sélectionne les publications
        // EN JOIGNANT les auteurs (utilisateurs)
        // ET en filtrant sur l'équipe de ces auteurs
        $sql = "SELECT DISTINCT p.* FROM publications p
            INNER JOIN publication_auteur pa ON p.id = pa.publication_id
            INNER JOIN utilisateurs u ON pa.utilisateur_id = u.id
            WHERE u.equipe_id = :equipe_id
            ORDER BY p.date_publication DESC, p.titre ASC";

        return $this->fetchAll($sql, ['equipe_id' => $equipe_id]);
    }
}
