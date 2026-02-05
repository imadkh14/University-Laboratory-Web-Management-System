<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * ParametreModel - Gestion des paramètres du site (clé/valeur)
 */
class ParametreModel extends Tdw_Model
{
    protected $table = 'parametres';
    protected $primaryKey = 'id';
    protected $fillable = ['cle_parametre', 'valeur', 'description'];

    // =========================================================================
    // BUSINESS LOGIC METHODS (Clé/Valeur Pattern)
    // =========================================================================

    /**
     * Récupérer un paramètre par clé
     */
    public function get($cle)
    {
        $result = $this->findOne(['cle_parametre' => $cle]);
        return $result ? $result['valeur'] : null;
    }

    /**
     * Définir un paramètre (upsert)
     */
    public function set($cle, $valeur, $description = null)
    {
        $sql = "INSERT INTO {$this->table} (cle_parametre, valeur, description) 
                VALUES (:cle, :valeur, :description)
                ON DUPLICATE KEY UPDATE valeur = :valeur_update, description = :description_update";

        return $this->execute($sql, [
            'cle' => $cle,
            'valeur' => $valeur,
            'description' => $description,
            'valeur_update' => $valeur,
            'description_update' => $description
        ]);
    }

    /**
     * Récupérer tous les paramètres
     */
    public function getAll()
    {
        return $this->findAll([], 'cle_parametre ASC');
    }

    /**
     * Supprimer un paramètre par clé
     */
    public function deleteByKey($cle)
    {
        $sql = "DELETE FROM {$this->table} WHERE cle_parametre = :cle";
        return $this->execute($sql, ['cle' => $cle]);
    }

    /**
     * Récupérer plusieurs paramètres d'un coup
     */
    public function getMultiple($cles)
    {
        if (empty($cles)) return [];

        $placeholders = implode(',', array_fill(0, count($cles), '?'));
        $sql = "SELECT cle_parametre, valeur FROM {$this->table} WHERE cle_parametre IN ($placeholders)";

        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($cles);

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[$row['cle_parametre']] = $row['valeur'];
        }
        return $result;
    }

    /**
     * Mettre à jour plusieurs paramètres
     */
    public function setMultiple($parametres)
    {
        return $this->transaction(function () use ($parametres) {
            foreach ($parametres as $cle => $valeur) {
                $this->set($cle, $valeur);
            }
            return true;
        });
    }
}
