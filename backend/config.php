<?php
/**
 * Configuration Akiha Concept
 * Gestion des commandes et données
 */

// Configuration de base
define('APP_NAME', 'Akiha Concept');
define('APP_VERSION', '1.0.0');
define('APP_AUTHOR', 'Epenge Chadrack');

// Chemins
define('BASE_PATH', dirname(dirname(__FILE__)));
define('DATA_PATH', BASE_PATH . '/data');
define('BACKEND_PATH', BASE_PATH . '/backend');

// Configuration des fichiers de données
define('ORDERS_FILE', DATA_PATH . '/orders.json');
define('CONTACTS_FILE', DATA_PATH . '/contacts.json');
define('SETTINGS_FILE', DATA_PATH . '/settings.json');

// Configuration email
define('ADMIN_EMAIL', 'chadrackepenge@gmail.com');
define('SITE_EMAIL', 'contact@akihaconcept.com');
define('SITE_NAME', 'Akiha Concept');

// Créer les fichiers de données s'ils n'existent pas
function initializeDataFiles() {
    if (!is_dir(DATA_PATH)) {
        mkdir(DATA_PATH, 0755, true);
    }
    
    // Initialiser orders.json
    if (!file_exists(ORDERS_FILE)) {
        file_put_contents(ORDERS_FILE, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    // Initialiser contacts.json
    if (!file_exists(CONTACTS_FILE)) {
        file_put_contents(CONTACTS_FILE, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    // Initialiser settings.json
    if (!file_exists(SETTINGS_FILE)) {
        $defaultSettings = [
            'site_name' => APP_NAME,
            'site_email' => SITE_EMAIL,
            'admin_email' => ADMIN_EMAIL,
            'phone' => '+243 972 247 776',
            'address' => 'Kinshasa, Tshangu, RDC',
            'founded_year' => 2024,
            'theme' => 'dark'
        ];
        file_put_contents(SETTINGS_FILE, json_encode($defaultSettings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

// Appeler l'initialisation
initializeDataFiles();

// Classe pour gérer les commandes
class OrderManager {
    public static function addOrder($data) {
        $orders = self::getAllOrders();
        
        $order = [
            'id' => uniqid('ORDER_'),
            'timestamp' => date('Y-m-d H:i:s'),
            'customer_name' => sanitize($data['name'] ?? ''),
            'customer_email' => sanitize($data['email'] ?? ''),
            'customer_phone' => sanitize($data['phone'] ?? ''),
            'product' => sanitize($data['product'] ?? ''),
            'message' => sanitize($data['message'] ?? ''),
            'status' => 'new',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ];
        
        $orders[] = $order;
        
        if (file_put_contents(ORDERS_FILE, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            return $order;
        }
        
        return false;
    }
    
    public static function getAllOrders() {
        if (!file_exists(ORDERS_FILE)) {
            return [];
        }
        
        $content = file_get_contents(ORDERS_FILE);
        return json_decode($content, true) ?? [];
    }
    
    public static function getOrderById($id) {
        $orders = self::getAllOrders();
        foreach ($orders as $order) {
            if ($order['id'] === $id) {
                return $order;
            }
        }
        return null;
    }
    
    public static function updateOrderStatus($id, $status) {
        $orders = self::getAllOrders();
        
        foreach ($orders as &$order) {
            if ($order['id'] === $id) {
                $order['status'] = $status;
                $order['updated_at'] = date('Y-m-d H:i:s');
                break;
            }
        }
        
        return file_put_contents(ORDERS_FILE, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

// Classe pour gérer les contacts
class ContactManager {
    public static function addContact($data) {
        $contacts = self::getAllContacts();
        
        $contact = [
            'id' => uniqid('CONTACT_'),
            'timestamp' => date('Y-m-d H:i:s'),
            'name' => sanitize($data['name'] ?? ''),
            'email' => sanitize($data['email'] ?? ''),
            'phone' => sanitize($data['phone'] ?? ''),
            'subject' => sanitize($data['subject'] ?? ''),
            'message' => sanitize($data['message'] ?? ''),
            'status' => 'unread',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ];
        
        $contacts[] = $contact;
        
        if (file_put_contents(CONTACTS_FILE, json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            return $contact;
        }
        
        return false;
    }
    
    public static function getAllContacts() {
        if (!file_exists(CONTACTS_FILE)) {
            return [];
        }
        
        $content = file_get_contents(CONTACTS_FILE);
        return json_decode($content, true) ?? [];
    }
}

// Fonction de sanitisation
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Fonction de validation email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Fonction de réponse JSON
function jsonResponse($success, $message = '', $data = []) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Fonction pour envoyer un email
function sendEmail($to, $subject, $message, $headers = '') {
    $default_headers = "From: " . SITE_EMAIL . "\r\n";
    $default_headers .= "Reply-To: " . SITE_EMAIL . "\r\n";
    $default_headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $headers = $headers ? $headers . "\r\n" . $default_headers : $default_headers;
    
    return mail($to, $subject, $message, $headers);
}

// Initialiser la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
