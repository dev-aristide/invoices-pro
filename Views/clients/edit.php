<?php
/**
 * Formulaire d'édition d'un client
 */
$page_title = "Éditer le Client";
$active_menu = "clients";

// Récupérer les données du client
$client_id = $_GET['id'] ?? 0;
$client = \App\Models\Client::findById($client_id, $_SESSION['user_id']);

if (!$client) {
    $_SESSION['flash_messages']['error'][] = "Client non trouvé.";
    header('Location: /clients');
    exit;
}

// Récupérer les pays pour le select
$countries = [
    'CI' => 'Côte d\'Ivoire',
    'FR' => 'France',
    'BE' => 'Belgique',
    'CH' => 'Suisse',
    'CA' => 'Canada',
    'US' => 'États-Unis',
    'SN' => 'Sénégal',
    'ML' => 'Mali',
    'BF' => 'Burkina Faso',
    'TG' => 'Togo',
    'BJ' => 'Bénin',
    'NE' => 'Niger',
    'GN' => 'Guinée',
    'CM' => 'Cameroun'
];

$breadcrumb = [
    ['title' => 'Clients', 'url' => '/clients'],
    ['title' => htmlspecialchars($client['name']), 'url' => '/clients/' . $client_id],
    ['title' => 'Éditer', 'url' => '', 'active' => true]
];

$page_actions = [
    'right' => '
        <a href="/clients/' . $client_id . '" class="btn btn-outline-info me-2">
            <i class="fas fa-eye me-1"></i>Voir
        </a>
        <a href="/clients" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Retour
        </a>
    '
];
?>

