<?php
/**
 * Composant pour afficher les messages flash
 * Affiche les messages de succès, erreur, avertissement et info
 */
?>

<?php if (isset($_SESSION['flash_messages'])): ?>
    <div class="flash-messages-container">
        <?php foreach ($_SESSION['flash_messages'] as $type => $messages): ?>
            <?php foreach ($messages as $message): ?>
                <div class="alert alert-<?php echo $type == 'error' ? 'danger' : $type; ?> alert-dismissible fade show mb-3 animate__animated animate__fadeIn" role="alert">
                    <div class="d-flex align-items-center">
                        <!-- Icône selon le type -->
                        <div class="alert-icon me-3">
                            <?php if ($type == 'success'): ?>
                                <div class="alert-icon-circle bg-success">
                                    <i class="fas fa-check-circle fa-lg"></i>
                                </div>
                            <?php elseif ($type == 'error'): ?>
                                <div class="alert-icon-circle bg-danger">
                                    <i class="fas fa-exclamation-circle fa-lg"></i>
                                </div>
                            <?php elseif ($type == 'warning'): ?>
                                <div class="alert-icon-circle bg-warning">
                                    <i class="fas fa-exclamation-triangle fa-lg"></i>
                                </div>
                            <?php elseif ($type == 'info'): ?>
                                <div class="alert-icon-circle bg-info">
                                    <i class="fas fa-info-circle fa-lg"></i>
                                </div>
                            <?php else: ?>
                                <div class="alert-icon-circle bg-secondary">
                                    <i class="fas fa-bell fa-lg"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Message -->
                        <div class="flex-grow-1">
                            <h6 class="alert-heading mb-1">
                                <?php 
                                $titles = [
                                    'success' => 'Succès',
                                    'error' => 'Erreur',
                                    'warning' => 'Attention',
                                    'info' => 'Information'
                                ];
                                echo $titles[$type] ?? 'Notification';
                                ?>
                            </h6>
                            <p class="mb-0"><?php echo htmlspecialchars($message); ?></p>
                        </div>
                        
                        <!-- Bouton de fermeture -->
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                    </div>
                    
                    <!-- Barre de progression pour auto-fermeture -->
                    <div class="alert-progress">
                        <div class="progress">
                            <div class="progress-bar bg-<?php echo $type == 'error' ? 'danger' : $type; ?>" 
                                 role="progressbar" 
                                 style="width: 100%" 
                                 aria-valuenow="100" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Toast version pour les notifications importantes -->
                <?php if ($type == 'success' || $type == 'error'): ?>
                    <div class="toast-container position-fixed bottom-0 end-0 p-3">
                        <div id="flashToast-<?php echo uniqid(); ?>" 
                             class="toast align-items-center text-bg-<?php echo $type == 'error' ? 'danger' : $type; ?> border-0" 
                             role="alert" aria-live="assertive" aria-atomic="true">
                            <div class="d-flex">
                                <div class="toast-body">
                                    <i class="fas fa-<?php echo $type == 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                                    <?php echo htmlspecialchars($message); ?>
                                </div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                    
                    <script>
                        $(document).ready(function() {
                            const toastElement = document.getElementById('flashToast-<?php echo uniqid(); ?>');
                            const toast = new bootstrap.Toast(toastElement, {
                                delay: 5000,
                                animation: true
                            });
                            toast.show();
                        });
                    </script>
                <?php endif; ?>
                
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
    
    <script>
        $(document).ready(function() {
            // Auto-fermeture des alertes après 5 secondes
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Animation de la barre de progression
            $('.alert').each(function() {
                const $progressBar = $(this).find('.progress-bar');
                let width = 100;
                const interval = setInterval(function() {
                    width -= 1;
                    $progressBar.css('width', width + '%');
                    if (width <= 0) {
                        clearInterval(interval);
                    }
                }, 50); // Diminue de 1% toutes les 50ms = 5 secondes
            });
            
            // Effet sonore pour les notifications importantes
            <?php if (isset($_SESSION['flash_messages']['error'])): ?>
                // Jouer un son d'erreur
                const errorSound = new Audio('/assets/sounds/error.mp3');
                errorSound.volume = 0.3;
                errorSound.play().catch(e => console.log("Audio play failed:", e));
            <?php elseif (isset($_SESSION['flash_messages']['success'])): ?>
                // Jouer un son de succès
                const successSound = new Audio('/assets/sounds/success.mp3');
                successSound.volume = 0.3;
                successSound.play().catch(e => console.log("Audio play failed:", e));
            <?php endif; ?>
        });
    </script>
    
    <style>
        .flash-messages-container {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        }
        
        .alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-left: 4px solid;
            animation-duration: 0.5s;
        }
        
        .alert-success {
            border-left-color: #28a745;
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }
        
        .alert-danger {
            border-left-color: #dc3545;
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }
        
        .alert-warning {
            border-left-color: #ffc107;
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
        }
        
        .alert-info {
            border-left-color: #17a2b8;
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
        }
        
        .alert-icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .alert-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            border-radius: 0 0 12px 12px;
            overflow: hidden;
        }
        
        .alert-progress .progress {
            height: 3px;
            border-radius: 0;
        }
        
        .alert-progress .progress-bar {
            transition: width 0.05s linear;
        }
        
        /* Animation d'entrée */
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .slide-in-right {
            animation: slideInRight 0.3s ease-out;
        }
        
        .slide-in-left {
            animation: slideInLeft 0.3s ease-out;
        }
        
        /* Pour les mobiles */
        @media (max-width: 768px) {
            .flash-messages-container {
                top: 60px;
                left: 10px;
                right: 10px;
                max-width: none;
            }
            
            .alert {
                font-size: 0.9rem;
            }
            
            .alert-icon-circle {
                width: 32px;
                height: 32px;
            }
        }
        
        /* Mode sombre */
        .dark-mode .alert-success {
            background: linear-gradient(135deg, #1e4620 0%, #2d5e2f 100%);
            color: #d4edda;
        }
        
        .dark-mode .alert-danger {
            background: linear-gradient(135deg, #4a1c1c 0%, #5e2a2a 100%);
            color: #f8d7da;
        }
        
        .dark-mode .alert-warning {
            background: linear-gradient(135deg, #4a3c00 0%, #5e4d00 100%);
            color: #fff3cd;
        }
        
        .dark-mode .alert-info {
            background: linear-gradient(135deg, #0c3c42 0%, #1a4d5a 100%);
            color: #d1ecf1;
        }
    </style>
    
    <?php 
    // Nettoyer les messages flash après affichage
    unset($_SESSION['flash_messages']);
    ?>
<?php endif; ?>

<?php
// Fonction helper pour ajouter des messages flash depuis n'importe où
if (!function_exists('add_flash_message')) {
    function add_flash_message($type, $message) {
        if (!isset($_SESSION['flash_messages'])) {
            $_SESSION['flash_messages'] = [];
        }
        
        if (!isset($_SESSION['flash_messages'][$type])) {
            $_SESSION['flash_messages'][$type] = [];
        }
        
        $_SESSION['flash_messages'][$type][] = $message;
    }
}

// Fonction pour afficher un toast JavaScript sans rechargement de page
if (!function_exists('show_toast_js')) {
    function show_toast_js($type, $title, $message) {
        $js = "
        <script>
        $(document).ready(function() {
            showFlashToast('$type', '$title', `$message`);
        });
        
        function showFlashToast(type, title, message) {
            const toastId = 'toast-' + Date.now();
            const toastHtml = `
                <div id=\"\${toastId}\" class=\"toast align-items-center text-bg-\${type} border-0\" role=\"alert\" aria-live=\"assertive\" aria-atomic=\"true\">
                    <div class=\"d-flex\">
                        <div class=\"toast-body\">
                            <strong>\${title}</strong><br>
                            \${message}
                        </div>
                        <button type=\"button\" class=\"btn-close btn-close-white me-2 m-auto\" data-bs-dismiss=\"toast\" aria-label=\"Close\"></button>
                    </div>
                </div>
            `;
            
            // Créer un conteneur si nécessaire
            let container = $('.toast-container.position-fixed.bottom-0.end-0');
            if (container.length === 0) {
                container = $('<div class=\"toast-container position-fixed bottom-0 end-0 p-3\"></div>');
                $('body').append(container);
            }
            
            container.append(toastHtml);
            
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, {
                delay: 5000
            });
            
            toast.show();
            
            // Nettoyer après fermeture
            toastElement.addEventListener('hidden.bs.toast', function() {
                $(this).remove();
            });
        }
        </script>
        ";
        
        return $js;
    }
}
?>
