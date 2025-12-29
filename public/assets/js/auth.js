/**
 * Scripts d'authentification pour InvoicePro
 * Inclut les fonctionnalités communes aux pages d'authentification
 */

// Fonctions de validation
const AuthValidator = {
    /**
     * Valide une adresse email
     */
    validateEmail: function(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(String(email).toLowerCase());
    },

    /**
     * Valide un mot de passe
     * Minimum 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre
     */
    validatePassword: function(password) {
        const minLength = 8;
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const hasNumbers = /\d/.test(password);
        
        return password.length >= minLength && hasUpperCase && hasLowerCase && hasNumbers;
    },

    /**
     * Calcule la force du mot de passe
     */
    calculatePasswordStrength: function(password) {
        let score = 0;
        
        if (!password) {
            return { score: 0, strength: 'Faible', percentage: 0 };
        }
        
        // Longueur
        if (password.length >= 8) score++;
        if (password.length >= 12) score++;
        
        // Complexité
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^a-zA-Z0-9]/.test(password)) score++;
        
        // Déterminer la force
        let strength, percentage;
        if (score < 2) {
            strength = 'Faible';
            percentage = 25;
        } else if (score < 3) {
            strength = 'Moyen';
            percentage = 50;
        } else if (score < 4) {
            strength = 'Bon';
            percentage = 75;
        } else {
            strength = 'Très fort';
            percentage = 100;
        }
        
        return { score, strength, percentage };
    },

    /**
     * Formate un numéro de téléphone
     */
    formatPhoneNumber: function(phone) {
        // Supprime tout sauf les chiffres et le signe +
        let cleaned = phone.replace(/[^\d+]/g, '');
        
        // Format pour la Côte d'Ivoire
        if (cleaned.startsWith('225')) {
            cleaned = '+' + cleaned;
        }
        
        if (cleaned.startsWith('+225') && cleaned.length > 4) {
            let formatted = cleaned.substring(0, 4) + ' ';
            let numbers = cleaned.substring(4);
            
            // Format: +225 01 23 45 67 89
            for (let i = 0; i < numbers.length; i += 2) {
                if (i > 0) formatted += ' ';
                formatted += numbers.substring(i, i + 2);
            }
            
            return formatted;
        }
        
        return cleaned;
    }
};

