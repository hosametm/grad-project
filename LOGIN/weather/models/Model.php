<?php
/**
 * Base Model Class
 * 
 * Abstract base class for all models providing common database operations.
 */

require_once __DIR__ . '/../config/database.php';

abstract class Model
{
    protected PDO $db;
    protected string $table;
    protected string $primaryKey = 'id';
    
    /**
     * Constructor - Initialize database connection
     */
    public function __construct()
    {
        $this->db = Database::getConnection();
    }
    
    /**
     * Find a record by its primary key
     * 
     * @param int $id The primary key value
     * @return array|null The record or null if not found
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Get all records from the table
     * 
     * @param string $orderBy Column to order by
     * @param string $direction Order direction (ASC or DESC)
     * @return array Array of records
     */
    public function all(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$direction}";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Create a new record
     * 
     * @param array $data Associative array of column => value
     * @return int|false The last insert ID or false on failure
     */
    public function create(array $data): int|false
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute($data)) {
            return (int) $this->db->lastInsertId();
        }
        return false;
    }
    
    /**
     * Update a record
     * 
     * @param int $id The primary key value
     * @param array $data Associative array of column => value to update
     * @return bool True on success, false on failure
     */
    public function update(int $id, array $data): bool
    {
        $setParts = [];
        foreach (array_keys($data) as $column) {
            $setParts[] = "{$column} = :{$column}";
        }
        $setClause = implode(', ', $setParts);
        
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = :id";
        $data['id'] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Delete a record
     * 
     * @param int $id The primary key value
     * @return bool True on success, false on failure
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Find records by a specific column value
     * 
     * @param string $column The column name
     * @param mixed $value The value to search for
     * @return array Array of matching records
     */
    public function findBy(string $column, mixed $value): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['value' => $value]);
        return $stmt->fetchAll();
    }
    
    /**
     * Find a single record by a specific column value
     * 
     * @param string $column The column name
     * @param mixed $value The value to search for
     * @return array|null The record or null if not found
     */
    public function findOneBy(string $column, mixed $value): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :value LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['value' => $value]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Count all records
     * 
     * @return int The count
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return (int) $stmt->fetch()['count'];
    }
    
    /**
     * Count records by a specific column value
     * 
     * @param string $column The column name
     * @param mixed $value The value to count
     * @return int The count
     */
    public function countBy(string $column, mixed $value): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE {$column} = :value";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['value' => $value]);
        return (int) $stmt->fetch()['count'];
    }
}
