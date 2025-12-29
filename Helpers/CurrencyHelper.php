<?php
namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Liste des devises supportées avec leurs symboles et formats
     */
    private static $currencies = [
        'XOF' => [
            'symbol' => 'CFA',
            'name' => 'Franc CFA',
            'symbol_position' => 'after',
            'decimal_separator' => ',',
            'thousands_separator' => ' ',
            'decimal_places' => 0,
            'country' => 'Afrique de l\'Ouest'
        ],
        'EUR' => [
            'symbol' => '€',
            'name' => 'Euro',
            'symbol_position' => 'before',
            'decimal_separator' => ',',
            'thousands_separator' => ' ',
            'decimal_places' => 2,
            'country' => 'Union Européenne'
        ],
        'USD' => [
            'symbol' => '$',
            'name' => 'Dollar US',
            'symbol_position' => 'before',
            'decimal_separator' => '.',
            'thousands_separator' => ',',
            'decimal_places' => 2,
            'country' => 'États-Unis'
        ],
        'GBP' => [
            'symbol' => '£',
            'name' => 'Livre Sterling',
            'symbol_position' => 'before',
            'decimal_separator' => '.',
            'thousands_separator' => ',',
            'decimal_places' => 2,
            'country' => 'Royaume-Uni'
        ],
        'CFA' => [
            'symbol' => 'CFA',
            'name' => 'Franc CFA',
            'symbol_position' => 'after',
            'decimal_separator' => ',',
            'thousands_separator' => ' ',
            'decimal_places' => 0,
            'country' => 'Afrique Centrale'
        ],
        'NGN' => [
            'symbol' => '₦',
            'name' => 'Naira',
            'symbol_position' => 'before',
            'decimal_separator' => '.',
            'thousands_separator' => ',',
            'decimal_places' => 2,
            'country' => 'Nigéria'
        ],
        'GHS' => [
            'symbol' => 'GH₵',
            'name' => 'Cedi',
            'symbol_position' => 'before',
            'decimal_separator' => '.',
            'thousands_separator' => ',',
            'decimal_places' => 2,
            'country' => 'Ghana'
        ],
        'MAD' => [
            'symbol' => 'DH',
            'name' => 'Dirham Marocain',
            'symbol_position' => 'after',
            'decimal_separator' => ',',
            'thousands_separator' => '.',
            'decimal_places' => 2,
            'country' => 'Maroc'
        ],
        'TND' => [
            'symbol' => 'DT',
            'name' => 'Dinar Tunisien',
            'symbol_position' => 'after',
            'decimal_separator' => ',',
            'thousands_separator' => '.',
            'decimal_places' => 3,
            'country' => 'Tunisie'
        ],
        'DZD' => [
            'symbol' => 'DA',
            'name' => 'Dinar Algérien',
            'symbol_position' => 'after',
            'decimal_separator' => ',',
            'thousands_separator' => '.',
            'decimal_places' => 2,
            'country' => 'Algérie'
        ],
        'XAF' => [
            'symbol' => 'FCFA',
            'name' => 'Franc CFA (BEAC)',
            'symbol_position' => 'after',
            'decimal_separator' => ',',
            'thousands_separator' => ' ',
            'decimal_places' => 0,
            'country' => 'Afrique Centrale'
        ]
    ];
    
    /**
     * Formater un montant selon la devise
     */
    public static function format(float $amount, string $currency = 'XOF'): string
    {
        $currency = strtoupper($currency);
        $currencyData = self::$currencies[$currency] ?? self::$currencies['XOF'];
        
        // Arrondir selon le nombre de décimales
        $roundedAmount = round($amount, $currencyData['decimal_places']);
        
        // Formater le nombre
        $formattedNumber = number_format(
            $roundedAmount,
            $currencyData['decimal_places'],
            $currencyData['decimal_separator'],
            $currencyData['thousands_separator']
        );
        
        // Positionner le symbole
        if ($currencyData['symbol_position'] === 'before') {
            return $currencyData['symbol'] . ' ' . $formattedNumber;
        } else {
            return $formattedNumber . ' ' . $currencyData['symbol'];
        }
    }
    
    /**
     * Formater un montant avec le code devise
     */
    public static function formatWithCode(float $amount, string $currency = 'XOF'): string
    {
        $formatted = self::format($amount, $currency);
        return $formatted . ' (' . $currency . ')';
    }
    
    /**
     * Convertir un montant d'une devise à une autre
     */
    public static function convert(float $amount, string $fromCurrency, string $toCurrency, ?float $exchangeRate = null): float
    {
        if ($fromCurrency === $toCurrency) {
            return $amount;
        }
        
        // Si pas de taux fourni, utiliser les taux par défaut (exemple)
        if ($exchangeRate === null) {
            $exchangeRate = self::getExchangeRate($fromCurrency, $toCurrency);
        }
        
        return round($amount * $exchangeRate, 4);
    }
    
    /**
     * Obtenir le taux de change entre deux devises
     */
    public static function getExchangeRate(string $fromCurrency, string $toCurrency): float
    {
        // Taux de change fictifs (à remplacer par une API réelle)
        $rates = [
            'XOF' => [
                'EUR' => 0.001524, // 1 XOF = 0.001524 EUR
                'USD' => 0.001667,
                'GBP' => 0.001286
            ],
            'EUR' => [
                'XOF' => 655.957, // 1 EUR = 655.957 XOF
                'USD' => 1.093,
                'GBP' => 0.843
            ],
            'USD' => [
                'XOF' => 600.0,
                'EUR' => 0.915,
                'GBP' => 0.771
            ]
        ];
        
        // Vérifier si le taux existe
        if (isset($rates[$fromCurrency][$toCurrency])) {
            return $rates[$fromCurrency][$toCurrency];
        }
        
        // Essayer la conversion inverse
        if (isset($rates[$toCurrency][$fromCurrency])) {
            return 1 / $rates[$toCurrency][$fromCurrency];
        }
        
        // Par défaut, retourner 1 (pas de conversion)
        return 1.0;
    }
    
    /**
     * Obtenir toutes les devises supportées
     */
    public static function getAllCurrencies(): array
    {
        $currencies = [];
        
        foreach (self::$currencies as $code => $data) {
            $currencies[$code] = [
                'code' => $code,
                'name' => $data['name'],
                'symbol' => $data['symbol'],
                'symbol_position' => $data['symbol_position'],
                'decimal_places' => $data['decimal_places'],
                'country' => $data['country']
            ];
        }
        
        // Trier par nom
        uasort($currencies, function($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        
        return $currencies;
    }
    
    /**
     * Vérifier si une devise est supportée
     */
    public static function isSupported(string $currency): bool
    {
        return isset(self::$currencies[strtoupper($currency)]);
    }
    
    /**
     * Obtenir les informations d'une devise
     */
    public static function getCurrencyInfo(string $currency): ?array
    {
        $currency = strtoupper($currency);
        
        if (!self::isSupported($currency)) {
            return null;
        }
        
        $data = self::$currencies[$currency];
        $data['code'] = $currency;
        
        return $data;
    }
    
    /**
     * Parser un montant formaté en nombre
     */
    public static function parse(string $formattedAmount, string $currency = 'XOF'): float
    {
        $currencyData = self::$currencies[$currency] ?? self::$currencies['XOF'];
        
        // Supprimer le symbole
        $symbol = $currencyData['symbol'];
        $amount = str_replace($symbol, '', $formattedAmount);
        
        // Supprimer les espaces
        $amount = str_replace(' ', '', $amount);
        
        // Remplacer le séparateur des milliers
        $amount = str_replace($currencyData['thousands_separator'], '', $amount);
        
        // Remplacer le séparateur décimal par un point
        $amount = str_replace($currencyData['decimal_separator'], '.', $amount);
        
        // Convertir en float
        return floatval(trim($amount));
    }
    
    /**
     * Formater un montant pour l'affichage dans un tableau
     */
    public static function formatForTable(float $amount, string $currency = 'XOF'): string
    {
        $formatted = self::format($amount, $currency);
        
        // Ajouter une classe CSS selon le montant
        $class = '';
        if ($amount < 0) {
            $class = 'text-danger';
        } elseif ($amount > 1000000) {
            $class = 'text-success fw-bold';
        }
        
        if ($class) {
            return '<span class="' . $class . '">' . $formatted . '</span>';
        }
        
        return $formatted;
    }
    
    /**
     * Formater un montant pour l'impression
     */
    public static function formatForPrint(float $amount, string $currency = 'XOF'): string
    {
        $formatted = self::format($amount, $currency);
        
        // Pour l'impression, on utilise une police monospace
        return '<span style="font-family: monospace; font-weight: bold;">' . $formatted . '</span>';
    }
    
    /**
     * Arrondir selon les règles de la devise
     */
    public static function round(float $amount, string $currency = 'XOF'): float
    {
        $currencyData = self::$currencies[$currency] ?? self::$currencies['XOF'];
        return round($amount, $currencyData['decimal_places']);
    }
    
    /**
     * Calculer la somme d'un tableau de montants
     */
    public static function sum(array $amounts, string $currency = 'XOF'): float
    {
        $total = 0;
        foreach ($amounts as $amount) {
            $total += floatval($amount);
        }
        
        return self::round($total, $currency);
    }
    
    /**
     * Formater un montant en toutes lettres
     */
    public static function amountToWords(float $amount, string $currency = 'XOF'): string
    {
        $whole = floor($amount);
        $fraction = round(($amount - $whole) * 100);
        
        $currencyData = self::$currencies[$currency] ?? self::$currencies['XOF'];
        $currencyName = $currencyData['name'];
        $fractionName = $currency === 'XOF' ? 'centimes' : 'centimes';
        
        $words = self::numberToWords($whole) . ' ' . $currencyName;
        
        if ($fraction > 0) {
            $words .= ' et ' . self::numberToWords($fraction) . ' ' . $fractionName;
        }
        
        return ucfirst($words);
    }
    
    /**
     * Convertir un nombre en toutes lettres
     */
    private static function numberToWords(int $number): string
    {
        if ($number === 0) {
            return 'zéro';
        }
        
        $units = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];
        $teens = ['dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'];
        $tens = ['', 'dix', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante', 'quatre-vingt', 'quatre-vingt'];
        $hundreds = ['', 'cent', 'deux cents', 'trois cents', 'quatre cents', 'cinq cents', 'six cents', 'sept cents', 'huit cents', 'neuf cents'];
        
        if ($number < 10) {
            return $units[$number];
        }
        
        if ($number < 20) {
            return $teens[$number - 10];
        }
        
        if ($number < 100) {
            $ten = floor($number / 10);
            $unit = $number % 10;
            
            if ($ten === 7 || $ten === 9) {
                $ten -= 1;
                $unit += 10;
                return $tens[$ten] . ($unit > 0 ? '-' . self::numberToWords($unit) : '');
            }
            
            return $tens[$ten] . ($unit > 0 ? '-' . $units[$unit] : '');
        }
        
        if ($number < 1000) {
            $hundred = floor($number / 100);
            $remainder = $number % 100;
            
            $result = $hundreds[$hundred];
            if ($remainder > 0) {
                $result .= ' ' . self::numberToWords($remainder);
            }
            
            return $result;
        }
        
        if ($number < 1000000) {
            $thousand = floor($number / 1000);
            $remainder = $number % 1000;
            
            $result = self::numberToWords($thousand) . ' mille';
            if ($remainder > 0) {
                $result .= ' ' . self::numberToWords($remainder);
            }
            
            return $result;
        }
        
        if ($number < 1000000000) {
            $million = floor($number / 1000000);
            $remainder = $number % 1000000;
            
            $result = self::numberToWords($million) . ($million > 1 ? ' millions' : ' million');
            if ($remainder > 0) {
                $result .= ' ' . self::numberToWords($remainder);
            }
            
            return $result;
        }
        
        return 'nombre très élevé';
    }
    
    /**
     * Générer un sélecteur de devise HTML
     */
    public static function generateCurrencySelect(string $selectedCurrency = 'XOF', string $name = 'currency', array $attributes = []): string
    {
        $currencies = self::getAllCurrencies();
        
        $html = '<select name="' . htmlspecialchars($name) . '" class="form-select"';
        
        // Ajouter les attributs supplémentaires
        foreach ($attributes as $key => $value) {
            $html .= ' ' . $key . '="' . htmlspecialchars($value) . '"';
        }
        
        $html .= '>';
        
        foreach ($currencies as $code => $currency) {
            $selected = $code === $selectedCurrency ? ' selected' : '';
            $label = $currency['name'] . ' (' . $currency['symbol'] . ')';
            
            $html .= '<option value="' . $code . '"' . $selected . '>' . htmlspecialchars($label) . '</option>';
        }
        
        $html .= '</select>';
        
        return $html;
    }
    
    /**
     * Valider un montant selon la devise
     */
    public static function validateAmount(float $amount, string $currency = 'XOF'): bool
    {
        if (!is_numeric($amount)) {
            return false;
        }
        
        if ($amount < 0) {
            return false;
        }
        
        // Vérifier le nombre de décimales
        $currencyData = self::$currencies[$currency] ?? self::$currencies['XOF'];
        $decimalPlaces = $currencyData['decimal_places'];
        
        $parts = explode('.', (string)$amount);
        if (count($parts) > 1) {
            $decimals = strlen($parts[1]);
            if ($decimals > $decimalPlaces) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Normaliser un montant (arrondi et format standard)
     */
    public static function normalize(float $amount, string $currency = 'XOF'): string
    {
        $rounded = self::round($amount, $currency);
        return number_format($rounded, 
            self::$currencies[$currency]['decimal_places'] ?? 0, 
            '.', 
            ''
        );
    }
    
    /**
     * Comparer deux montants avec tolérance pour la devise
     */
    public static function compare(float $amount1, float $amount2, string $currency = 'XOF', float $tolerance = 0.01): bool
    {
        $difference = abs($amount1 - $amount2);
        $maxDifference = 1 / pow(10, self::$currencies[$currency]['decimal_places'] ?? 0);
        
        return $difference <= max($tolerance, $maxDifference);
    }
}
