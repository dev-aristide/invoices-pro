<?php
/**
 * Vue du Tableau de Bord Principal
 * Page d'accueil pour les utilisateurs connectés
 */
?>

<!-- Page Header -->
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="h2 fw-bold mb-2">Tableau de bord</h1>
            <p class="text-muted mb-0">
                <i class="fas fa-calendar-alt me-1"></i>
                <?php echo date('l d F Y'); ?>
                <span class="mx-2">•</span>
                <i class="fas fa-clock me-1"></i>
                <?php echo date('H:i'); ?>
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Imprimer
            </button>
            <button class="btn btn-primary" id="refreshDashboard">
                <i class="fas fa-sync-alt me-1"></i> Actualiser
            </button>
        </div>
    </div>
</div>

<!-- Dashboard Stats -->
<div class="row g-4 mb-4">
    <!-- Chiffre d'affaires -->
    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-card border-left-primary">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="text-muted mb-1">Chiffre d'affaires</div>
                        <div class="h3 fw-bold mb-0">
                            <?php 
                            $totalRevenue = isset($stats['total_revenue']) ? $stats['total_revenue'] : 0;
                            echo number_format($totalRevenue, 0, ',', ' ') . ' F CFA';
                            ?>
                        </div>
                        <div class="small text-success">
                            <i class="fas fa-arrow-up me-1"></i>
                            <?php echo isset($stats['revenue_growth']) ? $stats['revenue_growth'] . '%' : '0%'; ?> vs mois dernier
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="dashboard-icon bg-primary">
                            <i class="fas fa-money-bill-wave fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="/reports" class="text-decoration-none small">
                    Voir le détail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Factures impayées -->
    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-card border-left-danger">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="text-muted mb-1">Factures impayées</div>
                        <div class="h3 fw-bold mb-0"><?php echo isset($stats['unpaid_invoices']) ? $stats['unpaid_invoices'] : 0; ?></div>
                        <div class="small text-danger">
                            <?php 
                            $unpaidAmount = isset($stats['unpaid_amount']) ? $stats['unpaid_amount'] : 0;
                            echo number_format($unpaidAmount, 0, ',', ' ') . ' F CFA';
                            ?>
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="dashboard-icon bg-danger">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="/invoices?status=overdue" class="text-decoration-none small">
                    Voir les factures <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Clients actifs -->
    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-card border-left-success">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="text-muted mb-1">Clients actifs</div>
                        <div class="h3 fw-bold mb-0"><?php echo isset($stats['active_clients']) ? $stats['active_clients'] : 0; ?></div>
                        <div class="small text-success">
                            <i class="fas fa-user-plus me-1"></i>
                            <?php echo isset($stats['new_clients']) ? $stats['new_clients'] : 0; ?> nouveaux ce mois
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="dashboard-icon bg-success">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="/clients" class="text-decoration-none small">
                    Gérer les clients <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Taux de conversion -->
    <div class="col-xl-3 col-md-6">
        <div class="card dashboard-card border-left-info">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="text-muted mb-1">Taux de paiement</div>
                        <div class="h3 fw-bold mb-0"><?php echo isset($stats['payment_rate']) ? $stats['payment_rate'] : 0; ?>%</div>
                        <div class="small text-info">
                            <?php echo isset($stats['paid_invoices']) ? $stats['paid_invoices'] : 0; ?> / 
                            <?php echo isset($stats['total_invoices']) ? $stats['total_invoices'] : 0; ?> factures payées
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="dashboard-icon bg-info">
                            <i class="fas fa-percentage fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <a href="/payments" class="text-decoration-none small">
                    Voir les paiements <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row g-4">
    <!-- Left Column -->
    <div class="col-xl-8">
        <!-- Charts Section -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Aperçu financier
                    </h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-secondary btn-sm active" data-period="month">
                            Ce mois
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-period="quarter">
                            Ce trimestre
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-period="year">
                            Cette année
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Invoices -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-invoice me-2"></i>
                        Factures récentes
                    </h5>
                    <a href="/invoices/create" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i> Nouvelle
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>N° Facture</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($recent_invoices) && !empty($recent_invoices)): ?>
                                <?php foreach ($recent_invoices as $invoice): ?>
                                    <tr>
                                        <td>
                                            <a href="/invoices/<?php echo $invoice['id']; ?>" class="text-decoration-none fw-bold">
                                                <?php echo htmlspecialchars($invoice['invoice_number']); ?>
                                            </a>
                                        </td>
                                        <td><?php echo htmlspecialchars($invoice['client_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?></td>
                                        <td class="fw-bold">
                                            <?php echo number_format($invoice['total'], 0, ',', ' ') . ' F CFA'; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $badge_class = [
                                                'draft' => 'secondary',
                                                'sent' => 'info',
                                                'paid' => 'success',
                                                'overdue' => 'danger',
                                                'cancelled' => 'warning'
                                            ];
                                            $status = $invoice['status'] ?? 'draft';
                                            ?>
                                            <span class="badge bg-<?php echo $badge_class[$status] ?? 'secondary'; ?>">
                                                <?php 
                                                $status_labels = [
                                                    'draft' => 'Brouillon',
                                                    'sent' => 'Envoyée',
                                                    'paid' => 'Payée',
                                                    'overdue' => 'En retard',
                                                    'cancelled' => 'Annulée'
                                                ];
                                                echo $status_labels[$status] ?? $status;
                                                ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="/invoices/<?php echo $invoice['id']; ?>/pdf" 
                                                   class="btn btn-outline-secondary" 
                                                   title="Télécharger PDF">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <a href="/invoices/<?php echo $invoice['id']; ?>/send" 
                                                   class="btn btn-outline-primary" 
                                                   title="Envoyer">
                                                    <i class="fas fa-paper-plane"></i>
                                                </a>
                                                <a href="/invoices/<?php echo $invoice['id']; ?>" 
                                                   class="btn btn-outline-info" 
                                                   title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3"></i>
                                            <p>Aucune facture récente</p>
                                            <a href="/invoices/create" class="btn btn-sm btn-primary">
                                                Créer votre première facture
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <a href="/invoices" class="text-decoration-none">
                    Voir toutes les factures <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-xl-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Actions rapides
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <a href="/invoices/create" class="btn btn-primary w-100 h-100 p-3">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-file-invoice fa-2x mb-2"></i>
                                <span>Nouvelle facture</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="/clients/create" class="btn btn-success w-100 h-100 p-3">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <span>Ajouter client</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="/products/create" class="btn btn-info w-100 h-100 p-3">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-box fa-2x mb-2"></i>
                                <span>Ajouter produit</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="/reports" class="btn btn-warning w-100 h-100 p-3">
                            <div class="d-flex flex-column align-items-center">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                <span>Générer rapport</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overdue Invoices -->
        <div class="card mb-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Factures en retard
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($overdue_invoices) && !empty($overdue_invoices)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($overdue_invoices as $invoice): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong>
                                        <a href="/invoices/<?php echo $invoice['id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($invoice['invoice_number']); ?>
                                        </a>
                                    </strong>
                                    <span class="badge bg-danger">
                                        <?php echo $invoice['days_overdue']; ?> jours
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($invoice['client_name']); ?>
                                    </small>
                                    <strong class="text-danger">
                                        <?php echo number_format($invoice['balance_due'], 0, ',', ' ') . ' F CFA'; ?>
                                    </strong>
                                </div>
                                <div class="progress mt-2" style="height: 5px;">
                                    <div class="progress-bar bg-danger" role="progressbar" 
                                         style="width: <?php echo min(100, $invoice['days_overdue'] * 5); ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                        <p class="text-muted mb-0">Aucune facture en retard</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white">
                <a href="/invoices?status=overdue" class="text-decoration-none text-danger">
                    Voir toutes les factures en retard <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- Recent Clients -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>
                    Clients récents
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($recent_clients) && !empty($recent_clients)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recent_clients as $client): ?>
                            <div class="list-group-item px-0">
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3">
                                        <div class="avatar-placeholder bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <?php echo strtoupper(substr($client['name'], 0, 1)); ?>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0"><?php echo htmlspecialchars($client['name']); ?></h6>
                                        <small class="text-muted">
                                            <?php if (!empty($client['email'])): ?>
                                                <i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($client['email']); ?>
                                            <?php elseif (!empty($client['phone'])): ?>
                                                <i class="fas fa-phone me-1"></i><?php echo htmlspecialchars($client['phone']); ?>
                                            <?php else: ?>
                                                <span class="text-muted">Aucune info de contact</span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <a href="/clients/<?php echo $client['id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <i class="fas fa-user-plus fa-2x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Aucun client récent</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white">
                <a href="/clients" class="text-decoration-none">
                    Voir tous les clients <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- Invoice Stats -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Statistiques factures
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="invoiceStatsChart" height="200"></canvas>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 fw-bold text-success">
                                <?php echo isset($stats['paid_invoices']) ? $stats['paid_invoices'] : 0; ?>
                            </div>
                            <small class="text-muted">Payées</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 fw-bold text-warning">
                                <?php echo isset($stats['pending_invoices']) ? $stats['pending_invoices'] : 0; ?>
                            </div>
                            <small class="text-muted">En attente</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Widgets -->
<div class="row g-4 mt-2">
    <!-- Activity Feed -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>
                    Activité récente
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php if (isset($recent_activity) && !empty($recent_activity)): ?>
                        <?php foreach ($recent_activity as $activity): ?>
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <?php 
                                    $icon = [
                                        'invoice_created' => 'file-invoice',
                                        'invoice_paid' => 'money-check',
                                        'client_added' => 'user-plus',
                                        'payment_received' => 'credit-card'
                                    ];
                                    ?>
                                    <i class="fas fa-<?php echo $icon[$activity['type']] ?? 'bell'; ?>"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between">
                                        <strong><?php echo htmlspecialchars($activity['title']); ?></strong>
                                        <small class="text-muted"><?php echo $activity['time']; ?></small>
                                    </div>
                                    <p class="mb-0"><?php echo htmlspecialchars($activity['description']); ?></p>
                                    <?php if (!empty($activity['link'])): ?>
                                        <a href="<?php echo $activity['link']; ?>" class="small text-decoration-none">
                                            Voir les détails <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-stream fa-2x text-muted mb-3"></i>
                            <p class="text-muted">Aucune activité récente</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Payments -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-check me-2"></i>
                    Paiements à venir
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($upcoming_payments) && !empty($upcoming_payments)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcoming_payments as $payment): ?>
                                    <tr>
                                        <td>
                                            <small class="text-muted">
                                                <?php echo date('d/m', strtotime($payment['due_date'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-2">
                                                    <div class="avatar-placeholder bg-info text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 24px; height: 24px; font-size: 12px;">
                                                        <?php echo strtoupper(substr($payment['client_name'], 0, 1)); ?>
                                                    </div>
                                                </div>
                                                <span class="text-truncate" style="max-width: 100px;">
                                                    <?php echo htmlspecialchars($payment['client_name']); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="fw-bold">
                                            <?php echo number_format($payment['amount'], 0, ',', ' ') . ' F CFA'; ?>
                                        </td>
                                        <td>
                                            <a href="/invoices/<?php echo $payment['invoice_id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                        <p class="text-muted">Aucun paiement à venir</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript pour les graphiques et interactions -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Actualiser le dashboard
        $('#refreshDashboard').on('click', function() {
            const $btn = $(this);
            const originalHtml = $btn.html();
            
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Actualisation...');
            
            $.ajax({
                url: '/api/dashboard/refresh',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        showToast('error', 'Erreur', 'Impossible d\'actualiser le dashboard');
                    }
                },
                error: function() {
                    showToast('error', 'Erreur', 'Une erreur est survenue');
                },
                complete: function() {
                    $btn.prop('disabled', false).html(originalHtml);
                }
            });
        });

        // Graphique des revenus
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_data['labels'] ?? ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun']); ?>,
                datasets: [{
                    label: 'Chiffre d\'affaires',
                    data: <?php echo json_encode($chart_data['revenue'] ?? [0, 0, 0, 0, 0, 0]); ?>,
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Factures payées',
                    data: <?php echo json_encode($chart_data['paid'] ?? [0, 0, 0, 0, 0, 0]); ?>,
                    borderColor: '#4cc9f0',
                    backgroundColor: 'rgba(76, 201, 240, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + 
                                       formatCurrency(context.parsed.y, 'XOF');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return formatCurrency(value, 'XOF');
                            }
                        }
                    }
                }
            }
        });

        // Graphique des statistiques des factures
        const statsCtx = document.getElementById('invoiceStatsChart').getContext('2d');
        const invoiceStatsChart = new Chart(statsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Payées', 'Envoyées', 'En retard', 'Brouillons'],
                datasets: [{
                    data: [
                        <?php echo $stats['paid_invoices'] ?? 0; ?>,
                        <?php echo $stats['sent_invoices'] ?? 0; ?>,
                        <?php echo $stats['overdue_invoices'] ?? 0; ?>,
                        <?php echo $stats['draft_invoices'] ?? 0; ?>
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#17a2b8',
                        '#dc3545',
                        '#6c757d'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Basculer la période du graphique
        $('[data-period]').on('click', function() {
            const period = $(this).data('period');
            
            // Mettre à jour le bouton actif
            $('[data-period]').removeClass('active');
            $(this).addClass('active');
            
            // Charger les données pour la période sélectionnée
            $.ajax({
                url: '/api/dashboard/chart-data',
                method: 'GET',
                data: { period: period },
                success: function(response) {
                    if (response.success) {
                        revenueChart.data.labels = response.data.labels;
                        revenueChart.data.datasets[0].data = response.data.revenue;
                        revenueChart.data.datasets[1].data = response.data.paid;
                        revenueChart.update();
                    }
                }
            });
        });

        // Fonction pour formater la devise
        function formatCurrency(amount, currency = 'XOF') {
            return new Intl.NumberFormat('fr-FR', {
                style: 'currency',
                currency: currency,
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(amount);
        }

        // Animation des cartes au survol
        $('.dashboard-card').hover(
            function() {
                $(this).addClass('shadow-lg').css('transform', 'translateY(-5px)');
            },
            function() {
                $(this).removeClass('shadow-lg').css('transform', 'translateY(0)');
            }
        );

        // Mise à jour en temps réel de l'heure
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            const dateString = now.toLocaleDateString('fr-FR', options);
            const timeString = now.toLocaleTimeString('fr-FR');
            
            $('.page-header p').html(`
                <i class="fas fa-calendar-alt me-1"></i>
                ${dateString}
                <span class="mx-2">•</span>
                <i class="fas fa-clock me-1"></i>
                ${timeString}
            `);
        }

        // Mettre à jour l'heure toutes les minutes
        setInterval(updateTime, 60000);

        // Widget de météo (exemple)
        function loadWeather() {
            $.ajax({
                url: 'https://api.openweathermap.org/data/2.5/weather',
                method: 'GET',
                data: {
                    q: 'Abidjan',
                    appid: 'YOUR_API_KEY', // À remplacer avec une vraie clé
                    units: 'metric',
                    lang: 'fr'
                },
                success: function(response) {
                    const temp = Math.round(response.main.temp);
                    const weather = response.weather[0].description;
                    
                    $('.page-header').append(`
                        <small class="weather-badge ms-2">
                            <i class="fas fa-cloud-sun me-1"></i>
                            ${temp}°C, ${weather}
                        </small>
                    `);
                }
            });
        }

        // Charger la météo si API disponible
        // loadWeather();
    });
</script>

<style>
    /* Styles spécifiques au dashboard */
    .dashboard-card {
        transition: all 0.3s ease;
        border-left: 4px solid;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .dashboard-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    
    .border-left-primary { border-left-color: #4361ee !important; }
    .border-left-danger { border-left-color: #f72585 !important; }
    .border-left-success { border-left-color: #4cc9f0 !important; }
    .border-left-info { border-left-color: #3a0ca3 !important; }
    
    .avatar-placeholder {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    
    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 0;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #4361ee;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4361ee;
    }
    
    .timeline-content {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border-left: 3px solid #4361ee;
    }
    
    /* Progress bars dans les factures en retard */
    .progress {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .progress-bar {
        border-radius: 10px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-card .h3 {
            font-size: 1.5rem;
        }
        
        .btn-group[role="group"] {
            flex-wrap: wrap;
        }
        
        .btn-group[role="group"] button {
            flex: 1;
            min-width: 80px;
            margin-bottom: 5px;
        }
        
        .timeline {
            padding-left: 20px;
        }
        
        .timeline-marker {
            left: -20px;
            width: 20px;
            height: 20px;
            font-size: 10px;
        }
    }
    
    /* Animation pour le refresh */
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .fa-spinner {
        animation: spin 1s linear infinite;
    }
    
    /* Weather badge */
    .weather-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
</style>
