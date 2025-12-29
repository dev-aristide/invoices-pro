<?php
/**
 * En-tête principale de l'application
 * Inclut les balises HTML, CSS, JavaScript et la navigation
 */
?>
<!DOCTYPE html>
<html lang="<?php echo isset($_SESSION['locale']) ? $_SESSION['locale'] : 'fr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="InvoicePro - Application de facturation moderne et intuitive">
    <meta name="author" content="InvoicePro">
    
    <title><?php 
        if (isset($page_title)) {
            echo htmlspecialchars($page_title) . ' - InvoicePro';
        } else {
            echo 'InvoicePro - Facturation Professionnelle';
        }
    ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/images/favicon.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Datatables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Page-specific CSS -->
    <?php if (isset($page_css)): ?>
        <?php foreach ($page_css as $css_file): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($css_file); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- CSRF Token pour AJAX -->
    <meta name="csrf-token" content="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
    
    <!-- Script d'initialisation JavaScript -->
    <script>
        // Variables globales accessibles depuis JavaScript
        window.App = {
            baseUrl: '<?php echo rtrim(isset($_ENV['APP_URL']) ? $_ENV['APP_URL'] : '', '/'); ?>',
            userId: <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>,
            userEmail: '<?php echo isset($_SESSION['user_email']) ? addslashes($_SESSION['user_email']) : ''; ?>',
            userName: '<?php echo isset($_SESSION['user_name']) ? addslashes($_SESSION['user_name']) : ''; ?>',
            userCurrency: 'XOF',
            defaultTaxRate: <?php echo isset($_ENV['DEFAULT_TAX_RATE']) ? floatval($_ENV['DEFAULT_TAX_RATE']) : 18.0; ?>,
            locale: '<?php echo isset($_SESSION['locale']) ? $_SESSION['locale'] : 'fr'; ?>',
            timezone: '<?php echo isset($_ENV['APP_TIMEZONE']) ? $_ENV['APP_TIMEZONE'] : 'Africa/Abidjan'; ?>',
            isAuthenticated: <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>
        };
        
        // Messages flash traduits
        window.Translations = {
            confirmDelete: 'Êtes-vous sûr de vouloir supprimer cet élément ?',
            loading: 'Chargement...',
            error: 'Une erreur est survenue',
            success: 'Opération réussie',
            requiredField: 'Ce champ est obligatoire',
            invalidEmail: 'Adresse email invalide',
            invalidNumber: 'Valeur numérique invalide'
        };
    </script>
