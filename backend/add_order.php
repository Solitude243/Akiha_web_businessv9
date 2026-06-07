<?php
/**
 * API : Ajouter une commande
 * Endpoint: POST /backend/add_order.php
 */

require_once 'config.php';

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Méthode non autorisée');
}

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);

// Validation des données
if (empty($input['name']) || empty($input['email'])) {
    jsonResponse(false, 'Nom et email sont obligatoires');
}

if (!isValidEmail($input['email'])) {
    jsonResponse(false, 'Email invalide');
}

// Ajouter la commande
$order = OrderManager::addOrder($input);

if ($order) {
    // Envoyer un email de confirmation au client
    $client_subject = "Confirmation de votre commande - " . APP_NAME;
    $client_message = "
    <html>
        <body style='font-family: Arial, sans-serif; background-color: #f5f5f5;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 10px;'>
                <h2 style='color: #007bff;'>Merci pour votre commande !</h2>
                <p>Bonjour " . htmlspecialchars($order['customer_name']) . ",</p>
                <p>Nous avons bien reçu votre demande. Voici les détails :</p>
                <div style='background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <p><strong>ID Commande :</strong> " . $order['id'] . "</p>
                    <p><strong>Produit :</strong> " . htmlspecialchars($order['product']) . "</p>
                    <p><strong>Date :</strong> " . $order['timestamp'] . "</p>
                </div>
                <p>Notre équipe examinera votre demande et vous contactera dans les 24 heures.</p>
                <p>Cordialement,<br><strong>" . APP_NAME . "</strong></p>
            </div>
        </body>
    </html>
    ";
    
    sendEmail($order['customer_email'], $client_subject, $client_message);
    
    // Envoyer un email de notification à l'admin
    $admin_subject = "Nouvelle commande - " . APP_NAME;
    $admin_message = "
    <html>
        <body style='font-family: Arial, sans-serif;'>
            <h2>Nouvelle commande reçue</h2>
            <p><strong>ID :</strong> " . $order['id'] . "</p>
            <p><strong>Client :</strong> " . htmlspecialchars($order['customer_name']) . "</p>
            <p><strong>Email :</strong> " . htmlspecialchars($order['customer_email']) . "</p>
            <p><strong>Téléphone :</strong> " . htmlspecialchars($order['customer_phone']) . "</p>
            <p><strong>Produit :</strong> " . htmlspecialchars($order['product']) . "</p>
            <p><strong>Message :</strong> " . htmlspecialchars($order['message']) . "</p>
            <p><strong>IP :</strong> " . $order['ip_address'] . "</p>
        </body>
    </html>
    ";
    
    sendEmail(ADMIN_EMAIL, $admin_subject, $admin_message);
    
    jsonResponse(true, 'Commande enregistrée avec succès', ['order_id' => $order['id']]);
} else {
    jsonResponse(false, 'Erreur lors de l\'enregistrement de la commande');
}
?>
