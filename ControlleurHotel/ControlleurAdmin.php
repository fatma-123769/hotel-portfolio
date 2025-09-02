<?php
session_start();

// Vérification de l'authentification
if (!isset($_SESSION['login']) || !isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    $_SESSION['erreur'] = "Accès non autorisé. Veuillez vous connecter en tant qu'administrateur.";
    header("Location: ../Vue/Authentification.php");
    exit();
}

// Vérification du token CSRF pour les actions sensibles
function verifyCsrfToken() {//Cette fonction vérifie si un token CSRF est valide pour protéger les requêtes contre les attaques de type cross-site request forgery.
    if (!isset($_REQUEST['csrf_token']) || $_REQUEST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['erreur'] = "Token de sécurité invalide";
        header("Location: ../Vue/admin.php");
        exit();
    }
}
function renderChambresTable($chambres, $csrf_token) {
    //La méthode renderChambresTable($chambres, $csrf_token) a pour objectif principal de générer dynamiquement le code HTML d’un tableau affichant la liste des chambres d’un hôtel. Elle est utilisée pour afficher ces données proprement dans une interface d’administration, tout en incluant les actions de modification et suppression sécurisée
    ob_start();// Démarre la capture du contenu HTML
    ?>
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
                                <a href="../Vue/modifier_chambre.php?numero_chambre=<?= urlencode($chambre['numero_chambre']) //Elle convertit les caractères spéciaux (comme les espaces, les accents, les caractères &, ?, =, etc.) en codes compatibles URL, appelés encodage pour les requêtes HTTP?>" 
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
    <?php
    return ob_get_clean(); // Renvoie le HTML capturé sous forme de chaîne
}
// Inclure les modèles
require_once '../ConnexionHotel/ConnexionHotel.php';
require_once '../Modele/Chambre.php';
require_once '../Modele/Reservation.php';
require_once '../Modele/Paiement.php';

// Initialisation des modèles
$db = new Database();
$connexion = $db->connect();
$chambreModel = new Chambre($connexion);
$reservationModel = new Reservation($connexion);
$paiementModel = new Paiement($connexion);

// Calcul des statistiques
$stats = [
    'total_chambres' => count($chambreModel->getAllChambres()),
    'chambres_disponibles' => count(array_filter($chambreModel->getAllChambres(), fn($c) => $c['disponibilite'] == 0)),
    'reservations_actives' => count(array_filter($reservationModel->getAllReservations(), fn($r) => $r['statut'] == 1)),
    'revenu_mensuel' => $paiementModel->getRevenuMensuel()
];

// Traitement des actions
$action = $_GET['action'] ?? $_POST['action'] ?? '';//$_GET['action']
//→ Si action est passée dans l’URL (ex. : page.php?action=supprimer_chambre), on la prend.

//Sinon $_POST['action']
//→ Si elle n'est pas dans l’URL mais dans le formulaire soumis, on la prend depuis POST.

