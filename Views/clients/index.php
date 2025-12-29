<?php
/**
 * Liste des clients avec filtres et pagination
 */
$page_title = "Gestion des Clients";
$active_menu = "clients";

// Récupérer les statistiques des clients
$stats = \App\Models\Client::getStatistics($_SESSION['user_id']);

// Récupérer les clients récents
$recent_clients = \App\Models\Client::getRecent($_SESSION['user_id'], 5);

// Récupérer les paramètres de pagination
$current_page = $_GET['page'] ?? 1;
$per_page = 15;
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';

// Calculer l'offset
$offset = ($current_page - 1) * $per_page;

// Récupérer les clients avec filtres
$clients = \App\Models\Client::getPaginated($_SESSION['user_id'], $per_page, $offset, $search);
$total_clients = \App\Models\Client::countByUser($_SESSION['user_id'], $search);
$total_pages = ceil($total_clients / $per_page);

// Créer le breadcrumb
$breadcrumb = [
    ['title' => 'Clients', 'url' => '/clients', 'active' => true]
];

// Actions de page
$page_actions = [
    'left' => '
        <div class="btn-group me-2">
            <button type="button" class="btn btn-outline-primary" onclick="exportClients()">
                <i class="fas fa-download me-1"></i>Exporter
            </button>
            <button type="button" class="btn btn-outline-secondary" onclick="printClientList()">
                <i class="fas fa-print me-1"></i>Imprimer
            </button>
        </div>
    ',
    'right' => '
        <a href="/clients/create" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i>Nouveau Client
        </a>
    '
];
?>

<?php ob_start(); ?>

