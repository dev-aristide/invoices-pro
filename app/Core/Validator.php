<?php
namespace App\Core;

class Validator
{
    private $data = [];
    private $errors = [];
    private $rules = [];
    private $messages = [];
    private $validatedData = [];
    
    public function __construct($data = null)
    {
        if ($data !== null) {
            $this->setData($data);
        }
        
        $this->setDefaultMessages();
    }
    
    public function setData($data)
    {
        $this->data = $data;
        return $this;
    }
    
    public function setRules($rules)
    {
        $this->rules = $rules;
        return $this;
    }
    
    public function setMessages($messages)
    {
        $this->messages = array_merge($this->messages, $messages);
        return $this;
    }
    
    private function setDefaultMessages()
    {
        $this->messages = [
            'required' => 'Le champ :field est requis.',
            'email' => 'Le champ :field doit être une adresse email valide.',
            'min' => 'Le champ :field doit contenir au moins :min caractères.',
            'max' => 'Le champ :field ne doit pas dépasser :max caractères.',
            'numeric' => 'Le champ :field doit être un nombre.',
            'integer' => 'Le champ :field doit être un entier.',
            'float' => 'Le champ :field doit être un nombre décimal.',
            'date' => 'Le champ :field doit être une date valide.',
            'url' => 'Le champ :field doit être une URL valide.',
            'alpha' => 'Le champ :field ne doit contenir que des lettres.',
            'alpha_num' => 'Le champ :field ne doit contenir que des lettres et des chiffres.',
            'in' => 'Le champ :field doit être une des valeurs suivantes : :values.',
            'not_in' => 'Le champ :field ne doit pas être une des valeurs suivantes : :values.',
            'same' => 'Le champ :field doit correspondre au champ :other.',
            'different' => 'Le champ :field doit être différent du champ :other.',
            'regex' => 'Le format du champ :field est invalide.',
            'phone' => 'Le champ :field doit être un numéro de téléphone valide.',
            'unique' => 'La valeur du champ :field existe déjà.',
            'exists' => 'La valeur du champ :field n\'existe pas.',
            'array' => 'Le champ :field doit être un tableau.',
            'between' => 'Le champ :field doit être compris entre :min et :max.',
            'confirmed' => 'La confirmation du champ :field ne correspond pas.',
            'credit_card' => 'Le champ :field doit être un numéro de carte de crédit valide.'
        ];
    }
    
    public function validate()
    {
        $this->errors = [];
        $this->validatedData = [];
        
        foreach ($this->rules as $field => $rules) {
            $rules = is_string($rules) ? explode('|', $rules) : $rules;
            $value = $this->getValue($field);
            
            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
            
            // Si aucune erreur pour ce champ, ajouter aux données validées
            if (!isset($this->errors[$field])) {
                $this->validatedData[$field] = $value;
            }
        }
        
        return empty($this->errors);
    }
    
    private function getValue($field)
    {
        // Gérer les données imbriquées (ex: user.name)
        if (strpos($field, '.') !== false) {
            $keys = explode('.', $field);
            $value = $this->data;
            
            foreach ($keys as $key) {
                if (is_array($value) && isset($value[$key])) {
                    $value = $value[$key];
                } else {
                    return null;
                }
            }
            
            return $value;
        }
        
        return $this->data[$field] ?? null;
    }
    
    private function applyRule($field, $value, $rule)
    {
        // Règle avec paramètres (ex: min:6)
        if (strpos($rule, ':') !== false) {
            list($ruleName, $params) = explode(':', $rule, 2);
            $params = explode(',', $params);
        } else {
            $ruleName = $rule;
            $params = [];
        }
        
        $method = 'validate' . ucfirst($ruleName);
        
        if (method_exists($this, $method)) {
            if (!$this->$method($value, $params, $field)) {
                $this->addError($field, $ruleName, $params);
            }
        } else {
            throw new \Exception("Règle de validation inconnue: {$ruleName}");
        }
    }
    
