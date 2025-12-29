
## **6. install.php**
```php
<?php
/**
 * Script d'installation pour InvoicePro MVP
 * 
 * Ce script automatise l'installation de l'application
 * en configurant l'environnement, la base de données et les permissions.
 */

// ============================================
// CONFIGURATION
// ============================================

define('APP_NAME', 'InvoicePro MVP');
define('APP_VERSION', '1.0.0');
define('MIN_PHP_VERSION', '7.4.0');
define('MIN_MYSQL_VERSION', '5.7.8');

// ============================================
// FONCTIONS UTILITAIRES
// ============================================

/**
 * Affiche un message avec couleur
 */
function message($text, $type = 'info')
{
    $colors = [
        'success' => "\033[32m",
        'error' => "\033[31m",
        'warning' => "\033[33m",
        'info' => "\033[36m",
        'title' => "\033[1;34m",
        'reset' => "\033[0m"
    ];
    
    echo $colors[$type] . $text . $colors['reset'] . PHP_EOL;
}

/**
 * Exécute une commande et retourne le résultat
 */
function executeCommand($command)
{
    $output = [];
    $returnVar = 0;
    exec($command . ' 2>&1', $output, $returnVar);
    
    return [
        'success' => $returnVar === 0,
        'output' => implode(PHP_EOL, $output),
        'code' => $returnVar
    ];
}

/**
 * Vérifie si une extension PHP est chargée
 */
function checkPhpExtension($extension)
{
    if (!extension_loaded($extension)) {
        message("❌ Extension PHP '$extension' non chargée", 'error');
        return false;
    }
    message("✅ Extension PHP '$extension' chargée", 'success');
    return true;
}

/**
 * Vérifie la version de PHP
 */
function checkPhpVersion()
{
    if (version_compare(PHP_VERSION, MIN_PHP_VERSION, '<')) {
        message("❌ PHP " . MIN_PHP_VERSION . " ou supérieur requis. Version actuelle: " . PHP_VERSION, 'error');
        return false;
    }
    message("✅ PHP " . PHP_VERSION . " (minimum " . MIN_PHP_VERSION . " requis)", 'success');
    return true;
}

/**
 * Vérifie si Composer est installé
 */
function checkComposer()
{
    $result = executeCommand('composer --version');
    if (!$result['success']) {
        message("❌ Composer n'est pas installé ou n'est pas dans le PATH", 'error');
        return false;
    }
    message("✅ Composer installé: " . $result['output'], 'success');
    return true;
}

/**
 * Vérifie si MySQL est disponible
 */
function checkMySQL()
{
    $result = executeCommand('mysql --version');
    if (!$result['success']) {
        message("⚠️  MySQL n'est pas installé ou n'est pas dans le PATH", 'warning');
        return false;
    }
    
    // Extraire la version
    preg_match('/Ver (\d+\.\d+\.\d+)/', $result['output'], $matches);
    $version = $matches[1] ?? '0.0.0';
    
    if (version_compare($version, MIN_MYSQL_VERSION, '<')) {
        message("⚠️  MySQL " . MIN_MYSQL_VERSION . " ou supérieur recommandé. Version actuelle: " . $version, 'warning');
    } else {
        message("✅ MySQL " . $version . " (minimum " . MIN_MYSQL_VERSION . " recommandé)", 'success');
    }
    
    return true;
}

/**
 * Crée le fichier .env à partir de .env.example
 */
function createEnvFile()
{
    if (!file_exists('.env.example')) {
        message("❌ Fichier .env.example non trouvé", 'error');
        return false;
    }
    
    if (file_exists('.env')) {
        $backupName = '.env.backup-' . date('Ymd-His');
        copy('.env', $backupName);
        message("⚠️  Fichier .env existant sauvegardé sous: $backupName", 'warning');
    }
    
    copy('.env.example', '.env');
    message("✅ Fichier .env créé à partir de .env.example", 'success');
    return true;
}

/**
 * Configure le fichier .env avec les informations fournies
 */
function configureEnvFile($config)
{
    if (!file_exists('.env')) {
        message("❌ Fichier .env non trouvé", 'error');
        return false;
    }
    
    $content = file_get_contents('.env');
    
    // Remplacer les valeurs
    foreach ($config as $key => $value) {
        $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
        $replacement = $key . '=' . $value;
        
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $replacement, $content);
        } else {
            // Si la clé n'existe pas, l'ajouter
            $content .= PHP_EOL . $replacement;
        }
    }
    
    file_put_contents('.env', $content);
    message("✅ Fichier .env configuré", 'success');
    return true;
}

/**
 * Installe les dépendances Composer
 */
function installComposerDependencies($dev = false)
{
    message("📦 Installation des dépendances Composer...", 'info');
    
    $command = $dev ? 'composer install' : 'composer install --no-dev --optimize-autoloader';
    $result = executeCommand($command);
    
    if ($result['success']) {
        message("✅ Dépendances Composer installées avec succès", 'success');
        return true;
    } else {
        message("❌ Erreur lors de l'installation des dépendances: " . $result['output'], 'error');
        return false;
    }
}

/**
 * Crée la base de données et importe le schéma
 */
function setupDatabase($host, $username, $password, $database)
{
    message("🗄️  Configuration de la base de données...", 'info');
    
    try {
        // Connexion sans base de données spécifique
        $dsn = "mysql:host=$host;port=3306;charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        
        // Créer la base de données si elle n'existe pas
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$database`");
        
        message("✅ Base de données '$database' créée ou vérifiée", 'success');
        
        // Importer le schéma SQL
        $sqlFile = 'database/invoicepro_mvp.sql';
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            
            // Exécuter les requêtes une par une
            $queries = explode(';', $sql);
            foreach ($queries as $query) {
                $query = trim($query);
                if (!empty($query) && !preg_match('/^--/', $query)) {
                    try {
                        $pdo->exec($query);
                    } catch (PDOException $e) {
                        // Ignorer certaines erreurs comme les tables existantes
                        if (strpos($e->getMessage(), 'already exists') === false) {
                            throw $e;
                        }
                    }
                }
            }
            
            message("✅ Schéma de base de données importé", 'success');
        } else {
            message("⚠️  Fichier SQL non trouvé: $sqlFile", 'warning');
        }
        
        return true;
        
    } catch (PDOException $e) {
        message("❌ Erreur de base de données: " . $e->getMessage(), 'error');
        return false;
    }
}

