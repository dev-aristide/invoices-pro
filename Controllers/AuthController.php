<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Helpers\EmailHelper;

class AuthController extends Controller
{
    public function login()
    {
        // Si l'utilisateur est déjà connecté, rediriger vers le dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validation des données
            $email = $this->sanitize($_POST['email']);
            $password = $_POST['password'];
            $remember = isset($_POST['remember']);
            
            $errors = [];
            
            if (empty($email)) {
                $errors['email'] = "L'email est requis.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Format d'email invalide.";
            }
            
            if (empty($password)) {
                $errors['password'] = "Le mot de passe est requis.";
            }
            
            if (empty($errors)) {
                // Vérifier l'utilisateur
                $user = User::findByEmail($email);
                
                if ($user && password_verify($password, $user['password'])) {
                    if (!$user['is_active']) {
                        $this->session->setFlash('error', 'Votre compte est désactivé. Contactez l\'administrateur.');
                        $this->view('auth/login', ['errors' => ['general' => 'Compte désactivé']]);
                        return;
                    }
                    
                    // Créer la session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_currency'] = $user['currency'] ?? 'XOF';
                    $_SESSION['company_id'] = $user['company_id'] ?? null;
                    
                    // Mettre à jour la dernière connexion
                    User::updateLastLogin($user['id']);
                    
                    // Gestion du "remember me"
                    if ($remember) {
                        $token = bin2hex(random_bytes(32));
                        $expiry = time() + (30 * 24 * 60 * 60); // 30 jours
                        
                        User::createRememberToken($user['id'], $token, date('Y-m-d H:i:s', $expiry));
                        
                        setcookie('remember_token', $token, $expiry, '/', '', false, true);
                        setcookie('user_id', $user['id'], $expiry, '/', '', false, true);
                    }
                    
                    // Journaliser la connexion
                    $this->logActivity($user['id'], 'login', 'Connexion réussie');
                    
                    $this->session->setFlash('success', 'Connexion réussie ! Bienvenue ' . $user['first_name'] . ' !');
                    $this->redirect('/dashboard');
                } else {
                    $errors['general'] = 'Email ou mot de passe incorrect.';
                }
            }
            
            $this->view('auth/login', ['errors' => $errors, 'old' => $_POST]);
        } else {
            $this->view('auth/login');
        }
    }
    
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Nettoyer et valider les données
            $data = [
                'email' => $this->sanitize($_POST['email']),
                'password' => $_POST['password'],
                'password_confirmation' => $_POST['password_confirmation'],
                'first_name' => $this->sanitize($_POST['first_name']),
                'last_name' => $this->sanitize($_POST['last_name']),
                'company_name' => $this->sanitize($_POST['company_name'] ?? ''),
                'phone' => $this->sanitize($_POST['phone'] ?? ''),
                'address' => $this->sanitize($_POST['address'] ?? ''),
                'city' => $this->sanitize($_POST['city'] ?? ''),
                'country' => $this->sanitize($_POST['country'] ?? 'CI'),
                'currency' => 'XOF',
                'role' => 'user'
            ];
            
            // Validation
            $errors = $this->validateRegistration($data);
            
            if (empty($errors)) {
                // Créer l'utilisateur
                $userData = [
                    'email' => $data['email'],
                    'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'company_name' => $data['company_name'],
                    'phone' => $data['phone'],
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'country' => $data['country'],
                    'currency' => $data['currency'],
                    'role' => $data['role']
                ];
                
                $userId = User::create($userData);
                
                if ($userId) {
                    // Créer automatiquement un client "Divers" pour l'utilisateur
                    $clientData = [
                        'user_id' => $userId,
                        'name' => 'Divers',
                        'email' => $data['email'],
                        'client_type' => 'individual'
                    ];
                    
                    // Vous devrez créer cette méthode dans le modèle Client
                    // Client::createDefault($clientData);
                    
                    // Envoyer un email de bienvenue
                    $this->sendWelcomeEmail($data);
                    
                    // Journaliser
                    $this->logActivity($userId, 'register', 'Nouvel utilisateur inscrit');
                    
                    $this->session->setFlash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
                    $this->redirect('/login');
                } else {
                    $errors['general'] = 'Erreur lors de la création du compte. Veuillez réessayer.';
                }
            }
            
            $this->view('auth/register', ['errors' => $errors, 'old' => $_POST]);
        } else {
            $this->view('auth/register');
        }
    }
    
    public function forgotPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->sanitize($_POST['email']);
            
            if (empty($email)) {
                $this->session->setFlash('error', 'Veuillez entrer votre adresse email.');
                $this->redirect('/forgot-password');
            }
            
            $user = User::findByEmail($email);
            
            if ($user) {
                // Générer un token de réinitialisation
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                User::createPasswordResetToken($user['id'], $token, $expiry);
                
                // Envoyer l'email de réinitialisation
                $resetLink = $_ENV['APP_URL'] . "/reset-password?token=$token";
                
                $emailHelper = new EmailHelper();
                $emailHelper->sendPasswordReset($user['email'], $user['first_name'], $resetLink);
                
                $this->session->setFlash('success', 'Un email de réinitialisation a été envoyé à votre adresse.');
            } else {
                // Pour des raisons de sécurité, on ne révèle pas si l'email existe
                $this->session->setFlash('success', 'Si votre email existe dans notre système, vous recevrez un lien de réinitialisation.');
            }
            
            $this->redirect('/login');
        }
        
        $this->view('auth/forgot-password');
    }
    
    public function resetPassword()
    {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $this->session->setFlash('error', 'Token de réinitialisation invalide.');
            $this->redirect('/login');
        }
        
        // Vérifier le token
        $user = User::findByResetToken($token);
        
        if (!$user || strtotime($user['reset_token_expiry']) < time()) {
            $this->session->setFlash('error', 'Token de réinitialisation invalide ou expiré.');
            $this->redirect('/login');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'];
            $password_confirmation = $_POST['password_confirmation'];
            
            $errors = [];
            
            if (empty($password)) {
                $errors['password'] = 'Le mot de passe est requis.';
            } elseif (strlen($password) < 8) {
                $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
            }
            
            if ($password !== $password_confirmation) {
                $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas.';
            }
            
            if (empty($errors)) {
                // Mettre à jour le mot de passe
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                User::updatePassword($user['id'], $hashedPassword);
                
                // Supprimer le token
                User::clearResetToken($user['id']);
                
                // Journaliser
                $this->logActivity($user['id'], 'password_reset', 'Mot de passe réinitialisé');
                
                $this->session->setFlash('success', 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.');
                $this->redirect('/login');
            }
            
            $this->view('auth/reset-password', ['errors' => $errors, 'token' => $token]);
        } else {
            $this->view('auth/reset-password', ['token' => $token]);
        }
    }
    
    public function logout()
    {
        // Supprimer les cookies "remember me"
        if (isset($_COOKIE['remember_token'])) {
            User::clearRememberToken($_SESSION['user_id']);
            setcookie('remember_token', '', time() - 3600, '/');
            setcookie('user_id', '', time() - 3600, '/');
        }
        
        // Journaliser la déconnexion
        if (isset($_SESSION['user_id'])) {
            $this->logActivity($_SESSION['user_id'], 'logout', 'Déconnexion');
        }
        
        // Détruire la session
        session_destroy();
        
        $this->session->setFlash('success', 'Vous avez été déconnecté avec succès.');
        $this->redirect('/login');
    }
    
    public function profile()
    {
        $this->requireLogin();
        
        $user = User::findById($_SESSION['user_id']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'first_name' => $this->sanitize($_POST['first_name']),
                'last_name' => $this->sanitize($_POST['last_name']),
                'phone' => $this->sanitize($_POST['phone']),
                'company_name' => $this->sanitize($_POST['company_name']),
                'address' => $this->sanitize($_POST['address']),
                'city' => $this->sanitize($_POST['city']),
                'country' => $this->sanitize($_POST['country']),
                'currency' => $this->sanitize($_POST['currency'])
            ];
            
            // Mettre à jour l'utilisateur
            if (User::update($_SESSION['user_id'], $data)) {
                // Mettre à jour la session
                $_SESSION['user_name'] = $data['first_name'] . ' ' . $data['last_name'];
                $_SESSION['user_currency'] = $data['currency'];
                
                $this->session->setFlash('success', 'Profil mis à jour avec succès.');
                $this->redirect('/profile');
            } else {
                $this->session->setFlash('error', 'Erreur lors de la mise à jour du profil.');
            }
        }
        
        $this->view('auth/profile', ['user' => $user]);
    }
    
    public function changePassword()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            
            $user = User::findById($_SESSION['user_id']);
            
            // Vérifier le mot de passe actuel
            if (!password_verify($current_password, $user['password'])) {
                $this->session->setFlash('error', 'Le mot de passe actuel est incorrect.');
                $this->redirect('/profile');
            }
            
            // Valider le nouveau mot de passe
            if (strlen($new_password) < 8) {
                $this->session->setFlash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
                $this->redirect('/profile');
            }
            
            if ($new_password !== $confirm_password) {
                $this->session->setFlash('error', 'Les mots de passe ne correspondent pas.');
                $this->redirect('/profile');
            }
            
            // Mettre à jour le mot de passe
            $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
            
            if (User::updatePassword($_SESSION['user_id'], $hashedPassword)) {
                // Journaliser
                $this->logActivity($_SESSION['user_id'], 'password_change', 'Mot de passe modifié');
                
                $this->session->setFlash('success', 'Mot de passe modifié avec succès.');
                $this->redirect('/profile');
            } else {
                $this->session->setFlash('error', 'Erreur lors de la modification du mot de passe.');
                $this->redirect('/profile');
            }
        }
    }
    
    private function validateRegistration($data)
    {
        $errors = [];
        
        // Validation de l'email
        if (empty($data['email'])) {
            $errors['email'] = "L'email est requis.";
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Format d'email invalide.";
        } elseif (User::emailExists($data['email'])) {
            $errors['email'] = "Cet email est déjà utilisé.";
        }
        
        // Validation du mot de passe
        if (empty($data['password'])) {
            $errors['password'] = "Le mot de passe est requis.";
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
        } elseif ($data['password'] !== $data['password_confirmation']) {
            $errors['password_confirmation'] = "Les mots de passe ne correspondent pas.";
        }
        
        // Validation du prénom
        if (empty($data['first_name'])) {
            $errors['first_name'] = "Le prénom est requis.";
        } elseif (strlen($data['first_name']) < 2) {
            $errors['first_name'] = "Le prénom doit contenir au moins 2 caractères.";
        }
        
        // Validation du nom
        if (empty($data['last_name'])) {
            $errors['last_name'] = "Le nom est requis.";
        }
        
        return $errors;
    }
    
    private function sendWelcomeEmail($userData)
    {
        if (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            return;
        }
        
        $subject = "Bienvenue sur InvoicePro !";
        $message = "
            <html>
            <head>
                <title>Bienvenue sur InvoicePro</title>
            </head>
            <body>
                <h2>Bienvenue {$userData['first_name']} !</h2>
                <p>Merci de vous être inscrit sur InvoicePro, votre solution de facturation moderne et fiable.</p>
                <p>Vous pouvez maintenant :</p>
                <ul>
                    <li>Créer et gérer vos factures</li>
                    <li>Gérer vos clients</li>
                    <li>Suivre vos paiements</li>
                    <li>Générer des rapports</li>
                </ul>
                <p>Si vous avez des questions, n'hésitez pas à nous contacter.</p>
                <br>
                <p>Cordialement,<br>L'équipe InvoicePro</p>
            </body>
            </html>
        ";
        
        $headers = [
            'From' => $_ENV['MAIL_FROM_ADDRESS'],
            'Reply-To' => $_ENV['MAIL_FROM_ADDRESS'],
            'X-Mailer' => 'PHP/' . phpversion(),
            'MIME-Version' => '1.0',
            'Content-type' => 'text/html; charset=utf-8'
        ];
        
        mail($userData['email'], $subject, $message, $headers);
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
