<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Invoice;

class ProductController extends Controller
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
        $category = $_GET['category'] ?? '';
        $type = $_GET['type'] ?? '';
        $status = $_GET['status'] ?? 'active';
        
        // Récupérer les produits avec filtres
        $products = Product::getFiltered($userId, $search, $category, $type, $status, $limit, $offset);
        
        // Compter le total
        $total = Product::countFiltered($userId, $search, $category, $type, $status);
        $totalPages = ceil($total / $limit);
        
        // Statistiques pour chaque produit
        foreach ($products as &$product) {
            $product['sales_count'] = Invoice::countByProduct($product['id']);
            $product['total_sales'] = Invoice::totalByProduct($product['id']);
        }
        
        // Récupérer les catégories distinctes
        $categories = Product::getCategories($userId);
        
        $data = [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'type' => $type,
                'status' => $status
            ],
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_items' => $total,
                'limit' => $limit
            ],
            'product_types' => [
                '' => 'Tous les types',
                'product' => 'Produit',
                'service' => 'Service'
            ],
            'statuses' => [
                'active' => 'Actif',
                'inactive' => 'Inactif'
            ],
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('products/index', $data);
    }
    
    public function create()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Valider les données
            $errors = $this->validateProduct($_POST);
            
            if (!empty($errors)) {
                $this->view('products/create', [
                    'errors' => $errors,
                    'old' => $_POST,
                    'categories' => Product::getCategories($_SESSION['user_id'])
                ]);
                return;
            }
            
            // Préparer les données
            $productData = [
                'user_id' => $_SESSION['user_id'],
                'code' => $this->sanitize($_POST['code'] ?? ''),
                'name' => $this->sanitize($_POST['name']),
                'description' => $this->sanitize($_POST['description'] ?? ''),
                'type' => $this->sanitize($_POST['type']),
                'category' => $this->sanitize($_POST['category'] ?? ''),
                'unit_price' => floatval($_POST['unit_price']),
                'tax_rate' => floatval($_POST['tax_rate']),
                'currency' => $this->sanitize($_POST['currency'] ?? 'XOF'),
                'unit' => $this->sanitize($_POST['unit'] ?? 'unité'),
                'stock_quantity' => floatval($_POST['stock_quantity'] ?? 0),
                'low_stock_threshold' => intval($_POST['low_stock_threshold'] ?? 10),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            
            // Créer le produit
            $productId = Product::create($productData);
            
            if ($productId) {
                // Journaliser
                $this->logActivity($_SESSION['user_id'], 'product_create', "Produit créé: {$productData['name']}");
                
                $this->session->setFlash('success', 'Produit créé avec succès !');
                $this->redirect('/products');
            } else {
                $this->session->setFlash('error', 'Erreur lors de la création du produit.');
                $this->view('products/create', [
                    'old' => $_POST,
                    'categories' => Product::getCategories($_SESSION['user_id'])
                ]);
            }
        } else {
            $data = [
                'categories' => Product::getCategories($_SESSION['user_id']),
                'default_tax_rate' => $_ENV['DEFAULT_TAX_RATE'] ?? 18,
                'currency' => $_SESSION['user_currency'] ?? 'XOF'
            ];
            
            $this->view('products/create', $data);
        }
    }
    
    public function show($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer le produit avec vérification d'accès
        $product = Product::findById($id, $userId);
        
        if (!$product) {
            $this->session->setFlash('error', 'Produit non trouvé ou accès non autorisé.');
            $this->redirect('/products');
        }
        
        // Récupérer les factures où ce produit a été utilisé
        $invoices = Invoice::findByProduct($id);
        
        // Statistiques de vente
        $salesStats = [
            'total_sold' => array_sum(array_column($invoices, 'quantity')),
            'total_revenue' => array_sum(array_column($invoices, 'total')),
            'average_price' => count($invoices) > 0 ? array_sum(array_column($invoices, 'unit_price')) / count($invoices) : 0
        ];
        
        $data = [
            'product' => $product,
            'invoices' => $invoices,
            'sales_stats' => $salesStats,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('products/view', $data);
    }
    
    public function edit($id)
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer le produit avec vérification d'accès
        $product = Product::findById($id, $userId);
        
        if (!$product) {
            $this->session->setFlash('error', 'Produit non trouvé ou accès non autorisé.');
            $this->redirect('/products');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Valider les données
            $errors = $this->validateProduct($_POST, $id);
            
            if (!empty($errors)) {
                $this->view('products/edit', [
                    'product' => $product,
                    'errors' => $errors,
                    'old' => $_POST,
                    'categories' => Product::getCategories($userId)
                ]);
                return;
            }
            
            // Préparer les données de mise à jour
            $productData = [
                'code' => $this->sanitize($_POST['code'] ?? ''),
                'name' => $this->sanitize($_POST['name']),
                'description' => $this->sanitize($_POST['description'] ?? ''),
                'type' => $this->sanitize($_POST['type']),
                'category' => $this->sanitize($_POST['category'] ?? ''),
                'unit_price' => floatval($_POST['unit_price']),
                'tax_rate' => floatval($_POST['tax_rate']),
                'currency' => $this->sanitize($_POST['currency'] ?? 'XOF'),
                'unit' => $this->sanitize($_POST['unit'] ?? 'unité'),
                'stock_quantity' => floatval($_POST['stock_quantity'] ?? 0),
                'low_stock_threshold' => intval($_POST['low_stock_threshold'] ?? 10),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            
            // Mettre à jour le produit
            if (Product::update($id, $productData)) {
                // Journaliser
                $this->logActivity($userId, 'product_update', "Produit mis à jour: {$productData['name']}");
                
                $this->session->setFlash('success', 'Produit mis à jour avec succès !');
                $this->redirect("/products/$id");
            } else {
                $this->session->setFlash('error', 'Erreur lors de la mise à jour du produit.');
                $this->view('products/edit', [
                    'product' => $product,
                    'old' => $_POST,
                    'categories' => Product::getCategories($userId)
                ]);
            }
        } else {
            $data = [
                'product' => $product,
                'categories' => Product::getCategories($userId)
            ];
            
            $this->view('products/edit', $data);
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
            $this->redirect('/products');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès
        $product = Product::findById($id, $userId);
        
        if (!$product) {
            $this->session->setFlash('error', 'Produit non trouvé ou accès non autorisé.');
            $this->redirect('/products');
        }
        
        // Vérifier s'il est utilisé dans des factures
        $invoiceCount = Invoice::countByProduct($id);
        
        if ($invoiceCount > 0) {
            $this->session->setFlash('error', "Impossible de supprimer ce produit car il est utilisé dans $invoiceCount facture(s).");
            $this->redirect("/products/$id");
        }
        
        // Supprimer le produit
        if (Product::delete($id)) {
            // Journaliser
            $this->logActivity($userId, 'product_delete', "Produit supprimé: {$product['name']}");
            
            $this->session->setFlash('success', 'Produit supprimé avec succès.');
        } else {
            $this->session->setFlash('error', 'Erreur lors de la suppression du produit.');
        }
        
        $this->redirect('/products');
    }
    
    public function toggleStatus($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/products');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès
        $product = Product::findById($id, $userId);
        
        if (!$product) {
            $this->json(['error' => 'Produit non trouvé'], 404);
        }
        
        $newStatus = $product['is_active'] ? 0 : 1;
        
        if (Product::updateStatus($id, $newStatus)) {
            // Journaliser
            $action = $newStatus ? 'product_activate' : 'product_deactivate';
            $this->logActivity($userId, $action, "Produit " . ($newStatus ? 'activé' : 'désactivé') . ": {$product['name']}");
            
            $this->json(['success' => true, 'new_status' => $newStatus]);
        } else {
            $this->json(['error' => 'Erreur lors de la mise à jour du statut'], 500);
        }
    }
    
    public function updateStock($id)
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/products');
        }
        
        $userId = $_SESSION['user_id'];
        
        // Vérifier l'accès
        $product = Product::findById($id, $userId);
        
        if (!$product) {
            $this->json(['error' => 'Produit non trouvé'], 404);
        }
        
        $adjustment = floatval($_POST['adjustment'] ?? 0);
        $reason = $this->sanitize($_POST['reason'] ?? '');
        
        if ($adjustment == 0) {
            $this->json(['error' => 'Ajustement invalide'], 400);
        }
        
        $newStock = $product['stock_quantity'] + $adjustment;
        
        if ($newStock < 0) {
            $this->json(['error' => 'Stock insuffisant'], 400);
        }
        
        if (Product::updateStock($id, $newStock)) {
            // Journaliser l'ajustement
            $action = $adjustment > 0 ? 'stock_increase' : 'stock_decrease';
            $description = "Stock ajusté de $adjustment pour {$product['name']}. Raison: $reason";
            $this->logActivity($userId, $action, $description);
            
            $this->json([
                'success' => true, 
                'new_stock' => $newStock,
                'is_low_stock' => $newStock <= $product['low_stock_threshold']
            ]);
        } else {
            $this->json(['error' => 'Erreur lors de la mise à jour du stock'], 500);
        }
    }
    
    public function search()
    {
        $this->requireLogin();
        
        $query = $_GET['q'] ?? '';
        $type = $_GET['type'] ?? '';
        
        if (strlen($query) < 2) {
            $this->json([]);
        }
        
        $userId = $_SESSION['user_id'];
        $products = Product::search($userId, $query, $type);
        
        $this->json($products);
    }
    
    public function categories()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                case 'create':
                    $categoryName = $this->sanitize($_POST['category_name'] ?? '');
                    
                    if (empty($categoryName)) {
                        $this->session->setFlash('error', 'Le nom de la catégorie est requis.');
                        $this->redirect('/products/categories');
                    }
                    
                    // Vérifier si la catégorie existe déjà
                    $existing = Product::getCategoryByName($userId, $categoryName);
                    
                    if ($existing) {
                        $this->session->setFlash('error', 'Cette catégorie existe déjà.');
                        $this->redirect('/products/categories');
                    }
                    
                    // Ajouter la catégorie
                    Product::addCategory($userId, $categoryName);
                    
                    $this->session->setFlash('success', 'Catégorie créée avec succès.');
                    break;
                    
                case 'update':
                    $oldName = $this->sanitize($_POST['old_name'] ?? '');
                    $newName = $this->sanitize($_POST['new_name'] ?? '');
                    
                    if (empty($oldName) || empty($newName)) {
                        $this->session->setFlash('error', 'Les noms de catégorie sont requis.');
                        $this->redirect('/products/categories');
                    }
                    
                    // Mettre à jour la catégorie dans tous les produits
                    Product::updateCategory($userId, $oldName, $newName);
                    
                    $this->session->setFlash('success', 'Catégorie mise à jour avec succès.');
                    break;
                    
                case 'delete':
                    $categoryName = $this->sanitize($_POST['category_name'] ?? '');
                    
                    if (empty($categoryName)) {
                        $this->session->setFlash('error', 'Le nom de la catégorie est requis.');
                        $this->redirect('/products/categories');
                    }
                    
                    // Vérifier si des produits utilisent cette catégorie
                    $productCount = Product::countByCategory($userId, $categoryName);
                    
                    if ($productCount > 0) {
                        $this->session->setFlash('error', "Impossible de supprimer cette catégorie car $productCount produit(s) l'utilisent.");
                        $this->redirect('/products/categories');
                    }
                    
                    // Supprimer la catégorie
                    Product::deleteCategory($userId, $categoryName);
                    
                    $this->session->setFlash('success', 'Catégorie supprimée avec succès.');
                    break;
            }
            
            $this->redirect('/products/categories');
        }
        
        $categories = Product::getCategoriesWithStats($userId);
        
        $data = [
            'categories' => $categories,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('products/categories', $data);
    }
    
    public function import()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_OK) {
                $this->session->setFlash('error', 'Erreur lors du téléchargement du fichier.');
                $this->redirect('/products/import');
            }
            
            $file = $_FILES['file'];
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if (!in_array($extension, ['csv'])) {
                $this->session->setFlash('error', 'Format de fichier non supporté. Utilisez CSV.');
                $this->redirect('/products/import');
            }
            
            $userId = $_SESSION['user_id'];
            $imported = 0;
            $updated = 0;
            $errors = [];
            
            try {
                $imported = $this->importProductsCSV($file['tmp_name'], $userId, $updated, $errors);
                
                $message = "$imported produit(s) importé(s), $updated mis à jour.";
                
                if (!empty($errors)) {
                    $message .= " " . count($errors) . " erreur(s) lors de l'import.";
                    $this->saveImportErrors($errors, 'products');
                }
                
                $this->session->setFlash('success', $message);
                
            } catch (\Exception $e) {
                $this->session->setFlash('error', 'Erreur lors de l\'import: ' . $e->getMessage());
            }
            
            $this->redirect('/products');
        }
        
        $this->view('products/import');
    }
    
    public function export()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $format = $_GET['format'] ?? 'csv';
        
        // Récupérer tous les produits
        $products = Product::findByUser($userId, 0, 1000);
        
        if (empty($products)) {
            $this->session->setFlash('error', 'Aucun produit à exporter.');
            $this->redirect('/products');
        }
        
        switch ($format) {
            case 'csv':
                $this->exportProductsCSV($products);
                break;
                
            case 'json':
                $this->exportProductsJSON($products);
                break;
                
            default:
                $this->session->setFlash('error', 'Format d\'export non supporté.');
                $this->redirect('/products');
        }
    }
    
    public function lowStock()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        
        // Récupérer les produits avec stock faible
        $products = Product::getLowStock($userId);
        
        $data = [
            'products' => $products,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('products/low-stock', $data);
    }
    
    private function validateProduct($data, $productId = null)
    {
        $errors = [];
        
        // Validation du nom
        if (empty(trim($data['name']))) {
            $errors['name'] = 'Le nom est requis.';
        } elseif (strlen(trim($data['name'])) < 2) {
            $errors['name'] = 'Le nom doit contenir au moins 2 caractères.';
        }
        
        // Validation du prix
        if (empty($data['unit_price']) || floatval($data['unit_price']) < 0) {
            $errors['unit_price'] = 'Le prix unitaire doit être un nombre positif.';
        }
        
        // Validation du taux de TVA
        if (empty($data['tax_rate']) || floatval($data['tax_rate']) < 0 || floatval($data['tax_rate']) > 100) {
            $errors['tax_rate'] = 'Le taux de TVA doit être compris entre 0 et 100.';
        }
        
        // Validation du code (unicité)
        if (!empty($data['code'])) {
            $existing = Product::findByCode($data['code'], $_SESSION['user_id']);
            if ($existing && $existing['id'] != $productId) {
                $errors['code'] = 'Ce code est déjà utilisé par un autre produit.';
            }
        }
        
        return $errors;
    }
    
    private function importProductsCSV($filePath, $userId, &$updated, &$errors)
    {
        $imported = 0;
        $updated = 0;
        $row = 1;
        
        if (($handle = fopen($filePath, "r")) !== FALSE) {
            // Lire l'en-tête
            $headers = fgetcsv($handle, 1000, ",");
            
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row++;
                $num = count($data);
                
                if ($num < 3) {
                    $errors[] = "Ligne $row: Pas assez de colonnes.";
                    continue;
                }
                
                // Mapper les données
                $productData = [
                    'user_id' => $userId,
                    'code' => $data[0] ?? '',
                    'name' => $data[1] ?? '',
                    'description' => $data[2] ?? '',
                    'type' => $data[3] ?? 'product',
                    'category' => $data[4] ?? '',
                    'unit_price' => floatval($data[5] ?? 0),
                    'tax_rate' => floatval($data[6] ?? $_ENV['DEFAULT_TAX_RATE'] ?? 18),
                    'currency' => $data[7] ?? 'XOF',
                    'unit' => $data[8] ?? 'unité',
                    'stock_quantity' => floatval($data[9] ?? 0),
                    'low_stock_threshold' => intval($data[10] ?? 10),
                    'is_active' => isset($data[11]) ? (strtolower($data[11]) === 'true' ? 1 : 0) : 1
                ];
                
                // Valider
                $validationErrors = $this->validateProduct($productData);
                
                if (empty($validationErrors)) {
                    // Vérifier si le produit existe déjà (par code ou nom)
                    $existing = null;
                    
                    if (!empty($productData['code'])) {
                        $existing = Product::findByCode($productData['code'], $userId);
                    }
                    
                    if (!$existing) {
                        $existing = Product::findByName($productData['name'], $userId);
                    }
                    
                    if ($existing) {
                        // Mettre à jour le produit existant
                        if (Product::update($existing['id'], $productData)) {
                            $updated++;
                        } else {
                            $errors[] = "Ligne $row: Erreur lors de la mise à jour du produit.";
                        }
                    } else {
                        // Créer un nouveau produit
                        if (Product::create($productData)) {
                            $imported++;
                        } else {
                            $errors[] = "Ligne $row: Erreur lors de la création du produit.";
                        }
                    }
                } else {
                    $errors[] = "Ligne $row: " . implode(', ', $validationErrors);
                }
            }
            
            fclose($handle);
        }
        
        return $imported;
    }
    
    private function exportProductsCSV($products)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="produits-' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // En-têtes
        fputcsv($output, [
            'Code', 'Nom', 'Description', 'Type', 'Catégorie', 'Prix unitaire',
            'Taux TVA (%)', 'Devise', 'Unité', 'Stock', 'Seuil alerte stock', 'Actif'
        ]);
        
        // Données
        foreach ($products as $product) {
            fputcsv($output, [
                $product['code'],
                $product['name'],
                $product['description'],
                $product['type'],
                $product['category'],
                $product['unit_price'],
                $product['tax_rate'],
                $product['currency'],
                $product['unit'],
                $product['stock_quantity'],
                $product['low_stock_threshold'],
                $product['is_active'] ? 'Oui' : 'Non'
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function exportProductsJSON($products)
    {
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="produits-' . date('Y-m-d') . '.json"');
        
        echo json_encode($products, JSON_PRETTY_PRINT);
        exit;
    }
    
    private function saveImportErrors($errors, $type = 'products')
    {
        $logFile = dirname(__DIR__, 2) . "/storage/logs/{$type}_import_errors_" . date('Y-m-d') . ".log";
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
