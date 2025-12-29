<?php
/**
 * Vue d'édition d'une facture
 * Variables attendues:
 * - $invoice: array des données de la facture
 * - $clients: array des clients
 * - $products: array des produits
 * - $items: array des articles de la facture
 */
$page_title = "Modifier la facture " . htmlspecialchars($invoice['invoice_number']);
$active_menu = "invoices";
$breadcrumb = [
    ['title' => 'Factures', 'url' => '/invoices'],
    ['title' => htmlspecialchars($invoice['invoice_number']), 'url' => '/invoices/' . $invoice['id']],
    ['title' => 'Modifier', 'active' => true]
];
?>
<!-- Styles spécifiques à l'édition -->
<style>
    .invoice-status-badge {
        font-size: 0.8em;
        padding: 0.3em 0.8em;
    }
    
    .invoice-actions {
        position: sticky;
        top: 20px;
        z-index: 100;
    }
    
    .history-timeline {
        border-left: 2px solid #dee2e6;
        padding-left: 20px;
        margin-left: 10px;
    }
    
    .history-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .history-item:before {
        content: '';
        position: absolute;
        left: -26px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #4361ee;
    }
</style>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Modifier la facture
                    </h5>
                    <div>
                        <span class="badge invoice-status-badge bg-<?php 
                            echo match($invoice['status']) {
                                'draft' => 'secondary',
                                'sent' => 'info',
                                'paid' => 'success',
                                'overdue' => 'danger',
                                default => 'warning'
                            };
                        ?>">
                            <?php echo match($invoice['status']) {
                                'draft' => 'Brouillon',
                                'sent' => 'Envoyée',
                                'paid' => 'Payée',
                                'overdue' => 'En retard',
                                default => 'Inconnu'
                            }; ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form id="invoiceForm" action="/invoices/update/<?php echo $invoice['id']; ?>" method="POST">
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="invoice_id" value="<?php echo $invoice['id']; ?>">
                    
                    <!-- Informations de base -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                <select name="client_id" id="client_id" class="form-select select2" required>
                                    <option value="">Sélectionner un client...</option>
                                    <?php foreach ($clients as $client): ?>
                                        <option value="<?php echo $client['id']; ?>" 
                                                <?php echo $client['id'] == $invoice['client_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($client['name']); ?>
                                            <?php if ($client['company']): ?> (<?php echo htmlspecialchars($client['company']); ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="issue_date" class="form-label">Date d'émission <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control datepicker" id="issue_date" name="issue_date" 
                                               value="<?php echo htmlspecialchars($invoice['issue_date']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="due_date" class="form-label">Date d'échéance</label>
                                        <input type="date" class="form-control datepicker" id="due_date" name="due_date" 
                                               value="<?php echo htmlspecialchars($invoice['due_date'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_number" class="form-label">Numéro de facture</label>
                                <input type="text" class="form-control" id="invoice_number" name="invoice_number" 
                                       value="<?php echo htmlspecialchars($invoice['invoice_number']); ?>" readonly>
                            </div>
                            
                            <div class="mb-3">
                                <label for="reference" class="form-label">Référence</label>
                                <input type="text" class="form-control" id="reference" name="reference" 
                                       value="<?php echo htmlspecialchars($invoice['reference'] ?? ''); ?>"
                                       placeholder="Réf. commande, devis, etc.">
                            </div>
                            
                            <div class="mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <select name="currency" id="currency" class="form-select">
                                    <option value="XOF" <?php echo $invoice['currency'] == 'XOF' ? 'selected' : ''; ?>>FCFA (XOF)</option>
                                    <option value="EUR" <?php echo $invoice['currency'] == 'EUR' ? 'selected' : ''; ?>>Euro (€)</option>
                                    <option value="USD" <?php echo $invoice['currency'] == 'USD' ? 'selected' : ''; ?>>Dollar US ($)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Articles de la facture -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Articles de la facture</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addItem()">
                                <i class="fas fa-plus me-1"></i>Ajouter un article
                            </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table invoice-items-table" id="itemsTable">
                                <thead>
                                    <tr>
                                        <th width="40%">Description</th>
                                        <th width="15%">Quantité</th>
                                        <th width="15%">Prix unitaire</th>
                                        <th width="15%">TVA</th>
                                        <th width="10%">Total</th>
                                        <th width="5%"></th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    <?php if (!empty($items)): ?>
                                        <?php foreach ($items as $index => $item): ?>
                                            <tr class="item-row">
                                                <td>
                                                    <div class="d-flex">
                                                        <select class="form-select product-select" name="products[<?php echo $index; ?>]" 
                                                                onchange="updateProductDetails(this)">
                                                            <option value="">Choisir un produit...</option>
                                                            <?php foreach ($products as $product): ?>
                                                                <option value="<?php echo $product['id']; ?>" 
                                                                        data-price="<?php echo $product['unit_price']; ?>"
                                                                        data-tax="<?php echo $product['tax_rate']; ?>"
                                                                        data-description="<?php echo htmlspecialchars($product['description']); ?>"
                                                                        <?php echo $product['id'] == $item['product_id'] ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($product['name']); ?>
                                                                    (<?php echo number_format($product['unit_price'], 0, ',', ' '); ?> FCFA)
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <input type="hidden" name="product_id[<?php echo $index; ?>]" 
                                                               value="<?php echo $item['product_id']; ?>">
                                                    </div>
                                                    <textarea class="form-control mt-1 description-input" 
                                                              name="description[<?php echo $index; ?>]" 
                                                              rows="2" required><?php echo htmlspecialchars($item['description']); ?></textarea>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control quantity-input" 
                                                           name="quantity[<?php echo $index; ?>]" 
                                                           value="<?php echo $item['quantity']; ?>" 
                                                           min="0.01" step="0.01" onchange="calculateRow(this)">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control price-input" 
                                                           name="unit_price[<?php echo $index; ?>]" 
                                                           value="<?php echo $item['unit_price']; ?>" 
                                                           min="0" step="0.01" onchange="calculateRow(this)">
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control tax-input" 
                                                               name="tax_rate[<?php echo $index; ?>]" 
                                                               value="<?php echo $item['tax_rate']; ?>" 
                                                               min="0" max="100" step="0.01" onchange="calculateRow(this)">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="total-display"><?php echo number_format($item['total'], 0, ',', ' '); ?></span>
                                                        <input type="hidden" class="total-input" 
                                                               name="total[<?php echo $index; ?>]" value="<?php echo $item['total']; ?>">
                                                        <span class="ms-1">FCFA</span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-link remove-item" 
                                                            onclick="removeItem(this)">
                                                        <i class="fas fa-times text-danger"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Totaux -->
                    <div class="row justify-content-end">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sous-total:</span>
                                        <span id="subtotalDisplay"><?php echo number_format($invoice['subtotal'], 0, ',', ' '); ?> FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>TVA totale:</span>
                                        <span id="taxTotalDisplay"><?php echo number_format($invoice['tax_amount'], 0, ',', ' '); ?> FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                                        <span>Total:</span>
                                        <span id="grandTotalDisplay"><?php echo number_format($invoice['total'], 0, ',', ' '); ?> FCFA</span>
                                    </div>
                                    <input type="hidden" name="subtotal" id="subtotalInput" value="<?php echo $invoice['subtotal']; ?>">
                                    <input type="hidden" name="tax_total" id="taxTotalInput" value="<?php echo $invoice['tax_amount']; ?>">
                                    <input type="hidden" name="grand_total" id="grandTotalInput" value="<?php echo $invoice['total']; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes et conditions -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes (facultatif)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($invoice['notes'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="terms" class="form-label">Conditions de paiement</label>
                                <textarea class="form-control" id="terms" name="terms" rows="3"><?php echo htmlspecialchars($invoice['terms'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons d'action -->
                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="/invoices/<?php echo $invoice['id']; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                        </div>
                        <div>
                            <button type="submit" name="action" value="update" class="btn btn-primary me-2">
                                <i class="fas fa-save me-1"></i>Mettre à jour
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="previewInvoice()">
                                <i class="fas fa-eye me-1"></i>Prévisualiser
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Historique des modifications -->
        <?php if (isset($history) && !empty($history)): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Historique des modifications
                </h5>
            </div>
            <div class="card-body">
                <div class="history-timeline">
                    <?php foreach ($history as $event): ?>
                    <div class="history-item">
                        <div class="d-flex justify-content-between">
                            <strong><?php echo htmlspecialchars($event['action']); ?></strong>
                            <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($event['created_at'])); ?></small>
                        </div>
                        <p class="mb-1"><?php echo htmlspecialchars($event['description']); ?></p>
                        <small class="text-muted">Par: <?php echo htmlspecialchars($event['user_name']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <!-- Actions rapides -->
        <div class="card shadow-sm invoice-actions mb-4">
            <div class="card-header bg-white py-3">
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
                    
                    <button type="button" class="btn btn-outline-secondary mb-2" onclick="downloadPDF()">
                        <i class="fas fa-file-pdf me-2"></i>Télécharger en PDF
                    </button>
                    
                    <button type="button" class="btn btn-outline-info mb-2" onclick="sendByEmail()">
                        <i class="fas fa-envelope me-2"></i>Envoyer par email
                    </button>
                    
                    <?php if ($invoice['status'] == 'draft'): ?>
                        <button type="button" class="btn btn-outline-danger" onclick="deleteInvoice()">
                            <i class="fas fa-trash me-2"></i>Supprimer cette facture
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Informations de paiement -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-credit-card me-2"></i>État du paiement
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="progress" style="height: 10px;">
                        <?php 
                        $percentage = $invoice['total'] > 0 ? ($invoice['amount_paid'] / $invoice['total']) * 100 : 0;
                        $progressClass = match(true) {
                            $percentage >= 100 => 'bg-success',
                            $percentage >= 50 => 'bg-warning',
                            default => 'bg-danger'
                        };
                        ?>
                        <div class="progress-bar <?php echo $progressClass; ?>" 
                             role="progressbar" 
                             style="width: <?php echo min($percentage, 100); ?>%">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small>Payé: <?php echo number_format($invoice['amount_paid'], 0, ',', ' '); ?> FCFA</small>
                        <small>Total: <?php echo number_format($invoice['total'], 0, ',', ' '); ?> FCFA</small>
                    </div>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <small class="text-muted d-block">Montant payé</small>
                            <strong class="text-success"><?php echo number_format($invoice['amount_paid'], 0, ',', ' '); ?> FCFA</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <small class="text-muted d-block">Solde dû</small>
                            <strong class="text-danger"><?php echo number_format($invoice['balance_due'], 0, ',', ' '); ?> FCFA</strong>
                        </div>
                    </div>
                </div>
                
                <?php if ($invoice['due_date']): ?>
                <div class="mt-3 text-center">
                    <small class="text-muted d-block">Échéance</small>
                    <strong class="<?php echo (strtotime($invoice['due_date']) < time() && $invoice['balance_due'] > 0) ? 'text-danger' : 'text-dark'; ?>">
                        <?php echo date('d/m/Y', strtotime($invoice['due_date'])); ?>
                    </strong>
                    <?php if (strtotime($invoice['due_date']) < time() && $invoice['balance_due'] > 0): ?>
                        <div class="text-danger small mt-1">
                            <i class="fas fa-exclamation-triangle me-1"></i>Échéance dépassée
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Informations du client -->
        <?php if (isset($client) && $client): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>Client
                </h5>
            </div>
            <div class="card-body">
                <h6 class="mb-3"><?php echo htmlspecialchars($client['name']); ?></h6>
                
                <?php if ($client['email']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">Email</small>
                    <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>" class="text-decoration-none">
                        <?php echo htmlspecialchars($client['email']); ?>
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if ($client['phone']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">Téléphone</small>
                    <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>" class="text-decoration-none">
                        <?php echo htmlspecialchars($client['phone']); ?>
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if ($client['address'] || $client['city']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">Adresse</small>
                    <div>
                        <?php echo htmlspecialchars($client['address'] ?? ''); ?><br>
                        <?php echo htmlspecialchars($client['city'] ?? ''); ?>
                        <?php if ($client['country']): ?>, <?php echo htmlspecialchars($client['country']); ?><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if ($client['tax_id']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">NIF</small>
                    <div><?php echo htmlspecialchars($client['tax_id']); ?></div>
                </div>
                <?php endif; ?>
                
                <div class="mt-3">
                    <a href="/clients/<?php echo $client['id']; ?>/edit" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit me-1"></i>Modifier le client
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Scripts JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les datepickers
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d",
        locale: "fr"
    });
    
    // Initialiser Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionnez...'
    });
    
    // Calculer les totaux initiaux
    calculateTotals();
});

// Fonctions d'actions rapides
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
    // Ouvrir un modal pour enregistrer un paiement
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

function downloadPDF() {
    window.open('/invoices/<?php echo $invoice['id']; ?>/pdf', '_blank');
}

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

function previewInvoice() {
    // Sauvegarder d'abord le formulaire
    const formData = new FormData(document.getElementById('invoiceForm'));
    
    $.ajax({
        url: '/api/invoices/preview',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success && response.html) {
                // Ouvrir une nouvelle fenêtre avec l'aperçu
                const previewWindow = window.open('', '_blank');
                previewWindow.document.write(response.html);
                previewWindow.document.close();
            }
        },
        error: function() {
            showToast('error', 'Erreur', 'Impossible de générer l\'aperçu.');
        }
    });
}

