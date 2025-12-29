<?php
namespace App\Config;

use PDO;
use PDOException;
use Dotenv\Dotenv;

class Database
{
    private static $instance = null;
    private $connection;
    private $config;
    
    private function __construct()
    {
        $this->loadConfig();
        $this->connect();
    }
    
    /**
     * Charger la configuration de la base de données
     */
    private function loadConfig(): void
    {
        // Charger les variables d'environnement
        $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
        $dotenv->load();
        
        $this->config = [
            'driver'    => $_ENV['DB_DRIVER'] ?? 'mysql',
            'host'      => $_ENV['DB_HOST'] ?? 'localhost',
            'port'      => $_ENV['DB_PORT'] ?? 3306,
            'database'  => $_ENV['DB_DATABASE'] ?? 'invoicepro',
            'username'  => $_ENV['DB_USERNAME'] ?? 'root',
            'password'  => $_ENV['DB_PASSWORD'] ?? '',
            'charset'   => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
            'collation' => $_ENV['DB_COLLATION'] ?? 'utf8mb4_unicode_ci',
            'prefix'    => $_ENV['DB_PREFIX'] ?? '',
            'engine'    => $_ENV['DB_ENGINE'] ?? 'InnoDB',
            
            // Options PDO
            'options' => [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . ($_ENV['DB_CHARSET'] ?? 'utf8mb4') . 
                                               " COLLATE " . ($_ENV['DB_COLLATION'] ?? 'utf8mb4_unicode_ci'),
                PDO::MYSQL_ATTR_SSL_CA       => $_ENV['DB_SSL_CA'] ?? null,
                PDO::MYSQL_ATTR_SSL_KEY      => $_ENV['DB_SSL_KEY'] ?? null,
                PDO::MYSQL_ATTR_SSL_CERT     => $_ENV['DB_SSL_CERT'] ?? null,
                PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => 
                    filter_var($_ENV['DB_SSL_VERIFY'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ]
        ];
    }
    
    /**
     * Établir la connexion à la base de données
     */
    private function connect(): void
    {
        try {
            $dsn = $this->buildDsn();
            
            $this->connection = new PDO(
                $dsn,
                $this->config['username'],
                $this->config['password'],
                $this->config['options']
            );
            
            // Configuration supplémentaire
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Timezone par défaut
            $timezone = $_ENV['APP_TIMEZONE'] ?? 'Africa/Abidjan';
            $this->connection->exec("SET time_zone = '$timezone'");
            
            // Isolation level
            $isolation = $_ENV['DB_ISOLATION_LEVEL'] ?? 'READ COMMITTED';
            $this->connection->exec("SET SESSION TRANSACTION ISOLATION LEVEL $isolation");
            
            // Log de connexion réussie
            error_log("✅ Connexion à la base de données établie: " . $this->config['database']);
            
        } catch (PDOException $e) {
            $this->handleConnectionError($e);
        }
    }
    
    /**
     * Construire le DSN (Data Source Name)
     */
    private function buildDsn(): string
    {
        $driver = $this->config['driver'];
        $host = $this->config['host'];
        $port = $this->config['port'];
        $database = $this->config['database'];
        $charset = $this->config['charset'];
        
        switch ($driver) {
            case 'mysql':
                return "mysql:host=$host;port=$port;dbname=$database;charset=$charset";
                
            case 'pgsql':
                return "pgsql:host=$host;port=$port;dbname=$database";
                
            case 'sqlite':
                $path = dirname(__DIR__, 2) . '/database/' . $database . '.sqlite';
                return "sqlite:$path";
                
            case 'sqlsrv':
                return "sqlsrv:Server=$host,$port;Database=$database";
                
            default:
                throw new PDOException("Driver de base de données non supporté: $driver");
        }
    }
    
    /**
     * Gérer les erreurs de connexion
     */
    private function handleConnectionError(PDOException $e): void
    {
        $errorCode = $e->getCode();
        $errorMessage = $e->getMessage();
        
        // Log d'erreur détaillé
        error_log("❌ Erreur de connexion à la base de données:");
        error_log("Code: $errorCode");
        error_log("Message: $errorMessage");
        error_log("Configuration: " . json_encode($this->config, JSON_PRETTY_PRINT));
        
        // Messages d'erreur utilisateur-friendly
        $userMessages = [
            1044 => "Accès refusé à la base de données. Vérifiez les identifiants.",
            1045 => "Identifiants de connexion incorrects.",
            1049 => "Base de données introuvable: {$this->config['database']}",
            2002 => "Impossible de se connecter au serveur MySQL.",
            2006 => "Le serveur MySQL a disparu.",
            2013 => "Perte de connexion au serveur MySQL.",
        ];
        
        $userMessage = $userMessages[$errorCode] ?? 
                      "Erreur de connexion à la base de données: " . $errorMessage;
        
        // Mode développement vs production
        if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
            die("<h1>Erreur de base de données</h1>
                <p><strong>Message:</strong> $userMessage</p>
                <p><strong>Détails:</strong> $errorMessage</p>
                <p><strong>Code:</strong> $errorCode</p>
                <pre>Configuration: " . print_r($this->config, true) . "</pre>");
        } else {
            // En production, afficher un message générique
            die("<h1>Erreur de base de données</h1>
                <p>Une erreur est survenue lors de la connexion à la base de données.</p>
                <p>Veuillez réessayer plus tard ou contacter l'administrateur.</p>");
        }
    }
    
    /**
     * Obtenir l'instance singleton
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Obtenir la connexion PDO
     */
    public static function getConnection(): PDO
    {
        return self::getInstance()->connection;
    }
    
    /**
     * Obtenir la configuration
     */
    public static function getConfig(): array
    {
        return self::getInstance()->config;
    }
    
    /**
     * Vérifier si la connexion est active
     */
    public static function isConnected(): bool
    {
        try {
            $connection = self::getConnection();
            return $connection->query('SELECT 1')->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Démarrer une transaction
     */
    public static function beginTransaction(): bool
    {
        return self::getConnection()->beginTransaction();
    }
    
    /**
     * Valider une transaction
     */
    public static function commit(): bool
    {
        return self::getConnection()->commit();
    }
    
    /**
     * Annuler une transaction
     */
    public static function rollBack(): bool
    {
        return self::getConnection()->rollBack();
    }
    
    /**
     * Exécuter une requête SQL
     */
    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    /**
     * Récupérer une seule ligne
     */
    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $result = $stmt->fetch();
        $stmt->closeCursor();
        return $result ?: null;
    }
    
    /**
     * Récupérer toutes les lignes
     */
    public static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::query($sql, $params);
        $results = $stmt->fetchAll();
        $stmt->closeCursor();
        return $results;
    }
    
    /**
     * Exécuter une requête et retourner le nombre de lignes affectées
     */
    public static function execute(string $sql, array $params = []): int
    {
        $stmt = self::query($sql, $params);
        $rowCount = $stmt->rowCount();
        $stmt->closeCursor();
        return $rowCount;
    }
    
    /**
     * Insérer une ligne et retourner l'ID
     */
    public static function insert(string $table, array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute(array_values($data));
        
        return (int) self::getConnection()->lastInsertId();
    }
    
    /**
     * Mettre à jour une ou plusieurs lignes
     */
    public static function update(string $table, array $data, array $conditions): int
    {
        $setClause = implode(', ', array_map(function($col) {
            return "$col = ?";
        }, array_keys($data)));
        
        $whereClause = implode(' AND ', array_map(function($col) {
            return "$col = ?";
        }, array_keys($conditions)));
        
        $sql = "UPDATE $table SET $setClause WHERE $whereClause";
        
        $params = array_merge(array_values($data), array_values($conditions));
        
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->rowCount();
    }
    
    /**
     * Supprimer une ou plusieurs lignes
     */
    public static function delete(string $table, array $conditions): int
    {
        $whereClause = implode(' AND ', array_map(function($col) {
            return "$col = ?";
        }, array_keys($conditions)));
        
        $sql = "DELETE FROM $table WHERE $whereClause";
        
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute(array_values($conditions));
        
        return $stmt->rowCount();
    }
    
    /**
     * Vérifier si une table existe
     */
    public static function tableExists(string $table): bool
    {
        $driver = self::getConfig()['driver'];
        
        switch ($driver) {
            case 'mysql':
                $sql = "SHOW TABLES LIKE ?";
                break;
            case 'pgsql':
                $sql = "SELECT EXISTS (SELECT FROM information_schema.tables WHERE table_name = ?)";
                break;
            case 'sqlite':
                $sql = "SELECT name FROM sqlite_master WHERE type='table' AND name=?";
                break;
            default:
                return false;
        }
        
        $result = self::fetch($sql, [$table]);
        return !empty($result);
    }
    
    /**
     * Obtenir la structure d'une table
     */
    public static function tableStructure(string $table): array
    {
        $driver = self::getConfig()['driver'];
        
        switch ($driver) {
            case 'mysql':
                $sql = "DESCRIBE $table";
                break;
            case 'pgsql':
                $sql = "SELECT column_name, data_type, is_nullable, column_default 
                       FROM information_schema.columns 
                       WHERE table_name = ? 
                       ORDER BY ordinal_position";
                return self::fetchAll($sql, [$table]);
            case 'sqlite':
                $sql = "PRAGMA table_info($table)";
                break;
            default:
                return [];
        }
        
        return self::fetchAll($sql);
    }
    
    /**
     * Backup de la base de données
     */
    public static function backup(string $backupPath = null): string
    {
        $config = self::getConfig();
        $driver = $config['driver'];
        
        if ($driver !== 'mysql') {
            throw new \Exception("Le backup n'est supporté que pour MySQL");
        }
        
        if (!$backupPath) {
            $backupPath = dirname(__DIR__, 2) . '/storage/backups/' . 
                         date('Y-m-d_H-i-s') . '_backup.sql';
        }
        
        // Créer le répertoire de backup s'il n'existe pas
        $backupDir = dirname($backupPath);
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        // Commande mysqldump
        $command = sprintf(
            'mysqldump --user=%s --password=%s --host=%s --port=%s %s > %s',
            escapeshellarg($config['username']),
            escapeshellarg($config['password']),
            escapeshellarg($config['host']),
            escapeshellarg($config['port']),
            escapeshellarg($config['database']),
            escapeshellarg($backupPath)
        );
        
        // Exécuter le backup
        exec($command, $output, $returnVar);
        
        if ($returnVar !== 0) {
            throw new \Exception("Échec du backup de la base de données");
        }
        
        return $backupPath;
    }
    
    /**
     * Optimiser les tables
     */
    public static function optimize(): bool
    {
        try {
            $tables = self::fetchAll("SHOW TABLES");
            
            foreach ($tables as $table) {
                $tableName = reset($table);
                self::query("OPTIMIZE TABLE $tableName");
            }
            
            return true;
        } catch (PDOException $e) {
            error_log("Erreur lors de l'optimisation: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Vérifier l'intégrité de la base de données
     */
    public static function checkIntegrity(): array
    {
        $results = [
            'tables' => [],
            'errors' => [],
            'warnings' => []
        ];
        
        try {
            // Vérifier les tables
            $tables = self::fetchAll("SHOW TABLES");
            
            foreach ($tables as $table) {
                $tableName = reset($table);
                
                // Vérifier la structure
                $checkResult = self::fetch("CHECK TABLE $tableName");
                
                if ($checkResult && $checkResult['Msg_type'] === 'error') {
                    $results['errors'][] = [
                        'table' => $tableName,
                        'message' => $checkResult['Msg_text']
                    ];
                } elseif ($checkResult && $checkResult['Msg_type'] === 'warning') {
                    $results['warnings'][] = [
                        'table' => $tableName,
                        'message' => $checkResult['Msg_text']
                    ];
                }
                
                // Informations sur la table
                $tableInfo = self::fetch("SHOW TABLE STATUS LIKE ?", [$tableName]);
                $results['tables'][$tableName] = $tableInfo;
            }
            
            return $results;
        } catch (PDOException $e) {
            error_log("Erreur lors de la vérification d'intégrité: " . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }
    
    /**
     * Migrations et seeds
     */
    public static function runMigration(string $migrationFile): bool
    {
        if (!file_exists($migrationFile)) {
            throw new \Exception("Fichier de migration introuvable: $migrationFile");
        }
        
        $sql = file_get_contents($migrationFile);
        
        try {
            self::beginTransaction();
            self::getConnection()->exec($sql);
            self::commit();
            return true;
        } catch (PDOException $e) {
            self::rollBack();
            throw new \Exception("Erreur de migration: " . $e->getMessage());
        }
    }
}

// Initialisation automatique de la connexion
Database::getInstance();
