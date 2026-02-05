<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * NotificationModel - Gestion des notifications utilisateurs
 * 
 * Types supportés:
 * - publication_validee
 * - publication_rejetee  
 * - reservation_confirmee
 * - reservation_annulee
 */
class NotificationModel extends Tdw_Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $fillable = [
        'utilisateur_id',
        'type',
        'titre',
        'message',
        'lien',
        'entite_type',
        'entite_id',
        'lu',
        'modifie_le'
    ];

    // =========================================================================
    // CONFIGURATION DES TYPES
    // =========================================================================

    /**
     * Configuration des types de notifications avec icônes et couleurs
     */
    public static function getTypesConfig(): array
    {
        return [
            'publication_validee' => [
                'icon'  => 'fa-check-circle',
                'color' => 'green',
                'label' => 'Publication validée'
            ],
            'publication_rejetee' => [
                'icon'  => 'fa-times-circle',
                'color' => 'red',
                'label' => 'Publication refusée'
            ],
            'reservation_confirmee' => [
                'icon'  => 'fa-calendar-check',
                'color' => 'blue',
                'label' => 'Réservation confirmée'
            ],
            'reservation_annulee' => [
                'icon'  => 'fa-calendar-times',
                'color' => 'orange',
                'label' => 'Réservation annulée'
            ]
        ];
    }

    // =========================================================================
    // CRUD OPERATIONS
    // =========================================================================

    /**
     * Créer une nouvelle notification
     */
    public function creer(array $data): int
    {
        $notification = [
            'utilisateur_id' => $data['utilisateur_id'],
            'type'           => $data['type'],
            'titre'          => $data['titre'],
            'message'        => $data['message'],
            'lien'           => $data['lien'] ?? null,
            'entite_type'    => $data['entite_type'],
            'entite_id'      => $data['entite_id'],
            'lu'             => 0
        ];

        return $this->create($notification);
    }

    /**
     * Récupérer les notifications d'un utilisateur
     */
    public function getByUtilisateur(int $utilisateurId, array $options = []): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE utilisateur_id = :utilisateur_id";
        $params = ['utilisateur_id' => $utilisateurId];

        // Filtrer par statut lu/non lu
        if (isset($options['lu'])) {
            $sql .= " AND lu = :lu";
            $params['lu'] = (int)$options['lu'];
        }

        // Filtrer par type
        if (!empty($options['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $options['type'];
        }

        // Filtrer par type d'entité
        if (!empty($options['entite_type'])) {
            $sql .= " AND entite_type = :entite_type";
            $params['entite_type'] = $options['entite_type'];
        }

        $sql .= " ORDER BY cree_le DESC";

        // Limiter les résultats
        if (!empty($options['limit'])) {
            $sql .= " LIMIT " . (int)$options['limit'];
        }

        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer une notification par ID
     */
    public function getById(int $id): ?array
    {
        return $this->find($id);
    }

    // =========================================================================
    // COMPTEURS
    // =========================================================================

    /**
     * Compter les notifications non lues d'un utilisateur
     */
    public function countNonLues(int $utilisateurId): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE utilisateur_id = :utilisateur_id AND lu = 0";
        $result = $this->fetch($sql, ['utilisateur_id' => $utilisateurId]);
        return (int)($result['total'] ?? 0);
    }

    /**
     * Compter par type pour un utilisateur
     */
    public function countByType(int $utilisateurId): array
    {
        $sql = "SELECT type, COUNT(*) as total, SUM(CASE WHEN lu = 0 THEN 1 ELSE 0 END) as non_lues
                FROM {$this->table}
                WHERE utilisateur_id = :utilisateur_id
                GROUP BY type";
        return $this->fetchAll($sql, ['utilisateur_id' => $utilisateurId]);
    }

    // =========================================================================
    // ACTIONS
    // =========================================================================

    /**
     * Marquer une notification comme lue
     */
    public function marquerLue(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET lu = 1, modifie_le = NOW() WHERE id = :id";
        $this->query($sql, ['id' => $id]);
        return true;
    }

    /**
     * Marquer toutes les notifications d'un utilisateur comme lues
     */
    public function marquerToutesLues(int $utilisateurId): bool
    {
        $sql = "UPDATE {$this->table} SET lu = 1, modifie_le = NOW() 
                WHERE utilisateur_id = :utilisateur_id AND lu = 0";
        $this->query($sql, ['utilisateur_id' => $utilisateurId]);
        return true;
    }

    /**
     * Supprimer une notification
     */
    public function supprimer(int $id): bool
    {
        return $this->delete($id);
    }

    /**
     * Supprimer toutes les notifications lues d'un utilisateur
     */
    public function supprimerLues(int $utilisateurId): int
    {
        $sql = "DELETE FROM {$this->table} WHERE utilisateur_id = :utilisateur_id AND lu = 1";
        $stmt = $this->query($sql, ['utilisateur_id' => $utilisateurId]);
        return $stmt->rowCount();
    }

    /**
     * Supprimer les vieilles notifications (plus de X jours)
     */
    public function nettoyerAnciennes(int $jours = 90): int
    {
        $sql = "DELETE FROM {$this->table} WHERE cree_le < DATE_SUB(NOW(), INTERVAL :jours DAY)";
        $stmt = $this->query($sql, ['jours' => $jours]);
        return $stmt->rowCount();
    }

    // =========================================================================
    // VÉRIFICATIONS
    // =========================================================================

    /**
     * Vérifier si une notification appartient à un utilisateur
     */
    public function appartientA(int $notificationId, int $utilisateurId): bool
    {
        $sql = "SELECT COUNT(*) as c FROM {$this->table} 
                WHERE id = :id AND utilisateur_id = :utilisateur_id";
        $result = $this->fetch($sql, [
            'id' => $notificationId,
            'utilisateur_id' => $utilisateurId
        ]);
        return ($result['c'] ?? 0) > 0;
    }

    /**
     * Vérifier si une notification existe déjà pour une entité
     * (évite les doublons)
     */
    public function existePour(string $type, string $entiteType, int $entiteId, int $utilisateurId): bool
    {
        $sql = "SELECT COUNT(*) as c FROM {$this->table} 
                WHERE type = :type 
                AND entite_type = :entite_type 
                AND entite_id = :entite_id 
                AND utilisateur_id = :utilisateur_id";
        $result = $this->fetch($sql, [
            'type' => $type,
            'entite_type' => $entiteType,
            'entite_id' => $entiteId,
            'utilisateur_id' => $utilisateurId
        ]);
        return ($result['c'] ?? 0) > 0;
    }
}
