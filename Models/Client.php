<?php
namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class Client
{
    private static $db;
    
    public static function init()
    {
        self::$db = Database::getInstance();
    }
    
    /**
     * Créer un nouveau client
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO clients (
            user_id, client_type, name, email, phone, address, 
            city, country, tax_id, vat_number, payment_terms, notes
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([
                $data['user_id'],
                $data['client_type'] ?? 'individual',
                $data['name'],
                $data['email'] ?? '',
                $data['phone'] ?? '',
                $data['address'] ?? '',
                $data['city'] ?? '',
                $data['country'] ?? 'CI',
                $data['tax_id'] ?? '',
                $data['vat_number'] ?? '',
                $data['payment_terms'] ?? 30,
                $data['notes'] ?? ''
            ]);
            
            return self::$db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erreur création client: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Trouver un client par ID
     */
    public static function findById(int $id, ?int $userId = null): ?array
    {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM invoices WHERE client_id = c.id) as total_invoices,
                (SELECT SUM(total) FROM invoices WHERE client_id = c.id AND status = 'paid') as total_paid
                FROM clients c 
                WHERE c.id = ?";
        
        $params = [$id];
        
        if ($userId) {
            $sql .= " AND c.user_id = ?";
            $params[] = $userId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            $client = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $client ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche client par ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Trouver un client par email et utilisateur
     */
    public static function findByEmail(string $email, int $userId): ?array
    {
        $sql = "SELECT * FROM clients WHERE email = ? AND user_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$email, $userId]);
            $client = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $client ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche client par email: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Récupérer tous les clients d'un utilisateur
     */
    public static function findByUser(int $userId, string $status = 'active'): array
    {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM invoices WHERE client_id = c.id) as invoice_count,
                (SELECT MAX(created_at) FROM invoices WHERE client_id = c.id) as last_invoice_date
                FROM clients c 
                WHERE c.user_id = ?";
        
        $params = [$userId];
        
        if ($status === 'active') {
            $sql .= " AND c.status = 'active'";
        } elseif ($status === 'inactive') {
            $sql .= " AND c.status = 'inactive'";
        }
        
        $sql .= " ORDER BY c.name ASC";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération clients: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupérer les clients avec pagination
     */
    public static function getPaginated(int $userId, int $limit = 15, int $offset = 0, string $search = ''): array
    {
        $sql = "SELECT c.* FROM clients c WHERE c.user_id = ?";
        $params = [$userId];
        
        if (!empty($search)) {
            $sql .= " AND (c.name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY c.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération clients paginés: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Compter les clients d'un utilisateur
     */
    public static function countByUser(int $userId, string $search = ''): int
    {
        $sql = "SELECT COUNT(*) as count FROM clients WHERE user_id = ?";
        $params = [$userId];
        
        if (!empty($search)) {
            $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) $result['count'];
        } catch (PDOException $e) {
            error_log("Erreur comptage clients: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Mettre à jour un client
     */
    public static function update(int $id, array $data, ?int $userId = null): bool
    {
        // Construire dynamiquement la requête SQL
        $fields = [];
        $values = [];
        
        $allowedFields = [
            'name', 'email', 'phone', 'address', 'city', 'country',
            'tax_id', 'vat_number', 'payment_terms', 'notes', 'status',
            'client_type'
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
        
        $sql = "UPDATE clients SET " . implode(', ', $fields) . " WHERE id = ?";
        
        if ($userId) {
            $sql .= " AND user_id = ?";
            $values[] = $userId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour client: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprimer un client
     */
    public static function delete(int $id, int $userId): bool
    {
        // Vérifier d'abord si le client a des factures
        $sqlCheck = "SELECT COUNT(*) as invoice_count FROM invoices WHERE client_id = ?";
        
        try {
            $stmt = self::$db->prepare($sqlCheck);
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['invoice_count'] > 0) {
                // Ne pas supprimer, désactiver seulement
                return self::update($id, ['status' => 'inactive'], $userId);
            }
            
            // Supprimer le client
            $sql = "DELETE FROM clients WHERE id = ? AND user_id = ?";
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            error_log("Erreur suppression client: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Rechercher des clients par nom ou email
     */
    public static function search(int $userId, string $query, int $limit = 10): array
    {
        $sql = "SELECT id, name, email, phone, city, country 
                FROM clients 
                WHERE user_id = ? 
                AND status = 'active'
                AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)
                ORDER BY name
                LIMIT ?";
        
        $searchTerm = "%{$query}%";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->bindValue(1, $userId, PDO::PARAM_INT);
            $stmt->bindValue(2, $searchTerm, PDO::PARAM_STR);
            $stmt->bindValue(3, $searchTerm, PDO::PARAM_STR);
            $stmt->bindValue(4, $searchTerm, PDO::PARAM_STR);
            $stmt->bindValue(5, $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur recherche clients: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupérer les statistiques des clients
     */
    public static function getStatistics(int $userId): array
    {
        $sql = "SELECT 
            COUNT(*) as total_clients,
            SUM(CASE WHEN client_type = 'company' THEN 1 ELSE 0 END) as company_clients,
            SUM(CASE WHEN client_type = 'individual' THEN 1 ELSE 0 END) as individual_clients,
            (SELECT COUNT(DISTINCT country) FROM clients WHERE user_id = ?) as countries_count
            FROM clients 
            WHERE user_id = ? AND status = 'active'";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId, $userId]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_clients' => (int) ($stats['total_clients'] ?? 0),
                'company_clients' => (int) ($stats['company_clients'] ?? 0),
                'individual_clients' => (int) ($stats['individual_clients'] ?? 0),
                'countries_count' => (int) ($stats['countries_count'] ?? 0)
            ];
        } catch (PDOException $e) {
            error_log("Erreur récupération stats clients: " . $e->getMessage());
            return [
                'total_clients' => 0,
                'company_clients' => 0,
                'individual_clients' => 0,
                'countries_count' => 0
            ];
        }
    }
    
    /**
     * Récupérer les clients récemment ajoutés
     */
    public static function getRecent(int $userId, int $limit = 5): array
    {
        $sql = "SELECT id, name, email, phone, city, created_at 
                FROM clients 
                WHERE user_id = ? 
                AND status = 'active'
                ORDER BY created_at DESC 
                LIMIT ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->bindValue(1, $userId, PDO::PARAM_INT);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération clients récents: " . $e->getMessage());
            return [];
        }
    }
}

// Initialiser la connexion à la base de données
Client::init();