/**
 * Configure les permissions des fichiers
 */
function setupPermissions()
{
    message("🔐 Configuration des permissions...", 'info');
    
    $directories = [
        'storage',
        'storage/logs',
        'storage/cache',
        'storage/sessions',
        'public/uploads',
        'public/temp-pdfs'
    ];
    
    $success = true;
    foreach ($directories as $dir) {
        if (!file_exists($dir)) {
            if (!mkdir($dir, 0755, true)) {
                message("❌ Impossible de créer le répertoire: $dir", 'error');
                $success = false;
            } else {
                message("✅ Répertoire créé: $dir", 'success');
            }
        }
        
        // Configurer les permissions
        if (file_exists($dir)) {
            if (!chmod($dir, 0755)) {
                message("⚠️  Impossible de modifier les permissions de: $dir", 'warning');
            }
        }
    }
    
    // Fichiers spécifiques
    $files = ['.env', 'public/.htaccess'];
    foreach ($files as $file) {
        if (file_exists($file) && !chmod($file, 0644)) {
            message("⚠️  Impossible de modifier les permissions de: $file", 'warning');
        }
    }
    
    if ($success) {
        message("✅ Permissions configurées", 'success');
    }
    
    return $success;
}

/**
 * Génère une clé d'application sécurisée
 */
