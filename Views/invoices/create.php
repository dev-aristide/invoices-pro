<?php
/**
 * Vue de création d'une facture
 * Variables attendues:
 * - $clients: array des clients
 * - $products: array des produits
 * - $default_tax_rate: float (taux de TVA par défaut)
 * - $invoice_prefix: string (préfixe de facture)
 */
$page_title = "Créer une nouvelle facture";
$active_menu = "invoices";
$breadcrumb = [
    ['title' => 'Factures', 'url' => '/invoices'],
    ['title' => 'Créer', 'active' => true]
];
?>
<!-- Styles spécifiques à la création de facture -->
<style>
    .invoice-items-table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    
    .invoice-items-table .item-row td {
        vertical-align: middle;
    }
    
    .invoice-items-table .remove-item {
        color: #dc3545;
        cursor: pointer;
    }
    
    .invoice-items-table .remove-item:hover {
        color: #bb2d3b;
    }
    
    .tax-badge {
        font-size: 0.8em;
        padding: 0.25em 0.5em;
    }
    
    .auto-calc {
        background-color: #e9ecef;
        border: 1px solid #ced4da;
        font-weight: 600;
    }
    
    .product-select {
        width: 100%;
    }
</style>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>Détails de la facture
                </h5>
            </div>
            <div class="card-body">
                <form id="invoiceForm" action="/invoices/create" method="POST">
                    <!-- Informations de base -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                <select name="client_id" id="client_id" class="form-select select2" required>
                                    <option value="">Sélectionner un client...</option>
                                    <?php foreach ($clients as $client): ?>
                                        <option value="<?php echo $client['id']; ?>">
                                            <?php echo htmlspecialchars($client['name']); ?>
                                            <?php if ($client['company']): ?> (<?php echo htmlspecialchars($client['company']); ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">
                                    <a href="/clients/create" class="text-decoration-none">
                                        <i class="fas fa-plus-circle me-1"></i>Ajouter un nouveau client
                                    </a>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="issue_date" class="form-label">Date d'émission <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control datepicker" id="issue_date" name="issue_date" 
                                               value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="due_date" class="form-label">Date d'échéance</label>
                                        <input type="date" class="form-control datepicker" id="due_date" name="due_date" 
                                               value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="reference" class="form-label">Référence</label>
                                <input type="text" class="form-control" id="reference" name="reference" 
                                       placeholder="Réf. commande, devis, etc.">
                            </div>
                            
                            <div class="mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <select name="currency" id="currency" class="form-select">
                                    <option value="XOF" selected>FCFA (XOF)</option>
                                    <option value="EUR">Euro (€)</option>
                                    <option value="USD">Dollar US ($)</option>
                                    <option value="CAD">Dollar Canadien</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Articles de la facture -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Articles de la facture</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addItemBtn">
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
                                    <!-- Les lignes seront ajoutées dynamiquement -->
                                    <tr class="item-row" id="itemRowTemplate" style="display: none;">
                                        <td>
                                            <div class="d-flex">
                                                <select class="form-select product-select" name="products[]" 
                                                        onchange="updateProductDetails(this)">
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
                                                <input type="hidden" name="product_id[]" value="">
                                            </div>
                                            <textarea class="form-control mt-1 description-input" name="description[]" 
                                                      rows="2" placeholder="Description détaillée..." required></textarea>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control quantity-input" name="quantity[]" 
                                                   value="1" min="0.01" step="0.01" onchange="calculateRow(this)">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control price-input" name="unit_price[]" 
                                                   value="0" min="0" step="0.01" onchange="calculateRow(this)">
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <input type="number" class="form-control tax-input" name="tax_rate[]" 
                                                       value="<?php echo $default_tax_rate; ?>" min="0" max="100" step="0.01" 
                                                       onchange="calculateRow(this)">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="total-display">0</span>
                                                <input type="hidden" class="total-input" name="total[]" value="0">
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
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="text-end">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" 
                                                    onclick="addItem()">
                                                <i class="fas fa-plus me-1"></i>Ajouter une ligne
                                            </button>
                                        </td>
                                    </tr>
                                </tfoot>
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
                                        <span id="subtotalDisplay">0</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>TVA totale:</span>
                                        <span id="taxTotalDisplay">0</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                                        <span>Total:</span>
                                        <span id="grandTotalDisplay">0</span>
                                    </div>
                                    <input type="hidden" name="subtotal" id="subtotalInput" value="0">
                                    <input type="hidden" name="tax_total" id="taxTotalInput" value="0">
                                    <input type="hidden" name="grand_total" id="grandTotalInput" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes et conditions -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes (facultatif)</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" 
                                          placeholder="Notes internes, commentaires..."></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="terms" class="form-label">Conditions de paiement</label>
                                <textarea class="form-control" id="terms" name="terms" rows="3" 
                                          placeholder="Conditions de paiement...">Paiement dans les 30 jours</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons d'action -->
                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="/invoices" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Retour
                            </a>
                        </div>
                        <div>
                            <button type="submit" name="action" value="save_draft" class="btn btn-outline-primary me-2">
                                <i class="fas fa-save me-1"></i>Enregistrer comme brouillon
                            </button>
                            <button type="submit" name="action" value="save_send" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Enregistrer et envoyer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Aperçu rapide -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-eye me-2"></i>Aperçu rapide
                </h5>
            </div>
            <div class="card-body">
                <div class="preview-section mb-3">
                    <h6 class="text-muted mb-2">Client</h6>
                    <div id="clientPreview" class="text-muted">Aucun client sélectionné</div>
                </div>
                
                <div class="preview-section mb-3">
                    <h6 class="text-muted mb-2">Date d'échéance</h6>
                    <div id="dueDatePreview">-</div>
                </div>
                
                <div class="preview-section mb-3">
                    <h6 class="text-muted mb-2">Articles</h6>
                    <div id="itemsPreview" class="text-muted">Aucun article ajouté</div>
                </div>
                
                <div class="preview-section">
                    <h6 class="text-muted mb-2">Total estimé</h6>
                    <div class="fs-4 fw-bold" id="totalPreview">0 FCFA</div>
                </div>
            </div>
        </div>
        
        <!-- Raccourcis rapides -->
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Raccourcis
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-secondary text-start" onclick="duplicateLastInvoice()">
                        <i class="fas fa-copy me-2"></i>Dupliquer la dernière facture
                    </button>
                    <button type="button" class="btn btn-outline-secondary text-start" onclick="addCommonItems()">
                        <i class="fas fa-list me-2"></i>Ajouter des articles courants
                    </button>
                    <button type="button" class="btn btn-outline-secondary text-start" onclick="clearForm()">
                        <i class="fas fa-trash me-2"></i>Effacer le formulaire
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script JavaScript pour la gestion des articles -->
<script>
let itemCounter = 0;
let lastInvoiceData = null;

// Charger la dernière facture du même client si disponible
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser le datepicker
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d",
        locale: "fr",
        minDate: "today"
    });
    
    // Initialiser Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionnez...'
    });
    
    // Ajouter la première ligne d'article
    addItem();
    
    // Mettre à jour l'aperçu quand le client change
    $('#client_id').on('change', updatePreview);
    
    // Mettre à jour l'aperçu quand la date change
    $('#issue_date, #due_date').on('change', updatePreview);
    
    // Charger les données du dernier client sélectionné
    const lastClientId = localStorage.getItem('lastInvoiceClient');
    if (lastClientId) {
        $('#client_id').val(lastClientId).trigger('change');
    }
});

