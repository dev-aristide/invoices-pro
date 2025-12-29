<?php
/**
 * Template principal de l'application
 * Ce fichier sert de layout de base pour toutes les pages
 */
?>
<!DOCTYPE html>
<html lang="<?php echo isset($_SESSION['locale']) ? $_SESSION['locale'] : 'fr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - InvoicePro' : 'InvoicePro'; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Additional CSS files -->
    <?php if (isset($additional_css)): ?>
        <?php foreach ($additional_css as $css): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($css); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ''; ?>">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --success-color: #4cc9f0;
            --warning-color: #f8961e;
            --danger-color: #f72585;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --sidebar-width: 250px;
            --topbar-height: 60px;
        }
        
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .content-wrapper {
            flex: 1;
        }
        
        /* Sidebar styles */
        .sidebar {
            width: var(--sidebar-width);
            min-height: calc(100vh - var(--topbar-height));
            position: fixed;
            top: var(--topbar-height);
            left: 0;
            z-index: 100;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            transition: all 0.3s;
        }
        
        .sidebar.collapsed {
            margin-left: calc(-1 * var(--sidebar-width));
        }
        
        /* Main content area */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            transition: all 0.3s;
            min-height: 100vh;
            background-color: #f5f7fb;
        }
        
        .main-content.expanded {
            margin-left: 0;
        }
        
        /* Top navigation bar */
        .topbar {
            height: var(--topbar-height);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            
            .sidebar.show {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .main-content.expanded {
                margin-left: 0;
            }
        }
        
        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }
        
        /* Print styles */
        @media print {
            .no-print {
                display: none !important;
            }
            
            .main-content {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="<?php echo isset($body_class) ? htmlspecialchars($body_class) : ''; ?>">
    
    <!-- Loading overlay -->
    <div id="loadingOverlay" class="loading-overlay">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <!-- Authenticated user layout -->
        <div class="main-wrapper">
            
            <!-- Top Navigation Bar -->
            <nav class="topbar navbar navbar-expand-lg navbar-light border-bottom">
                <div class="container-fluid">
                    <!-- Sidebar toggle button -->
                    <button class="btn btn-outline-secondary me-3" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- Brand/Logo -->
                    <a class="navbar-brand fw-bold text-primary" href="/dashboard">
                        <i class="fas fa-file-invoice-dollar me-2"></i>
                        InvoicePro
                    </a>
                    
                    <!-- Quick actions -->
                    <div class="d-flex align-items-center ms-auto">
                        <!-- Quick invoice button -->
                        <a href="/invoices/create" class="btn btn-primary btn-sm me-2">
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
                                    </span>
                                <?php endif; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                                <li><h6 class="dropdown-header">Notifications</h6></li>
                                <?php if (isset($notifications) && !empty($notifications)): ?>
                                    <?php foreach (array_slice($notifications, 0, 5) as $notification): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?php echo htmlspecialchars($notification['link']); ?>">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <small class="text-truncate"><?php echo htmlspecialchars($notification['message']); ?></small>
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
                        
                        <!-- User dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-light d-flex align-items-center" type="button" 
                                    id="userDropdown" data-bs-toggle="dropdown" 
                                    aria-expanded="false">
                                <div class="me-2 text-end d-none d-md-block">
                                    <div class="fw-bold"><?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                                </div>
                                <i class="fas fa-user-circle fa-2x"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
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
            
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-content px-3 py-4">
                    <!-- User profile in sidebar -->
                    <div class="user-profile text-center mb-4">
                        <div class="avatar mb-3">
                            <?php if (isset($_SESSION['user_avatar']) && $_SESSION['user_avatar']): ?>
                                <img src="<?php echo htmlspecialchars($_SESSION['user_avatar']); ?>" 
                                     alt="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" 
                                     class="rounded-circle" width="80" height="80">
                            <?php else: ?>
                                <div class="avatar-placeholder rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 80px; height: 80px; background-color: rgba(255,255,255,0.2);">
                                    <i class="fas fa-user fa-3x text-white"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h6 class="text-white mb-1"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
                        <small class="text-light"><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                    </div>
                    
                    <!-- Navigation menu -->
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'dashboard') ? 'active' : ''; ?>" 
                               href="/dashboard">
                                <i class="fas fa-home me-2"></i>
                                Tableau de bord
                            </a>
                        </li>
                        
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
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'clients') ? 'active' : ''; ?>" 
                               href="/clients">
                                <i class="fas fa-users me-2"></i>
                                Clients
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'products') ? 'active' : ''; ?>" 
                               href="/products">
                                <i class="fas fa-boxes me-2"></i>
                                Produits
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'payments') ? 'active' : ''; ?>" 
                               href="/payments">
                                <i class="fas fa-credit-card me-2"></i>
                                Paiements
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'reports') ? 'active' : ''; ?>" 
                               href="/reports">
                                <i class="fas fa-chart-bar me-2"></i>
                                Rapports
                            </a>
                        </li>
                        
                        <hr class="sidebar-divider my-3">
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo (isset($active_menu) && $active_menu == 'settings') ? 'active' : ''; ?>" 
                               href="/settings">
                                <i class="fas fa-cog me-2"></i>
                                Paramètres
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="/help" target="_blank">
                                <i class="fas fa-question-circle me-2"></i>
                                Aide & Support
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Sidebar footer -->
                    <div class="sidebar-footer mt-5 pt-3 border-top border-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-light opacity-75">
                                <i class="fas fa-code-branch me-1"></i>
                                v1.0.0
                            </small>
                            <button class="btn btn-sm btn-outline-light" onclick="toggleDarkMode()">
                                <i class="fas fa-moon"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <main class="main-content" id="mainContent">
                <div class="container-fluid py-4">
                    
                    <!-- Breadcrumb -->
                    <?php if (isset($breadcrumb) && !empty($breadcrumb)): ?>
                        <nav aria-label="breadcrumb" class="mb-4">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="/dashboard" class="text-decoration-none">
                                        <i class="fas fa-home"></i>
                                    </a>
                                </li>
                                <?php foreach ($breadcrumb as $item): ?>
                                    <li class="breadcrumb-item <?php echo isset($item['active']) && $item['active'] ? 'active' : ''; ?>">
                                        <?php if (isset($item['url']) && !empty($item['url'])): ?>
                                            <a href="<?php echo htmlspecialchars($item['url']); ?>" class="text-decoration-none">
                                                <?php echo htmlspecialchars($item['title']); ?>
                                            </a>
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($item['title']); ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ol>
                        </nav>
                    <?php endif; ?>
                    
                    <!-- Flash Messages -->
                    <?php if (isset($_SESSION['flash_messages'])): ?>
                        <?php foreach ($_SESSION['flash_messages'] as $type => $messages): ?>
                            <?php foreach ($messages as $message): ?>
                                <div class="alert alert-<?php echo $type == 'error' ? 'danger' : $type; ?> alert-dismissible fade show mb-4" role="alert">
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
                    
                    <!-- Main Content Area -->
                    <div class="content-area">
                        <?php 
                        // Le contenu spécifique à chaque page sera inséré ici
                        if (isset($content)) {
                            echo $content;
                        } else {
                            // Par défaut, charger le contenu depuis la variable $view_content
                            if (isset($view_content)) {
                                include $view_content;
                            }
                        }
                        ?>
                    </div>
                    
                </div><!-- .container-fluid -->
            </main>
            
        </div><!-- .main-wrapper -->
        
    <?php else: ?>
        <!-- Public layout (non-authenticated users) -->
        <div class="public-layout">
            
            <!-- Public Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container">
                    <a class="navbar-brand fw-bold text-primary" href="/">
                        <i class="fas fa-file-invoice-dollar me-2"></i>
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
                                   href="/">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/features">Fonctionnalités</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/pricing">Tarifs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/contact">Contact</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" 
                                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-globe me-1"></i> FR
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                                    <li><a class="dropdown-item" href="?lang=fr">Français</a></li>
                                    <li><a class="dropdown-item" href="?lang=en">English</a></li>
                                    <li><a class="dropdown-item" href="?lang=es">Español</a></li>
                                </ul>
                            </li>
                            <li class="nav-item ms-2">
                                <a href="/login" class="btn btn-outline-primary">Connexion</a>
                            </li>
                            <li class="nav-item ms-2">
                                <a href="/register" class="btn btn-primary">S'inscrire gratuitement</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            
            <!-- Public Content -->
            <main class="public-content">
                
                <!-- Flash Messages -->
                <?php if (isset($_SESSION['flash_messages'])): ?>
                    <div class="container mt-4">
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
                    </div>
                <?php endif; ?>
                
                <!-- Public Page Content -->
                <div class="public-page-content">
                    <?php 
                    // Le contenu spécifique à chaque page publique sera inséré ici
                    if (isset($content)) {
                        echo $content;
                    } else {
                        // Par défaut, charger le contenu depuis la variable $view_content
                        if (isset($view_content)) {
                            include $view_content;
                        }
                    }
                    ?>
                </div>
                
            </main>
            
        </div><!-- .public-layout -->
        
    <?php endif; ?>
    
    <!-- Footer -->
    <footer class="footer bg-dark text-white py-5 mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-file-invoice-dollar me-2"></i>
                        InvoicePro
                    </h5>
                    <p class="text-light opacity-75">
                        Solution de facturation moderne et intuitive pour les professionnels, 
                        entreprises et particuliers. Simplifiez votre gestion financière dès aujourd'hui.
                    </p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h6 class="fw-bold mb-3">Produit</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/features" class="text-light text-decoration-none opacity-75">Fonctionnalités</a></li>
                        <li class="mb-2"><a href="/pricing" class="text-light text-decoration-none opacity-75">Tarifs</a></li>
                        <li class="mb-2"><a href="/updates" class="text-light text-decoration-none opacity-75">Mises à jour</a></li>
                        <li><a href="/demo" class="text-light text-decoration-none opacity-75">Démo gratuite</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h6 class="fw-bold mb-3">Ressources</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/blog" class="text-light text-decoration-none opacity-75">Blog</a></li>
                        <li class="mb-2"><a href="/guides" class="text-light text-decoration-none opacity-75">Guides</a></li>
                        <li class="mb-2"><a href="/templates" class="text-light text-decoration-none opacity-75">Modèles</a></li>
                        <li><a href="/api" class="text-light text-decoration-none opacity-75">API</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h6 class="fw-bold mb-3">Entreprise</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="/about" class="text-light text-decoration-none opacity-75">À propos</a></li>
                        <li class="mb-2"><a href="/careers" class="text-light text-decoration-none opacity-75">Carrières</a></li>
                        <li class="mb-2"><a href="/contact" class="text-light text-decoration-none opacity-75">Contact</a></li>
                        <li><a href="/partners" class="text-light text-decoration-none opacity-75">Partenaires</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4">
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
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-light opacity-75">
                        Développé avec <i class="fas fa-heart text-danger"></i> en Côte d'Ivoire
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="/assets/js/app.js"></script>
    
    <!-- Additional JS files -->
    <?php if (isset($additional_js)): ?>
        <?php foreach ($additional_js as $js): ?>
            <script src="<?php echo htmlspecialchars($js); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Inline JavaScript -->
    <?php if (isset($inline_js)): ?>
        <script>
            <?php echo $inline_js; ?>
        </script>
    <?php endif; ?>
    
    <script>
        // Sidebar toggle functionality
        $(document).ready(function() {
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const sidebarToggle = $('#sidebarToggle');
            
            // Toggle sidebar on button click
            sidebarToggle.on('click', function() {
                sidebar.toggleClass('collapsed');
                mainContent.toggleClass('expanded');
                
                // Update icon
                const icon = sidebarToggle.find('i');
                if (sidebar.hasClass('collapsed')) {
                    icon.removeClass('fa-bars').addClass('fa-indent');
                } else {
                    icon.removeClass('fa-indent').addClass('fa-bars');
                }
                
                // Save preference in localStorage
                localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
            });
            
            // Load saved sidebar state
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                sidebar.addClass('collapsed');
                mainContent.addClass('expanded');
                sidebarToggle.find('i').removeClass('fa-bars').addClass('fa-indent');
            }
            
            // Auto-hide sidebar on mobile
            function handleResize() {
                if ($(window).width() < 768) {
                    sidebar.addClass('collapsed');
                    mainContent.addClass('expanded');
                    sidebarToggle.find('i').removeClass('fa-bars').addClass('fa-indent');
                }
            }
            
            // Handle window resize
            $(window).on('resize', handleResize);
            handleResize(); // Initial check
            
            // Loading overlay control
            window.showLoading = function() {
                $('#loadingOverlay').fadeIn();
            };
            
            window.hideLoading = function() {
                $('#loadingOverlay').fadeOut();
            };
            
            // AJAX global setup
            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    showLoading();
                },
                complete: function() {
                    hideLoading();
                }
            });
            
            // Toast notification function
            window.showToast = function(type, title, message, duration = 5000) {
                const toastId = 'toast-' + Date.now();
                const toastHtml = `
                    <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 position-fixed bottom-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <strong>${title}</strong><br>${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                `;
                
                $('body').append(toastHtml);
                const toastElement = document.getElementById(toastId);
                const toast = new bootstrap.Toast(toastElement, {
                    delay: duration
                });
                toast.show();
                
                // Remove toast after it's hidden
                toastElement.addEventListener('hidden.bs.toast', function() {
                    $(this).remove();
                });
            };
            
            // Confirm dialog function
            window.showConfirm = function(title, message, callback) {
                const modalHtml = `
                    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">${title}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>${message}</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    <button type="button" class="btn btn-danger" id="confirmButton">Confirmer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                $('body').append(modalHtml);
                const modalElement = document.getElementById('confirmModal');
                const modal = new bootstrap.Modal(modalElement);
                
                // Handle confirm button click
                $('#confirmButton').on('click', function() {
                    if (typeof callback === 'function') {
                        callback();
                    }
                    modal.hide();
                });
                
                // Clean up modal after hiding
                modalElement.addEventListener('hidden.bs.modal', function() {
                    $(this).remove();
                });
                
                modal.show();
            };
            
            // Dark mode toggle
            window.toggleDarkMode = function() {
                $('body').toggleClass('dark-mode');
                localStorage.setItem('darkMode', $('body').hasClass('dark-mode'));
            };
            
            // Load dark mode preference
            if (localStorage.getItem('darkMode') === 'true') {
                $('body').addClass('dark-mode');
            }
            
            // Format currency helper
            window.formatCurrency = function(amount, currency = 'XOF') {
                return new Intl.NumberFormat('fr-FR', {
                    style: 'currency',
                    currency: currency,
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(amount);
            };
            
            // Format date helper
            window.formatDate = function(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('fr-FR', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            };
        });
    </script>
    
    <!-- Google Analytics (example) -->
    <?php if (isset($_ENV['GA_TRACKING_ID']) && $_ENV['GA_TRACKING_ID']): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $_ENV['GA_TRACKING_ID']; ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo $_ENV['GA_TRACKING_ID']; ?>');
    </script>
    <?php endif; ?>
    
</body>
</html>