// Gestionnaire des formulaires d'authentification
const AuthFormHandler = {
    /**
     * Initialise tous les formulaires d'authentification
     */
    init: function() {
        this.initLoginForm();
        this.initRegisterForm();
        this.initForgotPasswordForm();
        this.initPasswordToggles();
        this.initAutoFormatting();
    },

    /**
     * Initialise le formulaire de connexion
     */
    initLoginForm: function() {
        const form = document.getElementById('loginForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            const email = form.querySelector('#email');
            const password = form.querySelector('#password');
            let isValid = true;

            // Validation email
            if (!email.value || !AuthValidator.validateEmail(email.value)) {
                email.classList.add('is-invalid');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
            }

            // Validation mot de passe
            if (!password.value) {
                password.classList.add('is-invalid');
                isValid = false;
            } else {
                password.classList.remove('is-invalid');
            }

            if (!isValid) {
                e.preventDefault();
                
                // Afficher le premier message d'erreur
                if (!email.value || !AuthValidator.validateEmail(email.value)) {
                    email.focus();
                } else if (!password.value) {
                    password.focus();
                }
            }
        });
    },

    /**
     * Initialise le formulaire d'inscription
     */
    initRegisterForm: function() {
        const form = document.getElementById('registerForm');
        if (!form) return;

        const passwordInput = form.querySelector('#password');
        const confirmInput = form.querySelector('#password_confirmation');
        const strengthBar = document.getElementById('passwordStrengthBar');
        const strengthText = document.getElementById('passwordStrengthText');

        // Validation en temps réel du mot de passe
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const result = AuthValidator.calculatePasswordStrength(password);
                
                // Mettre à jour la barre de force
                if (strengthBar && strengthText) {
                    strengthBar.style.width = result.percentage + '%';
                    strengthBar.className = 'progress-bar';
                    
                    switch(result.strength) {
                        case 'Faible':
                            strengthBar.classList.add('bg-danger');
                            strengthText.className = 'text-danger';
                            break;
                        case 'Moyen':
                            strengthBar.classList.add('bg-warning');
                            strengthText.className = 'text-warning';
                            break;
                        case 'Bon':
                            strengthBar.classList.add('bg-info');
                            strengthText.className = 'text-info';
                            break;
                        case 'Très fort':
                            strengthBar.classList.add('bg-success');
                            strengthText.className = 'text-success';
                            break;
                    }
                    
                    strengthText.textContent = result.strength;
                }

                // Validation de la confirmation
                if (confirmInput && confirmInput.value) {
                    AuthFormHandler.validatePasswordConfirmation(password, confirmInput.value);
                }
            });
        }

        // Validation de la confirmation du mot de passe
        if (confirmInput) {
            confirmInput.addEventListener('input', function() {
                if (passwordInput) {
                    AuthFormHandler.validatePasswordConfirmation(passwordInput.value, this.value);
                }
            });
        }

        // Validation du formulaire à la soumission
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const fields = form.querySelectorAll('[required]');
            
            fields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                    
                    if (field.id === 'email' && field.value && !AuthValidator.validateEmail(field.value)) {
                        field.classList.add('is-invalid');
                        isValid = false;
                    }
                    
                    if (field.id === 'password' && field.value && !AuthValidator.validatePassword(field.value)) {
                        field.classList.add('is-invalid');
                        isValid = false;
                    }
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            // Validation spécifique du mot de passe
            if (passwordInput && passwordInput.value && !AuthValidator.validatePassword(passwordInput.value)) {
                passwordInput.classList.add('is-invalid');
                isValid = false;
                
                const feedback = passwordInput.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.textContent = 'Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.';
                }
            }

            // Validation de la correspondance des mots de passe
            if (passwordInput && confirmInput && 
                passwordInput.value && confirmInput.value && 
                passwordInput.value !== confirmInput.value) {
                confirmInput.classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                
                // Focus sur le premier champ invalide
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
            }
        });
    },

    /**
     * Initialise le formulaire de mot de passe oublié
     */
    initForgotPasswordForm: function() {
        const form = document.getElementById('forgotPasswordForm');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            const email = form.querySelector('#email');
            let isValid = true;

            if (!email.value || !AuthValidator.validateEmail(email.value)) {
                email.classList.add('is-invalid');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
            }

            if (!isValid) {
                e.preventDefault();
                email.focus();
            }
        });
    },

    /**
     * Initialise les boutons d'affichage/masquage des mots de passe
     */
    initPasswordToggles: function() {
        document.querySelectorAll('.btn-outline-secondary').forEach(button => {
            if (button.id.includes('togglePassword')) {
                button.addEventListener('click', function() {
                    const targetId = this.id.replace('togglePassword', 'password').replace('Confirm', '_confirmation');
                    const passwordInput = document.getElementById(targetId);
                    
                    if (passwordInput) {
                        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                        passwordInput.setAttribute('type', type);
                        
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.classList.toggle('fa-eye');
                            icon.classList.toggle('fa-eye-slash');
                        }
                    }
                });
            }
        });
    },

    /**
     * Initialise le formatage automatique
     */
    initAutoFormatting: function() {
        // Formatage des noms (première lettre majuscule)
        document.querySelectorAll('#first_name, #last_name, #company_name').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value) {
                    this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
                }
            });
        });

        // Formatage des emails (minuscules)
        document.querySelectorAll('#email').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value) {
                    this.value = this.value.toLowerCase().trim();
                }
            });
        });

        // Formatage des téléphones
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                this.value = AuthValidator.formatPhoneNumber(this.value);
            });
        }
    },

    /**
     * Valide la correspondance des mots de passe
     */
    validatePasswordConfirmation: function(password, confirmation) {
        const confirmInput = document.getElementById('password_confirmation');
        if (!confirmInput) return;

        if (confirmation && password !== confirmation) {
            confirmInput.classList.add('is-invalid');
            const feedback = confirmInput.nextElementSibling;
            if (feedback && feedback.classList.contains('invalid-feedback')) {
                feedback.textContent = 'Les mots de passe ne correspondent pas.';
            }
        } else {
            confirmInput.classList.remove('is-invalid');
        }
    }
};

