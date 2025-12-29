<?php
/**
 * Édition d'un produit/service existant
 */
$page_title = 'Modifier le Produit';
$active_menu = 'products';
$breadcrumb = [
    ['title' => 'Dashboard', 'url' => '/dashboard'],
    ['title' => 'Produits', 'url' => '/products'],
    ['title' => htmlspecialchars($product['name']), 'url' => '/products/view/' . $product['id']],
    ['title' => 'Modifier', 'active' => true]
];
?>
<?php ob_start(); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2 text-primary"></i>
                            Modifier le produit
                        </h5>
                        <div>
                            <span class="badge bg-<?php echo $product['is_active'] ? 'success' : 'secondary'; ?>">
                                <?php echo $product['is_active'] ? 'Actif' : 'Inactif'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form id="editProductForm" method="POST" action="/products/update/<?php echo $product['id']; ?>" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                        <input type="hidden" name="_method" value="PUT">
                        
                        <!-- Informations de base -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Informations de base
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label required">Nom du produit/service</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?php echo htmlspecialchars($product['name']); ?>" 
                                       required maxlength="255">
                                <div class="invalid-feedback">
                                    Veuillez saisir le nom du produit/service.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="code" class="form-label">Code produit</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="code" name="code" 
                                           value="<?php echo htmlspecialchars($product['code']); ?>" 
                                           maxlength="50">
                                    <button class="btn btn-outline-secondary" type="button" id="generateCodeBtn">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                                <small class="form-text text-muted">Code unique d'identification</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label required">Type</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="product" <?php echo ($product['type'] == 'product') ? 'selected' : ''; ?>>Produit physique</option>
                                    <option value="service" <?php echo ($product['type'] == 'service') ? 'selected' : ''; ?>>Service</option>
                                </select>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un type.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Catégorie</label>
                                <input type="text" class="form-control" id="category" name="category" 
                                       value="<?php echo htmlspecialchars($product['category']); ?>" 
                                       list="categoryList" maxlength="100">
                                <datalist id="categoryList">
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo htmlspecialchars($category); ?>">
                                    <?php endforeach; ?>
                                </datalist>
                                <small class="form-text text-muted">Ex: Électronique, Consultation, etc.</small>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="3" maxlength="1000"><?php echo htmlspecialchars($product['description']); ?></textarea>
                                <small class="form-text text-muted">Description détaillée du produit/service</small>
                            </div>
                        </div>
                        
                        <!-- Prix et taxes -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    Prix et taxes
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="unit_price" class="form-label required">Prix unitaire (HT)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="unit_price" name="unit_price" 
                                           value="<?php echo htmlspecialchars($product['unit_price']); ?>" 
                                           step="0.01" min="0" required>
                                    <span class="input-group-text">F CFA</span>
                                </div>
                                <div class="invalid-feedback">
                                    Veuillez saisir un prix valide.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tax_rate" class="form-label">Taux de TVA/Taxe</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="tax_rate" name="tax_rate" 
                                           value="<?php echo htmlspecialchars($product['tax_rate']); ?>" 
                                           step="0.01" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                                <small class="form-text text-muted">Taux par défaut: 18%</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="XOF" <?php echo ($product['currency'] == 'XOF') ? 'selected' : ''; ?>>Franc CFA (XOF)</option>
                                    <option value="EUR" <?php echo ($product['currency'] == 'EUR') ? 'selected' : ''; ?>>Euro (€)</option>
                                    <option value="USD" <?php echo ($product['currency'] == 'USD') ? 'selected' : ''; ?>>Dollar ($)</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="unit" class="form-label">Unité de mesure</label>
                                <input type="text" class="form-control" id="unit" name="unit" 
                                       value="<?php echo htmlspecialchars($product['unit']); ?>" 
                                       maxlength="50">
                                <small class="form-text text-muted">Ex: pièce, kg, heure, mois</small>
                            </div>
                        </div>
                        
                        <!-- Gestion du stock (uniquement pour les produits physiques) -->
                        <div class="row mb-4" id="stockManagementSection" style="<?php echo ($product['type'] == 'product') ? '' : 'display: none;'; ?>">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-warehouse me-2"></i>
                                    Gestion du stock
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="stock_quantity" class="form-label">Quantité en stock</label>
                                <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                                       value="<?php echo htmlspecialchars($product['stock_quantity']); ?>" 
                                       step="0.01" min="0" <?php echo ($product['type'] == 'product') ? 'required' : ''; ?>>
                                <small class="form-text text-muted">Quantité disponible en stock</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="low_stock_threshold" class="form-label">Seuil d'alerte stock</label>
                                <input type="number" class="form-control" id="low_stock_threshold" name="low_stock_threshold" 
                                       value="<?php echo htmlspecialchars($product['low_stock_threshold']); ?>" 
                                       step="1" min="0">
                                <small class="form-text text-muted">Alerte quand le stock atteint cette valeur</small>
                            </div>
                        </div>
                        
                        <!-- Statistiques du produit -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Statistiques du produit
                                </h6>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="text-muted mb-1">Factures créées</h6>
                                        <h4 class="mb-0"><?php echo $product_stats['invoice_count']; ?></h4>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="text-muted mb-1">Quantité vendue</h6>
                                        <h4 class="mb-0"><?php echo $product_stats['total_quantity']; ?></h4>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="text-muted mb-1">Chiffre d'affaires</h6>
                                        <h4 class="mb-0"><?php echo number_format($product_stats['total_revenue'], 0, ',', ' '); ?> F</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statut -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-toggle-on me-2"></i>
                                    Statut
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                           value="1" <?php echo $product['is_active'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_active">
                                        Produit actif
                                    </label>
                                </div>
                                <small class="form-text text-muted">Un produit inactif n'apparaîtra pas dans la liste lors de la création de factures</small>
                            </div>
                        </div>
                        
                        <!-- Boutons d'action -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <a href="/products" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left me-2"></i>Retour
                                        </a>
                                        <a href="/products/view/<?php echo $product['id']; ?>" class="btn btn-outline-info ms-2">
                                            <i class="fas fa-eye me-2"></i>Voir
                                        </a>
                                    </div>
                                    <div>
                                        <button type="reset" class="btn btn-outline-secondary me-2">
                                            <i class="fas fa-redo me-2"></i>Annuler modifications
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Mettre à jour
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Historique des modifications -->
            <?php if (!empty($product_history)): ?>
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">
                            <i class="fas fa-history me-2 text-info"></i>
                            Historique des modifications
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <?php foreach ($product_history as $history): ?>
                                <div class="timeline-item mb-3">
                                    <div class="timeline-marker bg-<?php echo $history['type'] == 'create' ? 'success' : 'primary'; ?>"></div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($history['title']); ?></h6>
                                            <small class="text-muted"><?php echo $history['date']; ?></small>
                                        </div>
                                        <p class="mb-0 text-muted"><?php echo htmlspecialchars($history['description']); ?></p>
                                        <?php if ($history['user']): ?>
                                            <small class="text-muted">Par: <?php echo htmlspecialchars($history['user']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const stockSection = document.getElementById('stockManagementSection');
    const generateCodeBtn = document.getElementById('generateCodeBtn');
    const codeInput = document.getElementById('code');
    
    // Afficher/masquer la section de gestion du stock
    function toggleStockSection() {
        if (typeSelect.value === 'product') {
            stockSection.style.display = 'block';
            document.getElementById('stock_quantity').required = true;
        } else {
            stockSection.style.display = 'none';
            document.getElementById('stock_quantity').required = false;
        }
    }
    
    typeSelect.addEventListener('change', toggleStockSection);
    
    // Générer un code produit
    generateCodeBtn.addEventListener('click', function() {
        fetch('/api/products/generate-code')
            .then(response => response.json())
            .then(data => {
                if (data.code) {
                    codeInput.value = data.code;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });
    
    // Validation du formulaire
    const form = document.getElementById('editProductForm');
    
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        form.classList.add('was-validated');
    }, false);
    
    // Formatage du prix
    const priceInput = document.getElementById('unit_price');
    priceInput.addEventListener('blur', function() {
        const value = parseFloat(this.value);
        if (!isNaN(value)) {
            this.value = value.toFixed(2);
        }
    });
    
    // Auto-sauvegarde
    let autoSaveTimer;
    const formInputs = form.querySelectorAll('input, select, textarea');
    
    formInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                // Option: implémenter l'auto-sauvegarde ici
                console.log('Auto-save triggered');
            }, 2000);
        });
    });
    
    // Confirmation avant de quitter si modifications
    let hasChanges = false;
    
    formInputs.forEach(input => {
        const originalValue = input.value;
        input.addEventListener('input', function() {
            hasChanges = this.value !== originalValue;
        });
    });
    
    window.addEventListener('beforeunload', function(e) {
        if (hasChanges) {
            e.preventDefault();
            e.returnValue = 'Vous avez des modifications non sauvegardées. Voulez-vous vraiment quitter ?';
        }
    });
});
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 10px;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-content {
    padding-left: 15px;
    border-left: 2px solid #e9ecef;
}
</style>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
