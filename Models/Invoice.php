<?php
namespace App\Models;

use App\Config\Database;
use PDO;
use PDOException;

class Invoice
{
    private static $db;
    
    public static function init()
    {
        self::$db = Database::getInstance();
    }
    
    /**
     * Créer une nouvelle facture
     */
    public static function create(array $data): int
    {
        $sql = "INSERT INTO invoices (
            user_id, client_id, invoice_number, reference, type, status,
            issue_date, due_date, currency, exchange_rate, subtotal,
            tax_amount, discount_amount, total, amount_paid, balance_due,
            notes, terms, footer, template_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([
                $data['user_id'],
                $data['client_id'],
                $data['invoice_number'],
                $data['reference'] ?? '',
                $data['type'] ?? 'invoice',
                $data['status'] ?? 'draft',
                $data['issue_date'],
                $data['due_date'] ?? null,
                $data['currency'] ?? 'XOF',
                $data['exchange_rate'] ?? 1,
                $data['subtotal'] ?? 0,
                $data['tax_amount'] ?? 0,
                $data['discount_amount'] ?? 0,
                $data['total'] ?? 0,
                $data['amount_paid'] ?? 0,
                $data['balance_due'] ?? $data['total'] ?? 0,
                $data['notes'] ?? '',
                $data['terms'] ?? '',
                $data['footer'] ?? '',
                $data['template_id'] ?? null
            ]);
            
            return self::$db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erreur création facture: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Trouver une facture par ID
     */
    public static function findById(int $id, ?int $userId = null): ?array
    {
        $sql = "SELECT i.*, 
                c.name as client_name, c.email as client_email, c.phone as client_phone,
                c.address as client_address, c.city as client_city, c.country as client_country,
                c.tax_id as client_tax_id, c.vat_number as client_vat_number,
                u.company_name, u.address as company_address, u.city as company_city,
                u.country as company_country, u.tax_id as company_tax_id,
                u.phone as company_phone, u.email as company_email
                FROM invoices i
                LEFT JOIN clients c ON i.client_id = c.id
                LEFT JOIN users u ON i.user_id = u.id
                WHERE i.id = ?";
        
        $params = [$id];
        
        if ($userId) {
            $sql .= " AND i.user_id = ?";
            $params[] = $userId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            $invoice = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $invoice ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche facture par ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Trouver une facture par numéro
     */
    public static function findByNumber(string $invoiceNumber, int $userId): ?array
    {
        $sql = "SELECT * FROM invoices WHERE invoice_number = ? AND user_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$invoiceNumber, $userId]);
            $invoice = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $invoice ?: null;
        } catch (PDOException $e) {
            error_log("Erreur recherche facture par numéro: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Récupérer toutes les factures d'un utilisateur
     */
    public static function findByUser(int $userId, array $filters = [], int $limit = 15, int $offset = 0): array
    {
        $sql = "SELECT i.*, c.name as client_name 
                FROM invoices i
                LEFT JOIN clients c ON i.client_id = c.id
                WHERE i.user_id = ?";
        
        $params = [$userId];
        
        // Appliquer les filtres
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'overdue') {
                $sql .= " AND i.status = 'sent' AND i.due_date < CURDATE() AND i.balance_due > 0";
            } else {
                $sql .= " AND i.status = ?";
                $params[] = $filters['status'];
            }
        }
        
        if (!empty($filters['client_id'])) {
            $sql .= " AND i.client_id = ?";
            $params[] = $filters['client_id'];
        }
        
        if (!empty($filters['type'])) {
            $sql .= " AND i.type = ?";
            $params[] = $filters['type'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND i.issue_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND i.issue_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (i.invoice_number LIKE ? OR c.name LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Ordre de tri
        $orderBy = $filters['order_by'] ?? 'created_at';
        $orderDir = $filters['order_dir'] ?? 'DESC';
        $sql .= " ORDER BY i.$orderBy $orderDir";
        
        // Pagination
        $sql .= " LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération factures: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Compter les factures d'un utilisateur
     */
    public static function countByUser(int $userId, array $filters = []): int
    {
        $sql = "SELECT COUNT(*) as count 
                FROM invoices i
                LEFT JOIN clients c ON i.client_id = c.id
                WHERE i.user_id = ?";
        
        $params = [$userId];
        
        // Appliquer les mêmes filtres
        if (!empty($filters['status'])) {
            if ($filters['status'] === 'overdue') {
                $sql .= " AND i.status = 'sent' AND i.due_date < CURDATE() AND i.balance_due > 0";
            } else {
                $sql .= " AND i.status = ?";
                $params[] = $filters['status'];
            }
        }
        
        if (!empty($filters['client_id'])) {
            $sql .= " AND i.client_id = ?";
            $params[] = $filters['client_id'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (i.invoice_number LIKE ? OR c.name LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) $result['count'];
        } catch (PDOException $e) {
            error_log("Erreur comptage factures: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Mettre à jour une facture
     */
    public static function update(int $id, array $data, ?int $userId = null): bool
    {
        // Construire dynamiquement la requête SQL
        $fields = [];
        $values = [];
        
        $allowedFields = [
            'client_id', 'invoice_number', 'reference', 'type', 'status',
            'issue_date', 'due_date', 'currency', 'exchange_rate', 'subtotal',
            'tax_amount', 'discount_amount', 'total', 'amount_paid', 'balance_due',
            'notes', 'terms', 'footer', 'template_id', 'pdf_path', 'qr_code',
            'viewed_at', 'paid_at', 'sent_via', 'sent_at'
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
        
        $sql = "UPDATE invoices SET " . implode(', ', $fields) . " WHERE id = ?";
        
        if ($userId) {
            $sql .= " AND user_id = ?";
            $values[] = $userId;
        }
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour facture: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprimer une facture
     */
    public static function delete(int $id, int $userId): bool
    {
        // Commencer une transaction
        self::$db->beginTransaction();
        
        try {
            // Supprimer d'abord les items de la facture
            $sqlItems = "DELETE FROM invoice_items WHERE invoice_id = ?";
            $stmtItems = self::$db->prepare($sqlItems);
            $stmtItems->execute([$id]);
            
            // Supprimer les paiements associés
            $sqlPayments = "DELETE FROM payments WHERE invoice_id = ?";
            $stmtPayments = self::$db->prepare($sqlPayments);
            $stmtPayments->execute([$id]);
            
            // Supprimer la facture
            $sqlInvoice = "DELETE FROM invoices WHERE id = ? AND user_id = ?";
            $stmtInvoice = self::$db->prepare($sqlInvoice);
            $stmtInvoice->execute([$id, $userId]);
            
            // Valider la transaction
            self::$db->commit();
            
            return $stmtInvoice->rowCount() > 0;
        } catch (PDOException $e) {
            // Annuler la transaction en cas d'erreur
            self::$db->rollBack();
            error_log("Erreur suppression facture: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Marquer une facture comme envoyée
     */
    public static function markAsSent(int $id, string $method = 'email'): bool
    {
        $sql = "UPDATE invoices SET 
                status = 'sent', 
                sent_via = ?, 
                sent_at = NOW() 
                WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$method, $id]);
        } catch (PDOException $e) {
            error_log("Erreur marquage facture envoyée: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Marquer une facture comme vue
     */
    public static function markAsViewed(int $id): bool
    {
        $sql = "UPDATE invoices SET viewed_at = NOW() WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erreur marquage facture vue: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Marquer une facture comme payée
     */
    public static function markAsPaid(int $id, float $amount): bool
    {
        $sql = "UPDATE invoices SET 
                status = 'paid', 
                amount_paid = ?, 
                balance_due = total - ?, 
                paid_at = NOW() 
                WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$amount, $amount, $id]);
        } catch (PDOException $e) {
            error_log("Erreur marquage facture payée: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Dupliquer une facture
     */
    public static function duplicate(int $id, int $userId): ?int
    {
        // Récupérer la facture originale
        $original = self::findById($id, $userId);
        
        if (!$original) {
            return null;
        }
        
        // Générer un nouveau numéro de facture
        $newNumber = self::generateInvoiceNumber($userId, $original['type']);
        
        // Préparer les données pour la nouvelle facture
        $newInvoiceData = [
            'user_id' => $userId,
            'client_id' => $original['client_id'],
            'invoice_number' => $newNumber,
            'reference' => $original['reference'] . ' (copie)',
            'type' => $original['type'],
            'status' => 'draft',
            'issue_date' => date('Y-m-d'),
            'due_date' => $original['due_date'] ? date('Y-m-d', strtotime($original['due_date'])) : null,
            'currency' => $original['currency'],
            'exchange_rate' => $original['exchange_rate'],
            'subtotal' => $original['subtotal'],
            'tax_amount' => $original['tax_amount'],
            'discount_amount' => $original['discount_amount'],
            'total' => $original['total'],
            'amount_paid' => 0,
            'balance_due' => $original['total'],
            'notes' => $original['notes'],
            'terms' => $original['terms'],
            'footer' => $original['footer'],
            'template_id' => $original['template_id']
        ];
        
        // Créer la nouvelle facture
        $newInvoiceId = self::create($newInvoiceData);
        
        if ($newInvoiceId) {
            // Dupliquer les items
            $items = InvoiceItem::findByInvoice($id);
            foreach ($items as $item) {
                $newItemData = [
                    'invoice_id' => $newInvoiceId,
                    'product_id' => $item['product_id'],
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'tax_rate' => $item['tax_rate'],
                    'tax_amount' => $item['tax_amount'],
                    'discount_rate' => $item['discount_rate'],
                    'discount_amount' => $item['discount_amount'],
                    'total' => $item['total']
                ];
                
                InvoiceItem::create($newItemData);
            }
        }
        
        return $newInvoiceId;
    }
    
    /**
     * Générer un numéro de facture unique
     */
    public static function generateInvoiceNumber(int $userId, string $type = 'invoice'): string
    {
        $prefixes = [
            'invoice' => 'INV',
            'proforma' => 'PRO',
            'estimate' => 'EST',
            'credit' => 'CRE'
        ];
        
        $prefix = $prefixes[$type] ?? 'INV';
        $year = date('Y');
        $month = date('m');
        
        // Chercher le dernier numéro
        $sql = "SELECT invoice_number FROM invoices 
                WHERE user_id = ? AND invoice_number LIKE ?
                ORDER BY invoice_number DESC LIMIT 1";
        
        $likePattern = $prefix . '-' . $year . $month . '-%';
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId, $likePattern]);
            $lastInvoice = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($lastInvoice) {
                // Extraire le numéro de séquence et l'incrémenter
                $parts = explode('-', $lastInvoice['invoice_number']);
                $lastNumber = (int) end($parts);
                $sequence = $lastNumber + 1;
            } else {
                $sequence = 1;
            }
            
            return sprintf('%s-%s%s-%04d', $prefix, $year, $month, $sequence);
        } catch (PDOException $e) {
            error_log("Erreur génération numéro facture: " . $e->getMessage());
            return sprintf('%s-%s%s-%04d', $prefix, $year, $month, 1);
        }
    }
    
    /**
     * Récupérer les statistiques des factures
     */
    public static function getStatistics(int $userId): array
    {
        $sql = "SELECT 
            COUNT(*) as total_invoices,
            SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft_invoices,
            SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_invoices,
            SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_invoices,
            SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_invoices,
            SUM(CASE WHEN status = 'paid' THEN total ELSE 0 END) as total_paid,
            SUM(CASE WHEN status IN ('sent', 'overdue') THEN balance_due ELSE 0 END) as total_due,
            AVG(total) as average_invoice,
            MIN(issue_date) as first_invoice_date
            FROM invoices 
            WHERE user_id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_invoices' => (int) ($stats['total_invoices'] ?? 0),
                'draft_invoices' => (int) ($stats['draft_invoices'] ?? 0),
                'sent_invoices' => (int) ($stats['sent_invoices'] ?? 0),
                'paid_invoices' => (int) ($stats['paid_invoices'] ?? 0),
                'overdue_invoices' => (int) ($stats['overdue_invoices'] ?? 0),
                'total_paid' => (float) ($stats['total_paid'] ?? 0),
                'total_due' => (float) ($stats['total_due'] ?? 0),
                'average_invoice' => (float) ($stats['average_invoice'] ?? 0),
                'first_invoice_date' => $stats['first_invoice_date'] ?? null
            ];
        } catch (PDOException $e) {
            error_log("Erreur récupération stats factures: " . $e->getMessage());
            return [
                'total_invoices' => 0,
                'draft_invoices' => 0,
                'sent_invoices' => 0,
                'paid_invoices' => 0,
                'overdue_invoices' => 0,
                'total_paid' => 0,
                'total_due' => 0,
                'average_invoice' => 0,
                'first_invoice_date' => null
            ];
        }
    }
    
    /**
     * Récupérer les factures récentes
     */
    public static function getRecent(int $userId, int $limit = 10): array
    {
        $sql = "SELECT i.*, c.name as client_name 
                FROM invoices i
                LEFT JOIN clients c ON i.client_id = c.id
                WHERE i.user_id = ?
                ORDER BY i.created_at DESC 
                LIMIT ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->bindValue(1, $userId, PDO::PARAM_INT);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération factures récentes: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupérer les factures en retard
     */
    public static function getOverdue(int $userId): array
    {
        $sql = "SELECT i.*, c.name as client_name, c.email as client_email,
                DATEDIFF(CURDATE(), i.due_date) as days_overdue
                FROM invoices i
                LEFT JOIN clients c ON i.client_id = c.id
                WHERE i.user_id = ?
                AND i.status = 'sent'
                AND i.due_date < CURDATE()
                AND i.balance_due > 0
                ORDER BY i.due_date ASC";
        
        try {
            $stmt = self::$db->prepare($sql);
            $stmt->execute([$userId]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur récupération factures en retard: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Mettre à jour le chemin du PDF
     */
    public static function updatePdfPath(int $id, string $pdfPath): bool
    {
        $sql = "UPDATE invoices SET pdf_path = ? WHERE id = ?";
        
        try {
            $stmt = self::$db->prepare($sql);
            return $stmt->execute([$pdfPath, $id]);
        } catch (PDOException $e) {
            error_log("Erreur mise à jour chemin PDF: " . $e->getMessage());
            return false;
        }
    }
}

// Initialiser la connexion à la base de données
Invoice::init();