// Gestionnaire de sessions
const SessionManager = {
    /**
     * Vérifie si la session est sur le point d'expirer
     */
    checkSessionExpiry: function() {
        const expiryTime = localStorage.getItem('session_expiry');
        if (!expiryTime) return;

        const now = new Date().getTime();
        const timeLeft = expiryTime - now;

        // Avertir 5 minutes avant expiration
        if (timeLeft > 0 && timeLeft < 5 * 60 * 1000) {
            this.showSessionWarning(timeLeft);
        }
    },

    /**
     * Affiche un avertissement d'expiration de session
     */
    showSessionWarning: function(timeLeft) {
        const minutes = Math.floor(timeLeft / (60 * 1000));
        const seconds = Math.floor((timeLeft % (60 * 1000)) / 1000);

        const warningHtml = `
            <div class="alert alert-warning alert-dismissible fade show fixed-top m-3" role="alert">
                <i class="fas fa-clock me-2"></i>
                Votre session expirera dans ${minutes}:${seconds.toString().padStart(2, '0')}
                <button type="button" class="btn btn-sm btn-warning ms-2" onclick="SessionManager.extendSession()">
                    <i class="fas fa-redo me-1"></i>Prolonger
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        // Ajouter l'alerte si elle n'existe pas déjà
        if (!document.querySelector('.alert-warning.fixed-top')) {
            document.body.insertAdjacentHTML('afterbegin', warningHtml);
        }
    },

    /**
     * Prolonge la session via AJAX
     */
    extendSession: function() {
        fetch('/api/session/extend', {
            method: 'POST',
            headers: {
                'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour l'heure d'expiration
                const newExpiry = new Date().getTime() + (30 * 60 * 1000); // 30 minutes
                localStorage.setItem('session_expiry', newExpiry);
                
                // Supprimer l'alerte
                const alert = document.querySelector('.alert-warning.fixed-top');
                if (alert) alert.remove();
                
                // Afficher un message de succès
                showToast('success', 'Session prolongée', 'Votre session a été prolongée de 30 minutes.');
            }
        })
        .catch(error => {
            console.error('Erreur de prolongation de session:', error);
            showToast('error', 'Erreur', 'Impossible de prolonger la session.');
        });
    },

    /**
     * Démarre le minuteur de session
     */
    startSessionTimer: function() {
        // Définir l'expiration à 30 minutes
        const expiryTime = new Date().getTime() + (30 * 60 * 1000);
        localStorage.setItem('session_expiry', expiryTime);

        // Vérifier toutes les minutes
        setInterval(() => {
            this.checkSessionExpiry();
        }, 60 * 1000);
    }
};

// Fonction utilitaire pour afficher des toasts
function showToast(type, title, message, duration = 5000) {
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 position-fixed bottom-0 end-0 m-3" 
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}</strong><br>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', toastHtml);
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: duration });
    toast.show();

    // Supprimer le toast après fermeture
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

// Initialisation lorsque le DOM est chargé
document.addEventListener('DOMContentLoaded', function() {
    // Initialiser les formulaires d'authentification
    AuthFormHandler.init();

    // Vérifier si l'utilisateur est connecté pour démarrer le minuteur de session
    if (window.App && window.App.isAuthenticated) {
        SessionManager.startSessionTimer();
    }

    // Gérer les messages flash automatiquement
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Désactiver le re-soumission des formulaires
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    // Prévenir la navigation accidentelle
    let formChanged = false;
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('change', () => formChanged = true);
        form.addEventListener('input', () => formChanged = true);
    });

    window.addEventListener('beforeunload', function(e) {
        if (formChanged) {
            e.preventDefault();
            e.returnValue = 'Vous avez des modifications non enregistrées. Êtes-vous sûr de vouloir quitter ?';
        }
    });
});

// Export pour utilisation globale
window.AuthValidator = AuthValidator;
window.AuthFormHandler = AuthFormHandler;
window.SessionManager = SessionManager;
window.showToast = showToast;