// Fonctions pour la gestion des articles (similaires à create.php)
function addItem() {
    const itemsBody = document.getElementById('itemsBody');
    const index = itemsBody.querySelectorAll('.item-row').length;
    
    const newRow = `
        <tr class="item-row">
            <td>
                <div class="d-flex">
                    <select class="form-select product-select" name="products[${index}]" onchange="updateProductDetails(this)">
                        <option value="">Choisir un produit...</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?php echo $product['id']; ?>" 
                                    data-price="<?php echo $product['unit_price']; ?>"
                                    data-tax="<?php echo $product['tax_rate']; ?>"
                                    data-description="<?php echo htmlspecialchars($product['description']); ?>">
                                <?php echo htmlspecialchars($product['name']); ?>
                                (<?php echo number_format($product['unit_price'], 0, ',', ' '); ?> FCFA)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="product_id[${index}]" value="">
                </div>
                <textarea class="form-control mt-1 description-input" name="description[${index}]" rows="2" required></textarea>
            </td>
            <td>
                <input type="number" class="form-control quantity-input" name="quantity[${index}]" 
                       value="1" min="0.01" step="0.01" onchange="calculateRow(this)">
            </td>
            <td>
                <input type="number" class="form-control price-input" name="unit_price[${index}]" 
                       value="0" min="0" step="0.01" onchange="calculateRow(this)">
            </td>
            <td>
                <div class="input-group">
                    <input type="number" class="form-control tax-input" name="tax_rate[${index}]" 
                           value="<?php echo $default_tax_rate ?? 18; ?>" min="0" max="100" step="0.01" onchange="calculateRow(this)">
                    <span class="input-group-text">%</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <span class="total-display">0</span>
                    <input type="hidden" class="total-input" name="total[${index}]" value="0">
                    <span class="ms-1">FCFA</span>
                </div>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-link remove-item" onclick="removeItem(this)">
                    <i class="fas fa-times text-danger"></i>
                </button>
            </td>
        </tr>
    `;
    
    itemsBody.insertAdjacentHTML('beforeend', newRow);
    calculateTotals();
}

