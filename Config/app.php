<?php
namespace App\Config;

use Dotenv\Dotenv;

class AppConfig
{
    private static $config = null;
    
    /**
     * Charger toute la configuration de l'application
     */
    public static function load(): array
    {
        if (self::$config !== null) {
            return self::$config;
        }
        
        // Charger les variables d'environnement
        self::loadEnvironment();
        
        // Construire la configuration
        self::$config = [
            // Configuration de base
            'app' => self::getAppConfig(),
            'database' => self::getDatabaseConfig(),
            'mail' => self::getMailConfig(),
            'payment' => self::getPaymentConfig(),
            'storage' => self::getStorageConfig(),
            'security' => self::getSecurityConfig(),
            'features' => self::getFeaturesConfig(),
            'services' => self::getServicesConfig(),
            'cache' => self::getCacheConfig(),
            'session' => self::getSessionConfig(),
            'queue' => self::getQueueConfig(),
            'logging' => self::getLoggingConfig(),
            'invoice' => self::getInvoiceConfig(),
            'tax' => self::getTaxConfig(),
            'notification' => self::getNotificationConfig(),
            'integration' => self::getIntegrationConfig(),
        ];
        
        return self::$config;
    }
    
    /**
     * Charger les variables d'environnement
     */
    private static function loadEnvironment(): void
    {
        $envFile = dirname(__DIR__, 2) . '/.env';
        
        if (file_exists($envFile)) {
            $dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
            $dotenv->load();
        } else {
            // Valeurs par défaut pour le développement
            $_ENV['APP_ENV'] = $_ENV['APP_ENV'] ?? 'development';
            $_ENV['APP_DEBUG'] = $_ENV['APP_DEBUG'] ?? 'true';
            $_ENV['APP_URL'] = $_ENV['APP_URL'] ?? 'http://localhost:8000';
            $_ENV['APP_TIMEZONE'] = $_ENV['APP_TIMEZONE'] ?? 'Africa/Abidjan';
            $_ENV['APP_LOCALE'] = $_ENV['APP_LOCALE'] ?? 'fr';
            $_ENV['APP_CURRENCY'] = $_ENV['APP_CURRENCY'] ?? 'XOF';
        }
    }
    
