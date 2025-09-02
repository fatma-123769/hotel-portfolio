<?php

require_once '../ControlleurHotel/ControlleurAdmin.php';
require_once '../Modele/Chambre.php';

// Vérification admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 1) {
    header("Location: ../Vue/Authentification.php");
    exit();
}

// Récupération du numéro de chambre
$numero_chambre = $_GET['numero_chambre'] ?? null;
if (!$numero_chambre) {
    $_SESSION['erreur'] = "Numéro de chambre manquant";
    header("Location: admin.php");
    exit();
}

// Connexion DB et récupération des données
require_once '../ConnexionHotel/ConnexionHotel.php';
$db = new Database();
$connexion = $db->connect();
$chambreModel = new Chambre($connexion);

// Récupération de la chambre à modifier
$chambre = $chambreModel->getChambreByNumero($numero_chambre);
if (!$chambre) {
    $_SESSION['erreur'] = "Chambre non trouvée";
    header("Location: admin.php");
    exit();
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau_numero = $_POST['numero_chambre'];
    $type = $_POST['type'];
    $prix = $_POST['prix_par_nuit'];
    $description = $_POST['description'] ?? '';
    $disponibilite = isset($_POST['disponibilite']) ? 0 : 1;

    $result = $chambreModel->modifierChambre(
        $numero_chambre,
        $type,
        $prix,
        $description,
        $disponibilite
    );
    

    if ($result) {
        $_SESSION['message'] = "Chambre modifiée avec succès";
        header("Location: admin.php");
        exit();
    } else {
        $erreur = "Erreur lors de la modification";
    }
}

// Récupération de toutes les chambres pour l'affichage
$chambres = $chambreModel->getAllChambres();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Chambre <?= htmlspecialchars($chambre['numero_chambre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-section {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .list-section {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        .form-label.required:after {
            content: " *";
            color: #dc3545;
        }
    </style>
</head>
<body>
    <?php include('../Vue/header.php'); ?>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-edit me-2"></i>Modifier Chambre <?= htmlspecialchars($chambre['numero_chambre']) ?></h1>
            <a href="admin.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>

        <?php if (isset($erreur)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= $erreur ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-6">
                <div class="form-section">
                    <form method="POST">
                        <input type="hidden" name="ancien_numero" value="<?= htmlspecialchars($chambre['numero_chambre']) ?>">
                        
                        <div class="mb-3">
                            <label for="numero_chambre" class="form-label required">Numéro de chambre</label>
                            <input type="text" class="form-control" id="numero_chambre" name="numero_chambre" 
                                   value="<?= htmlspecialchars($chambre['numero_chambre']) ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label required">Type de chambre</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="simple" <?= $chambre['type'] == 'simple' ? 'selected' : '' ?>>Simple</option>
                                <option value="double" <?= $chambre['type'] == 'double' ? 'selected' : '' ?>>Double</option>
                                <option value="suite" <?= $chambre['type'] == 'suite' ? 'selected' : '' ?>>Suite</option>
                                <option value="familiale" <?= $chambre['type'] == 'familiale' ? 'selected' : '' ?>>Familiale</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="prix_par_nuit" class="form-label required">Prix par nuit (€)</label>
                            <input type="number" class="form-control" id="prix_par_nuit" name="prix_par_nuit" 
                                   value="<?= htmlspecialchars($chambre['prix_par_nuit']) ?>" min="0" step="0.01" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($chambre['description']) ?></textarea>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="disponibilite" name="disponibilite" 
                                  <?= $chambre['disponibilite'] == 0 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="disponibilite">Disponible</label>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Enregistrer
                            </button>
                            <a href="admin.php" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="list-section">
                    <h3 class="mb-4"><i class="fas fa-list me-2"></i>Liste des chambres</h3>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>N°</th>
                                    <th>Type</th>
                                    <th>Prix</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($chambres as $c): ?>
                                <tr <?= $c['numero_chambre'] == $chambre['numero_chambre'] ? 'class="table-primary"' : '' ?>>
                                    <td><?= $c['numero_chambre'] ?></td>
                                    <td><?= ucfirst($c['type']) ?></td>
                                    <td><?= number_format($c['prix_par_nuit'], 2) ?> €</td>
                                    <td>
                                        <span class="badge <?= $c['disponibilite'] ? 'bg-danger' : 'bg-success' ?>">
                                            <?= $c['disponibilite'] ? 'Occupée' : 'Disponible' ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../Vue/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>