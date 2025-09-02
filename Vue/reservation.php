<?php
$success = $success ?? '';
$error = $error ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réserver une Chambre - Hôtel Étoile</title>
    <meta name="description" content="Réservez une chambre à l'Hôtel Étoile à Sfax, Tunisie.">
    <meta name="keywords" content="hôtel Sfax, réservation, Hôtel Étoile, Tunisie">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .success-message {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
            text-align: center;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 16px;
        }

        .error-message {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
            text-align: center;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 16px;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <h1>Réserver une Chambre</h1>

    <!-- Affichage des messages -->
    <?php if (!empty($success)): ?>
        <div class="success-message"><?= htmlspecialchars($success) ?></div>
    <?php elseif (!empty($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Formulaire de réservation -->
    <div class="reservation-form">
        <form method="post" action="../ControlleurHotel/ControlleurReservation.php">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" name="telephone" required>
            </div>
            <div class="form-group">
                <label for="type">Type de Chambre</label>
                <select id="type" name="type" required>
                    <option value="simple">Simple</option>
                    <option value="double">Double</option>
                    <option value="suite">Suite</option>
                </select>
            </div>
            <div class="form-group">
                <label for="date_arrivee">Date d'Arrivée</label>
                <input type="date" id="date_arrivee" name="date_arrivee" required>
            </div>
            <div class="form-group">
                <label for="date_depart">Date de Départ</label>
                <input type="date" id="date_depart" name="date_depart" required>
            </div>
            <button type="submit" class="submit-btn">Réserver</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
