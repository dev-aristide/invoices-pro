<?php
/**
 * Vue détaillée d'un client avec ses factures et statistiques
 */
$page_title = "Détails du Client";
$active_menu = "clients";

// Récupérer les données du client
$client_id = $_GET['id'] ?? 0;
$client = \App\Models\Client::findById($client_id, $_SESSION['user_id']);

if (!$client) {
    $_SESSION['flash_messages']['error'][] = "Client non trouvé.";
    header('Location: /clients');
    exit;
}

// Récupérer les factures du client
$invoices = \App\Models\Invoice::findByUser($_SESSION['user_id'], ['client_id' => $client_id], 10);

// Récupérer les statistiques financières
$total_invoices = $client['total_invoices'] ?? 0;
$total_paid = $client['total_paid'] ?? 0;

// Calculer les factures en retard
$overdue_invoices = \App\Models\Invoice::getOverdue($_SESSION['user_id']);
$overdue_for_client = array_filter($overdue_invoices, function($invoice) use ($client_id) {
    return $invoice['client_id'] == $client_id;
});

$breadcrumb = [
    ['title' => 'Clients', 'url' => '/clients'],
    ['title' => htmlspecialchars($client['name']), 'url' => '', 'active' => true]
];

$page_actions = [
    'left' => '
        <div class="btn-group">
            <a href="/clients/' . $client_id . '/edit" class="btn btn-primary">
                <i class="fas fa-edit me-1"></i>Éditer
            </a>
            <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" 
                    data-bs-toggle="dropdown" aria-expanded="false">
                <span class="visually-hidden">Actions supplémentaires</span>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/invoices/create?client_id=' . $client_id . '">
                    <i class="fas fa-file-invoice me-2"></i>Créer une facture
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" onclick="sendWelcomeEmail()">
                    <i class="fas fa-envelope me-2"></i>Envoyer un email
                </a></li>
                <li><a class="dropdown-item" href="#" onclick="duplicateClient()">
                    <i class="fas fa-copy me-2"></i>Dupliquer
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="#" onclick="confirmDeleteClient()">
                    <i class="fas fa-trash me-2"></i>Supprimer
                </a></li>
            </ul>
        </div>
    ',
    'right' => '
        <a href="/clients" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Retour à la liste
        </a>
    '
];
?>

<?php ob_start(); ?>