function generateAppKey()
{
    if (!file_exists('.env')) {
        return false;
    }
    
    $key = 'base64:' . base64_encode(random_bytes(32));
    
    $content = file_get_contents('.env');
    $pattern = '/^APP_KEY=.*$/m';
    $replacement = 'APP_KEY=' . $key;
    
    if (preg_match($pattern, $content)) {
        $content = preg_replace($pattern, $replacement, $content);
    } else {
        $content .= PHP_EOL . $replacement;
    }
    
    file_put_contents('.env', $content);
    message("✅ Clé d'application générée: " . substr($key, 0, 20) . "...", 'success');
    return true;
}

/**
 * Crée un utilisateur administrateur par défaut
 */
function createDefaultAdmin($host, $username, $password, $database)
{
    message("👤 Création de l'administrateur par défaut...", 'info');
    
    try {
        $dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        
        // Vérifier si l'admin existe déjà
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE email = 'admin@invoicepro.com'");
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result['count'] == 0) {
            // Créer l'administrateur
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (email, password, first_name, last_name, company_name, currency, role, is_active) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                'admin@invoicepro.com',
                $adminPassword,
                'Admin',
                'System',
                'InvoicePro',
                'XOF',
                'admin',
                1
            ]);
            
            message("✅ Administrateur créé: admin@invoicepro.com / admin123", 'success');
            message("⚠️  IMPORTANT: Changez le mot de passe après la première connexion!", 'warning');
        } else {
            message("✅ Administrateur existe déjà", 'success');
        }
        
        return true;
        
    } catch (PDOException $e) {
        message("⚠️  Impossible de créer l'administrateur: " . $e->getMessage(), 'warning');
        return false;
    }
}

/**
 * Vérifie les prérequis système
 */
function checkSystemRequirements()
{
    message("🔍 Vérification des prérequis système...", 'title');
    
    $requirements = [
        'PHP Version' => checkPhpVersion(),
        'Composer' => checkComposer(),
        'MySQL' => checkMySQL(),
        'PDO Extension' => checkPhpExtension('pdo'),
        'PDO MySQL' => checkPhpExtension('pdo_mysql'),
        'MBString' => checkPhpExtension('mbstring'),
        'JSON' => checkPhpExtension('json'),
        'GD Library' => checkPhpExtension('gd'),
        'CURL' => checkPhpExtension('curl'),
        'ZIP' => checkPhpExtension('zip'),
        'FileInfo' => checkPhpExtension('fileinfo'),
    ];
    
    $failed = array_filter($requirements, function($status) {
        return $status === false;
    });
    
    if (count($failed) > 0) {
        message("❌ " . count($failed) . " prérequis non satisfaits", 'error');
        return false;
    }
    
    message("✅ Tous les prérequis sont satisfaits", 'success');
    return true;
}

/**
 * Affiche le résumé de l'installation
 */
function showInstallationSummary($config)
{
    message("=" . str_repeat("=", 60), 'title');
    message("📋 RÉSUMÉ DE L'INSTALLATION", 'title');
    message("=" . str_repeat("=", 60), 'title');
    
    $summary = [
        'Application' => APP_NAME . ' v' . APP_VERSION,
        'URL' => $config['app_url'] ?? 'http://localhost:8080',
        'Environnement' => $config['app_env'] ?? 'development',
        'Base de données' => $config['db_database'] ?? 'invoicepro_mvp',
        'Hôte MySQL' => $config['db_host'] ?? 'localhost',
        'Utilisateur MySQL' => $config['db_username'] ?? 'root',
        'Email administrateur' => 'admin@invoicepro.com',
        'Mot de passe administrateur' => 'admin123',
    ];
    
    foreach ($summary as $label => $value) {
        message(str_pad($label . ":", 25) . " " . $value, 'info');
    }
    
    message("=" . str_repeat("=", 60), 'title');
    message("✅ Installation terminée avec succès!", 'success');
    message("", 'info');
    message("📝 Étapes suivantes:", 'title');
    message("1. Accédez à l'application: " . ($config['app_url'] ?? 'http://localhost:8080'), 'info');
    message("2. Connectez-vous avec admin@invoicepro.com / admin123", 'info');
    message("3. Changez immédiatement le mot de passe administrateur", 'warning');
    message("4. Configurez vos paramètres d'entreprise", 'info');
    message("5. Consultez la documentation pour plus d'informations", 'info');
    message("", 'info');
    message("🛡️  Sécurité recommandée:", 'title');
    message("• Activez HTTPS en production", 'info');
    message("• Changez la clé APP_KEY dans .env", 'info');
    message("• Sauvegardez régulièrement votre base de données", 'info');
    message("• Mettez à jour régulièrement les dépendances", 'info');
}