</head>
<body class="<?php echo isset($body_class) ? htmlspecialchars($body_class) : 'bg-light'; ?>">
    
    <!-- Loading Spinner -->
    <div id="global-loader" class="loader-overlay" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>
    
    <!-- Notification Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-relative">
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <!-- Les toasts seront injectés ici par JavaScript -->
        </div>
    </div>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <!-- Layout pour utilisateur connecté -->
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                    <div class="position-sticky pt-3">
                        <!-- Logo -->
                        <div class="sidebar-logo text-center mb-4">
                            <a href="/dashboard" class="d-flex align-items-center justify-content-center text-decoration-none">
                                <img src="/assets/images/logo.png" alt="InvoicePro Logo" height="40" class="me-2">
                                <span class="fs-4 fw-bold text-white">InvoicePro</span>
                            </a>
                        </div>
                        
                        <!-- User Info -->
                        <div class="user-info text-center mb-4">
                            <div class="user-avatar mb-2">
                                <?php if (isset($_SESSION['user_avatar']) && $_SESSION['user_avatar']): ?>
                                    <img src="<?php echo htmlspecialchars($_SESSION['user_avatar']); ?>" 
                                         alt="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" 
                                         class="rounded-circle" width="60" height="60">
                                <?php else: ?>
                                    <div class="avatar-placeholder rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 60px; height: 60px; background-color: rgba(255,255,255,0.2);">
                                        <i class="fas fa-user fa-2x text-white"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="user-details">
                                <h6 class="text-white mb-1"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
                                <small class="text-light"><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                            </div>
                        </div>
                        
                        <!-- Menu principal -->
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'dashboard') ? 'active' : ''; ?>" 
                                   href="/dashboard">
                                    <i class="fas fa-home me-2"></i>
                                    Tableau de bord
                                </a>
                            </li>
                            
                            <!-- Factures -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'invoices') ? 'active' : ''; ?>" 
                                   href="/invoices">
                                    <i class="fas fa-file-invoice me-2"></i>
                                    Factures
                                    <?php if (isset($overdue_invoices_count) && $overdue_invoices_count > 0): ?>
                                        <span class="badge bg-danger float-end"><?php echo $overdue_invoices_count; ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            
                            <!-- Clients -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'clients') ? 'active' : ''; ?>" 
                                   href="/clients">
                                    <i class="fas fa-users me-2"></i>
                                    Clients
                                </a>
                            </li>
                            
                            <!-- Produits -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'products') ? 'active' : ''; ?>" 
                                   href="/products">
                                    <i class="fas fa-boxes me-2"></i>
                                    Produits
                                </a>
                            </li>
                            
                            <!-- Paiements -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'payments') ? 'active' : ''; ?>" 
                                   href="/payments">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Paiements
                                </a>
                            </li>
                            
                            <!-- Rapports -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'reports') ? 'active' : ''; ?>" 
                                   href="/reports">
                                    <i class="fas fa-chart-bar me-2"></i>
                                    Rapports
                                </a>
                            </li>
                            
                            <hr class="sidebar-divider">
                            
                            <!-- Paramètres -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'settings') ? 'active' : ''; ?>" 
                                   href="/settings">
                                    <i class="fas fa-cog me-2"></i>
                                    Paramètres
                                </a>
                            </li>
                            
                            <!-- Aide -->
                            <li class="nav-item">
                                <a class="nav-link" href="/help" target="_blank">
                                    <i class="fas fa-question-circle me-2"></i>
                                    Aide
                                </a>
                            </li>
                            
                            <!-- Déconnexion -->
                            <li class="nav-item mt-4">
                                <a class="nav-link text-danger" href="/logout" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Déconnexion
                                </a>
                            </li>
                        </ul>
                        
                        <!-- Version -->
                        <div class="sidebar-footer mt-5 pt-3 border-top border-light">
                            <small class="text-light opacity-75">
                                <i class="fas fa-code-branch me-1"></i>
                                Version 1.0.0
                            </small>
                        </div>
                    </div>
                </nav>
                
                <!-- Main Content -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <!-- Top Navigation Bar -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
                        <div class="container-fluid">
                            <!-- Toggle Sidebar Button -->
                            <button class="btn btn-outline-secondary me-3 d-md-none" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#sidebar" 
                                    aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
                                <i class="fas fa-bars"></i>
                            </button>
                            
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="/dashboard" class="text-decoration-none">
                                            <i class="fas fa-home"></i>
                                        </a>
                                    </li>
                                    <?php if (isset($breadcrumb)): ?>
                                        <?php foreach ($breadcrumb as $item): ?>
                                            <li class="breadcrumb-item <?php echo $item['active'] ? 'active' : ''; ?>">
                                                <?php if ($item['active']): ?>
                                                    <?php echo htmlspecialchars($item['title']); ?>
                                                <?php else: ?>
                                                    <a href="<?php echo htmlspecialchars($item['url']); ?>" class="text-decoration-none">
                                                        <?php echo htmlspecialchars($item['title']); ?>
                                                    </a>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </ol>
                            </nav>
                            
                            <!-- Actions rapides -->
                            <div class="d-flex align-items-center">
                                <!-- Créer une facture -->
                                <a href="/invoices/create" class="btn btn-primary me-2">
                                    <i class="fas fa-plus-circle me-1"></i>
                                    Nouvelle facture
                                </a>
                                
                                <!-- Notifications -->
                                <div class="dropdown me-3">
                                    <button class="btn btn-light position-relative" type="button" 
                                            id="notificationDropdown" data-bs-toggle="dropdown" 
                                            aria-expanded="false">
                                        <i class="fas fa-bell"></i>
                                        <?php if (isset($unread_notifications) && $unread_notifications > 0): ?>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                <?php echo $unread_notifications; ?>
                                                <span class="visually-hidden">Notifications non lues</span>
                                            </span>
                                        <?php endif; ?>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                                        <li><h6 class="dropdown-header">Notifications</h6></li>
                                        <?php if (isset($notifications) && !empty($notifications)): ?>
                                            <?php foreach ($notifications as $notification): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?php echo htmlspecialchars($notification['link']); ?>">
                                                        <div class="d-flex w-100 justify-content-between">
                                                            <small><?php echo htmlspecialchars($notification['message']); ?></small>
                                                            <small class="text-muted"><?php echo $notification['time']; ?></small>
                                                        </div>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li><span class="dropdown-item text-muted">Aucune notification</span></li>
                                        <?php endif; ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-center" href="/notifications">Voir toutes</a></li>
                                    </ul>
                                </div>
                                
                                <!-- User Dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-light d-flex align-items-center" type="button" 
                                            id="userDropdown" data-bs-toggle="dropdown" 
                                            aria-expanded="false">
                                        <span class="me-2 d-none d-md-inline"><?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?></span>
                                        <i class="fas fa-user-circle fa-lg"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                        <li>
                                            <a class="dropdown-item" href="/settings/profile">
                                                <i class="fas fa-user me-2"></i>Mon profil
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="/settings/company">
                                                <i class="fas fa-building me-2"></i>Mon entreprise
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="/help">
                                                <i class="fas fa-question-circle me-2"></i>Aide
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="/logout" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Page Content -->
                    <div class="container-fluid py-4">
                        <!-- Messages Flash -->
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
                        
                        <!-- Page Header -->
                        <?php if (isset($page_title) || isset($page_subtitle)): ?>
                            <div class="page-header mb-4">
                                <?php if (isset($page_title)): ?>
                                    <h1 class="h2 fw-bold mb-2"><?php echo htmlspecialchars($page_title); ?></h1>
                                <?php endif; ?>
                                <?php if (isset($page_subtitle)): ?>
                                    <p class="text-muted mb-0"><?php echo htmlspecialchars($page_subtitle); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Page Actions -->
                        <?php if (isset($page_actions) && !empty($page_actions)): ?>
                            <div class="page-actions mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <?php if (isset($page_actions['left'])): ?>
                                        <div><?php echo $page_actions['left']; ?></div>
                                    <?php endif; ?>
                                    <?php if (isset($page_actions['right'])): ?>
                                        <div><?php echo $page_actions['right']; ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
    <?php else: ?>
        <!-- Layout pour utilisateur non connecté -->
        <div class="public-layout">
            <!-- Navigation publique -->
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
                <div class="container">
                    <a class="navbar-brand fw-bold" href="/">
                        <img src="/assets/images/logo.png" alt="InvoicePro" height="30" class="me-2">
                        InvoicePro
                    </a>
                    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#navbarPublic" aria-controls="navbarPublic" 
                            aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    <div class="collapse navbar-collapse" id="navbarPublic">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>" 
                                   href="/">
                                    <i class="fas fa-home me-1"></i>Accueil
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/features">
                                    <i class="fas fa-star me-1"></i>Fonctionnalités
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/pricing">
                                    <i class="fas fa-tag me-1"></i>Tarifs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/contact">
                                    <i class="fas fa-envelope me-1"></i>Contact
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" 
                                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-globe me-1"></i>FR
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                                    <li><a class="dropdown-item" href="?lang=fr">Français</a></li>
                                    <li><a class="dropdown-item" href="?lang=en">English</a></li>
                                </ul>
                            </li>
                            <li class="nav-item ms-2">
                                <a href="/login" class="btn btn-outline-light">
                                    <i class="fas fa-sign-in-alt me-1"></i>Connexion
                                </a>
                            </li>
                            <li class="nav-item ms-2">
                                <a href="/register" class="btn btn-light text-primary">
                                    <i class="fas fa-user-plus me-1"></i>S'inscrire
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            
            <!-- Contenu public -->
            <main class="public-content">
                <!-- Messages Flash -->
                <?php if (isset($_SESSION['flash_messages'])): ?>
                    <?php foreach ($_SESSION['flash_messages'] as $type => $messages): ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="container mt-4">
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
                            </div>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <?php unset($_SESSION['flash_messages']); ?>
                <?php endif; ?>
    <?php endif; ?>
