<?php
/**
 * Confirmation de suppression d'un client
 * Note: Cette vue n'est pas forcément nécessaire si vous utilisez des modals
 * mais je la fournis au cas où vous voudriez une page dédiée
 */
$page_title = "Supprimer le Client";
$active_menu = "clients";

// Récupérer les données du client
$client_id = $_GET['id'] ?? 0;
$client = \App\Models\Client::findById($client_id, $_SESSION['user_id']);

if (!$client) {
    $_SESSION['flash_messages']['error'][] = "Client non trouvé.";
    header('Location: /clients');
    exit;
}

// Vérifier si le client a des factures associées
$invoices_count = $client['total_invoices'] ?? 0;

$breadcrumb = [
    ['title' => 'Clients', 'url' => '/clients'],
    ['title' => htmlspecialchars($client['name']), 'url' => '/clients/' . $client_id],
    ['title' => 'Supprimer', 'url' => '', 'active' => true]
];

$page_actions = [
    'right' => '
        <a href="/clients/' . $client_id . '" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Annuler
        </a>
    '
];
?>

<?php ob_start(); ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-placeholder rounded-circle d-inline-flex align-items-center justify-content-center bg-danger text-white mb-3"
                         style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="fas fa-exclamation"></i>
                    </div>
                    <h3 class="text-danger">Attention !</h3>
                </div>
                
                <div class="alert alert-warning">
                    <div class="d-flex">
                        <div class="me-3">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                        <div>
                            <strong>Vous êtes sur le point de supprimer le client suivant :</strong>
                            <div class="mt-2 p-3 bg-light rounded">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <?php 
                                        $initials = '';
                                        $nameParts = explode(' ', $client['name']);
                                        foreach ($nameParts as $part) {
                                            $initials .= strtoupper(substr($part, 0, 1));
                                            if (strlen($initials) >= 2) break;
                                        }
                                        ?>
                                        <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center 
                                            <?php echo $client['client_type'] == 'company' ? 'bg-info' : 'bg-primary'; ?>"
                                            style="width: 50px; height: 50px; color: white;">
                                            <?php echo $initials; ?>
                                        </div>
                                    </div>
                                    <div>
                                        <h5 class="mb-1"><?php echo htmlspecialchars($client['name']); ?></h5>
                                        <div class="text-muted">
                                            <?php if ($client['email']): ?>
                                                <i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($client['email']); ?>
                                            <?php endif; ?>
                                            <?php if ($client['phone']): ?>
                                                <i class="fas fa-phone ms-3 me-1"></i><?php echo htmlspecialchars($client['phone']); ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if ($invoices_count > 0): ?>
                    <div class="alert alert-info">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-info-circle fa-2x"></i>
                            </div>
                            <div>
                                <strong>Ce client a <?php echo $invoices_count; ?> facture(s) associée(s).</strong>
                                <p class="mb-0 mt-2">
                                    Si vous supprimez ce client, il sera automatiquement marqué comme <strong>inactif</strong> 
                                    plutôt que d'être supprimé définitivement. Cela permet de conserver l'historique des factures.
                                </p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-trash fa-2x"></i>
                            </div>
                            <div>
                                <strong>Cette action est irréversible !</strong>
                                <p class="mb-0 mt-2">
                                    Toutes les informations de ce client seront définitivement supprimées 
                                    et ne pourront pas être récupérées.
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Options de suppression -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Options de suppression</h6>
                    </div>
                    <div class="card-body">
                        <form id="deleteForm" action="/api/clients/<?php echo $client_id; ?>" method="POST">
                            <input type="hidden" name="_method" value="DELETE">
                            
                            <?php if ($invoices_count > 0): ?>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delete_option" 
                                               id="option_deactivate" value="deactivate" checked>
                                        <label class="form-check-label" for="option_deactivate">
                                            <strong>Marquer comme inactif (recommandé)</strong>
                                            <p class="text-muted mb-0 small">
                                                Le client sera désactivé mais restera dans l'historique avec ses factures.
                                            </p>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="delete_option" 
                                               id="option_force" value="force_delete">
                                        <label class="form-check-label" for="option_force">
                                            <strong>Supprimer définitivement</strong>
                                            <p class="text-muted mb-0 small">
                                                Toutes les informations du client seront supprimées, y compris les références dans les factures.
                                                <span class="text-danger">Cette action ne peut pas être annulée !</span>
                                            </p>
                                        </label>
                                    </div>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="delete_option" value="force_delete">
                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Ce client n'a aucune facture associée et pourra être supprimé définitivement.
                                </div>
                            <?php endif; ?>
                            
                            <!-- Confirmation par saisie -->
                            <div class="mb-4">
                                <label for="confirmation_text" class="form-label">
                                    Pour confirmer, tapez <code>SUPPRIMER</code> ci-dessous :
                                </label>
                                <input type="text" class="form-control" id="confirmation_text" 
                                       name="confirmation_text" placeholder="SUPPRIMER" required>
                                <div class="form-text">
                                    Ceci permet d'éviter les suppressions accidentelles.
                                </div>
                            </div>
                            
                            <!-- Boutons d'action -->
                            <div class="d-flex justify-content-between">
                                <a href="/clients/<?php echo $client_id; ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Annuler
                                </a>
                                
                                <button type="submit" class="btn btn-danger" id="deleteButton" disabled>
                                    <i class="fas fa-trash me-1"></i>Confirmer la suppression
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Statistiques de suppression -->
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Impact de cette suppression</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-file-invoice text-muted me-2"></i>
                                <strong><?php echo $invoices_count; ?></strong> facture(s) associée(s)
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-money-bill-wave text-muted me-2"></i>
                                <strong><?php echo \App\Helpers\InvoiceHelper::formatCurrency($client['total_paid'] ?? 0); ?></strong> de chiffre d'affaires
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-calendar-alt text-muted me-2"></i>
                                Client depuis le <?php echo date('d/m/Y', strtotime($client['created_at'])); ?>
                            </li>
                            <li>
                                <i class="fas fa-exclamation-circle text-muted me-2"></i>
                                Cette action sera enregistrée dans le journal d'audit
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/main.php'; ?>

