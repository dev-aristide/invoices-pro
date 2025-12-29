<?php
namespace App\Core;

class Session
{
    private static $instance = null;
    private $sessionLifetime = 86400; // 24 heures en secondes
    private $flashKey = '_flash';
    private $csrfKey = '_csrf_token';
    
    private function __construct()
    {
        $this->start();
        $this->cleanup();
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => $this->sessionLifetime,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'] ?? '',
                'secure' => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
            
            session_name('INVOICEPRO_SESSID');
            session_start();
            
            // Régénérer l'ID de session périodiquement pour la sécurité
            if (!isset($_SESSION['_created'])) {
                $_SESSION['_created'] = time();
            } elseif (time() - $_SESSION['_created'] > 1800) { // 30 minutes
                session_regenerate_id(true);
                $_SESSION['_created'] = time();
            }
        }
    }
    
    private function cleanup()
    {
        // Nettoyer les anciennes données flash
        if (isset($_SESSION[$this->flashKey]['old'])) {
            foreach ($_SESSION[$this->flashKey]['old'] as $key) {
                unset($_SESSION[$key]);
            }
            unset($_SESSION[$this->flashKey]['old']);
        }
        
        // Déplacer les données flash 'new' vers 'old'
        if (isset($_SESSION[$this->flashKey]['new'])) {
            $_SESSION[$this->flashKey]['old'] = $_SESSION[$this->flashKey]['new'];
            unset($_SESSION[$this->flashKey]['new']);
        }
    }
    
    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }
    
    public function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }
    
    public function has($key)
    {
        return isset($_SESSION[$key]);
    }
    
    public function remove($key)
    {
        unset($_SESSION[$key]);
    }
    
    public function all()
    {
        return $_SESSION;
    }
    
    public function destroy()
    {
        // Supprimer toutes les données de session
        $_SESSION = [];
        
        // Supprimer le cookie de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        
        // Détruire la session
        session_destroy();
    }
    
    public function regenerate($deleteOld = true)
    {
        session_regenerate_id($deleteOld);
        $_SESSION['_created'] = time();
    }
    
    public function setFlash($key, $value)
    {
        if (!isset($_SESSION[$this->flashKey]['new'])) {
            $_SESSION[$this->flashKey]['new'] = [];
        }
        
        $_SESSION[$this->flashKey]['new'][] = $key;
        $_SESSION[$key] = $value;
    }
    
    public function getFlash($key, $default = null)
    {
        $value = $_SESSION[$key] ?? $default;
        
        // Marquer pour suppression
        if (isset($_SESSION[$key])) {
            if (!isset($_SESSION[$this->flashKey]['old'])) {
                $_SESSION[$this->flashKey]['old'] = [];
            }
            $_SESSION[$this->flashKey]['old'][] = $key;
        }
        
        return $value;
    }
    
    public function hasFlash($key)
    {
        return isset($_SESSION[$key]);
    }
    
    public function flash($type, $message)
    {
        $this->setFlash($type, $message);
    }
    
    public function getFlashes()
    {
        $flashes = [];
        
        if (isset($_SESSION[$this->flashKey]['old'])) {
            foreach ($_SESSION[$this->flashKey]['old'] as $key) {
                if (isset($_SESSION[$key])) {
                    $flashes[$key] = $_SESSION[$key];
                }
            }
        }
        
        return $flashes;
    }
    
    public function csrfToken()
    {
        if (!isset($_SESSION[$this->csrfKey])) {
            $_SESSION[$this->csrfKey] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION[$this->csrfKey];
    }
    
    public function csrfField()
    {
        $token = $this->csrfToken();
        return '<input type="hidden" name="_token" value="' . htmlspecialchars($token) . '">';
    }
    
    public function verifyCsrfToken($token = null)
    {
        if ($token === null) {
            $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        }
        
        if ($token === null) {
            return false;
        }
        
        if (!isset($_SESSION[$this->csrfKey])) {
            return false;
        }
        
        return hash_equals($_SESSION[$this->csrfKey], $token);
    }
    
    public function setUser($userData)
    {
        $_SESSION['user'] = $userData;
        $_SESSION['user_id'] = $userData['id'] ?? null;
        $_SESSION['user_role'] = $userData['role'] ?? null;
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_last_activity'] = time();
    }
    
    public function getUser()
    {
        return $_SESSION['user'] ?? null;
    }
    
    public function getUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }
    
    public function getUserRole()
    {
        return $_SESSION['user_role'] ?? null;
    }
    
    public function isLoggedIn()
    {
        if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
            return false;
        }
        
        // Vérifier l'inactivité
        $maxInactivity = 3600; // 1 heure
        if (isset($_SESSION['user_last_activity']) && 
            (time() - $_SESSION['user_last_activity'] > $maxInactivity)) {
            $this->logout();
            return false;
        }
        
        // Mettre à jour le temps d'activité
        $_SESSION['user_last_activity'] = time();
        
        return true;
    }
    
    public function logout()
    {
        unset($_SESSION['user']);
        unset($_SESSION['user_id']);
        unset($_SESSION['user_role']);
        unset($_SESSION['user_logged_in']);
        unset($_SESSION['user_last_activity']);
        
        // Garder d'autres données de session si nécessaire
    }
    
    public function setRememberMe($userId)
    {
        $token = bin2hex(random_bytes(32));
        $expire = time() + (30 * 24 * 60 * 60); // 30 jours
        
        // Stocker le token dans la base de données (à implémenter)
        // Database::getInstance()->insert('remember_tokens', [
        //     'user_id' => $userId,
        //     'token' => hash('sha256', $token),
        //     'expires_at' => date('Y-m-d H:i:s', $expire)
        // ]);
        
        setcookie('remember_token', $token, $expire, '/', '', isset($_SERVER['HTTPS']), true);
        
        return $token;
    }
    
    public function getSessionId()
    {
        return session_id();
    }
    
    public function getSessionLifetime()
    {
        return $this->sessionLifetime;
    }
    
    public function setSessionLifetime($seconds)
    {
        $this->sessionLifetime = $seconds;
        session_set_cookie_params($this->sessionLifetime);
    }
    
    public function clear()
    {
        $keys = array_keys($_SESSION);
        foreach ($keys as $key) {
            if ($key !== $this->flashKey && $key !== $this->csrfKey) {
                unset($_SESSION[$key]);
            }
        }
    }
}
