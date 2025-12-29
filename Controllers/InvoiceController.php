<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\Product;
use App\Models\Payment;
use App\Helpers\PDFHelper;
use App\Helpers\EmailHelper;
use App\Helpers\InvoiceHelper;

class InvoiceController extends Controller
{
    public function index()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $page = $_GET['page'] ?? 1;
        $limit = 15;
        $offset = ($page - 1) * $limit;
        
        // Filtres
        $status = $_GET['status'] ?? '';
        $clientId = $_GET['client_id'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';
        $search = $_GET['search'] ?? '';
        
        // Récupérer les factures avec filtres
        $invoices = Invoice::getFiltered(
            $userId, 
            $status, 
            $clientId, 
            $dateFrom, 
            $dateTo, 
            $search, 
            $limit, 
            $offset
        );
        
        // Compter le total pour la pagination
        $total = Invoice::countFiltered(
            $userId, 
            $status, 
            $clientId, 
            $dateFrom, 
            $dateTo, 
            $search
        );
        
        $totalPages = ceil($total / $limit);
        
        // Récupérer tous les clients pour le filtre
        $clients = Client::findByUser($userId);
        
        $data = [
            'invoices' => $invoices,
            'clients' => $clients,
            'statuses' => [
                '' => 'Tous les statuts',
                'draft' => 'Brouillon',
                'sent' => 'Envoyée',
                'paid' => 'Payée',
                'partial' => 'Partiellement payée',
                'overdue' => 'En retard',
                'cancelled' => 'Annulée'
            ],
            'filters' => [
                'status' => $status,
                'client_id' => $clientId,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'search' => $search
            ],
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_items' => $total,
                'limit' => $limit
            ],
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('invoices/list', $data);
    }
    
    public function create()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer les clients et produits
        $clients = Client::findByUser($userId);
        $products = Product::findByUser($userId);
        
        // Générer un numéro de facture temporaire pour l'affichage
        $tempInvoiceNumber = InvoiceHelper::generateInvoiceNumber($userId);
        
        // Récupérer les paramètres par défaut
        $defaultTaxRate = $_ENV['DEFAULT_TAX_RATE'] ?? 18;
        $defaultPaymentTerms = 30; // jours
        
