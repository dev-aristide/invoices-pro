<?php
/**
 * Page de réinitialisation du mot de passe
 * Variables disponibles:
 * - $page_title: Titre de la page
 * - $error: Message d'erreur (optionnel)
 * - $success: Message de succès (optionnel)
 * - $old_email: Email précédemment saisi (optionnel)
 */
?>
<?php 
$page_title = 'Mot de passe oublié';
$body_class = 'bg-light';
?>

<?php ob_start(); // Début de la capture du contenu ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <!-- En-tête -->
            <div class="text-center mb-5">
                <img src="/assets/images/logo.png" alt="InvoicePro" height="60" class="mb-3">
                <h1 class="h2 fw-bold mb-2">Mot de passe oublié ?</h1>
                <p class="text-muted">
                    Saisissez votre email pour recevoir un lien de réinitialisation
                </p>
            </div>

            <!-- Étapes -->
            <div class="mb-5">
                <div class="row">
                    <div class="col-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 40px; height: 40px;">
                                <span class="fw-bold">1</span>
                            </div>
                            <small class="d-block fw-bold">Email</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-light text-muted d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 40px; height: 40px;">
                                <span class="fw-bold">2</span>
                            </div>
                            <small class="d-block text-muted">Lien</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-light text-muted d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 40px; height: 40px;">
                                <span class="fw-bold">3</span>
                            </div>
                            <small class="d-block text-muted">Nouveau mot de passe</small>
                        </div>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 3px;">
                    <div class="progress-bar bg-primary" style="width: 33%"></div>
                </div>
            </div>

            <!-- Carte principale -->
            <div class="card shadow border-0">
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Messages -->
                    <?php if (isset($_SESSION['flash_messages'])): ?>
                        <?php foreach ($_SESSION['flash_messages'] as $type => $messages): ?>
                            <?php foreach ($messages as $message): ?>
                                <div class="alert alert-<?php echo $type == 'error' ? 'danger' : $type; ?> alert-dismissible fade show" role="alert">
                                    <?php if ($type == 'success'): ?>
                                        <i class="fas fa-check-circle me-2"></i>
                                    <?php elseif ($type == 'error'): ?>
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                    <?php elseif ($type == 'warning'): ?>
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                    <?php elseif ($type == 'info'): ?>
                                        <i class="fas fa-info-circle me-2"></i>
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($message); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['flash_messages']); ?>
                    <?php endif; ?>

                    <!-- Instructions -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex">
                            <i class="fas fa-info-circle fa-2x me-3 mt-1"></i>
                            <div>
                                <h6 class="alert-heading mb-2">Comment ça marche ?</h6>
                                <p class="mb-0 small">
                                    Nous vous enverrons un email avec un lien sécurisé pour réinitialiser votre mot de passe.
                                    Le lien est valable pendant 1 heure.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Formulaire de demande -->
                    <form method="POST" action="/forgot-password" id="forgotPasswordForm" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>
                                Adresse email de votre compte
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input type="email" 
                                       class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                       id="email" 
                                       name="email" 
                                       placeholder="votre@email.com" 
                                       value="<?php echo isset($old_email) ? htmlspecialchars($old_email) : ''; ?>" 
                                       required
                                       autofocus>
                                <div class="invalid-feedback">
                                    <?php echo isset($errors['email']) ? htmlspecialchars($errors['email']) : 'Veuillez saisir une adresse email valide.'; ?>
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                Saisissez l'adresse email associée à votre compte InvoicePro
                            </small>
                        </div>

                        <!-- CAPTCHA (simplifié) -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" 
                                       class="form-check-input <?php echo isset($errors['captcha']) ? 'is-invalid' : ''; ?>" 
                                       id="captcha" 
                                       name="captcha" 
                                       required>
                                <label class="form-check-label" for="captcha">
                                    Je ne suis pas un robot
                                </label>
                                <div class="invalid-feedback">
                                    Veuillez confirmer que vous n'êtes pas un robot.
                                </div>
                            </div>
                        </div>

                        <!-- Bouton d'envoi -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                <i class="fas fa-paper-plane me-2"></i>
                                Envoyer le lien de réinitialisation
                            </button>
                        </div>

                        <!-- Liens utiles -->
                        <div class="text-center">
                            <p class="mb-2">
                                <a href="/login" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i>
                                    Retour à la connexion
                                </a>
                            </p>
                            <p class="mb-0">
                                Vous n'avez pas reçu l'email ?
                                <a href="#" id="resendLink" class="text-decoration-none fw-bold text-primary">
                                    Renvoyer
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Conseils -->
            <div class="card border-0 bg-light mt-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-lightbulb me-2"></i>
                        Conseils de sécurité
                    </h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Vérifiez votre dossier spam/courrier indésirable
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Assurez-vous de saisir l'adresse email correcte
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            Le lien de réinitialisation expire après 1 heure
                        </li>
                        <li>
                            <i class="fas fa-check text-success me-2"></i>
                            Contactez le support si vous ne recevez pas l'email
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Support -->
            <div class="text-center mt-4">
                <p class="text-muted small">
                    Besoin d'aide ?
                    <a href="/contact" class="text-decoration-none fw-bold">
                        Contactez notre support
                    </a>
                    ou appelez-nous au <strong>+225 27 22 44 55 66</strong>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation -->
