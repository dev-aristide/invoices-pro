<?php
/**
 * Page d'inscription
 * Variables disponibles:
 * - $page_title: Titre de la page
 * - $errors: Tableau d'erreurs (optionnel)
 * - $old: Anciennes valeurs des champs (optionnel)
 * - $countries: Liste des pays (optionnel)
 */
?>
<?php 
$page_title = 'Créer un compte InvoicePro';
$body_class = 'bg-light';
?>

<?php ob_start(); // Début de la capture du contenu ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <!-- En-tête -->
            <div class="text-center mb-5">
                <img src="/assets/images/logo.png" alt="InvoicePro" height="60" class="mb-3">
                <h1 class="h2 fw-bold mb-2">Créez votre compte gratuit</h1>
                <p class="text-muted">
                    Gérez vos factures en toute simplicité. Aucune carte de crédit requise.
                </p>
            </div>

            <!-- Étapes d'inscription -->
            <div class="mb-5">
                <div class="row">
                    <div class="col-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 40px; height: 40px;">
                                <span class="fw-bold">1</span>
                            </div>
                            <small class="d-block fw-bold">Informations</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-light text-muted d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 40px; height: 40px;">
                                <span class="fw-bold">2</span>
                            </div>
                            <small class="d-block text-muted">Entreprise</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="text-center">
                            <div class="rounded-circle bg-light text-muted d-inline-flex align-items-center justify-content-center mb-2" 
                                 style="width: 40px; height: 40px;">
                                <span class="fw-bold">3</span>
                            </div>
                            <small class="d-block text-muted">Confirmation</small>
                        </div>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 3px;">
                    <div class="progress-bar bg-primary" style="width: 33%"></div>
                </div>
            </div>

            <!-- Carte d'inscription -->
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

                    <!-- Formulaire d'inscription -->
                    <form method="POST" action="/register" id="registerForm" class="needs-validation" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">

                        <div class="row">
                            <!-- Informations personnelles -->
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-4 border-bottom pb-2">
                                    <i class="fas fa-user me-2"></i>
                                    Informations personnelles
                                </h5>

                                <!-- Prénom -->
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">
                                        Prénom <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>" 
                                           id="first_name" 
                                           name="first_name" 
                                           placeholder="Votre prénom"
                                           value="<?php echo isset($old['first_name']) ? htmlspecialchars($old['first_name']) : ''; ?>"
                                           required>
                                    <div class="invalid-feedback">
                                        <?php echo isset($errors['first_name']) ? htmlspecialchars($errors['first_name']) : 'Veuillez saisir votre prénom.'; ?>
                                    </div>
                                </div>

                                <!-- Nom -->
                                <div class="mb-3">
                                    <label for="last_name" class="form-label">
                                        Nom <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>" 
                                           id="last_name" 
                                           name="last_name" 
                                           placeholder="Votre nom"
                                           value="<?php echo isset($old['last_name']) ? htmlspecialchars($old['last_name']) : ''; ?>"
                                           required>
                                    <div class="invalid-feedback">
                                        <?php echo isset($errors['last_name']) ? htmlspecialchars($errors['last_name']) : 'Veuillez saisir votre nom.'; ?>
                                    </div>
                                </div>

                                <!-- Téléphone -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">
                                        Téléphone
                                    </label>
                                    <input type="tel" 
                                           class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" 
                                           id="phone" 
                                           name="phone" 
                                           placeholder="+225 01 23 45 67 89"
                                           value="<?php echo isset($old['phone']) ? htmlspecialchars($old['phone']) : ''; ?>">
                                    <div class="invalid-feedback">
                                        <?php echo isset($errors['phone']) ? htmlspecialchars($errors['phone']) : 'Veuillez saisir un numéro de téléphone valide.'; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations de connexion -->
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-4 border-bottom pb-2">
                                    <i class="fas fa-lock me-2"></i>
                                    Informations de connexion
                                </h5>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" 
                                           class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                           id="email" 
                                           name="email" 
                                           placeholder="votre@email.com"
                                           value="<?php echo isset($old['email']) ? htmlspecialchars($old['email']) : ''; ?>"
                                           required>
                                    <div class="invalid-feedback">
                                        <?php echo isset($errors['email']) ? htmlspecialchars($errors['email']) : 'Veuillez saisir une adresse email valide.'; ?>
                                    </div>
                                    <small class="form-text text-muted">
                                        Ce sera votre identifiant de connexion
                                    </small>
                                </div>

                                <!-- Mot de passe -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        Mot de passe <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                                               id="password" 
                                               name="password" 
                                               placeholder="Créez un mot de passe sécurisé"
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <div class="invalid-feedback">
                                            <?php echo isset($errors['password']) ? htmlspecialchars($errors['password']) : 'Veuillez saisir un mot de passe.'; ?>
                                        </div>
                                    </div>
                                    <div class="password-strength mt-2">
                                        <div class="progress" style="height: 4px;">
                                            <div class="progress-bar" id="passwordStrengthBar"></div>
                                        </div>
                                        <small class="form-text text-muted" id="passwordStrengthText">
                                            La force du mot de passe apparaîtra ici
                                        </small>
                                    </div>
                                </div>

                                <!-- Confirmation mot de passe -->
                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label">
                                        Confirmer le mot de passe <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                               class="form-control <?php echo isset($errors['password_confirmation']) ? 'is-invalid' : ''; ?>" 
                                               id="password_confirmation" 
                                               name="password_confirmation" 
                                               placeholder="Confirmez votre mot de passe"
                                               required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <div class="invalid-feedback">
                                            <?php echo isset($errors['password_confirmation']) ? htmlspecialchars($errors['password_confirmation']) : 'Les mots de passe ne correspondent pas.'; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations de l'entreprise -->
                        <div class="mt-4 pt-4 border-top">
                            <h5 class="fw-bold mb-4">
                                <i class="fas fa-building me-2"></i>
                                Informations de l'entreprise (optionnel)
                            </h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="company_name" class="form-label">
                                        Nom de l'entreprise
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="company_name" 
                                           name="company_name" 
                                           placeholder="Votre entreprise"
                                           value="<?php echo isset($old['company_name']) ? htmlspecialchars($old['company_name']) : ''; ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="country" class="form-label">
                                        Pays
                                    </label>
                                    <select class="form-select" id="country" name="country">
                                        <option value="">Sélectionnez un pays</option>
                                        <?php if (isset($countries)): ?>
                                            <?php foreach ($countries as $code => $name): ?>
                                                <option value="<?php echo $code; ?>" 
                                                    <?php echo (isset($old['country']) && $old['country'] == $code) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($name); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <option value="CI" <?php echo (isset($old['country']) && $old['country'] == 'CI') ? 'selected' : ''; ?>>Côte d'Ivoire</option>
                                            <option value="FR" <?php echo (isset($old['country']) && $old['country'] == 'FR') ? 'selected' : ''; ?>>France</option>
                                            <option value="SN" <?php echo (isset($old['country']) && $old['country'] == 'SN') ? 'selected' : ''; ?>>Sénégal</option>
                                            <option value="ML" <?php echo (isset($old['country']) && $old['country'] == 'ML') ? 'selected' : ''; ?>>Mali</option>
                                            <option value="BF" <?php echo (isset($old['country']) && $old['country'] == 'BF') ? 'selected' : ''; ?>>Burkina Faso</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="currency" class="form-label">
                                    Devise par défaut
                                </label>
                                <select class="form-select" id="currency" name="currency">
                                    <option value="XOF" selected>Franc CFA (XOF)</option>
                                    <option value="EUR">Euro (€)</option>
                                    <option value="USD">Dollar US ($)</option>
                                </select>
                                <small class="form-text text-muted">
                                    Vous pourrez changer cette devise plus tard dans les paramètres
                                </small>
                            </div>
                        </div>

                        <!-- Conditions d'utilisation -->
                        <div class="mt-4 mb-4">
                            <div class="form-check">
                                <input type="checkbox" 
                                       class="form-check-input <?php echo isset($errors['terms']) ? 'is-invalid' : ''; ?>" 
                                       id="terms" 
                                       name="terms" 
                                       required>
                                <label class="form-check-label" for="terms">
                                    J'accepte les 
                                    <a href="/terms" target="_blank" class="text-decoration-none">Conditions d'utilisation</a> 
                                    et la 
                                    <a href="/privacy" target="_blank" class="text-decoration-none">Politique de confidentialité</a>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="invalid-feedback">
                                    Vous devez accepter les conditions d'utilisation.
                                </div>
                            </div>

                            <div class="form-check mt-2">
                                <input type="checkbox" 
                                       class="form-check-input" 
                                       id="newsletter" 
                                       name="newsletter" 
                                       checked>
                                <label class="form-check-label" for="newsletter">
                                    Je souhaite recevoir des conseils et des offres spéciales par email
                                </label>
                            </div>
                        </div>

                        <!-- Bouton d'inscription -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold py-3">
                                <i class="fas fa-user-plus me-2"></i>
                                Créer mon compte gratuit
                            </button>
                        </div>

                        <!-- Lien vers la connexion -->
                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Vous avez déjà un compte ?
                                <a href="/login" class="text-decoration-none fw-bold text-primary">
                                    Se connecter
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Avantages -->
            <div class="row mt-5">
                <div class="col-md-4 text-center mb-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <i class="fas fa-shield-alt fa-2x text-primary"></i>
                    </div>
                    <h6 class="fw-bold">Sécurisé</h6>
                    <p class="text-muted small">
                        Chiffrement SSL et protection des données
                    </p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <i class="fas fa-bolt fa-2x text-primary"></i>
                    </div>
                    <h6 class="fw-bold">Rapide</h6>
                    <p class="text-muted small">
                        Créez des factures en moins de 30 secondes
                    </p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px;">
                        <i class="fas fa-headset fa-2x text-primary"></i>
                    </div>
                    <h6 class="fw-bold">Support</h6>
                    <p class="text-muted small">
                        Assistance 7j/7 par email et chat
                    </p>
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
    $('#registerForm').on('submit', function(e) {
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

    $('#togglePasswordConfirm').click(function() {
        const passwordInput = $('#password_confirmation');
        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
        passwordInput.attr('type', type);
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    // Password strength checker
    $('#password').on('input', function() {
        const password = $(this).val();
        const strength = calculatePasswordStrength(password);
        const bar = $('#passwordStrengthBar');
        const text = $('#passwordStrengthText');
        
        bar.removeClass('bg-danger bg-warning bg-info bg-success');
        bar.css('width', strength.percentage + '%');
        
        if (strength.score < 2) {
            bar.addClass('bg-danger');
            text.text('Faible').removeClass().addClass('text-danger');
        } else if (strength.score < 3) {
            bar.addClass('bg-warning');
            text.text('Moyen').removeClass().addClass('text-warning');
        } else if (strength.score < 4) {
            bar.addClass('bg-info');
            text.text('Bon').removeClass().addClass('text-info');
        } else {
            bar.addClass('bg-success');
            text.text('Très fort').removeClass().addClass('text-success');
        }
    });

    // Password confirmation check
    $('#password_confirmation').on('input', function() {
        const password = $('#password').val();
        const confirmation = $(this).val();
        
        if (confirmation !== '' && password !== confirmation) {
            $(this).addClass('is-invalid');
            $(this).next('.invalid-feedback').text('Les mots de passe ne correspondent pas.');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Phone number formatting
    $('#phone').on('input', function() {
        let value = $(this).val().replace(/[^\d+]/g, '');
        if (value.startsWith('+225') && value.length > 4) {
            value = value.substring(0, 4) + ' ' + value.substring(4);
        }
        $(this).val(value);
    });

    // Auto-capitalization for names
    $('#first_name, #last_name, #company_name').on('blur', function() {
        this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
    });

    // Email lowercase
    $('#email').on('blur', function() {
        this.value = this.value.toLowerCase().trim();
    });

    // Focus on first field
    $('#first_name').focus();
});

function calculatePasswordStrength(password) {
    let score = 0;
    let percentage = 0;
    
    if (!password) {
        return { score: 0, percentage: 0 };
    }
    
    // Length check
    if (password.length >= 8) score++;
    if (password.length >= 12) score++;
    
    // Complexity checks
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^a-zA-Z0-9]/.test(password)) score++;
    
    // Calculate percentage
    percentage = Math.min(100, (score / 6) * 100);
    
    return { score: score, percentage: percentage };
}
";

// Inclure le layout principal
include __DIR__ . '/../layouts/main.php';
?>
