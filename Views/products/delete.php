<?php
/**
 * Confirmation de suppression d'un produit
 */
$page_title = 'Supprimer le Produit';
$active_menu = 'products';
$breadcrumb = [
    ['title' => 'Dashboard', 'url' => '/dashboard'],
    ['title' => 'Produits', 'url' => '/products'],
    ['title' => htmlspecialchars($product['name']), 'url' => '/products/view/' . $product['id']],
    ['title' => 'Supprimer', 'active' => true]
];
?>
<?php ob_start(); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Confirmation de suppression
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Avertissement -->
                    <div class="alert alert-danger mb-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-exclamation-circle fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading">Attention !</h5>
                                <p class="mb-0">Cette action est irréversible. Veuillez vérifier les conséquences avant de continuer.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informations du produit -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3">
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
                                    <h4 class="mb-1"><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-<?php echo $product['type'] == 'product' ? 'primary' : 'info'; ?> me-2 mb-1">
                                            <?php echo $product['type'] == 'product' ? 'Produit' : 'Service'; ?>
                                        </span>
                                        <span class="badge bg-light text-dark me-2 mb-1">
                                            Code: <?php echo htmlspecialchars($product['code']); ?>
                                        </span>
                                        <?php if ($product['category']): ?>
                                            <span class="badge bg-light text-dark me-2 mb-1">
                                                <?php echo htmlspecialchars($product['category']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <strong>Prix unitaire:</strong>
                                    <span class="text-muted"><?php echo number_format($product['unit_price'], 0, ',', ' '); ?> F CFA</span>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Créé le:</strong>
                                    <span class="text-muted"><?php echo date('d/m/Y', strtotime($product['created_at'])); ?></span>
                                </div>
                                <?php if ($product['type'] == 'product'): ?>
                                    <div class="col-md-6 mb-2">
                                        <strong>Stock:</strong>
                                        <span class="text-muted"><?php echo $product['stock_quantity']; ?> <?php echo htmlspecialchars($product['unit']); ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-6 mb-2">
                                    <strong>Statut:</strong>
                                    <span class="badge bg-<?php echo $product['is_active'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $product['is_active'] ? 'Actif' : 'Inactif'; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Conséquences de la suppression -->
                    <div class="card border-warning mb-4">
                        <div class="card-header bg-warning text-white">
                            <h6 class="mb-0">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                Conséquences de la suppression
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if ($usage_stats['invoice_count'] > 0): ?>
                                <div class="alert alert-warning mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-file-invoice me-3 fa-lg mt-1"></i>
                                        <div>
                                            <h6 class="alert-heading">Utilisé dans <?php echo $usage_stats['invoice_count']; ?> facture(s)</h6>
                                            <ul class="mb-0 ps-3">
                                                <li>Le produit sera marqué comme supprimé mais restera visible dans les factures existantes</li>
                                                <li>Les données historiques seront conservées</li>
                                                <li>Le produit ne sera plus disponible pour les nouvelles factures</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-check-circle me-3 fa-lg mt-1"></i>
                                        <div>
                                            <h6 class="alert-heading">Aucune facture utilisant ce produit</h6>
                                            <p class="mb-0">Le produit peut être supprimé définitivement sans affecter l'historique.</p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="alert alert-info">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-lightbulb me-3 fa-lg mt-1"></i>
                                    <div>
                                        <h6 class="alert-heading">Alternative recommandée</h6>
                                        <p class="mb-2">Au lieu de supprimer, vous pouvez :</p>
                                        <ul class="mb-0 ps-3">
                                            <li><strong>Désactiver le produit</strong> : Il ne sera plus visible dans les listes mais restera dans l'historique</li>
                                            <li><strong>Modifier le statut</strong> : Marquer comme "Inactif" pour le masquer temporairement</li>
                                            <li><strong>Archiver le produit</strong> : Conserver les données sans les afficher</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques d'utilisation -->
                    <?php if ($usage_stats['invoice_count'] > 0): ?>
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Statistiques d'utilisation</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 border rounded">
                                            <h3 class="text-primary mb-1"><?php echo $usage_stats['invoice_count']; ?></h3>
                                            <p class="text-muted mb-0">Factures</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 border rounded">
                                            <h3 class="text-success mb-1"><?php echo $usage_stats['total_quantity']; ?></h3>
                                            <p class="text-muted mb-0">Quantité vendue</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3 border rounded">
                                            <h3 class="text-info mb-1"><?php echo number_format($usage_stats['total_revenue'], 0, ',', ' '); ?> F</h3>
                                            <p class="text-muted mb-0">Chiffre d'affaires</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <?php if (!empty($recent_invoices)): ?>
                                    <div class="mt-3">
                                        <h6>Factures récentes utilisant ce produit :</h6>
                                        <div class="list-group">
                                            <?php foreach ($recent_invoices as $invoice): ?>
                                                <a href="/invoices/view/<?php echo $invoice['id']; ?>" class="list-group-item list-group-item-action">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong><?php echo htmlspecialchars($invoice['invoice_number']); ?></strong>
                                                            <small class="text-muted d-block"><?php echo htmlspecialchars($invoice['client_name']); ?></small>
                                                        </div>
                                                        <div class="text-end">
                                                            <small class="text-muted"><?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?></small>
                                                            <br>
                                                            <span class="badge bg-<?php echo $invoice['status'] == 'paid' ? 'success' : 'warning'; ?>">
                                                                <?php echo $invoice['status']; ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire de confirmation -->
                    <form id="deleteProductForm" method="POST" action="/products/delete/<?php echo $product['id']; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                        <input type="hidden" name="confirm" value="1">
                        
                        <div class="mb-4">
                            <label for="deletion_reason" class="form-label">Raison de la suppression (optionnel)</label>
                            <textarea class="form-control" id="deletion_reason" name="deletion_reason" rows="3" 
                                      placeholder="Pourquoi souhaitez-vous supprimer ce produit ?"></textarea>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="confirmDelete" name="confirm_delete" required>
                            <label class="form-check-label" for="confirmDelete">
                                Je comprends que cette action est irréversible et j'accepte les conséquences
                            </label>
                            <div class="invalid-feedback">
                                Vous devez accepter les conditions pour continuer.
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="/products/view/<?php echo $product['id']; ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Annuler et retourner
                            </a>
                            
                            <div class="d-flex gap-2">
                                <?php if ($product['is_active']): ?>
                                    <button type="button" class="btn btn-warning" onclick="deactivateInstead()">
                                        <i class="fas fa-toggle-off me-2"></i>Désactiver seulement
                                    </button>
                                <?php endif; ?>
                                
                                <button type="submit" class="btn btn-danger" id="deleteBtn" disabled>
                                    <i class="fas fa-trash me-2"></i>Supprimer définitivement
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Aide supplémentaire -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-life-ring me-2"></i>
                        Besoin d'aide ?
                    </h6>
                </div>
                <div class="card-body">
                    <p class="mb-2">Si vous avez des questions concernant la suppression de produits :</p>
                    <ul class="mb-0">
                        <li>Consultez notre <a href="/help/products/delete" target="_blank">guide de suppression</a></li>
                        <li>Contactez le support à <a href="mailto:support@invoicepro.com">support@invoicepro.com</a></li>
                        <li>Consultez la <a href="/faq" target="_blank">FAQ</a> pour plus d'informations</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const confirmCheckbox = document.getElementById('confirmDelete');
    const deleteBtn = document.getElementById('deleteBtn');
    const deleteForm = document.getElementById('deleteProductForm');
    
    // Activer/désactiver le bouton de suppression
    confirmCheckbox.addEventListener('change', function() {
        deleteBtn.disabled = !this.checked;
    });
    
    // Validation du formulaire
    deleteForm.addEventListener('submit', function(event) {
        if (!deleteForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        deleteForm.classList.add('was-validated');
    });
    
    // Confirmation supplémentaire
    deleteBtn.addEventListener('click', function(event) {
        if (!confirm('ÊTES-VOUS ABSOLUMENT SÛR ?\n\nCette action supprimera définitivement le produit "' + 
                     '<?php echo addslashes($product['name']); ?>".\nCette opération ne peut pas être annulée.')) {
            event.preventDefault();
        }
    });
});

function deactivateInstead() {
    if (confirm('Voulez-vous désactiver le produit au lieu de le supprimer ?\n\nLe produit ne sera plus visible mais restera dans l\'historique.')) {
        fetch('/products/deactivate/<?php echo $product['id']; ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?php echo $_SESSION['csrf_token'] ?? ''; ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Produit désactivé avec succès');
                window.location.href = '/products';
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
</script>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
}

.bg-primary-light {
    background-color: rgba(67, 97, 238, 0.1);
}

.bg-info-light {
    background-color: rgba(79, 195, 247, 0.1);
}

.bg-success-light {
    background-color: rgba(76, 201, 240, 0.1);
}

.bg-warning-light {
    background-color: rgba(248, 150, 30, 0.1);
}
</style>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
