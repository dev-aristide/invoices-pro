<?php
/**
 * Barre latérale principale de l'application
 * Inclut la navigation, le profil utilisateur et les raccourcis
 */
?>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar">
    <div class="sidebar-wrapper">
        <!-- Logo et nom de l'application -->
        <div class="sidebar-header">
            <a href="/dashboard" class="sidebar-logo d-flex align-items-center text-decoration-none">
                <div class="logo-icon me-2">
                    <i class="fas fa-file-invoice-dollar fa-2x"></i>
                </div>
                <div class="logo-text">
                    <span class="logo-primary">Invoice</span><span class="logo-secondary">Pro</span>
                    <small class="version-badge">v1.0</small>
                </div>
            </a>
            
            <!-- Bouton de réduction de la sidebar -->
            <button class="sidebar-toggle btn btn-sm btn-outline-light" id="sidebarCollapse">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>
        
        <!-- Profil utilisateur -->
        <div class="sidebar-user">
            <div class="user-avatar">
                <?php if (isset($_SESSION['user_avatar']) && !empty($_SESSION['user_avatar'])): ?>
                    <img src="<?php echo htmlspecialchars($_SESSION['user_avatar']); ?>" 
                         alt="<?php echo htmlspecialchars($_SESSION['user_name']); ?>"
                         class="rounded-circle">
                <?php else: ?>
                    <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center">
                        <i class="fas fa-user"></i>
                    </div>
                <?php endif; ?>
                
                <!-- Indicateur de statut en ligne -->
                <span class="user-status online"></span>
            </div>
            
            <div class="user-info">
                <h6 class="user-name mb-0"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
                <small class="user-email text-muted"><?php echo htmlspecialchars($_SESSION['user_email']); ?></small>
                
                <!-- Plan/Abonnement de l'utilisateur -->
                <div class="user-plan mt-2">
                    <span class="badge bg-primary">
                        <?php echo isset($_SESSION['user_plan']) ? htmlspecialchars($_SESSION['user_plan']) : 'Gratuit'; ?>
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Recherche rapide -->
        <div class="sidebar-search mb-3">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" 
                       class="form-control border-0 bg-light" 
                       id="sidebarSearch" 
                       placeholder="Rechercher..."
                       data-bs-toggle="tooltip" 
                       data-bs-placement="right" 
                       title="Rechercher des factures, clients, produits...">
            </div>
        </div>
        
        <!-- Navigation principale -->
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <!-- Tableau de bord -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'dashboard') ? 'active' : ''; ?>" 
                       href="/dashboard">
                        <i class="nav-icon fas fa-home"></i>
                        <span class="nav-text">Tableau de bord</span>
                        <?php if (isset($dashboard_notifications) && $dashboard_notifications > 0): ?>
                            <span class="nav-badge badge bg-danger rounded-pill"><?php echo $dashboard_notifications; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <!-- Section Facturation -->
                <li class="nav-section">
                    <span class="nav-section-title">FACTURATION</span>
                </li>
                
                <!-- Factures -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'invoices') ? 'active' : ''; ?>" 
                       href="/invoices">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <span class="nav-text">Factures</span>
                        <?php if (isset($overdue_invoices_count) && $overdue_invoices_count > 0): ?>
                            <span class="nav-badge badge bg-danger rounded-pill"><?php echo $overdue_invoices_count; ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <!-- Sous-menu des factures -->
                    <ul class="nav-submenu">
                        <li>
                            <a href="/invoices/create" class="submenu-link">
                                <i class="fas fa-plus-circle"></i> Créer
                            </a>
                        </li>
                        <li>
                            <a href="/invoices?status=draft" class="submenu-link">
                                <i class="fas fa-edit"></i> Brouillons
                            </a>
                        </li>
                        <li>
                            <a href="/invoices?status=overdue" class="submenu-link">
                                <i class="fas fa-exclamation-circle"></i> En retard
                            </a>
                        </li>
                        <li>
                            <a href="/invoices?status=paid" class="submenu-link">
                                <i class="fas fa-check-circle"></i> Payées
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- Devis/Estimations -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'estimates') ? 'active' : ''; ?>" 
                       href="/estimates">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <span class="nav-text">Devis</span>
                    </a>
                </li>
                
                <!-- Avoirs -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'credits') ? 'active' : ''; ?>" 
                       href="/credits">
                        <i class="nav-icon fas fa-exchange-alt"></i>
                        <span class="nav-text">Avoirs</span>
                    </a>
                </li>
                
                <!-- Section Gestion -->
                <li class="nav-section">
                    <span class="nav-section-title">GESTION</span>
                </li>
                
                <!-- Clients -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'clients') ? 'active' : ''; ?>" 
                       href="/clients">
                        <i class="nav-icon fas fa-users"></i>
                        <span class="nav-text">Clients</span>
                        <?php if (isset($new_clients_count) && $new_clients_count > 0): ?>
                            <span class="nav-badge badge bg-success rounded-pill">+<?php echo $new_clients_count; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <!-- Produits/Services -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'products') ? 'active' : ''; ?>" 
                       href="/products">
                        <i class="nav-icon fas fa-boxes"></i>
                        <span class="nav-text">Produits</span>
                    </a>
                </li>
                
                <!-- Paiements -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'payments') ? 'active' : ''; ?>" 
                       href="/payments">
                        <i class="nav-icon fas fa-credit-card"></i>
                        <span class="nav-text">Paiements</span>
                    </a>
                </li>
                
                <!-- Section Analyse -->
                <li class="nav-section">
                    <span class="nav-section-title">ANALYSE</span>
                </li>
                
                <!-- Rapports -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'reports') ? 'active' : ''; ?>" 
                       href="/reports">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <span class="nav-text">Rapports</span>
                    </a>
                </li>
                
                <!-- Statistiques -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'statistics') ? 'active' : ''; ?>" 
                       href="/statistics">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <span class="nav-text">Statistiques</span>
                    </a>
                </li>
                
                <!-- Section Système -->
                <li class="nav-section">
                    <span class="nav-section-title">SYSTÈME</span>
                </li>
                
                <!-- Paramètres -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($active_menu == 'settings') ? 'active' : ''; ?>" 
                       href="/settings">
                        <i class="nav-icon fas fa-cog"></i>
                        <span class="nav-text">Paramètres</span>
                    </a>
                    
                    <!-- Sous-menu des paramètres -->
                    <ul class="nav-submenu">
                        <li>
                            <a href="/settings/profile" class="submenu-link">
                                <i class="fas fa-user"></i> Profil
                            </a>
                        </li>
                        <li>
                            <a href="/settings/company" class="submenu-link">
                                <i class="fas fa-building"></i> Entreprise
                            </a>
                        </li>
                        <li>
                            <a href="/settings/taxes" class="submenu-link">
                                <i class="fas fa-percentage"></i> Taxes
                            </a>
                        </li>
                        <li>
                            <a href="/settings/payment-methods" class="submenu-link">
                                <i class="fas fa-credit-card"></i> Paiements
                            </a>
                        </li>
                    </ul>
                </li>
                
                <!-- Aide & Support -->
                <li class="nav-item">
                    <a class="nav-link" href="/help" target="_blank">
                        <i class="nav-icon fas fa-question-circle"></i>
                        <span class="nav-text">Aide & Support</span>
                    </a>
                </li>
                
                <!-- Déconnexion -->
                <li class="nav-item logout-item">
                    <a class="nav-link text-danger" href="/logout" onclick="return confirm('Êtes-vous sûr de vouloir vous déconnecter ?');">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <span class="nav-text">Déconnexion</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Raccourcis rapides -->
        <div class="sidebar-quick-actions">
            <h6 class="quick-actions-title">Raccourcis</h6>
            <div class="row g-2">
                <div class="col-6">
                    <a href="/invoices/create" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-plus me-1"></i> Facture
                    </a>
                </div>
                <div class="col-6">
                    <a href="/clients/create" class="btn btn-success btn-sm w-100">
                        <i class="fas fa-user-plus me-1"></i> Client
                    </a>
                </div>
                <div class="col-6">
                    <a href="/products/create" class="btn btn-info btn-sm w-100">
                        <i class="fas fa-box me-1"></i> Produit
                    </a>
                </div>
                <div class="col-6">
                    <a href="/reports" class="btn btn-warning btn-sm w-100">
                        <i class="fas fa-chart-pie me-1"></i> Rapport
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Pied de sidebar -->
        <div class="sidebar-footer">
            <div class="footer-content">
                <!-- Thème clair/sombre -->
                <div class="theme-switcher mb-3">
                    <button class="btn btn-sm btn-outline-light w-100" onclick="toggleDarkMode()">
                        <i class="fas fa-moon me-2"></i>
                        <span>Mode sombre</span>
                    </button>
                </div>
                
                <!-- Statut du serveur -->
                <div class="server-status mb-2">
                    <small class="text-muted">
                        <i class="fas fa-server me-1"></i>
                        <span class="status-indicator online"></span>
                        Serveur: <span class="fw-bold">En ligne</span>
                    </small>
                </div>
                
                <!-- Version et copyright -->
                <div class="version-info">
                    <small class="text-muted">
                        InvoicePro v1.0 &copy; <?php echo date('Y'); ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</aside>