// Ajouter une ligne d'article
function addItem(productData = null) {
    const template = document.getElementById('itemRowTemplate');
    const newRow = template.cloneNode(true);
    newRow.id = 'itemRow_' + itemCounter;
    newRow.style.display = '';
    
    // Mettre à jour les noms des champs
    const inputs = newRow.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        const name = input.getAttribute('name');
        if (name) {
            input.setAttribute('name', name.replace('[]', '[' + itemCounter + ']'));
            input.setAttribute('data-index', itemCounter);
        }
    });
    
    // Si des données produit sont fournies, remplir la ligne
    if (productData) {
        const select = newRow.querySelector('.product-select');
        const description = newRow.querySelector('.description-input');
        const price = newRow.querySelector('.price-input');
        const tax = newRow.querySelector('.tax-input');
        const quantity = newRow.querySelector('.quantity-input');
        
        if (productData.product_id) {
            select.value = productData.product_id;
            updateProductDetails(select);
        }
        
        if (productData.description) {
            description.value = productData.description;
        }
        
        if (productData.unit_price) {
            price.value = productData.unit_price;
        }
        
        if (productData.tax_rate) {
            tax.value = productData.tax_rate;
        }
        
        if (productData.quantity) {
            quantity.value = productData.quantity;
        }
        
        calculateRow(price);
    }
    
    document.getElementById('itemsBody').appendChild(newRow);
    itemCounter++;
    
    // Réinitialiser les totaux
    calculateTotals();
    updatePreview();
}

// Supprimer une ligne d'article
function removeItem(button) {
    const row = button.closest('.item-row');
    if (document.querySelectorAll('.item-row:not([style*="display: none"])').length > 1) {
        row.remove();
        calculateTotals();
        updatePreview();
    } else {
        showToast('warning', 'Impossible', 'Une facture doit avoir au moins un article.');
    }
}

// Mettre à jour les détails du produit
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
        
        if (price) {
            priceInput.value = price;
        }
        
        if (tax) {
            taxInput.value = tax;
        }
        
        if (description) {
            descriptionInput.value = description;
        }
        
        if (productIdInput) {
            productIdInput.value = selectedOption.value;
        }
        
        calculateRow(priceInput);
    }
}

