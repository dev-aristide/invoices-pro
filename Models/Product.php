<?php
namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class Product
{
    private static $db;
    
    public static function init()
    {
        self::$db = Database::getInstance();
    }
    
    /**
     * Créer un nouveau produit
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO products (
            user_id, code, name, description, type, category,
            unit_price, tax_rate, currency, unit, stock_quantity,
            low_stock_threshold, is_active
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([
                $data['user_id'],
                $data['code'] ?? '',
                $data['name'],
                $data['description'] ?? '',
                $data['type'] ?? 'product',
                $data['category'] ?? '',
                $data['unit_price'] ?? 0,
                $data['tax_rate'] ?? 0,
                $data['currency'] ?? 'XOF',
                $data['unit'] ?? 'unité',
                $data['stock_quantity'] ?? 0,
                $data['low_stock_threshold'] ?? 10,
                $data['is_active'] ?? true
            ]);
            
            return self::$db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erreur création produit: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Trouver un produit par ID
     */
    public static function findById(int $id, ?int $userId = null): ?array
    {
        $sql = "SELECT * FROM products WHERE id = ?";
        
        $params = [$id];
        
        if ($userId) {
            $sql .= " AND user_id = ?";
            $params[] = $userId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $product ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche produit par ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Récupérer tous les produits d'un utilisateur
     */
    public static function findByUser(int $userId, array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT * FROM products WHERE user_id = ?";
        
        $params = [$userId];
        
        // Appliquer les filtres
        if (!empty($filters['category'])) {
            $sql .= " AND category = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['is_active'])) {
            $sql .= " AND is_active = ?";
            $params[] = $filters['is_active'] === 'true' ? 1 : 0;
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR code LIKE ? OR description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Ordre de tri
        $orderBy = $filters['order_by'] ?? 'name';
        $orderDir = $filters['order_dir'] ?? 'ASC';
        $sql .= " ORDER BY $orderBy $orderDir";
        
        // Pagination
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération produits: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Compter les produits d'un utilisateur
     */
    public static function countByUser(int $userId, array $filters = []): int
    {
        $sql = "SELECT COUNT(*) as count FROM products WHERE user_id = ?";
        
        $params = [$userId];
        
        // Appliquer les mêmes filtres
        if (!empty($filters['category'])) {
            $sql .= " AND category = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['is_active'])) {
            $sql .= " AND is_active = ?";
            $params[] = $filters['is_active'] === 'true' ? 1 : 0;
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR code LIKE ? OR description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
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
            error_log("Erreur comptage produits: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Mettre à jour un produit
     */
    public static function update(int $id, array $data, ?int $userId = null): bool
    {
        // Construire dynamiquement la requête SQL
        $fields = [];
        $values = [];
        
        $allowedFields = [
            'code', 'name', 'description', 'type', 'category',
            'unit_price', 'tax_rate', 'currency', 'unit', 'stock_quantity',
            'low_stock_threshold', 'is_active'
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
        
        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = ?";
        
        if ($userId) {
            $sql .= " AND user_id = ?";
            $values[] = $userId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour produit: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprimer un produit
     */
    public static function delete(int $id, int $userId): bool
    {
        // Vérifier d'abord si le produit est utilisé dans des factures
        $sqlCheck = "SELECT COUNT(*) as usage_count FROM invoice_items WHERE product_id = ?";
        
        try {
            $stmt = self::$db->prepare($sqlCheck);
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result['usage_count'] > 0) {
                // Ne pas supprimer, désactiver seulement
                return self::update($id, ['is_active' => false], $userId);
            }
            
            // Supprimer le produit
            $sql = "DELETE FROM products WHERE id = ? AND user_id = ?";
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            error_log("Erreur suppression produit: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Rechercher des produits par nom ou code
     */
    public static function search(int $userId, string $query, int $limit = 10): array
    {
        $sql = "SELECT id, name, code, description, unit_price, tax_rate, currency, unit, stock_quantity 
                FROM products 
                WHERE user_id = ? 
                AND is_active = TRUE
                AND (name LIKE ? OR code LIKE ?)
                ORDER BY name
                LIMIT ?";
        
        $searchTerm = "%{$query}%";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->bindValue(1, $userId, PDO::PARAM_INT);
            $stmt->bindValue(2, $searchTerm, PDO::PARAM_STR);
            $stmt->bindValue(3, $searchTerm, PDO::PARAM_STR);
            $stmt->bindValue(4, $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur recherche produits: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupérer les catégories uniques
     */
    public static function getCategories(int $userId): array
    {
        $sql = "SELECT DISTINCT category 
                FROM products 
                WHERE user_id = ? 
                AND category IS NOT NULL 
                AND category != '' 
                ORDER BY category";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId]);
            $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            return $categories;
        } catch (PDOException $e) {
            error_log("Erreur récupération catégories: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupérer les statistiques des produits
     */
    public static function getStatistics(int $userId): array
    {
        $sql = "SELECT 
                COUNT(*) as total_products,
                SUM(CASE WHEN type = 'product' THEN 1 ELSE 0 END) as physical_products,
                SUM(CASE WHEN type = 'service' THEN 1 ELSE 0 END) as services,
                SUM(CASE WHEN is_active = TRUE THEN 1 ELSE 0 END) as active_products,
                COUNT(DISTINCT category) as categories_count,
                SUM(stock_quantity) as total_stock,
                SUM(CASE WHEN stock_quantity <= low_stock_threshold THEN 1 ELSE 0 END) as low_stock_products,
                AVG(unit_price) as average_price
                FROM products 
                WHERE user_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_products' => (int) ($stats['total_products'] ?? 0),
                'physical_products' => (int) ($stats['physical_products'] ?? 0),
                'services' => (int) ($stats['services'] ?? 0),
                'active_products' => (int) ($stats['active_products'] ?? 0),
                'categories_count' => (int) ($stats['categories_count'] ?? 0),
                'total_stock' => (float) ($stats['total_stock'] ?? 0),
                'low_stock_products' => (int) ($stats['low_stock_products'] ?? 0),
                'average_price' => (float) ($stats['average_price'] ?? 0)
            ];
        } catch (PDOException $e) {
            error_log("Erreur récupération stats produits: " . $e->getMessage());
            return [
                'total_products' => 0,
                'physical_products' => 0,
                'services' => 0,
                'active_products' => 0,
                'categories_count' => 0,
                'total_stock' => 0,
                'low_stock_products' => 0,
                'average_price' => 0
            ];
        }
    }
    
    /**
     * Mettre à jour le stock
     */
    public static function updateStock(int $id, float $quantity, int $userId): bool
    {
        $sql = "UPDATE products 
                SET stock_quantity = stock_quantity + ? 
                WHERE id = ? AND user_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$quantity, $id, $userId]);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour stock: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupérer les produits avec stock faible
     */
    public static function getLowStockProducts(int $userId, int $limit = 10): array
    {
        $sql = "SELECT id, name, code, stock_quantity, low_stock_threshold, unit 
                FROM products 
                WHERE user_id = ? 
                AND type = 'product'
                AND stock_quantity <= low_stock_threshold
                AND is_active = TRUE
                ORDER BY stock_quantity ASC
                LIMIT ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->bindValue(1, $userId, PDO::PARAM_INT);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération produits stock faible: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupérer les produits les plus vendus
     */
    public static function getTopProducts(int $userId, int $limit = 10): array
    {
        $sql = "SELECT p.id, p.name, p.code, 
                COUNT(ii.id) as sales_count,
                SUM(ii.quantity) as total_quantity,
                SUM(ii.total) as total_revenue
                FROM products p
                LEFT JOIN invoice_items ii ON p.id = ii.product_id
                LEFT JOIN invoices i ON ii.invoice_id = i.id
                WHERE p.user_id = ? 
                AND i.status = 'paid'
                GROUP BY p.id
                ORDER BY total_quantity DESC
                LIMIT ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->bindValue(1, $userId, PDO::PARAM_INT);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération produits top: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Vérifier si le code produit est unique
     */
    public static function isCodeUnique(string $code, int $userId, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM products WHERE code = ? AND user_id = ?";
        $params = [$code, $userId];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result['count'] == 0;
        } catch (PDOException $e) {
            error_log("Erreur vérification code produit: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Générer un code produit automatique
     */
    public static function generateCode(int $userId): string
    {
        $prefix = 'PROD';
        $year = date('y');
        
        // Chercher le dernier code
        $sql = "SELECT code FROM products 
                WHERE user_id = ? AND code LIKE ?
                ORDER BY code DESC LIMIT 1";
        
        $likePattern = $prefix . '-' . $year . '-%';
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId, $likePattern]);
            $lastProduct = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($lastProduct) {
                // Extraire le numéro de séquence et l'incrémenter
                $parts = explode('-', $lastProduct['code']);
                $lastNumber = (int) end($parts);
                $sequence = $lastNumber + 1;
            } else {
                $sequence = 1;
            }
            
            return sprintf('%s-%s-%04d', $prefix, $year, $sequence);
        } catch (PDOException $e) {
            error_log("Erreur génération code produit: " . $e->getMessage());
            return sprintf('%s-%s-%04d', $prefix, $year, 1);
        }
    }
}

// Initialiser la connexion à la base de données
Product::init();