<!-- Overlay pour mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<style>
    /* Variables CSS pour la sidebar */
    :root {
        --sidebar-width: 260px;
        --sidebar-collapsed-width: 70px;
        --sidebar-bg: linear-gradient(180deg, #2c3e50 0%, #1a2530 100%);
        --sidebar-text: #ecf0f1;
        --sidebar-hover: #34495e;
        --sidebar-active: #3498db;
        --sidebar-border: #34495e;
        --sidebar-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        --transition-speed: 0.3s;
    }
    
    /* Sidebar principale */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--sidebar-bg);
        color: var(--sidebar-text);
        transition: all var(--transition-speed) ease;
        z-index: 1000;
        box-shadow: var(--sidebar-shadow);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    
    /* Sidebar réduite */
    .sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }
    
    .sidebar.collapsed .sidebar-header .logo-text,
    .sidebar.collapsed .user-info,
    .sidebar.collapsed .nav-text,
    .sidebar.collapsed .nav-badge,
    .sidebar.collapsed .nav-section-title,
    .sidebar.collapsed .sidebar-search,
    .sidebar.collapsed .nav-submenu,
    .sidebar.collapsed .sidebar-quick-actions,
    .sidebar.collapsed .quick-actions-title,
    .sidebar.collapsed .sidebar-footer span,
    .sidebar.collapsed .sidebar-footer small {
        display: none;
    }
    
    .sidebar.collapsed .sidebar-toggle i {
        transform: rotate(180deg);
    }
    
    .sidebar.collapsed .sidebar-user {
        justify-content: center;
        padding: 1rem 0;
    }
    
    .sidebar.collapsed .nav-item {
        position: relative;
    }
    
    .sidebar.collapsed .nav-submenu {
        position: absolute;
        left: 100%;
        top: 0;
        min-width: 200px;
        background: var(--sidebar-bg);
        border-radius: 0 8px 8px 0;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
        display: none;
        z-index: 1001;
    }
    
    .sidebar.collapsed .nav-item:hover .nav-submenu {
        display: block;
    }
    
    /* En-tête de la sidebar */
    .sidebar-header {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid var(--sidebar-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .sidebar-logo {
        color: var(--sidebar-text);
        text-decoration: none;
    }
    
    .logo-icon {
        color: #3498db;
        background: rgba(255, 255, 255, 0.1);
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .logo-text {
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 1px;
    }
    
    .logo-primary {
        color: #fff;
    }
    
    .logo-secondary {
        color: #3498db;
    }
    
    .version-badge {
        font-size: 0.6rem;
        background: #e74c3c;
        color: white;
        padding: 2px 6px;
        border-radius: 10px;
        margin-left: 5px;
        vertical-align: super;
    }
    
    .sidebar-toggle {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--sidebar-text);
        padding: 5px 10px;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .sidebar-toggle:hover {
        background: rgba(255, 255, 255, 0.2);
    }
    
    /* Section utilisateur */
    .sidebar-user {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid var(--sidebar-border);
        display: flex;
        align-items: center;
    }
    
    .user-avatar {
        position: relative;
        margin-right: 15px;
    }
    
    .user-avatar img,
    .avatar-placeholder {
        width: 50px;
        height: 50px;
        object-fit: cover;
    }
    
    .avatar-placeholder {
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #bdc3c7;
    }
    
    .user-status {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid var(--sidebar-bg);
    }
    
    .user-status.online {
        background: #2ecc71;
    }
    
    .user-info {
        flex: 1;
    }
    
    .user-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .user-email {
        font-size: 0.85rem;
        opacity: 0.8;
    }
    
    .user-plan .badge {
        font-size: 0.7rem;
        padding: 3px 8px;
    }
    
    /* Recherche */
    .sidebar-search {
        padding: 0 1rem;
    }
    
    .sidebar-search .input-group {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }
    
    .sidebar-search .input-group-text {
        background: transparent;
        border: none;
        color: #bdc3c7;
    }
    
    .sidebar-search .form-control {
        background: transparent;
        border: none;
        color: var(--sidebar-text);
        padding: 0.5rem 0;
    }
    
    .sidebar-search .form-control::placeholder {
        color: #bdc3c7;
    }
    
    .sidebar-search .form-control:focus {
        box-shadow: none;
        outline: none;
    }
    
    /* Navigation */
    .sidebar-nav {
        flex: 1;
        padding: 1rem 0;
        overflow-y: auto;
    }
    
    .sidebar-nav::-webkit-scrollbar {
        width: 5px;
    }
    
    .sidebar-nav::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.1);
    }
    
    .sidebar-nav::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }
    
    .nav-section {
        padding: 0.5rem 1rem;
        margin-top: 1rem;
    }
    
    .nav-section-title {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #95a5a6;
        font-weight: 600;
    }
    
    .nav-item {
        margin-bottom: 2px;
    }
    
    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.75rem 1rem;
        color: var(--sidebar-text);
        text-decoration: none;
        transition: all 0.3s;
        position: relative;
    }
    
    .nav-link:hover {
        background: var(--sidebar-hover);
        color: white;
        padding-left: 1.25rem;
    }
    
    .nav-link.active {
        background: var(--sidebar-active);
        color: white;
        box-shadow: inset 3px 0 0 rgba(255, 255, 255, 0.8);
    }
    
    .nav-icon {
        width: 20px;
        text-align: center;
        margin-right: 15px;
        font-size: 1.1rem;
    }
    
    .nav-text {
        flex: 1;
        font-weight: 500;
    }
    
    .nav-badge {
        font-size: 0.7rem;
        padding: 2px 6px;
    }
    
    /* Sous-menu */
    .nav-submenu {
        padding-left: 2.5rem;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 0 0 8px 8px;
        overflow: hidden;
        max-height: 0;
        transition: max-height 0.3s ease-out;
    }
    
    .nav-item:hover .nav-submenu,
    .nav-item.active .nav-submenu {
        max-height: 200px;
    }
    
    .submenu-link {
        display: block;
        padding: 0.5rem 1rem;
        color: #bdc3c7;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s;
    }
    
    .submenu-link:hover {
        color: white;
        background: rgba(255, 255, 255, 0.05);
    }
    
    /* Raccourcis rapides */
    .sidebar-quick-actions {
        padding: 1rem;
        border-top: 1px solid var(--sidebar-border);
    }
    
    .quick-actions-title {
        font-size: 0.8rem;
        text-transform: uppercase;
        color: #95a5a6;
        margin-bottom: 0.75rem;
        font-weight: 600;
    }
    
    .sidebar-quick-actions .btn {
        font-size: 0.8rem;
        padding: 0.375rem 0.5rem;
    }
    
    /* Pied de sidebar */
    .sidebar-footer {
        border-top: 1px solid var(--sidebar-border);
        padding: 1rem;
        background: rgba(0, 0, 0, 0.1);
    }
    
    .theme-switcher .btn {
        font-size: 0.85rem;
        padding: 0.375rem 0.75rem;
    }
    
    .server-status .status-indicator {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 5px;
    }
    
    .status-indicator.online {
        background: #2ecc71;
        box-shadow: 0 0 5px #2ecc71;
    }
    
    /* Overlay pour mobile */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
            width: var(--sidebar-width);
        }
        
        .sidebar.show {
            transform: translateX(0);
        }
        
        .sidebar-overlay.show {
            display: block;
        }
    }
    
    /* Animation pour les badges de notification */
    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
        }
    }
    
    .nav-badge.bg-danger {
        animation: pulse 2s infinite;
    }
