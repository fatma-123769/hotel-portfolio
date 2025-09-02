<?php
session_start();//Gérer l’authentification de l’utilisateur et Afficher des messages temporaires à l’utilisateur (flash messages)
require_once '../Modele/utilisateur.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {
        $_SESSION['error'] = "Veuillez remplir tous les champs.";
        header("Location: ../Vue/Authentification.php");
        exit();
    }

    
        $user = utilisateur::connect($login, $password);

        if ($user) {
            $_SESSION['login'] = $user->login;
            $_SESSION['role'] = $user->role; // 0 = client, 1 = admin
            $_SESSION['success'] = "Connexion réussie!";

            if ($user->role == 1) {
                header("Location: ../ControlleurHotel/ControlleurAdmin.php");
            } else {
                header("Location: ../Vue/Acceuil.php");
            }
            exit();
        } else {
            $_SESSION['error'] = "Login ou mot de passe incorrect.";
            header("Location: ../Vue/Authentification.php");
            exit();
        }
    } 

?>