// ============================================
// POINT D'ENTRÉE PRINCIPAL
// ============================================

function main()
{
    // Vérifier les arguments de ligne de commande
    $options = getopt('', ['setup', 'update', 'help']);
    
    if (isset($options['help'])) {
        message("Usage: php install.php [options]", 'title');
        message("Options:", 'title');
        message("  --setup    Installation complète (interactive)", 'info');
        message("  --update   Mise à jour de l'application", 'info');
        message("  --help     Affiche cette aide", 'info');
        exit(0);
    }
    
    message("=" . str_repeat("=", 60), 'title');
    message("🚀 INSTALLATION DE " . APP_NAME . " v" . APP_VERSION, 'title');
    message("=" . str_repeat("=", 60), 'title');
    
    // Mode update
    if (isset($options['update'])) {
        message("🔄 Mode mise à jour...", 'info');
        return updateInstallation();
    }
    
    // Vérifier les prérequis
    if (!checkSystemRequirements()) {
        message("❌ L'installation ne peut pas continuer", 'error');
        exit(1);
    }
    
    // Mode setup interactif
    if (isset($options['setup']) || !file_exists('.env')) {
        interactiveSetup();
    } else {
        // Installation automatique
        automaticSetup();
    }
}

/**
 * Installation interactive
 */
function interactiveSetup()
{
    message("💻 Mode installation interactive", 'title');
    
    // Collecter les informations de configuration
    $config = [];
    
    $config['app_name'] = readline("Nom de l'application [InvoicePro MVP]: ") ?: 'InvoicePro MVP';
    $config['app_env'] = readline("Environnement (development/production) [development]: ") ?: 'development';
    $config['app_url'] = readline("URL de l'application [http://localhost:8080]: ") ?: 'http://localhost:8080';
    
    message("", 'info');
    message("📊 Configuration de la base de données", 'title');
    $config['db_host'] = readline("Hôte MySQL [localhost]: ") ?: 'localhost';
    $config['db_port'] = readline("Port MySQL [3306]: ") ?: '3306';
    $config['db_database'] = readline("Nom de la base de données [invoicepro_mvp]: ") ?: 'invoicepro_mvp';
    $config['db_username'] = readline("Utilisateur MySQL [root]: ") ?: 'root';
    $config['db_password'] = readline("Mot de passe MySQL []: ") ?: '';
    
    message("", 'info');
    $confirm = readline("Confirmer l'installation? (oui/non) [oui]: ") ?: 'oui';
    
    if (strtolower($confirm) !== 'oui' && strtolower($confirm) !== 'o') {
        message("❌ Installation annulée", 'error');
        exit(0);
    }
    
    // Exécuter l'installation
    executeInstallation($config);
}

/**
 * Installation automatique
 */
function automaticSetup()
{
    message("⚡ Mode installation automatique", 'title');
    
    // Configuration par défaut
    $config = [
        'app_name' => 'InvoicePro MVP',
        'app_env' => 'development',
        'app_url' => 'http://localhost:8080',
        'db_host' => 'localhost',
        'db_port' => '3306',
        'db_database' => 'invoicepro_mvp',
        'db_username' => 'root',
        'db_password' => '',
    ];
    
    executeInstallation($config);
}