    /**
     * Configuration de base de l'application
     */
    private static function getAppConfig(): array
    {
        return [
            'name' => $_ENV['APP_NAME'] ?? 'InvoicePro',
            'version' => $_ENV['APP_VERSION'] ?? '1.0.0',
            'env' => $_ENV['APP_ENV'] ?? 'production',
            'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'url' => rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/'),
            'timezone' => $_ENV['APP_TIMEZONE'] ?? 'Africa/Abidjan',
            'locale' => $_ENV['APP_LOCALE'] ?? 'fr',
            'currency' => $_ENV['APP_CURRENCY'] ?? 'XOF',
            'maintenance' => filter_var($_ENV['APP_MAINTENANCE'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'maintenance_message' => $_ENV['APP_MAINTENANCE_MESSAGE'] ?? 
                                    'L\'application est en maintenance. Veuillez réessayer plus tard.',
            'support_email' => $_ENV['APP_SUPPORT_EMAIL'] ?? 'support@invoicepro.com',
            'support_phone' => $_ENV['APP_SUPPORT_PHONE'] ?? '+225 00 00 00 00',
            'company_name' => $_ENV['APP_COMPANY_NAME'] ?? 'InvoicePro SAS',
            'company_address' => $_ENV['APP_COMPANY_ADDRESS'] ?? 'Abidjan, Côte d\'Ivoire',
            'company_siret' => $_ENV['APP_COMPANY_SIRET'] ?? '',
            'company_vat' => $_ENV['APP_COMPANY_VAT'] ?? '',
            'terms_url' => $_ENV['APP_TERMS_URL'] ?? '/terms',
            'privacy_url' => $_ENV['APP_PRIVACY_URL'] ?? '/privacy',
            'cookies_url' => $_ENV['APP_COOKIES_URL'] ?? '/cookies',
        ];
    }
    
    /**
     * Configuration de la base de données
     */
    private static function getDatabaseConfig(): array
    {
        return [
            'driver' => $_ENV['DB_DRIVER'] ?? 'mysql',
            'host' => $_ENV['DB_HOST'] ?? 'localhost',
            'port' => $_ENV['DB_PORT'] ?? 3306,
            'database' => $_ENV['DB_DATABASE'] ?? 'invoicepro',
            'username' => $_ENV['DB_USERNAME'] ?? 'root',
            'password' => $_ENV['DB_PASSWORD'] ?? '',
            'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
            'collation' => $_ENV['DB_COLLATION'] ?? 'utf8mb4_unicode_ci',
            'prefix' => $_ENV['DB_PREFIX'] ?? '',
            'engine' => $_ENV['DB_ENGINE'] ?? 'InnoDB',
            'strict' => filter_var($_ENV['DB_STRICT'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'ssl' => [
                'ca' => $_ENV['DB_SSL_CA'] ?? null,
                'key' => $_ENV['DB_SSL_KEY'] ?? null,
                'cert' => $_ENV['DB_SSL_CERT'] ?? null,
                'verify' => filter_var($_ENV['DB_SSL_VERIFY'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
            'pooling' => [
                'enabled' => filter_var($_ENV['DB_POOLING_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'min_connections' => (int) ($_ENV['DB_MIN_CONNECTIONS'] ?? 1),
                'max_connections' => (int) ($_ENV['DB_MAX_CONNECTIONS'] ?? 10),
                'idle_timeout' => (int) ($_ENV['DB_IDLE_TIMEOUT'] ?? 60),
            ],
            'backup' => [
                'enabled' => filter_var($_ENV['DB_BACKUP_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'schedule' => $_ENV['DB_BACKUP_SCHEDULE'] ?? 'daily',
                'retention_days' => (int) ($_ENV['DB_BACKUP_RETENTION'] ?? 30),
                'compress' => filter_var($_ENV['DB_BACKUP_COMPRESS'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
        ];
    }
    
    /**
     * Configuration des emails
     */
    private static function getMailConfig(): array
    {
        return [
            'driver' => $_ENV['MAIL_DRIVER'] ?? 'smtp',
            'host' => $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com',
            'port' => (int) ($_ENV['MAIL_PORT'] ?? 587),
            'username' => $_ENV['MAIL_USERNAME'] ?? '',
            'password' => $_ENV['MAIL_PASSWORD'] ?? '',
            'encryption' => $_ENV['MAIL_ENCRYPTION'] ?? 'tls',
            'from' => [
                'address' => $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@invoicepro.com',
                'name' => $_ENV['MAIL_FROM_NAME'] ?? 'InvoicePro',
            ],
            'reply_to' => [
                'address' => $_ENV['MAIL_REPLY_TO_ADDRESS'] ?? 'support@invoicepro.com',
                'name' => $_ENV['MAIL_REPLY_TO_NAME'] ?? 'Support InvoicePro',
            ],
            'queue' => [
                'enabled' => filter_var($_ENV['MAIL_QUEUE_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'connection' => $_ENV['MAIL_QUEUE_CONNECTION'] ?? 'database',
            ],
            'templates' => [
                'invoice_sent' => $_ENV['MAIL_TEMPLATE_INVOICE_SENT'] ?? 'invoice-sent',
                'invoice_paid' => $_ENV['MAIL_TEMPLATE_INVOICE_PAID'] ?? 'invoice-paid',
                'invoice_overdue' => $_ENV['MAIL_TEMPLATE_INVOICE_OVERDUE'] ?? 'invoice-overdue',
                'welcome' => $_ENV['MAIL_TEMPLATE_WELCOME'] ?? 'welcome',
                'password_reset' => $_ENV['MAIL_TEMPLATE_PASSWORD_RESET'] ?? 'password-reset',
            ],
        ];
    }
    
    /**
     * Configuration des paiements
     */
    private static function getPaymentConfig(): array
    {
        return [
            'default_currency' => $_ENV['PAYMENT_DEFAULT_CURRENCY'] ?? 'XOF',
            'default_method' => $_ENV['PAYMENT_DEFAULT_METHOD'] ?? 'cash',
            'currencies' => explode(',', $_ENV['PAYMENT_CURRENCIES'] ?? 'XOF,EUR,USD'),
            'methods' => [
                'cash' => [
                    'enabled' => filter_var($_ENV['PAYMENT_CASH_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'name' => 'Espèces',
                ],
                'bank_transfer' => [
                    'enabled' => filter_var($_ENV['PAYMENT_BANK_TRANSFER_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'name' => 'Virement bancaire',
                ],
                'check' => [
                    'enabled' => filter_var($_ENV['PAYMENT_CHECK_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'name' => 'Chèque',
                ],
                'mobile_money' => [
                    'enabled' => filter_var($_ENV['PAYMENT_MOBILE_MONEY_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'name' => 'Mobile Money',
                    'providers' => explode(',', $_ENV['PAYMENT_MM_PROVIDERS'] ?? 'orange,mtn,moov'),
                ],
                'card' => [
                    'enabled' => filter_var($_ENV['PAYMENT_CARD_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'name' => 'Carte bancaire',
                ],
            ],
            'gateways' => [
                'stripe' => [
                    'enabled' => filter_var($_ENV['STRIPE_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'public_key' => $_ENV['STRIPE_PUBLIC_KEY'] ?? '',
                    'secret_key' => $_ENV['STRIPE_SECRET_KEY'] ?? '',
                    'webhook_secret' => $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '',
                ],
                'paypal' => [
                    'enabled' => filter_var($_ENV['PAYPAL_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'client_id' => $_ENV['PAYPAL_CLIENT_ID'] ?? '',
                    'secret' => $_ENV['PAYPAL_SECRET'] ?? '',
                    'environment' => $_ENV['PAYPAL_ENVIRONMENT'] ?? 'sandbox',
                ],
                'paystack' => [
                    'enabled' => filter_var($_ENV['PAYSTACK_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'public_key' => $_ENV['PAYSTACK_PUBLIC_KEY'] ?? '',
                    'secret_key' => $_ENV['PAYSTACK_SECRET_KEY'] ?? '',
                ],
                'orange_money' => [
                    'enabled' => filter_var($_ENV['ORANGE_MONEY_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'merchant_key' => $_ENV['ORANGE_MONEY_MERCHANT_KEY'] ?? '',
                    'api_key' => $_ENV['ORANGE_MONEY_API_KEY'] ?? '',
                ],
                'mtn_money' => [
                    'enabled' => filter_var($_ENV['MTN_MONEY_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'api_key' => $_ENV['MTN_MONEY_API_KEY'] ?? '',
                    'subscription_key' => $_ENV['MTN_MONEY_SUBSCRIPTION_KEY'] ?? '',
                ],
            ],
            'invoice' => [
                'prefix' => $_ENV['INVOICE_PREFIX'] ?? 'INV',
                'next_number' => (int) ($_ENV['INVOICE_NEXT_NUMBER'] ?? 1000),
                'digits' => (int) ($_ENV['INVOICE_DIGITS'] ?? 6),
                'year_format' => $_ENV['INVOICE_YEAR_FORMAT'] ?? 'Y',
                'separator' => $_ENV['INVOICE_SEPARATOR'] ?? '-',
            ],
        ];
    }
    
    /**
     * Configuration du stockage
     */
    private static function getStorageConfig(): array
    {
        return [
            'default' => $_ENV['FILESYSTEM_DISK'] ?? 'local',
            'disks' => [
                'local' => [
                    'driver' => 'local',
                    'root' => dirname(__DIR__, 2) . '/storage/app',
                    'url' => $_ENV['APP_URL'] . '/storage',
                    'visibility' => 'private',
                ],
                'public' => [
                    'driver' => 'local',
                    'root' => dirname(__DIR__, 2) . '/storage/app/public',
                    'url' => $_ENV['APP_URL'] . '/storage',
                    'visibility' => 'public',
                ],
                's3' => [
                    'driver' => 's3',
                    'key' => $_ENV['AWS_ACCESS_KEY_ID'] ?? '',
                    'secret' => $_ENV['AWS_SECRET_ACCESS_KEY'] ?? '',
                    'region' => $_ENV['AWS_DEFAULT_REGION'] ?? 'us-east-1',
                    'bucket' => $_ENV['AWS_BUCKET'] ?? '',
                    'url' => $_ENV['AWS_URL'] ?? '',
                    'endpoint' => $_ENV['AWS_ENDPOINT'] ?? '',
                    'use_path_style_endpoint' => filter_var($_ENV['AWS_USE_PATH_STYLE_ENDPOINT'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ],
                'wasabi' => [
                    'driver' => 's3',
                    'key' => $_ENV['WASABI_ACCESS_KEY_ID'] ?? '',
                    'secret' => $_ENV['WASABI_SECRET_ACCESS_KEY'] ?? '',
                    'region' => $_ENV['WASABI_DEFAULT_REGION'] ?? 'us-east-1',
                    'bucket' => $_ENV['WASABI_BUCKET'] ?? '',
                    'endpoint' => 'https://s3.wasabisys.com',
                ],
            ],
            'uploads' => [
                'max_size' => (int) ($_ENV['UPLOAD_MAX_SIZE'] ?? 2048), // KB
                'allowed_types' => explode(',', $_ENV['UPLOAD_ALLOWED_TYPES'] ?? 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx'),
                'max_files' => (int) ($_ENV['UPLOAD_MAX_FILES'] ?? 10),
                'path' => [
                    'logos' => 'logos',
                    'invoices' => 'invoices',
                    'clients' => 'clients',
                    'products' => 'products',
                    'payments' => 'payments',
                    'backups' => 'backups',
                ],
            ],
        ];
    }
    
    /**
     * Configuration de sécurité
     */
    private static function getSecurityConfig(): array
    {
        return [
            'encryption' => [
                'key' => $_ENV['APP_KEY'] ?? '',
                'cipher' => $_ENV['APP_CIPHER'] ?? 'AES-256-CBC',
            ],
            'hashing' => [
                'driver' => $_ENV['HASH_DRIVER'] ?? 'bcrypt',
                'bcrypt' => [
                    'rounds' => (int) ($_ENV['BCRYPT_ROUNDS'] ?? 10),
                ],
                'argon' => [
                    'memory' => (int) ($_ENV['ARGON_MEMORY'] ?? 1024),
                    'threads' => (int) ($_ENV['ARGON_THREADS'] ?? 2),
                    'time' => (int) ($_ENV['ARGON_TIME'] ?? 2),
                ],
            ],
            'authentication' => [
                'guard' => $_ENV['AUTH_GUARD'] ?? 'web',
                'providers' => [
                    'users' => [
                        'driver' => $_ENV['AUTH_PROVIDER'] ?? 'database',
                        'table' => $_ENV['AUTH_TABLE'] ?? 'users',
                    ],
                ],
                'passwords' => [
                    'expire' => (int) ($_ENV['PASSWORD_RESET_EXPIRE'] ?? 60), // minutes
                    'throttle' => (int) ($_ENV['PASSWORD_RESET_THROTTLE'] ?? 60), // seconds
                ],
            ],
            'session' => [
                'driver' => $_ENV['SESSION_DRIVER'] ?? 'file',
                'lifetime' => (int) ($_ENV['SESSION_LIFETIME'] ?? 120), // minutes
                'expire_on_close' => filter_var($_ENV['SESSION_EXPIRE_ON_CLOSE'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'encrypt' => filter_var($_ENV['SESSION_ENCRYPT'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'same_site' => $_ENV['SESSION_SAME_SITE'] ?? 'lax',
                'secure' => filter_var($_ENV['SESSION_SECURE'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'http_only' => filter_var($_ENV['SESSION_HTTP_ONLY'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            'cors' => [
                'allowed_origins' => explode(',', $_ENV['CORS_ALLOWED_ORIGINS'] ?? '*'),
                'allowed_methods' => explode(',', $_ENV['CORS_ALLOWED_METHODS'] ?? 'GET,POST,PUT,DELETE,OPTIONS'),
                'allowed_headers' => explode(',', $_ENV['CORS_ALLOWED_HEADERS'] ?? '*'),
                'exposed_headers' => explode(',', $_ENV['CORS_EXPOSED_HEADERS'] ?? ''),
                'max_age' => (int) ($_ENV['CORS_MAX_AGE'] ?? 0),
                'supports_credentials' => filter_var($_ENV['CORS_SUPPORTS_CREDENTIALS'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
            'rate_limiting' => [
                'enabled' => filter_var($_ENV['RATE_LIMITING_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'max_attempts' => (int) ($_ENV['RATE_LIMIT_MAX_ATTEMPTS'] ?? 60),
                'decay_minutes' => (int) ($_ENV['RATE_LIMIT_DECAY_MINUTES'] ?? 1),
                'by_ip' => filter_var($_ENV['RATE_LIMIT_BY_IP'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            'two_factor' => [
                'enabled' => filter_var($_ENV['TWO_FACTOR_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'issuer' => $_ENV['TWO_FACTOR_ISSUER'] ?? 'InvoicePro',
                'digits' => (int) ($_ENV['TWO_FACTOR_DIGITS'] ?? 6),
                'period' => (int) ($_ENV['TWO_FACTOR_PERIOD'] ?? 30),
                'algorithm' => $_ENV['TWO_FACTOR_ALGORITHM'] ?? 'sha1',
            ],
        ];
    }
    
    /**
     * Configuration des fonctionnalités
     */
    private static function getFeaturesConfig(): array
    {
        return [
            'general' => [
                'multi_user' => filter_var($_ENV['FEATURE_MULTI_USER'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'multi_company' => filter_var($_ENV['FEATURE_MULTI_COMPANY'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'multi_currency' => filter_var($_ENV['FEATURE_MULTI_CURRENCY'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'multi_language' => filter_var($_ENV['FEATURE_MULTI_LANGUAGE'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            'invoice' => [
                'recurring' => filter_var($_ENV['FEATURE_RECURRING_INVOICES'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'estimates' => filter_var($_ENV['FEATURE_ESTIMATES'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'proforma' => filter_var($_ENV['FEATURE_PROFORMA'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'credit_notes' => filter_var($_ENV['FEATURE_CREDIT_NOTES'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'delivery_notes' => filter_var($_ENV['FEATURE_DELIVERY_NOTES'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'electronic' => filter_var($_ENV['FEATURE_ELECTRONIC_INVOICES'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'signature' => filter_var($_ENV['FEATURE_INVOICE_SIGNATURE'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'qr_code' => filter_var($_ENV['FEATURE_INVOICE_QR_CODE'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            'client' => [
                'portal' => filter_var($_ENV['FEATURE_CLIENT_PORTAL'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'self_registration' => filter_var($_ENV['FEATURE_CLIENT_SELF_REGISTRATION'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'credit_limit' => filter_var($_ENV['FEATURE_CLIENT_CREDIT_LIMIT'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'statements' => filter_var($_ENV['FEATURE_CLIENT_STATEMENTS'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            'product' => [
                'inventory' => filter_var($_ENV['FEATURE_INVENTORY'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'categories' => filter_var($_ENV['FEATURE_PRODUCT_CATEGORIES'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'variants' => filter_var($_ENV['FEATURE_PRODUCT_VARIANTS'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'barcode' => filter_var($_ENV['FEATURE_PRODUCT_BARCODE'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
            'reporting' => [
                'financial' => filter_var($_ENV['FEATURE_FINANCIAL_REPORTS'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'tax' => filter_var($_ENV['FEATURE_TAX_REPORTS'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'sales' => filter_var($_ENV['FEATURE_SALES_REPORTS'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'profit_loss' => filter_var($_ENV['FEATURE_PROFIT_LOSS'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'dashboard' => filter_var($_ENV['FEATURE_DASHBOARD'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            'integration' => [
                'api' => filter_var($_ENV['FEATURE_API'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'webhooks' => filter_var($_ENV['FEATURE_WEBHOOKS'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'accounting' => filter_var($_ENV['FEATURE_ACCOUNTING_INTEGRATION'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'crm' => filter_var($_ENV['FEATURE_CRM_INTEGRATION'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'ecommerce' => filter_var($_ENV['FEATURE_ECOMMERCE_INTEGRATION'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
            'ai' => [
                'enabled' => filter_var($_ENV['FEATURE_AI'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'ocr' => filter_var($_ENV['FEATURE_AI_OCR'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'suggestions' => filter_var($_ENV['FEATURE_AI_SUGGESTIONS'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'automation' => filter_var($_ENV['FEATURE_AI_AUTOMATION'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
            'mobile' => [
                'pwa' => filter_var($_ENV['FEATURE_PWA'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'native_app' => filter_var($_ENV['FEATURE_NATIVE_APP'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'offline' => filter_var($_ENV['FEATURE_OFFLINE'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ],
        ];
    }
    
    /**
     * Configuration des services externes
     */
    private static function getServicesConfig(): array
    {
        return [
            'whatsapp' => [
                'enabled' => filter_var($_ENV['WHATSAPP_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'business_id' => $_ENV['WHATSAPP_BUSINESS_ID'] ?? '',
                'phone_number_id' => $_ENV['WHATSAPP_PHONE_NUMBER_ID'] ?? '',
                'access_token' => $_ENV['WHATSAPP_ACCESS_TOKEN'] ?? '',
                'webhook_verify_token' => $_ENV['WHATSAPP_WEBHOOK_VERIFY_TOKEN'] ?? '',
            ],
            'sms' => [
                'enabled' => filter_var($_ENV['SMS_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'provider' => $_ENV['SMS_PROVIDER'] ?? 'twilio',
                'twilio' => [
                    'sid' => $_ENV['TWILIO_SID'] ?? '',
                    'token' => $_ENV['TWILIO_TOKEN'] ?? '',
                    'from' => $_ENV['TWILIO_FROM'] ?? '',
                ],
                'africas_talking' => [
                    'username' => $_ENV['AT_USERNAME'] ?? '',
                    'api_key' => $_ENV['AT_API_KEY'] ?? '',
                    'from' => $_ENV['AT_FROM'] ?? '',
                ],
            ],
            'telegram' => [
                'enabled' => filter_var($_ENV['TELEGRAM_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'bot_token' => $_ENV['TELEGRAM_BOT_TOKEN'] ?? '',
                'chat_id' => $_ENV['TELEGRAM_CHAT_ID'] ?? '',
            ],
            'geolocation' => [
                'enabled' => filter_var($_ENV['GEOLOCATION_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'provider' => $_ENV['GEOLOCATION_PROVIDER'] ?? 'ipapi',
                'ipapi' => [
                    'key' => $_ENV['IPAPI_KEY'] ?? '',
                ],
            ],
            'exchange_rates' => [
                'enabled' => filter_var($_ENV['EXCHANGE_RATES_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'provider' => $_ENV['EXCHANGE_RATES_PROVIDER'] ?? 'exchangerate-api',
                'exchangerate_api' => [
                    'key' => $_ENV['EXCHANGERATE_API_KEY'] ?? '',
                    'url' => $_ENV['EXCHANGERATE_API_URL'] ?? 'https://api.exchangerate-api.com/v4/latest/XOF',
                ],
                'openexchangerates' => [
                    'app_id' => $_ENV['OPENEXCHANGERATES_APP_ID'] ?? '',
                ],
            ],
        ];
    }
    
    /**
     * Configuration du cache
     */
    private static function getCacheConfig(): array
    {
        return [
            'default' => $_ENV['CACHE_DRIVER'] ?? 'file',
            'stores' => [
                'file' => [
                    'driver' => 'file',
                    'path' => dirname(__DIR__, 2) . '/storage/framework/cache/data',
                ],
                'database' => [
                    'driver' => 'database',
                    'table' => 'cache',
                    'connection' => null,
                ],
                'redis' => [
                    'driver' => 'redis',
                    'connection' => $_ENV['REDIS_CONNECTION'] ?? 'default',
                    'host' => $_ENV['REDIS_HOST'] ?? '127.0.0.1',
                    'password' => $_ENV['REDIS_PASSWORD'] ?? null,
                    'port' => (int) ($_ENV['REDIS_PORT'] ?? 6379),
                    'database' => (int) ($_ENV['REDIS_DB'] ?? 0),
                ],
                'memcached' => [
                    'driver' => 'memcached',
                    'persistent_id' => $_ENV['MEMCACHED_PERSISTENT_ID'] ?? '',
                    'sasl' => [
                        $_ENV['MEMCACHED_USERNAME'] ?? '',
                        $_ENV['MEMCACHED_PASSWORD'] ?? '',
                    ],
                    'options' => [],
                    'servers' => [
                        [
                            'host' => $_ENV['MEMCACHED_HOST'] ?? '127.0.0.1',
                            'port' => (int) ($_ENV['MEMCACHED_PORT'] ?? 11211),
                            'weight' => 100,
                        ],
                    ],
                ],
            ],
            'prefix' => $_ENV['CACHE_PREFIX'] ?? 'invoicepro_',
            'ttl' => [
                'default' => (int) ($_ENV['CACHE_TTL_DEFAULT'] ?? 3600), // 1 heure
                'short' => (int) ($_ENV['CACHE_TTL_SHORT'] ?? 300), // 5 minutes
                'long' => (int) ($_ENV['CACHE_TTL_LONG'] ?? 86400), // 24 heures
                'very_long' => (int) ($_ENV['CACHE_TTL_VERY_LONG'] ?? 604800), // 1 semaine
            ],
        ];
    }
    
    /**
     * Configuration des sessions
     */
    private static function getSessionConfig(): array
    {
        return [
            'driver' => $_ENV['SESSION_DRIVER'] ?? 'file',
            'lifetime' => (int) ($_ENV['SESSION_LIFETIME'] ?? 120), // minutes
            'expire_on_close' => filter_var($_ENV['SESSION_EXPIRE_ON_CLOSE'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'encrypt' => filter_var($_ENV['SESSION_ENCRYPT'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'files' => dirname(__DIR__, 2) . '/storage/framework/sessions',
            'connection' => $_ENV['SESSION_CONNECTION'] ?? null,
            'table' => $_ENV['SESSION_TABLE'] ?? 'sessions',
            'store' => $_ENV['SESSION_STORE'] ?? null,
            'lottery' => [2, 100], // probabilité de nettoyage
            'cookie' => $_ENV['SESSION_COOKIE'] ?? 'invoicepro_session',
            'path' => $_ENV['SESSION_PATH'] ?? '/',
            'domain' => $_ENV['SESSION_DOMAIN'] ?? null,
            'secure' => filter_var($_ENV['SESSION_SECURE'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'http_only' => filter_var($_ENV['SESSION_HTTP_ONLY'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'same_site' => $_ENV['SESSION_SAME_SITE'] ?? 'lax',
        ];
    }
    
    /**
     * Configuration des files d'attente
     */
    private static function getQueueConfig(): array
    {
        return [
            'default' => $_ENV['QUEUE_CONNECTION'] ?? 'sync',
            'connections' => [
                'sync' => [
                    'driver' => 'sync',
                ],
                'database' => [
                    'driver' => 'database',
                    'table' => 'jobs',
                    'queue' => 'default',
                    'retry_after' => 90,
                    'after_commit' => false,
                ],
                'redis' => [
                    'driver' => 'redis',
                    'connection' => 'default',
                    'queue' => $_ENV['REDIS_QUEUE'] ?? 'default',
                    'retry_after' => 90,
                    'block_for' => null,
                    'after_commit' => false,
                ],
            ],
            'failed' => [
                'driver' => $_ENV['QUEUE_FAILED_DRIVER'] ?? 'database',
                'database' => $_ENV['DB_CONNECTION'] ?? 'mysql',
                'table' => 'failed_jobs',
            ],
            'max_tries' => (int) ($_ENV['QUEUE_MAX_TRIES'] ?? 3),
            'timeout' => (int) ($_ENV['QUEUE_TIMEOUT'] ?? 60),
            'retry_delay' => (int) ($_ENV['QUEUE_RETRY_DELAY'] ?? 60),
        ];
    }
    
    /**
     * Configuration des logs
     */
    private static function getLoggingConfig(): array
    {
        return [
            'default' => $_ENV['LOG_CHANNEL'] ?? 'stack',
            'channels' => [
                'stack' => [
                    'driver' => 'stack',
                    'channels' => explode(',', $_ENV['LOG_STACK_CHANNELS'] ?? 'single,daily'),
                    'ignore_exceptions' => false,
                ],
                'single' => [
                    'driver' => 'single',
                    'path' => dirname(__DIR__, 2) . '/storage/logs/laravel.log',
                    'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
                    'permission' => 0644,
                ],
                'daily' => [
                    'driver' => 'daily',
                    'path' => dirname(__DIR__, 2) . '/storage/logs/laravel.log',
                    'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
                    'days' => (int) ($_ENV['LOG_DAYS'] ?? 14),
                    'permission' => 0644,
                ],
                'stderr' => [
                    'driver' => 'monolog',
                    'handler' => \Monolog\Handler\StreamHandler::class,
                    'formatter' => $_ENV['LOG_STDERR_FORMATTER'] ?? null,
                    'with' => [
                        'stream' => 'php://stderr',
                    ],
                ],
                'syslog' => [
                    'driver' => 'syslog',
                    'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
                ],
                'errorlog' => [
                    'driver' => 'errorlog',
                    'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
                ],
                'null' => [
                    'driver' => 'monolog',
                    'handler' => \Monolog\Handler\NullHandler::class,
                ],
                'emergency' => [
                    'path' => dirname(__DIR__, 2) . '/storage/logs/laravel.log',
                ],
            ],
            'levels' => [
                'emergency' => 0,
                'alert' => 1,
                'critical' => 2,
                'error' => 3,
                'warning' => 4,
                'notice' => 5,
                'info' => 6,
                'debug' => 7,
            ],
        ];
    }
    
    /**
     * Configuration des factures
     */
    private static function getInvoiceConfig(): array
    {
        return [
            'numbering' => [
                'format' => $_ENV['INVOICE_NUMBER_FORMAT'] ?? '{PREFIX}-{YEAR}{MONTH}-{SEQUENCE}',
                'prefix' => $_ENV['INVOICE_PREFIX'] ?? 'INV',
                'digits' => (int) ($_ENV['INVOICE_DIGITS'] ?? 5),
                'sequence_start' => (int) ($_ENV['INVOICE_SEQUENCE_START'] ?? 1),
                'reset_yearly' => filter_var($_ENV['INVOICE_RESET_YEARLY'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
            'defaults' => [
                'currency' => $_ENV['INVOICE_DEFAULT_CURRENCY'] ?? 'XOF',
                'language' => $_ENV['INVOICE_DEFAULT_LANGUAGE'] ?? 'fr',
                'tax_rate' => (float) ($_ENV['INVOICE_DEFAULT_TAX_RATE'] ?? 18.0),
                'payment_terms' => (int) ($_ENV['INVOICE_DEFAULT_PAYMENT_TERMS'] ?? 30),
                'due_date_days' => (int) ($_ENV['INVOICE_DUE_DATE_DAYS'] ?? 30),
                'late_fee_percentage' => (float) ($_ENV['INVOICE_LATE_FEE_PERCENTAGE'] ?? 5.0),
            ],
            'templates' => [
                'default' => $_ENV['INVOICE_DEFAULT_TEMPLATE'] ?? 'modern',
                'available' => explode(',', $_ENV['INVOICE_AVAILABLE_TEMPLATES'] ?? 'modern,classic,minimal,professional'),
                'path' => dirname(__DIR__, 2) . '/resources/views/invoices/templates',
            ],
            'pdf' => [
                'generator' => $_ENV['INVOICE_PDF_GENERATOR'] ?? 'mpdf',
                'mpdf' => [
                    'mode' => $_ENV['MPDF_MODE'] ?? 'utf-8',
                    'format' => $_ENV['MPDF_FORMAT'] ?? 'A4',
                    'default_font_size' => (int) ($_ENV['MPDF_DEFAULT_FONT_SIZE'] ?? 0),
                    'default_font' => $_ENV['MPDF_DEFAULT_FONT'] ?? 'dejavusans',
                    'margin_left' => (int) ($_ENV['MPDF_MARGIN_LEFT'] ?? 15),
                    'margin_right' => (int) ($_ENV['MPDF_MARGIN_RIGHT'] ?? 15),
                    'margin_top' => (int) ($_ENV['MPDF_MARGIN_TOP'] ?? 16),
                    'margin_bottom' => (int) ($_ENV['MPDF_MARGIN_BOTTOM'] ?? 16),
                    'margin_header' => (int) ($_ENV['MPDF_MARGIN_HEADER'] ?? 9),
                    'margin_footer' => (int) ($_ENV['MPDF_MARGIN_FOOTER'] ?? 9),
                    'orientation' => $_ENV['MPDF_ORIENTATION'] ?? 'P',
                ],
                'dompdf' => [
                    'font_dir' => dirname(__DIR__, 2) . '/storage/fonts',
                    'font_cache' => dirname(__DIR__, 2) . '/storage/fonts',
                    'temp_dir' => dirname(__DIR__, 2) . '/storage/temp',
                    'chroot' => dirname(__DIR__, 2),
                    'log_output_file' => dirname(__DIR__, 2) . '/storage/logs/dompdf.log',
                    'default_media_type' => 'print',
                    'default_paper_size' => 'A4',
                    'default_font' => 'serif',
                    'dpi' => 96,
                    'font_height_ratio' => 1.1,
                    'is_php_enabled' => false,
                    'is_remote_enabled' => true,
                ],
            ],
            'email' => [
                'send_on_create' => filter_var($_ENV['INVOICE_SEND_ON_CREATE'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'send_reminders' => filter_var($_ENV['INVOICE_SEND_REMINDERS'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'reminder_days' => explode(',', $_ENV['INVOICE_REMINDER_DAYS'] ?? '7,3,1'),
                'cc' => $_ENV['INVOICE_EMAIL_CC'] ?? '',
                'bcc' => $_ENV['INVOICE_EMAIL_BCC'] ?? '',
                'subject' => $_ENV['INVOICE_EMAIL_SUBJECT'] ?? 'Facture {invoice_number}',
                'body_template' => $_ENV['INVOICE_EMAIL_BODY_TEMPLATE'] ?? 'default',
            ],
            'archive' => [
                'enabled' => filter_var($_ENV['INVOICE_ARCHIVE_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'years' => (int) ($_ENV['INVOICE_ARCHIVE_YEARS'] ?? 10),
                'path' => dirname(__DIR__, 2) . '/storage/archives/invoices',
                'compress' => filter_var($_ENV['INVOICE_ARCHIVE_COMPRESS'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ],
        ];
    }
    
    /**
     * Configuration des taxes
     */
    private static function getTaxConfig(): array
    {
        return [
            'default_rate' => (float) ($_ENV['TAX_DEFAULT_RATE'] ?? 18.0),
            'inclusive' => filter_var($_ENV['TAX_INCLUSIVE'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'rates' => [
                'standard' => (float) ($_ENV['TAX_RATE_STANDARD'] ?? 18.0),
                'reduced' => (float) ($_ENV['TAX_RATE_REDUCED'] ?? 10.0),
                'super_reduced' => (float) ($_ENV['TAX_RATE_SUPER_REDUCED'] ?? 5.0),
                'zero' => (float) ($_ENV['TAX_RATE_ZERO'] ?? 0.0),
            ],
            'types' => [
                'vat' => [
                    'name' => 'TVA',
                    'enabled' => filter_var($_ENV['TAX_TYPE_VAT_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                ],
                'sales_tax' => [
                    'name' => 'Taxe sur les ventes',
                    'enabled' => filter_var($_ENV['TAX_TYPE_SALES_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ],
                'gst' => [
                    'name' => 'GST',
                    'enabled' => filter_var($_ENV['TAX_TYPE_GST_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ],
            ],
            'calculation' => [
                'rounding' => $_ENV['TAX_ROUNDING'] ?? 'per_item', // per_item, per_line, total
                'rounding_method' => $_ENV['TAX_ROUNDING_METHOD'] ?? 'half_up',
                'precision' => (int) ($_ENV['TAX_PRECISION'] ?? 2),
            ],
            'reporting' => [
                'period' => $_ENV['TAX_REPORTING_PERIOD'] ?? 'monthly', // monthly, quarterly, yearly
                'due_days' => (int) ($_ENV['TAX_REPORTING_DUE_DAYS'] ?? 20),
                'authority' => $_ENV['TAX_AUTHORITY'] ?? 'Direction Générale des Impôts',
                'authority_address' => $_ENV['TAX_AUTHORITY_ADDRESS'] ?? '',
                'authority_phone' => $_ENV['TAX_AUTHORITY_PHONE'] ?? '',
                'authority_email' => $_ENV['TAX_AUTHORITY_EMAIL'] ?? '',
            ],
        ];
    }
    
    /**
     * Configuration des notifications
     */
    private static function getNotificationConfig(): array
    {
        return [
            'channels' => [
                'email' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_EMAIL_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'from' => [
                        'address' => $_ENV['NOTIFICATION_EMAIL_FROM'] ?? 'notifications@invoicepro.com',
                        'name' => $_ENV['NOTIFICATION_EMAIL_FROM_NAME'] ?? 'InvoicePro Notifications',
                    ],
                ],
                'sms' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_SMS_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'from' => $_ENV['NOTIFICATION_SMS_FROM'] ?? 'InvoicePro',
                ],
                'whatsapp' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_WHATSAPP_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'from' => $_ENV['NOTIFICATION_WHATSAPP_FROM'] ?? '',
                ],
                'telegram' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_TELEGRAM_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'bot' => $_ENV['NOTIFICATION_TELEGRAM_BOT'] ?? '',
                ],
                'push' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_PUSH_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'service' => $_ENV['NOTIFICATION_PUSH_SERVICE'] ?? 'firebase',
                    'firebase' => [
                        'server_key' => $_ENV['FIREBASE_SERVER_KEY'] ?? '',
                        'sender_id' => $_ENV['FIREBASE_SENDER_ID'] ?? '',
                    ],
                ],
            ],
            'events' => [
                'invoice_created' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_INVOICE_CREATED_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'channels' => explode(',', $_ENV['NOTIFICATION_INVOICE_CREATED_CHANNELS'] ?? 'email'),
                    'delay' => (int) ($_ENV['NOTIFICATION_INVOICE_CREATED_DELAY'] ?? 0),
                ],
                'invoice_sent' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_INVOICE_SENT_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'channels' => explode(',', $_ENV['NOTIFICATION_INVOICE_SENT_CHANNELS'] ?? 'email'),
                    'delay' => (int) ($_ENV['NOTIFICATION_INVOICE_SENT_DELAY'] ?? 0),
                ],
                'invoice_paid' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_INVOICE_PAID_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'channels' => explode(',', $_ENV['NOTIFICATION_INVOICE_PAID_CHANNELS'] ?? 'email'),
                    'delay' => (int) ($_ENV['NOTIFICATION_INVOICE_PAID_DELAY'] ?? 0),
                ],
                'invoice_overdue' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_INVOICE_OVERDUE_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'channels' => explode(',', $_ENV['NOTIFICATION_INVOICE_OVERDUE_CHANNELS'] ?? 'email,sms'),
                    'delay' => (int) ($_ENV['NOTIFICATION_INVOICE_OVERDUE_DELAY'] ?? 0),
                ],
                'payment_received' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_PAYMENT_RECEIVED_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'channels' => explode(',', $_ENV['NOTIFICATION_PAYMENT_RECEIVED_CHANNELS'] ?? 'email'),
                    'delay' => (int) ($_ENV['NOTIFICATION_PAYMENT_RECEIVED_DELAY'] ?? 0),
                ],
                'client_added' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_CLIENT_ADDED_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'channels' => explode(',', $_ENV['NOTIFICATION_CLIENT_ADDED_CHANNELS'] ?? 'email'),
                    'delay' => (int) ($_ENV['NOTIFICATION_CLIENT_ADDED_DELAY'] ?? 0),
                ],
                'system_alert' => [
                    'enabled' => filter_var($_ENV['NOTIFICATION_SYSTEM_ALERT_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'channels' => explode(',', $_ENV['NOTIFICATION_SYSTEM_ALERT_CHANNELS'] ?? 'email,telegram'),
                    'delay' => (int) ($_ENV['NOTIFICATION_SYSTEM_ALERT_DELAY'] ?? 0),
                ],
            ],
            'templates' => [
                'path' => dirname(__DIR__, 2) . '/resources/views/notifications',
                'cache' => dirname(__DIR__, 2) . '/storage/framework/views',
            ],
        ];
    }
    
    /**
     * Configuration des intégrations
     */
    private static function getIntegrationConfig(): array
    {
        return [
            'accounting' => [
                'quickbooks' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_QUICKBOOKS_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'client_id' => $_ENV['QUICKBOOKS_CLIENT_ID'] ?? '',
                    'client_secret' => $_ENV['QUICKBOOKS_CLIENT_SECRET'] ?? '',
                    'redirect_uri' => $_ENV['QUICKBOOKS_REDIRECT_URI'] ?? '',
                    'environment' => $_ENV['QUICKBOOKS_ENVIRONMENT'] ?? 'sandbox',
                ],
                'xero' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_XERO_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'client_id' => $_ENV['XERO_CLIENT_ID'] ?? '',
                    'client_secret' => $_ENV['XERO_CLIENT_SECRET'] ?? '',
                    'redirect_uri' => $_ENV['XERO_REDIRECT_URI'] ?? '',
                ],
                'sage' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_SAGE_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'api_key' => $_ENV['SAGE_API_KEY'] ?? '',
                    'api_secret' => $_ENV['SAGE_API_SECRET'] ?? '',
                ],
            ],
            'crm' => [
                'hubspot' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_HUBSPOT_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'api_key' => $_ENV['HUBSPOT_API_KEY'] ?? '',
                    'portal_id' => $_ENV['HUBSPOT_PORTAL_ID'] ?? '',
                ],
                'salesforce' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_SALESFORCE_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'client_id' => $_ENV['SALESFORCE_CLIENT_ID'] ?? '',
                    'client_secret' => $_ENV['SALESFORCE_CLIENT_SECRET'] ?? '',
                    'username' => $_ENV['SALESFORCE_USERNAME'] ?? '',
                    'password' => $_ENV['SALESFORCE_PASSWORD'] ?? '',
                    'security_token' => $_ENV['SALESFORCE_SECURITY_TOKEN'] ?? '',
                ],
            ],
            'ecommerce' => [
                'woocommerce' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_WOOCOMMERCE_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'url' => $_ENV['WOOCOMMERCE_URL'] ?? '',
                    'consumer_key' => $_ENV['WOOCOMMERCE_CONSUMER_KEY'] ?? '',
                    'consumer_secret' => $_ENV['WOOCOMMERCE_CONSUMER_SECRET'] ?? '',
                ],
                'shopify' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_SHOPIFY_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'shop_domain' => $_ENV['SHOPIFY_SHOP_DOMAIN'] ?? '',
                    'api_key' => $_ENV['SHOPIFY_API_KEY'] ?? '',
                    'api_secret' => $_ENV['SHOPIFY_API_SECRET'] ?? '',
                    'access_token' => $_ENV['SHOPIFY_ACCESS_TOKEN'] ?? '',
                ],
            ],
            'shipping' => [
                'dhl' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_DHL_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'site_id' => $_ENV['DHL_SITE_ID'] ?? '',
                    'password' => $_ENV['DHL_PASSWORD'] ?? '',
                    'account_number' => $_ENV['DHL_ACCOUNT_NUMBER'] ?? '',
                ],
                'fedex' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_FEDEX_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'key' => $_ENV['FEDEX_KEY'] ?? '',
                    'password' => $_ENV['FEDEX_PASSWORD'] ?? '',
                    'account_number' => $_ENV['FEDEX_ACCOUNT_NUMBER'] ?? '',
                    'meter_number' => $_ENV['FEDEX_METER_NUMBER'] ?? '',
                ],
            ],
            'banking' => [
                'stripe_connect' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_STRIPE_CONNECT_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'client_id' => $_ENV['STRIPE_CONNECT_CLIENT_ID'] ?? '',
                    'secret_key' => $_ENV['STRIPE_SECRET_KEY'] ?? '',
                ],
                'plaid' => [
                    'enabled' => filter_var($_ENV['INTEGRATION_PLAID_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'client_id' => $_ENV['PLAID_CLIENT_ID'] ?? '',
                    'secret' => $_ENV['PLAID_SECRET'] ?? '',
                    'environment' => $_ENV['PLAID_ENVIRONMENT'] ?? 'sandbox',
                ],
            ],
        ];
    }
    
    /**
     * Obtenir une section spécifique de la configuration
     */
    public static function get(string $key, $default = null)
    {
        $config = self::load();
        
        $keys = explode('.', $key);
        $value = $config;
        
        foreach ($keys as $keyPart) {
            if (isset($value[$keyPart])) {
                $value = $value[$keyPart];
            } else {
                return $default;
            }
        }
        
        return $value;
    }
    
    /**
     * Vérifier si une fonctionnalité est activée
     */
    public static function featureEnabled(string $feature): bool
    {
        $value = self::get("features.$feature");
        return $value === true || $value === 'true' || $value === '1';
    }
    
    /**
     * Obtenir toutes les configurations
     */
    public static function all(): array
    {
        return self::load();
    }
    
    /**
     * Définir une configuration (pour les tests)
     */
    public static function set(string $key, $value): void
    {
        $keys = explode('.', $key);
        $config = &self::$config;
        
        foreach ($keys as $keyPart) {
            if (!isset($config[$keyPart]) || !is_array($config[$keyPart])) {
                $config[$keyPart] = [];
            }
            $config = &$config[$keyPart];
        }
        
        $config = $value;
    }
    
    /**
     * Recharger la configuration
     */
    public static function reload(): void
    {
        self::$config = null;
        self::load();
    }
}

// Initialisation de la configuration
AppConfig::load();
