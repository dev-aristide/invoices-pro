<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\Product;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        // Statistiques principales
        $stats = [
            'total_invoices' => Invoice::countByUser($userId),
            'total_clients' => Client::countByUser($userId),
            'total_products' => Product::countByUser($userId),
            'total_paid' => Payment::totalPaidByUser($userId)
        ];
        
        // Dernières factures
        $recentInvoices = Invoice::getRecentByUser($userId, 5);
        
        // Factures en attente de paiement
        $pendingInvoices = Invoice::getPendingByUser($userId);
        
        // Clients récents
        $recentClients = Client::getRecentByUser($userId, 5);
        
        // Graphique des ventes par mois (cette année)
        $monthlySales = $this->getMonthlySales($userId, $currentYear);
        
        // Montants par statut
        $amountsByStatus = $this->getAmountsByStatus($userId);
        
        // Prochaines échéances
        $upcomingDueDates = Invoice::getUpcomingDueDates($userId, 7);
        
        $data = [
            'stats' => $stats,
            'recent_invoices' => $recentInvoices,
            'pending_invoices' => $pendingInvoices,
            'recent_clients' => $recentClients,
            'monthly_sales' => json_encode($monthlySales),
            'amounts_by_status' => $amountsByStatus,
            'upcoming_due_dates' => $upcomingDueDates,
            'currency' => $_SESSION['user_currency'] ?? 'XOF'
        ];
        
        $this->view('dashboard/index', $data);
    }
    
    public function overview()
    {
        $this->requireLogin();
        
        // Cette méthode peut être utilisée pour une vue d'ensemble plus détaillée
        $this->index();
    }
    
    public function statistics()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $year = $_GET['year'] ?? date('Y');
        $month = $_GET['month'] ?? date('m');
        
        // Statistiques détaillées
        $stats = [
            'total_revenue' => Invoice::totalRevenueByUser($userId),
            'average_invoice' => Invoice::averageInvoiceAmount($userId),
            'paid_invoices' => Invoice::countByStatus($userId, 'paid'),
            'overdue_invoices' => Invoice::countByStatus($userId, 'overdue'),
            'collection_rate' => $this->calculateCollectionRate($userId)
        ];
        
        // Revenus par client (top 10)
        $revenueByClient = Invoice::revenueByClient($userId, 10);
        
        // Produits/services les plus vendus
        $topProducts = Product::getTopSelling($userId, 10);
        
        // Évolution des ventes
        $salesTrend = $this->getSalesTrend($userId, 12);
        
        $data = [
            'stats' => $stats,
            'revenue_by_client' => $revenueByClient,
            'top_products' => $topProducts,
            'sales_trend' => json_encode($salesTrend),
            'selected_year' => $year,
            'selected_month' => $month,
            'years' => range(date('Y') - 5, date('Y')),
            'months' => [
                '01' => 'Janvier', '02' => 'Février', '03' => 'Mars', '04' => 'Avril',
                '05' => 'Mai', '06' => 'Juin', '07' => 'Juillet', '08' => 'Août',
                '09' => 'Septembre', '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre'
            ]
        ];
        
        $this->view('dashboard/statistics', $data);
    }
    
    public function notifications()
    {
        $this->requireLogin();
        
        $userId = $_SESSION['user_id'];
        $limit = $_GET['limit'] ?? 20;
        $page = $_GET['page'] ?? 1;
        $offset = ($page - 1) * $limit;
        
        // Récupérer les notifications (activités récentes)
        $notifications = $this->getNotifications($userId, $limit, $offset);
        
        // Récupérer les alertes (factures en retard, etc.)
        $alerts = $this->getAlerts($userId);
        
        $data = [
            'notifications' => $notifications,
            'alerts' => $alerts,
            'total_notifications' => $this->countNotifications($userId),
            'current_page' => $page,
            'total_pages' => ceil($this->countNotifications($userId) / $limit)
        ];
        
        $this->view('dashboard/notifications', $data);
    }
    
    public function markNotificationAsRead($id)
    {
        $this->requireLogin();
        
        $stmt = $this->db->prepare("
            UPDATE notifications 
            SET is_read = 1, read_at = NOW() 
            WHERE id = ? AND user_id = ?
        ");
        
        $stmt->execute([$id, $_SESSION['user_id']]);
        
        $this->json(['success' => true]);
    }
    
    public function markAllNotificationsAsRead()
    {
        $this->requireLogin();
        
        $stmt = $this->db->prepare("
            UPDATE notifications 
            SET is_read = 1, read_at = NOW() 
            WHERE user_id = ? AND is_read = 0
        ");
        
        $stmt->execute([$_SESSION['user_id']]);
        
        $this->session->setFlash('success', 'Toutes les notifications ont été marquées comme lues.');
        $this->redirect('/dashboard/notifications');
    }
    
    public function quickActions()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                case 'create_invoice':
                    $this->redirect('/invoices/create');
                    break;
                    
                case 'add_client':
                    $this->redirect('/clients/create');
                    break;
                    
                case 'add_product':
                    $this->redirect('/products/create');
                    break;
                    
                case 'generate_report':
                    // Logique pour générer un rapport rapide
                    $this->generateQuickReport();
                    break;
                    
                default:
                    $this->session->setFlash('error', 'Action non reconnue.');
                    $this->redirect('/dashboard');
            }
        }
    }
    
    public function search()
    {
        $this->requireLogin();
        
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            $this->json([]);
        }
        
        $userId = $_SESSION['user_id'];
        $results = [];
        
        // Rechercher dans les factures
        $invoices = $this->searchInvoices($userId, $query);
        if (!empty($invoices)) {
            $results['invoices'] = $invoices;
        }
        
        // Rechercher dans les clients
        $clients = $this->searchClients($userId, $query);
        if (!empty($clients)) {
            $results['clients'] = $clients;
        }
        
        // Rechercher dans les produits
        $products = $this->searchProducts($userId, $query);
        if (!empty($products)) {
            $results['products'] = $products;
        }
        
        $this->json($results);
    }
    
    private function getMonthlySales($userId, $year)
    {
        $stmt = $this->db->prepare("
            SELECT 
                MONTH(issue_date) as month,
                SUM(total) as total,
                COUNT(*) as count
            FROM invoices 
            WHERE user_id = ? 
                AND YEAR(issue_date) = ?
                AND status IN ('paid', 'sent')
            GROUP BY MONTH(issue_date)
            ORDER BY month
        ");
        
        $stmt->execute([$userId, $year]);
        $results = $stmt->fetchAll();
        
        // Formater pour le graphique
        $monthlyData = array_fill(1, 12, 0);
        
        foreach ($results as $row) {
            $monthlyData[$row['month']] = (float)$row['total'];
        }
        
        return array_values($monthlyData);
    }
    
    private function getAmountsByStatus($userId)
    {
        $stmt = $this->db->prepare("
            SELECT 
                status,
                COUNT(*) as count,
                SUM(total) as total_amount,
                SUM(balance_due) as pending_amount
            FROM invoices 
            WHERE user_id = ?
            GROUP BY status
        ");
        
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    private function calculateCollectionRate($userId)
    {
        $stmt = $this->db->prepare("
            SELECT 
                SUM(total) as total_invoiced,
                SUM(amount_paid) as total_paid
            FROM invoices 
            WHERE user_id = ? 
                AND status NOT IN ('draft', 'cancelled')
        ");
        
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        
        if ($result['total_invoiced'] > 0) {
            return round(($result['total_paid'] / $result['total_invoiced']) * 100, 2);
        }
        
        return 0;
    }
    
    private function getSalesTrend($userId, $months = 12)
    {
        $endDate = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime("-$months months", strtotime($endDate)));
        
        $stmt = $this->db->prepare("
            SELECT 
                DATE_FORMAT(issue_date, '%Y-%m') as month,
                SUM(total) as total
            FROM invoices 
            WHERE user_id = ? 
                AND issue_date BETWEEN ? AND ?
                AND status IN ('paid', 'sent')
            GROUP BY DATE_FORMAT(issue_date, '%Y-%m')
            ORDER BY month
        ");
        
        $stmt->execute([$userId, $startDate, $endDate]);
        $results = $stmt->fetchAll();
        
        return $results;
    }
    
    private function getNotifications($userId, $limit, $offset)
    {
        $stmt = $this->db->prepare("
            SELECT 
                n.*,
                u.first_name,
                u.last_name
            FROM notifications n
            LEFT JOIN users u ON n.user_id = u.id
            WHERE n.user_id = ?
            ORDER BY n.created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $stmt->execute([$userId, $limit, $offset]);
        return $stmt->fetchAll();
    }
    
    private function countNotifications($userId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM notifications 
            WHERE user_id = ?
        ");
        
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        
        return $result['count'];
    }
    
    private function getAlerts($userId)
    {
        $alerts = [];
        
        // Factures en retard
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count
            FROM invoices 
            WHERE user_id = ? 
                AND status = 'overdue'
        ");
        
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        
        if ($result['count'] > 0) {
            $alerts[] = [
                'type' => 'danger',
                'message' => "Vous avez {$result['count']} facture(s) en retard de paiement",
                'link' => '/invoices?status=overdue'
            ];
        }
        
        // Clients sans email
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count
            FROM clients 
            WHERE user_id = ? 
                AND (email IS NULL OR email = '')
        ");
        
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        
        if ($result['count'] > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$result['count']} client(s) n'ont pas d'adresse email",
                'link' => '/clients'
            ];
        }
        
        return $alerts;
    }
    
    private function searchInvoices($userId, $query)
    {
        $stmt = $this->db->prepare("
            SELECT 
                id,
                invoice_number,
                total,
                status,
                issue_date
            FROM invoices 
            WHERE user_id = ? 
                AND (
                    invoice_number LIKE ? 
                    OR reference LIKE ?
                )
            LIMIT 10
        ");
        
        $searchTerm = "%$query%";
        $stmt->execute([$userId, $searchTerm, $searchTerm]);
        
        return $stmt->fetchAll();
    }
    
    private function searchClients($userId, $query)
    {
        $stmt = $this->db->prepare("
            SELECT 
                id,
                name,
                email,
                phone
            FROM clients 
            WHERE user_id = ? 
                AND (
                    name LIKE ? 
                    OR email LIKE ? 
                    OR phone LIKE ?
                )
            LIMIT 10
        ");
        
        $searchTerm = "%$query%";
        $stmt->execute([$userId, $searchTerm, $searchTerm, $searchTerm]);
        
        return $stmt->fetchAll();
    }
    
    private function searchProducts($userId, $query)
    {
        $stmt = $this->db->prepare("
            SELECT 
                id,
                name,
                unit_price
            FROM products 
            WHERE user_id = ? 
                AND name LIKE ?
            LIMIT 10
        ");
        
        $searchTerm = "%$query%";
        $stmt->execute([$userId, $searchTerm]);
        
        return $stmt->fetchAll();
    }
    
    private function generateQuickReport()
    {
        $userId = $_SESSION['user_id'];
        $period = $_POST['period'] ?? 'month';
        
        switch ($period) {
            case 'week':
                $startDate = date('Y-m-d', strtotime('-1 week'));
                break;
            case 'month':
                $startDate = date('Y-m-d', strtotime('-1 month'));
                break;
            case 'quarter':
                $startDate = date('Y-m-d', strtotime('-3 months'));
                break;
            case 'year':
                $startDate = date('Y-m-d', strtotime('-1 year'));
                break;
            default:
                $startDate = date('Y-m-d', strtotime('-1 month'));
        }
        
        $endDate = date('Y-m-d');
        
        // Générer un rapport rapide
        $report = [
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_invoices' => 0,
            'total_revenue' => 0,
            'paid_invoices' => 0
        ];
        
        $this->session->setFlash('info', 'Rapport généré pour la période sélectionnée.');
        $this->redirect('/dashboard');
    }
}
