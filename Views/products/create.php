<?php
/**
 * Création d'un nouveau produit/service
 */
$page_title = 'Créer un Produit';
$active_menu = 'products';
$breadcrumb = [
    ['title' => 'Dashboard', 'url' => '/dashboard'],
    ['title' => 'Produits', 'url' => '/products'],
    ['title' => 'Créer', 'active' => true]
];
?>
<?php ob_start(); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2 text-primary"></i>
                        Nouveau produit/service
                    </h5>
                </div>
                <div class="card-body">
                    <form id="createProductForm" method="POST" action="/products/store" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                        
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
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                       required maxlength="255">
                                <div class="invalid-feedback">
                                    Veuillez saisir le nom du produit/service.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="code" class="form-label">Code produit</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="code" name="code" 
                                           value="<?php echo htmlspecialchars($_POST['code'] ?? ''); ?>" 
                                           maxlength="50" placeholder="Laissez vide pour générer automatiquement">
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
                                    <option value="product" <?php echo (($_POST['type'] ?? '') == 'product') ? 'selected' : ''; ?>>Produit physique</option>
                                    <option value="service" <?php echo (($_POST['type'] ?? '') == 'service') ? 'selected' : ''; ?>>Service</option>
                                </select>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un type.
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Catégorie</label>
                                <input type="text" class="form-control" id="category" name="category" 
                                       value="<?php echo htmlspecialchars($_POST['category'] ?? ''); ?>" 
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
                                          rows="3" maxlength="1000"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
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
                                           value="<?php echo htmlspecialchars($_POST['unit_price'] ?? '0'); ?>" 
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
                                           value="<?php echo htmlspecialchars($_POST['tax_rate'] ?? '18'); ?>" 
                                           step="0.01" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                                <small class="form-text text-muted">Taux par défaut: 18%</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">Devise</label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="XOF" selected>Franc CFA (XOF)</option>
                                    <option value="EUR">Euro (€)</option>
                                    <option value="USD">Dollar ($)</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="unit" class="form-label">Unité de mesure</label>
                                <input type="text" class="form-control" id="unit" name="unit" 
                                       value="<?php echo htmlspecialchars($_POST['unit'] ?? 'unité'); ?>" 
                                       maxlength="50">
                                <small class="form-text text-muted">Ex: pièce, kg, heure, mois</small>
                            </div>
                        </div>
                        
                        <!-- Gestion du stock (uniquement pour les produits physiques) -->
                        <div class="row mb-4" id="stockManagementSection" style="display: none;">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-warehouse me-2"></i>
                                    Gestion du stock
                                </h6>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="stock_quantity" class="form-label">Quantité en stock</label>
                                <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                                       value="<?php echo htmlspecialchars($_POST['stock_quantity'] ?? '0'); ?>" 
                                       step="0.01" min="0">
                                <small class="form-text text-muted">Quantité disponible en stock</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="low_stock_threshold" class="form-label">Seuil d'alerte stock</label>
                                <input type="number" class="form-control" id="low_stock_threshold" name="low_stock_threshold" 
                                       value="<?php echo htmlspecialchars($_POST['low_stock_threshold'] ?? '10'); ?>" 
                                       step="1" min="0">
                                <small class="form-text text-muted">Alerte quand le stock atteint cette valeur</small>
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
                                           value="1" <?php echo (($_POST['is_active'] ?? '1') == '1') ? 'checked' : ''; ?>>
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
                                    <a href="/products" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Retour
                                    </a>
                                    <div>
                                        <button type="reset" class="btn btn-outline-secondary me-2">
                                            <i class="fas fa-redo me-2"></i>Réinitialiser
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Enregistrer le produit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Aide contextuelle -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-question-circle me-2 text-info"></i>
                        Conseils pour créer un produit
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Nom clair:</strong> Utilisez un nom descriptif qui sera facile à retrouver
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Code unique:</strong> Laissez vide pour générer un code automatique
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Description détaillée:</strong> Décrivez précisément le produit/service
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>TVA/Taxe:</strong> Vérifiez le taux applicable selon votre pays
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Gestion du stock:</strong> Activez-la uniquement pour les produits physiques
                        </li>
                    </ul>
                </div>
            </div>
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
    toggleStockSection(); // Initial call
    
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
    const form = document.getElementById('createProductForm');
    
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
    
    // Auto-complétion de la catégorie
    const categoryInput = document.getElementById('category');
    const categoryList = document.getElementById('categoryList');
    
    // Ajouter une nouvelle catégorie si elle n'existe pas
    categoryInput.addEventListener('change', function() {
        const value = this.value.trim();
        if (value) {
            let exists = false;
            Array.from(categoryList.options).forEach(option => {
                if (option.value === value) {
                    exists = true;
                }
            });
            
            if (!exists) {
                const newOption = document.createElement('option');
                newOption.value = value;
                categoryList.appendChild(newOption);
            }
        }
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
