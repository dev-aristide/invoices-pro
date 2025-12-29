<?php
/**
 * Pied de page principal de l'application
 * Inclut les scripts JavaScript et ferme les balises HTML
 */
?>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Fin du contenu principal pour utilisateur connecté -->
                        </div><!-- .container-fluid -->
                    </main><!-- main -->
                    
                    <!-- Confirmation Modal -->
                    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="confirmModalLabel">Confirmation</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p id="confirmMessage">Êtes-vous sûr de vouloir effectuer cette action ?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    <button type="button" class="btn btn-danger" id="confirmAction">Confirmer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Invoice Modal -->
                    <div class="modal fade" id="quickInvoiceModal" tabindex="-1" aria-labelledby="quickInvoiceModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="quickInvoiceModalLabel">Créer une facture rapide</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Formulaire sera chargé dynamiquement -->
                                    <div id="quickInvoiceForm"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notification Toast Template -->
                    <div id="toastTemplate" class="toast" role="alert" aria-live="assertive" aria-atomic="true" style="display: none;">
                        <div class="toast-header">
                            <strong class="me-auto" id="toastTitle">Notification</strong>
                            <small class="text-muted" id="toastTime">just now</small>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body" id="toastMessage">
                            Message de notification
                        </div>
                    </div>
                    
                </div><!-- .row -->
            </div><!-- .container-fluid -->
        <?php else: ?>
            <!-- Fin du contenu pour utilisateur non connecté -->
            </main>
        <?php endif; ?>
        
        <!-- Footer -->
        <footer class="footer mt-auto py-4 bg-dark text-white">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h5 class="fw-bold mb-3">
                            <img src="/assets/images/logo.png" alt="InvoicePro" height="30" class="me-2">
                            InvoicePro
                        </h5>
                        <p class="text-light opacity-75 mb-0">
                            Solution de facturation moderne et intuitive pour professionnels et particuliers.
                            Simplifiez votre gestion financière dès aujourd'hui.
                        </p>
                    </div>
                    
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h6 class="fw-bold mb-3">Produit</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="/features" class="text-light text-decoration-none opacity-75">Fonctionnalités</a></li>
                            <li class="mb-2"><a href="/pricing" class="text-light text-decoration-none opacity-75">Tarifs</a></li>
                            <li class="mb-2"><a href="/updates" class="text-light text-decoration-none opacity-75">Mises à jour</a></li>
                            <li><a href="/demo" class="text-light text-decoration-none opacity-75">Démo gratuite</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h6 class="fw-bold mb-3">Ressources</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="/blog" class="text-light text-decoration-none opacity-75">Blog</a></li>
                            <li class="mb-2"><a href="/guides" class="text-light text-decoration-none opacity-75">Guides</a></li>
                            <li class="mb-2"><a href="/api" class="text-light text-decoration-none opacity-75">API</a></li>
                            <li><a href="/status" class="text-light text-decoration-none opacity-75">État du service</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-md-2 mb-4 mb-md-0">
                        <h6 class="fw-bold mb-3">Entreprise</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="/about" class="text-light text-decoration-none opacity-75">À propos</a></li>
                            <li class="mb-2"><a href="/careers" class="text-light text-decoration-none opacity-75">Carrières</a></li>
                            <li class="mb-2"><a href="/contact" class="text-light text-decoration-none opacity-75">Contact</a></li>
                            <li><a href="/partners" class="text-light text-decoration-none opacity-75">Partenaires</a></li>
                        </ul>
                    </div>
                    
                    <div class="col-md-2">
                        <h6 class="fw-bold mb-3">Légal</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="/privacy" class="text-light text-decoration-none opacity-75">Confidentialité</a></li>
                            <li class="mb-2"><a href="/terms" class="text-light text-decoration-none opacity-75">Conditions</a></li>
                            <li class="mb-2"><a href="/cookies" class="text-light text-decoration-none opacity-75">Cookies</a></li>
                            <li><a href="/gdpr" class="text-light text-decoration-none opacity-75">RGPD</a></li>
                        </ul>
                    </div>
                </div>
                
                <hr class="my-4 opacity-25">
                
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-0 text-light opacity-75">
                            &copy; <?php echo date('Y'); ?> InvoicePro. Tous droits réservés.
                        </p>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="d-flex justify-content-md-end">
                            <a href="https://facebook.com" class="text-light me-3 opacity-75" target="_blank">
                                <i class="fab fa-facebook fa-lg"></i>
                            </a>
                            <a href="https://twitter.com" class="text-light me-3 opacity-75" target="_blank">
                                <i class="fab fa-twitter fa-lg"></i>
                            </a>
                            <a href="https://linkedin.com" class="text-light me-3 opacity-75" target="_blank">
                                <i class="fab fa-linkedin fa-lg"></i>
                            </a>
                            <a href="https://github.com" class="text-light opacity-75" target="_blank">
                                <i class="fab fa-github fa-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        
        <!-- Back to Top Button -->
        <button type="button" class="btn btn-primary btn-floating btn-lg" id="btn-back-to-top">
            <i class="fas fa-arrow-up"></i>
        </button>
        
        <!-- jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        
        <!-- Bootstrap 5 JS Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- Datatables JS -->
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
        
        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        
        <!-- Flatpickr JS -->
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://npmcdn.com/flatpickr/dist/l10n/fr.js"></script>
        
        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
        <!-- Input Mask -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.8/jquery.inputmask.min.js"></script>
        
        <!-- Currency Formatter -->
        <script src="https://cdn.jsdelivr.net/npm/currency-formatter@1.5.4/currencyFormatter.min.js"></script>
        
        <!-- PDF.js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
        
        <!-- QRCode.js -->
        <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
        
        <!-- Custom JavaScript -->
        <script src="/assets/js/app.js"></script>
        
        <!-- Page-specific JavaScript -->
        <?php if (isset($page_js)): ?>
            <?php foreach ($page_js as $js_file): ?>
                <script src="<?php echo htmlspecialchars($js_file); ?>"></script>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <!-- Inline JavaScript -->
        <?php if (isset($inline_js)): ?>
            <script>
                <?php echo $inline_js; ?>
            </script>
        <?php endif; ?>
        
        <!-- Google Analytics (exemple) -->
        <?php if (isset($_ENV['GA_TRACKING_ID']) && !empty($_ENV['GA_TRACKING_ID'])): ?>
            <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $_ENV['GA_TRACKING_ID']; ?>"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', '<?php echo $_ENV['GA_TRACKING_ID']; ?>');
            </script>
        <?php endif; ?>
        
        <!-- Hotjar (exemple) -->
        <?php if (isset($_ENV['HOTJAR_ID']) && !empty($_ENV['HOTJAR_ID'])): ?>
            <script>
                (function(h,o,t,j,a,r){
                    h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
                    h._hjSettings={hjid:<?php echo $_ENV['HOTJAR_ID']; ?>,hjsv:6};
                    a=o.getElementsByTagName('head')[0];
                    r=o.createElement('script');r.async=1;
                    r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
                    a.appendChild(r);
                })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
            </script>
        <?php endif; ?>
        
        <!-- Session Expiry Warning -->
        <script>
            // Avertissement d'expiration de session
            let sessionWarningTimer;
            let sessionExpiryTimer;
            const SESSION_WARNING_TIME = 5 * 60 * 1000; // 5 minutes avant expiration
            const SESSION_EXPIRY_TIME = 30 * 60 * 1000; // 30 minutes (temps de session)
            
            function startSessionTimers() {
                // Déclencher l'avertissement 5 minutes avant expiration
                sessionWarningTimer = setTimeout(showSessionWarning, SESSION_WARNING_TIME);
                
                // Déclencher l'expiration complète après 30 minutes
                sessionExpiryTimer = setTimeout(expireSession, SESSION_EXPIRY_TIME);
            }
            
            function resetSessionTimers() {
                clearTimeout(sessionWarningTimer);
                clearTimeout(sessionExpiryTimer);
                startSessionTimers();
            }
            
            function showSessionWarning() {
                // Créer un modal d'avertissement
                const warningModal = `
                    <div class="modal fade" id="sessionWarningModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">Session sur le point d'expirer</h5>
                                </div>
                                <div class="modal-body">
                                    <p>Votre session expirera dans 5 minutes. Souhaitez-vous la prolonger ?</p>
                                    <div class="text-center">
                                        <div class="spinner-border text-warning" role="status">
                                            <span class="visually-hidden">Chargement...</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" onclick="logout()">Déconnexion</button>
                                    <button type="button" class="btn btn-primary" onclick="extendSession()">Rester connecté</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                $('body').append(warningModal);
                $('#sessionWarningModal').modal('show');
            }
            
            function extendSession() {
                $.ajax({
                    url: '/api/extend-session',
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#sessionWarningModal').modal('hide');
                        resetSessionTimers();
                        showToast('success', 'Session prolongée', 'Votre session a été prolongée avec succès.');
                    },
                    error: function() {
                        showToast('error', 'Erreur', 'Impossible de prolonger la session. Veuillez vous reconnecter.');
                    }
                });
            }
            
            function expireSession() {
                window.location.href = '/logout?expired=true';
            }
            
            function logout() {
                window.location.href = '/logout';
            }
            
            // Redémarrer les timers sur interaction utilisateur
            $(document).on('mousemove keydown click scroll', function() {
                if (window.App.isAuthenticated) {
                    resetSessionTimers();
                }
            });
            
            // Démarrer les timers si l'utilisateur est connecté
            if (window.App.isAuthenticated) {
                startSessionTimers();
            }
        </script>
        
        <!-- Service Worker pour PWA -->
        <?php if (isset($_ENV['ENABLE_PWA']) && $_ENV['ENABLE_PWA'] == 'true'): ?>
            <script>
                if ('serviceWorker' in navigator) {
                    window.addEventListener('load', function() {
                        navigator.serviceWorker.register('/service-worker.js').then(function(registration) {
                            console.log('ServiceWorker registration successful with scope: ', registration.scope);
                        }, function(err) {
                            console.log('ServiceWorker registration failed: ', err);
                        });
                    });
                }
            </script>
        <?php endif; ?>
        
        <!-- Dark Mode Toggle -->
        <script>
            // Vérifier le thème préféré de l'utilisateur
            const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
            const currentTheme = localStorage.getItem('theme');
            
            if (currentTheme === 'dark' || (!currentTheme && prefersDarkScheme.matches)) {
                document.body.classList.add('dark-mode');
            }
            
            // Fonction pour basculer le mode sombre
            function toggleDarkMode() {
                if (document.body.classList.contains('dark-mode')) {
                    document.body.classList.remove('dark-mode');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.body.classList.add('dark-mode');
                    localStorage.setItem('theme', 'dark');
                }
            }
        </script>
        
        <!-- Back to Top Button Script -->
        <script>
            // Back to top button
            let backToTopButton = document.getElementById("btn-back-to-top");
            
            // When the user scrolls down 20px from the top of the document, show the button
            window.onscroll = function () {
                scrollFunction();
            };
            
            function scrollFunction() {
                if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                    backToTopButton.style.display = "block";
                } else {
                    backToTopButton.style.display = "none";
                }
            }
            
            // When the user clicks on the button, scroll to the top of the document
            backToTopButton.addEventListener("click", function() {
                document.body.scrollTop = 0;
                document.documentElement.scrollTop = 0;
            });
            
            // Position du bouton
            backToTopButton.style.position = "fixed";
            backToTopButton.style.bottom = "20px";
            backToTopButton.style.right = "20px";
            backToTopButton.style.display = "none";
            backToTopButton.style.zIndex = "99";
        </script>
        
        <!-- Initialisation globale -->
        <script>
            $(document).ready(function() {
                // Initialiser les tooltips Bootstrap
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
                
                // Initialiser les popovers Bootstrap
                var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
                var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                    return new bootstrap.Popover(popoverTriggerEl);
                });
                
                // Initialiser Select2 pour les dropdowns
                $('.select2').select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Sélectionnez...',
                    allowClear: true
                });
                
                // Initialiser Flatpickr pour les dates
                $('.datepicker').flatpickr({
                    dateFormat: "Y-m-d",
                    locale: "fr",
                    minDate: "today",
                    allowInput: true
                });
                
                // Initialiser les input masks
                $('.phone-mask').inputmask('(999) 999-9999');
                $('.currency-mask').inputmask('currency', {
                    prefix: '',
                    rightAlign: false,
                    digits: 0,
                    groupSeparator: ' ',
                    radixPoint: ',',
                    placeholder: '0'
                });
                
                // Gestion des formulaires AJAX
                $(document).on('submit', '.ajax-form', function(e) {
                    e.preventDefault();
                    const form = $(this);
                    const submitBtn = form.find('button[type="submit"]');
                    const originalText = submitBtn.html();
                    
                    // Afficher le loader
                    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Envoi en cours...');
                    
                    // Envoyer la requête AJAX
                    $.ajax({
                        url: form.attr('action'),
                        method: form.attr('method'),
                        data: form.serialize(),
                        headers: {
                            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else if (response.success) {
                                showToast('success', 'Succès', response.message || 'Opération réussie');
                                if (response.reload) {
                                    setTimeout(() => location.reload(), 1500);
                                }
                            }
                        },
                        error: function(xhr) {
                            const errors = xhr.responseJSON?.errors;
                            if (errors) {
                                $.each(errors, function(key, value) {
                                    const input = form.find('[name="' + key + '"]');
                                    const feedback = input.next('.invalid-feedback');
                                    input.addClass('is-invalid');
                                    if (feedback.length) {
                                        feedback.text(value[0]);
                                    }
                                });
                            }
                            showToast('error', 'Erreur', xhr.responseJSON?.message || 'Une erreur est survenue');
                        },
                        complete: function() {
                            submitBtn.prop('disabled', false).html(originalText);
                        }
                    });
                });
                
                // Fonction pour afficher les toasts
                window.showToast = function(type, title, message) {
                    const toastContainer = $('.toast-container');
                    const toastTemplate = $('#toastTemplate').clone().removeAttr('id');
                    
                    // Configurer le toast
                    toastTemplate.find('#toastTitle').text(title);
                    toastTemplate.find('#toastMessage').text(message);
                    toastTemplate.find('#toastTime').text('À l\'instant');
                    
                    // Ajouter la classe appropriée
                    toastTemplate.addClass('border-' + (type === 'error' ? 'danger' : type));
                    
                    // Ajouter le toast au conteneur
                    toastContainer.append(toastTemplate);
                    
                    // Afficher le toast
                    const toast = new bootstrap.Toast(toastTemplate[0]);
                    toast.show();
                    
                    // Supprimer le toast après fermeture
                    toastTemplate.on('hidden.bs.toast', function() {
                        $(this).remove();
                    });
                };
                
                // Gestion de la confirmation modale
                window.showConfirm = function(message, callback) {
                    $('#confirmMessage').text(message);
                    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
                    
                    // Configurer l'action de confirmation
                    $('#confirmAction').off('click').on('click', function() {
                        if (typeof callback === 'function') {
                            callback();
                        }
                        modal.hide();
                    });
                    
                    modal.show();
                };
                
                // Internationalisation des dates
                function formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('fr-FR', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                }
                
                // Internationalisation des montants
                function formatCurrency(amount, currency = 'XOF') {
                    return new Intl.NumberFormat('fr-FR', {
                        style: 'currency',
                        currency: currency,
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(amount);
                }
                
                // Exposer les fonctions au scope global
                window.formatDate = formatDate;
                window.formatCurrency = formatCurrency;
                
                // Gestion du loader global
                window.showLoader = function() {
                    $('#global-loader').fadeIn();
                };
                
                window.hideLoader = function() {
                    $('#global-loader').fadeOut();
                };
                
                // Intercepter les clics sur les liens avec confirmation
                $(document).on('click', 'a[data-confirm]', function(e) {
                    const message = $(this).data('confirm');
                    if (!confirm(message)) {
                        e.preventDefault();
                    }
                });
            });
        </script>
    </body>
</html>
