<?php
/**
 * Liste des produits/services
 */
$page_title = 'Gestion des Produits';
$active_menu = 'products';
$breadcrumb = [
    ['title' => 'Dashboard', 'url' => '/dashboard'],
    ['title' => 'Produits', 'active' => true]
];
?>
<?php ob_start(); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête de page -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Produits & Services</h1>
                    <p class="text-muted mb-0">Gérez votre catalogue de produits et services</p>
                </div>
                <div>
                    <a href="/products/create" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Nouveau produit
                    </a>
                </div>
            </div>

            <!-- Cartes de statistiques -->
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card dashboard-card border-start border-primary border-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted fw-normal mb-2">Total produits</h6>
                                    <h4 class="mb-0"><?php echo $stats['total_products']; ?></h4>
                                </div>
                                <div class="card-icon bg-primary-light text-primary">
                                    <i class="fas fa-box"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card dashboard-card border-start border-success border-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted fw-normal mb-2">Produits physiques</h6>
                                    <h4 class="mb-0"><?php echo $stats['physical_products']; ?></h4>
                                </div>
                                <div class="card-icon bg-success-light text-success">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card dashboard-card border-start border-info border-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted fw-normal mb-2">Services</h6>
                                    <h4 class="mb-0"><?php echo $stats['services']; ?></h4>
                                </div>
                                <div class="card-icon bg-info-light text-info">
                                    <i class="fas fa-concierge-bell"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card dashboard-card border-start border-warning border-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted fw-normal mb-2">Stock faible</h6>
                                    <h4 class="mb-0"><?php echo $stats['low_stock_products']; ?></h4>
                                </div>
                                <div class="card-icon bg-warning-light text-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres et recherche -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="/products" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" 
                                   placeholder="Nom, code ou description...">
                        </div>
                        
                        <div class="col-md-2">
                            <label for="type" class="form-label">Type</label>
                            <select class="form-select" id="type" name="type">
                                <option value="">Tous les types</option>
                                <option value="product" <?php echo (($_GET['type'] ?? '') == 'product') ? 'selected' : ''; ?>>Produit</option>
                                <option value="service" <?php echo (($_GET['type'] ?? '') == 'service') ? 'selected' : ''; ?>>Service</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="category" class="form-label">Catégorie</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Toutes les catégories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo htmlspecialchars($category); ?>" 
                                        <?php echo (($_GET['category'] ?? '') == $category) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Tous les statuts</option>
                                <option value="active" <?php echo (($_GET['status'] ?? '') == 'active') ? 'selected' : ''; ?>>Actif</option>
                                <option value="inactive" <?php echo (($_GET['status'] ?? '') == 'inactive') ? 'selected' : ''; ?>>Inactif</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="order_by" class="form-label">Trier par</label>
                            <select class="form-select" id="order_by" name="order_by">
                                <option value="name" <?php echo (($_GET['order_by'] ?? 'name') == 'name') ? 'selected' : ''; ?>>Nom</option>
                                <option value="created_at" <?php echo (($_GET['order_by'] ?? '') == 'created_at') ? 'selected' : ''; ?>>Date création</option>
                                <option value="unit_price" <?php echo (($_GET['order_by'] ?? '') == 'unit_price') ? 'selected' : ''; ?>>Prix</option>
                            </select>
                        </div>
                        
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des produits -->
            <div class="card">
                <div class="card-body">
                    <?php if (empty($products)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                            <h4>Aucun produit trouvé</h4>
                            <p class="text-muted">Commencez par créer votre premier produit ou service</p>
                            <a href="/products/create" class="btn btn-primary mt-2">
                                <i class="fas fa-plus-circle me-2"></i>Créer un produit
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Produit/Service</th>
                                        <th>Type</th>
                                        <th>Catégorie</th>
                                        <th>Prix unitaire</th>
                                        <th>Stock</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-light text-dark"><?php echo htmlspecialchars($product['code']); ?></span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <?php if ($product['type'] == 'product'): ?>
                                                            <div class="avatar-sm bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center">
                                                                <i class="fas fa-box"></i>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="avatar-sm bg-info-light text-info rounded-circle d-flex align-items-center justify-content-center">
                                                                <i class="fas fa-concierge-bell"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($product['name']); ?></h6>
                                                        <small class="text-muted"><?php echo htmlspecialchars(substr($product['description'] ?? '', 0, 50)); ?>...</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($product['type'] == 'product'): ?>
                                                    <span class="badge bg-primary">Produit</span>
                                                <?php else: ?>
                                                    <span class="badge bg-info">Service</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($product['category']): ?>
                                                    <span class="badge bg-light text-dark"><?php echo htmlspecialchars($product['category']); ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo number_format($product['unit_price'], 0, ',', ' '); ?> F CFA</strong>
                                                <br>
                                                <small class="text-muted">TVA: <?php echo $product['tax_rate']; ?>%</small>
                                            </td>
                                            <td>
                                                <?php if ($product['type'] == 'product'): ?>
                                                    <div class="d-flex align-items-center">
                                                        <span class="me-2"><?php echo $product['stock_quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?></span>
                                                        <?php if ($product['stock_quantity'] <= $product['low_stock_threshold']): ?>
                                                            <span class="badge bg-warning" data-bs-toggle="tooltip" title="Stock faible">
                                                                <i class="fas fa-exclamation-triangle"></i>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($product['is_active']): ?>
                                                    <span class="badge bg-success">Actif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light dropdown-toggle" type="button" 
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="/products/view/<?php echo $product['id']; ?>">
                                                                <i class="fas fa-eye me-2"></i>Voir
                                                            </a>
                                                        </li>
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
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Page navigation" class="mt-4">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item <?php echo ($current_page == 1) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $current_page - 1])); ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                    
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <?php if ($i == 1 || $i == $total_pages || ($i >= $current_page - 2 && $i <= $current_page + 2)): ?>
                                            <li class="page-item <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php elseif ($i == $current_page - 3 || $i == $current_page + 3): ?>
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                    
                                    <li class="page-item <?php echo ($current_page == $total_pages) ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $current_page + 1])); ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Alertes stock faible -->
            <?php if (!empty($low_stock_products)): ?>
                <div class="card border-warning mt-4">
                    <div class="card-header bg-warning text-white">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Produits avec stock faible
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($low_stock_products as $product): ?>
                                <div class="col-md-3 mb-3">
                                    <div class="alert alert-warning d-flex align-items-center mb-0">
                                        <i class="fas fa-box me-3 fa-lg"></i>
                                        <div>
                                            <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                            <div class="small">
                                                Stock: <?php echo $product['stock_quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?>
                                                <br>
                                                <small>Seuil: <?php echo $product['low_stock_threshold']; ?></small>
                                            </div>
                                        </div>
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

<!-- Script pour la confirmation de suppression -->
<script>
function confirmDelete(productId, productName) {
    if (confirm('Êtes-vous sûr de vouloir supprimer le produit "' + productName + '" ?')) {
        fetch('/products/delete/' + productId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?php echo $_SESSION['csrf_token'] ?? ''; ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Produit supprimé avec succès');
                location.reload();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Une erreur est survenue');
        });
    }
}

// Initialiser les tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