<script>
$(document).ready(function() {
    // Activer/désactiver le bouton de suppression en fonction de la saisie
    $('#confirmation_text').on('input', function() {
        const deleteButton = $('#deleteButton');
        if ($(this).val().toUpperCase() === 'SUPPRIMER') {
            deleteButton.prop('disabled', false);
        } else {
            deleteButton.prop('disabled', true);
        }
    });
    
    // Gestion de la soumission du formulaire
    $('#deleteForm').submit(function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const deleteOption = $('input[name="delete_option"]:checked').val();
        
        // Demander une confirmation supplémentaire pour la suppression forcée
        if (deleteOption === 'force_delete') {
            if (!confirm('Êtes-vous ABSOLUMENT sûr de vouloir supprimer définitivement ce client ? Cette action est irréversible !')) {
                return false;
            }
        }
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                showLoading();
            },
            success: function(response) {
                showToast('success', 'Succès', response.message || 'Client supprimé avec succès');
                setTimeout(function() {
                    window.location.href = '/clients';
                }, 1500);
            },
            error: function(xhr) {
                showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de la suppression');
            },
            complete: function() {
                hideLoading();
            }
        });
    });
    
    // Confirmation visuelle pour l'option de suppression forcée
    $('input[name="delete_option"]').change(function() {
        if ($(this).val() === 'force_delete') {
            $('#deleteButton').removeClass('btn-danger').addClass('btn-danger')
                .html('<i class="fas fa-exclamation-triangle me-1"></i>Supprimer définitivement');
        } else {
            $('#deleteButton').removeClass('btn-danger').addClass('btn-danger')
                .html('<i class="fas fa-trash me-1"></i>Désactiver le client');
        }
    });
});
</script>
