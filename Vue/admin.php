<?php
// Vérification de l'authentification
if (!isset($_SESSION['login']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    $_SESSION['erreur'] = "Accès non autorisé. Veuillez vous connecter en tant qu'administrateur.";
    header("Location: ../Vue/Authentification.php");
    exit();
}

// Générer un token CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];


?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panneau d'Administration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    .action-btn {
      width: 30px;
      height: 30px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin: 0 2px;
    }
    .badge.bg-success { background-color: #28a745 !important; }
    .badge.bg-danger { background-color: #dc3545 !important; }
    .badge.bg-warning { background-color: #ffc107 !important; color: #212529; }
    .badge.bg-info { background-color: #17a2b8 !important; }
    .card-header {
      background-color: #f8f9fa;
      border-bottom: 1px solid #dee2e6;
    }
    /* Header */
    header {
      background-color: #ffffff;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .header-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
    }

    .header-left {
      display: flex;
      align-items: center;
    }

    .header-left img {
      width: 50px;
      height: auto;
      margin-right: 10px;
    }

    .header-left h1 {
      font-size: 24px;
      color: #2c3e50;
      font-weight: 600;
    }

    nav {
      margin-left: auto; /* Pousse la nav à droite */
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
      padding: 0;
    }

    nav ul li a {
      color: #007bff;
      text-decoration: none;
      font-size: 16px;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav ul li a:hover {
      color: #0056b3;
      text-decoration: underline;
    }
     /* Footer */
     footer {
      background-color: #2c3e50;
      color: #ffffff;
      padding: 40px 0;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      padding: 0 20px;
    }

    .footer-column h3 {
      font-size: 18px;
      margin-bottom: 15px;
      font-weight: 600;
    }

    .footer-column p,
    .footer-column a {
      color: #d1d8e0;
      font-size: 14px;
      margin: 5px 0;
      text-decoration: none;
    }

    .footer-column a:hover {
      color: #007bff;
    }

    .social-links {
      display: flex;
      gap: 15px;
    }

    .social-links img {
      width: 30px;
      height: 30px;
      transition: transform 0.3s ease;
    }

    .social-links img:hover {
      transform: scale(1.1);
    }

    .footer-bottom {
      text-align: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #4a6278;
      font-size: 14px;
      color: #d1d8e0;
    }

    @media (max-width: 768px) {
      .header-container {
        flex-direction: column;
        gap: 10px;
      }
      nav {
        margin-left: 0;
        align-self: center;
      }
      nav ul {
        flex-direction: column;
        align-items: center;
        gap: 10px;
      }
      .chambres-grid,
      .services-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
    <?php include('../Vue/header.php'); ?>
<div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-tachometer-alt"></i> Panneau d'Administration</h1>
        <div>
            <span class="me-3">Bienvenue, <?= htmlspecialchars($_SESSION['login']) ?></span>
            <a href="../ControlleurHotel/ControlleurAdmin.php?action=deconnexion" class="btn btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <!-- Messages d'alerte -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($_SESSION['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['erreur'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($_SESSION['erreur']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['erreur']); ?>
    <?php endif; ?>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-bed fa-3x mb-3 text-primary"></i>
                    <h3><?= $stats['total_chambres'] ?? 0 ?></h3>
                    <p class="mb-0 text-muted">Chambres</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                    <h3><?= $stats['chambres_disponibles'] ?? 0 ?></h3>
                    <p class="mb-0 text-muted">Disponibles</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-calendar-check fa-3x mb-3 text-warning"></i>
                    <h3><?= $stats['reservations_actives'] ?? 0 ?></h3>
                    <p class="mb-0 text-muted">Réservations actives</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-info shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-euro-sign fa-3x mb-3 text-info"></i>
                    <h3><?= number_format($stats['revenu_mensuel'] ?? 0, 2) ?> €</h3>
                    <p class="mb-0 text-muted">Revenu mensuel</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Onglets -->
    <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="chambres-tab" data-bs-toggle="tab" data-bs-target="#chambres" type="button" role="tab">
                <i class="fas fa-bed me-2"></i>Chambres
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="reservations-tab" data-bs-toggle="tab" data-bs-target="#reservations" type="button" role="tab">
                <i class="fas fa-calendar-alt me-2"></i>Réservations
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="paiements-tab" data-bs-toggle="tab" data-bs-target="#paiements" type="button" role="tab">
                <i class="fas fa-money-bill-wave me-2"></i>Paiements
            </button>
        </li>
    </ul>

    <!-- Contenu des onglets -->
    <div class="tab-content" id="adminTabsContent">
        <!-- Onglet Chambres -->
        <div class="tab-pane fade show active" id="chambres" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="card-title mb-0"><i class="fas fa-bed me-2"></i>Gestion des Chambres</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ajouterChambreModal">
                        <i class="fas fa-plus me-2"></i>Ajouter une chambre
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>N° Chambre</th>
                                    <th>Type</th>
                                    <th>Prix/nuit</th>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($chambres)): ?>
                                    <?php foreach ($chambres as $chambre): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($chambre['numero_chambre'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars(ucfirst($chambre['type'] ?? 'Type inconnu')) ?></td>
                                            <td><?= number_format($chambre['prix_par_nuit'] ?? 0, 2) ?> €</td>
                                            <td><?= htmlspecialchars($chambre['description'] ?? '-') ?></td>
                                            <td>
                                                <span class="badge <?= ($chambre['disponibilite'] ?? 0) == 0 ? 'bg-success' : 'bg-danger' ?>">
                                                    <?= ($chambre['disponibilite'] ?? 0) == 0 ? 'Disponible' : 'Occupée' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="../Vue/modifier_chambre.php?numero_chambre=<?= urlencode($chambre['numero_chambre']) ?>" 
                                                       class="btn btn-sm btn-primary action-btn" 
                                                       title="Modifier">
                                                       <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="../ControlleurHotel/ControlleurAdmin.php?action=supprimer_chambre&numero_chambre=<?= urlencode($chambre['numero_chambre']) ?>&csrf_token=<?= $csrf_token ?>" 
                                                    class="btn btn-sm btn-danger action-btn" 
                                                     title="Supprimer"
                                                    onclick="return confirmDelete(this);">
                                                  <i class="fas fa-trash"></i>
                                                       </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4">Aucune chambre enregistrée</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglet Réservations -->
        <div class="tab-pane fade" id="reservations" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h2 class="card-title mb-0"><i class="fas fa-calendar-alt me-2"></i>Gestion des Réservations</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Chambre</th>
                                    <th>Dates</th>
                                    <th>Nuits</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($reservations)): ?>
                                    <?php foreach ($reservations as $reservation): ?>
                                        <tr>
                                            <td>#<?= $reservation['id'] ?? 'N/A' ?></td>
                                            <td>
                                                <?= htmlspecialchars($reservation['login'] ?? 'Client inconnu') ?>
                                                <?php if (!empty($reservation['nom']) || !empty($reservation['prenom'])): ?>
                                                    <small class="text-muted d-block">
                                                        <?= htmlspecialchars(($reservation['prenom'] ?? '') . ' ' . ($reservation['nom'] ?? '')) ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($reservation['numero_chambre'] ?? 'N/A') ?>
                                                <?php if (!empty($reservation['type'])): ?>
                                                    <small class="text-muted d-block">
                                                        <?= htmlspecialchars(ucfirst($reservation['type'])) ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= date('d/m/Y', strtotime($reservation['date_arrivee'] ?? 'now')) ////Convertit une date sous forme de chaîne de caractères en un timestamp Unix (un entier représentant le nombre de secondes depuis le 1er janvier 1970)strtotime('2025-05-06') ⇒ 1746528000?> - 
                                                <?= date('d/m/Y', strtotime($reservation['date_depart'] ?? 'now')) ?>
                                            </td>
                                            <td>
                                                <?= $reservation['nuits'] ?? 1 ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $statut = [
                                                    0 => ['text' => 'En attente', 'class' => 'bg-warning'],
                                                    1 => ['text' => 'Confirmée', 'class' => 'bg-success'],
                                                    2 => ['text' => 'Annulée', 'class' => 'bg-danger'],
                                                    3 => ['text' => 'Terminée', 'class' => 'bg-secondary']
                                                ][$reservation['statut'] ?? 0];
                                                ?>
                                                <span class="badge rounded-pill <?= $statut['class'] ?>">
                                                    <?= $statut['text'] ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <?php if (($reservation['statut'] ?? 0) == 0): ?>
                                                        <a href="../ControlleurHotel/ControlleurAdmin.php?action=confirmer_reservation&id=<?= $reservation['id'] ?>&csrf_token=<?= $csrf_token ?>" 
                                                           class="btn btn-sm btn-success action-btn" 
                                                           title="Confirmer">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (($reservation['statut'] ?? 0) != 2): ?>
                                                        <a href="../ControlleurHotel/ControlleurAdmin.php?action=annuler_reservation&id=<?= $reservation['id'] ?>&csrf_token=<?= $csrf_token ?>" 
                                                           class="btn btn-sm btn-danger action-btn" 
                                                           title="Annuler"
                                                           onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">Aucune réservation trouvée</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglet Paiements -->
        <div class="tab-pane fade" id="paiements" role="tabpanel">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h2 class="card-title mb-0"><i class="fas fa-money-bill-wave me-2"></i>Gestion des Paiements</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Paiement</th>
                                    <th>Réservation</th>
                                    <th>Client</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                    <th>Méthode</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($paiements)): ?>
                                    <?php foreach ($paiements as $paiement): ?>
                                        <tr>
                                            <td>#<?= $paiement['id'] ?? 'N/A' ?></td>
                                            <td>#<?= $paiement['reservation_id'] ?? 'N/A' ?></td>
                                            <td><?= htmlspecialchars($paiement['nom_client'] ?? 'Client inconnu') ?></td>
                                            <td><?= number_format($paiement['montant'] ?? 0, 2) ?> €</td>
                                            <td><?= date('d/m/Y', strtotime($paiement['date_paiement'] ?? 'now')) ?></td>
                                            <td><?= ucfirst($paiement['methode_paiement'] ?? 'Inconnue') ?></td>
                                            <td>
                                                <span class="badge rounded-pill <?= ($paiement['statut'] ?? 'en attente') == 'complet' ? 'bg-success' : 'bg-warning' ?>">
                                                    <?= ucfirst($paiement['statut'] ?? 'en attente') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <?php if (($paiement['statut'] ?? '') == 'en attente'): ?>
                                                        <a href="../ControlleurHotel/ControlleurAdmin.php?action=annuler_paiement&id=<?= $paiement['id'] ?>&csrf_token=<?= $csrf_token ?>" 
                                                           class="btn btn-sm btn-danger action-btn" 
                                                           title="Annuler"
                                                           onclick="return confirm('Êtes-vous sûr de vouloir annuler ce paiement ?');">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <?php if (($paiement['statut'] ?? '') != 'complet'): ?>
                                                        <a href="../ControlleurHotel/ControlleurAdmin.php?action=valider_paiement&id=<?= $paiement['id'] ?>&csrf_token=<?= $csrf_token ?>" 
                                                           class="btn btn-sm btn-success action-btn" 
                                                           title="Valider">
                                                            <i class="fas fa-check-circle"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">Aucun paiement enregistré</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajouter Chambre -->
    <div class="modal fade" id="ajouterChambreModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Ajouter une chambre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../ControlleurHotel/ControlleurAdmin.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="ajouter_chambre">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <div class="mb-3">
                            <label for="numero_chambre" class="form-label">Numéro de chambre *</label>
                            <input type="text" class="form-control" id="numero_chambre" name="numero_chambre" 
                                   value="<?= htmlspecialchars($_SESSION['form_data']['numero_chambre'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Type de chambre *</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Sélectionner...</option>
                                <option value="simple" <?= ($_SESSION['form_data']['type'] ?? '') == 'simple' ? 'selected' : '' ?>>Simple</option>
                                <option value="double" <?= ($_SESSION['form_data']['type'] ?? '') == 'double' ? 'selected' : '' ?>>Double</option>
                                <option value="suite" <?= ($_SESSION['form_data']['type'] ?? '') == 'suite' ? 'selected' : '' ?>>Suite</option>
                                
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="prix_par_nuit" class="form-label">Prix par nuit (€) *</label>
                            <input type="number" class="form-control" id="prix_par_nuit" name="prix_par_nuit" 
                                   value="<?= htmlspecialchars($_SESSION['form_data']['prix_par_nuit'] ?? '') ?>" min="0" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($_SESSION['form_data']['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
                <?php unset($_SESSION['form_data']); ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Activer les tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Afficher automatiquement le modal en cas d'erreur
            <?php if (isset($_SESSION['erreur']) && isset($_SESSION['form_data'])): ?>
                var ajouterChambreModal = new bootstrap.Modal(document.getElementById('ajouterChambreModal'));
                ajouterChambreModal.show();
            <?php endif; ?>
        });
    </script>
    <script>
function confirmDelete(link) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette chambre ?')) {
        // Effectuer une requête AJAX
        fetch(link.href, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Mettre à jour le tableau des chambres
                document.querySelector('.table-responsive').innerHTML = data.html;
                
                // Mettre à jour les statistiques
                document.querySelector('#total-chambres').textContent = data.stats.total_chambres;
                document.querySelector('#chambres-disponibles').textContent = data.stats.chambres_disponibles;
                
                // Afficher le message de succès
                showAlert('success', data.message);
            } else {
                showAlert('danger', 'Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Redirection standard en cas d'échec AJAX
            window.location.href = link.href;
        });
        
        return false;
    }
    return false;
}
//Cette fonction est appelée quand l’utilisateur clique sur un lien de suppression d'une chambre

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    const alertsContainer = document.querySelector('.alerts-container');
    if (alertsContainer) {
        alertsContainer.prepend(alertDiv);
    }
    
    // Supprimer l'alerte après 5 secondes
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}//Cette fonction permet d’afficher dynamiquement une alerte Bootstrap
</script>
</div>
<?php include '../Vue/footer.php'; ?>
</body>
</html>