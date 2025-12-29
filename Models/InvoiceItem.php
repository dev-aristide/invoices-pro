<?php
namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class InvoiceItem
{
    private static $db;
    
    public static function init()
    {
        self::$db = Database::getInstance();
    }
    
    /**
     * Ajouter un item à une facture
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO invoice_items (
            invoice_id, product_id, description, quantity, unit_price,
            tax_rate, tax_amount, discount_rate, discount_amount, total, order_index
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([
                $data['invoice_id'],
                $data['product_id'] ?? null,
                $data['description'],
                $data['quantity'] ?? 1,
                $data['unit_price'] ?? 0,
                $data['tax_rate'] ?? 0,
                $data['tax_amount'] ?? 0,
                $data['discount_rate'] ?? 0,
                $data['discount_amount'] ?? 0,
                $data['total'] ?? 0,
                $data['order_index'] ?? 0
            ]);
            
            return self::$db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erreur création item facture: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Récupérer tous les items d'une facture
     */
    public static function findByInvoice(int $invoiceId): array
    {
        $sql = "SELECT ii.*, p.name as product_name, p.description as product_description
                FROM invoice_items ii
                LEFT JOIN products p ON ii.product_id = p.id
                WHERE ii.invoice_id = ?
                ORDER BY ii.order_index ASC";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$invoiceId]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération items facture: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Trouver un item par ID
     */
    public static function findById(int $id): ?array
    {
        $sql = "SELECT ii.*, i.user_id, i.status as invoice_status
                FROM invoice_items ii
                LEFT JOIN invoices i ON ii.invoice_id = i.id
                WHERE ii.id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$id]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $item ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche item par ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Mettre à jour un item
     */
    public static function update(int $id, array $data): bool
    {
        // Construire dynamiquement la requête SQL
        $fields = [];
        $values = [];
        
        $allowedFields = [
            'description', 'quantity', 'unit_price', 'tax_rate', 
            'tax_amount', 'discount_rate', 'discount_amount', 'total', 'order_index'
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
        $sql = "UPDATE invoice_items SET " . implode(', ', $fields) . " WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour item: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprimer un item
     */
    public static function delete(int $id, int $invoiceId): bool
    {
        $sql = "DELETE FROM invoice_items WHERE id = ? AND invoice_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$id, $invoiceId]);
            
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erreur suppression item: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprimer tous les items d'une facture
     */
    public static function deleteByInvoice(int $invoiceId): bool
    {
        $sql = "DELETE FROM invoice_items WHERE invoice_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$invoiceId]);
            
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Erreur suppression items facture: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mettre à jour l'ordre des items
     */
    public static function updateOrder(array $items): bool
    {
        // Commencer une transaction
        self::$db->beginTransaction();
        
        try {
            $sql = "UPDATE invoice_items SET order_index = ? WHERE id = ?";
            $stmt = self::$db->prepare($sql);
            
            foreach ($items as $index => $itemId) {
                $stmt->execute([$index, $itemId]);
            }
            
            // Valider la transaction
            self::$db->commit();
            return true;
        } catch (PDOException $e) {
            // Annuler la transaction en cas d'erreur
            self::$db->rollBack();
            error_log("Erreur mise à jour ordre items: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Calculer le total d'un item
     */
    public static function calculateItemTotal(float $quantity, float $unitPrice, float $taxRate, float $discountRate = 0): array
    {
        $subtotal = $quantity * $unitPrice;
        $discountAmount = $subtotal * ($discountRate / 100);
        $taxableAmount = $subtotal - $discountAmount;
        $taxAmount = $taxableAmount * ($taxRate / 100);
        $total = $subtotal - $discountAmount + $taxAmount;
        
        return [
            'subtotal' => round($subtotal, 2),
            'discount_amount' => round($discountAmount, 2),
            'tax_amount' => round($taxAmount, 2),
            'total' => round($total, 2)
        ];
    }
    
    /**
     * Copier les items d'une facture vers une autre
     */
    public static function copyItems(int $fromInvoiceId, int $toInvoiceId): bool
    {
        $items = self::findByInvoice($fromInvoiceId);
        
        if (empty($items)) {
            return true;
        }
        
        // Commencer une transaction
        self::$db->beginTransaction();
        
        try {
            $sql = "INSERT INTO invoice_items (
                invoice_id, product_id, description, quantity, unit_price,
                tax_rate, tax_amount, discount_rate, discount_amount, total, order_index
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = self::$db->prepare($sql);
            
            foreach ($items as $item) {
                $stmt->execute([
                    $toInvoiceId,
                    $item['product_id'],
                    $item['description'],
                    $item['quantity'],
                    $item['unit_price'],
                    $item['tax_rate'],
                    $item['tax_amount'],
                    $item['discount_rate'],
                    $item['discount_amount'],
                    $item['total'],
                    $item['order_index']
                ]);
            }
            
            // Valider la transaction
            self::$db->commit();
            return true;
        } catch (PDOException $e) {
            // Annuler la transaction en cas d'erreur
            self::$db->rollBack();
            error_log("Erreur copie items facture: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupérer les statistiques des items
     */
    public static function getStatistics(int $invoiceId): array
    {
        $sql = "SELECT 
                COUNT(*) as total_items,
                SUM(quantity) as total_quantity,
                SUM(total) as items_total,
                SUM(tax_amount) as items_tax,
                SUM(discount_amount) as items_discount
                FROM invoice_items 
                WHERE invoice_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$invoiceId]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_items' => (int) ($stats['total_items'] ?? 0),
                'total_quantity' => (float) ($stats['total_quantity'] ?? 0),
                'items_total' => (float) ($stats['items_total'] ?? 0),
                'items_tax' => (float) ($stats['items_tax'] ?? 0),
                'items_discount' => (float) ($stats['items_discount'] ?? 0)
            ];
        } catch (PDOException $e) {
            error_log("Erreur récupération stats items: " . $e->getMessage());
            return [
                'total_items' => 0,
                'total_quantity' => 0,
                'items_total' => 0,
                'items_tax' => 0,
                'items_discount' => 0
            ];
        }
    }
}

// Initialiser la connexion à la base de données
InvoiceItem::init();
