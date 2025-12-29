<?php
namespace App\Helpers;

use App\Config\Database;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\Product;
use App\Models\InvoiceItem;

class InvoiceHelper
{
    /**
     * Générer un numéro de facture unique
     */
    public static function generateInvoiceNumber(int $userId, string $type = 'invoice'): string
    {
        $prefixes = [
            'invoice' => 'INV',
            'proforma' => 'PRO',
            'estimate' => 'EST',
            'credit' => 'CRE',
            'recurring' => 'REC'
        ];
        
        $prefix = $prefixes[$type] ?? 'INV';
        $year = date('Y');
        $month = date('m');
        
        // Récupérer le dernier numéro pour cet utilisateur
        $db = Database::getInstance();
        $sql = "SELECT MAX(CAST(SUBSTRING_INDEX(invoice_number, '-', -1) AS UNSIGNED)) as last_number 
                FROM invoices 
                WHERE user_id = ? 
                AND invoice_number LIKE ?
                AND YEAR(created_at) = ?";
        
        $searchPattern = $prefix . '-' . $year . $month . '-%';
        
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$userId, $searchPattern, $year]);
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            $lastNumber = $result['last_number'] ?? 0;
            $sequence = $lastNumber + 1;
            
            return sprintf('%s-%s%s-%04d', $prefix, $year, $month, $sequence);
            
        } catch (\PDOException $e) {
            error_log("Erreur génération numéro facture: " . $e->getMessage());
            return sprintf('%s-%s%s-%04d', $prefix, $year, $month, 1);
        }
    }
    
    /**
     * Calculer les totaux d'une facture
     */
    public static function calculateTotals(array $items, float $globalDiscount = 0): array
    {
        $subtotal = 0;
        $totalTax = 0;
        $totalDiscount = 0;
        $detailedTaxes = [];
        
        foreach ($items as $item) {
            $quantity = floatval($item['quantity'] ?? 1);
            $unitPrice = floatval($item['unit_price'] ?? 0);
            $taxRate = floatval($item['tax_rate'] ?? 0);
            $itemDiscountRate = floatval($item['discount_rate'] ?? 0);
            
            // Calculer le sous-total de l'item
            $itemSubtotal = $quantity * $unitPrice;
            
            // Calculer la remise sur l'item
            $itemDiscount = $itemSubtotal * ($itemDiscountRate / 100);
            $itemSubtotalAfterDiscount = $itemSubtotal - $itemDiscount;
            
            // Calculer la taxe
            $itemTax = $itemSubtotalAfterDiscount * ($taxRate / 100);
            
            // Calculer le total de l'item
            $itemTotal = $itemSubtotalAfterDiscount + $itemTax;
            
            // Mettre à jour les totaux généraux
            $subtotal += $itemSubtotal;
            $totalDiscount += $itemDiscount;
            $totalTax += $itemTax;
            
            // Regrouper les taxes par taux
            if (!isset($detailedTaxes[$taxRate])) {
                $detailedTaxes[$taxRate] = 0;
            }
            $detailedTaxes[$taxRate] += $itemTax;
            
            // Stocker les calculs dans l'item
            $item['item_subtotal'] = $itemSubtotal;
            $item['item_discount'] = $itemDiscount;
            $item['item_tax'] = $itemTax;
            $item['item_total'] = $itemTotal;
        }
        
        // Appliquer la remise globale
        $globalDiscountAmount = $subtotal * ($globalDiscount / 100);
        $totalDiscount += $globalDiscountAmount;
        $subtotalAfterGlobalDiscount = $subtotal - $globalDiscountAmount;
        
        // Recalculer la taxe après remise globale
        $totalTax = 0;
        foreach ($detailedTaxes as $taxRate => $taxAmount) {
            $proportion = $taxAmount / $subtotal;
            $newTaxAmount = $subtotalAfterGlobalDiscount * $proportion;
            $detailedTaxes[$taxRate] = $newTaxAmount;
            $totalTax += $newTaxAmount;
        }
        
        $total = $subtotalAfterGlobalDiscount + $totalTax;
        
        return [
            'subtotal' => round($subtotal, 2),
            'discount_amount' => round($totalDiscount, 2),
            'tax_amount' => round($totalTax, 2),
            'total' => round($total, 2),
            'detailed_taxes' => $detailedTaxes,
            'items' => $items
        ];
    }
    
    /**
     * Calculer la date d'échéance
     */
    public static function calculateDueDate(string $issueDate, int $paymentTerms = 30): string
    {
        $date = new \DateTime($issueDate);
        $date->modify("+{$paymentTerms} days");
        return $date->format('Y-m-d');
    }
    
    /**
     * Vérifier si une facture est en retard
     */
    public static function isOverdue(string $dueDate, string $status): bool
    {
        if ($status !== 'sent') {
            return false;
        }
        
        $today = new \DateTime();
        $due = new \DateTime($dueDate);
        
        return $today > $due;
    }
    
    /**
     * Calculer le nombre de jours de retard
     */
    public static function getDaysOverdue(string $dueDate): int
    {
        $today = new \DateTime();
        $due = new \DateTime($dueDate);
        
        if ($today <= $due) {
            return 0;
        }
        
        $interval = $today->diff($due);
        return $interval->days;
    }
    
    /**
     * Obtenir le statut d'une facture avec badge HTML
     */
    public static function getStatusBadge(string $status, bool $isOverdue = false): string
    {
        $statuses = [
            'draft' => [
                'label' => 'Brouillon',
                'class' => 'bg-secondary',
                'icon' => 'fa-edit'
            ],
            'sent' => [
                'label' => 'Envoyée',
                'class' => $isOverdue ? 'bg-danger' : 'bg-info',
                'icon' => $isOverdue ? 'fa-exclamation-triangle' : 'fa-paper-plane'
            ],
            'viewed' => [
                'label' => 'Consultée',
                'class' => 'bg-primary',
                'icon' => 'fa-eye'
            ],
            'paid' => [
                'label' => 'Payée',
                'class' => 'bg-success',
                'icon' => 'fa-check-circle'
            ],
            'partial' => [
                'label' => 'Paiement partiel',
                'class' => 'bg-warning',
                'icon' => 'fa-money-check-alt'
            ],
            'overdue' => [
                'label' => 'En retard',
                'class' => 'bg-danger',
                'icon' => 'fa-exclamation-triangle'
            ],
            'cancelled' => [
                'label' => 'Annulée',
                'class' => 'bg-dark',
                'icon' => 'fa-times-circle'
            ]
        ];
        
        $statusData = $statuses[$status] ?? $statuses['draft'];
        
        return sprintf(
            '<span class="badge %s"><i class="fas %s me-1"></i>%s</span>',
            $statusData['class'],
            $statusData['icon'],
            $statusData['label']
        );
    }
    
    /**
     * Valider les données d'une facture
     */
    public static function validateInvoiceData(array $data): array
    {
        $errors = [];
        
        // Vérifier le client
        if (empty($data['client_id'])) {
            $errors['client_id'] = 'Le client est obligatoire';
        }
        
        // Vérifier la date d'émission
        if (empty($data['issue_date'])) {
            $errors['issue_date'] = 'La date d\'émission est obligatoire';
        } elseif (!self::isValidDate($data['issue_date'])) {
            $errors['issue_date'] = 'La date d\'émission est invalide';
        }
        
        // Vérifier les items
        if (empty($data['items']) || !is_array($data['items'])) {
            $errors['items'] = 'Au moins un produit ou service est requis';
        } else {
            foreach ($data['items'] as $index => $item) {
                if (empty($item['description'])) {
                    $errors["items_{$index}_description"] = 'La description est obligatoire';
                }
                if (empty($item['quantity']) || $item['quantity'] <= 0) {
                    $errors["items_{$index}_quantity"] = 'La quantité doit être supérieure à 0';
                }
                if (empty($item['unit_price']) || $item['unit_price'] < 0) {
                    $errors["items_{$index}_unit_price"] = 'Le prix unitaire est invalide';
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Vérifier si une date est valide
     */
    private static function isValidDate(string $date, string $format = 'Y-m-d'): bool
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    /**
     * Formater le montant selon la devise
     */
    public static function formatAmount(float $amount, string $currency = 'XOF'): string
    {
        return CurrencyHelper::format($amount, $currency);
    }
    
    /**
     * Calculer le solde restant
     */
    public static function calculateBalance(float $total, float $amountPaid): float
    {
        return max(0, $total - $amountPaid);
    }
    
    /**
     * Récupérer les statistiques des factures pour un client
     */
    public static function getClientStats(int $clientId): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT 
                COUNT(*) as total_invoices,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_invoices,
                SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_invoices,
                SUM(CASE WHEN status = 'paid' THEN total ELSE 0 END) as total_paid,
                SUM(CASE WHEN status IN ('sent', 'overdue') THEN balance_due ELSE 0 END) as total_due,
                MAX(issue_date) as last_invoice_date
                FROM invoices 
                WHERE client_id = ?";
        
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$clientId]);
            $stats = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            return [
                'total_invoices' => (int) ($stats['total_invoices'] ?? 0),
                'paid_invoices' => (int) ($stats['paid_invoices'] ?? 0),
                'overdue_invoices' => (int) ($stats['overdue_invoices'] ?? 0),
                'total_paid' => (float) ($stats['total_paid'] ?? 0),
                'total_due' => (float) ($stats['total_due'] ?? 0),
                'last_invoice_date' => $stats['last_invoice_date'] ?? null
            ];
        } catch (\PDOException $e) {
            error_log("Erreur récupération stats client: " . $e->getMessage());
            return [
                'total_invoices' => 0,
                'paid_invoices' => 0,
                'overdue_invoices' => 0,
                'total_paid' => 0,
                'total_due' => 0,
                'last_invoice_date' => null
            ];
        }
    }
    
    /**
     * Générer un QR Code pour une facture
     */
    public static function generateQRCodeData(array $invoice, array $client): array
    {
        $data = [
            'invoice_number' => $invoice['invoice_number'],
            'issue_date' => $invoice['issue_date'],
            'due_date' => $invoice['due_date'],
            'total' => $invoice['total'],
            'currency' => $invoice['currency'],
            'client_name' => $client['name'],
            'client_tax_id' => $client['tax_id'] ?? '',
            'status' => $invoice['status']
        ];
        
        return [
            'data' => json_encode($data),
            'text' => "Facture {$invoice['invoice_number']}\n"
                     . "Client: {$client['name']}\n"
                     . "Montant: " . self::formatAmount($invoice['total'], $invoice['currency']) . "\n"
                     . "Date d'échéance: " . date('d/m/Y', strtotime($invoice['due_date']))
        ];
    }
    
    /**
     * Générer une référence unique
     */
    public static function generateReference(): string
    {
        return strtoupper(uniqid('REF-'));
    }
    
    /**
     * Calculer le pourcentage de paiement
     */
    public static function getPaymentPercentage(float $total, float $amountPaid): float
    {
        if ($total <= 0) {
            return 0;
        }
        
        return min(100, round(($amountPaid / $total) * 100, 2));
    }
    
    /**
     * Récupérer les factures à relancer
     */
    public static function getInvoicesToRemind(int $userId): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT i.*, c.name as client_name, c.email as client_email,
                DATEDIFF(CURDATE(), i.due_date) as days_overdue,
                (SELECT MAX(sent_at) FROM email_queue WHERE metadata LIKE CONCAT('%\"invoice_id\":', i.id, '%')) as last_reminder
                FROM invoices i
                LEFT JOIN clients c ON i.client_id = c.id
                WHERE i.user_id = ?
                AND i.status IN ('sent', 'partial')
                AND i.balance_due > 0
                AND i.due_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                AND (i.last_reminder IS NULL OR i.last_reminder <= DATE_SUB(CURDATE(), INTERVAL 7 DAY))
                ORDER BY i.due_date ASC";
        
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Erreur récupération factures à relancer: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Calculer le montant de la TVA
     */
    public static function calculateVAT(float $amountHT, float $vatRate): array
    {
        $vatAmount = $amountHT * ($vatRate / 100);
        $amountTTC = $amountHT + $vatAmount;
        
        return [
            'ht' => round($amountHT, 2),
            'vat_rate' => $vatRate,
            'vat_amount' => round($vatAmount, 2),
            'ttc' => round($amountTTC, 2)
        ];
    }
    
    /**
     * Formater les détails d'une facture pour l'affichage
     */
    public static function formatInvoiceDetails(array $invoice): array
    {
        $formatted = $invoice;
        
        // Formater les dates
        $formatted['issue_date_formatted'] = date('d/m/Y', strtotime($invoice['issue_date']));
        if ($invoice['due_date']) {
            $formatted['due_date_formatted'] = date('d/m/Y', strtotime($invoice['due_date']));
        }
        
        // Formater les montants
        $formatted['subtotal_formatted'] = self::formatAmount($invoice['subtotal'], $invoice['currency']);
        $formatted['tax_amount_formatted'] = self::formatAmount($invoice['tax_amount'], $invoice['currency']);
        $formatted['discount_amount_formatted'] = self::formatAmount($invoice['discount_amount'], $invoice['currency']);
        $formatted['total_formatted'] = self::formatAmount($invoice['total'], $invoice['currency']);
        $formatted['amount_paid_formatted'] = self::formatAmount($invoice['amount_paid'], $invoice['currency']);
        $formatted['balance_due_formatted'] = self::formatAmount($invoice['balance_due'], $invoice['currency']);
        
        // Calculer le pourcentage de paiement
        $formatted['payment_percentage'] = self::getPaymentPercentage($invoice['total'], $invoice['amount_paid']);
        
        // Vérifier si la facture est en retard
        $formatted['is_overdue'] = self::isOverdue($invoice['due_date'], $invoice['status']);
        if ($formatted['is_overdue']) {
            $formatted['days_overdue'] = self::getDaysOverdue($invoice['due_date']);
        }
        
        return $formatted;
    }
    
    /**
     * Récupérer le prochain numéro de facture
     */
    public static function getNextInvoiceNumber(int $userId, string $type = 'invoice'): string
    {
        return self::generateInvoiceNumber($userId, $type);
    }
    
    /**
     * Vérifier la validité d'un numéro de facture
     */
    public static function isValidInvoiceNumber(string $invoiceNumber): bool
    {
        // Format: INV-202312-0001 ou PRO-202312-0001, etc.
        return preg_match('/^(INV|PRO|EST|CRE|REC)-\d{6}-\d{4}$/', $invoiceNumber) === 1;
    }
    
    /**
     * Calculer les frais de retard
     */
    public static function calculateLateFees(float $amount, int $daysLate, float $lateFeeRate = 0.05): float
    {
        if ($daysLate <= 0) {
            return 0;
        }
        
        $lateFee = $amount * $lateFeeRate * $daysLate;
        return round($lateFee, 2);
    }
    
    /**
     * Convertir une facture en tableau pour export
     */
    public static function toExportArray(array $invoice): array
    {
        $exportData = [
            'Numéro' => $invoice['invoice_number'],
            'Référence' => $invoice['reference'] ?? '',
            'Client' => $invoice['client_name'] ?? '',
            'Date d\'émission' => date('d/m/Y', strtotime($invoice['issue_date'])),
            'Date d\'échéance' => $invoice['due_date'] ? date('d/m/Y', strtotime($invoice['due_date'])) : '',
            'Statut' => $invoice['status'],
            'Sous-total' => $invoice['subtotal'],
            'Remise' => $invoice['discount_amount'],
            'TVA/Taxes' => $invoice['tax_amount'],
            'Total' => $invoice['total'],
            'Montant payé' => $invoice['amount_paid'],
            'Solde dû' => $invoice['balance_due'],
            'Devise' => $invoice['currency'],
            'Méthode d\'envoi' => $invoice['sent_via'] ?? '',
            'Date d\'envoi' => $invoice['sent_at'] ? date('d/m/Y H:i', strtotime($invoice['sent_at'])) : '',
            'Date de paiement' => $invoice['paid_at'] ? date('d/m/Y', strtotime($invoice['paid_at'])) : '',
            'Notes' => strip_tags($invoice['notes'] ?? ''),
            'Conditions' => strip_tags($invoice['terms'] ?? '')
        ];
        
        return $exportData;
    }
    
    /**
     * Générer un résumé mensuel
     */
    public static function generateMonthlySummary(int $userId, int $year, int $month): array
    {
        $db = Database::getInstance();
        
        $sql = "SELECT 
                COUNT(*) as total_invoices,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_invoices,
                SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_invoices,
                SUM(total) as total_amount,
                SUM(CASE WHEN status = 'paid' THEN total ELSE 0 END) as paid_amount,
                SUM(CASE WHEN status IN ('sent', 'overdue') THEN balance_due ELSE 0 END) as due_amount,
                AVG(total) as average_invoice
                FROM invoices 
                WHERE user_id = ?
                AND YEAR(issue_date) = ?
                AND MONTH(issue_date) = ?";
        
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute([$userId, $year, $month]);
            $summary = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            return [
                'total_invoices' => (int) ($summary['total_invoices'] ?? 0),
                'paid_invoices' => (int) ($summary['paid_invoices'] ?? 0),
                'overdue_invoices' => (int) ($summary['overdue_invoices'] ?? 0),
                'total_amount' => (float) ($summary['total_amount'] ?? 0),
                'paid_amount' => (float) ($summary['paid_amount'] ?? 0),
                'due_amount' => (float) ($summary['due_amount'] ?? 0),
                'average_invoice' => (float) ($summary['average_invoice'] ?? 0),
                'payment_rate' => $summary['total_amount'] > 0 ? 
                    round(($summary['paid_amount'] / $summary['total_amount']) * 100, 2) : 0
            ];
        } catch (\PDOException $e) {
            error_log("Erreur génération résumé mensuel: " . $e->getMessage());
            return [
                'total_invoices' => 0,
                'paid_invoices' => 0,
                'overdue_invoices' => 0,
                'total_amount' => 0,
                'paid_amount' => 0,
                'due_amount' => 0,
                'average_invoice' => 0,
                'payment_rate' => 0
            ];
        }
    }
}