<div class="row">
    <!-- Informations du client -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body">
                <!-- Avatar et nom -->
                <div class="text-center mb-4">
                    <div class="avatar mb-3">
                        <?php 
                        $initials = '';
                        $nameParts = explode(' ', $client['name']);
                        foreach ($nameParts as $part) {
                            $initials .= strtoupper(substr($part, 0, 1));
                            if (strlen($initials) >= 2) break;
                        }
                        ?>
                        <div class="avatar-placeholder rounded-circle d-inline-flex align-items-center justify-content-center 
                            <?php echo $client['client_type'] == 'company' ? 'bg-info' : 'bg-primary'; ?>"
                            style="width: 100px; height: 100px; color: white; font-size: 2.5rem;">
                            <?php echo $initials; ?>
                        </div>
                    </div>
                    <h3 class="mb-1"><?php echo htmlspecialchars($client['name']); ?></h3>
                    <div class="mb-3">
                        <span class="badge <?php echo $client['client_type'] == 'company' ? 'bg-info' : 'bg-primary'; ?>">
                            <?php echo $client['client_type'] == 'company' ? 'Entreprise' : 'Particulier'; ?>
                        </span>
                        <span class="badge <?php echo $client['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                            <?php echo $client['status'] == 'active' ? 'Actif' : 'Inactif'; ?>
                        </span>
                    </div>
                </div>
                
                <!-- Informations de contact -->
                <div class="contact-info mb-4">
                    <h6 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-address-card me-2"></i>Coordonnées
                    </h6>
                    
                    <?php if ($client['email']): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Email</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                <a href="mailto:<?php echo htmlspecialchars($client['email']); ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($client['email']); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($client['phone']): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Téléphone</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone text-muted me-2"></i>
                                <a href="tel:<?php echo htmlspecialchars($client['phone']); ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($client['phone']); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($client['address'] || $client['city']): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Adresse</small>
                            <div class="d-flex align-items-start">
                                <i class="fas fa-map-marker-alt text-muted me-2 mt-1"></i>
                                <div>
                                    <?php if ($client['address']): ?>
                                        <div><?php echo nl2br(htmlspecialchars($client['address'])); ?></div>
                                    <?php endif; ?>
                                    <?php if ($client['city']): ?>
                                        <div>
                                            <?php echo htmlspecialchars($client['city']); ?>
                                            <?php if ($client['country']): ?>
                                                , <?php echo htmlspecialchars($client['country']); ?>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($client['tax_id']): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Numéro fiscal</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-id-card text-muted me-2"></i>
                                <?php echo htmlspecialchars($client['tax_id']); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($client['vat_number']): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Numéro de TVA</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-percent text-muted me-2"></i>
                                <?php echo htmlspecialchars($client['vat_number']); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Informations commerciales -->
                <div class="commercial-info">
                    <h6 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-chart-line me-2"></i>Informations commerciales
                    </h6>
                    
                    <div class="row">
                        <div class="col-6 mb-3">
                            <small class="text-muted d-block">Délai de paiement</small>
                            <strong><?php echo $client['payment_terms'] ?? 30; ?> jours</strong>
                        </div>
                        
                        <div class="col-6 mb-3">
                            <small class="text-muted d-block">Devise préférée</small>
                            <strong><?php echo $client['currency'] ?? 'XOF'; ?></strong>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <small class="text-muted d-block">Membre depuis</small>
                        <strong><?php echo date('d/m/Y', strtotime($client['created_at'])); ?></strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Actions rapides -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Actions rapides</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/invoices/create?client_id=<?php echo $client_id; ?>" class="btn btn-primary">
                        <i class="fas fa-file-invoice me-2"></i>Créer une facture
                    </a>
                    <a href="/clients/<?php echo $client_id; ?>/edit" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>Modifier le client
                    </a>
                    <button type="button" class="btn btn-outline-info" onclick="sendWelcomeEmail()">
                        <i class="fas fa-envelope me-2"></i>Envoyer un email
                    </button>
                    <button type="button" class="btn btn-outline-warning" onclick="duplicateClient()">
                        <i class="fas fa-copy me-2"></i>Dupliquer le client
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistiques et factures -->
    <div class="col-md-8">
        <!-- Statistiques financières -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted mb-1">Total factures</h6>
                                <h3 class="mb-0"><?php echo $total_invoices; ?></h3>
                            </div>
                            <div class="card-icon text-primary">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted mb-1">Montant total</h6>
                                <h3 class="mb-0"><?php echo \App\Helpers\InvoiceHelper::formatCurrency($total_paid); ?></h3>
                            </div>
                            <div class="card-icon text-success">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card dashboard-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted mb-1">Factures en retard</h6>
                                <h3 class="mb-0"><?php echo count($overdue_for_client); ?></h3>
                            </div>
                            <div class="card-icon text-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Factures récentes -->
        <div class="card mb-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Factures récentes</h6>
                <a href="/invoices?client_id=<?php echo $client_id; ?>" class="btn btn-sm btn-outline-primary">
                    Voir toutes
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($invoices)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                        <h5>Aucune facture</h5>
                        <p class="text-muted">Ce client n'a pas encore de facture.</p>
                        <a href="/invoices/create?client_id=<?php echo $client_id; ?>" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i>Créer une première facture
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>N° Facture</th>
                                    <th>Date</th>
                                    <th>Échéance</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th width="100">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($invoices as $invoice): ?>
                                    <?php
                                    $status_badge = \App\Helpers\InvoiceHelper::getStatusBadge($invoice['status']);
                                    $is_overdue = $invoice['status'] == 'sent' && 
                                                 strtotime($invoice['due_date']) < time() && 
                                                 $invoice['balance_due'] > 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($invoice['invoice_number']); ?></strong>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($invoice['issue_date'])); ?>
                                        </td>
                                        <td>
                                            <?php if ($invoice['due_date']): ?>
                                                <span class="<?php echo $is_overdue ? 'text-danger' : ''; ?>">
                                                    <?php echo date('d/m/Y', strtotime($invoice['due_date'])); ?>
                                                    <?php if ($is_overdue): ?>
                                                        <br><small class="badge bg-danger">En retard</small>
                                                    <?php endif; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo \App\Helpers\InvoiceHelper::formatCurrency($invoice['total']); ?></strong>
                                            <?php if ($invoice['balance_due'] > 0): ?>
                                                <br>
                                                <small class="text-muted">
                                                    Reste: <?php echo \App\Helpers\InvoiceHelper::formatCurrency($invoice['balance_due']); ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo $status_badge; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="/invoices/<?php echo $invoice['id']; ?>" 
                                                   class="btn btn-outline-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="/invoices/<?php echo $invoice['id']; ?>/pdf" 
                                                   class="btn btn-outline-secondary" title="PDF">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Notes -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Notes</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($client['notes'])): ?>
                    <div class="notes-content">
                        <?php echo nl2br(htmlspecialchars($client['notes'])); ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Aucune note pour ce client.</p>
                <?php endif; ?>
                
                <hr>
                
                <!-- Ajouter une note -->
                <form id="addNoteForm" class="mt-3">
                    <input type="hidden" name="client_id" value="<?php echo $client_id; ?>">
                    <div class="mb-3">
                        <label for="new_note" class="form-label">Ajouter une note</label>
                        <textarea class="form-control" id="new_note" name="note" rows="3" 
                                  placeholder="Ajouter une note supplémentaire..."></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i>Ajouter la note
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Activités récentes -->
        <div class="card mt-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-history me-2"></i>Activités récentes</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    // Simuler des activités (dans un vrai projet, vous auriez une table d'activités)
                    $activities = [
                        ['date' => date('Y-m-d H:i:s', strtotime('-1 hour')), 
                         'action' => 'Facture créée', 
                         'details' => 'Facture INV-2024-001 créée'],
                        ['date' => date('Y-m-d H:i:s', strtotime('-1 day')), 
                         'action' => 'Email envoyé', 
                         'details' => 'Email de bienvenue envoyé'],
                        ['date' => date('Y-m-d H:i:s', strtotime('-3 days')), 
                         'action' => 'Client mis à jour', 
                         'details' => 'Informations de contact modifiées'],
                        ['date' => date('Y-m-d H:i:s', strtotime('-1 week')), 
                         'action' => 'Client créé', 
                         'details' => 'Fiche client créée']
                    ];
                    ?>
                    
                    <?php foreach ($activities as $activity): ?>
                        <div class="timeline-item mb-3">
                            <div class="d-flex">
                                <div class="timeline-marker">
                                    <i class="fas fa-circle"></i>
                                </div>
                                <div class="timeline-content ms-3">
                                    <div class="d-flex justify-content-between">
                                        <strong><?php echo $activity['action']; ?></strong>
                                        <small class="text-muted">
                                            <?php echo date('d/m/Y H:i', strtotime($activity['date'])); ?>
                                        </small>
                                    </div>
                                    <p class="mb-0 text-muted"><?php echo $activity['details']; ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'envoi d'email -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="emailModalLabel">Envoyer un email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="emailForm">
                    <input type="hidden" name="client_id" value="<?php echo $client_id; ?>">
                    
                    <div class="mb-3">
                        <label for="email_subject" class="form-label">Sujet</label>
                        <input type="text" class="form-control" id="email_subject" name="subject" 
                               value="Bienvenue chez InvoicePro" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email_message" class="form-label">Message</label>
                        <textarea class="form-control" id="email_message" name="message" rows="6" required>
