<?php
/**
 * Vue de visualisation d'une facture
 * Variables attendues:
 * - $invoice: array des données de la facture
 * - $client: array des données du client
 * - $items: array des articles de la facture
 * - $payments: array des paiements (optionnel)
 * - $company: array des données de l'entreprise (optionnel)
 */
$page_title = "Facture " . htmlspecialchars($invoice['invoice_number']);
$active_menu = "invoices";
$breadcrumb = [
    ['title' => 'Factures', 'url' => '/invoices'],
    ['title' => htmlspecialchars($invoice['invoice_number']), 'active' => true]
];

// Classes pour les statuts
$status_classes = [
    'draft' => 'bg-secondary',
    'sent' => 'bg-info',
    'paid' => 'bg-success',
    'overdue' => 'bg-danger',
    'cancelled' => 'bg-warning'
];

$status_labels = [
    'draft' => 'Brouillon',
    'sent' => 'Envoyée',
    'paid' => 'Payée',
    'overdue' => 'En retard',
    'cancelled' => 'Annulée'
];

// Est-ce en retard ?
$is_overdue = $invoice['status'] == 'sent' && 
              $invoice['due_date'] && 
              strtotime($invoice['due_date']) < time() && 
              $invoice['balance_due'] > 0;

// Devise
$currency = $invoice['currency'] ?? 'XOF';
$currency_symbol = match($currency) {
    'XOF' => 'FCFA',
    'EUR' => '€',
    'USD' => '$',
    default => $currency
};
?>
<!-- Styles spécifiques à la vue -->
<style>
    .invoice-view {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    
    .invoice-header {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        color: white;
        border-radius: 10px 10px 0 0;
        padding: 30px;
    }
    
    .invoice-body {
        padding: 40px;
    }
    
    .invoice-footer {
        background-color: #f8f9fa;
        border-radius: 0 0 10px 10px;
        padding: 20px 40px;
    }
    
    .company-logo {
        max-height: 80px;
        max-width: 200px;
    }
    
    .invoice-table th {
        background-color: #f1f3f9;
        border-bottom: 2px solid #dee2e6;
    }
    
    .invoice-totals {
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 20px;
    }
    
    .watermark {
        position: absolute;
        opacity: 0.1;
        font-size: 120px;
        transform: rotate(-45deg);
        color: #dc3545;
        z-index: 0;
    }
    
    .print-only {
        display: none;
    }
    
    @media print {
        .no-print {
            display: none !important;
        }
        
        .print-only {
            display: block !important;
        }
        
        .invoice-view {
            box-shadow: none;
            border: 1px solid #dee2e6;
        }
        
        body {
            background: white !important;
        }
    }
</style>

<div class="row mb-4 no-print">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="/invoices" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                </a>
                <?php if ($invoice['status'] == 'draft'): ?>
                    <a href="/invoices/<?php echo $invoice['id']; ?>/edit" class="btn btn-primary me-2">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="btn-group">
                <button type="button" class="btn btn-outline-primary dropdown-toggle" 
                        data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-print me-1"></i>Imprimer/Exporter
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Imprimer
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="/invoices/<?php echo $invoice['id']; ?>/pdf" target="_blank">
                            <i class="fas fa-file-pdf me-2"></i>Télécharger PDF
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="downloadAsImage()">
                            <i class="fas fa-image me-2"></i>Enregistrer en image
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="/api/invoices/<?php echo $invoice['id']; ?>/export/excel">
                            <i class="fas fa-file-excel me-2"></i>Exporter Excel
                        </a>
                    </li>
                </ul>
                
                <button type="button" class="btn btn-primary dropdown-toggle" 
                        data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-paper-plane me-1"></i>Envoyer
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#" onclick="sendByEmail()">
                            <i class="fas fa-envelope me-2"></i>Par email
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="sendByWhatsApp()">
                            <i class="fab fa-whatsapp me-2"></i>Par WhatsApp
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="copyShareLink()">
                            <i class="fas fa-link me-2"></i>Copier le lien
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Facture -->
<div class="invoice-view mb-4 position-relative">
    <?php if ($invoice['status'] == 'cancelled'): ?>
        <div class="watermark">ANNULÉE</div>
    <?php elseif ($is_overdue): ?>
        <div class="watermark">EN RETARD</div>
    <?php endif; ?>
    
    <!-- En-tête -->
    <div class="invoice-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <?php if (isset($company['logo']) && $company['logo']): ?>
                        <img src="<?php echo htmlspecialchars($company['logo']); ?>" 
                             alt="<?php echo htmlspecialchars($company['name'] ?? 'Logo'); ?>" 
                             class="company-logo me-3">
                    <?php endif; ?>
                    <div>
                        <h2 class="mb-0 fw-bold"><?php echo htmlspecialchars($company['name'] ?? 'InvoicePro'); ?></h2>
                        <?php if (isset($company['tagline']) && $company['tagline']): ?>
                            <p class="mb-0 opacity-75"><?php echo htmlspecialchars($company['tagline']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h4 class="fw-bold">FACTURE</h4>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge <?php echo $status_classes[$invoice['status']] ?? 'bg-secondary'; ?> fs-6">
                            <?php echo $status_labels[$invoice['status']] ?? 'Inconnu'; ?>
                        </span>
                        <?php if ($is_overdue): ?>
                            <span class="badge bg-danger ms-2 fs-6">EN RETARD</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 text-md-end">
                <div class="bg-white text-dark rounded p-4 d-inline-block">
                    <h3 class="fw-bold mb-2 text-primary"><?php echo htmlspecialchars($invoice['invoice_number']); ?></h3>
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-end pe-3 fw-bold">Date d'émission:</td>
                            <td><?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?></td>
                        </tr>
                        <?php if ($invoice['due_date']): ?>
                        <tr>
                            <td class="text-end pe-3 fw-bold">Date d'échéance:</td>
                            <td class="<?php echo $is_overdue ? 'text-danger fw-bold' : ''; ?>">
                                <?php echo date('d/m/Y', strtotime($invoice['due_date'])); ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($invoice['reference']): ?>
                        <tr>
                            <td class="text-end pe-3 fw-bold">Référence:</td>
                            <td><?php echo htmlspecialchars($invoice['reference']); ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Corps -->
    <div class="invoice-body">
        <div class="row mb-5">
            <!-- Émetteur -->
            <div class="col-md-6 mb-4 mb-md-0">
                <h6 class="fw-bold text-uppercase text-muted mb-3">Émetteur</h6>
                <div class="fw-bold fs-5 mb-2"><?php echo htmlspecialchars($company['name'] ?? 'InvoicePro'); ?></div>
                <?php if (isset($company['address']) && $company['address']): ?>
                    <div class="mb-1"><?php echo nl2br(htmlspecialchars($company['address'])); ?></div>
                <?php endif; ?>
                <?php if (isset($company['city']) && $company['city']): ?>
                    <div class="mb-1"><?php echo htmlspecialchars($company['city']); ?>
                        <?php if (isset($company['country']) && $company['country']): ?>
                            , <?php echo htmlspecialchars($company['country']); ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($company['phone']) && $company['phone']): ?>
                    <div class="mb-1">
                        <i class="fas fa-phone me-2"></i>
                        <?php echo htmlspecialchars($company['phone']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($company['email']) && $company['email']): ?>
                    <div class="mb-1">
                        <i class="fas fa-envelope me-2"></i>
                        <?php echo htmlspecialchars($company['email']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($company['tax_id']) && $company['tax_id']): ?>
                    <div class="mb-1">
                        <i class="fas fa-id-card me-2"></i>
                        NIF: <?php echo htmlspecialchars($company['tax_id']); ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Client -->
            <div class="col-md-6">
                <h6 class="fw-bold text-uppercase text-muted mb-3">Client</h6>
                <div class="fw-bold fs-5 mb-2"><?php echo htmlspecialchars($client['name']); ?></div>
                <?php if ($client['company']): ?>
                    <div class="mb-2"><?php echo htmlspecialchars($client['company']); ?></div>
                <?php endif; ?>
                <?php if ($client['address']): ?>
                    <div class="mb-1"><?php echo nl2br(htmlspecialchars($client['address'])); ?></div>
                <?php endif; ?>
                <?php if ($client['city']): ?>
                    <div class="mb-1"><?php echo htmlspecialchars($client['city']); ?>
                        <?php if ($client['country']): ?>
                            , <?php echo htmlspecialchars($client['country']); ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($client['phone']): ?>
                    <div class="mb-1">
                        <i class="fas fa-phone me-2"></i>
                        <?php echo htmlspecialchars($client['phone']); ?>
                    </div>
                <?php endif; ?>
                <?php if ($client['email']): ?>
                    <div class="mb-1">
                        <i class="fas fa-envelope me-2"></i>
                        <?php echo htmlspecialchars($client['email']); ?>
                    </div>
                <?php endif; ?>
                <?php if ($client['tax_id']): ?>
                    <div class="mb-1">
                        <i class="fas fa-id-card me-2"></i>
                        NIF: <?php echo htmlspecialchars($client['tax_id']); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Articles -->
        <div class="table-responsive mb-5">
            <table class="table invoice-table">
                <thead>
                    <tr>
                        <th class="text-start">Description</th>
                        <th class="text-center">Qté</th>
                        <th class="text-end">Prix unitaire</th>
                        <th class="text-end">TVA</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="text-start">
                                <div class="fw-medium"><?php echo htmlspecialchars($item['description']); ?></div>
                                <?php if ($item['product_name']): ?>
                                    <small class="text-muted"><?php echo htmlspecialchars($item['product_name']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo number_format($item['quantity'], 2, ',', ' '); ?></td>
                            <td class="text-end"><?php echo number_format($item['unit_price'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                            <td class="text-end"><?php echo number_format($item['tax_rate'], 2, ',', ' '); ?>%</td>
                            <td class="text-end fw-bold"><?php echo number_format($item['total'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Totaux -->
        <div class="row justify-content-end">
            <div class="col-md-6 col-lg-5">
                <div class="invoice-totals">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-end pe-3">Sous-total:</td>
                            <td class="text-end fw-bold"><?php echo number_format($invoice['subtotal'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3">TVA totale:</td>
                            <td class="text-end fw-bold"><?php echo number_format($invoice['tax_amount'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                        </tr>
                        <?php if ($invoice['discount_amount'] > 0): ?>
                        <tr>
                            <td class="text-end pe-3">Remise:</td>
                            <td class="text-end fw-bold text-danger">-<?php echo number_format($invoice['discount_amount'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr class="border-top">
                            <td class="text-end pe-3 fs-5">Total:</td>
                            <td class="text-end fs-5 fw-bold text-primary"><?php echo number_format($invoice['total'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                        </tr>
                        <?php if ($invoice['amount_paid'] > 0): ?>
                        <tr>
                            <td class="text-end pe-3">Payé:</td>
                            <td class="text-end fw-bold text-success"><?php echo number_format($invoice['amount_paid'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($invoice['balance_due'] > 0): ?>
                        <tr>
                            <td class="text-end pe-3">Solde dû:</td>
                            <td class="text-end fw-bold <?php echo $is_overdue ? 'text-danger' : 'text-warning'; ?>">
                                <?php echo number_format($invoice['balance_due'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Notes et conditions -->
        <?php if ($invoice['notes'] || $invoice['terms']): ?>
        <div class="row mt-5">
            <?php if ($invoice['notes']): ?>
            <div class="col-md-6">
                <h6 class="fw-bold text-uppercase text-muted mb-3">Notes</h6>
                <div class="border rounded p-3 bg-light">
                    <?php echo nl2br(htmlspecialchars($invoice['notes'])); ?>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($invoice['terms']): ?>
            <div class="col-md-6">
                <h6 class="fw-bold text-uppercase text-muted mb-3">Conditions de paiement</h6>
                <div class="border rounded p-3 bg-light">
                    <?php echo nl2br(htmlspecialchars($invoice['terms'])); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Pied de page -->
    <div class="invoice-footer">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="text-muted small">
                    <?php if (isset($company['footer_text']) && $company['footer_text']): ?>
                        <?php echo nl2br(htmlspecialchars($company['footer_text'])); ?>
                    <?php else: ?>
                        Merci pour votre confiance !<br>
                        Pour tout renseignement, contactez-nous à 
                        <?php echo htmlspecialchars($company['email'] ?? 'support@invoicepro.com'); ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <?php if (isset($invoice['qr_code']) && $invoice['qr_code']): ?>
                    <img src="<?php echo htmlspecialchars($invoice['qr_code']); ?>" 
                         alt="QR Code" width="80" height="80" class="me-3">
                <?php endif; ?>
                <div class="text-muted small">
                    Facture générée le <?php echo date('d/m/Y à H:i', strtotime($invoice['created_at'])); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Paiements (si disponibles) -->
<?php if (isset($payments) && !empty($payments)): ?>
<div class="card shadow-sm mb-4 no-print">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0">
            <i class="fas fa-money-bill-wave me-2"></i>Historique des paiements
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Méthode</th>
                        <th>Référence</th>
                        <th class="text-end">Montant</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($payment['payment_date'])); ?></td>
                            <td>
                                <?php 
                                $method_labels = [
                                    'cash' => 'Espèces',
                                    'bank_transfer' => 'Virement',
                                    'mobile_money' => 'Mobile Money',
                                    'card' => 'Carte',
                                    'check' => 'Chèque'
                                ];
                                echo $method_labels[$payment['method']] ?? $payment['method'];
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($payment['notes'] ?? ''); ?></td>
                            <td class="text-end fw-bold">
                                <?php echo number_format($payment['amount'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $payment['status'] == 'completed' ? 'success' : 'warning'; ?>">
                                    <?php echo $payment['status'] == 'completed' ? 'Complet' : 'En attente'; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="3" class="text-end">Total payé:</td>
                        <td class="text-end text-success"><?php echo number_format($invoice['amount_paid'], 0, ',', ' '); ?> <?php echo $currency_symbol; ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Informations additionnelles (seulement pour l'écran) -->
<div class="row no-print">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informations additionnelles
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td width="40%"><strong>Créée le:</strong></td>
                        <td><?php echo date('d/m/Y à H:i', strtotime($invoice['created_at'])); ?></td>
                    </tr>
                    <?php if ($invoice['sent_at']): ?>
                    <tr>
                        <td><strong>Envoyée le:</strong></td>
                        <td><?php echo date('d/m/Y à H:i', strtotime($invoice['sent_at'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($invoice['paid_at']): ?>
                    <tr>
                        <td><strong>Payée le:</strong></td>
                        <td><?php echo date('d/m/Y à H:i', strtotime($invoice['paid_at'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($invoice['viewed_at']): ?>
                    <tr>
                        <td><strong>Vue par le client le:</strong></td>
                        <td><?php echo date('d/m/Y à H:i', strtotime($invoice['viewed_at'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td><strong>Type:</strong></td>
                        <td>
                            <?php 
                            $type_labels = [
                                'invoice' => 'Facture',
                                'estimate' => 'Devis',
                                'proforma' => 'Facture proforma',
                                'credit' => 'Avoir'
                            ];
                            echo $type_labels[$invoice['type']] ?? 'Facture';
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Devise:</strong></td>
                        <td><?php echo htmlspecialchars($currency); ?> (<?php echo $currency_symbol; ?>)</td>
                    </tr>
                    <tr>
                        <td><strong>Lien public:</strong></td>
                        <td>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="publicLink" 
                                       value="<?php echo rtrim($_ENV['APP_URL'] ?? '', '/'); ?>/public/invoices/<?php echo $invoice['id']; ?>" 
                                       readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="copyPublicLink()">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Actions rapides
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if ($invoice['status'] == 'draft'): ?>
                        <button type="button" class="btn btn-success mb-2" onclick="markAsSent()">
                            <i class="fas fa-paper-plane me-2"></i>Marquer comme envoyée
                        </button>
                    <?php endif; ?>
                    
                    <?php if ($invoice['status'] == 'sent' && $invoice['balance_due'] > 0): ?>
                        <button type="button" class="btn btn-success mb-2" onclick="recordPayment()">
                            <i class="fas fa-money-bill-wave me-2"></i>Enregistrer un paiement
                        </button>
                    <?php endif; ?>
                    
                    <button type="button" class="btn btn-outline-primary mb-2" onclick="duplicateInvoice()">
                        <i class="fas fa-copy me-2"></i>Dupliquer cette facture
                    </button>
                    
                    <?php if ($invoice['status'] == 'draft'): ?>
                        <a href="/invoices/<?php echo $invoice['id']; ?>/edit" class="btn btn-outline-primary mb-2">
                            <i class="fas fa-edit me-2"></i>Modifier cette facture
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($invoice['status'] == 'draft'): ?>
                        <button type="button" class="btn btn-outline-danger" onclick="deleteInvoice()">
                            <i class="fas fa-trash me-2"></i>Supprimer cette facture
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts JavaScript -->
<script>
// Fonctions d'action
function sendByEmail() {
    if (confirm('Envoyer cette facture par email au client ?')) {
        showLoader();
        $.ajax({
            url: '/invoices/<?php echo $invoice['id']; ?>/send',
            method: 'POST',
            success: function(response) {
                hideLoader();
                showToast('success', 'Succès', 'Facture envoyée par email avec succès.');
            },
            error: function(xhr) {
                hideLoader();
                showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de l\'envoi de l\'email.');
            }
        });
    }
}

function sendByWhatsApp() {
    // Récupérer le numéro du client
    const clientPhone = '<?php echo $client["phone"] ?? ""; ?>';
    if (!clientPhone) {
        showToast('warning', 'Attention', 'Aucun numéro de téléphone disponible pour ce client.');
        return;
    }
    
    const message = `Bonjour, voici votre facture <?php echo $invoice["invoice_number"]; ?> : <?php echo rtrim($_ENV['APP_URL'] ?? '', '/'); ?>/public/invoices/<?php echo $invoice['id']; ?>`;
    const whatsappUrl = `https://wa.me/${clientPhone.replace(/\D/g, '')}?text=${encodeURIComponent(message)}`;
    
    window.open(whatsappUrl, '_blank');
}

function copyShareLink() {
    const link = '<?php echo rtrim($_ENV['APP_URL'] ?? '', '/'); ?>/public/invoices/<?php echo $invoice['id']; ?>';
    navigator.clipboard.writeText(link).then(function() {
        showToast('success', 'Succès', 'Lien copié dans le presse-papier.');
    }, function() {
        showToast('error', 'Erreur', 'Impossible de copier le lien.');
    });
}

function copyPublicLink() {
    const linkInput = document.getElementById('publicLink');
    linkInput.select();
    linkInput.setSelectionRange(0, 99999);
    
    navigator.clipboard.writeText(linkInput.value).then(function() {
        showToast('success', 'Succès', 'Lien public copié dans le presse-papier.');
    }, function() {
        showToast('error', 'Erreur', 'Impossible de copier le lien.');
    });
}

function downloadAsImage() {
    // Utiliser html2canvas pour capturer la facture
    if (typeof html2canvas === 'undefined') {
        // Charger la librairie si nécessaire
        const script = document.createElement('script');
        script.src = 'https://html2canvas.hertzen.com/dist/html2canvas.min.js';
        script.onload = function() {
            captureInvoice();
        };
        document.head.appendChild(script);
    } else {
        captureInvoice();
    }
    
    function captureInvoice() {
        showLoader();
        html2canvas(document.querySelector('.invoice-view'), {
            scale: 2,
            useCORS: true,
            logging: false,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            hideLoader();
            const link = document.createElement('a');
            link.download = 'facture-<?php echo $invoice["invoice_number"]; ?>.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        }).catch(error => {
            hideLoader();
            showToast('error', 'Erreur', 'Impossible de générer l\'image: ' + error.message);
        });
    }
}

function markAsSent() {
    if (confirm('Marquer cette facture comme envoyée ?')) {
        $.ajax({
            url: '/api/invoices/<?php echo $invoice['id']; ?>/mark-sent',
            method: 'POST',
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Succès', 'Facture marquée comme envoyée.');
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function() {
                showToast('error', 'Erreur', 'Impossible de marquer la facture comme envoyée.');
            }
        });
    }
}

function recordPayment() {
    const modalHtml = `
        <div class="modal fade" id="paymentModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Enregistrer un paiement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="paymentForm">
                            <div class="mb-3">
                                <label class="form-label">Montant</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="amount" 
                                           value="<?php echo $invoice['balance_due']; ?>" 
                                           min="0.01" max="<?php echo $invoice['balance_due']; ?>" step="0.01">
                                    <span class="input-group-text">FCFA</span>
                                </div>
                                <small class="text-muted">Solde dû: <?php echo number_format($invoice['balance_due'], 0, ',', ' '); ?> FCFA</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date de paiement</label>
                                <input type="date" class="form-control" name="payment_date" 
                                       value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Méthode de paiement</label>
                                <select class="form-select" name="method">
                                    <option value="cash">Espèces</option>
                                    <option value="bank_transfer">Virement bancaire</option>
                                    <option value="mobile_money">Mobile Money</option>
                                    <option value="card">Carte bancaire</option>
                                    <option value="check">Chèque</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Référence/Notes</label>
                                <input type="text" class="form-control" name="notes" 
                                       placeholder="Référence de transaction, notes...">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-primary" onclick="submitPayment()">Enregistrer</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    $('body').append(modalHtml);
    const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
    modal.show();
    
    // Nettoyer après fermeture
    $('#paymentModal').on('hidden.bs.modal', function() {
        $(this).remove();
    });
}

function submitPayment() {
    const formData = $('#paymentForm').serialize();
    
    $.ajax({
        url: '/api/invoices/<?php echo $invoice['id']; ?>/payments',
        method: 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                showToast('success', 'Succès', 'Paiement enregistré avec succès.');
                $('#paymentModal').modal('hide');
                setTimeout(() => location.reload(), 1500);
            }
        },
        error: function() {
            showToast('error', 'Erreur', 'Impossible d\'enregistrer le paiement.');
        }
    });
}

function duplicateInvoice() {
    if (confirm('Dupliquer cette facture ? Une nouvelle facture sera créée avec les mêmes articles.')) {
        $.ajax({
            url: '/api/invoices/<?php echo $invoice['id']; ?>/duplicate',
            method: 'POST',
            success: function(response) {
                if (response.success && response.invoice_id) {
                    showToast('success', 'Succès', 'Facture dupliquée avec succès.');
                    setTimeout(() => {
                        window.location.href = '/invoices/' + response.invoice_id;
                    }, 1500);
                }
            },
            error: function() {
                showToast('error', 'Erreur', 'Impossible de dupliquer la facture.');
            }
        });
    }
}

function deleteInvoice() {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette facture ? Cette action est irréversible.')) {
        $.ajax({
            url: '/invoices/<?php echo $invoice['id']; ?>',
            method: 'DELETE',
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Succès', 'Facture supprimée avec succès.');
                    setTimeout(() => {
                        window.location.href = '/invoices';
                    }, 1500);
                }
            },
            error: function() {
                showToast('error', 'Erreur', 'Impossible de supprimer la facture.');
            }
        });
    }
}

// Initialiser les tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
