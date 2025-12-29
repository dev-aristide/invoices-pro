<?php
namespace App\Core;

use Exception;

class Security
{
    private static $instance = null;
    private $encryptionKey;
    private $cipher = 'aes-256-gcm';
    private $hashAlgo = 'sha256';
    
    private function __construct()
    {
        $key = getenv('APP_KEY') ?: getenv('ENCRYPTION_KEY');
        
        if (!$key) {
            throw new Exception("Clé de chiffrement non définie dans l'environnement");
        }
        
        // Supprimer le préfixe base64: si présent
        if (strpos($key, 'base64:') === 0) {
            $key = base64_decode(substr($key, 7));
        }
        
        $this->encryptionKey = $key;
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function encrypt($data)
    {
        if (empty($data)) {
            return null;
        }
        
        // Convertir les tableaux/objets en JSON
        if (is_array($data) || is_object($data)) {
            $data = json_encode($data, JSON_UNESCAPED_UNICODE);
        }
        
        // Générer un vecteur d'initialisation
        $iv = random_bytes(openssl_cipher_iv_length($this->cipher));
        
        // Chiffrer les données
        $encrypted = openssl_encrypt(
            $data,
            $this->cipher,
            $this->encryptionKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );
        
        if ($encrypted === false) {
            throw new Exception("Erreur de chiffrement");
        }
        
        // Retourner le IV, le tag et les données chiffrées concaténés et encodés en base64
        return base64_encode($iv . $tag . $encrypted);
    }
    
    public function decrypt($encryptedData)
    {
        if (empty($encryptedData)) {
            return null;
        }
        
        $data = base64_decode($encryptedData);
        
        if (strlen($data) < 16) {
            throw new Exception("Données chiffrées invalides");
        }
        
        // Extraire l'IV (16 octets pour AES-256-GCM)
        $iv = substr($data, 0, 16);
        
        // Extraire le tag (16 octets pour GCM)
        $tag = substr($data, 16, 16);
        
        // Extraire les données chiffrées
        $encrypted = substr($data, 32);
        
        // Déchiffrer
        $decrypted = openssl_decrypt(
            $encrypted,
            $this->cipher,
            $this->encryptionKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );
        
        if ($decrypted === false) {
            throw new Exception("Erreur de déchiffrement");
        }
        
        // Essayer de décoder JSON
        $json = json_decode($decrypted, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $json;
        }
        
        return $decrypted;
    }
    
    public function hash($data, $salt = null)
    {
        if ($salt === null) {
            $salt = random_bytes(16);
        }
        
        $hash = hash_pbkdf2(
            $this->hashAlgo,
            $data,
            $salt,
            10000, // Nombre d'itérations
            32, // Longueur en octets
            true
        );
        
        return [
            'hash' => base64_encode($hash),
            'salt' => base64_encode($salt)
        ];
    }
    
    public function verifyHash($data, $hash, $salt)
    {
        $computed = $this->hash($data, base64_decode($salt));
        return hash_equals($hash, $computed['hash']);
    }
    
    public function generateToken($length = 32)
    {
        return bin2hex(random_bytes($length / 2));
    }
    
    public function generateUuid()
    {
        $data = random_bytes(16);
        
        // Set version to 0100
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        // Set bits 6-7 to 10
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
    
    public function sanitizeInput($input)
    {
        if (is_array($input)) {
            return array_map([$this, 'sanitizeInput'], $input);
        }
        
        if (is_string($input)) {
            // Supprimer les balises HTML/PHP
            $input = strip_tags($input);
            
            // Échapper les caractères spéciaux
            $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            
            // Supprimer les espaces inutiles
            $input = trim($input);
            
            // Normaliser les nouvelles lignes
            $input = str_replace(["\r\n", "\r"], "\n", $input);
        }
        
        return $input;
    }
    
    public function validateEmail($email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        // Vérifier le domaine
        $domain = substr(strrchr($email, "@"), 1);
        
        if (!$this->checkDns($domain)) {
            return false;
        }
        
        return true;
    }
    
    private function checkDns($domain)
    {
        if (!function_exists('checkdnsrr')) {
            return true; // Si checkdnsrr n'est pas disponible, on accepte
        }
        
        return checkdnsrr($domain . '.', 'MX') || checkdnsrr($domain . '.', 'A');
    }
    
    public function validatePhone($phone, $country = 'CI')
    {
        $patterns = [
            'CI' => '/^(?:225|00225|\+225)?(?:0)?([0-9]{2})([0-9]{2})([0-9]{2})([0-9]{2})$/', // Côte d'Ivoire
            'FR' => '/^(?:\+33|0)[1-9](?:[0-9]{2}){4}$/', // France
            'US' => '/^\+1[0-9]{10}$/', // USA
            'SN' => '/^(?:221|00221|\+221)?(?:0)?([0-9]{2})([0-9]{2})([0-9]{2})([0-9]{2})$/', // Sénégal
        ];
        
        $pattern = $patterns[$country] ?? '/^\+?[0-9]{10,15}$/';
        
        return preg_match($pattern, $phone) === 1;
    }
    
    public function formatPhone($phone, $country = 'CI')
    {
        if (!$this->validatePhone($phone, $country)) {
            return $phone;
        }
        
        switch ($country) {
            case 'CI':
                // Format: +225 XX XX XX XX
                $phone = preg_replace('/^(?:225|00225|\+225)?(?:0)?([0-9]{2})([0-9]{2})([0-9]{2})([0-9]{2})$/', '+225 $1 $2 $3 $4', $phone);
                break;
            case 'FR':
                // Format: +33 X XX XX XX XX
                $phone = preg_replace('/^(\+33|0)([1-9])([0-9]{2})([0-9]{2})([0-9]{2})([0-9]{2})$/', '+33 $2 $3 $4 $5 $6', $phone);
                break;
        }
        
        return $phone;
    }
    
    public function generatePassword($length = 12)
    {
        $sets = [];
        $sets[] = 'abcdefghjkmnpqrstuvwxyz';
        $sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        $sets[] = '23456789';
        $sets[] = '!@#$%&*?';
        
        $password = '';
        
        // Prendre un caractère de chaque set
        foreach ($sets as $set) {
            $password .= $set[array_rand(str_split($set))];
        }
        
        // Remplir le reste avec des caractères aléatoires de tous les sets
        $all = implode('', $sets);
        for ($i = 0; $i < $length - count($sets); $i++) {
            $password .= $all[array_rand(str_split($all))];
        }
        
        // Mélanger le mot de passe
        $password = str_shuffle($password);
        
        return $password;
    }
    
    public function passwordStrength($password)
    {
        $score = 0;
        
        // Longueur
        $length = strlen($password);
        if ($length >= 8) $score++;
        if ($length >= 12) $score++;
        
        // Contient des minuscules
        if (preg_match('/[a-z]/', $password)) $score++;
        
        // Contient des majuscules
        if (preg_match('/[A-Z]/', $password)) $score++;
        
        // Contient des chiffres
        if (preg_match('/[0-9]/', $password)) $score++;
        
        // Contient des caractères spéciaux
        if (preg_match('/[^a-zA-Z0-9]/', $password)) $score++;
        
        // Évaluation
        if ($score <= 2) return 'faible';
        if ($score <= 4) return 'moyen';
        return 'fort';
    }
    
    public function sanitizeFilename($filename)
    {
        // Supprimer les caractères dangereux
        $filename = preg_replace('/[^a-zA-Z0-9\.\-\_]/', '_', $filename);
        
        // Limiter la longueur
        $filename = substr($filename, 0, 255);
        
        // Éviter les noms réservés
        $reserved = ['CON', 'PRN', 'AUX', 'NUL', 'COM1', 'COM2', 'COM3', 'COM4', 
                    'COM5', 'COM6', 'COM7', 'COM8', 'COM9', 'LPT1', 'LPT2', 
                    'LPT3', 'LPT4', 'LPT5', 'LPT6', 'LPT7', 'LPT8', 'LPT9'];
        
        $name = strtoupper(pathinfo($filename, PATHINFO_FILENAME));
        if (in_array($name, $reserved)) {
            $filename = '_' . $filename;
        }
        
        return $filename;
    }
    
    public function validateUrl($url)
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }
        
        // Vérifier le schéma
        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (!in_array($scheme, ['http', 'https'])) {
            return false;
        }
        
        return true;
    }
    
