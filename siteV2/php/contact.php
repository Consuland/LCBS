<?php
// Assurez-vous que le serveur gère les requêtes POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Adresse de destination (votre email actuel)
    $to = "landwelli88@gmail.com"; 

    // Nettoyage et validation des données (Évite les failles de sécurité)
    $nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $sujet = htmlspecialchars(trim($_POST['sujet'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Validation de base des champs requis
    if (empty($nom) || empty($email) || empty($sujet) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400); // Bad Request
        echo json_encode(["success" => false, "message" => "Veuillez remplir tous les champs correctement. Votre adresse email est-elle valide ?"]);
        exit;
    }

    // Préparation du contenu de l'email
    $email_subject = "[Demande LCBS - " . $sujet . "] de " . $nom;
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    // Mime-Type pour un affichage propre des accents
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    $email_content = "Bonjour LCBS,\n\n";
    $email_content .= "Vous avez reçu un nouveau message via le formulaire de contact du site web.\n\n";
    $email_content .= "Nom / Société: $nom\n";
    $email_content .= "Email de Contact: $email\n";
    $email_content .= "Domaine Sollicité: $sujet\n\n";
    $email_content .= "Message Détaillé:\n";
    $email_content .= "---------------------------------\n";
    $email_content .= $message . "\n";
    $email_content .= "---------------------------------\n\n";
    $email_content .= "Merci de répondre rapidement à cette demande.";
    
    // Envoi de l'email
    if (mail($to, $email_subject, $email_content, $headers)) {
        http_response_code(200); // OK
        echo json_encode(["success" => true, "message" => "Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais !"]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["success" => false, "message" => "Oups! Quelque chose a mal tourné (erreur serveur). Veuillez réessayer ou nous contacter par téléphone."]);
    }
} else {
    // Si la page est accédée directement sans formulaire
    http_response_code(405); // Method Not Allowed
    echo "Méthode non autorisée. Veuillez utiliser le formulaire.";
}
?>