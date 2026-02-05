<?php

require_once __DIR__ . '/Tdw_Model.php';

/**
 * UserModel - Gestion des utilisateurs
 */
class UserModel extends Tdw_Model
{
    protected $table = 'utilisateurs';
    protected $primaryKey = 'id';
    protected $fillable = [
        'username',
        'password',
        'email',
        'nom',
        'prenom',
        'url_photo',
        'role',
        'grade',
        'biographie',
        'domaine_recherche',
        'equipe_id',
        'poste_organigramme',
        'status'
    ];

    // =========================================================================
    // BUSINESS LOGIC METHODS
    // =========================================================================

    /**
     * Compter tous les utilisateurs
     */
    public function countAll()
    {
        return $this->count();
    }

    /**
     * Récupérer tous les utilisateurs avec filtres
     */
    public function getAll($filters = [])
    {
        $sql = "SELECT u.*, 
                (SELECT COUNT(*) FROM publication_auteur pa WHERE pa.utilisateur_id = u.id) as nb_publications
                FROM {$this->table} u 
                WHERE 1=1";
        $params = [];

        if (!empty($filters['role'])) {
            $sql .= " AND u.role = :role";
            $params['role'] = $filters['role'];
        }

        if (!empty($filters['status'])) {
            $sql .= " AND u.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['equipe_id'])) {
            $sql .= " AND u.equipe_id = :equipe_id";
            $params['equipe_id'] = $filters['equipe_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (u.nom LIKE :search1 OR u.prenom LIKE :search2 OR u.username LIKE :search3)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params['search1'] = $searchTerm;
            $params['search2'] = $searchTerm;
            $params['search3'] = $searchTerm;
        }

        if (!empty($filters['grade'])) {
            $sql .= " AND u.grade = :grade";
            $params['grade'] = $filters['grade'];
        }

        if (!empty($filters['domaine'])) {
            $sql .= " AND u.domaine_recherche = :domaine";
            $params['domaine'] = $filters['domaine'];
        }

        // Tri
        $sort = $filters['sort'] ?? 'nom_asc';
        switch ($sort) {
            case 'pubs_desc':
                $sql .= " ORDER BY nb_publications DESC";
                break;
            case 'pubs_asc':
                $sql .= " ORDER BY nb_publications ASC";
                break;
            case 'nom_desc':
                $sql .= " ORDER BY u.nom DESC, u.prenom DESC";
                break;
            case 'nom_asc':
            default:
                $sql .= " ORDER BY u.nom ASC, u.prenom ASC";
                break;
        }

        return $this->fetchAll($sql, $params);
    }

    /**
     * Récupérer les valeurs distinctes pour filtres
     */
    public function getDistinctValues($column)
    {
        $allowed = ['grade', 'domaine_recherche', 'role', 'status'];
        if (!in_array($column, $allowed)) {
            return [];
        }

        $sql = "SELECT DISTINCT $column FROM {$this->table} WHERE $column IS NOT NULL AND $column != '' ORDER BY $column";
        return $this->fetchAll($sql);
    }

    /**
     * Récupérer un utilisateur par ID
     */
    public function getById($id)
    {
        return $this->find((int)$id);
    }

    /**
     * Récupérer un utilisateur par email
     */
    public function getByEmail($email)
    {
        return $this->findOne(['email' => $email]);
    }

    /**
     * Récupérer un utilisateur par username
     */
    public function getByUsername($username)
    {
        return $this->findOne(['username' => $username]);
    }

    /**
     * Authentification avec vérification du hash du mot de passe
     */
    public function authenticate($username, $password)
    {
        // Récupérer l'utilisateur par username et statut actif
        $sql = "SELECT * FROM {$this->table} WHERE username = :username AND status = 'ACTIVE'";
        $user = $this->fetch($sql, ['username' => $username]);

        // Vérifier si l'utilisateur existe et si le mot de passe correspond au hash
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return null;
    }

    /**
     * Hasher un mot de passe avec bcrypt
     */
    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Mettre à jour le mot de passe d'un utilisateur (hashé)
     */
    public function updatePassword($userId, $newPassword)
    {
        return $this->update((int)$userId, [
            'password' => self::hashPassword($newPassword)
        ]);
    }

    /**
     * Migrer les mots de passe en clair vers des hashs
     * À utiliser une seule fois pour convertir les anciens mots de passe
     */
    public function migratePasswords()
    {
        $sql = "SELECT id, password FROM {$this->table} WHERE password NOT LIKE '\$2y\$%'";
        $users = $this->fetchAll($sql);
        $count = 0;

        foreach ($users as $user) {
            // Ne hasher que si ce n'est pas déjà un hash bcrypt
            if (strpos($user['password'], '$2y$') !== 0) {
                $this->update($user['id'], [
                    'password' => self::hashPassword($user['password'])
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Récupérer les membres d'une équipe
     */
    public function getByEquipe($equipe_id)
    {
        return $this->findAll(['equipe_id' => $equipe_id], 'nom ASC, prenom ASC');
    }

    /**
     * Compter les publications d'un utilisateur
     */
    public function countPublications($utilisateur_id)
    {
        $sql = "SELECT COUNT(*) as total FROM publication_auteur WHERE utilisateur_id = :id";
        $result = $this->fetch($sql, ['id' => $utilisateur_id]);
        return $result['total'] ?? 0;
    }

    /**
     * Récupérer les projets d'un utilisateur
     */
    public function getProjets($utilisateur_id)
    {
        $sql = "SELECT p.* FROM projets p 
                INNER JOIN projet_membres pm ON p.id = pm.projet_id 
                WHERE pm.utilisateur_id = :id";
        return $this->fetchAll($sql, ['id' => $utilisateur_id]);
    }

    /**
     * Statistiques d'un utilisateur
     */
    public function getStatistiques($utilisateur_id)
    {
        $stats = [
            'nb_projets' => 0,
            'nb_publications' => 0,
            'nb_reservations' => 0
        ];

        // Nombre de projets
        $sql = "SELECT COUNT(*) as total FROM projet_membres WHERE utilisateur_id = :id";
        $result = $this->fetch($sql, ['id' => $utilisateur_id]);
        $stats['nb_projets'] = $result['total'] ?? 0;

        // Nombre de publications
        $stats['nb_publications'] = $this->countPublications($utilisateur_id);

        // Nombre de réservations
        $sql = "SELECT COUNT(*) as total FROM reservations WHERE utilisateur_id = :id";
        $result = $this->fetch($sql, ['id' => $utilisateur_id]);
        $stats['nb_reservations'] = $result['total'] ?? 0;

        return $stats;
    }

    /**
     * Organigramme
     */
    public function getOrganigramme()
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE poste_organigramme IS NOT NULL 
                ORDER BY FIELD(poste_organigramme, 'Directeur', 'Directeur adjoint', 'Chef de département', 'Membre')";
        return $this->fetchAll($sql);
    }

    /**
     * Responsables potentiels pour projets
     */
    public function getResponsablesPotentiels()
    {
        $sql = "SELECT id, nom, prenom, grade 
                FROM {$this->table} 
                WHERE grade IN ('MCA', 'Professeur', 'Professor', 'Maitre de conference A','Maître de Conférences A') 
                ORDER BY nom ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Mettre à jour l'équipe d'un utilisateur
     */
    public function updateEquipe($userId, $equipeId)
    {
        return $this->update((int)$userId, ['equipe_id' => $equipeId]);
    }

    /**
     * Utilisateurs sans équipe
     */
    public function getUsersWithoutEquipe()
    {
        $sql = "SELECT * FROM {$this->table} WHERE equipe_id IS NULL ORDER BY nom, prenom";
        return $this->fetchAll($sql);
    }
}