<div class="row">
    <!-- Statistiques -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-primary bg-gradient text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Total Clients</h6>
                                <h2 class="mb-0"><?php echo $stats['total_clients']; ?></h2>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-info bg-gradient text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Entreprises</h6>
                                <h2 class="mb-0"><?php echo $stats['company_clients']; ?></h2>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-building"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-success bg-gradient text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Particuliers</h6>
                                <h2 class="mb-0"><?php echo $stats['individual_clients']; ?></h2>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card dashboard-card bg-warning bg-gradient text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Pays</h6>
                                <h2 class="mb-0"><?php echo $stats['countries_count']; ?></h2>
                            </div>
                            <div class="card-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filtres et Recherche -->
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body">
                <form id="searchForm" method="GET" action="/clients" class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   name="search" 
                                   placeholder="Rechercher par nom, email, téléphone..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <select class="form-select" name="status" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>Actifs</option>
                            <option value="inactive" <?php echo $status_filter == 'inactive' ? 'selected' : ''; ?>>Inactifs</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <select class="form-select" name="type" onchange="this.form.submit()">
                            <option value="">Tous les types</option>
                            <option value="individual" <?php echo ($_GET['type'] ?? '') == 'individual' ? 'selected' : ''; ?>>Particuliers</option>
                            <option value="company" <?php echo ($_GET['type'] ?? '') == 'company' ? 'selected' : ''; ?>>Entreprises</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i>Filtrer
                            </button>
                        </div>
                    </div>
                </form>
                
                <?php if (!empty($search)): ?>
                <div class="mt-3">
                    <span class="badge bg-info">
                        <?php echo $total_clients; ?> résultat(s) pour "<?php echo htmlspecialchars($search); ?>"
                        <a href="/clients" class="text-white ms-2"><i class="fas fa-times"></i></a>
                    </span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Liste des Clients -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <?php if (empty($clients)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users fa-4x text-muted mb-3"></i>
                        <h5>Aucun client trouvé</h5>
                        <p class="text-muted">Commencez par ajouter votre premier client</p>
                        <a href="/clients/create" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i>Ajouter un client
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Client</th>
                                    <th>Contact</th>
                                    <th>Localisation</th>
                                    <th>Factures</th>
                                    <th>Statut</th>
                                    <th width="150" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($clients as $index => $client): ?>
                                    <tr>
                                        <td><?php echo $offset + $index + 1; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    <?php 
                                                    $initials = '';
                                                    $nameParts = explode(' ', $client['name']);
                                                    foreach ($nameParts as $part) {
                                                        $initials .= strtoupper(substr($part, 0, 1));
                                                        if (strlen($initials) >= 2) break;
                                                    }
                                                    ?>
                                                    <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center 
                                                        <?php echo $client['client_type'] == 'company' ? 'bg-info' : 'bg-primary'; ?>"
                                                        style="width: 40px; height: 40px; color: white;">
                                                        <?php echo $initials; ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($client['name']); ?></strong>
                                                    <div class="small text-muted">
                                                        <?php echo $client['client_type'] == 'company' ? 'Entreprise' : 'Particulier'; ?>
                                                        <?php if ($client['tax_id']): ?>
                                                            • <?php echo htmlspecialchars($client['tax_id']); ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($client['email']): ?>
                                                <div class="small">
                                                    <i class="fas fa-envelope me-1 text-muted"></i>
                                                    <?php echo htmlspecialchars($client['email']); ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($client['phone']): ?>
                                                <div class="small">
                                                    <i class="fas fa-phone me-1 text-muted"></i>
                                                    <?php echo htmlspecialchars($client['phone']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($client['city']): ?>
                                                <div class="small">
                                                    <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                                                    <?php echo htmlspecialchars($client['city']); ?>
                                                    <?php if ($client['country']): ?>
                                                        , <?php echo htmlspecialchars($client['country']); ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <?php if (isset($client['invoice_count'])): ?>
                                                    <span class="badge bg-secondary">
                                                        <?php echo $client['invoice_count']; ?> facture(s)
                                                    </span>
                                                <?php endif; ?>
                                                <?php if (isset($client['total_paid'])): ?>
                                                    <small class="text-muted">
                                                        Total: <?php echo \App\Helpers\InvoiceHelper::formatCurrency($client['total_paid'] ?? 0); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $client['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo $client['status'] == 'active' ? 'Actif' : 'Inactif'; ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <a href="/clients/<?php echo $client['id']; ?>" 
                                                   class="btn btn-outline-info" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="/clients/<?php echo $client['id']; ?>/edit" 
                                                   class="btn btn-outline-primary" 
                                                   title="Éditer">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-danger" 
                                                        onclick="confirmDeleteClient(<?php echo $client['id']; ?>, '<?php echo addslashes($client['name']); ?>')"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($current_page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo buildPaginationUrl(1); ?>">
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo buildPaginationUrl($current_page - 1); ?>">
                                            <i class="fas fa-angle-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php 
                                $start_page = max(1, $current_page - 2);
                                $end_page = min($total_pages, $current_page + 2);
                                
                                for ($i = $start_page; $i <= $end_page; $i++): 
                                ?>
                                    <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?php echo buildPaginationUrl($i); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php if ($current_page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo buildPaginationUrl($current_page + 1); ?>">
                                            <i class="fas fa-angle-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="<?php echo buildPaginationUrl($total_pages); ?>">
                                            <i class="fas fa-angle-double-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Clients récents (Sidebar) -->
    <div class="col-md-4 mt-4">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-history me-2"></i>Clients récents</h6>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recent_clients)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Aucun client récent</p>
                    </div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($recent_clients as $client): ?>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($client['name']); ?></h6>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            <?php echo date('d/m/Y', strtotime($client['created_at'])); ?>
                                        </small>
                                    </div>
                                    <a href="/clients/<?php echo $client['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Actions rapides -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Actions rapides</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/invoices/create" class="btn btn-outline-primary">
                        <i class="fas fa-file-invoice me-2"></i>Créer une facture
                    </a>
                    <a href="/clients/create" class="btn btn-outline-success">
                        <i class="fas fa-user-plus me-2"></i>Ajouter un client
                    </a>
                    <button type="button" class="btn btn-outline-info" onclick="importClients()">
                        <i class="fas fa-file-import me-2"></i>Importer des clients
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'importation -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Importer des clients</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="importForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="importFile" class="form-label">Fichier CSV/Excel</label>
                        <input class="form-control" type="file" id="importFile" name="file" accept=".csv,.xlsx,.xls">
                        <div class="form-text">
                            Téléchargez le <a href="/assets/templates/clients-template.csv" download>modèle CSV</a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Options d'importation</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="updateExisting" name="update_existing">
                            <label class="form-check-label" for="updateExisting">
                                Mettre à jour les clients existants
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="uploadImportFile()">Importer</button>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/main.php'; ?>

<?php
// Fonction pour construire l'URL de pagination
function buildPaginationUrl($page)
{
    $params = $_GET;
    $params['page'] = $page;
    return '/clients?' . http_build_query($params);
}
?>

<script>
// Confirmation de suppression
function confirmDeleteClient(clientId, clientName) {
    showConfirm('Supprimer le client', 
        'Êtes-vous sûr de vouloir supprimer le client <strong>' + clientName + '</strong> ? Cette action est irréversible.',
        function() {
            deleteClient(clientId);
        }
    );
}

// Supprimer un client
function deleteClient(clientId) {
    $.ajax({
        url: '/api/clients/' + clientId,
        method: 'DELETE',
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            showLoading();
        },
        success: function(response) {
            showToast('success', 'Succès', 'Client supprimé avec succès');
            setTimeout(function() {
                window.location.reload();
            }, 1500);
        },
        error: function(xhr) {
            showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de la suppression');
        },
        complete: function() {
            hideLoading();
        }
    });
}

// Exporter les clients
function exportClients() {
    const search = $('#searchForm input[name="search"]').val();
    const status = $('#searchForm select[name="status"]').val();
    const type = $('#searchForm select[name="type"]').val();
    
    let url = '/api/clients/export?format=csv';
    if (search) url += '&search=' + encodeURIComponent(search);
    if (status) url += '&status=' + status;
    if (type) url += '&type=' + type;
    
    window.location.href = url;
}

// Imprimer la liste
function printClientList() {
    window.print();
}

// Importer des clients
function importClients() {
    $('#importModal').modal('show');
}

function uploadImportFile() {
    const fileInput = $('#importFile')[0];
    const updateExisting = $('#updateExisting').is(':checked');
    
    if (!fileInput.files.length) {
        showToast('warning', 'Attention', 'Veuillez sélectionner un fichier');
        return;
    }
    
    const formData = new FormData();
    formData.append('file', fileInput.files[0]);
    formData.append('update_existing', updateExisting ? '1' : '0');
    
    $.ajax({
        url: '/api/clients/import',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            showLoading();
            $('#importModal').modal('hide');
        },
        success: function(response) {
            showToast('success', 'Import réussi', 
                response.imported + ' client(s) importé(s), ' + 
                response.updated + ' mis à jour, ' + 
                response.skipped + ' ignoré(s)'
            );
            setTimeout(function() {
                window.location.reload();
            }, 2000);
        },
        error: function(xhr) {
            showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de l\'importation');
        },
        complete: function() {
            hideLoading();
        }
    });
}
</script>