/**
 * Exécute le processus d'installation
 */
function executeInstallation($config)
{
    message("", 'info');
    message("⏳ Démarrage de l'installation...", 'title');
    
    $steps = [
        'Création du fichier .env' => fn() => createEnvFile(),
        'Configuration de l\'environnement' => fn() => configureEnvFile([
            'APP_NAME' => '"' . $config['app_name'] . '"',
            'APP_ENV' => $config['app_env'],
            'APP_URL' => $config['app_url'],
            'DB_HOST' => $config['db_host'],
            'DB_PORT' => $config['db_port'],
            'DB_DATABASE' => $config['db_database'],
            'DB_USERNAME' => $config['db_username'],
            'DB_PASSWORD' => $config['db_password'],
        ]),
        'Génération de la clé d\'application' => fn() => generateAppKey(),
        'Installation des dépendances Composer' => fn() => installComposerDependencies($config['app_env'] === 'development'),
        'Configuration de la base de données' => fn() => setupDatabase(
            $config['db_host'],
            $config['db_username'],
            $config['db_password'],
            $config['db_database']
        ),
        'Création de l\'administrateur par défaut' => fn() => createDefaultAdmin(
            $config['db_host'],
            $config['db_username'],
            $config['db_password'],
            $config['db_database']
        ),
        'Configuration des permissions' => fn() => setupPermissions(),
    ];
    
    $success = true;
    foreach ($steps as $stepName => $stepFunction) {
        message("", 'info');
        message("➡️  $stepName...", 'info');
        
        try {
            $result = $stepFunction();
            if (!$result) {
                $success = false;
                message("❌ Échec de l'étape: $stepName", 'error');
                
                $continue = readline("Continuer malgré l'erreur? (oui/non) [non]: ") ?: 'non';
                if (strtolower($continue) !== 'oui' && strtolower($continue) !== 'o') {
                    message("❌ Installation interrompue", 'error');
                    exit(1);
                }
            }
        } catch (Exception $e) {
            $success = false;
            message("❌ Erreur lors de l'étape '$stepName': " . $e->getMessage(), 'error');
        }
    }
    
    if ($success) {
        showInstallationSummary($config);
    } else {
        message("⚠️  Installation terminée avec des erreurs", 'warning');
        message("Veuillez vérifier les problèmes ci-dessus avant d'utiliser l'application.", 'warning');
    }
}

/**
 * Mise à jour de l'installation
 */
function updateInstallation()
{
    message("🔄 Mise à jour de l'application...", 'title');
    
    $steps = [
        'Mise à jour des dépendances Composer' => fn() => executeCommand('composer update --no-dev'),
        'Nettoyage du cache' => fn() => executeCommand('php -r "if (function_exists(\"opcache_reset\")) { opcache_reset(); }"'),
        'Optimisation de l\'autoloader' => fn() => executeCommand('composer dump-autoload --optimize'),
    ];
    
    foreach ($steps as $stepName => $stepFunction) {
        message("➡️  $stepName...", 'info');
        $result = $stepFunction();
        
        if ($result['success']) {
            message("✅ $stepName terminé", 'success');
        } else {
            message("⚠️  $stepName a échoué: " . $result['output'], 'warning');
        }
    }
    
    message("✅ Mise à jour terminée", 'success');
}

// ============================================
// EXÉCUTION
// ============================================

// Vérifier si le script est exécuté en ligne de commande
if (php_sapi_name() !== 'cli') {
    message("❌ Ce script doit être exécuté en ligne de commande", 'error');
    exit(1);
}

// Démarrer l'installation
try {
    main();
} catch (Exception $e) {
    message("❌ Erreur fatale: " . $e->getMessage(), 'error');
    message("Trace: " . $e->getTraceAsString(), 'error');
    exit(1);
}
