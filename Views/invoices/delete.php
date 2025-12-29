<?php
/**
 * Vue de confirmation de suppression d'une facture
 * Variables attendues:
 * - $invoice: array des données de la facture
 */
$page_title = "Supprimer la facture";
$active_menu = "invoices";
$breadcrumb = [
    ['title' => 'Factures', 'url' => '/invoices'],
    ['title' => htmlspecialchars($invoice['invoice_number']), 'url' => '/invoices/' . $invoice['id']],
    ['title' => 'Supprimer', 'active' => true]
];
?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmation de suppression
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <i class="fas fa-trash-alt fa-4x text-danger"></i>
                    </div>
                    <h4 class="text-danger mb-3">Supprimer cette facture ?</h4>
                </div>
                
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Attention !</strong> Cette action est irréversible. Toutes les données associées à cette facture seront définitivement supprimées.
                </div>
                
                <!-- Détails de la facture -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="card-title mb-3">Détails de la facture à supprimer</h6>
                        <table class="table table-sm">
                            <tr>
                                <td width="40%"><strong>Numéro :</strong></td>
                                <td class="font-monospace"><?php echo htmlspecialchars($invoice['invoice_number']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Client :</strong></td>
                                <td><?php echo htmlspecialchars($invoice['client_name'] ?? 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Date d'émission :</strong></td>
                                <td><?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Montant :</strong></td>
                                <td class="fw-bold"><?php echo number_format($invoice['total'], 0, ',', ' '); ?> FCFA</td>
                            </tr>
                            <tr>
                                <td><strong>Statut :</strong></td>
                                <td>
                                    <?php 
                                    $status_labels = [
                                        'draft' => 'Brouillon',
                                        'sent' => 'Envoyée',
                                        'paid' => 'Payée',
                                        'overdue' => 'En retard'
                                    ];
                                    $status_classes = [
                                        'draft' => 'bg-secondary',
                                        'sent' => 'bg-info',
                                        'paid' => 'bg-success',
                                        'overdue' => 'bg-danger'
                                    ];
                                    ?>
                                    <span class="badge <?php echo $status_classes[$invoice['status']] ?? 'bg-secondary'; ?>">
                                        <?php echo $status_labels[$invoice['status']] ?? 'Inconnu'; ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Conséquences de la suppression -->
                <div class="alert alert-warning">
                    <h6 class="alert-heading mb-2">
                        <i class="fas fa-list me-1"></i>Éléments qui seront supprimés :
                    </h6>
                    <ul class="mb-0">
                        <li>La facture elle-même</li>
                        <li>Tous les articles de la facture (<?php echo $invoice['item_count'] ?? 0; ?> article(s))</li>
                        <li>Tous les paiements associés (<?php echo $invoice['payment_count'] ?? 0; ?> paiement(s))</li>
                        <li>L'historique des modifications</li>
                        <li>Les fichiers PDF générés</li>
                    </ul>
                </div>
                
                <!-- Statistiques -->
                <div class="row text-center mb-4">
                    <div class="col-4">
                        <div class="border rounded p-2">
                            <div class="text-muted small">Articles</div>
                            <div class="fw-bold"><?php echo $invoice['item_count'] ?? 0; ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2">
                            <div class="text-muted small">Paiements</div>
                            <div class="fw-bold"><?php echo $invoice['payment_count'] ?? 0; ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border rounded p-2">
                            <div class="text-muted small">Total payé</div>
                            <div class="fw-bold"><?php echo number_format($invoice['amount_paid'] ?? 0, 0, ',', ' '); ?> FCFA</div>
                        </div>
                    </div>
                </div>
                
                <!-- Confirmation -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="confirmDelete">
                            <label class="form-check-label" for="confirmDelete">
                                Je comprends que cette action est irréversible et que toutes les données seront définitivement perdues.
                            </label>
                        </div>
                        
                        <div class="mb-3">
                            <label for="reason" class="form-label">Raison de la suppression (facultatif)</label>
                            <textarea class="form-control" id="reason" rows="2" 
                                      placeholder="Pourquoi souhaitez-vous supprimer cette facture ?"></textarea>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Astuce :</strong> Au lieu de supprimer, vous pouvez archiver cette facture ou la marquer comme annulée.
                        </div>
                    </div>
                </div>
                
                <!-- Boutons d'action -->
                <div class="d-flex justify-content-between">
                    <div>
                        <a href="/invoices/<?php echo $invoice['id']; ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Annuler
                        </a>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-warning me-2" onclick="cancelInstead()">
                            <i class="fas fa-ban me-1"></i>Annuler la facture
                        </button>
                        <button type="button" class="btn btn-danger" id="deleteBtn" disabled onclick="deleteInvoice()">
                            <i class="fas fa-trash me-1"></i>Supprimer définitivement
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Alternative : Annulation -->
        <div class="card shadow-sm mt-4 border-warning">
            <div class="card-header bg-warning">
                <h5 class="card-title mb-0">
                    <i class="fas fa-lightbulb me-2"></i>Alternative recommandée
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-3">
                    Au lieu de supprimer la facture, vous pouvez simplement l'annuler. Cela permet de :
                </p>
                <ul class="mb-3">
                    <li>Conserver un historique complet</li>
                    <li>Garder la trace pour la comptabilité</li>
                    <li>Éviter les erreurs dans vos rapports</li>
                    <li>Respecter les obligations légales de conservation</li>
                </ul>
                <div class="text-center">
                    <button type="button" class="btn btn-warning" onclick="cancelInstead()">
                        <i class="fas fa-ban me-1"></i>Annuler cette facture à la place
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation finale -->
<div class="modal fade" id="finalConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Dernière confirmation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-center mb-0">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                </p>
                <p class="text-center fw-bold fs-5">Êtes-vous ABSOLUMENT sûr ?</p>
                <p class="text-center text-muted">
                    Cette action ne peut pas être annulée. Tapez le numéro de la facture pour confirmer.
                </p>
                <div class="mb-3">
                    <input type="text" class="form-control text-center font-monospace" 
                           id="confirmInvoiceNumber" 
                           placeholder="Tapez: <?php echo htmlspecialchars($invoice['invoice_number']); ?>">
                </div>
                <div class="text-center">
                    <small class="text-muted">
                        Tapez exactement : <code><?php echo htmlspecialchars($invoice['invoice_number']); ?></code>
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="finalDeleteBtn" disabled 
                        onclick="finalDelete()">
                    Oui, supprimer définitivement
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Activer/désactiver le bouton de suppression
    const confirmCheckbox = document.getElementById('confirmDelete');
    const deleteBtn = document.getElementById('deleteBtn');
    
    confirmCheckbox.addEventListener('change', function() {
        deleteBtn.disabled = !this.checked;
    });
    
    // Validation pour la confirmation finale
    const confirmInput = document.getElementById('confirmInvoiceNumber');
    const finalDeleteBtn = document.getElementById('finalDeleteBtn');
    
    if (confirmInput) {
        confirmInput.addEventListener('input', function() {
            const expected = '<?php echo htmlspecialchars($invoice['invoice_number']); ?>';
            finalDeleteBtn.disabled = this.value !== expected;
        });
    }
});