        $data = [
            'clients' => $clients,
            'products' => $products,
            'temp_invoice_number' => $tempInvoiceNumber,
            'default_tax_rate' => $defaultTaxRate,
            'default_payment_terms' => $defaultPaymentTerms,
            'today' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime("+$defaultPaymentTerms days")),
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('invoices/create', $data);
    }
    
    public function store()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/invoices/create');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Valider les données
        $errors = $this->validateInvoice($_POST);
        
        if (!empty($errors)) {
            $this->session->setFlash('error', 'Veuillez corriger les erreurs dans le formulaire.');
            $this->view('invoices/create', [
                'errors' => $errors,
                'old' => $_POST,
                'clients' => Client::findByUser($userId),
                'products' => Product::findByUser($userId)
            ]);
            return;
        }
        
        // Préparer les données de la facture
        $invoiceData = [
            'user_id' => $userId,
            'client_id' => $this->sanitize($_POST['client_id']),
            'invoice_number' => $this->sanitize($_POST['invoice_number']),
            'reference' => $this->sanitize($_POST['reference'] ?? ''),
            'issue_date' => $this->sanitize($_POST['issue_date']),
            'due_date' => $this->sanitize($_POST['due_date']) ?: null,
            'currency' => $this->sanitize($_POST['currency'] ?? 'XOF'),
            'notes' => $this->sanitize($_POST['notes'] ?? ''),
            'terms' => $this->sanitize($_POST['terms'] ?? ''),
            'footer' => $this->sanitize($_POST['footer'] ?? '')
        ];
        
        // Calculer les totaux à partir des items
        $items = json_decode($_POST['items'], true);
        
        if (empty($items)) {
            $this->session->setFlash('error', 'La facture doit contenir au moins un article.');
            $this->redirect('/invoices/create');
        }
        
        $calculations = InvoiceHelper::calculateTotals($items);
        
        $invoiceData['subtotal'] = $calculations['subtotal'];
        $invoiceData['tax_amount'] = $calculations['tax_amount'];
        $invoiceData['discount_amount'] = $calculations['discount_amount'] ?? 0;
        $invoiceData['total'] = $calculations['total'];
        $invoiceData['balance_due'] = $calculations['total'];
        
        // Déterminer le statut
        $invoiceData['status'] = $_POST['save_as_draft'] ? 'draft' : 'sent';
        
        try {
            // Commencer une transaction
            $this->db->beginTransaction();
            
            // Créer la facture
            $invoiceId = Invoice::create($invoiceData);
            
            if (!$invoiceId) {
                throw new \Exception("Erreur lors de la création de la facture.");
            }
            
            // Ajouter les items
            foreach ($items as $index => $item) {
                $itemData = [
                    'invoice_id' => $invoiceId,
                    'description' => $this->sanitize($item['description']),
                    'quantity' => floatval($item['quantity']),
                    'unit_price' => floatval($item['unit_price']),
                    'tax_rate' => floatval($item['tax_rate']),
                    'order_index' => $index
                ];
                
                if (!empty($item['product_id'])) {
                    $itemData['product_id'] = intval($item['product_id']);
                }
                
                // Calculer le total de la ligne
                $lineTotal = $itemData['quantity'] * $itemData['unit_price'];
                $lineTax = $lineTotal * ($itemData['tax_rate'] / 100);
                $itemData['total'] = $lineTotal + $lineTax;
                $itemData['tax_amount'] = $lineTax;
                
                if (!Invoice::addItem($itemData)) {
                    throw new \Exception("Erreur lors de l'ajout d'un article.");
                }
            }
            
            // Si ce n'est pas un brouillon, générer et envoyer le PDF
            if ($invoiceData['status'] === 'sent') {
                // Générer le PDF
                $invoice = Invoice::findById($invoiceId);
                $client = Client::findById($invoiceData['client_id']);
                
                $pdfHelper = new PDFHelper();
                $pdfContent = $pdfHelper->generateInvoice($invoice, $client);
                
                // Sauvegarder le PDF
                $pdfPath = "invoices/facture-{$invoiceData['invoice_number']}.pdf";
                $fullPath = dirname(__DIR__, 2) . "/public/uploads/$pdfPath";
                
                file_put_contents($fullPath, $pdfContent);
                
                // Mettre à jour le chemin du PDF
                Invoice::updatePdfPath($invoiceId, $pdfPath);
                
                // Envoyer par email si demandé
                if (isset($_POST['send_email']) && $client['email']) {
                    $this->sendInvoiceEmail($invoiceId, $client['email'], $pdfContent);
                    $invoiceData['sent_via'] = 'email';
                } else {
                    $invoiceData['sent_via'] = 'manual';
                }
                
                $invoiceData['sent_at'] = date('Y-m-d H:i:s');
            }
            
            // Valider la transaction
            $this->db->commit();
            
            // Journaliser l'action
            $this->logActivity($userId, 'invoice_create', "Facture créée: {$invoiceData['invoice_number']}");
            
            $this->session->setFlash('success', 'Facture créée avec succès !');
            $this->redirect("/invoices/$invoiceId");
            
        } catch (\Exception $e) {
            // Annuler la transaction en cas d'erreur
            $this->db->rollBack();
            
            $this->session->setFlash('error', 'Erreur: ' . $e->getMessage());
            $this->redirect('/invoices/create');
        }
    }
    
    public function show($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer la facture avec vérification d'accès
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        // Récupérer les détails
        $invoice['items'] = Invoice::getItems($id);
        $client = Client::findById($invoice['client_id']);
        $payments = Payment::findByInvoice($id);
        
        // Formater les montants
        $invoiceHelper = new InvoiceHelper();
        
        $data = [
            'invoice' => $invoice,
            'client' => $client,
            'payments' => $payments,
            'invoiceHelper' => $invoiceHelper,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('invoices/view', $data);
    }
    
    public function edit($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer la facture avec vérification d'accès
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        // Vérifier que la facture est modifiable (brouillon seulement)
        if ($invoice['status'] !== 'draft') {
            $this->session->setFlash('error', 'Seules les factures en brouillon peuvent être modifiées.');
            $this->redirect("/invoices/$id");
        }
        
        $invoice['items'] = Invoice::getItems($id);
        
        // Récupérer les clients et produits
        $clients = Client::findByUser($userId);
        $products = Product::findByUser($userId);
        
        $data = [
            'invoice' => $invoice,
            'clients' => $clients,
            'products' => $products,
            'default_tax_rate' => $_ENV['DEFAULT_TAX_RATE'] ?? 18,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('invoices/edit', $data);
    }
    
    public function update($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("/invoices/$id/edit");
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès et le statut
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice || $invoice['status'] !== 'draft') {
            $this->session->setFlash('error', 'Facture non modifiable.');
            $this->redirect('/invoices');
        }
        
        // Valider les données
        $errors = $this->validateInvoice($_POST);
        
        if (!empty($errors)) {
            $this->session->setFlash('error', 'Veuillez corriger les erreurs dans le formulaire.');
            $this->redirect("/invoices/$id/edit");
        }
        
        // Préparer les données de mise à jour
        $invoiceData = [
            'client_id' => $this->sanitize($_POST['client_id']),
            'reference' => $this->sanitize($_POST['reference'] ?? ''),
            'issue_date' => $this->sanitize($_POST['issue_date']),
            'due_date' => $this->sanitize($_POST['due_date']) ?: null,
            'notes' => $this->sanitize($_POST['notes'] ?? ''),
            'terms' => $this->sanitize($_POST['terms'] ?? ''),
            'footer' => $this->sanitize($_POST['footer'] ?? '')
        ];
        
        // Calculer les nouveaux totaux
        $items = json_decode($_POST['items'], true);
        $calculations = InvoiceHelper::calculateTotals($items);
        
        $invoiceData['subtotal'] = $calculations['subtotal'];
        $invoiceData['tax_amount'] = $calculations['tax_amount'];
        $invoiceData['total'] = $calculations['total'];
        $invoiceData['balance_due'] = $calculations['total'];
        
        // Déterminer le nouveau statut
        $newStatus = $_POST['save_as_draft'] ? 'draft' : 'sent';
        $invoiceData['status'] = $newStatus;
        
        try {
            $this->db->beginTransaction();
            
            // Mettre à jour la facture
            if (!Invoice::update($id, $invoiceData)) {
                throw new \Exception("Erreur lors de la mise à jour de la facture.");
            }
            
            // Supprimer les anciens items
            Invoice::deleteItems($id);
            
            // Ajouter les nouveaux items
            foreach ($items as $index => $item) {
                $itemData = [
                    'invoice_id' => $id,
                    'description' => $this->sanitize($item['description']),
                    'quantity' => floatval($item['quantity']),
                    'unit_price' => floatval($item['unit_price']),
                    'tax_rate' => floatval($item['tax_rate']),
                    'order_index' => $index
                ];
                
                if (!empty($item['product_id'])) {
                    $itemData['product_id'] = intval($item['product_id']);
                }
                
                // Calculer le total de la ligne
                $lineTotal = $itemData['quantity'] * $itemData['unit_price'];
                $lineTax = $lineTotal * ($itemData['tax_rate'] / 100);
                $itemData['total'] = $lineTotal + $lineTax;
                $itemData['tax_amount'] = $lineTax;
                
                if (!Invoice::addItem($itemData)) {
                    throw new \Exception("Erreur lors de l'ajout d'un article.");
                }
            }
            
            // Si la facture est envoyée
            if ($newStatus === 'sent') {
                $client = Client::findById($invoiceData['client_id']);
                
                // Générer le PDF
                $pdfHelper = new PDFHelper();
                $updatedInvoice = Invoice::findById($id);
                $pdfContent = $pdfHelper->generateInvoice($updatedInvoice, $client);
                
                // Sauvegarder le PDF
                $pdfPath = "invoices/facture-{$updatedInvoice['invoice_number']}.pdf";
                $fullPath = dirname(__DIR__, 2) . "/public/uploads/$pdfPath";
                file_put_contents($fullPath, $pdfContent);
                
                // Mettre à jour le chemin du PDF
                Invoice::updatePdfPath($id, $pdfPath);
                
                // Envoyer par email si demandé
                if (isset($_POST['send_email']) && $client['email']) {
                    $this->sendInvoiceEmail($id, $client['email'], $pdfContent);
                    $sentVia = 'email';
                } else {
                    $sentVia = 'manual';
                }
                
                Invoice::markAsSent($id, $sentVia);
            }
            
            $this->db->commit();
            
            // Journaliser
            $this->logActivity($userId, 'invoice_update', "Facture mise à jour: {$invoice['invoice_number']}");
            
            $this->session->setFlash('success', 'Facture mise à jour avec succès !');
            $this->redirect("/invoices/$id");
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            
            $this->session->setFlash('error', 'Erreur: ' . $e->getMessage());
            $this->redirect("/invoices/$id/edit");
        }
    }
    
    public function destroy($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/invoices');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        // Empêcher la suppression de factures envoyées/validées
        if ($invoice['status'] !== 'draft') {
            $this->session->setFlash('error', 'Seules les factures en brouillon peuvent être supprimées.');
            $this->redirect("/invoices/$id");
        }
        
        try {
            // Supprimer la facture (cascade sur les items)
            if (Invoice::delete($id)) {
                // Journaliser
                $this->logActivity($userId, 'invoice_delete', "Facture supprimée: {$invoice['invoice_number']}");
                
                $this->session->setFlash('success', 'Facture supprimée avec succès.');
            } else {
                $this->session->setFlash('error', 'Erreur lors de la suppression de la facture.');
            }
        } catch (\Exception $e) {
            $this->session->setFlash('error', 'Erreur: ' . $e->getMessage());
        }
        
        $this->redirect('/invoices');
    }
    
    public function duplicate($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/invoices');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer la facture originale
        $originalInvoice = Invoice::findById($id, $userId);
        
        if (!$originalInvoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        // Générer un nouveau numéro de facture
        $newInvoiceNumber = InvoiceHelper::generateInvoiceNumber($userId);
        
        // Préparer les données de la nouvelle facture
        $invoiceData = [
            'user_id' => $userId,
            'client_id' => $originalInvoice['client_id'],
            'invoice_number' => $newInvoiceNumber,
            'reference' => $originalInvoice['reference'] . ' (Copie)',
            'issue_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+30 days')),
            'currency' => $originalInvoice['currency'],
            'subtotal' => $originalInvoice['subtotal'],
            'tax_amount' => $originalInvoice['tax_amount'],
            'total' => $originalInvoice['total'],
            'balance_due' => $originalInvoice['total'],
            'notes' => $originalInvoice['notes'],
            'terms' => $originalInvoice['terms'],
            'footer' => $originalInvoice['footer'],
            'status' => 'draft'
        ];
        
        try {
            $this->db->beginTransaction();
            
            // Créer la nouvelle facture
            $newInvoiceId = Invoice::create($invoiceData);
            
            if (!$newInvoiceId) {
                throw new \Exception("Erreur lors de la duplication de la facture.");
            }
            
            // Dupliquer les items
            $items = Invoice::getItems($id);
            
            foreach ($items as $index => $item) {
                $itemData = [
                    'invoice_id' => $newInvoiceId,
                    'product_id' => $item['product_id'],
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'tax_rate' => $item['tax_rate'],
                    'tax_amount' => $item['tax_amount'],
                    'total' => $item['total'],
                    'order_index' => $index
                ];
                
                if (!Invoice::addItem($itemData)) {
                    throw new \Exception("Erreur lors de la duplication d'un article.");
                }
            }
            
            $this->db->commit();
            
            // Journaliser
            $this->logActivity($userId, 'invoice_duplicate', "Facture dupliquée: {$originalInvoice['invoice_number']} -> $newInvoiceNumber");
            
            $this->session->setFlash('success', 'Facture dupliquée avec succès.');
            $this->redirect("/invoices/$newInvoiceId/edit");
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            $this->session->setFlash('error', 'Erreur lors de la duplication: ' . $e->getMessage());
            $this->redirect("/invoices/$id");
        }
    }
    
    public function pdf($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer la facture avec vérification d'accès
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        // Récupérer les détails
        $invoice['items'] = Invoice::getItems($id);
        $client = Client::findById($invoice['client_id']);
        
        // Générer le PDF
        $pdfHelper = new PDFHelper();
        $pdfContent = $pdfHelper->generateInvoice($invoice, $client);
        
        // Marquer comme vue si c'est le client
        if (isset($_GET['client_view'])) {
            Invoice::markAsViewed($id);
        }
        
        // Forcer le téléchargement ou l'affichage
        if (isset($_GET['download'])) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="facture-' . $invoice['invoice_number'] . '.pdf"');
            header('Content-Length: ' . strlen($pdfContent));
        } else {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="facture-' . $invoice['invoice_number'] . '.pdf"');
        }
        
        echo $pdfContent;
        exit;
    }
    
    public function send($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("/invoices/$id");
        }
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer la facture avec vérification d'accès
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        // Vérifier que la facture peut être envoyée
        if ($invoice['status'] === 'cancelled') {
            $this->session->setFlash('error', 'Impossible d\'envoyer une facture annulée.');
            $this->redirect("/invoices/$id");
        }
        
        $client = Client::findById($invoice['client_id']);
        
        if (empty($client['email'])) {
            $this->session->setFlash('error', 'Le client n\'a pas d\'adresse email.');
            $this->redirect("/invoices/$id");
        }
        
        $method = $this->sanitize($_POST['method'] ?? 'email');
        $message = $this->sanitize($_POST['message'] ?? '');
        
        try {
            // Générer le PDF
            $invoice['items'] = Invoice::getItems($id);
            $pdfHelper = new PDFHelper();
            $pdfContent = $pdfHelper->generateInvoice($invoice, $client);
            
            $result = false;
            
            switch ($method) {
                case 'email':
                    $result = $this->sendInvoiceEmail($id, $client['email'], $pdfContent, $message);
                    break;
                    
                case 'whatsapp':
                    // À implémenter avec l'API WhatsApp Business
                    $result = $this->sendInvoiceWhatsApp($id, $client['phone'], $pdfContent);
                    break;
                    
                case 'sms':
                    // À implémenter avec une API SMS
                    $result = $this->sendInvoiceSMS($id, $client['phone'], $invoice['invoice_number']);
                    break;
                    
                default:
                    throw new \Exception("Méthode d'envoi non supportée.");
            }
            
            if ($result) {
                // Mettre à jour le statut
                Invoice::markAsSent($id, $method);
                
                // Journaliser
                $this->logActivity($userId, 'invoice_send', "Facture envoyée: {$invoice['invoice_number']} via $method");
                
                $this->session->setFlash('success', "Facture envoyée avec succès via $method.");
            } else {
                $this->session->setFlash('error', "Erreur lors de l'envoi de la facture.");
            }
            
        } catch (\Exception $e) {
            $this->session->setFlash('error', 'Erreur: ' . $e->getMessage());
        }
        
        $this->redirect("/invoices/$id");
    }
    
    public function markAsPaid($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("/invoices/$id");
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        // Enregistrer le paiement
        $paymentData = [
            'invoice_id' => $id,
            'client_id' => $invoice['client_id'],
            'user_id' => $userId,
            'amount' => $invoice['balance_due'],
            'currency' => $invoice['currency'],
            'method' => $this->sanitize($_POST['method'] ?? 'cash'),
            'payment_date' => date('Y-m-d'),
            'notes' => $this->sanitize($_POST['notes'] ?? ''),
            'status' => 'completed'
        ];
        
        try {
            $this->db->beginTransaction();
            
            // Créer le paiement
            $paymentId = Payment::create($paymentData);
            
            if (!$paymentId) {
                throw new \Exception("Erreur lors de l'enregistrement du paiement.");
            }
            
            // Mettre à jour la facture
            if (!Invoice::markAsPaid($id)) {
                throw new \Exception("Erreur lors de la mise à jour de la facture.");
            }
            
            $this->db->commit();
            
            // Journaliser
            $this->logActivity($userId, 'invoice_paid', "Facture marquée comme payée: {$invoice['invoice_number']}");
            
            $this->session->setFlash('success', 'Paiement enregistré et facture marquée comme payée.');
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            $this->session->setFlash('error', 'Erreur: ' . $e->getMessage());
        }
        
        $this->redirect("/invoices/$id");
    }
    
    public function print($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer la facture avec vérification d'accès
        $invoice = Invoice::findById($id, $userId);
        
        if (!$invoice) {
            $this->session->setFlash('error', 'Facture non trouvée ou accès non autorisé.');
            $this->redirect('/invoices');
        }
        
        $invoice['items'] = Invoice::getItems($id);
        $client = Client::findById($invoice['client_id']);
        
        $data = [
            'invoice' => $invoice,
            'client' => $client,
            'print_mode' => true,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('invoices/print', $data);
    }
    
    public function export()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $format = $_GET['format'] ?? 'csv';
        $ids = $_GET['ids'] ?? '';
        
        if (empty($ids)) {
            $this->session->setFlash('error', 'Aucune facture sélectionnée.');
            $this->redirect('/invoices');
        }
        
        $invoiceIds = explode(',', $ids);
        
        // Récupérer les factures
        $invoices = Invoice::findByIds($invoiceIds, $userId);
        
        if (empty($invoices)) {
            $this->session->setFlash('error', 'Aucune facture trouvée.');
            $this->redirect('/invoices');
        }
        
        switch ($format) {
            case 'csv':
                $this->exportCSV($invoices);
                break;
                
            case 'excel':
                $this->exportExcel($invoices);
                break;
                
            case 'json':
                $this->exportJSON($invoices);
                break;
                
            default:
                $this->session->setFlash('error', 'Format d\'export non supporté.');
                $this->redirect('/invoices');
        }
    }
    
    public function preview()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Méthode non autorisée'], 405);
        }
        
        $items = json_decode($_POST['items'], true);
        
        if (empty($items)) {
            $this->json(['totals' => [
                'subtotal' => 0,
                'tax_amount' => 0,
                'total' => 0
            ]]);
        }
        
        $calculations = InvoiceHelper::calculateTotals($items);
        
        $this->json(['totals' => $calculations]);
    }
    
    public function getClientInfo($clientId)
    {
        $this->requireLogin();
        
        $client = Client::findById($clientId, $_SESSION['user_id']);
        
        if (!$client) {
            $this->json(['error' => 'Client non trouvé'], 404);
        }
        
        $this->json($client);
    }
    
    public function getProductInfo($productId)
    {
        $this->requireLogin();
        
        $product = Product::findById($productId, $_SESSION['user_id']);
        
        if (!$product) {
            $this->json(['error' => 'Produit non trouvé'], 404);
        }
        
        $this->json($product);
    }
    
    private function validateInvoice($data)
    {
        $errors = [];
        
        // Validation du client
        if (empty($data['client_id'])) {
            $errors['client_id'] = 'Le client est requis.';
        }
        
        // Validation de la date d'émission
        if (empty($data['issue_date'])) {
            $errors['issue_date'] = 'La date d\'émission est requise.';
        } elseif (!strtotime($data['issue_date'])) {
            $errors['issue_date'] = 'Date d\'émission invalide.';
        }
        
        // Validation de la date d'échéance
        if (!empty($data['due_date']) && !strtotime($data['due_date'])) {
            $errors['due_date'] = 'Date d\'échéance invalide.';
        }
        
        // Validation des items
        $items = json_decode($data['items'], true);
        
        if (empty($items)) {
            $errors['items'] = 'Au moins un article est requis.';
        } else {
            foreach ($items as $index => $item) {
                if (empty(trim($item['description']))) {
                    $errors["items_$index"] = "La description de l'article $index est requise.";
                }
                
                if (empty($item['quantity']) || $item['quantity'] <= 0) {
                    $errors["items_$index"] = "La quantité de l'article $index doit être supérieure à 0.";
                }
                
                if (empty($item['unit_price']) || $item['unit_price'] < 0) {
                    $errors["items_$index"] = "Le prix unitaire de l'article $index doit être positif.";
                }
            }
        }
        
        return $errors;
    }
    
    private function sendInvoiceEmail($invoiceId, $toEmail, $pdfContent, $customMessage = '')
    {
        $invoice = Invoice::findById($invoiceId);
        $client = Client::findById($invoice['client_id']);
        
        $emailHelper = new EmailHelper();
        
        $subject = "Facture {$invoice['invoice_number']} - " . $_ENV['APP_NAME'];
        
        if (empty($customMessage)) {
            $message = "Bonjour {$client['name']},<br><br>";
            $message .= "Veuillez trouver ci-joint votre facture {$invoice['invoice_number']}.<br><br>";
            $message .= "Montant total : " . InvoiceHelper::formatCurrency($invoice['total'], $invoice['currency']) . "<br>";
            $message .= "Date d'échéance : " . date('d/m/Y', strtotime($invoice['due_date'])) . "<br><br>";
            $message .= "Merci pour votre confiance.<br><br>";
            $message .= "Cordialement,<br>" . $_SESSION['user_name'];
        } else {
            $message = $customMessage;
        }
        
        return $emailHelper->sendWithAttachment(
            $toEmail,
            $subject,
            $message,
            $pdfContent,
            "facture-{$invoice['invoice_number']}.pdf"
        );
    }
    
    private function sendInvoiceWhatsApp($invoiceId, $phone, $pdfContent)
    {
        // À implémenter avec l'API WhatsApp Business
        // Pour l'instant, on simule un envoi
        $invoice = Invoice::findById($invoiceId);
        
        // Sauvegarder le message dans la base
        $stmt = $this->db->prepare("
            INSERT INTO whatsapp_messages (invoice_id, to_number, message, status) 
            VALUES (?, ?, ?, 'pending')
        ");
        
        $message = "Bonjour, votre facture {$invoice['invoice_number']} est disponible. Montant: " . 
                  InvoiceHelper::formatCurrency($invoice['total'], $invoice['currency']);
        
        $stmt->execute([$invoiceId, $phone, $message]);
        
        return true;
    }
    
    private function sendInvoiceSMS($invoiceId, $phone, $invoiceNumber)
    {
        // À implémenter avec une API SMS comme Twilio
        // Pour l'instant, on simule un envoi
        return true;
    }
    
    private function exportCSV($invoices)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="factures-' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // En-têtes
        fputcsv($output, [
            'Numéro', 'Client', 'Date émission', 'Date échéance', 
            'Montant HT', 'TVA', 'Total TTC', 'Statut', 'Solde dû'
        ]);
        
        // Données
        foreach ($invoices as $invoice) {
            fputcsv($output, [
                $invoice['invoice_number'],
                $invoice['client_name'] ?? '',
                $invoice['issue_date'],
                $invoice['due_date'],
                $invoice['subtotal'],
                $invoice['tax_amount'],
                $invoice['total'],
                $invoice['status'],
                $invoice['balance_due']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function exportExcel($invoices)
    {
        // À implémenter avec PHPSpreadsheet
        // Pour l'instant, on redirige vers CSV
        $this->exportCSV($invoices);
    }
    
    private function exportJSON($invoices)
    {
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="factures-' . date('Y-m-d') . '.json"');
        
        echo json_encode($invoices, JSON_PRETTY_PRINT);
        exit;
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