function removeItem(button) {
    const row = button.closest('.item-row');
    if (document.querySelectorAll('.item-row').length > 1) {
        row.remove();
        calculateTotals();
    } else {
        showToast('warning', 'Attention', 'Une facture doit avoir au moins un article.');
    }
}

function updateProductDetails(select) {
    const row = select.closest('.item-row');
    const selectedOption = select.options[select.selectedIndex];
    const priceInput = row.querySelector('.price-input');
    const taxInput = row.querySelector('.tax-input');
    const descriptionInput = row.querySelector('.description-input');
    const productIdInput = row.querySelector('input[name^="product_id"]');
    
    if (selectedOption.value) {
        const price = selectedOption.getAttribute('data-price');
        const tax = selectedOption.getAttribute('data-tax');
        const description = selectedOption.getAttribute('data-description');
        
        if (price) priceInput.value = price;
        if (tax) taxInput.value = tax;
        if (description) descriptionInput.value = description;
        if (productIdInput) productIdInput.value = selectedOption.value;
        
        calculateRow(priceInput);
    }
}

function calculateRow(input) {
    const row = input.closest('.item-row');
    const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
    const price = parseFloat(row.querySelector('.price-input').value) || 0;
    const taxRate = parseFloat(row.querySelector('.tax-input').value) || 0;
    
    const subtotal = quantity * price;
    const taxAmount = subtotal * (taxRate / 100);
    const total = subtotal + taxAmount;
    
    row.querySelector('.total-display').textContent = formatNumber(total);
    row.querySelector('.total-input').value = total;
    
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;
    let taxTotal = 0;
    let grandTotal = 0;
    
    document.querySelectorAll('.item-row').forEach(row => {
        const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const taxRate = parseFloat(row.querySelector('.tax-input').value) || 0;
        
        const rowSubtotal = quantity * price;
        const rowTax = rowSubtotal * (taxRate / 100);
        
        subtotal += rowSubtotal;
        taxTotal += rowTax;
        grandTotal += rowSubtotal + rowTax;
    });
    
    // Mettre à jour les affichages
    document.getElementById('subtotalDisplay').textContent = formatNumber(subtotal) + ' FCFA';
    document.getElementById('taxTotalDisplay').textContent = formatNumber(taxTotal) + ' FCFA';
    document.getElementById('grandTotalDisplay').textContent = formatNumber(grandTotal) + ' FCFA';
    
    // Mettre à jour les inputs cachés
    document.getElementById('subtotalInput').value = subtotal;
    document.getElementById('taxTotalInput').value = taxTotal;
    document.getElementById('grandTotalInput').value = grandTotal;
}

