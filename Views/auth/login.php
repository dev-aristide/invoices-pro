<?php
/**
 * Page de connexion
 * Variables disponibles:
 * - $page_title: Titre de la page
 * - $error: Message d'erreur (optionnel)
 * - $old_email: Email précédemment saisi (optionnel)
 */
?>
<?php 
$page_title = 'Connexion à InvoicePro';
$body_class = 'bg-light';
?>

<?php ob_start(); // Début de la capture du contenu ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <!-- Logo et titre -->
            <div class="text-center mb-5">
                <img src="/assets/images/logo.png" alt="InvoicePro" height="60" class="mb-3">
                <h1 class="h2 fw-bold mb-2">Bienvenue sur InvoicePro</h1>
                <p class="text-muted">
                    Connectez-vous pour gérer vos factures, clients et produits
                </p>
            </div>

            <!-- Carte de connexion -->
            <div class="card shadow border-0">
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Messages d'erreur -->
                    <?php if (isset($_SESSION['flash_messages']['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php 
                            foreach ($_SESSION['flash_messages']['error'] as $error) {
                                echo htmlspecialchars($error);
                            }
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['flash_messages']['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php 
                            foreach ($_SESSION['flash_messages']['success'] as $message) {
                                echo htmlspecialchars($message);
                            }
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire de connexion -->
                    <form method="POST" action="/login" id="loginForm" class="needs-validation" novalidate>
                        <!-- CSRF Token -->
                        <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
                        
                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">
                                <i class="fas fa-envelope me-2"></i>Adresse email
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
                        </div>

                        <!-- Mot de passe -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="password" class="form-label fw-bold">
                                    <i class="fas fa-lock me-2"></i>Mot de passe
                                </label>
                                <a href="/forgot-password" class="text-decoration-none small text-primary">
                                    Mot de passe oublié ?
                                </a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-key text-muted"></i>
                                </span>
                                <input type="password" 
                                       class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Votre mot de passe" 
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <div class="invalid-feedback">
                                    <?php echo isset($errors['password']) ? htmlspecialchars($errors['password']) : 'Veuillez saisir votre mot de passe.'; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Se souvenir de moi -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>

                        <!-- Bouton de connexion -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Se connecter
                            </button>
                        </div>

                        <!-- Séparateur -->
                        <div class="text-center mb-4 position-relative">
                            <hr class="my-4">
                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted">
                                Ou continuer avec
                            </span>
                        </div>

                        <!-- Connexion sociale -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <a href="/auth/google" class="btn btn-outline-dark w-100">
                                    <i class="fab fa-google me-2"></i>
                                    Google
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="/auth/facebook" class="btn btn-outline-primary w-100">
                                    <i class="fab fa-facebook me-2"></i>
                                    Facebook
                                </a>
                            </div>
                        </div>

                        <!-- Lien vers l'inscription -->
                        <div class="text-center">
                            <p class="mb-0">
                                Vous n'avez pas de compte ?
                                <a href="/register" class="text-decoration-none fw-bold text-primary">
                                    S'inscrire gratuitement
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="mt-4 text-center">
                <p class="text-muted small mb-2">
                    <i class="fas fa-shield-alt me-1"></i>
                    Vos données sont sécurisées avec un chiffrement SSL 256 bits
                </p>
                <p class="text-muted small">
                    En vous connectant, vous acceptez nos 
                    <a href="/terms" class="text-decoration-none">Conditions d'utilisation</a> 
                    et notre 
                    <a href="/privacy" class="text-decoration-none">Politique de confidentialité</a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aide -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-question-circle me-2"></i>
                    Problème de connexion ?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 class="fw-bold mb-3">Solutions courantes :</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Vérifiez votre adresse email
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Assurez-vous que votre mot de passe est correct
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Vérifiez votre connexion internet
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Essayez de réinitialiser votre mot de passe
                    </li>
                </ul>
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Si le problème persiste, contactez notre 
                    <a href="/support" class="alert-link">support technique</a>.
                </div>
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
    $('#loginForm').on('submit', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });

    // Toggle password visibility
    $('#togglePassword').click(function() {
        const passwordInput = $('#password');
        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
        passwordInput.attr('type', type);
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    // Auto-capitalization for email
    $('#email').on('blur', function() {
        this.value = this.value.toLowerCase().trim();
    });

    // Focus management
    if ($('#email').val() === '') {
        $('#email').focus();
    } else {
        $('#password').focus();
    }

    // Session expired message
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('expired') === 'true') {
        showToast('warning', 'Session expirée', 'Votre session a expiré. Veuillez vous reconnecter.');
    }
});
";

// Inclure le layout principal
include __DIR__ . '/../layouts/main.php';
?>