    public function generateCSRFToken()
    {
        $session = Session::getInstance();
        return $session->csrfToken();
    }
    
    public function verifyCSRFToken($token)
    {
        $session = Session::getInstance();
        return $session->verifyCsrfToken($token);
    }
    
    public function preventXSS($string)
    {
        // Liste des caractères dangereux
        $dangerous = [
            '/</' => '&lt;',
            '/>/' => '&gt;',
            '/"/' => '&quot;',
            "/'/" => '&#x27;',
            '/\//' => '&#x2F;',
            '/\(/' => '&#40;',
            '/\)/' => '&#41;',
            '/&/' => '&amp;'
        ];
        
        return preg_replace(array_keys($dangerous), array_values($dangerous), $string);
    }
    
    public function checkSQLInjection($string)
    {
        $patterns = [
            '/union.*select/i',
            '/select.*from/i',
            '/insert.*into/i',
            '/update.*set/i',
            '/delete.*from/i',
            '/drop.*table/i',
            '/create.*table/i',
            '/alter.*table/i',
            '/exec(\s|\+)+(s|x)p\w+/i',
            '/--/',
            '/#/',
            '/\/\*/',
            '/\*\//'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $string)) {
                return false;
            }
        }
        
        return true;
    }
    
    public function getClientIP()
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        
        // Vérifier les headers proxy
        $headers = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_X_REAL_IP'
        ];
        
        foreach ($headers as $header) {
            if (isset($_SERVER[$header]) && !empty($_SERVER[$header])) {
                $ipList = explode(',', $_SERVER[$header]);
                $ip = trim($ipList[0]);
                break;
            }
        }
        
        // Valider l'adresse IP
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
        
        return '0.0.0.0';
    }
    
    public function rateLimit($key, $maxRequests, $period)
    {
        $session = Session::getInstance();
        $cacheKey = "ratelimit_{$key}";
        
        $data = $session->get($cacheKey, [
            'count' => 0,
            'reset' => time() + $period
        ]);
        
        // Réinitialiser si la période est écoulée
        if (time() > $data['reset']) {
            $data = [
                'count' => 0,
                'reset' => time() + $period
            ];
        }
        
        // Incrémenter le compteur
        $data['count']++;
        $session->set($cacheKey, $data);
        
        // Vérifier si la limite est dépassée
        if ($data['count'] > $maxRequests) {
            return false;
        }
        
        return [
            'remaining' => max(0, $maxRequests - $data['count']),
            'reset' => $data['reset']
        ];
    }
}
