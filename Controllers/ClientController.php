<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Client;
use App\Models\Invoice;

class ClientController extends Controller
{
    public function index()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $page = $_GET['page'] ?? 1;
        $limit = 15;
        $offset = ($page - 1) * $limit;
        
        // Filtres
        $search = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? '';
        $status = $_GET['status'] ?? 'active';
        
        // Récupérer les clients avec filtres
        $clients = Client::getFiltered($userId, $search, $type, $status, $limit, $offset);
        
        // Compter le total
        $total = Client::countFiltered($userId, $search, $type, $status);
        $totalPages = ceil($total / $limit);
        
        // Statistiques pour chaque client
        foreach ($clients as &$client) {
            $client['invoice_count'] = Invoice::countByClient($client['id']);
            $client['total_purchases'] = Invoice::totalByClient($client['id']);
            $client['last_purchase'] = Invoice::lastByClient($client['id']);
        }
        
        $data = [
            'clients' => $clients,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'status' => $status
            ],
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_items' => $total,
                'limit' => $limit
            ],
            'client_types' => [
                '' => 'Tous les types',
                'individual' => 'Particulier',
                'company' => 'Entreprise'
            ],
            'statuses' => [
                'active' => 'Actif',
                'inactive' => 'Inactif'
            ],
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('clients/index', $data);
    }
    
    public function create()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Valider les données
            $errors = $this->validateClient($_POST);
            
            if (!empty($errors)) {
                $this->view('clients/create', [
                    'errors' => $errors,
                    'old' => $_POST
                ]);
                return;
            }
            
            // Préparer les données
            $clientData = [
                'user_id' => $_SESSION['user_id'],
                'client_type' => $this->sanitize($_POST['client_type']),
                'name' => $this->sanitize($_POST['name']),
                'email' => $this->sanitize($_POST['email']),
                'phone' => $this->sanitize($_POST['phone']),
                'address' => $this->sanitize($_POST['address']),
                'city' => $this->sanitize($_POST['city']),
                'country' => $this->sanitize($_POST['country'] ?? 'CI'),
                'tax_id' => $this->sanitize($_POST['tax_id'] ?? ''),
                'vat_number' => $this->sanitize($_POST['vat_number'] ?? ''),
                'payment_terms' => intval($_POST['payment_terms'] ?? 30),
                'notes' => $this->sanitize($_POST['notes'] ?? ''),
                'status' => 'active'
            ];
            
            // Créer le client
            $clientId = Client::create($clientData);
            
            if ($clientId) {
                // Journaliser
                $this->logActivity($_SESSION['user_id'], 'client_create', "Client créé: {$clientData['name']}");
                
                $this->session->setFlash('success', 'Client créé avec succès !');
                $this->redirect('/clients');
            } else {
                $this->session->setFlash('error', 'Erreur lors de la création du client.');
                $this->view('clients/create', ['old' => $_POST]);
            }
        } else {
            $this->view('clients/create');
        }
    }
    
    public function show($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer le client avec vérification d'accès
        $client = Client::findById($id, $userId);
        
        if (!$client) {
            $this->session->setFlash('error', 'Client non trouvé ou accès non autorisé.');
            $this->redirect('/clients');
        }
        
        // Récupérer les factures du client
        $invoices = Invoice::findByClient($id);
        
        // Statistiques
        $stats = [
            'total_invoices' => count($invoices),
            'total_paid' => Invoice::totalPaidByClient($id),
            'total_pending' => Invoice::totalPendingByClient($id),
            'average_invoice' => Invoice::averageByClient($id)
        ];
        
        // Derniers paiements
        $recentPayments = Invoice::recentPaymentsByClient($id, 5);
        
        $data = [
            'client' => $client,
            'invoices' => $invoices,
            'stats' => $stats,
            'recent_payments' => $recentPayments,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('clients/view', $data);
    }
    
    public function edit($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer le client avec vérification d'accès
        $client = Client::findById($id, $userId);
        
        if (!$client) {
            $this->session->setFlash('error', 'Client non trouvé ou accès non autorisé.');
            $this->redirect('/clients');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Valider les données
            $errors = $this->validateClient($_POST, $id);
            
            if (!empty($errors)) {
                $this->view('clients/edit', [
                    'client' => $client,
                    'errors' => $errors,
                    'old' => $_POST
                ]);
                return;
            }
            
            // Préparer les données de mise à jour
            $clientData = [
                'client_type' => $this->sanitize($_POST['client_type']),
                'name' => $this->sanitize($_POST['name']),
                'email' => $this->sanitize($_POST['email']),
                'phone' => $this->sanitize($_POST['phone']),
                'address' => $this->sanitize($_POST['address']),
                'city' => $this->sanitize($_POST['city']),
                'country' => $this->sanitize($_POST['country']),
                'tax_id' => $this->sanitize($_POST['tax_id'] ?? ''),
                'vat_number' => $this->sanitize($_POST['vat_number'] ?? ''),
                'payment_terms' => intval($_POST['payment_terms'] ?? 30),
                'notes' => $this->sanitize($_POST['notes'] ?? ''),
                'status' => $this->sanitize($_POST['status'] ?? 'active')
            ];
            
            // Mettre à jour le client
            if (Client::update($id, $clientData)) {
                // Journaliser
                $this->logActivity($userId, 'client_update', "Client mis à jour: {$clientData['name']}");
                
                $this->session->setFlash('success', 'Client mis à jour avec succès !');
                $this->redirect("/clients/$id");
            } else {
                $this->session->setFlash('error', 'Erreur lors de la mise à jour du client.');
                $this->view('clients/edit', ['client' => $client, 'old' => $_POST]);
            }
        } else {
            $this->view('clients/edit', ['client' => $client]);
        }
    }
    
    public function update($id)
    {
        // Cette méthode est gérée par edit()
        $this->edit($id);
    }
    
    public function destroy($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/clients');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès
        $client = Client::findById($id, $userId);
        
        if (!$client) {
            $this->session->setFlash('error', 'Client non trouvé ou accès non autorisé.');
            $this->redirect('/clients');
        }
        
        // Vérifier s'il y a des factures associées
        $invoiceCount = Invoice::countByClient($id);
        
        if ($invoiceCount > 0) {
            $this->session->setFlash('error', "Impossible de supprimer ce client car $invoiceCount facture(s) y sont associée(s).");
            $this->redirect("/clients/$id");
        }
        
        // Supprimer le client
        if (Client::delete($id)) {
            // Journaliser
            $this->logActivity($userId, 'client_delete', "Client supprimé: {$client['name']}");
            
            $this->session->setFlash('success', 'Client supprimé avec succès.');
        } else {
            $this->session->setFlash('error', 'Erreur lors de la suppression du client.');
        }
        
        $this->redirect('/clients');
    }
    
    public function toggleStatus($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/clients');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès
        $client = Client::findById($id, $userId);
        
        if (!$client) {
            $this->json(['error' => 'Client non trouvé'], 404);
        }
        
        $newStatus = $client['status'] === 'active' ? 'inactive' : 'active';
        
        if (Client::updateStatus($id, $newStatus)) {
            // Journaliser
            $action = $newStatus === 'active' ? 'client_activate' : 'client_deactivate';
            $this->logActivity($userId, $action, "Client {$newStatus}: {$client['name']}");
            
            $this->json(['success' => true, 'new_status' => $newStatus]);
        } else {
            $this->json(['error' => 'Erreur lors de la mise à jour du statut'], 500);
        }
    }
    
    public function search()
    {
        $this->requireLogin();
        
        $query = $_GET['q'] ?? '';
        $exclude = $_GET['exclude'] ?? '';
        
        if (strlen($query) < 2) {
            $this->json([]);
        }
        
        $userId = $_SESSION['user_id'];
        $clients = Client::search($userId, $query, $exclude);
        
        $this->json($clients);
    }
    
    public function export()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $format = $_GET['format'] ?? 'csv';
        
        // Récupérer tous les clients
        $clients = Client::findByUser($userId, 0, 1000); // Limite à 1000 pour l'export
        
        if (empty($clients)) {
            $this->session->setFlash('error', 'Aucun client à exporter.');
            $this->redirect('/clients');
        }
        
        switch ($format) {
            case 'csv':
                $this->exportClientsCSV($clients);
                break;
                
            case 'vcard':
                $this->exportClientsVCard($clients);
                break;
                
            default:
                $this->session->setFlash('error', 'Format d\'export non supporté.');
                $this->redirect('/clients');
        }
    }
    
    public function import()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_OK) {
                $this->session->setFlash('error', 'Erreur lors du téléchargement du fichier.');
                $this->redirect('/clients/import');
            }
            
            $file = $_FILES['file'];
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if (!in_array($extension, ['csv', 'xlsx', 'xls'])) {
                $this->session->setFlash('error', 'Format de fichier non supporté. Utilisez CSV, XLSX ou XLS.');
                $this->redirect('/clients/import');
            }
            
            $userId = $_SESSION['user_id'];
            $imported = 0;
            $errors = [];
            
            try {
                if ($extension === 'csv') {
                    $imported = $this->importCSV($file['tmp_name'], $userId, $errors);
                } else {
                    $imported = $this->importExcel($file['tmp_name'], $userId, $errors);
                }
                
                if ($imported > 0) {
                    $message = "$imported client(s) importé(s) avec succès.";
                    
                    if (!empty($errors)) {
                        $message .= " " . count($errors) . " erreur(s) lors de l'import.";
                        // Sauvegarder les erreurs dans un fichier log
                        $this->saveImportErrors($errors);
                    }
                    
                    $this->session->setFlash('success', $message);
                } else {
                    $this->session->setFlash('error', 'Aucun client importé. Vérifiez le format du fichier.');
                }
                
            } catch (\Exception $e) {
                $this->session->setFlash('error', 'Erreur lors de l\'import: ' . $e->getMessage());
            }
            
            $this->redirect('/clients');
        }
        
        $this->view('clients/import');
    }
    
    private function validateClient($data, $clientId = null)
    {
        $errors = [];
        
        // Validation du nom
        if (empty(trim($data['name']))) {
            $errors['name'] = 'Le nom est requis.';
        } elseif (strlen(trim($data['name'])) < 2) {
            $errors['name'] = 'Le nom doit contenir au moins 2 caractères.';
        }
        
        // Validation de l'email
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format d\'email invalide.';
        }
        
        // Validation du téléphone
        if (!empty($data['phone']) && !preg_match('/^[\d\s\-\+\(\)]{8,20}$/', $data['phone'])) {
            $errors['phone'] = 'Format de téléphone invalide.';
        }
        
        // Vérifier l'unicité de l'email
        if (!empty($data['email'])) {
            $existing = Client::findByEmail($data['email'], $_SESSION['user_id']);
            if ($existing && $existing['id'] != $clientId) {
                $errors['email'] = 'Cet email est déjà utilisé par un autre client.';
            }
        }
        
        return $errors;
    }
    
    private function exportClientsCSV($clients)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="clients-' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // En-têtes
        fputcsv($output, [
            'Type', 'Nom', 'Email', 'Téléphone', 'Adresse', 'Ville', 'Pays',
            'N° Fiscal', 'TVA', 'Conditions paiement (jours)', 'Notes', 'Statut'
        ]);
        
        // Données
        foreach ($clients as $client) {
            fputcsv($output, [
                $client['client_type'],
                $client['name'],
                $client['email'],
                $client['phone'],
                $client['address'],
                $client['city'],
                $client['country'],
                $client['tax_id'],
                $client['vat_number'],
                $client['payment_terms'],
                $client['notes'],
                $client['status']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function exportClientsVCard($clients)
    {
        header('Content-Type: text/vcard; charset=utf-8');
        header('Content-Disposition: attachment; filename="clients-' . date('Y-m-d') . '.vcf"');
        
        $vcards = '';
        
        foreach ($clients as $client) {
            $vcard = "BEGIN:VCARD\n";
            $vcard .= "VERSION:3.0\n";
            $vcard .= "FN:" . $client['name'] . "\n";
            
            if (!empty($client['email'])) {
                $vcard .= "EMAIL:" . $client['email'] . "\n";
            }
            
            if (!empty($client['phone'])) {
                $vcard .= "TEL:" . preg_replace('/\D/', '', $client['phone']) . "\n";
            }
            
            if (!empty($client['address'])) {
                $vcard .= "ADR:;;" . $client['address'] . ";" . $client['city'] . ";;;" . $client['country'] . "\n";
            }
            
            if (!empty($client['company_name'])) {
                $vcard .= "ORG:" . $client['company_name'] . "\n";
            }
            
            $vcard .= "NOTE:" . str_replace("\n", "\\n", $client['notes'] ?? '') . "\n";
            $vcard .= "END:VCARD\n\n";
            
            $vcards .= $vcard;
        }
        
        echo $vcards;
        exit;
    }
    
    private function importCSV($filePath, $userId, &$errors)
    {
        $imported = 0;
        $row = 1;
        
        if (($handle = fopen($filePath, "r")) !== FALSE) {
            // Lire l'en-tête
            $headers = fgetcsv($handle, 1000, ",");
            
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row++;
                $num = count($data);
                
                if ($num < 2) {
                    $errors[] = "Ligne $row: Pas assez de colonnes.";
                    continue;
                }
                
                // Mapper les données
                $clientData = [
                    'user_id' => $userId,
                    'client_type' => $data[0] ?? 'individual',
                    'name' => $data[1] ?? '',
                    'email' => $data[2] ?? '',
                    'phone' => $data[3] ?? '',
                    'address' => $data[4] ?? '',
                    'city' => $data[5] ?? '',
                    'country' => $data[6] ?? 'CI',
                    'tax_id' => $data[7] ?? '',
                    'vat_number' => $data[8] ?? '',
                    'payment_terms' => intval($data[9] ?? 30),
                    'notes' => $data[10] ?? '',
                    'status' => 'active'
                ];
                
                // Valider et sauvegarder
                $validationErrors = $this->validateClient($clientData);
                
                if (empty($validationErrors)) {
                    if (Client::create($clientData)) {
                        $imported++;
                    } else {
                        $errors[] = "Ligne $row: Erreur lors de l'import.";
                    }
                } else {
                    $errors[] = "Ligne $row: " . implode(', ', $validationErrors);
                }
            }
            
            fclose($handle);
        }
        
        return $imported;
    }
    
    private function importExcel($filePath, $userId, &$errors)
    {
        // À implémenter avec PHPSpreadsheet
        // Pour l'instant, on redirige vers CSV
        return $this->importCSV($filePath, $userId, $errors);
    }
    
    private function saveImportErrors($errors)
    {
        $logFile = dirname(__DIR__, 2) . "/storage/logs/import_errors_" . date('Y-m-d') . ".log";
        $content = "=== Import errors " . date('Y-m-d H:i:s') . " ===\n";
        
        foreach ($errors as $error) {
            $content .= $error . "\n";
        }
        
        file_put_contents($logFile, $content, FILE_APPEND);
    }
    
    private function logActivity($userId, $action, $description)
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $stmt = $this->db->prepare("
            INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([$userId, $action, $description, $ip, $userAgent]);
    }
}