Cher(e) <?php echo htmlspecialchars($client['name']); ?>,

Nous sommes ravis de vous compter parmi nos clients.

Cordialement,
L'équipe InvoicePro
                        </textarea>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="send_copy" name="send_copy">
                            <label class="form-check-label" for="send_copy">
                                M'envoyer une copie
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="sendEmail()">Envoyer</button>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php include __DIR__ . '/../layouts/main.php'; ?>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 9px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #e9ecef;
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 0;
    color: #4361ee;
}

.timeline-content {
    flex: 1;
}

.avatar-placeholder {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.contact-info i {
    width: 20px;
}
</style>

<script>
$(document).ready(function() {
    // Gestion de l'ajout de note
    $('#addNoteForm').submit(function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        $.ajax({
            url: '/api/clients/<?php echo $client_id; ?>/notes',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                showLoading();
            },
            success: function(response) {
                showToast('success', 'Succès', 'Note ajoutée avec succès');
                $('#new_note').val('');
                // Recharger la page pour afficher la nouvelle note
                setTimeout(function() {
                    location.reload();
                }, 1000);
            },
            error: function(xhr) {
                showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de l\'ajout de la note');
            },
            complete: function() {
                hideLoading();
            }
        });
    });
});

function sendWelcomeEmail() {
    $('#emailModal').modal('show');
}

function sendEmail() {
    const formData = new FormData(document.getElementById('emailForm'));
    
    $.ajax({
        url: '/api/clients/<?php echo $client_id; ?>/send-email',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $('#emailModal').modal('hide');
            showLoading();
        },
        success: function(response) {
            showToast('success', 'Succès', 'Email envoyé avec succès');
        },
        error: function(xhr) {
            showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de l\'envoi de l\'email');
        },
        complete: function() {
            hideLoading();
        }
    });
}

function duplicateClient() {
    showConfirm('Dupliquer le client', 
        'Êtes-vous sûr de vouloir dupliquer le client <strong><?php echo addslashes($client['name']); ?></strong> ?',
        function() {
            $.ajax({
                url: '/api/clients/<?php echo $client_id; ?>/duplicate',
                method: 'POST',
                headers: {
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    showLoading();
                },
                success: function(response) {
                    showToast('success', 'Succès', 'Client dupliqué avec succès');
                    setTimeout(function() {
                        window.location.href = '/clients/' + response.id;
                    }, 1500);
                },
                error: function(xhr) {
                    showToast('error', 'Erreur', xhr.responseJSON?.message || 'Erreur lors de la duplication');
                },
                complete: function() {
                    hideLoading();
                }
            });
        }
    );
}

function confirmDeleteClient() {
    showConfirm('Supprimer le client', 
        'Êtes-vous sûr de vouloir supprimer le client <strong><?php echo addslashes($client['name']); ?></strong> ? Cette action est irréversible.',
        function() {
            deleteClient();
        }
    );
}

function deleteClient() {
    $.ajax({
        url: '/api/clients/<?php echo $client_id; ?>',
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
                window.location.href = '/clients';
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
</script>
