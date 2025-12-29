<?php
/**
 * Point d'entrée principal de l'application InvoicePro
 * Gère le routing et l'initialisation de l'application
 */

// Démarrage de la session
session_start();

// Configuration de base
define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', __DIR__);
define('UPLOAD_PATH', PUBLIC_ROOT . '/uploads');

// Vérification des exigences PHP
if (version_compare(PHP_VERSION, '7.4.0') < 0) {
    die("InvoicePro nécessite PHP 7.4.0 ou supérieur. Version actuelle: " . PHP_VERSION);
}

// Vérification des extensions requises
$required_extensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'gd'];
$missing_extensions = [];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing_extensions[] = $ext;
    }
}

if (!empty($missing_extensions)) {
    die("Extensions PHP manquantes: " . implode(', ', $missing_extensions) . 
        ". Veuillez les activer dans php.ini.");
}

// Vérification de la présence du fichier .env
if (!file_exists(APP_ROOT . '/.env')) {
    if (file_exists(APP_ROOT . '/.env.example')) {
        copy(APP_ROOT . '/.env.example', APP_ROOT . '/.env');
        // Rediriger pour la configuration
        header('Location: /install');
        exit;
    } else {
        die("Fichier de configuration .env manquant. Veuillez créer un fichier .env basé sur .env.example");
    }
}

// Chargement de l'autoloader Composer
if (file_exists(APP_ROOT . '/vendor/autoload.php')) {
    require_once APP_ROOT . '/vendor/autoload.php';
} else {
    die("Veuillez exécuter 'composer install' pour installer les dépendances.");
}

// Chargement des variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(APP_ROOT);
$dotenv->load();

// Configuration du fuseau horaire
date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'Africa/Abidjan');

// Configuration des rapports d'erreurs
if ($_ENV['APP_ENV'] === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Initialisation de l'application
require_once APP_ROOT . '/app/Core/Application.php';

try {
    $app = new App\Core\Application();
    $app->run();
} catch (Exception $e) {
    // Gestion des erreurs globales
    http_response_code(500);
    
    if ($_ENV['APP_ENV'] === 'production') {
        // Page d'erreur générique en production
        include APP_ROOT . '/app/Views/errors/500.php';
    } else {
        // Afficher les détails de l'erreur en développement
        echo "<h1>Erreur d'application</h1>";
        echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><strong>Fichier:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
        echo "<p><strong>Ligne:</strong> " . htmlspecialchars($e->getLine()) . "</p>";
        echo "<pre><code>" . htmlspecialchars($e->getTraceAsString()) . "</code></pre>";
    }
    
    // Journalisation de l'erreur
    error_log("InvoicePro Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
}