    private function addError($field, $rule, $params = [])
    {
        $message = $this->messages[$rule] ?? "Le champ :field est invalide.";
        
        // Remplacer les placeholders
        $replacements = [
            ':field' => $this->getFieldLabel($field),
            ':value' => $this->getValue($field),
            ':rule' => $rule
        ];
        
        foreach ($params as $index => $param) {
            $replacements[':param' . ($index + 1)] = $param;
        }
        
        if (!empty($params)) {
            $replacements[':min'] = $params[0] ?? '';
            $replacements[':max'] = $params[1] ?? $params[0] ?? '';
            $replacements[':values'] = implode(', ', $params);
        }
        
        $message = str_replace(
            array_keys($replacements),
            array_values($replacements),
            $message
        );
        
        $this->errors[$field][] = $message;
    }
    
    private function getFieldLabel($field)
    {
        $labels = [
            'email' => 'adresse email',
            'password' => 'mot de passe',
            'name' => 'nom',
            'first_name' => 'prénom',
            'last_name' => 'nom',
            'phone' => 'téléphone',
            'address' => 'adresse',
            'city' => 'ville',
            'country' => 'pays',
            'tax_id' => 'numéro fiscal',
            'vat_number' => 'numéro de TVA',
            'company_name' => 'nom de l\'entreprise',
            'invoice_number' => 'numéro de facture',
            'amount' => 'montant',
            'quantity' => 'quantité',
            'price' => 'prix',
            'description' => 'description'
        ];
        
        return $labels[$field] ?? str_replace('_', ' ', $field);
    }
    
    // ==================== MÉTHODES DE VALIDATION ====================
    
    private function validateRequired($value, $params, $field)
    {
        if (is_null($value)) {
            return false;
        }
        
        if (is_string($value) && trim($value) === '') {
            return false;
        }
        
        if (is_array($value) && empty($value)) {
            return false;
        }
        
        return true;
    }
    
