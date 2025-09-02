<?php
session_start();
require_once '../ConnexionHotel/ConnexionHotel.php';
//La session est utilisée ici pour stocker des messages d'erreur ou de succès entre deux exécutions du script, notamment à travers des redirections header().
try {
    $database = new Database();
    $pdo = $database->connect();

    if ( isset($_POST['token'])) {
        $token = filter_var($_GET['token'] ?? $_POST['token'], FILTER_SANITIZE_STRING);//filter_var : Nettoie le token pour éviter les injections.

        // Vérifier le token
        $query = "SELECT email FROM ResetTokens WHERE token = :token AND expires_at > NOW()";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':token', $token);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                //Le nouveau mot de passe (password).
               // La confirmation (confirm_password).
               // L'email associé au token.
                $newPassword = $_POST['password'];
                $confirmPassword = $_POST['confirm_password'];
                $email = $stmt->fetchColumn();

                // Valider le mot de passe
                if ($newPassword !== $confirmPassword) {
                    $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
                } elseif (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $newPassword)) {
                    $_SESSION['error'] = "Le mot de passe doit contenir au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.";
                } else {
                    // Mettre à jour le mot de passe
                    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);//Hache le mot de passe pour le stocker de manière sécurisée.

                    //Met à jour le mot de passe dans la table utilisateur
                    $query = "UPDATE utilisateur SET password = :password WHERE email = :email";
                    $stmt = $pdo->prepare($query);
                    $stmt->bindParam(':password', $hashedPassword);
                    $stmt->bindParam(':email', $email);
                    $stmt->execute();

                    // Supprimer le token utilisé
                    //Supprime le token après utilisation pour éviter toute réutilisation.
                    $query = "DELETE FROM ResetTokens WHERE token = :token";
                    $stmt = $pdo->prepare($query);
                    $stmt->bindParam(':token', $token);
                    $stmt->execute();

                    $_SESSION['success'] = "Mot de passe modifié avec succès.";
                }

                // Rediriger vers la même page pour afficher le message
                //Le mot de passe est invalide.On stocke un message d'erreur dans $_SESSION['error'].Ensuite, on redirige vers forgot-password.php.Sans la session, ce message serait perdu après la redirection.Mais grâce à $_SESSION, la page forgot-password.php pourra lire et afficher ce message.
                header("Location: ../Vue/forgot-password.php?token=$token");
                exit();
            }
        } else {
            $_SESSION['error'] = "Lien de réinitialisation invalide ou expiré.";
            header('Location: ../Vue/forgot-password.php');
            exit();
        }
    } else {
        $_SESSION['error'] = "Aucun token fourni.";
        header('Location: ../Vue/forgot-password.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur serveur, veuillez réessayer.";
    header('Location: ../Vue/forgot-password.php');
    exit();
}
?>