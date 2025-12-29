<?php
/**
 * Script de vérification de la sécurité du répertoire uploads
 */

$uploadDir = __DIR__ . '/public/uploads';

function checkUploadsSecurity($dir)
{
    $checks = [
        'htaccess_exists' => file_exists($dir . '/.htaccess'),
        'htaccess_writable' => is_writable($dir . '/.htaccess'),
        'directory_writable' => is_writable($dir),
        'php_disabled' => false,
        'indexes_disabled' => false,
        'safe_permissions' => (substr(sprintf('%o', fileperms($dir)), -4) == '0755'),
        'dangerous_files' => []
    ];
    
    // Vérifier le contenu du .htaccess
    if ($checks['htaccess_exists']) {
        $content = file_get_contents($dir . '/.htaccess');
        
        $checks['php_disabled'] = (
            strpos($content, 'php_flag engine off') !== false ||
            strpos($content, 'Deny from all') !== false ||
            strpos($content, 'RemoveHandler .php') !== false
        );
        
        $checks['indexes_disabled'] = (
            strpos($content, 'Options -Indexes') !== false
        );
    }
    
    // Rechercher des fichiers dangereux
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    $dangerousExtensions = ['php', 'phtml', 'php5', 'php7', 'phar', 'exe', 'bat', 'cmd', 'sh', 'py', 'pl'];
    
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
            if (in_array($ext, $dangerousExtensions)) {
                $checks['dangerous_files'][] = $file->getPathname();
            }
        }
    }
    
    return $checks;
}

function generateSecurityReport($checks)
{
    echo "=== RAPPORT DE SÉCURITÉ UPLOADS ===\n\n";
    
    foreach ($checks as $check => $value) {
        if (is_bool($value)) {
            $status = $value ? "✅ PASS" : "❌ FAIL";
            echo str_pad($check, 25) . ": " . $status . "\n";
        } elseif (is_array($value)) {
            echo str_pad($check, 25) . ": " . count($value) . " fichier(s) trouvé(s)\n";
            if (!empty($value)) {
                foreach ($value as $file) {
                    echo "  - " . $file . "\n";
                }
            }
        } else {
            echo str_pad($check, 25) . ": " . $value . "\n";
        }
    }
    
    echo "\n=== RECOMMANDATIONS ===\n";
    
    if (!$checks['htaccess_exists']) {
        echo "1. Créer un fichier .htaccess dans le répertoire uploads\n";
    }
    
    if (!$checks['php_disabled']) {
        echo "2. Désactiver l'exécution de PHP dans le .htaccess\n";
    }
    
    if (!$checks['indexes_disabled']) {
        echo "3. Désactiver le listing des fichiers\n";
    }
    
    if (!$checks['safe_permissions']) {
        echo "4. Changer les permissions du répertoire à 0755\n";
    }
    
    if (!empty($checks['dangerous_files'])) {
        echo "5. Supprimer les fichiers dangereux détectés\n";
    }
    
    if ($checks['directory_writable']) {
        echo "6. Restreindre l'écriture sur le répertoire uploads\n";
    }
}

// Exécuter la vérification
$securityChecks = checkUploadsSecurity($uploadDir);
generateSecurityReport($securityChecks);