    private function validateEmail($value, $params, $field)
    {
        if (empty($value)) {
            return true; // Pas requis si vide (utiliser required séparément)
        }
        
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    private function validateMin($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $min = (int) $params[0];
        
        if (is_numeric($value)) {
            return $value >= $min;
        }
        
        if (is_string($value)) {
            return mb_strlen($value) >= $min;
        }
        
        if (is_array($value)) {
            return count($value) >= $min;
        }
        
        return false;
    }
    
    private function validateMax($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $max = (int) $params[0];
        
        if (is_numeric($value)) {
            return $value <= $max;
        }
        
        if (is_string($value)) {
            return mb_strlen($value) <= $max;
        }
        
        if (is_array($value)) {
            return count($value) <= $max;
        }
        
        return false;
    }
    
    private function validateBetween($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $min = (int) $params[0];
        $max = (int) $params[1];
        
        if (is_numeric($value)) {
            return $value >= $min && $value <= $max;
        }
        
        if (is_string($value)) {
            $length = mb_strlen($value);
            return $length >= $min && $length <= $max;
        }
        
        if (is_array($value)) {
            $count = count($value);
            return $count >= $min && $count <= $max;
        }
        
        return false;
    }
    
    private function validateNumeric($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return is_numeric($value);
    }
    
    private function validateInteger($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }
    
    private function validateFloat($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return filter_var($value, FILTER_VALIDATE_FLOAT) !== false;
    }
    
    private function validateDate($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $format = $params[0] ?? 'Y-m-d';
        $date = \DateTime::createFromFormat($format, $value);
        
        return $date && $date->format($format) === $value;
    }
    
    private function validateUrl($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }
    
    private function validateAlpha($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return preg_match('/^[\p{L} ]+$/u', $value) === 1;
    }
    
    private function validateAlphaNum($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return preg_match('/^[\p{L}0-9 ]+$/u', $value) === 1;
    }
    
    private function validateIn($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return in_array($value, $params);
    }
    
    private function validateNotIn($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        return !in_array($value, $params);
    }
    
    private function validateSame($value, $params, $field)
    {
        $otherField = $params[0];
        $otherValue = $this->getValue($otherField);
        
        return $value === $otherValue;
    }
    
    private function validateDifferent($value, $params, $field)
    {
        $otherField = $params[0];
        $otherValue = $this->getValue($otherField);
        
        return $value !== $otherValue;
    }
    
    private function validateRegex($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $pattern = $params[0];
        return preg_match($pattern, $value) === 1;
    }
    
    private function validatePhone($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $country = $params[0] ?? 'CI';
        $security = Security::getInstance();
        
        return $security->validatePhone($value, $country);
    }
    
    private function validateUnique($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $table = $params[0];
        $column = $params[1] ?? $field;
        $ignoreId = $params[2] ?? null;
        
        $db = Database::getInstance();
        
        $query = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
        $bindings = [$value];
        
        if ($ignoreId) {
            $query .= " AND id != ?";
            $bindings[] = $ignoreId;
        }
        
        $result = $db->query($query, $bindings)->fetch();
        
        return $result['count'] === 0;
    }
    
    private function validateExists($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        $table = $params[0];
        $column = $params[1] ?? $field;
        
        $db = Database::getInstance();
        
        $query = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
        $result = $db->query($query, [$value])->fetch();
        
        return $result['count'] > 0;
    }
    
    private function validateArray($value, $params, $field)
    {
        return is_array($value);
    }
    
    private function validateConfirmed($value, $params, $field)
    {
        $confirmationField = $field . '_confirmation';
        $confirmationValue = $this->getValue($confirmationField);
        
        return $value === $confirmationValue;
    }
    
    private function validateCreditCard($value, $params, $field)
    {
        if (empty($value)) {
            return true;
        }
        
        // Supprimer les espaces et tirets
        $value = preg_replace('/\D/', '', $value);
        
        // Vérifier la longueur
        if (strlen($value) < 13 || strlen($value) > 19) {
            return false;
        }
        
        // Algorithme de Luhn
        $sum = 0;
        $length = strlen($value);
        $parity = $length % 2;
        
        for ($i = 0; $i < $length; $i++) {
            $digit = (int) $value[$i];
            
            if ($i % 2 == $parity) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            
            $sum += $digit;
        }
        
        return $sum % 10 === 0;
    }
    
    // ==================== MÉTHODES PUBLIQUES ====================
    
    public function getErrors()
    {
        return $this->errors;
    }
    
    public function getError($field)
    {
        return $this->errors[$field] ?? null;
    }
    
    public function getFirstError()
    {
        if (empty($this->errors)) {
            return null;
        }
        
        $firstField = array_key_first($this->errors);
        return $this->errors[$firstField][0] ?? null;
    }
    
    public function hasError($field)
    {
        return isset($this->errors[$field]);
    }
    
    public function isValid()
    {
        return empty($this->errors);
    }
    
    public function getValidatedData()
    {
        return $this->validatedData;
    }
    
    public function addRule($field, $rule)
    {
        if (!isset($this->rules[$field])) {
            $this->rules[$field] = [];
        }
        
        $this->rules[$field][] = $rule;
        return $this;
    }
    
    public function validateField($field, $rules)
    {
        $this->rules[$field] = is_string($rules) ? explode('|', $rules) : $rules;
        $value = $this->getValue($field);
        
        foreach ($this->rules[$field] as $rule) {
            $this->applyRule($field, $value, $rule);
        }
        
        return !isset($this->errors[$field]);
    }
    
    public function validateSingle($field, $value, $rules)
    {
        $this->data[$field] = $value;
        return $this->validateField($field, $rules);
    }
    
    public function reset()
    {
        $this->data = [];
        $this->errors = [];
        $this->validatedData = [];
        return $this;
    }
    
    public function sanitize($data, $rules = null)
    {
        $security = Security::getInstance();
        
        if ($rules === null) {
            // Sanitisation basique
            if (is_array($data)) {
                return array_map([$security, 'sanitizeInput'], $data);
            }
            return $security->sanitizeInput($data);
        }
        
        // Sanitisation selon les règles
        $sanitized = [];
        
        foreach ($rules as $field => $rule) {
            $value = $data[$field] ?? null;
            
            if ($value !== null) {
                if (strpos($rule, 'trim') !== false) {
                    $value = trim($value);
                }
                
                if (strpos($rule, 'lowercase') !== false) {
                    $value = mb_strtolower($value);
                }
                
                if (strpos($rule, 'uppercase') !== false) {
                    $value = mb_strtoupper($value);
                }
                
                if (strpos($rule, 'strip_tags') !== false) {
                    $value = strip_tags($value);
                }
                
                if (strpos($rule, 'escape') !== false) {
                    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                }
                
                if (strpos($rule, 'int') !== false) {
                    $value = (int) $value;
                }
                
                if (strpos($rule, 'float') !== false) {
                    $value = (float) $value;
                }
                
                if (strpos($rule, 'bool') !== false) {
                    $value = (bool) $value;
                }
            }
            
            $sanitized[$field] = $value;
        }
        
        return $sanitized;
    }
}
