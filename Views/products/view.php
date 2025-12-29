<?php
/**
 * Vue détaillée d'un produit/service
 */
$page_title = htmlspecialchars($product['name']);
$active_menu = 'products';
$breadcrumb = [
    ['title' => 'Dashboard', 'url' => '/dashboard'],
    ['title' => 'Produits', 'url' => '/products'],
    ['title' => htmlspecialchars($product['name']), 'active' => true]
];
?>
<?php ob_start(); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- En-tête produit -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex align-items-center">
                            <div class="me-4">
                                <?php if ($product['type'] == 'product'): ?>
                                    <div class="avatar-lg bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-box fa-2x"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="avatar-lg bg-info-light text-info rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="fas fa-concierge-bell fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h1 class="h3 mb-1"><?php echo htmlspecialchars($product['name']); ?></h1>
                                <div class="d-flex align-items-center flex-wrap">
                                    <span class="badge bg-<?php echo $product['type'] == 'product' ? 'primary' : 'info'; ?> me-2 mb-1">
                                        <?php echo $product['type'] == 'product' ? 'Produit' : 'Service'; ?>
                                    </span>
                                    <span class="badge bg-<?php echo $product['is_active'] ? 'success' : 'secondary'; ?> me-2 mb-1">
                                        <?php echo $product['is_active'] ? 'Actif' : 'Inactif'; ?>
                                    </span>
                                    <?php if ($product['category']): ?>
                                        <span class="badge bg-light text-dark me-2 mb-1">
                                            <?php echo htmlspecialchars($product['category']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="badge bg-light text-dark me-2 mb-1">
                                        Code: <?php echo htmlspecialchars($product['code']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/products/edit/<?php echo $product['id']; ?>">
                                        <i class="fas fa-edit me-2"></i>Modifier
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/invoices/create?product_id=<?php echo $product['id']; ?>">
                                        <i class="fas fa-file-invoice me-2"></i>Créer facture
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="#" 
                                       onclick="confirmDelete(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>')">
                                        <i class="fas fa-trash me-2"></i>Supprimer
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Informations du produit
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Description</label>
                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($product['description'] ?: 'Aucune description')); ?></p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Date de création</label>
                                    <p class="mb-0"><?php echo date('d/m/Y H:i', strtotime($product['created_at'])); ?></p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Prix unitaire (HT)</label>
                                    <h4 class="text-primary mb-0">
                                        <?php echo number_format($product['unit_price'], 0, ',', ' '); ?> F CFA
                                    </h4>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Taux de TVA/Taxe</label>
                                    <p class="mb-0"><?php echo $product['tax_rate']; ?>%</p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Unité de mesure</label>
                                    <p class="mb-0"><?php echo htmlspecialchars($product['unit']); ?></p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted">Devise</label>
                                    <p class="mb-0"><?php echo $product['currency']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gestion du stock (si produit physique) -->
                    <?php if ($product['type'] == 'product'): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-warehouse me-2"></i>
                                    Gestion du stock
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">Quantité en stock</label>
                                        <div class="d-flex align-items-center">
                                            <h3 class="mb-0 me-3"><?php echo $product['stock_quantity']; ?></h3>
                                            <span class="text-muted"><?php echo htmlspecialchars($product['unit']); ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-muted">Seuil d'alerte</label>
                                        <p class="mb-0"><?php echo $product['low_stock_threshold']; ?> <?php echo htmlspecialchars($product['unit']); ?></p>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="progress mb-3" style="height: 20px;">
                                            <?php
                                            $max_stock = max($product['stock_quantity'], $product['low_stock_threshold'] * 2);
                                            $percentage = ($product['stock_quantity'] / $max_stock) * 100;
                                            $color_class = ($product['stock_quantity'] <= $product['low_stock_threshold']) ? 'bg-danger' : 'bg-success';
                                            ?>
                                            <div class="progress-bar <?php echo $color_class; ?>" 
                                                 role="progressbar" 
                                                 style="width: <?php echo $percentage; ?>%"
                                                 aria-valuenow="<?php echo $product['stock_quantity']; ?>"
                                                 aria-valuemin="0" 
                                                 aria-valuemax="<?php echo $max_stock; ?>">
                                                <?php echo $product['stock_quantity']; ?> / <?php echo $max_stock; ?>
                                            </div>
                                        </div>
                                        
                                        <?php if ($product['stock_quantity'] <= $product['low_stock_threshold']): ?>
                                            <div class="alert alert-warning d-flex align-items-center">
                                                <i class="fas fa-exclamation-triangle me-3 fa-lg"></i>
                                                <div>
                                                    <strong>Stock faible</strong>
                                                    <p class="mb-0">Le stock est en dessous du seuil d'alerte. Pensez à réapprovisionner.</p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Actions de stock -->
                                    <div class="col-12">
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addStockModal">
                                                <i class="fas fa-plus-circle me-2"></i>Ajouter au stock
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#removeStockModal">
                                                <i class="fas fa-minus-circle me-2"></i>Retirer du stock
                                            </button>
                                            <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                                                <i class="fas fa-sliders-h me-2"></i>Ajuster le stock
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Historique des ventes -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-history me-2"></i>
                                Historique des ventes récentes
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($sales_history)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Aucune vente enregistrée pour ce produit</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Facture</th>
                                                <th>Client</th>
                                                <th>Quantité</th>
                                                <th>Prix unitaire</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($sales_history as $sale): ?>
                                                <tr>
                                                    <td><?php echo date('d/m/Y', strtotime($sale['date'])); ?></td>
                                                    <td>
                                                        <a href="/invoices/view/<?php echo $sale['invoice_id']; ?>" class="text-decoration-none">
                                                            <?php echo htmlspecialchars($sale['invoice_number']); ?>
                                                        </a>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($sale['client_name']); ?></td>
                                                    <td><?php echo $sale['quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?></td>
                                                    <td><?php echo number_format($sale['unit_price'], 0, ',', ' '); ?> F</td>
                                                    <td><strong><?php echo number_format($sale['total'], 0, ',', ' '); ?> F</strong></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar - Statistiques et actions -->
                <div class="col-lg-4">
                    <!-- Statistiques -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Statistiques
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-3">
                                <div class="text-center p-3 border rounded">
                                    <h2 class="text-primary mb-1"><?php echo $product_stats['invoice_count']; ?></h2>
                                    <p class="text-muted mb-0">Factures créées</p>
                                </div>
                                
                                <div class="text-center p-3 border rounded">
                                    <h2 class="text-success mb-1"><?php echo $product_stats['total_quantity']; ?></h2>
                                    <p class="text-muted mb-0">Quantité vendue</p>
                                </div>
                                
                                <div class="text-center p-3 border rounded">
                                    <h2 class="text-info mb-1"><?php echo number_format($product_stats['total_revenue'], 0, ',', ' '); ?> F</h2>
                                    <p class="text-muted mb-0">Chiffre d'affaires</p>
                                </div>
                                
                                <?php if ($product['type'] == 'product'): ?>
                                    <div class="text-center p-3 border rounded">
                                        <h2 class="<?php echo ($product['stock_quantity'] <= $product['low_stock_threshold']) ? 'text-warning' : 'text-success'; ?> mb-1">
                                            <?php echo $product['stock_quantity']; ?>
                                        </h2>
                                        <p class="text-muted mb-0">Stock disponible</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>
                                Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="/products/edit/<?php echo $product['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-edit me-2"></i>Modifier le produit
                                </a>
                                <a href="/invoices/create?product_id=<?php echo $product['id']; ?>" class="btn btn-success">
                                    <i class="fas fa-file-invoice me-2"></i>Créer une facture
                                </a>
                                <button type="button" class="btn btn-outline-secondary" onclick="duplicateProduct(<?php echo $product['id']; ?>)">
                                    <i class="fas fa-copy me-2"></i>Dupliquer
                                </button>
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick="confirmDelete(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>')">
                                    <i class="fas fa-trash me-2"></i>Supprimer
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Informations techniques -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-cog me-2"></i>
                                Informations techniques
                            </h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <strong>ID:</strong> 
                                    <span class="text-muted"><?php echo $product['id']; ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Créé le:</strong> 
                                    <span class="text-muted"><?php echo date('d/m/Y H:i', strtotime($product['created_at'])); ?></span>
                                </li>
                                <li class="mb-2">
                                    <strong>Mis à jour:</strong> 
                                    <span class="text-muted"><?php echo date('d/m/Y H:i', strtotime($product['updated_at'])); ?></span>
                                </li>
                                <li>
                                    <strong>Utilisateur:</strong> 
                                    <span class="text-muted"><?php echo htmlspecialchars($product['user_name']); ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'ajout de stock -->
<?php if ($product['type'] == 'product'): ?>
<div class="modal fade" id="addStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter au stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addStockForm" method="POST" action="/products/add-stock/<?php echo $product['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                    
                    <div class="mb-3">
                        <label for="quantity_to_add" class="form-label">Quantité à ajouter</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="quantity_to_add" name="quantity" 
                                   min="0.01" step="0.01" required>
                            <span class="input-group-text"><?php echo htmlspecialchars($product['unit']); ?></span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">Raison</label>
                        <select class="form-select" id="reason" name="reason" required>
                            <option value="">Sélectionnez une raison</option>
                            <option value="purchase">Achat fournisseur</option>
                            <option value="production">Production interne</option>
                            <option value="return">Retour client</option>
                            <option value="adjustment">Ajustement manuel</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (optionnel)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="addStockForm" class="btn btn-primary">Confirmer l'ajout</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de retrait de stock -->
<div class="modal fade" id="removeStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Retirer du stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="removeStockForm" method="POST" action="/products/remove-stock/<?php echo $product['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Stock actuel: <strong><?php echo $product['stock_quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?></strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantity_to_remove" class="form-label">Quantité à retirer</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="quantity_to_remove" name="quantity" 
                                   max="<?php echo $product['stock_quantity']; ?>" min="0.01" step="0.01" required>
                            <span class="input-group-text"><?php echo htmlspecialchars($product['unit']); ?></span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason_remove" class="form-label">Raison</label>
                        <select class="form-select" id="reason_remove" name="reason" required>
                            <option value="">Sélectionnez une raison</option>
                            <option value="sale">Vente</option>
                            <option value="damage">Produit endommagé</option>
                            <option value="loss">Perte</option>
                            <option value="sample">Échantillon</option>
                            <option value="adjustment">Ajustement manuel</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes_remove" class="form-label">Notes (optionnel)</label>
                        <textarea class="form-control" id="notes_remove" name="notes" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="removeStockForm" class="btn btn-primary">Confirmer le retrait</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'ajustement de stock -->
<div class="modal fade" id="adjustStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajuster le stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="adjustStockForm" method="POST" action="/products/adjust-stock/<?php echo $product['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Cette action remplacera la valeur actuelle du stock par la nouvelle valeur.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Stock actuel</label>
                        <div class="form-control bg-light">
                            <strong><?php echo $product['stock_quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?></strong>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_stock_quantity" class="form-label">Nouveau stock</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="new_stock_quantity" name="new_quantity" 
                                   min="0" step="0.01" required>
                            <span class="input-group-text"><?php echo htmlspecialchars($product['unit']); ?></span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reason_adjust" class="form-label">Raison de l'ajustement</label>
                        <select class="form-select" id="reason_adjust" name="reason" required>
                            <option value="">Sélectionnez une raison</option>
                            <option value="inventory">Inventaire physique</option>
                            <option value="correction">Correction d'erreur</option>
                            <option value="transfer">Transfert entre dépôts</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes_adjust" class="form-label">Notes (optionnel)</label>
                        <textarea class="form-control" id="notes_adjust" name="notes" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" form="adjustStockForm" class="btn btn-primary">Confirmer l'ajustement</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function confirmDelete(productId, productName) {
    if (confirm(`Êtes-vous sûr de vouloir supprimer le produit "${productName}" ?\n\nCette action est irréversible.`)) {
        fetch('/products/delete/' + productId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?php echo $_SESSION['csrf_token'] ?? ''; ?>'
            },
            body: JSON.stringify({ confirm: true })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Produit supprimé avec succès');
                window.location.href = '/products';
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Une erreur est survenue lors de la suppression');
        });
    }
}

function duplicateProduct(productId) {
    if (confirm('Voulez-vous dupliquer ce produit ?')) {
        fetch('/products/duplicate/' + productId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?php echo $_SESSION['csrf_token'] ?? ''; ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.product_id) {
                alert('Produit dupliqué avec succès');
                window.location.href = '/products/edit/' + data.product_id;
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Une erreur est survenue lors de la duplication');
        });
    }
}

// Initialiser les tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Validation des formulaires de stock
    const stockForms = ['addStockForm', 'removeStockForm', 'adjustStockForm'];
    stockForms.forEach(formId => {
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            });
        }
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
