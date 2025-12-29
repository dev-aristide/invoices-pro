<?php
/**
 * Formulaire de création d'un client
 */
$page_title = "Nouveau Client";
$active_menu = "clients";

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

// Valeurs par défaut
$default_values = [
    'client_type' => 'individual',
    'country' => 'CI',
    'payment_terms' => 30
];

$breadcrumb = [
    ['title' => 'Clients', 'url' => '/clients'],
    ['title' => 'Nouveau Client', 'url' => '', 'active' => true]
];

$page_actions = [
    'right' => '
        <a href="/clients" class="btn btn-outline-secondary me-2">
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
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Informations du client</h5>
            </div>
            <div class="card-body">
                <form id="clientForm" action="/api/clients" method="POST" class="needs-validation" novalidate>
                    <!-- Type de client -->
                    <div class="mb-4">
                        <label class="form-label">Type de client *</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check card border p-3 h-100">
                                    <input class="form-check-input" type="radio" name="client_type" 
                                           id="client_type_individual" value="individual" 
                                           <?php echo $default_values['client_type'] == 'individual' ? 'checked' : ''; ?>>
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
                                           <?php echo $default_values['client_type'] == 'company' ? 'checked' : ''; ?>>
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
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback">
                                Veuillez saisir le nom du client.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <input type="email" class="form-control" id="email" name="email">
                            <div class="invalid-feedback">
                                Veuillez saisir une adresse email valide.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informations de contact -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Téléphone</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                        
                        <div class="col-md-6 mb-3" id="taxIdField">
                            <label for="tax_id" class="form-label">Numéro fiscal / RCCM</label>
                            <input type="text" class="form-control" id="tax_id" name="tax_id">
                        </div>
                        
                        <div class="col-md-6 mb-3" id="vatField" style="display: none;">
                            <label for="vat_number" class="form-label">Numéro de TVA</label>
                            <input type="text" class="form-control" id="vat_number" name="vat_number">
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
                                <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="city" name="city">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Pays</label>
                                <select class="form-select" id="country" name="country">
                                    <?php foreach ($countries as $code => $name): ?>
                                        <option value="<?php echo $code; ?>" 
                                            <?php echo $default_values['country'] == $code ? 'selected' : ''; ?>>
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
                                       name="payment_terms" value="<?php echo $default_values['payment_terms']; ?>" min="0">
                                <div class="form-text">
                                    Nombre de jours avant l'échéance de paiement
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="currency" class="form-label">Devise préférée</label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="XOF">Franc CFA (XOF)</option>
                                    <option value="EUR">Euro (EUR)</option>
                                    <option value="USD">Dollar US (USD)</option>
                                    <option value="CFA">CFA</option>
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
                                  placeholder="Informations complémentaires sur le client..."></textarea>
                    </div>
                    
                    <!-- Statut -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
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
                        <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                            <i class="fas fa-times me-1"></i>Annuler
                        </button>
                        
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary" name="action" value="save">
                                <i class="fas fa-save me-1"></i>Enregistrer
                            </button>
                            <button type="submit" class="btn btn-success" name="action" value="save_and_create">
                                <i class="fas fa-save me-1"></i>Enregistrer et créer un autre
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Informations utiles -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Conseils</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Remplissez au minimum le nom du client pour créer une fiche.
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Les champs marqués d'un astérisque (*) sont obligatoires.
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Pour les entreprises, pensez à renseigner le numéro fiscal et la TVA.
                    </li>
                    <li>
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Vous pourrez modifier ces informations à tout moment.
                    </li>
                </ul>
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
        
        // Récupérer l'action
        const formData = new FormData(this);
        const action = $('button[type="submit"]:focus').val() || 'save';
        
        // Envoyer la requête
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
                showToast('success', 'Succès', 'Client créé avec succès');
                
                if (action === 'save_and_create') {
                    setTimeout(function() {
                        window.location.href = '/clients/create';
                    }, 1000);
                } else {
                    setTimeout(function() {
                        window.location.href = '/clients/' + response.id;
                    }, 1000);
                }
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
                            // Créer un feedback si inexistant
                            input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                        }
                    });
                } else {
                    showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de la création');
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
    
    // Auto-suggestion pour la ville
    $('#city').on('input', function() {
        if ($(this).val().length > 2) {
            // Ici, vous pourriez implémenter une autocomplétion
            // en appelant une API ou en utilisant une liste prédéfinie
        }
    });
});
</script>
