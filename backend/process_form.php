<?php
/**
 * API : Traiter les formulaires de contact
 * Endpoint: POST /backend/process_form.php
 */

require_once 'config.php';

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Méthode non autorisée');
}

// Récupérer les données du formulaire
$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Validation
if (empty($name) || empty($email) || empty($message)) {
    jsonResponse(false, 'Veuillez remplir tous les champs obligatoires');
}

if (!isValidEmail($email)) {
    jsonResponse(false, 'Email invalide');
}

// Ajouter le contact
$contact = ContactManager::addContact([
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message' => $message
]);

if ($contact) {
    // Envoyer un email de confirmation au client
    $client_subject = "Nous avons reçu votre message - " . APP_NAME;
    $client_message = "
    <html>
        <body style='font-family: Arial, sans-serif; background-color: #f5f5f5;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 10px;'>
                <h2 style='color: #007bff;'>Merci de nous avoir contactés !</h2>
                <p>Bonjour " . htmlspecialchars($name) . ",</p>
                <p>Nous avons bien reçu votre message. Notre équipe vous répondra dans les plus brefs délais.</p>
                <div style='background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <p><strong>Sujet :</strong> " . htmlspecialchars($subject) . "</p>
                    <p><strong>Reçu le :</strong> " . date('d/m/Y à H:i') . "</p>
                </div>
                <p>Vous pouvez nous joindre directement :</p>
                <ul>
                    <li>Email : " . ADMIN_EMAIL . "</li>
                    <li>Téléphone : +243 972 247 776</li>
                </ul>
                <p>Cordialement,<br><strong>" . APP_NAME . "</strong></p>
            </div>
        </body>
    </html>
    ";
    
    sendEmail($email, $client_subject, $client_message);
    
    // Envoyer un email de notification à l'admin
    $admin_subject = "Nouveau message de contact - " . APP_NAME;
    $admin_message = "
    <html>
        <body style='font-family: Arial, sans-serif;'>
            <h2>Nouveau message de contact</h2>
            <p><strong>De :</strong> " . htmlspecialchars($name) . "</p>
            <p><strong>Email :</strong> " . htmlspecialchars($email) . "</p>
            <p><strong>Téléphone :</strong> " . htmlspecialchars($phone) . "</p>
            <p><strong>Sujet :</strong> " . htmlspecialchars($subject) . "</p>
            <hr>
            <p><strong>Message :</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
        </body>
    </html>
    ";
    
    sendEmail(ADMIN_EMAIL, $admin_subject, $admin_message);
    
    jsonResponse(true, 'Votre message a été envoyé avec succès', ['contact_id' => $contact['id']]);
} else {
    jsonResponse(false, 'Erreur lors de l\'envoi du message');
}
?>