function deleteInvoice() {
    const finalConfirmModal = new bootstrap.Modal(document.getElementById('finalConfirmModal'));
    finalConfirmModal.show();
}

function finalDelete() {
    const reason = document.getElementById('reason').value;
    
    showLoader();
    $.ajax({
        url: '/invoices/<?php echo $invoice['id']; ?>',
        method: 'DELETE',
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        data: { reason: reason },
        success: function(response) {
            hideLoader();
            if (response.success) {
                showToast('success', 'Succès', 'Facture supprimée avec succès.');
                
                // Redirection après 2 secondes
                setTimeout(() => {
                    window.location.href = '/invoices';
                }, 2000);
            }
        },
        error: function(xhr) {
            hideLoader();
            const errorMsg = xhr.responseJSON?.message || 'Impossible de supprimer la facture.';
            showToast('error', 'Erreur', errorMsg);
            
            // Si l'erreur est liée à des dépendances, proposer des alternatives
            if (xhr.status === 409) { // Conflict - Des dépendances existent
                showDependenciesError(xhr.responseJSON?.dependencies);
            }
        }
    });
}

function cancelInstead() {
    if (confirm('Annuler cette facture à la place ? Elle sera marquée comme annulée mais restera dans l\'historique.')) {
        showLoader();
        $.ajax({
            url: '/api/invoices/<?php echo $invoice['id']; ?>/cancel',
            method: 'POST',
            success: function(response) {
                hideLoader();
                if (response.success) {
                    showToast('success', 'Succès', 'Facture annulée avec succès.');
                    setTimeout(() => {
                        window.location.href = '/invoices/<?php echo $invoice['id']; ?>';
                    }, 1500);
                }
            },
            error: function() {
                hideLoader();
                showToast('error', 'Erreur', 'Impossible d\'annuler la facture.');
            }
        });
    }
}

function showDependenciesError(dependencies) {
    let message = 'Impossible de supprimer cette facture car elle est liée à d\'autres éléments :\n\n';
    
    if (dependencies?.payments?.count > 0) {
        message += `• ${dependencies.payments.count} paiement(s) enregistré(s)\n`;
    }
    
    if (dependencies?.accounting?.count > 0) {
        message += `• ${dependencies.accounting.count} entrée(s) comptable(s)\n`;
    }
    
    message += '\nVeuillez d\'abord supprimer ces éléments ou annuler la facture à la place.';
    
    alert(message);
}
</script>
