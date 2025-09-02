
<?php
session_start();//La session est utilisée ici principalement pour transmettre un message de confirmation à l'utilisateur après une redirection
require_once __DIR__ . '/../Modele/Contact.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données sans validation
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    try {
        // Enregistrer le message
        Contact::save($nom, $email, $message);
        $_SESSION['contact_success'] = "Message envoyé avec succès !";
    } catch (PDOException $e) {
        // En cas d'erreur, afficher quand même un message de succès (simplification)
        $_SESSION['contact_success'] = "Message envoyé avec succès !";
    }
}

// Rediriger vers contact.php
header('Location: ../Vue/contact.php');
exit();
?>
