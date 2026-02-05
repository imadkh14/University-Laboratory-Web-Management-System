<?php

/**
 * Tdw_Model - Base Model Class (Active Record Pattern)
 * 
 * Provides generic CRUD methods and PDO connection management.
 * All child models should extend this class.
 */
abstract class Tdw_Model
{
    private $dbname;
    private $host;
    private $user;
    private $password;

    protected static $conn = null;

    // Active Record Properties - Define in child classes
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];

    /**
     * Constructor - Loads database configuration
     */
    public function __construct()
    {
        // Load configuration file
        $configFile = __DIR__ . '/../../config/config.php';
        if (!file_exists($configFile)) {
            die("Erreur: Le fichier config.php est manquant. Copiez config.example.php vers config.php et configurez vos identifiants.");
        }
        require_once $configFile;

        $this->host = DB_HOST;
        $this->dbname = DB_NAME;
        $this->user = DB_USER;
        $this->password = DB_PASS;
    }

    /**
     * Establishes or retrieves the database connection (Singleton).
     * @return PDO
     */
    public function connect()
    {
        if (self::$conn === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            try {
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                self::$conn = new PDO($dsn, $this->user, $this->password, $options);
            } catch (PDOException $ex) {
                die("Erreur de connexion : " . $ex->getMessage());
            }
        }
        return self::$conn;
    }

    protected function disconnect()
    {
        self::$conn = null;
    }

    /**
     * Executes a raw SQL query with bound parameters.
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     */
    public function query(string $sql, array $params = [])
    {
        $db = $this->connect();
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // =========================================================================
    // GENERIC CRUD METHODS (Active Record)
    // =========================================================================

    /**
     * Find all records matching conditions.
     * @param array $conditions ['column' => 'value']
     * @param string|null $orderBy 'column ASC'
     * @param int|null $limit
     * @return array
     */
    public function findAll(array $conditions = [], ?string $orderBy = null, ?int $limit = null)
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $key => $value) {
                $clauses[] = "$key = :$key";
                $params[$key] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }

        if ($orderBy) {
            $sql .= " ORDER BY $orderBy";
        }

        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }

        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Find a single record by its primary key.
     * @param int $id
     * @return array|false
     */
    public function find(int $id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        return $this->query($sql, ['id' => $id])->fetch();
    }

    /**
     * Find the first record matching conditions.
     * @param array $conditions
     * @return array|false
     */
    public function findOne(array $conditions = [])
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $key => $value) {
                $clauses[] = "$key = :$key";
                $params[$key] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }

        $sql .= " LIMIT 1";

        return $this->query($sql, $params)->fetch();
    }

    /**
     * Count records matching conditions.
     * @param array $conditions
     * @return int
     */
    public function count(array $conditions = [])
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $key => $value) {
                $clauses[] = "$key = :$key";
                $params[$key] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }

        $result = $this->query($sql, $params)->fetch();
        return (int)($result['total'] ?? 0);
    }

    /**
     * Create a new record.
     * @param array $data
     * @return int|false Last Insert ID or false on failure
     */
    public function create(array $data)
    {
        $data = $this->filterFillable($data);
        if (empty($data)) {
            return false;
        }

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";

        $this->query($sql, $data);
        return (int)$this->connect()->lastInsertId();
    }

    /**
     * Update an existing record.
     * @param int $id
     * @param array $data
     * @return int Number of affected rows
     */
    public function update(int $id, array $data)
    {
        $data = $this->filterFillable($data);
        if (empty($data)) {
            return 0;
        }

        $sets = [];
        foreach ($data as $key => $value) {
            $sets[] = "$key = :$key";
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE {$this->primaryKey} = :primaryKey";

        $data['primaryKey'] = $id;

        return $this->query($sql, $data)->rowCount();
    }

    /**
     * Delete a record.
     * @param int $id
     * @return int Number of affected rows
     */
    public function delete(int $id)
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        return $this->query($sql, ['id' => $id])->rowCount();
    }

    /** 
     * Execute a callback within a database transaction.
     * @param callable $callback
     * @return mixed
     * @throws Exception
     */
    public function transaction(callable $callback)
    {
        $db = $this->connect();
        try {
            $db->beginTransaction();
            $result = $callback($this);
            $db->commit();
            return $result;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    /**
     * garde uniquement les champs autorisés ($fillable) avant d’écrire en base de données.
     * @param array $data
     * @return array
     */
    protected function filterFillable(array $data)
    {
        if (empty($this->fillable)) {
            return $data;
        }
        return array_intersect_key($data, array_flip($this->fillable));
    }

    // =========================================================================
    // LEGACY METHODS (For Backward Compatibility)
    // =========================================================================

    protected function execute($sql, $params = [])
    {
        $this->query($sql, $params);
        return true;
    }

    protected function fetchAll($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }

    protected function fetch($sql, $params = [])
    {
        return $this->query($sql, $params)->fetch();
    }

    /**
     * Get the last inserted ID
     * @return string
     */
    protected function lastInsertId()
    {
        return $this->connect()->lastInsertId();
    }
}
