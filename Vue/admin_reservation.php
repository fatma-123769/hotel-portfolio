<?php
require_once('../ConnexionHotel/ConnexionHotel.php');
require_once('../Modele/Reservation.php');

// Connexion et récupération des réservations
$db = new Database();
$connexion = $db->connect();
$reservationModel = new Reservation($connexion);
$reservations = $reservationModel->getAllReservations(); // méthode à créer dans Reservation.php
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Réservations</title>
    <link rel="stylesheet" href="style.css"> <!-- ton fichier CSS -->
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #f5f5f5; cursor: pointer; }
        input[type="text"] { margin-bottom: 10px; width: 300px; padding: 5px; }
        form select { padding: 4px; }
    </style>
    <script>
        function rechercher() {
            let filtre = document.getElementById("filtre").value.toLowerCase();
            let lignes = document.querySelectorAll("tbody tr");

            lignes.forEach(tr => {
                let contenu = tr.innerText.toLowerCase();
                tr.style.display = contenu.includes(filtre) ? "" : "none";
            });
        }
    </script>
</head>
<body>
    <h1>Gestion des Réservations</h1>

    <input type="text" id="filtre" onkeyup="rechercher()" placeholder="Rechercher une réservation...">

    <?php if (!empty($_SESSION['message'])): ?>
        <p style="color:green"><?= $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>
    <?php if (!empty($_SESSION['erreur'])): ?>
        <p style="color:red"><?= $_SESSION['erreur']; unset($_SESSION['erreur']); ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Chambre</th>
                <th>Dates</th>
                <th>Statut</th>
                <th>Modifier Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $res): ?>
                <tr>
                    <td><?= $res['id'] ?></td>
                    <td><?= htmlspecialchars($res['nom_client']) ?><br><?= htmlspecialchars($res['email']) ?></td>
                    <td><?= htmlspecialchars($res['numero_chambre']) ?> (<?= $res['type'] ?>)</td>
                    <td><?= $res['date_arrivee'] ?> → <?= $res['date_depart'] ?></td>
                    <td><?= ucfirst($res['statut']) ?></td>
                    <td>
                        <form action="../Controlleur/ControlleurAdmin.php" method="POST">
                            <input type="hidden" name="action" value="modifier_statut_reservation">
                            <input type="hidden" name="id_reservation" value="<?= $res['id'] ?>">
                            <select name="statut">
                                <option value="en attente" <?= $res['statut'] == 'en attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="confirmée" <?= $res['statut'] == 'confirmée' ? 'selected' : '' ?>>Confirmée</option>
                                <option value="annulée" <?= $res['statut'] == 'annulée' ? 'selected' : '' ?>>Annulée</option>
                            </select>
                            <button type="submit">OK</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