<div class="modal fade" id="resendModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-redo me-2"></i>
                    Renvoyer le lien
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Voulez-vous renvoyer le lien de réinitialisation à l'adresse :</p>
                <p class="fw-bold text-primary" id="resendEmail"></p>
                <p class="small text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Vous pouvez demander un nouveau lien toutes les 5 minutes.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="confirmResend">Renvoyer</button>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); // Fin de la capture ?>

<?php 
// Variables pour le layout
$additional_css = [];
$additional_js = ['/assets/js/auth.js'];
$inline_js = "
$(document).ready(function() {
    // Validation du formulaire
    $('#forgotPasswordForm').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });

    // Auto-capitalization for email
    $('#email').on('blur', function() {
        this.value = this.value.toLowerCase().trim();
    });

    // Resend link functionality
    $('#resendLink').click(function(e) {
        e.preventDefault();
        const email = $('#email').val();
        
        if (!email) {
            $('#email').focus();
            showToast('warning', 'Email requis', 'Veuillez saisir votre adresse email.');
            return;
        }
        
        if (!validateEmail(email)) {
            showToast('error', 'Email invalide', 'Veuillez saisir une adresse email valide.');
            return;
        }
        
        $('#resendEmail').text(email);
        const modal = new bootstrap.Modal(document.getElementById('resendModal'));
        modal.show();
    });

    // Confirm resend
    $('#confirmResend').click(function() {
        const email = $('#email').val();
        const csrfToken = $('input[name=\"csrf_token\"]').val();
        
        // Show loading
        $(this).html('<i class=\"fas fa-spinner fa-spin me-2\"></i>Envoi...');
        $(this).prop('disabled', true);
        
        // Send AJAX request
        $.ajax({
            url: '/forgot-password',
            method: 'POST',
            data: {
                email: email,
                csrf_token: csrfToken,
                resend: true
            },
            success: function(response) {
                $('#resendModal').modal('hide');
                showToast('success', 'Email envoyé', 'Un nouveau lien a été envoyé à ' + email);
                
                // Reset button
                $('#confirmResend').html('Renvoyer');
                $('#confirmResend').prop('disabled', false);
            },
            error: function(xhr) {
                showToast('error', 'Erreur', xhr.responseJSON?.message || 'Une erreur est survenue.');
                
                // Reset button
                $('#confirmResend').html('Renvoyer');
                $('#confirmResend').prop('disabled', false);
            }
        });
    });

    // Email validation
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Focus on email field
    $('#email').focus();
    
    // Check if there's a success message
    if ($('.alert-success').length) {
        // Auto-hide success message after 5 seconds
        setTimeout(function() {
            $('.alert-success').alert('close');
        }, 5000);
    }
});
";

// Inclure le layout principal
include __DIR__ . '/../layouts/main.php';
?>