function formatNumber(num) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    }).format(num);
}
</script><?php
/**
 * Vue d'édition d'une facture
 * Variables attendues:
 * - $invoice: array des données de la facture
 * - $clients: array des clients
 * - $products: array des produits
 * - $items: array des articles de la facture
 */
$page_title = "Modifier la facture " . htmlspecialchars($invoice['invoice_number']);
$active_menu = "invoices";
$breadcrumb = [
    ['title' => 'Factures', 'url' => '/invoices'],
    ['title' => htmlspecialchars($invoice['invoice_number']), 'url' => '/invoices/' . $invoice['id']],
    ['title' => 'Modifier', 'active' => true]
];
?>
<!-- Styles spécifiques à l'édition -->
<style>
    .invoice-status-badge {
        font-size: 0.8em;
        padding: 0.3em 0.8em;
    }
    
    .invoice-actions {
        position: sticky;
        top: 20px;
        z-index: 100;
    }
    
    .history-timeline {
        border-left: 2px solid #dee2e6;
        padding-left: 20px;
        margin-left: 10px;
    }
    
    .history-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .history-item:before {
        content: '';
        position: absolute;
        left: -26px;
        top: 5px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #4361ee;
    }
</style>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Modifier la facture
                    </h5>
                    <div>
                        <span class="badge invoice-status-badge bg-<?php 
                            echo match($invoice['status']) {
                                'draft' => 'secondary',
                                'sent' => 'info',
                                'paid' => 'success',
                                'overdue' => 'danger',
                                default => 'warning'
                            };
                        ?>">
                            <?php echo match($invoice['status']) {
                                'draft' => 'Brouillon',
                                'sent' => 'Envoyée',
                                'paid' => 'Payée',
                                'overdue' => 'En retard',
                                default => 'Inconnu'
                            }; ?>
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form id="invoiceForm" action="/invoices/update/<?php echo $invoice['id']; ?>" method="POST">
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="invoice_id" value="<?php echo $invoice['id']; ?>">
                    
                    <!-- Informations de base -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                <select name="client_id" id="client_id" class="form-select select2" required>
                                    <option value="">Sélectionner un client...</option>
                                    <?php foreach ($clients as $client): ?>
                                        <option value="<?php echo $client['id']; ?>" 
                                                <?php echo $client['id'] == $invoice['client_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($client['name']); ?>
                                            <?php if ($client['company']): ?> (<?php echo htmlspecialchars($client['company']); ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="issue_date" class="form-label">Date d'émission <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control datepicker" id="issue_date" name="issue_date" 
                                               value="<?php echo htmlspecialchars($invoice['issue_date']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="due_date" class="form-label">Date d'échéance</label>
                                        <input type="date" class="form-control datepicker" id="due_date" name="due_date" 
                                               value="<?php echo htmlspecialchars($invoice['due_date'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="invoice_number" class="form-label">Numéro de facture</label>
                                <input type="text" class="form-control" id="invoice_number" name="invoice_number" 
                                       value="<?php echo htmlspecialchars($invoice['invoice_number']); ?>" readonly>
                            </div>
                            
                            <div class="mb-3">
                                <label for="reference" class="form-label">Référence</label>
                                <input type="text" class="form-control" id="reference" name="reference" 
                                       value="<?php echo htmlspecialchars($invoice['reference'] ?? ''); ?>"
                                       placeholder="Réf. commande, devis, etc.">
                            </div>
                            
                            <div class="mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <select name="currency" id="currency" class="form-select">
                                    <option value="XOF" <?php echo $invoice['currency'] == 'XOF' ? 'selected' : ''; ?>>FCFA (XOF)</option>
                                    <option value="EUR" <?php echo $invoice['currency'] == 'EUR' ? 'selected' : ''; ?>>Euro (€)</option>
                                    <option value="USD" <?php echo $invoice['currency'] == 'USD' ? 'selected' : ''; ?>>Dollar US ($)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Articles de la facture -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Articles de la facture</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addItem()">
                                <i class="fas fa-plus me-1"></i>Ajouter un article
                            </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table invoice-items-table" id="itemsTable">
                                <thead>
                                    <tr>
                                        <th width="40%">Description</th>
                                        <th width="15%">Quantité</th>
                                        <th width="15%">Prix unitaire</th>
                                        <th width="15%">TVA</th>
                                        <th width="10%">Total</th>
                                        <th width="5%"></th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    <?php if (!empty($items)): ?>
                                        <?php foreach ($items as $index => $item): ?>
                                            <tr class="item-row">
                                                <td>
                                                    <div class="d-flex">
                                                        <select class="form-select product-select" name="products[<?php echo $index; ?>]" 
                                                                onchange="updateProductDetails(this)">
                                                            <option value="">Choisir un produit...</option>
                                                            <?php foreach ($products as $product): ?>
                                                                <option value="<?php echo $product['id']; ?>" 
                                                                        data-price="<?php echo $product['unit_price']; ?>"
                                                                        data-tax="<?php echo $product['tax_rate']; ?>"
                                                                        data-description="<?php echo htmlspecialchars($product['description']); ?>"
                                                                        <?php echo $product['id'] == $item['product_id'] ? 'selected' : ''; ?>>
                                                                    <?php echo htmlspecialchars($product['name']); ?>
                                                                    (<?php echo number_format($product['unit_price'], 0, ',', ' '); ?> FCFA)
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <input type="hidden" name="product_id[<?php echo $index; ?>]" 
                                                               value="<?php echo $item['product_id']; ?>">
                                                    </div>
                                                    <textarea class="form-control mt-1 description-input" 
                                                              name="description[<?php echo $index; ?>]" 
                                                              rows="2" required><?php echo htmlspecialchars($item['description']); ?></textarea>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control quantity-input" 
                                                           name="quantity[<?php echo $index; ?>]" 
                                                           value="<?php echo $item['quantity']; ?>" 
                                                           min="0.01" step="0.01" onchange="calculateRow(this)">
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control price-input" 
                                                           name="unit_price[<?php echo $index; ?>]" 
                                                           value="<?php echo $item['unit_price']; ?>" 
                                                           min="0" step="0.01" onchange="calculateRow(this)">
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control tax-input" 
                                                               name="tax_rate[<?php echo $index; ?>]" 
                                                               value="<?php echo $item['tax_rate']; ?>" 
                                                               min="0" max="100" step="0.01" onchange="calculateRow(this)">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="total-display"><?php echo number_format($item['total'], 0, ',', ' '); ?></span>
                                                        <input type="hidden" class="total-input" 
                                                               name="total[<?php echo $index; ?>]" value="<?php echo $item['total']; ?>">
                                                        <span class="ms-1">FCFA</span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-link remove-item" 
                                                            onclick="removeItem(this)">
                                                        <i class="fas fa-times text-danger"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Totaux -->
                    <div class="row justify-content-end">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sous-total:</span>
                                        <span id="subtotalDisplay"><?php echo number_format($invoice['subtotal'], 0, ',', ' '); ?> FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>TVA totale:</span>
                                        <span id="taxTotalDisplay"><?php echo number_format($invoice['tax_amount'], 0, ',', ' '); ?> FCFA</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                                        <span>Total:</span>
                                        <span id="grandTotalDisplay"><?php echo number_format($invoice['total'], 0, ',', ' '); ?> FCFA</span>
                                    </div>
                                    <input type="hidden" name="subtotal" id="subtotalInput" value="<?php echo $invoice['subtotal']; ?>">
                                    <input type="hidden" name="tax_total" id="taxTotalInput" value="<?php echo $invoice['tax_amount']; ?>">
                                    <input type="hidden" name="grand_total" id="grandTotalInput" value="<?php echo $invoice['total']; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes et conditions -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes (facultatif)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($invoice['notes'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="terms" class="form-label">Conditions de paiement</label>
                                <textarea class="form-control" id="terms" name="terms" rows="3"><?php echo htmlspecialchars($invoice['terms'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons d'action -->
                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="/invoices/<?php echo $invoice['id']; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                        </div>
                        <div>
                            <button type="submit" name="action" value="update" class="btn btn-primary me-2">
                                <i class="fas fa-save me-1"></i>Mettre à jour
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="previewInvoice()">
                                <i class="fas fa-eye me-1"></i>Prévisualiser
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Historique des modifications -->
        <?php if (isset($history) && !empty($history)): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Historique des modifications
                </h5>
            </div>
            <div class="card-body">
                <div class="history-timeline">
                    <?php foreach ($history as $event): ?>
                    <div class="history-item">
                        <div class="d-flex justify-content-between">
                            <strong><?php echo htmlspecialchars($event['action']); ?></strong>
                            <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($event['created_at'])); ?></small>
                        </div>
                        <p class="mb-1"><?php echo htmlspecialchars($event['description']); ?></p>
                        <small class="text-muted">Par: <?php echo htmlspecialchars($event['user_name']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <!-- Actions rapides -->
        <div class="card shadow-sm invoice-actions mb-4">
            <div class="card-header bg-white py-3">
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
                    
                    <button type="button" class="btn btn-outline-secondary mb-2" onclick="downloadPDF()">
                        <i class="fas fa-file-pdf me-2"></i>Télécharger en PDF
                    </button>
                    
                    <button type="button" class="btn btn-outline-info mb-2" onclick="sendByEmail()">
                        <i class="fas fa-envelope me-2"></i>Envoyer par email
                    </button>
                    
                    <?php if ($invoice['status'] == 'draft'): ?>
                        <button type="button" class="btn btn-outline-danger" onclick="deleteInvoice()">
                            <i class="fas fa-trash me-2"></i>Supprimer cette facture
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Informations de paiement -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-credit-card me-2"></i>État du paiement
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="progress" style="height: 10px;">
                        <?php 
                        $percentage = $invoice['total'] > 0 ? ($invoice['amount_paid'] / $invoice['total']) * 100 : 0;
                        $progressClass = match(true) {
                            $percentage >= 100 => 'bg-success',
                            $percentage >= 50 => 'bg-warning',
                            default => 'bg-danger'
                        };
                        ?>
                        <div class="progress-bar <?php echo $progressClass; ?>" 
                             role="progressbar" 
                             style="width: <?php echo min($percentage, 100); ?>%">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small>Payé: <?php echo number_format($invoice['amount_paid'], 0, ',', ' '); ?> FCFA</small>
                        <small>Total: <?php echo number_format($invoice['total'], 0, ',', ' '); ?> FCFA</small>
                    </div>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <small class="text-muted d-block">Montant payé</small>
                            <strong class="text-success"><?php echo number_format($invoice['amount_paid'], 0, ',', ' '); ?> FCFA</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-2">
                            <small class="text-muted d-block">Solde dû</small>
                            <strong class="text-danger"><?php echo number_format($invoice['balance_due'], 0, ',', ' '); ?> FCFA</strong>
                        </div>
                    </div>
                </div>
                
                <?php if ($invoice['due_date']): ?>
                <div class="mt-3 text-center">
                    <small class="text-muted d-block">Échéance</small>
                    <strong class="<?php echo (strtotime($invoice['due_date']) < time() && $invoice['balance_due'] > 0) ? 'text-danger' : 'text-dark'; ?>">
                        <?php echo date('d/m/Y', strtotime($invoice['due_date'])); ?>
                    </strong>
                    <?php if (strtotime($invoice['due_date']) < time() && $invoice['balance_due'] > 0): ?>
                        <div class="text-danger small mt-1">
                            <i class="fas fa-exclamation-triangle me-1"></i>Échéance dépassée
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Informations du client -->
        <?php if (isset($client) && $client): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>Client
                </h5>
            </div>
            <div class="card-body">
                <h6 class="mb-3"><?php echo htmlspecialchars($client['name']); ?></h6>
                
                <?php if ($client['email']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">Email</small>
                    <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>" class="text-decoration-none">
                        <?php echo htmlspecialchars($client['email']); ?>
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if ($client['phone']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">Téléphone</small>
                    <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>" class="text-decoration-none">
                        <?php echo htmlspecialchars($client['phone']); ?>
                    </a>
                </div>
                <?php endif; ?>
                
                <?php if ($client['address'] || $client['city']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">Adresse</small>
                    <div>
                        <?php echo htmlspecialchars($client['address'] ?? ''); ?><br>
                        <?php echo htmlspecialchars($client['city'] ?? ''); ?>
                        <?php if ($client['country']): ?>, <?php echo htmlspecialchars($client['country']); ?><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if ($client['tax_id']): ?>
                <div class="mb-2">
                    <small class="text-muted d-block">NIF</small>
                    <div><?php echo htmlspecialchars($client['tax_id']); ?></div>
                </div>
                <?php endif; ?>
                
                <div class="mt-3">
                    <a href="/clients/<?php echo $client['id']; ?>/edit" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit me-1"></i>Modifier le client
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Scripts JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les datepickers
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d",
        locale: "fr"
    });
    
    // Initialiser Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionnez...'
    });
    
    // Calculer les totaux initiaux
    calculateTotals();
});

// Fonctions d'actions rapides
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
    // Ouvrir un modal pour enregistrer un paiement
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

function downloadPDF() {
    window.open('/invoices/<?php echo $invoice['id']; ?>/pdf', '_blank');
}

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

function previewInvoice() {
    // Sauvegarder d'abord le formulaire
    const formData = new FormData(document.getElementById('invoiceForm'));
    
    $.ajax({
        url: '/api/invoices/preview',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success && response.html) {
                // Ouvrir une nouvelle fenêtre avec l'aperçu
                const previewWindow = window.open('', '_blank');
                previewWindow.document.write(response.html);
                previewWindow.document.close();
            }
        },
        error: function() {
            showToast('error', 'Erreur', 'Impossible de générer l\'aperçu.');
        }
    });
}

