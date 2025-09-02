<?php
session_start();//La session est utilisée dans ce fichier PHP principalement pour gérer l'accès sécurisé à la page Mon Compte et pour afficher des messages temporaires à l'utilisateur après certaines actions
//1. Protéger l'accès à la page Mon Compte 2. Afficher des messages après des actions

require_once('../Modele/Reservation.php');
require_once('../Modele/Paiement.php');

if (!isset($_SESSION['login']) || empty($_SESSION['login'])) {
    $_SESSION['erreur'] = 'Veuillez vous connecter pour accéder à votre compte.';
    header('Location: ../Vue/Authentification.php');
    exit;
}

$login = $_SESSION['login'];
$reservationModel = new Reservation();
$paiementModel = new Paiement();

// Traitement de l'annulation
if (isset($_GET['action']) && $_GET['action'] === 'annuler' && isset($_GET['id'])) {
    $idReservation = intval($_GET['id']);
    
    if ($reservationModel->annulerReservation($idReservation, $login)) {
        $_SESSION['message'] = 'La réservation a été annulée avec succès.';
    } else {
        $_SESSION['erreur'] = 'Impossible d\'annuler cette réservation. Vérifiez qu\'elle est bien en attente.';
    }
    
    header('Location: ControlleurMonCompte.php');
    exit;
}

// Récupération des réservations
try {
    // Initialiser les tableaux même en cas d'erreur
    $reservationsFutures = [];
    $reservationsPassees = [];
    
    // Récupérer les données
    $reservationsFutures = $reservationModel->getReservationsFutures($login) ?? [];
    $reservationsPassees = $reservationModel->getReservationsPassees($login) ?? [];
    
    // Debug: Vérifier les données récupérées
    error_log("Réservations futures: " . print_r($reservationsFutures, true));
    error_log("Réservations passées: " . print_r($reservationsPassees, true));
    
    // Ajout des statuts de paiement
    //Récupère séparément les réservations futures et passées

//Utilise l'opérateur null coalescent (??) pour garantir des tableaux vides si erreurEnrichit chaque réservation avec son statutdepaiementGèrerles erreurs PDO avec try-catch
    foreach ($reservationsFutures as &$reservation) {
        $reservation['statut_paiement'] = $paiementModel->getStatutPaiement($reservation['id'] ?? 0) ?? 'en attente';
    }
    
    foreach ($reservationsPassees as &$reservation) {
        $reservation['statut_paiement'] = $paiementModel->getStatutPaiement($reservation['id'] ?? 0) ?? 'en attente';
    }
    
} catch (PDOException $e) {
    error_log("Erreur base de données: " . $e->getMessage());
    $_SESSION['erreur'] = "Une erreur est survenue lors du chargement de vos réservations. Veuillez réessayer plus tard.";
}

// Inclure la vue avec toutes les données nécessaires
require_once('../Vue/moncompte.php');
?>