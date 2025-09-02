<?php
require_once '../Modele/Reservation.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $tel = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $type = $_POST['type'] ?? '';
    $date_arrivee = $_POST['date_arrivee'] ?? '';
    $date_depart = $_POST['date_depart'] ?? '';

    if ($nom && $tel && $email && $type && $date_arrivee && $date_depart) {
        try {
            $reservationModel = new Reservation();//méthode d'instance

            // Vérifier si l'utilisateur existe
            $utilisateur = $reservationModel->utilisateurExiste($nom);
            if (!$utilisateur) {
                // Créer l'utilisateur avec $nom comme login
                $reservationModel->creerUtilisateur($nom, $tel, $email);
            }

            // Chercher une chambre disponible
            $chambre = $reservationModel->trouverChambreDisponible($type);
            if ($chambre) {
                $reservationModel->reserverChambre($nom, $chambre['numero_chambre'], $date_arrivee, $date_depart);
                $success = "Réservation avec succès pour la chambre n°" . $chambre['numero_chambre'];
            } else {
                $error = "Échec réservation : aucune chambre disponible pour ce type.";
            }

        } catch (PDOException $e) {
            $error = "Échec réservation : " . $e->getMessage();
        }
    } else {
        $error = "Échec réservation : tous les champs sont obligatoires.";
    }
}
//L'utilisateur soumet le formulaire → POSTLe contrôleur valide les donnéesCrée/modifie l'utilisateur si besoinCherche et réserve une chambreAffiche le résultat dans la vue

// Passer les messages à la vue
include '../Vue/reservation.php';
