<?php
namespace App\Core;

use PDO;
use PDOException;
use Exception;

class Database
{
    private static $instance = null;
    private $connection;
    private $queryCount = 0;
    private $queriesLog = [];
    
    private function __construct()
    {
        $this->connect();
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function connect()
    {
        $config = [
            'host' => getenv('DB_HOST') ?: 'localhost',
            'port' => getenv('DB_PORT') ?: '3306',
            'database' => getenv('DB_DATABASE') ?: 'invoicepro',
            'username' => getenv('DB_USERNAME') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: '',
            'charset' => 'utf8mb4'
        ];
        
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_PERSISTENT => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            PDO::MYSQL_ATTR_FOUND_ROWS => true,
            PDO::MYSQL_ATTR_LOCAL_INFILE => true,
            PDO::ATTR_STRINGIFY_FETCHES => false
        ];
        
        try {
            $this->connection = new PDO($dsn, $config['username'], $config['password'], $options);
            
            // Options supplémentaires pour MySQL
            $this->connection->exec("SET time_zone = '+00:00'");
            $this->connection->exec("SET sql_mode = 'STRICT_TRANS_TABLES,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION'");
            
        } catch (PDOException $e) {
            throw new Exception("Erreur de connexion à la base de données: " . $e->getMessage());
        }
    }
    
    public function getConnection()
    {
        return $this->connection;
    }
    
    public function query($sql, $params = [])
    {
        $this->queryCount++;
        
        if (Application::getInstance()->isDebug()) {
            $startTime = microtime(true);
        }
        
        try {
            $stmt = $this->connection->prepare($sql);
            
            // Convertir les booléens en entiers pour MySQL
            foreach ($params as $key => $value) {
                if (is_bool($value)) {
                    $params[$key] = (int) $value;
                }
            }
            
            $stmt->execute($params);
            
            if (Application::getInstance()->isDebug()) {
                $endTime = microtime(true);
                $executionTime = round(($endTime - $startTime) * 1000, 2);
                
                $this->queriesLog[] = [
                    'query' => $sql,
                    'params' => $params,
                    'time' => $executionTime,
                    'rows' => $stmt->rowCount()
                ];
            }
            
            return $stmt;
            
        } catch (PDOException $e) {
            $this->handleQueryError($e, $sql, $params);
        }
    }
    
    private function handleQueryError(PDOException $e, $sql, $params)
    {
        $errorInfo = [
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
            'sql' => $sql,
            'params' => $params,
            'trace' => $e->getTraceAsString()
        ];
        
        // Log l'erreur
        error_log('Database Error: ' . json_encode($errorInfo, JSON_PRETTY_PRINT));
        
        // Afficher l'erreur en mode debug
        if (Application::getInstance()->isDebug()) {
            throw new Exception("Erreur SQL: " . $e->getMessage() . "\nSQL: " . $sql);
        } else {
            throw new Exception("Une erreur de base de données est survenue.");
        }
    }
    
    public function select($table, $conditions = [], $orderBy = '', $limit = null, $offset = 0)
    {
        $sql = "SELECT * FROM {$table}";
        $params = [];
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                if (is_array($value)) {
                    // IN clause
                    $placeholders = implode(',', array_fill(0, count($value), '?'));
                    $whereClauses[] = "{$field} IN ({$placeholders})";
                    $params = array_merge($params, $value);
                } else {
                    $whereClauses[] = "{$field} = ?";
                    $params[] = $value;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        if (!empty($orderBy)) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        if ($limit !== null) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = (int) $limit;
            $params[] = (int) $offset;
        }
        
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    public function insert($table, $data)
    {
        if (empty($data)) {
            throw new Exception("Aucune donnée à insérer");
        }
        
        $fields = array_keys($data);
        $placeholders = implode(',', array_fill(0, count($fields), '?'));
        
        $sql = "INSERT INTO {$table} (" . implode(',', $fields) . ") VALUES ({$placeholders})";
        
        $stmt = $this->query($sql, array_values($data));
        
        return $this->connection->lastInsertId();
    }
    
    public function update($table, $data, $conditions)
    {
        if (empty($data)) {
            throw new Exception("Aucune donnée à mettre à jour");
        }
        
        $setClauses = [];
        $params = [];
        
        foreach ($data as $field => $value) {
            $setClauses[] = "{$field} = ?";
            $params[] = $value;
        }
        
        $whereClauses = [];
        foreach ($conditions as $field => $value) {
            $whereClauses[] = "{$field} = ?";
            $params[] = $value;
        }
        
        $sql = "UPDATE {$table} SET " . implode(', ', $setClauses) . 
               " WHERE " . implode(' AND ', $whereClauses);
        
        $stmt = $this->query($sql, $params);
        
        return $stmt->rowCount();
    }
    
    public function delete($table, $conditions)
    {
        if (empty($conditions)) {
            throw new Exception("Conditions de suppression non spécifiées");
        }
        
        $whereClauses = [];
        $params = [];
        
        foreach ($conditions as $field => $value) {
            $whereClauses[] = "{$field} = ?";
            $params[] = $value;
        }
        
        $sql = "DELETE FROM {$table} WHERE " . implode(' AND ', $whereClauses);
        
        $stmt = $this->query($sql, $params);
        
        return $stmt->rowCount();
    }
    
    public function exists($table, $conditions)
    {
        $result = $this->select($table, $conditions, '', 1);
        return !empty($result);
    }
    
    public function count($table, $conditions = [])
    {
        $sql = "SELECT COUNT(*) as count FROM {$table}";
        $params = [];
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "{$field} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $stmt = $this->query($sql, $params);
        $result = $stmt->fetch();
        
        return (int) $result['count'];
    }
    
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }
    
    public function commit()
    {
        return $this->connection->commit();
    }
    
    public function rollBack()
    {
        return $this->connection->rollBack();
    }
    
    public function quote($value)
    {
        return $this->connection->quote($value);
    }
    
    public function getQueryCount()
    {
        return $this->queryCount;
    }
    
    public function getQueriesLog()
    {
        return $this->queriesLog;
    }
    
    public function getDatabaseName()
    {
        $stmt = $this->query("SELECT DATABASE() as dbname");
        $result = $stmt->fetch();
        return $result['dbname'];
    }
    
    public function backup($filepath)
    {
        $database = $this->getDatabaseName();
        $config = [
            'host' => getenv('DB_HOST') ?: 'localhost',
            'username' => getenv('DB_USERNAME') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: ''
        ];
        
        $command = sprintf(
            'mysqldump -h %s -u %s -p%s %s > %s',
            escapeshellarg($config['host']),
            escapeshellarg($config['username']),
            escapeshellarg($config['password']),
            escapeshellarg($database),
            escapeshellarg($filepath)
        );
        
        exec($command, $output, $returnVar);
        
        return $returnVar === 0;
    }
    
    public function restore($filepath)
    {
        $database = $this->getDatabaseName();
        $config = [
            'host' => getenv('DB_HOST') ?: 'localhost',
            'username' => getenv('DB_USERNAME') ?: 'root',
            'password' => getenv('DB_PASSWORD') ?: ''
        ];
        
        $command = sprintf(
            'mysql -h %s -u %s -p%s %s < %s',
            escapeshellarg($config['host']),
            escapeshellarg($config['username']),
            escapeshellarg($config['password']),
            escapeshellarg($database),
            escapeshellarg($filepath)
        );
        
        exec($command, $output, $returnVar);
        
        return $returnVar === 0;
    }
}