// Fonctions pour la gestion des articles (similaires à create.php)
function addItem() {
    const itemsBody = document.getElementById('itemsBody');
    const index = itemsBody.querySelectorAll('.item-row').length;
    
    const newRow = `
        <tr class="item-row">
            <td>
                <div class="d-flex">
                    <select class="form-select product-select" name="products[${index}]" onchange="updateProductDetails(this)">
                        <option value="">Choisir un produit...</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?php echo $product['id']; ?>" 
                                    data-price="<?php echo $product['unit_price']; ?>"
                                    data-tax="<?php echo $product['tax_rate']; ?>"
                                    data-description="<?php echo htmlspecialchars($product['description']); ?>">
                                <?php echo htmlspecialchars($product['name']); ?>
                                (<?php echo number_format($product['unit_price'], 0, ',', ' '); ?> FCFA)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="product_id[${index}]" value="">
                </div>
                <textarea class="form-control mt-1 description-input" name="description[${index}]" rows="2" required></textarea>
            </td>
            <td>
                <input type="number" class="form-control quantity-input" name="quantity[${index}]" 
                       value="1" min="0.01" step="0.01" onchange="calculateRow(this)">
            </td>
            <td>
                <input type="number" class="form-control price-input" name="unit_price[${index}]" 
                       value="0" min="0" step="0.01" onchange="calculateRow(this)">
            </td>
            <td>
                <div class="input-group">
                    <input type="number" class="form-control tax-input" name="tax_rate[${index}]" 
                           value="<?php echo $default_tax_rate ?? 18; ?>" min="0" max="100" step="0.01" onchange="calculateRow(this)">
                    <span class="input-group-text">%</span>
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <span class="total-display">0</span>
                    <input type="hidden" class="total-input" name="total[${index}]" value="0">
                    <span class="ms-1">FCFA</span>
                </div>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-link remove-item" onclick="removeItem(this)">
                    <i class="fas fa-times text-danger"></i>
                </button>
            </td>
        </tr>
    `;
    
    itemsBody.insertAdjacentHTML('beforeend', newRow);
    calculateTotals();
}

