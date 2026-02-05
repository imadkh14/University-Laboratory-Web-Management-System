<?php

require_once __DIR__ . '/Tdw_Model.php';


class MaintenanceModel extends Tdw_Model
{
    protected $table = 'maintenances';
    protected $primaryKey = 'id';
    protected $fillable = ['equipement_id', 'debut', 'fin', 'description'];

    /**
     * Récupérer la maintenance active d'un équipement
     */
    public function getActiveByEquipement($equipement_id)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE equipement_id = :id 
                AND debut <= NOW() 
                AND fin > NOW()";
        return $this->fetch($sql, ['id' => $equipement_id]);
    }

    /**
     * Termine prématurément les maintenances actives pour un équipement
     */
    public function endMaintenance($equipement_id)
    {
        $sql = "UPDATE {$this->table} 
                SET fin = NOW() 
                WHERE equipement_id = :id 
                AND debut <= NOW() 
                AND fin > NOW()";
        return $this->execute($sql, ['id' => $equipement_id]);
    }
}
