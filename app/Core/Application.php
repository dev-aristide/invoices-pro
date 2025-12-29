<?php
namespace App\Core;

class Application
{
    private static $instance = null;
    private $router;
    private $session;
    private $config;
    private $middlewares = [];
    
    public function __construct()
    {
        self::$instance = $this;
        
        // Charger l'environnement
        $this->loadEnvironment();
        
        // Initialiser les composants
        $this->session = new Session();
        $this->router = new Router();
        $this->config = $this->loadConfig();
        
        // Configurer l'application
        $this->configure();
        
        // Initialiser la base de données
        Database::getInstance();
    }
    
    public static function getInstance()
    {
        return self::$instance;
    }
    
    private function loadEnvironment()
    {
        // Définir le chemin du fichier .env
        $envPath = dirname(__DIR__, 2) . '/.env';
        
        if (file_exists($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            foreach ($lines as $line) {
                // Ignorer les commentaires
                if (strpos(trim($line), '#') === 0) {
                    continue;
                }
                
                // Séparer la clé et la valeur
                list($key, $value) = array_map('trim', explode('=', $line, 2));
                
                // Nettoyer la valeur
                $value = $this->parseEnvValue($value);
                
                // Définir dans l'environnement
                if (!array_key_exists($key, $_ENV)) {
                    $_ENV[$key] = $value;
                    putenv("$key=$value");
                }
            }
        } else {
            throw new \Exception("Fichier .env non trouvé");
        }
    }
    
    private function parseEnvValue($value)
    {
        // Retirer les guillemets
        $value = trim($value);
        
        if (preg_match('/^"(.*)"$/', $value, $matches)) {
            $value = $matches[1];
        } elseif (preg_match('/^\'(.*)\'$/', $value, $matches)) {
            $value = $matches[1];
        }
        
        // Remplacer les variables d'environnement
        $value = preg_replace_callback('/\${([^}]+)}/', function($matches) {
            return getenv($matches[1]) ?: '';
        }, $value);
        
        // Convertir les booléens
        if (strtolower($value) === 'true') return true;
        if (strtolower($value) === 'false') return false;
        if (strtolower($value) === 'null') return null;
        
        // Convertir les nombres
        if (is_numeric($value)) {
            if (strpos($value, '.') !== false) {
                return (float) $value;
            }
            return (int) $value;
        }
        
        return $value;
    }
    
    private function loadConfig()
    {
        return [
            'app' => [
                'name' => getenv('APP_NAME') ?: 'InvoicePro',
                'env' => getenv('APP_ENV') ?: 'production',
                'debug' => filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN) ?: false,
                'url' => rtrim(getenv('APP_URL') ?: 'http://localhost', '/'),
                'timezone' => getenv('APP_TIMEZONE') ?: 'UTC',
                'locale' => getenv('APP_LOCALE') ?: 'fr',
                'currency' => getenv('APP_CURRENCY') ?: 'XOF',
                'version' => '1.0.0'
            ],
            'database' => [
                'host' => getenv('DB_HOST') ?: 'localhost',
                'port' => getenv('DB_PORT') ?: '3306',
                'database' => getenv('DB_DATABASE') ?: 'invoicepro',
                'username' => getenv('DB_USERNAME') ?: 'root',
                'password' => getenv('DB_PASSWORD') ?: '',
                'charset' => 'utf8mb4'
            ],
            'mail' => [
                'driver' => getenv('MAIL_DRIVER') ?: 'smtp',
                'host' => getenv('MAIL_HOST') ?: 'smtp.gmail.com',
                'port' => getenv('MAIL_PORT') ?: 587,
                'username' => getenv('MAIL_USERNAME'),
                'password' => getenv('MAIL_PASSWORD'),
                'encryption' => getenv('MAIL_ENCRYPTION') ?: 'tls',
                'from_address' => getenv('MAIL_FROM_ADDRESS') ?: 'noreply@invoicepro.com',
                'from_name' => getenv('MAIL_FROM_NAME') ?: 'InvoicePro'
            ]
        ];
    }
    
    private function configure()
    {
        // Définir le fuseau horaire
        date_default_timezone_set($this->config['app']['timezone']);
        
        // Définir l'encodage
        mb_internal_encoding('UTF-8');
        
        // Définir le niveau d'erreur
        if ($this->config['app']['debug']) {
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
        } else {
            error_reporting(0);
            ini_set('display_errors', 0);
        }
        
        // Définir la locale
        setlocale(LC_TIME, $this->config['app']['locale'] . '_' . strtoupper($this->config['app']['locale']) . '.UTF-8');
        
        // Démarrer la session
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_lifetime' => 86400, // 24 heures
                'cookie_secure' => isset($_SERVER['HTTPS']),
                'cookie_httponly' => true,
                'use_strict_mode' => true
            ]);
        }
    }
    
    public function addMiddleware($middleware)
    {
        $this->middlewares[] = $middleware;
    }
    
    public function run()
    {
        try {
            // Exécuter les middlewares avant le routeur
            $this->executeMiddlewares();
            
            // Exécuter le routeur
            $this->router->dispatch();
            
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
    
    private function executeMiddlewares()
    {
        foreach ($this->middlewares as $middleware) {
            if (is_string($middleware)) {
                $middleware = new $middleware();
            }
            
            if (method_exists($middleware, 'handle')) {
                $middleware->handle();
            }
        }
    }
    
    private function handleException(\Exception $e)
    {
        $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
        
        http_response_code($statusCode);
        
        if ($this->config['app']['debug']) {
            echo '<h1>Erreur ' . $statusCode . '</h1>';
            echo '<pre>' . $e->getMessage() . '</pre>';
            echo '<pre>' . $e->getTraceAsString() . '</pre>';
        } else {
            // Log l'erreur
            error_log('[' . date('Y-m-d H:i:s') . '] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
            
            // Afficher une page d'erreur
            if (file_exists(dirname(__DIR__) . '/Views/errors/' . $statusCode . '.php')) {
                require dirname(__DIR__) . '/Views/errors/' . $statusCode . '.php';
            } else {
                echo '<h1>Une erreur est survenue</h1>';
                if ($statusCode === 404) {
                    echo '<p>La page demandée n\'existe pas.</p>';
                } else {
                    echo '<p>Veuillez réessayer plus tard.</p>';
                }
            }
        }
        
        exit;
    }
    
    public function getRouter()
    {
        return $this->router;
    }
    
    public function getSession()
    {
        return $this->session;
    }
    
    public function getConfig($key = null)
    {
        if ($key) {
            $keys = explode('.', $key);
            $value = $this->config;
            
            foreach ($keys as $k) {
                if (isset($value[$k])) {
                    $value = $value[$k];
                } else {
                    return null;
                }
            }
            
            return $value;
        }
        
        return $this->config;
    }
    
    public function isDebug()
    {
        return $this->config['app']['debug'];
    }
    
    public function isProduction()
    {
        return $this->config['app']['env'] === 'production';
    }
    
    public function getBaseUrl()
    {
        return $this->config['app']['url'];
    }
    
    public function asset($path)
    {
        return $this->getBaseUrl() . '/assets/' . ltrim($path, '/');
    }
}