switch ($action) {
    // Ajouter une chambre
    case 'ajouter_chambre':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken();
            
            $errors = [];
            
            // Validation des données
            if (empty($_POST['numero_chambre'])) {
                $errors[] = "Le numéro de chambre est obligatoire";
            }
            
            if (empty($_POST['type'])) {
                $errors[] = "Le type de chambre est obligatoire";
            } elseif (!in_array(strtolower($_POST['type']), ['simple', 'double', 'suite', 'familiale'])) {
                $errors[] = "Type de chambre invalide";
            }
            
            if (empty($_POST['prix_par_nuit']) || !is_numeric($_POST['prix_par_nuit']) || $_POST['prix_par_nuit'] <= 0) {
                $errors[] = "Le prix par nuit doit être un nombre positif";
            }
            
            if (empty($errors)) {
                try {
                    $numero_chambre = htmlspecialchars(trim($_POST['numero_chambre']));
                    $type = htmlspecialchars(trim($_POST['type']));
                    $prix_par_nuit = (float)$_POST['prix_par_nuit'];
                    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
                    
                    if ($chambreModel->chambreExiste($numero_chambre)) {
                        $_SESSION['erreur'] = "Ce numéro de chambre existe déjà";
                        $_SESSION['form_data'] = $_POST;
                    } else {
                        $result = $chambreModel->ajouterChambre(
                            $numero_chambre,
                            $type,
                            $prix_par_nuit,
                            $description
                        );
                        
                        if ($result) {
                            $_SESSION['message'] = "Chambre ajoutée avec succès";
                        } else {
                            $_SESSION['erreur'] = "Erreur lors de l'ajout de la chambre";
                            $_SESSION['form_data'] = $_POST;
                        }
                    }
                } catch (PDOException $e) {
                    error_log("Erreur base de données: " . $e->getMessage());
                    $_SESSION['erreur'] = "Une erreur technique est survenue";
                    $_SESSION['form_data'] = $_POST;
                }
            } else {
                $_SESSION['erreur'] = implode("<br>", $errors);
                $_SESSION['form_data'] = $_POST;
            }
            header("Location: ../Vue/admin.php");
            exit();
        }
        break;

    // Modifier une chambre
    case 'modifier_chambre':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken(); // Appel à une fonction pour vérifier le jeton CSRF
    
            $errors = [];
    
            // Vérifications des champs du formulaire
            if (empty($_POST['ancien_numero']) || empty($_POST['numero_chambre'])) {
                $errors[] = "Le numéro de chambre est obligatoire";
            }
    
            if (empty($_POST['type'])) {
                $errors[] = "Le type de chambre est obligatoire";
            } elseif (!in_array(strtolower($_POST['type']), ['simple', 'double', 'suite'])) {
                $errors[] = "Type de chambre invalide";
            }
    
            if (empty($_POST['prix_par_nuit']) || !is_numeric($_POST['prix_par_nuit']) || $_POST['prix_par_nuit'] <= 0) {
                $errors[] = "Le prix par nuit doit être un nombre positif";
            }
    
            // Si aucune erreur, procéder à la modification
            if (empty($errors)) {
                try {
                    // Récupération des données du formulaire
                    $ancien_numero = htmlspecialchars(trim($_POST['ancien_numero']));
                    $nouveau_numero = htmlspecialchars(trim($_POST['numero_chambre']));
                    $type = htmlspecialchars(trim($_POST['type']));
                    $prix = (float)$_POST['prix_par_nuit'];
                    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
                    $disponibilite = isset($_POST['disponibilite']) ? 0 : 1; // 0 ou 1 pour la disponibilité
    
                    // Vérifier si le nouveau numéro existe déjà (sauf si inchangé)
                    if ($nouveau_numero !== $ancien_numero && $chambreModel->chambreExiste($nouveau_numero)) {
                        $_SESSION['erreur'] = "Ce numéro de chambre existe déjà";
                        $_SESSION['form_data'] = $_POST;
                        header("Location: ../Vue/modifier_chambre.php?numero_chambre=" . urlencode($ancien_numero));
                        exit();
                    } else {
                        // Création de l'objet Chambre pour appeler la méthode modifierChambre
                        $chambre = new Chambre($ancien_numero, $type, $prix, $disponibilite, $description);
    
                        // Appel de la méthode modifierChambre avec les nouveaux paramètres
                        $result = $chambre->modifierChambre(
                            $nouveau_numero, 
                            $type, 
                            $prix, 
                            $description, 
                            $disponibilite
                        );
    
                        if ($result) {
                            $_SESSION['message'] = "Chambre modifiée avec succès";
                        } else {
                            $_SESSION['erreur'] = "Erreur lors de la modification";
                            $_SESSION['form_data'] = $_POST;
                            header("Location: ../Vue/modifier_chambre.php?numero_chambre=" . urlencode($ancien_numero));
                            exit();
                        }
                    }
                } catch (PDOException $e) {
                    error_log("Erreur base de données: " . $e->getMessage());
                    $_SESSION['erreur'] = "Une erreur technique est survenue";
                    $_SESSION['form_data'] = $_POST;
                    header("Location: ../Vue/modifier_chambre.php?numero_chambre=" . urlencode($ancien_numero));
                    exit();
                }
            } else {
                $_SESSION['erreur'] = implode("<br>", $errors);
                $_SESSION['form_data'] = $_POST;
                header("Location: ../Vue/modifier_chambre.php?numero_chambre=" . urlencode($_POST['ancien_numero']));
                exit();
            }
        }
    
        header("Location: ../Vue/admin.php");
        exit();
        break;

    // Supprimer une chambre
    case 'supprimer_chambre':
        if (isset($_GET['numero_chambre'])) {
            verifyCsrfToken();
            
            $numero_chambre = htmlspecialchars(trim($_GET['numero_chambre']));
            try {
                // Vérifier les réservations actives
                if ($reservationModel->hasReservationsActives($numero_chambre)) {
                    $_SESSION['erreur'] = "Impossible de supprimer : la chambre a des réservations actives";
                    header("Location: ../Vue/admin.php");
                    exit();
                }
                if (!empty($reservationsActives)) {
                    $_SESSION['erreur'] = "Impossible de supprimer : la chambre a des réservations actives";
                } else {
                    $result = $chambreModel->supprimerChambre($numero_chambre);
                    if ($result) {
                        $_SESSION['message'] = "Chambre supprimée avec succès";
                        
                        // Mettre à jour les données après suppression
                        $chambres = $chambreModel->getAllChambres();
                        $stats['total_chambres'] = count($chambres);
                        $stats['chambres_disponibles'] = count(array_filter($chambres, fn($c) => $c['disponibilite'] == 0));//array_filter(...) filtre le tableau $chambres et garde uniquement les chambres où disponibilite == 0
                        
                        // Retourner les données au format JSON pour le rechargement AJAX
                        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                            header('Content-Type: application/json');//Indique au navigateur que la réponse sera au format JSON.
                            echo json_encode([
                                'success' => true,
                                'message' => $_SESSION['message'],
                                'html' => renderChambresTable($chambres, $csrf_token),
                                'stats' => $stats
                            ]);
                            unset($_SESSION['message']);
                            exit();
                        }
                    } else {
                        $_SESSION['erreur'] = "Erreur lors de la suppression";
                    }
                }
            } catch (PDOException $e) {
                error_log("Erreur base de données: " . $e->getMessage());
                $_SESSION['erreur'] = "Une erreur technique est survenue";
            }
        } else {
            $_SESSION['erreur'] = "Numéro de chambre manquant";
        }
        
        // Redirection standard si pas de requête AJAX
        header("Location: ../Vue/admin.php");
        exit();
        break;

    // Confirmer une réservation
    case 'confirmer_reservation':
        if (isset($_GET['id'])) {
            verifyCsrfToken();
            
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
            if ($id === false) {
                $_SESSION['erreur'] = "ID de réservation invalide";
            } else {
                try {
                    // Vérifier la disponibilité de la chambre
                    $reservation = $reservationModel->getReservationById($id);
                    if (!$reservation) {
                        $_SESSION['erreur'] = "Réservation non trouvée";
                    } else {
                        $chambreDisponible = $chambreModel->verifierDisponibilite(
                            $reservation['numero_chambre'],
                            $reservation['date_arrivee'],
                            $reservation['date_depart']
                        );
                        
                        if ($chambreDisponible) {
                            $result = $reservationModel->changerStatut($id, 1);
                            if ($result) {
                                // Mettre à jour la disponibilité de la chambre
                                $chambreModel->modifierDisponibilite($reservation['numero_chambre'], 1);
                                $_SESSION['message'] = "Réservation confirmée";
                            } else {
                                $_SESSION['erreur'] = "Erreur lors de la confirmation";
                            }
                        } else {
                            $_SESSION['erreur'] = "La chambre n'est plus disponible pour ces dates";
                        }
                    }
                } catch (PDOException $e) {
                    error_log("Erreur base de données: " . $e->getMessage());
                    $_SESSION['erreur'] = "Une erreur technique est survenue";
                }
            }
        }
        header("Location: ../Vue/admin.php");
        exit();
        break;

    // Annuler une réservation
    case 'annuler_reservation':
        if (isset($_GET['id'])) {
            verifyCsrfToken();
            
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
            if ($id === false) {
                $_SESSION['erreur'] = "ID de réservation invalide";
            } else {
                try {
                    $reservation = $reservationModel->getReservationById($id);
                    $result = $reservationModel->changerStatut($id, 2);
                    
                    if ($result && $reservation && $reservation['statut'] == 1) {
                        // Si la réservation était confirmée, rendre la chambre disponible
                        $chambreModel->modifierDisponibilite($reservation['numero_chambre'], 0);
                    }
                    
                    $_SESSION['message'] = $result ? "Réservation annulée" : "Erreur lors de l'annulation";
                } catch (PDOException $e) {
                    error_log("Erreur base de données: " . $e->getMessage());
                    $_SESSION['erreur'] = "Une erreur technique est survenue";
                }
            }
        }
        header("Location: ../Vue/admin.php");
        exit();
        break;

    // Valider un paiement
    case 'valider_paiement':
        if (isset($_GET['id'])) {
            verifyCsrfToken();
            
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
            if ($id === false) {
                $_SESSION['erreur'] = "ID de paiement invalide";
            } else {
                try {
                    $result = $paiementModel->validerPaiement($id);
                    $_SESSION['message'] = $result ? "Paiement validé" : "Erreur lors de la validation";
                } catch (PDOException $e) {
                    error_log("Erreur base de données: " . $e->getMessage());
                    $_SESSION['erreur'] = "Une erreur technique est survenue";
                }
            }
        }
        header("Location: ../Vue/admin.php");
        exit();
        break;

    // Déconnexion
    case 'deconnexion':
        session_destroy();
        header("Location: ../Vue/Authentification.php");
        exit();
        break;

    // Afficher la page admin par défaut
    default:
        $chambres = $chambreModel->getAllChambres();
        $reservations = $reservationModel->getAllReservations();
        $paiements = $paiementModel->getAllPaiements();
        include '../Vue/admin.php';
}
?>