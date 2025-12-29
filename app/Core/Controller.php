<?php
namespace App\Core;

class Controller
{
    protected $session;
    protected $db;
    
    public function __construct()
    {
        $this->session = new Session();
        $this->db = \App\Config\Database::getInstance();
    }
    
    protected function view($view, $data = [])
    {
        extract($data);
        
        // Vérifier si la vue existe
        $viewFile = dirname(__DIR__, 2) . "/app/Views/$view.php";
        
        if (!file_exists($viewFile)) {
            die("Vue non trouvée: $view");
        }
        
        // Inclure le layout principal
        require_once dirname(__DIR__, 2) . '/app/Views/layouts/main.php';
    }
    
    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }
    
    protected function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->session->setFlash('error', 'Veuillez vous connecter pour accéder à cette page.');
            $this->redirect('/login');
        }
    }
    
    protected function requireAdmin()
    {
        $this->requireLogin();
        
        if ($_SESSION['user_role'] !== 'admin') {
            $this->session->setFlash('error', 'Accès non autorisé.');
            $this->redirect('/dashboard');
        }
    }
    
    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }
    
    protected function validateRequired($fields, $data)
    {
        $errors = [];
        
        foreach ($fields as $field) {
            if (empty(trim($data[$field] ?? ''))) {
                $errors[$field] = "Le champ $field est requis.";
            }
        }
        
        return $errors;
    }
    
    protected function sanitize($input)
    {
        if (is_array($input)) {
            foreach ($input as $key => $value) {
                $input[$key] = $this->sanitize($value);
            }
        } else {
            $input = trim($input);
            $input = stripslashes($input);
            $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        }
        
        return $input;
    }
}
