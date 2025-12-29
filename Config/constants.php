<?php
namespace App\Config;

/**
 * Constantes de l'application InvoicePro
 * Ces constantes sont utilisées dans toute l'application
 */

class Constants
{
    // Version de l'application
    const APP_VERSION = '1.0.0';
    const APP_NAME = 'InvoicePro';
    const APP_AUTHOR = 'InvoicePro Team';
    const APP_COPYRIGHT = '© ' . date('Y') . ' InvoicePro. Tous droits réservés.';
    
    // Environnements
    const ENV_PRODUCTION = 'production';
    const ENV_STAGING = 'staging';
    const ENV_DEVELOPMENT = 'development';
    const ENV_TESTING = 'testing';
    
    // Timezone par défaut
    const DEFAULT_TIMEZONE = 'Africa/Abidjan';
    
    // Locales supportées
    const LOCALES = [
        'fr' => ['name' => 'Français', 'native' => 'Français', 'direction' => 'ltr'],
        'en' => ['name' => 'English', 'native' => 'English', 'direction' => 'ltr'],
        'es' => ['name' => 'Español', 'native' => 'Español', 'direction' => 'ltr'],
        'pt' => ['name' => 'Português', 'native' => 'Português', 'direction' => 'ltr'],
        'ar' => ['name' => 'العربية', 'native' => 'العربية', 'direction' => 'rtl'],
    ];
    