</style>

<script>
    $(document).ready(function() {
        const sidebar = $('#sidebar');
        const sidebarToggle = $('#sidebarCollapse');
        const sidebarOverlay = $('#sidebarOverlay');
        const mainContent = $('.main-content');
        
        // Vérifier l'état sauvegardé
        const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (sidebarCollapsed) {
            sidebar.addClass('collapsed');
            mainContent.addClass('sidebar-collapsed');
        }
        
        // Basculer la sidebar
        sidebarToggle.on('click', function() {
            sidebar.toggleClass('collapsed');
            mainContent.toggleClass('sidebar-collapsed');
            
            // Sauvegarder l'état
            localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
            
            // Changer l'icône
            const icon = $(this).find('i');
            if (sidebar.hasClass('collapsed')) {
                icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
            } else {
                icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
            }
            
            // Déclencher un événement personnalisé
            $(document).trigger('sidebar:toggle', [sidebar.hasClass('collapsed')]);
        });
        
        // Gestion responsive
        function handleResponsive() {
            if ($(window).width() < 992) {
                // Sur mobile, cacher la sidebar par défaut
                sidebar.removeClass('collapsed');
                sidebar.addClass('show');
                sidebarOverlay.addClass('show');
            } else {
                // Sur desktop, restaurer l'état sauvegardé
                sidebar.removeClass('show');
                sidebarOverlay.removeClass('show');
                if (sidebarCollapsed) {
                    sidebar.addClass('collapsed');
                }
            }
        }
        
        // Initialiser et écouter le redimensionnement
        handleResponsive();
        $(window).on('resize', handleResponsive);
        
        // Fermer la sidebar mobile en cliquant sur l'overlay
        sidebarOverlay.on('click', function() {
            sidebar.removeClass('show');
            $(this).removeClass('show');
        });
        
        // Recherche dans la sidebar
        $('#sidebarSearch').on('input', function() {
            const searchTerm = $(this).val().toLowerCase();
            
            if (searchTerm.length > 0) {
                $('.nav-item').each(function() {
                    const $item = $(this);
                    const text = $item.find('.nav-text').text().toLowerCase();
                    
                    if (text.includes(searchTerm)) {
                        $item.show();
                        $item.addClass('search-highlight');
                    } else {
                        $item.hide();
                        $item.removeClass('search-highlight');
                    }
                });
            } else {
                $('.nav-item').show().removeClass('search-highlight');
            }
        });
        
        // Ajouter un effet de hover aux items
        $('.nav-link').on('mouseenter', function() {
            $(this).addClass('hover');
        }).on('mouseleave', function() {
            $(this).removeClass('hover');
        });
        
        // Gérer les sous-menus sur mobile
        if ($(window).width() < 992) {
            $('.nav-item.has-submenu > .nav-link').on('click', function(e) {
                e.preventDefault();
                $(this).parent().toggleClass('open');
                $(this).next('.nav-submenu').slideToggle();
            });
        }
        
        // Mettre à jour l'heure dans le footer
        function updateServerStatus() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('fr-FR', {
                hour: '2-digit',
                minute: '2-digit'
            });
            
            $('.server-status small').html(`
                <i class="fas fa-server me-1"></i>
                <span class="status-indicator online"></span>
                Dernière synchro: <span class="fw-bold">${timeString}</span>
            `);
        }
        
        // Mettre à jour toutes les 30 secondes
        updateServerStatus();
        setInterval(updateServerStatus, 30000);
        
        // Animation pour les nouveaux badges
        $('.nav-badge').each(function() {
            if ($(this).text().includes('+')) {
                $(this).css({
                    'animation': 'pulse 1.5s infinite',
                    'font-weight': 'bold'
                });
            }
        });
        
        // Fonction pour basculer le mode sombre
        window.toggleDarkMode = function() {
            $('body').toggleClass('dark-mode');
            localStorage.setItem('darkMode', $('body').hasClass('dark-mode'));
            
            // Changer l'icône du bouton
            const button = $('.theme-switcher .btn i');
            if ($('body').hasClass('dark-mode')) {
                button.removeClass('fa-moon').addClass('fa-sun');
                $('.theme-switcher .btn span').text('Mode clair');
            } else {
                button.removeClass('fa-sun').addClass('fa-moon');
                $('.theme-switcher .btn span').text('Mode sombre');
            }
        };
        
        // Initialiser le mode sombre
        if (localStorage.getItem('darkMode') === 'true') {
            $('body').addClass('dark-mode');
            $('.theme-switcher .btn i').removeClass('fa-moon').addClass('fa-sun');
            $('.theme-switcher .btn span').text('Mode clair');
        }
        
        // Exposer la sidebar au scope global
        window.InvoiceProSidebar = {
            toggle: function() {
                sidebarToggle.trigger('click');
            },
            show: function() {
                sidebar.addClass('show');
                sidebarOverlay.addClass('show');
            },
            hide: function() {
                sidebar.removeClass('show');
                sidebarOverlay.removeClass('show');
            },
            isCollapsed: function() {
                return sidebar.hasClass('collapsed');
            }
        };
    });
</script>
