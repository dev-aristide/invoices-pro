<?php
namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class User
{
    private static $db;
    
    public static function init()
    {
        self::$db = Database::getInstance();
    }
    
    /**
     * Créer un nouvel utilisateur
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO users (
            email, password, first_name, last_name, phone, company_name, 
            address, city, country, tax_id, logo, currency, role
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([
                $data['email'],
                $data['password'],
                $data['first_name'] ?? '',
                $data['last_name'] ?? '',
                $data['phone'] ?? '',
                $data['company_name'] ?? '',
                $data['address'] ?? '',
                $data['city'] ?? '',
                $data['country'] ?? 'CI',
                $data['tax_id'] ?? '',
                $data['logo'] ?? '',
                $data['currency'] ?? 'XOF',
                $data['role'] ?? 'user'
            ]);
            
            return self::$db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erreur création utilisateur: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Trouver un utilisateur par email
     */
    public static function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = ? AND is_active = TRUE";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $user ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche utilisateur par email: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Trouver un utilisateur par ID
     */
    public static function findById(int $id): ?array
    {
        $sql = "SELECT * FROM users WHERE id = ? AND is_active = TRUE";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $user ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche utilisateur par ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Mettre à jour les informations utilisateur
     */
    public static function update(int $id, array $data): bool
    {
        // Construire dynamiquement la requête SQL
        $fields = [];
        $values = [];
        
        $allowedFields = [
            'first_name', 'last_name', 'phone', 'company_name', 
            'address', 'city', 'country', 'tax_id', 'logo', 
            'currency', 'is_active'
        ];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour utilisateur: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mettre à jour le mot de passe
     */
    public static function updatePassword(int $id, string $password): bool
    {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$password, $id]);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour mot de passe: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mettre à jour la dernière connexion
     */
    public static function updateLastLogin(int $id): bool
    {
        $sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour dernière connexion: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Vérifier si l'email existe déjà
     */
    public static function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = ?";
        $params = [$email];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['count'] > 0;
        } catch (PDOException $e) {
            error_log("Erreur vérification email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Compter le nombre total d'utilisateurs (admin)
     */
    public static function countAll(): int
    {
        $sql = "SELECT COUNT(*) as count FROM users";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) $result['count'];
        } catch (PDOException $e) {
            error_log("Erreur comptage utilisateurs: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Récupérer tous les utilisateurs (avec pagination pour admin)
     */
    public static function getAll(int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération utilisateurs: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Désactiver un utilisateur
     */
    public static function deactivate(int $id): bool
    {
        $sql = "UPDATE users SET is_active = FALSE WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erreur désactivation utilisateur: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupérer les statistiques d'un utilisateur
     */
    public static function getStats(int $userId): array
    {
        $sql = "SELECT 
            (SELECT COUNT(*) FROM invoices WHERE user_id = ?) as total_invoices,
            (SELECT COUNT(*) FROM clients WHERE user_id = ?) as total_clients,
            (SELECT COUNT(*) FROM products WHERE user_id = ?) as total_products,
            (SELECT SUM(total) FROM invoices WHERE user_id = ? AND status = 'paid') as total_revenue";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId, $userId, $userId, $userId]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_invoices' => (int) ($stats['total_invoices'] ?? 0),
                'total_clients' => (int) ($stats['total_clients'] ?? 0),
                'total_products' => (int) ($stats['total_products'] ?? 0),
                'total_revenue' => (float) ($stats['total_revenue'] ?? 0)
            ];
        } catch (PDOException $e) {
            error_log("Erreur récupération stats utilisateur: " . $e->getMessage());
            return [
                'total_invoices' => 0,
                'total_clients' => 0,
                'total_products' => 0,
                'total_revenue' => 0
            ];
        }
    }
}

// Initialiser la connexion à la base de données
User::init();