    // Devises supportées
    const CURRENCIES = [
        'XOF' => ['name' => 'Franc CFA', 'symbol' => 'F CFA', 'decimal_digits' => 0, 'symbol_position' => 'after'],
        'EUR' => ['name' => 'Euro', 'symbol' => '€', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'USD' => ['name' => 'Dollar US', 'symbol' => '$', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'GBP' => ['name' => 'Livre Sterling', 'symbol' => '£', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'CAD' => ['name' => 'Dollar Canadien', 'symbol' => 'CA$', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'GHS' => ['name' => 'Cedi Ghanéen', 'symbol' => 'GH₵', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'NGN' => ['name' => 'Naira Nigérian', 'symbol' => '₦', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'KES' => ['name' => 'Shilling Kenyan', 'symbol' => 'KSh', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'ZAR' => ['name' => 'Rand Sud-Africain', 'symbol' => 'R', 'decimal_digits' => 2, 'symbol_position' => 'before'],
        'MAD' => ['name' => 'Dirham Marocain', 'symbol' => 'DH', 'decimal_digits' => 2, 'symbol_position' => 'after'],
    ];
    
    // Pays supportés
    const COUNTRIES = [
        'CI' => ['name' => 'Côte d\'Ivoire', 'code' => 'CI', 'phone' => '+225'],
        'FR' => ['name' => 'France', 'code' => 'FR', 'phone' => '+33'],
        'US' => ['name' => 'États-Unis', 'code' => 'US', 'phone' => '+1'],
        'GB' => ['name' => 'Royaume-Uni', 'code' => 'GB', 'phone' => '+44'],
        'DE' => ['name' => 'Allemagne', 'code' => 'DE', 'phone' => '+49'],
        'ES' => ['name' => 'Espagne', 'code' => 'ES', 'phone' => '+34'],
        'PT' => ['name' => 'Portugal', 'code' => 'PT', 'phone' => '+351'],
        'SN' => ['name' => 'Sénégal', 'code' => 'SN', 'phone' => '+221'],
        'ML' => ['name' => 'Mali', 'code' => 'ML', 'phone' => '+223'],
        'GN' => ['name' => 'Guinée', 'code' => 'GN', 'phone' => '+224'],
        'BF' => ['name' => 'Burkina Faso', 'code' => 'BF', 'phone' => '+226'],
        'TG' => ['name' => 'Togo', 'code' => 'TG', 'phone' => '+228'],
        'BJ' => ['name' => 'Bénin', 'code' => 'BJ', 'phone' => '+229'],
        'CM' => ['name' => 'Cameroun', 'code' => 'CM', 'phone' => '+237'],
        'GA' => ['name' => 'Gabon', 'code' => 'GA', 'phone' => '+241'],
        'CD' => ['name' => 'RDC', 'code' => 'CD', 'phone' => '+243'],
        'MG' => ['name' => 'Madagascar', 'code' => 'MG', 'phone' => '+261'],
    ];
    
    // Types d'utilisateurs
    const USER_TYPES = [
        'individual' => 'Particulier',
        'professional' => 'Professionnel',
        'company' => 'Entreprise',
        'freelancer' => 'Freelance',
        'association' => 'Association',
        'public' => 'Administration',
    ];
    
    const USER_ROLES = [
        'super_admin' => 'Super Administrateur',
        'admin' => 'Administrateur',
        'manager' => 'Gestionnaire',
        'accountant' => 'Comptable',
        'sales' => 'Commercial',
        'user' => 'Utilisateur',
        'client' => 'Client',
        'guest' => 'Invité',
    ];
    
    // Types de clients
    const CLIENT_TYPES = [
        'individual' => 'Particulier',
        'company' => 'Entreprise',
        'public' => 'Administration',
        'non_profit' => 'Organisation à but non lucratif',
        'freelancer' => 'Indépendant',
    ];
    
    const CLIENT_STATUS = [
        'active' => 'Actif',
        'inactive' => 'Inactif',
        'lead' => 'Prospect',
        'blocked' => 'Bloqué',
        'archived' => 'Archivé',
    ];
    
    // Types de factures
    const INVOICE_TYPES = [
        'invoice' => 'Facture',
        'proforma' => 'Facture Proforma',
        'estimate' => 'Devis',
        'credit' => 'Avoir',
        'recurring' => 'Facture Récurrente',
        'partial' => 'Facture Partielle',
        'final' => 'Facture Finale',
        'commercial' => 'Facture Commerciale',
        'simplified' => 'Facture Simplifiée',
    ];
    
    const INVOICE_STATUS = [
        'draft' => 'Brouillon',
        'sent' => 'Envoyée',
        'viewed' => 'Visualisée',
        'paid' => 'Payée',
        'partial' => 'Partiellement Payée',
        'overdue' => 'En Retard',
        'cancelled' => 'Annulée',
        'refunded' => 'Remboursée',
        'disputed' => 'Contestée',
        'archived' => 'Archivée',
    ];
    
    const INVOICE_PAYMENT_METHODS = [
        'cash' => 'Espèces',
        'check' => 'Chèque',
        'bank_transfer' => 'Virement Bancaire',
        'card' => 'Carte Bancaire',
        'mobile_money' => 'Mobile Money',
        'orange_money' => 'Orange Money',
        'mtn_money' => 'MTN Mobile Money',
        'moov_money' => 'Moov Money',
        'paypal' => 'PayPal',
        'stripe' => 'Stripe',
        'paystack' => 'Paystack',
        'flutterwave' => 'Flutterwave',
        'wave' => 'Wave',
        'other' => 'Autre',
    ];
    
    const INVOICE_SENT_VIA = [
        'email' => 'Email',
        'whatsapp' => 'WhatsApp',
        'sms' => 'SMS',
        'post' => 'Courrier Postal',
        'hand' => 'Remis en Main Propre',
        'portal' => 'Portail Client',
        'api' => 'API',
    ];
    
    // Types de produits/services
    const PRODUCT_TYPES = [
        'product' => 'Produit',
        'service' => 'Service',
        'digital' => 'Produit Digital',
        'subscription' => 'Abonnement',
        'bundle' => 'Pack',
    ];
    
    const PRODUCT_STATUS = [
        'active' => 'Actif',
        'inactive' => 'Inactif',
        'out_of_stock' => 'Rupture de Stock',
        'discontinued' => 'Discontinué',
        'draft' => 'Brouillon',
    ];
    
    // Catégories de produits
    const PRODUCT_CATEGORIES = [
        'consulting' => 'Consulting',
        'development' => 'Développement',
        'design' => 'Design',
        'marketing' => 'Marketing',
        'hosting' => 'Hébergement',
        'maintenance' => 'Maintenance',
        'training' => 'Formation',
        'support' => 'Support',
        'hardware' => 'Matériel',
        'software' => 'Logiciel',
        'accessories' => 'Accessoires',
        'office' => 'Bureau',
        'other' => 'Autre',
    ];
    
    // Unités de mesure
    const UNITS = [
        'unit' => 'Unité',
        'hour' => 'Heure',
        'day' => 'Jour',
        'week' => 'Semaine',
        'month' => 'Mois',
        'year' => 'Année',
        'kg' => 'Kilogramme',
        'g' => 'Gramme',
        'l' => 'Litre',
        'ml' => 'Millilitre',
        'm' => 'Mètre',
        'cm' => 'Centimètre',
        'm2' => 'Mètre carré',
        'm3' => 'Mètre cube',
        'piece' => 'Pièce',
        'set' => 'Lot',
        'pack' => 'Pack',
        'box' => 'Boîte',
        'pallet' => 'Palette',
    ];
    
    // Types de taxes
    const TAX_TYPES = [
        'vat' => 'TVA',
        'sales_tax' => 'Taxe sur les ventes',
        'gst' => 'GST',
        'pst' => 'PST',
        'hst' => 'HST',
        'custom' => 'Taxe personnalisée',
    ];
    
    // Régimes fiscaux
    const TAX_REGIMES = [
        'standard' => 'Régime Standard',
        'simplified' => 'Régime Simplifié',
        'micro' => 'Micro-entreprise',
        'autoentrepreneur' => 'Auto-entrepreneur',
        'exempt' => 'Exonéré',
    ];
    
    // Périodes de facturation récurrente
    const RECURRING_PERIODS = [
        'daily' => 'Quotidien',
        'weekly' => 'Hebdomadaire',
        'biweekly' => 'Bi-hebdomadaire',
        'monthly' => 'Mensuel',
        'bimonthly' => 'Bi-mensuel',
        'quarterly' => 'Trimestriel',
        'semiannually' => 'Semestriel',
        'annually' => 'Annuel',
        'biennially' => 'Biennal',
    ];
    
    const RECURRING_STATUS = [
        'active' => 'Actif',
        'paused' => 'En pause',
        'cancelled' => 'Annulé',
        'completed' => 'Terminé',
        'expired' => 'Expiré',
    ];
    
    // Statuts de paiement
    const PAYMENT_STATUS = [
        'pending' => 'En attente',
        'processing' => 'En traitement',
        'completed' => 'Complété',
        'failed' => 'Échoué',
        'refunded' => 'Remboursé',
        'partially_refunded' => 'Partiellement remboursé',
        'cancelled' => 'Annulé',
        'disputed' => 'Contesté',
    ];
    
    // Types de rapports
    const REPORT_TYPES = [
        'sales' => 'Rapport de Ventes',
        'tax' => 'Rapport de Taxes',
        'profit_loss' => 'Compte de Résultat',
        'balance_sheet' => 'Bilan',
        'cash_flow' => 'Flux de Trésorerie',
        'aged_receivables' => 'Créances Échues',
        'client_statement' => 'Relevé Client',
        'inventory' => 'Rapport de Stock',
        'expenses' => 'Rapport de Dépenses',
        'performance' => 'Performance',
    ];
    
    const REPORT_FORMATS = [
        'pdf' => 'PDF',
        'excel' => 'Excel',
        'csv' => 'CSV',
        'html' => 'HTML',
        'print' => 'Impression',
    ];
    
    // Formats de date
    const DATE_FORMATS = [
        'Y-m-d' => '2023-12-31',
        'd/m/Y' => '31/12/2023',
        'm/d/Y' => '12/31/2023',
        'd-m-Y' => '31-12-2023',
        'd M Y' => '31 Dec 2023',
        'd F Y' => '31 December 2023',
    ];
    
    const TIME_FORMATS = [
        'H:i' => '14:30',
        'h:i A' => '02:30 PM',
        'h:i a' => '02:30 pm',
    ];
    
    // Formats de numéro
    const NUMBER_FORMATS = [
        '1,000.00' => '1,000.00',
        '1.000,00' => '1.000,00',
        '1 000,00' => '1 000,00',
        '1000.00' => '1000.00',
    ];
    
    // Niveaux de priorité
    const PRIORITY_LEVELS = [
        'low' => 'Basse',
        'medium' => 'Moyenne',
        'high' => 'Haute',
        'urgent' => 'Urgente',
        'critical' => 'Critique',
    ];
    
    // Types de notifications
    const NOTIFICATION_TYPES = [
        'info' => 'Information',
        'success' => 'Succès',
        'warning' => 'Avertissement',
        'error' => 'Erreur',
        'alert' => 'Alerte',
        'reminder' => 'Rappel',
        'payment' => 'Paiement',
        'invoice' => 'Facture',
        'client' => 'Client',
        'system' => 'Système',
    ];
    
    const NOTIFICATION_CHANNELS = [
        'email' => 'Email',
        'sms' => 'SMS',
        'whatsapp' => 'WhatsApp',
        'telegram' => 'Telegram',
        'push' => 'Notification Push',
        'in_app' => 'Dans l\'application',
        'webhook' => 'Webhook',
    ];
    
    // Types de documents
    const DOCUMENT_TYPES = [
        'invoice' => 'Facture',
        'estimate' => 'Devis',
        'quote' => 'Devis',
        'proforma' => 'Proforma',
        'credit_note' => 'Avoir',
        'delivery_note' => 'Bon de Livraison',
        'purchase_order' => 'Bon de Commande',
        'receipt' => 'Reçu',
        'contract' => 'Contrat',
        'agreement' => 'Accord',
        'report' => 'Rapport',
        'statement' => 'Relevé',
        'certificate' => 'Certificat',
        'other' => 'Autre',
    ];
    
    // Types de fichiers
    const FILE_TYPES = [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'],
        'document' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'rtf', 'odt', 'ods'],
        'archive' => ['zip', 'rar', '7z', 'tar', 'gz'],
        'audio' => ['mp3', 'wav', 'ogg', 'm4a'],
        'video' => ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv'],
    ];
    
    const MAX_FILE_SIZE = 10485760; // 10MB en bytes
    
    // Types d'activité
    const ACTIVITY_TYPES = [
        'login' => 'Connexion',
        'logout' => 'Déconnexion',
        'invoice_created' => 'Facture créée',
        'invoice_updated' => 'Facture modifiée',
        'invoice_deleted' => 'Facture supprimée',
        'invoice_sent' => 'Facture envoyée',
        'invoice_paid' => 'Facture payée',
        'client_created' => 'Client créé',
        'client_updated' => 'Client modifié',
        'client_deleted' => 'Client supprimé',
        'product_created' => 'Produit créé',
        'product_updated' => 'Produit modifié',
        'product_deleted' => 'Produit supprimé',
        'payment_received' => 'Paiement reçu',
        'user_created' => 'Utilisateur créé',
        'user_updated' => 'Utilisateur modifié',
        'user_deleted' => 'Utilisateur supprimé',
        'settings_updated' => 'Paramètres modifiés',
        'backup_created' => 'Sauvegarde créée',
        'export_completed' => 'Export terminé',
        'import_completed' => 'Import terminé',
        'system_alert' => 'Alerte système',
    ];
    
    // Codes d'erreur HTTP
    const HTTP_CODES = [
        // Succès
        200 => 'OK',
        201 => 'Created',
        204 => 'No Content',
        
        // Redirections
        301 => 'Moved Permanently',
        302 => 'Found',
        304 => 'Not Modified',
        
        // Erreurs client
        400 => 'Bad Request',
        401 => 'Unauthorized',
        403 => 'Forbidden',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
        408 => 'Request Timeout',
        409 => 'Conflict',
        422 => 'Unprocessable Entity',
        429 => 'Too Many Requests',
        
        // Erreurs serveur
        500 => 'Internal Server Error',
        501 => 'Not Implemented',
        502 => 'Bad Gateway',
        503 => 'Service Unavailable',
        504 => 'Gateway Timeout',
    ];
    
    // Codes d'erreur application
    const ERROR_CODES = [
        // Général
        1000 => 'Erreur inconnue',
        1001 => 'Paramètres invalides',
        1002 => 'Accès non autorisé',
        1003 => 'Ressource non trouvée',
        1004 => 'Limite de requête dépassée',
        1005 => 'Maintenance en cours',
        
        // Authentification
        1100 => 'Identifiants invalides',
        1101 => 'Session expirée',
        1102 => 'Compte désactivé',
        1103 => 'Email non vérifié',
        1104 => 'Trop de tentatives',
        1105 => 'Token invalide',
        1106 => 'Permission refusée',
        
        // Validation
        1200 => 'Validation échouée',
        1201 => 'Email déjà utilisé',
        1202 => 'Téléphone déjà utilisé',
        1203 => 'Données manquantes',
        1204 => 'Format invalide',
        1205 => 'Longueur incorrecte',
        1206 => 'Valeur hors limites',
        
        // Factures
        1300 => 'Erreur création facture',
        1301 => 'Erreur modification facture',
        1302 => 'Facture non trouvée',
        1303 => 'Statut invalide',
        1304 => 'Numéro de facture déjà utilisé',
        1305 => 'Client requis',
        1306 => 'Produits requis',
        1307 => 'Montant invalide',
        1308 => 'Date invalide',
        
        // Clients
        1400 => 'Erreur création client',
        1401 => 'Erreur modification client',
        1402 => 'Client non trouvé',
        1403 => 'Client a des factures',
        1404 => 'Code client déjà utilisé',
        
        // Produits
        1500 => 'Erreur création produit',
        1501 => 'Erreur modification produit',
        1502 => 'Produit non trouvé',
        1503 => 'Produit utilisé dans des factures',
        1504 => 'Stock insuffisant',
        1505 => 'Code produit déjà utilisé',
        
        // Paiements
        1600 => 'Erreur création paiement',
        1601 => 'Erreur modification paiement',
        1602 => 'Paiement non trouvé',
        1603 => 'Montant supérieur au solde',
        1604 => 'Méthode de paiement non supportée',
        1605 => 'Transaction échouée',
        1606 => 'Paiement déjà effectué',
        
        // Fichiers
        1700 => 'Erreur téléchargement fichier',
        1701 => 'Type de fichier non autorisé',
        1702 => 'Taille de fichier trop grande',
        1703 => 'Fichier corrompu',
        1704 => 'Espace de stockage insuffisant',
        
        // Base de données
        1800 => 'Erreur base de données',
        1801 => 'Connexion impossible',
        1802 => 'Requête invalide',
        1803 => 'Contrainte violée',
        1804 => 'Données dupliquées',
        1805 => 'Transaction échouée',
        
        // API
        1900 => 'Clé API invalide',
        1901 => 'API désactivée',
        1902 => 'Limite de requête API dépassée',
        1903 => 'Endpoint non trouvé',
        1904 => 'Méthode non autorisée',
        1905 => 'Format de réponse non supporté',
    ];
    
    // Messages de succès
    const SUCCESS_MESSAGES = [
        'created' => 'Créé avec succès',
        'updated' => 'Mis à jour avec succès',
        'deleted' => 'Supprimé avec succès',
        'sent' => 'Envoyé avec succès',
        'paid' => 'Payé avec succès',
        'exported' => 'Exporté avec succès',
        'imported' => 'Importé avec succès',
        'backup_created' => 'Sauvegarde créée avec succès',
        'restored' => 'Restauré avec succès',
        'logged_in' => 'Connecté avec succès',
        'logged_out' => 'Déconnecté avec succès',
        'registered' => 'Inscription réussie',
        'password_changed' => 'Mot de passe modifié avec succès',
        'email_sent' => 'Email envoyé avec succès',
        'settings_saved' => 'Paramètres enregistrés avec succès',
    ];
    
    // Messages d'information
    const INFO_MESSAGES = [
        'no_data' => 'Aucune donnée disponible',
        'processing' => 'Traitement en cours',
        'loading' => 'Chargement...',
        'saving' => 'Enregistrement...',
        'sending' => 'Envoi en cours...',
        'exporting' => 'Exportation...',
        'importing' => 'Importation...',
        'generating' => 'Génération...',
        'calculating' => 'Calcul...',
        'searching' => 'Recherche...',
        'filtering' => 'Filtrage...',
        'sorting' => 'Tri...',
    ];
    
    // Messages d'avertissement
    const WARNING_MESSAGES = [
        'confirm_delete' => 'Êtes-vous sûr de vouloir supprimer cet élément ?',
        'confirm_cancel' => 'Êtes-vous sûr de vouloir annuler ?',
        'confirm_logout' => 'Êtes-vous sûr de vouloir vous déconnecter ?',
        'unsaved_changes' => 'Vous avez des modifications non enregistrées',
        'low_stock' => 'Stock faible',
        'invoice_overdue' => 'Facture en retard',
        'payment_due' => 'Paiement dû',
        'license_expiring' => 'Licence expirant bientôt',
        'storage_full' => 'Espace de stockage presque plein',
        'backup_needed' => 'Sauvegarde recommandée',
        'update_available' => 'Mise à jour disponible',
        'maintenance_scheduled' => 'Maintenance programmée',
    ];
    
    // Configuration par défaut
    const DEFAULTS = [
        'invoice' => [
            'currency' => 'XOF',
            'language' => 'fr',
            'tax_rate' => 18.0,
            'payment_terms' => 30,
            'due_date_days' => 30,
            'number_format' => '{PREFIX}-{YEAR}{MONTH}-{SEQUENCE}',
            'prefix' => 'INV',
            'digits' => 5,
        ],
        'company' => [
            'name' => 'Mon Entreprise',
            'address' => '',
            'city' => '',
            'country' => 'CI',
            'phone' => '',
            'email' => '',
            'website' => '',
            'logo' => '',
            'tax_id' => '',
            'vat_number' => '',
            'currency' => 'XOF',
            'timezone' => 'Africa/Abidjan',
            'date_format' => 'd/m/Y',
            'time_format' => 'H:i',
            'number_format' => '1 000,00',
        ],
        'user' => [
            'timezone' => 'Africa/Abidjan',
            'language' => 'fr',
            'currency' => 'XOF',
            'date_format' => 'd/m/Y',
            'time_format' => 'H:i',
            'number_format' => '1 000,00',
            'items_per_page' => 20,
            'theme' => 'light',
            'notifications' => true,
            'two_factor' => false,
        ],
    ];
    
    // Limites
    const LIMITS = [
        'free' => [
            'invoices' => 50,
            'clients' => 20,
            'products' => 50,
            'storage' => 100, // MB
            'users' => 1,
            'features' => ['basic'],
        ],
        'premium' => [
            'invoices' => 1000,
            'clients' => 500,
            'products' => 1000,
            'storage' => 1024, // 1GB
            'users' => 5,
            'features' => ['basic', 'advanced', 'reports'],
        ],
        'business' => [
            'invoices' => 10000,
            'clients' => 5000,
            'products' => 10000,
            'storage' => 5120, // 5GB
            'users' => 20,
            'features' => ['basic', 'advanced', 'reports', 'api', 'multi_company'],
        ],
        'enterprise' => [
            'invoices' => 999999,
            'clients' => 99999,
            'products' => 999999,
            'storage' => 10240, // 10GB
            'users' => 100,
            'features' => ['all'],
        ],
    ];
    
    // Expressions régulières
    const REGEX = [
        'email' => '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
        'phone' => '/^\+?[1-9]\d{1,14}$/',
        'password' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
        'url' => '/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/',
        'ip' => '/^(\d{1,3}\.){3}\d{1,3}$/',
        'date_ymd' => '/^\d{4}-\d{2}-\d{2}$/',
        'date_dmy' => '/^\d{2}\/\d{2}\/\d{4}$/',
        'time' => '/^\d{2}:\d{2}$/',
        'currency' => '/^\d+(\.\d{1,2})?$/',
        'integer' => '/^\d+$/',
        'decimal' => '/^\d+(\.\d+)?$/',
        'alpha' => '/^[a-zA-Z]+$/',
        'alphanumeric' => '/^[a-zA-Z0-9]+$/',
        'uuid' => '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
    ];
    
    // Formats de fichier
    const MIME_TYPES = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'zip' => 'application/zip',
        'csv' => 'text/csv',
        'txt' => 'text/plain',
        'json' => 'application/json',
        'xml' => 'application/xml',
    ];
    
    // Couleurs pour les statuts
    const STATUS_COLORS = [
        'draft' => '#6c757d',
        'sent' => '#0dcaf0',
        'viewed' => '#20c997',
        'paid' => '#198754',
        'partial' => '#ffc107',
        'overdue' => '#dc3545',
        'cancelled' => '#6c757d',
        'active' => '#198754',
        'inactive' => '#6c757d',
        'pending' => '#ffc107',
        'completed' => '#198754',
        'failed' => '#dc3545',
        'processing' => '#0dcaf0',
        'success' => '#198754',
        'error' => '#dc3545',
        'warning' => '#ffc107',
        'info' => '#0dcaf0',
    ];
    
    // Icônes pour les statuts
    const STATUS_ICONS = [
        'draft' => 'fas fa-edit',
        'sent' => 'fas fa-paper-plane',
        'viewed' => 'fas fa-eye',
        'paid' => 'fas fa-check-circle',
        'partial' => 'fas fa-clock',
        'overdue' => 'fas fa-exclamation-triangle',
        'cancelled' => 'fas fa-times-circle',
        'active' => 'fas fa-check-circle',
        'inactive' => 'fas fa-times-circle',
        'pending' => 'fas fa-clock',
        'completed' => 'fas fa-check-circle',
        'failed' => 'fas fa-times-circle',
        'processing' => 'fas fa-sync-alt',
        'success' => 'fas fa-check-circle',
        'error' => 'fas fa-exclamation-circle',
        'warning' => 'fas fa-exclamation-triangle',
        'info' => 'fas fa-info-circle',
    ];
    
    /**
     * Obtenir une constante par son nom
     */
    public static function get(string $name, $default = null)
    {
        if (defined('self::' . $name)) {
            return constant('self::' . $name);
        }
        
        // Support pour les tableaux multidimensionnels
        $parts = explode('.', $name);
        $value = null;
        
        if (count($parts) > 1) {
            $constName = strtoupper($parts[0]);
            if (defined('self::' . $constName)) {
                $value = constant('self::' . $constName);
                
                for ($i = 1; $i < count($parts); $i++) {
                    if (isset($value[$parts[$i]])) {
                        $value = $value[$parts[$i]];
                    } else {
                        return $default;
                    }
                }
                
                return $value;
            }
        }
        
        return $default;
    }
    
    /**
     * Vérifier si une constante existe
     */
    public static function has(string $name): bool
    {
        if (defined('self::' . $name)) {
            return true;
        }
        
        $parts = explode('.', $name);
        if (count($parts) > 1) {
            $constName = strtoupper($parts[0]);
            if (defined('self::' . $constName)) {
                $value = constant('self::' . $constName);
                
                for ($i = 1; $i < count($parts); $i++) {
                    if (!isset($value[$parts[$i]])) {
                        return false;
                    }
                    $value = $value[$parts[$i]];
                }
                
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Obtenir toutes les constantes
     */
    public static function all(): array
    {
        return [
            'app' => self::APP_NAME,
            'version' => self::APP_VERSION,
            'locales' => self::LOCALES,
            'currencies' => self::CURRENCIES,
            'countries' => self::COUNTRIES,
            'user_types' => self::USER_TYPES,
            'user_roles' => self::USER_ROLES,
            'client_types' => self::CLIENT_TYPES,
            'client_status' => self::CLIENT_STATUS,
            'invoice_types' => self::INVOICE_TYPES,
            'invoice_status' => self::INVOICE_STATUS,
            'invoice_payment_methods' => self::INVOICE_PAYMENT_METHODS,
            'invoice_sent_via' => self::INVOICE_SENT_VIA,
            'product_types' => self::PRODUCT_TYPES,
            'product_status' => self::PRODUCT_STATUS,
            'product_categories' => self::PRODUCT_CATEGORIES,
            'units' => self::UNITS,
            'tax_types' => self::TAX_TYPES,
            'tax_regimes' => self::TAX_REGIMES,
            'recurring_periods' => self::RECURRING_PERIODS,
            'recurring_status' => self::RECURRING_STATUS,
            'payment_status' => self::PAYMENT_STATUS,
            'report_types' => self::REPORT_TYPES,
            'report_formats' => self::REPORT_FORMATS,
            'date_formats' => self::DATE_FORMATS,
            'time_formats' => self::TIME_FORMATS,
            'number_formats' => self::NUMBER_FORMATS,
            'priority_levels' => self::PRIORITY_LEVELS,
            'notification_types' => self::NOTIFICATION_TYPES,
            'notification_channels' => self::NOTIFICATION_CHANNELS,
            'document_types' => self::DOCUMENT_TYPES,
            'file_types' => self::FILE_TYPES,
            'max_file_size' => self::MAX_FILE_SIZE,
            'activity_types' => self::ACTIVITY_TYPES,
            'http_codes' => self::HTTP_CODES,
            'error_codes' => self::ERROR_CODES,
            'success_messages' => self::SUCCESS_MESSAGES,
            'info_messages' => self::INFO_MESSAGES,
            'warning_messages' => self::WARNING_MESSAGES,
            'defaults' => self::DEFAULTS,
            'limits' => self::LIMITS,
            'regex' => self::REGEX,
            'mime_types' => self::MIME_TYPES,
            'status_colors' => self::STATUS_COLORS,
            'status_icons' => self::STATUS_ICONS,
        ];
    }
}
