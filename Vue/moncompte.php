<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../Vue/Authentification.php");
    exit;
}



// Vérification des données reçues du contrôleur
$reservationsFutures = $reservationsFutures ?? [];
$reservationsPassees = $reservationsPassees ?? [];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte - Hôtel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .reservation-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .reservation-card:hover {
            transform: translateY(-2px);
        }
        .badge-en-attente { background-color: #ffc107; color: #212529; }
        .badge-confirmee { background-color: #28a745; }
        .badge-annulee { background-color: #dc3545; }
        .badge-paiement-complet { background-color: #28a745; }
        .badge-paiement-partiel { background-color: #fd7e14; }
        .badge-paiement-attente { background-color: #6c757d; }
        .btn-annuler:hover {
            background-color: #dc3545;
            color: white;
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
    <?php include('header.php'); ?>

    <div class="container py-4">
        <h1 class="mb-4"><i class="fas fa-user-circle me-2"></i>Mon Compte</h1>

        <!-- Messages d'alerte -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_SESSION['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['erreur'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_SESSION['erreur']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['erreur']); ?>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <h2 class="mb-3"><i class="fas fa-calendar-check me-2"></i>Réservations à venir</h2>
                
                <?php if (empty($reservationsFutures)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>Vous n'avez aucune réservation à venir.
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($reservationsFutures as $reservation): ?>
                            <div class="col-md-6 mb-3">
                                <div class="reservation-card h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5>Réservation #<?= htmlspecialchars($reservation['id']) ?></h5>
                                        <span class="badge rounded-pill <?= 
                                            $reservation['statut'] == 0 ? 'badge-en-attente' : 
                                            ($reservation['statut'] == 1 ? 'badge-confirmee' : 'badge-annulee') 
                                        ?>">
                                            <?= 
                                                $reservation['statut'] == 0 ? 'En attente' : 
                                                ($reservation['statut'] == 1 ? 'Confirmée' : 'Annulée') 
                                            ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <p class="mb-1"><strong><i class="fas fa-bed me-2"></i>Chambre :</strong> 
                                            <?= htmlspecialchars($reservation['numero_chambre']) ?> 
                                            (<?= htmlspecialchars(ucfirst($reservation['type_chambre'])) ?>)
                                        </p>
                                        
                                        <p class="mb-1"><strong><i class="fas fa-euro-sign me-2"></i>Prix/nuit :</strong> 
                                            <?= number_format($reservation['prix_par_nuit'], 2) ?> €
                                        </p>
                                        
                                        <p class="mb-1"><strong><i class="fas fa-calendar-day me-2"></i>Dates :</strong> 
                                            <?= date('d/m/Y', strtotime($reservation['date_arrivee'])) ?> - 
                                            <?= date('d/m/Y', strtotime($reservation['date_depart'])) ?>
                                            (<?= (new DateTime($reservation['date_arrivee']))->diff(new DateTime($reservation['date_depart']))->days ?> nuits)
                                        </p>
                                        
                                        <p class="mb-1"><strong><i class="fas fa-money-bill-wave me-2"></i>Paiement :</strong> 
                                            <span class="badge rounded-pill <?= 
                                                $reservation['statut_paiement'] == 'complet' ? 'badge-paiement-complet' : 
                                                ($reservation['statut_paiement'] == 'partiel' ? 'badge-paiement-partiel' : 'badge-paiement-attente') 
                                            ?>">
                                                <?= ucfirst($reservation['statut_paiement'] ?? 'en attente') ?>
                                            </span>
                                        </p>
                                    </div>
                                    
                                    <?php if ($reservation['statut'] == 0): ?>
                                        <div class="mt-2 text-end">
                                            <a href="ControlleurMonCompte.php?action=annuler&id=<?= $reservation['id'] ?>" 
                                               class="btn btn-outline-danger btn-sm btn-annuler"
                                               onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                                                <i class="fas fa-times me-1"></i> Annuler
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <h2 class="mb-3 mt-5"><i class="fas fa-history me-2"></i>Historique des réservations</h2>
                
                <?php if (empty($reservationsPassees)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>Vous n'avez aucune réservation passée.
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($reservationsPassees as $reservation): ?>
                            <div class="col-md-6 mb-3">
                                <div class="reservation-card h-100">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5>Réservation #<?= htmlspecialchars($reservation['id']) ?></h5>
                                        <span class="badge rounded-pill <?= 
                                            $reservation['statut'] == 0 ? 'badge-en-attente' : 
                                            ($reservation['statut'] == 1 ? 'badge-confirmee' : 'badge-annulee') 
                                        ?>">
                                            <?= 
                                                $reservation['statut'] == 0 ? 'En attente' : 
                                                ($reservation['statut'] == 1 ? 'Confirmée' : 'Annulée') 
                                            ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <p class="mb-1"><strong><i class="fas fa-bed me-2"></i>Chambre :</strong> 
                                            <?= htmlspecialchars($reservation['numero_chambre']) ?> 
                                            (<?= htmlspecialchars(ucfirst($reservation['type_chambre'])) ?>)
                                        </p>
                                        
                                        <p class="mb-1"><strong><i class="fas fa-euro-sign me-2"></i>Prix/nuit :</strong> 
                                            <?= number_format($reservation['prix_par_nuit'], 2) ?> €
                                        </p>
                                        
                                        <p class="mb-1"><strong><i class="fas fa-calendar-day me-2"></i>Dates :</strong> 
                                            <?= date('d/m/Y', strtotime($reservation['date_arrivee'])) ?> - 
                                            <?= date('d/m/Y', strtotime($reservation['date_depart'])) ?>
                                        </p>
                                        
                                        <p class="mb-1"><strong><i class="fas fa-money-bill-wave me-2"></i>Paiement :</strong> 
                                            <span class="badge rounded-pill <?= 
                                                $reservation['statut_paiement'] == 'complet' ? 'badge-paiement-complet' : 
                                                ($reservation['statut_paiement'] == 'partiel' ? 'badge-paiement-partiel' : 'badge-paiement-attente') 
                                            ?>">
                                                <?= ucfirst($reservation['statut_paiement'] ?? 'en attente') //rendre la premiere lettre en majuscule ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>