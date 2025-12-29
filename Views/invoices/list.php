<?php
/**
 * Vue de liste des factures
 * Variables attendues:
 * - $invoices: array des factures
 * - $pagination: array des informations de pagination
 * - $status_counts: array des compteurs par statut
 * - $total_amounts: array des totaux par statut
 * - $filters: array des filtres actuels
 */
$page_title = "Factures";
$active_menu = "invoices";
$breadcrumb = [
    ['title' => 'Factures', 'active' => true]
];

// Statuts disponibles
$statuses = [
    'all' => 'Toutes',
    'draft' => 'Brouillons',
    'sent' => 'Envoyées',
    'paid' => 'Payées',
    'overdue' => 'En retard',
    'cancelled' => 'Annulées'
];

// Classes pour les badges de statut
$status_classes = [
    'draft' => 'bg-secondary',
    'sent' => 'bg-info',
    'paid' => 'bg-success',
    'overdue' => 'bg-danger',
    'cancelled' => 'bg-warning'
];

// Labels pour les statuts
$status_labels = [
    'draft' => 'Brouillon',
    'sent' => 'Envoyée',
    'paid' => 'Payée',
    'overdue' => 'En retard',
    'cancelled' => 'Annulée'
];
?>
<!-- Styles spécifiques à la liste -->
<style>
    .invoice-list-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .invoice-list-table td {
        vertical-align: middle;
    }
    
    .invoice-actions-dropdown .dropdown-menu {
        min-width: 200px;
    }
    
    .status-filter {
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .status-filter:hover {
        transform: translateY(-2px);
    }
    
    .status-filter.active {
        border-color: #4361ee !important;
        background-color: rgba(67, 97, 238, 0.1);
    }
    
    .invoice-number {
        font-family: monospace;
        font-weight: 600;
        color: #4361ee;
    }
    
    .total-amount {
        font-weight: 600;
        color: #2d3748;
    }
    
    .overdue-badge {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }
    
    .quick-actions .btn {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
</style>

<div class="row mb-4">
    <!-- Cartes de statistiques -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                            Total des factures
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            <?php echo number_format($status_counts['all'] ?? 0, 0, ',', ' '); ?>
                        </div>
                        <div class="mt-2 mb-0 text-muted">
                            <span class="text-success mr-2">
                                <i class="fas fa-arrow-up"></i> 
                                <?php echo isset($status_counts['month_growth']) ? abs($status_counts['month_growth']) . '%' : '0%'; ?>
                            </span>
                            <span class="text-nowrap">Depuis le mois dernier</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-invoice fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">
                            Montant payé
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            <?php echo number_format($total_amounts['paid'] ?? 0, 0, ',', ' '); ?> FCFA
                        </div>
                        <div class="mt-2 mb-0 text-muted">
                            <span class="text-success mr-2">
                                <i class="fas fa-arrow-up"></i> 
                                <?php echo isset($total_amounts['paid_growth']) ? abs($total_amounts['paid_growth']) . '%' : '0%'; ?>
                            </span>
                            <span class="text-nowrap">Depuis le mois dernier</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                            En attente
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            <?php echo number_format($total_amounts['pending'] ?? 0, 0, ',', ' '); ?> FCFA
                        </div>
                        <div class="mt-2 mb-0 text-muted">
                            <span class="<?php echo ($total_amounts['pending_growth'] ?? 0) > 0 ? 'text-danger' : 'text-success'; ?> mr-2">
                                <i class="fas fa-arrow-<?php echo ($total_amounts['pending_growth'] ?? 0) > 0 ? 'up' : 'down'; ?>"></i> 
                                <?php echo isset($total_amounts['pending_growth']) ? abs($total_amounts['pending_growth']) . '%' : '0%'; ?>
                            </span>
                            <span class="text-nowrap">Depuis le mois dernier</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                            En retard
                        </div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 fw-bold text-gray-800">
                                    <?php echo number_format($status_counts['overdue'] ?? 0, 0, ',', ' '); ?>
                                </div>
                            </div>
                            <div class="col">
                                <div class="progress progress-sm mr-2">
                                    <?php 
                                    $overdue_percentage = $status_counts['all'] > 0 ? 
                                        (($status_counts['overdue'] ?? 0) / $status_counts['all']) * 100 : 0;
                                    ?>
                                    <div class="progress-bar bg-danger" role="progressbar" 
                                         style="width: <?php echo $overdue_percentage; ?>%">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2 mb-0 text-muted">
                            <span class="text-danger mr-2">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <?php echo number_format($total_amounts['overdue'] ?? 0, 0, ',', ' '); ?> FCFA
                            </span>
                            <span class="text-nowrap">Total en retard</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2"></i>Liste des factures
                    </h5>
                    
                    <div class="d-flex">
                        <!-- Filtres rapides -->
                        <div class="btn-group me-3" role="group">
                            <?php foreach ($statuses as $status_key => $status_label): ?>
                                <a href="/invoices?status=<?php echo $status_key; ?>" 
                                   class="btn btn-outline-secondary btn-sm status-filter <?php echo ($filters['status'] ?? 'all') == $status_key ? 'active' : ''; ?>">
                                    <?php echo $status_label; ?>
                                    <?php if ($status_key != 'all'): ?>
                                        <span class="badge <?php echo $status_classes[$status_key] ?? 'bg-secondary'; ?> ms-1">
                                            <?php echo $status_counts[$status_key] ?? 0; ?>
                                        </span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Bouton d'action -->
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" 
                                    id="actionDropdown" data-bs-toggle="dropdown" 
                                    aria-expanded="false">
                                <i class="fas fa-plus-circle me-1"></i>Nouvelle facture
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionDropdown">
                                <li>
                                    <a class="dropdown-item" href="/invoices/create">
                                        <i class="fas fa-file-invoice me-2"></i>Créer une facture
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/invoices/create?type=estimate">
                                        <i class="fas fa-file-alt me-2"></i>Créer un devis
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/invoices/create?type=recurring">
                                        <i class="fas fa-redo me-2"></i>Créer une facture récurrente
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="/clients/create">
                                        <i class="fas fa-user-plus me-2"></i>Ajouter un client
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/products/create">
                                        <i class="fas fa-box-open me-2"></i>Ajouter un produit
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Barre de filtres avancés -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <form id="filterForm" method="GET" action="/invoices" class="row g-2">
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="search" 
                                       placeholder="Rechercher..." value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
                            </div>
                            <div class="col-md-2">
                                <input type="date" class="form-control form-control-sm" name="date_from" 
                                       value="<?php echo htmlspecialchars($filters['date_from'] ?? ''); ?>" 
                                       placeholder="Du...">
                            </div>
                            <div class="col-md-2">
                                <input type="date" class="form-control form-control-sm" name="date_to" 
                                       value="<?php echo htmlspecialchars($filters['date_to'] ?? ''); ?>" 
                                       placeholder="Au...">
                            </div>
                            <div class="col-md-2">
                                <select class="form-select form-select-sm" name="client_id">
                                    <option value="">Tous les clients</option>
                                    <?php if (isset($clients) && !empty($clients)): ?>
                                        <?php foreach ($clients as $client): ?>
                                            <option value="<?php echo $client['id']; ?>" 
                                                    <?php echo ($filters['client_id'] ?? '') == $client['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($client['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select form-select-sm" name="type">
                                    <option value="">Tous les types</option>
                                    <option value="invoice" <?php echo ($filters['type'] ?? '') == 'invoice' ? 'selected' : ''; ?>>Facture</option>
                                    <option value="estimate" <?php echo ($filters['type'] ?? '') == 'estimate' ? 'selected' : ''; ?>>Devis</option>
                                    <option value="proforma" <?php echo ($filters['type'] ?? '') == 'proforma' ? 'selected' : ''; ?>>Proforma</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-filter"></i>
                                </button>
                            </div>
                            <div class="col-md-1">
                                <a href="/invoices" class="btn btn-outline-secondary btn-sm w-100">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <?php if (!empty($invoices)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover invoice-list-table mb-0">
                            <thead>
                                <tr>
                                    <th width="120">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                        </div>
                                        Numéro
                                    </th>
                                    <th width="200">Client</th>
                                    <th width="100">Date</th>
                                    <th width="100">Échéance</th>
                                    <th width="120">Montant</th>
                                    <th width="120">Statut</th>
                                    <th width="100">Type</th>
                                    <th width="150" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($invoices as $invoice): ?>
                                    <?php
                                    // Calculer si la facture est en retard
                                    $is_overdue = $invoice['status'] == 'sent' && 
                                                 $invoice['due_date'] && 
                                                 strtotime($invoice['due_date']) < time() && 
                                                 $invoice['balance_due'] > 0;
                                    
                                    // Déterminer la classe pour la ligne
                                    $row_class = '';
                                    if ($is_overdue) {
                                        $row_class = 'table-danger';
                                    } elseif ($invoice['status'] == 'draft') {
                                        $row_class = 'table-light';
                                    } elseif ($invoice['status'] == 'paid') {
                                        $row_class = 'table-success';
                                    }
                                    ?>
                                    <tr class="<?php echo $row_class; ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="form-check me-2">
                                                    <input class="form-check-input invoice-checkbox" 
                                                           type="checkbox" value="<?php echo $invoice['id']; ?>">
                                                </div>
                                                <div>
                                                    <a href="/invoices/<?php echo $invoice['id']; ?>" 
                                                       class="invoice-number text-decoration-none">
                                                        <?php echo htmlspecialchars($invoice['invoice_number']); ?>
                                                    </a>
                                                    <?php if ($invoice['reference']): ?>
                                                        <small class="d-block text-muted">
                                                            <?php echo htmlspecialchars($invoice['reference']); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-medium"><?php echo htmlspecialchars($invoice['client_name'] ?? 'N/A'); ?></div>
                                            <?php if ($invoice['client_email']): ?>
                                                <small class="text-muted"><?php echo htmlspecialchars($invoice['client_email']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?>
                                            <small class="d-block text-muted">
                                                <?php echo date('H:i', strtotime($invoice['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <?php if ($invoice['due_date']): ?>
                                                <div class="<?php echo $is_overdue ? 'text-danger fw-bold' : ''; ?>">
                                                    <?php echo date('d/m/Y', strtotime($invoice['due_date'])); ?>
                                                </div>
                                                <?php if ($is_overdue): ?>
                                                    <small class="text-danger">
                                                        <?php 
                                                        $days_overdue = floor((time() - strtotime($invoice['due_date'])) / (60 * 60 * 24));
                                                        echo $days_overdue . ' jour' . ($days_overdue > 1 ? 's' : '');
                                                        ?>
                                                    </small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="total-amount">
                                                <?php echo number_format($invoice['total'], 0, ',', ' '); ?> FCFA
                                            </div>
                                            <div class="small">
                                                <?php if ($invoice['balance_due'] > 0): ?>
                                                    <span class="text-warning">
                                                        <?php echo number_format($invoice['balance_due'], 0, ',', ' '); ?> dû
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-success">Payée</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $status_classes[$invoice['status']] ?? 'bg-secondary'; ?>">
                                                <?php echo $status_labels[$invoice['status']] ?? 'Inconnu'; ?>
                                                <?php if ($is_overdue): ?>
                                                    <span class="overdue-badge">!</span>
                                                <?php endif; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <?php 
                                                echo match($invoice['type'] ?? 'invoice') {
                                                    'invoice' => 'Facture',
                                                    'estimate' => 'Devis',
                                                    'proforma' => 'Proforma',
                                                    default => 'Facture'
                                                };
                                                ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group quick-actions" role="group">
                                                <a href="/invoices/<?php echo $invoice['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                            type="button" data-bs-toggle="dropdown" 
                                                            aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" 
                                                               href="/invoices/<?php echo $invoice['id']; ?>/edit">
                                                                <i class="fas fa-edit me-2"></i>Modifier
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" 
                                                               href="/invoices/<?php echo $invoice['id']; ?>/pdf" 
                                                               target="_blank">
                                                                <i class="fas fa-file-pdf me-2"></i>Télécharger PDF
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="#" 
                                                               onclick="sendInvoice(<?php echo $invoice['id']; ?>)">
                                                                <i class="fas fa-paper-plane me-2"></i>Envoyer par email
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="#" 
                                                               onclick="duplicateInvoice(<?php echo $invoice['id']; ?>)">
                                                                <i class="fas fa-copy me-2"></i>Dupliquer
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <?php if ($invoice['status'] == 'draft'): ?>
                                                            <li>
                                                                <a class="dropdown-item text-success" href="#" 
                                                                   onclick="markAsSent(<?php echo $invoice['id']; ?>)">
                                                                    <i class="fas fa-paper-plane me-2"></i>Marquer comme envoyée
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>
                                                        <?php if ($invoice['status'] == 'sent' && $invoice['balance_due'] > 0): ?>
                                                            <li>
                                                                <a class="dropdown-item text-success" href="#" 
                                                                   onclick="recordPayment(<?php echo $invoice['id']; ?>)">
                                                                    <i class="fas fa-money-bill-wave me-2"></i>Enregistrer paiement
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>
                                                        <?php if ($invoice['status'] == 'draft'): ?>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <a class="dropdown-item text-danger" href="#" 
                                                                   onclick="deleteInvoice(<?php echo $invoice['id']; ?>, '<?php echo htmlspecialchars($invoice['invoice_number']); ?>')">
                                                                    <i class="fas fa-trash me-2"></i>Supprimer
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Actions groupées -->
                    <div class="card-footer bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted">
                                    <?php echo $pagination['total'] ?? 0; ?> facture(s) trouvée(s)
                                </span>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <select class="form-select form-select-sm" id="bulkAction" style="width: 150px;">
                                        <option value="">Action groupée</option>
                                        <option value="mark_sent">Marquer comme envoyées</option>
                                        <option value="mark_paid">Marquer comme payées</option>
                                        <option value="download_pdf">Télécharger PDF</option>
                                        <option value="send_email">Envoyer par email</option>
                                        <option value="delete">Supprimer</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" onclick="applyBulkAction()">
                                    Appliquer
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
                    <div class="card-footer bg-white">
                        <nav aria-label="Pagination">
                            <ul class="pagination justify-content-center mb-0">
                                <!-- Page précédente -->
                                <li class="page-item <?php echo $pagination['current_page'] == 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link" 
                                       href="/invoices?page=<?php echo $pagination['current_page'] - 1; ?><?php echo isset($filters) ? '&' . http_build_query($filters) : ''; ?>">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                                
                                <!-- Pages -->
                                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                    <?php if ($i == 1 || $i == $pagination['total_pages'] || abs($i - $pagination['current_page']) <= 2): ?>
                                        <li class="page-item <?php echo $i == $pagination['current_page'] ? 'active' : ''; ?>">
                                            <a class="page-link" 
                                               href="/invoices?page=<?php echo $i; ?><?php echo isset($filters) ? '&' . http_build_query($filters) : ''; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php elseif (abs($i - $pagination['current_page']) == 3): ?>
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                
                                <!-- Page suivante -->
                                <li class="page-item <?php echo $pagination['current_page'] == $pagination['total_pages'] ? 'disabled' : ''; ?>">
                                    <a class="page-link" 
                                       href="/invoices?page=<?php echo $pagination['current_page'] + 1; ?><?php echo isset($filters) ? '&' . http_build_query($filters) : ''; ?>">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <!-- Aucune facture -->
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-file-invoice fa-4x text-muted"></i>
                        </div>
                        <h5 class="text-muted mb-3">Aucune facture trouvée</h5>
                        <p class="text-muted mb-4">
                            <?php if (isset($filters) && !empty(array_filter($filters))): ?>
                                Aucune facture ne correspond à vos critères de recherche.
                                <a href="/invoices" class="text-decoration-none">Réinitialiser les filtres</a>
                            <?php else: ?>
                                Commencez par créer votre première facture.
                            <?php endif; ?>
                        </p>
                        <a href="/invoices/create" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i>Créer ma première facture
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Export modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Exporter les factures</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="exportForm">
                    <div class="mb-3">
                        <label class="form-label">Format d'export</label>
                        <select class="form-select" name="format">
                            <option value="pdf">PDF (une facture par page)</option>
                            <option value="excel">Excel (XLSX)</option>
                            <option value="csv">CSV</option>
                            <option value="zip">ZIP (PDFs compressés)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Période</label>
                        <select class="form-select" name="period">
                            <option value="all">Toutes les factures</option>
                            <option value="selected">Factures sélectionnées</option>
                            <option value="current">Page actuelle</option>
                            <option value="last_month">Dernier mois</option>
                            <option value="this_year">Cette année</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Inclure</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="include_payments" checked>
                            <label class="form-check-label">Paiements</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="include_client_info" checked>
                            <label class="form-check-label">Informations client</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="include_notes" checked>
                            <label class="form-check-label">Notes</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="exportInvoices()">Exporter</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sélectionner/désélectionner toutes les factures
    document.getElementById('selectAll').addEventListener('change', function(e) {
        const checkboxes = document.querySelectorAll('.invoice-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = e.target.checked;
        });
    });
});

// Fonctions d'action pour les factures
function sendInvoice(invoiceId) {
    showLoader();
    $.ajax({
        url: '/invoices/' + invoiceId + '/send',
        method: 'POST',
        success: function(response) {
            hideLoader();
            showToast('success', 'Succès', 'Facture envoyée par email avec succès.');
        },
        error: function(xhr) {
            hideLoader();
            showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de l\'envoi.');
        }
    });
}

function duplicateInvoice(invoiceId) {
    if (confirm('Dupliquer cette facture ?')) {
        showLoader();
        $.ajax({
            url: '/api/invoices/' + invoiceId + '/duplicate',
            method: 'POST',
            success: function(response) {
                hideLoader();
                if (response.success && response.invoice_id) {
                    showToast('success', 'Succès', 'Facture dupliquée avec succès.');
                    setTimeout(() => {
                        window.location.href = '/invoices/' + response.invoice_id;
                    }, 1500);
                }
            },
            error: function() {
                hideLoader();
                showToast('error', 'Erreur', 'Impossible de dupliquer la facture.');
            }
        });
    }
}

function markAsSent(invoiceId) {
    if (confirm('Marquer cette facture comme envoyée ?')) {
        $.ajax({
            url: '/api/invoices/' + invoiceId + '/mark-sent',
            method: 'POST',
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Succès', 'Facture marquée comme envoyée.');
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function() {
                showToast('error', 'Erreur', 'Impossible de marquer la facture comme envoyée.');
            }
        });
    }
}

function recordPayment(invoiceId) {
    // Similaire à la fonction dans edit.php
    showConfirm('Enregistrer un paiement', 'Cette fonctionnalité nécessite l\'ouverture de la facture.', function() {
        window.location.href = '/invoices/' + invoiceId;
    });
}

function deleteInvoice(invoiceId, invoiceNumber) {
    if (confirm('Êtes-vous sûr de vouloir supprimer la facture ' + invoiceNumber + ' ? Cette action est irréversible.')) {
        $.ajax({
            url: '/invoices/' + invoiceId,
            method: 'DELETE',
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Succès', 'Facture supprimée avec succès.');
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function() {
                showToast('error', 'Erreur', 'Impossible de supprimer la facture.');
            }
        });
    }
}

// Actions groupées
function applyBulkAction() {
    const action = document.getElementById('bulkAction').value;
    const selectedInvoices = Array.from(document.querySelectorAll('.invoice-checkbox:checked'))
        .map(cb => cb.value)
        .filter(id => id);
    
    if (selectedInvoices.length === 0) {
        showToast('warning', 'Attention', 'Veuillez sélectionner au moins une facture.');
        return;
    }
    
    switch (action) {
        case 'mark_sent':
            bulkMarkAsSent(selectedInvoices);
            break;
        case 'mark_paid':
            bulkMarkAsPaid(selectedInvoices);
            break;
        case 'download_pdf':
            bulkDownloadPDF(selectedInvoices);
            break;
        case 'send_email':
            bulkSendEmail(selectedInvoices);
            break;
        case 'delete':
            bulkDelete(selectedInvoices);
            break;
        default:
            showToast('warning', 'Attention', 'Veuillez sélectionner une action.');
    }
}

function bulkMarkAsSent(invoiceIds) {
    if (confirm('Marquer ' + invoiceIds.length + ' facture(s) comme envoyée(s) ?')) {
        showLoader();
        $.ajax({
            url: '/api/invoices/bulk-mark-sent',
            method: 'POST',
            data: { invoice_ids: invoiceIds },
            success: function(response) {
                hideLoader();
                if (response.success) {
                    showToast('success', 'Succès', response.message);
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function() {
                hideLoader();
                showToast('error', 'Erreur', 'Impossible de marquer les factures comme envoyées.');
            }
        });
    }
}

function bulkMarkAsPaid(invoiceIds) {
    showConfirm('Marquer comme payées', 
                'Êtes-vous sûr de vouloir marquer ' + invoiceIds.length + ' facture(s) comme payée(s) ?', 
                function() {
        showLoader();
        $.ajax({
            url: '/api/invoices/bulk-mark-paid',
            method: 'POST',
            data: { invoice_ids: invoiceIds },
            success: function(response) {
                hideLoader();
                if (response.success) {
                    showToast('success', 'Succès', response.message);
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function() {
                hideLoader();
                showToast('error', 'Erreur', 'Impossible de marquer les factures comme payées.');
            }
        });
    });
}

function bulkDownloadPDF(invoiceIds) {
    // Téléchargement multiple en ZIP
    showLoader();
    $.ajax({
        url: '/api/invoices/bulk-download',
        method: 'POST',
        data: { invoice_ids: invoiceIds },
        xhrFields: {
            responseType: 'blob'
        },
        success: function(blob) {
            hideLoader();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'factures-' + new Date().toISOString().split('T')[0] + '.zip';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        },
        error: function() {
            hideLoader();
            showToast('error', 'Erreur', 'Impossible de télécharger les factures.');
        }
    });
}

function bulkSendEmail(invoiceIds) {
    if (confirm('Envoyer ' + invoiceIds.length + ' facture(s) par email ?')) {
        showLoader();
        $.ajax({
            url: '/api/invoices/bulk-send',
            method: 'POST',
            data: { invoice_ids: invoiceIds },
            success: function(response) {
                hideLoader();
                if (response.success) {
                    showToast('success', 'Succès', response.message);
                }
            },
            error: function() {
                hideLoader();
                showToast('error', 'Erreur', 'Impossible d\'envoyer les factures par email.');
            }
        });
    }
}

function bulkDelete(invoiceIds) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ' + invoiceIds.length + ' facture(s) ? Cette action est irréversible.')) {
        showLoader();
        $.ajax({
            url: '/api/invoices/bulk-delete',
            method: 'POST',
            data: { invoice_ids: invoiceIds },
            success: function(response) {
                hideLoader();
                if (response.success) {
                    showToast('success', 'Succès', response.message);
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function() {
                hideLoader();
                showToast('error', 'Erreur', 'Impossible de supprimer les factures.');
            }
        });
    }
}

// Export
function exportInvoices() {
    const formData = new FormData(document.getElementById('exportForm'));
    showLoader();
    
    $.ajax({
        url: '/api/invoices/export',
        method: 'POST',
        data: formData,
        xhrFields: {
            responseType: 'blob'
        },
        success: function(blob) {
            hideLoader();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            
            const format = document.querySelector('select[name="format"]').value;
            const ext = format === 'excel' ? 'xlsx' : format === 'csv' ? 'csv' : 'pdf';
            a.download = 'export-factures-' + new Date().toISOString().split('T')[0] + '.' + ext;
            
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            
            $('#exportModal').modal('hide');
        },
        error: function() {
            hideLoader();
            showToast('error', 'Erreur', 'Impossible d\'exporter les factures.');
        }
    });
}
</script>
