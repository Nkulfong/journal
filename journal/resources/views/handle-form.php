<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Le chemin a été corrigé pour trouver le fichier 'vendor/autoload.php'
// en partant du dossier 'public'.
require '../vendor/autoload.php';

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => ''
];

// Vérifie si la requête est bien de type POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupère et nettoie les données du formulaire
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Valide les données
    if (empty($name) || empty($email) || empty($message)) {
        $response['message'] = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'L\'adresse e-mail n\'est pas valide.';
    } else {
        // Crée une nouvelle instance de PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Configuration du serveur SMTP
            $mail->isSMTP();
            $mail->Host = 'live.smtp.mailtrap.io'; // Utilisez les informations de votre serveur SMTP (ex: Mailtrap pour le développement)
            $mail->SMTPAuth = true;
            $mail->Username = 'smtp@mailtrap.io'; // Votre nom d'utilisateur SMTP
            $mail->Password = '136207542c9dfb42d57fc925d173504b';   // Votre mot de passe SMTP
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;


            // Destinataires
            $mail->setFrom('nkulfong@crea-itvity.com', 'Nkulfong'); // L'expéditeur
            $mail->addAddress('danielzambo19@gmail.com'); // L'adresse du destinataire (vous-même)

            // Contenu de l'e-mail
            $mail->isHTML(false); // Définit le format de l'e-mail sur texte brut
            $mail->Subject = "Nouveau message de contact de: $name";
            $mail->Body    = "Nom: $name\n"
                           . "Email: $email\n"
                           . "Message:\n$message";

            $mail->send();

            $response['success'] = true;
            $response['message'] = 'Message envoyé avec succès.';
        } catch (Exception $e) {
            $response['message'] = "Échec de l'envoi du message. Erreur: {$mail->ErrorInfo}";
        }
    }
} else {
    $response['message'] = 'Méthode de requête non valide.';
}

echo json_encode($response);
?>