function removeItem(button) {
    const row = button.closest('.item-row');
    if (document.querySelectorAll('.item-row').length > 1) {
        row.remove();
        calculateTotals();
    } else {
        showToast('warning', 'Attention', 'Une facture doit avoir au moins un article.');
    }
}

function updateProductDetails(select) {
    const row = select.closest('.item-row');
    const selectedOption = select.options[select.selectedIndex];
    const priceInput = row.querySelector('.price-input');
    const taxInput = row.querySelector('.tax-input');
    const descriptionInput = row.querySelector('.description-input');
    const productIdInput = row.querySelector('input[name^="product_id"]');
    
    if (selectedOption.value) {
        const price = selectedOption.getAttribute('data-price');
        const tax = selectedOption.getAttribute('data-tax');
        const description = selectedOption.getAttribute('data-description');
        
        if (price) priceInput.value = price;
        if (tax) taxInput.value = tax;
        if (description) descriptionInput.value = description;
        if (productIdInput) productIdInput.value = selectedOption.value;
        
        calculateRow(priceInput);
    }
}

function calculateRow(input) {
    const row = input.closest('.item-row');
    const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
    const price = parseFloat(row.querySelector('.price-input').value) || 0;
    const taxRate = parseFloat(row.querySelector('.tax-input').value) || 0;
    
    const subtotal = quantity * price;
    const taxAmount = subtotal * (taxRate / 100);
    const total = subtotal + taxAmount;
    
    row.querySelector('.total-display').textContent = formatNumber(total);
    row.querySelector('.total-input').value = total;
    
    calculateTotals();
}

function calculateTotals() {
    let subtotal = 0;
    let taxTotal = 0;
    let grandTotal = 0;
    
    document.querySelectorAll('.item-row').forEach(row => {
        const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const taxRate = parseFloat(row.querySelector('.tax-input').value) || 0;
        
        const rowSubtotal = quantity * price;
        const rowTax = rowSubtotal * (taxRate / 100);
        
        subtotal += rowSubtotal;
        taxTotal += rowTax;
        grandTotal += rowSubtotal + rowTax;
    });
    
    // Mettre à jour les affichages
    document.getElementById('subtotalDisplay').textContent = formatNumber(subtotal) + ' FCFA';
    document.getElementById('taxTotalDisplay').textContent = formatNumber(taxTotal) + ' FCFA';
    document.getElementById('grandTotalDisplay').textContent = formatNumber(grandTotal) + ' FCFA';
    
    // Mettre à jour les inputs cachés
    document.getElementById('subtotalInput').value = subtotal;
    document.getElementById('taxTotalInput').value = taxTotal;
    document.getElementById('grandTotalInput').value = grandTotal;
}

function formatNumber(num) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    }).format(num);
}
</script>