<?php ob_start(); ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Éditer le client</h5>
                    <span class="badge bg-light text-dark">
                        <?php echo $client['client_type'] == 'company' ? 'Entreprise' : 'Particulier'; ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <form id="clientForm" action="/api/clients/<?php echo $client_id; ?>" method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <!-- Type de client -->
                    <div class="mb-4">
                        <label class="form-label">Type de client *</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check card border p-3 h-100">
                                    <input class="form-check-input" type="radio" name="client_type" 
                                           id="client_type_individual" value="individual" 
                                           <?php echo $client['client_type'] == 'individual' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="client_type_individual">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                <i class="fas fa-user fa-2x text-primary"></i>
                                            </div>
                                            <div>
                                                <strong class="d-block">Particulier</strong>
                                                <small class="text-muted">Client individuel</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check card border p-3 h-100">
                                    <input class="form-check-input" type="radio" name="client_type" 
                                           id="client_type_company" value="company"
                                           <?php echo $client['client_type'] == 'company' ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="client_type_company">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-3">
                                                <i class="fas fa-building fa-2x text-info"></i>
                                            </div>
                                            <div>
                                                <strong class="d-block">Entreprise</strong>
                                                <small class="text-muted">Société ou organisation</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informations de base -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nom complet / Raison sociale *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($client['name']); ?>" required>
                            <div class="invalid-feedback">
                                Veuillez saisir le nom du client.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?php echo htmlspecialchars($client['email'] ?? ''); ?>">
                            <div class="invalid-feedback">
                                Veuillez saisir une adresse email valide.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informations de contact -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?php echo htmlspecialchars($client['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3" id="taxIdField">
                            <label for="tax_id" class="form-label">Numéro fiscal / RCCM</label>
                            <input type="text" class="form-control" id="tax_id" name="tax_id"
                                   value="<?php echo htmlspecialchars($client['tax_id'] ?? ''); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3" id="vatField" style="<?php echo $client['client_type'] == 'company' ? '' : 'display: none;'; ?>">
                            <label for="vat_number" class="form-label">Numéro de TVA</label>
                            <input type="text" class="form-control" id="vat_number" name="vat_number"
                                   value="<?php echo htmlspecialchars($client['vat_number'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <!-- Adresse -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>Adresse
                        </h6>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="address" class="form-label">Adresse</label>
                                <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($client['address'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="city" name="city"
                                       value="<?php echo htmlspecialchars($client['city'] ?? ''); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Pays</label>
                                <select class="form-select" id="country" name="country">
                                    <?php foreach ($countries as $code => $name): ?>
                                        <option value="<?php echo $code; ?>" 
                                            <?php echo ($client['country'] ?? 'CI') == $code ? 'selected' : ''; ?>>
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Conditions de paiement -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-credit-card me-2"></i>Conditions de paiement
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="payment_terms" class="form-label">Délai de paiement (jours)</label>
                                <input type="number" class="form-control" id="payment_terms" 
                                       name="payment_terms" value="<?php echo $client['payment_terms'] ?? 30; ?>" min="0">
                                <div class="form-text">
                                    Nombre de jours avant l'échéance de paiement
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">Devise préférée</label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="XOF" <?php echo ($client['currency'] ?? 'XOF') == 'XOF' ? 'selected' : ''; ?>>Franc CFA (XOF)</option>
                                    <option value="EUR" <?php echo ($client['currency'] ?? 'XOF') == 'EUR' ? 'selected' : ''; ?>>Euro (EUR)</option>
                                    <option value="USD" <?php echo ($client['currency'] ?? 'XOF') == 'USD' ? 'selected' : ''; ?>>Dollar US (USD)</option>
                                    <option value="CFA" <?php echo ($client['currency'] ?? 'XOF') == 'CFA' ? 'selected' : ''; ?>>CFA</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="form-label">
                            <i class="fas fa-sticky-note me-1"></i>Notes supplémentaires
                        </label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Informations complémentaires sur le client..."><?php echo htmlspecialchars($client['notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <!-- Statut -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                   <?php echo ($client['status'] ?? 'active') == 'active' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">
                                Client actif
                            </label>
                            <div class="form-text">
                                Les clients inactifs n'apparaîtront pas dans les listes de sélection
                            </div>
                        </div>
                    </div>
                    
                    <!-- Boutons d'action -->
                    <div class="d-flex justify-content-between">
                        <div>
                            <button type="button" class="btn btn-outline-danger" onclick="confirmDeleteClient()">
                                <i class="fas fa-trash me-1"></i>Supprimer
                            </button>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                <i class="fas fa-times me-1"></i>Annuler
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Historique du client -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-history me-2"></i>Historique récent</h6>
            </div>
            <div class="card-body">
                <?php
                // Récupérer les factures récentes du client
                $invoices = \App\Models\Invoice::findByUser($_SESSION['user_id'], ['client_id' => $client_id], 5);
                ?>
                
                <?php if (empty($invoices)): ?>
                    <p class="text-muted mb-0">Aucune facture pour ce client.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($invoices as $invoice): ?>
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?php echo htmlspecialchars($invoice['invoice_number']); ?></strong>
                                        <div class="small text-muted">
                                            <?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?>
                                            • <?php echo \App\Helpers\InvoiceHelper::formatCurrency($invoice['total']); ?>
                                            • <?php echo \App\Helpers\InvoiceHelper::getStatusBadge($invoice['status']); ?>
                                        </div>
                                    </div>
                                    <a href="/invoices/<?php echo $invoice['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="text-center mt-3">
                        <a href="/invoices?client_id=<?php echo $client_id; ?>" class="btn btn-sm btn-outline-secondary">
                            Voir toutes les factures
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer le client <strong><?php echo htmlspecialchars($client['name']); ?></strong> ?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Attention :</strong> Cette action est irréversible. Si le client a des factures associées, il sera marqué comme inactif au lieu d'être supprimé.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" onclick="deleteClient()">Supprimer définitivement</button>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/main.php'; ?>

<script>
$(document).ready(function() {
    // Gestion du changement de type de client
    $('input[name="client_type"]').change(function() {
        if ($(this).val() === 'company') {
            $('#taxIdField label').text('Numéro fiscal / RCCM');
            $('#vatField').show();
        } else {
            $('#taxIdField label').text('Numéro fiscal (optionnel)');
            $('#vatField').hide();
        }
    });
    
    // Validation du formulaire
    $('#clientForm').submit(function(e) {
        e.preventDefault();
        
        // Validation manuelle
        if (!this.checkValidity()) {
            e.stopPropagation();
            $(this).addClass('was-validated');
            return;
        }
        
        const formData = new FormData(this);
        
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
                showToast('success', 'Succès', 'Client mis à jour avec succès');
                setTimeout(function() {
                    window.location.href = '/clients/' + <?php echo $client_id; ?>;
                }, 1000);
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    // Afficher les erreurs de validation
                    $('#clientForm').removeClass('was-validated');
                    $.each(errors, function(field, messages) {
                        const input = $('#clientForm [name="' + field + '"]');
                        const feedback = input.next('.invalid-feedback');
                        input.addClass('is-invalid');
                        if (feedback.length) {
                            feedback.text(messages[0]);
                        } else {
                            input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                        }
                    });
                } else {
                    showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de la mise à jour');
                }
            },
            complete: function() {
                hideLoading();
            }
        });
    });
    
    // Auto-format du téléphone
    $('#phone').on('input', function() {
        let value = $(this).val().replace(/\D/g, '');
        if (value.length > 0) {
            value = value.match(/(\d{0,2})(\d{0,2})(\d{0,2})(\d{0,2})(\d{0,2})/);
            $(this).val(!value[2] ? value[1] : value[1] + ' ' + value[2] + (value[3] ? ' ' + value[3] : '') + (value[4] ? ' ' + value[4] : '') + (value[5] ? ' ' + value[5] : ''));
        }
    });
});

function confirmDeleteClient() {
    $('#deleteModal').modal('show');
}

function deleteClient() {
    $.ajax({
        url: '/api/clients/' + <?php echo $client_id; ?>,
        method: 'DELETE',
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $('#deleteModal').modal('hide');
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
}
</script>