// Calculer une ligne individuelle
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
    updatePreview();
}

// Calculer les totaux généraux
function calculateTotals() {
    let subtotal = 0;
    let taxTotal = 0;
    let grandTotal = 0;
    
    document.querySelectorAll('.item-row:not([style*="display: none"])').forEach(row => {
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

// Formater un nombre
function formatNumber(num) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    }).format(num);
}

// Mettre à jour l'aperçu
function updatePreview() {
    // Client
    const clientSelect = document.getElementById('client_id');
    const clientText = clientSelect.options[clientSelect.selectedIndex]?.text || 'Aucun client sélectionné';
    document.getElementById('clientPreview').textContent = clientText;
    
    // Date d'échéance
    const dueDate = document.getElementById('due_date').value;
    if (dueDate) {
        const date = new Date(dueDate);
        document.getElementById('dueDatePreview').textContent = date.toLocaleDateString('fr-FR');
    } else {
        document.getElementById('dueDatePreview').textContent = '-';
    }
    
    // Articles
    const itemCount = document.querySelectorAll('.item-row:not([style*="display: none"])').length;
    document.getElementById('itemsPreview').textContent = itemCount + ' article(s)';
    
    // Total
    const total = parseFloat(document.getElementById('grandTotalInput').value) || 0;
    document.getElementById('totalPreview').textContent = formatNumber(total) + ' FCFA';
}

// Dupliquer la dernière facture
function duplicateLastInvoice() {
    if (lastInvoiceData) {
        // Réinitialiser le formulaire
        clearForm();
        
        // Remplir avec les données de la dernière facture
        Object.keys(lastInvoiceData).forEach(key => {
            const element = document.getElementById(key);
            if (element) {
                element.value = lastInvoiceData[key];
            }
        });
        
        // Ajouter les articles
        lastInvoiceData.items.forEach(item => {
            addItem(item);
        });
        
        showToast('success', 'Succès', 'Dernière facture dupliquée avec succès.');
    } else {
        // Essayer de charger la dernière facture depuis l'API
        $.ajax({
            url: '/api/last-invoice',
            method: 'GET',
            success: function(response) {
                if (response.success && response.data) {
                    lastInvoiceData = response.data;
                    duplicateLastInvoice(); // Appel récursif
                } else {
                    showToast('info', 'Information', 'Aucune facture précédente trouvée.');
                }
            },
            error: function() {
                showToast('error', 'Erreur', 'Impossible de charger la dernière facture.');
            }
        });
    }
}

// Ajouter des articles courants
function addCommonItems() {
    const commonItems = [
        {
            description: 'Consultation initiale',
            unit_price: 50000,
            tax_rate: 18,
            quantity: 1
        },
        {
            description: 'Développement web',
            unit_price: 75000,
            tax_rate: 18,
            quantity: 1
        },
        {
            description: 'Maintenance mensuelle',
            unit_price: 25000,
            tax_rate: 18,
            quantity: 1
        }
    ];
    
    commonItems.forEach(item => {
        addItem(item);
    });
    
    showToast('success', 'Succès', 'Articles courants ajoutés.');
}

// Effacer le formulaire
function clearForm() {
    if (confirm('Êtes-vous sûr de vouloir effacer tous les champs ?')) {
        document.getElementById('invoiceForm').reset();
        document.getElementById('itemsBody').innerHTML = '';
        itemCounter = 0;
        addItem();
        calculateTotals();
        updatePreview();
        showToast('info', 'Formulaire réinitialisé', 'Tous les champs ont été effacés.');
    }
}

// Validation du formulaire avant soumission
document.getElementById('invoiceForm').addEventListener('submit', function(e) {
    // Validation des articles
    const items = document.querySelectorAll('.item-row:not([style*="display: none"])');
    if (items.length === 0) {
        e.preventDefault();
        showToast('error', 'Erreur', 'Veuillez ajouter au moins un article.');
        return;
    }
    
    // Validation du client
    const clientId = document.getElementById('client_id').value;
    if (!clientId) {
        e.preventDefault();
        showToast('error', 'Erreur', 'Veuillez sélectionner un client.');
        return;
    }
    
    // Validation des descriptions
    let hasEmptyDescription = false;
    items.forEach(row => {
        const description = row.querySelector('.description-input').value.trim();
        if (!description) {
            hasEmptyDescription = true;
            row.querySelector('.description-input').classList.add('is-invalid');
        }
    });
    
    if (hasEmptyDescription) {
        e.preventDefault();
        showToast('error', 'Erreur', 'Veuillez remplir toutes les descriptions d\'articles.');
        return;
    }
    
    // Sauvegarder le client pour la prochaine fois
    localStorage.setItem('lastInvoiceClient', clientId);
    
    // Afficher le loader
    showLoader();
});
</script>
