<?php
require_once __DIR__ . '/../ConnexionHotel/ConnexionHotel.php';

class Reservation
{
    private $id;
    private $login;
    private $numero_chambre;
    private $date_arrivee;
    private $date_depart;
    private $statut;

    public function __construct($id = null, $login = null, $numero_chambre = null, $date_arrivee = null, $date_depart = null, $statut = null)
    {
        $this->id = $id;
        $this->login = $login;
        $this->numero_chambre = $numero_chambre;
        $this->date_arrivee = $date_arrivee;
        $this->date_depart = $date_depart;
        $this->statut = $statut;
    }
    
    private function getPDO()
    {
        $database = new Database();
        return $database->connect();
    }

    public function utilisateurExiste($login)
    {
        $pdo = $this->getPDO();
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE login = :login");
        $stmt->execute([':login' => $login]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function creerUtilisateur($login, $telephone, $email)
    {
        $pdo = $this->getPDO();
        $mot_de_passe = password_hash('123456', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateur (login, password, email, tel) VALUES (?, ?, ?, ?)");
        $stmt->execute([$login, $mot_de_passe, $email, $telephone]);
    }//void

    public function trouverChambreDisponible($type)
    {
        $pdo = $this->getPDO();
        $stmt = $pdo->prepare("SELECT * FROM chambre WHERE type = :type AND disponibilite = 0 LIMIT 1");
        $stmt->execute([':type' => $type]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function reserverChambre($login, $numero_chambre, $date_arrivee, $date_depart)
    {
        $pdo = $this->getPDO();

        $stmt = $pdo->prepare("INSERT INTO reservation (login, numero_chambre, date_arrivee, date_depart, statut)
                               VALUES (:login, :numero_chambre, :date_arrivee, :date_depart, 0)");
        $stmt->execute([
            ':login' => $login,
            ':numero_chambre' => $numero_chambre,
            ':date_arrivee' => $date_arrivee,
            ':date_depart' => $date_depart
        ]);

        $pdo->prepare("UPDATE chambre SET disponibilite = 1 WHERE numero_chambre = :numero_chambre")
            ->execute([':numero_chambre' => $numero_chambre]);
    }//void 

    // Fonctions pour "Mon Compte"
    public function getReservationsFutures($login) {
        $pdo = $this->getPDO();
        $stmt = $this->pdo->prepare("
            SELECT r.* 
            FROM reservation r
            WHERE r.login = :login 
            AND r.date_depart >= CURDATE()
            AND r.statut IN (0, 1) // 0 = en attente, 1 = confirmée
            ORDER BY r.date_arrivee ASC
        ");
        $stmt->execute([':login' => $login]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReservationsPassees($login) {
        $pdo = $this->getPDO();
        $stmt = $this->pdo->prepare("
            SELECT r.* 
            FROM reservation r
            WHERE r.login = :login 
            AND r.date_depart < CURDATE()
            AND r.statut IN (0, 1, 2) // 2 = annulée
            ORDER BY r.date_depart DESC
        ");
        $stmt->execute([':login' => $login]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function annulerReservation($id, $login) {
        // Vérifie d'abord que la réservation appartient bien à l'utilisateur
        $pdo = $this->getPDO();
        $stmt = $this->pdo->prepare("
            SELECT statut FROM reservation 
            WHERE id = :id AND login = :login
        ");
        $stmt->execute([':id' => $id, ':login' => $login]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$reservation || $reservation['statut'] != 0) {
            return false; // Réservation inexistante ou non annulable
        }

        // Annulation effective
        $stmt = $this->pdo->prepare("
            UPDATE reservation SET statut = 2 WHERE id = :id
        ");
        $stmt->execute([':id' => $id]);
        
        // Remet la chambre en disponibilité
        $this->pdo->prepare("
            UPDATE chambre c
            JOIN reservation r ON c.numero_chambre = r.numero_chambre
            SET c.disponibilite = 0
            WHERE r.id = :id
        ")->execute([':id' => $id]);
        
        return true;
    }//Prépare et exécute une requête pour vérifier si la réservation avec l'id donné existe et appartient à l'utilisateur avec le login spécifié.La requête récupère le statut de la réservation.Si la réservation n’existe pas ou si elle n’appartient pas à l'utilisateur, $reservation sera fals
//La réservation existe.Elle appartient à l'utilisateur spécifié.Elle est dans un statut "en attente" (statut = 0).Actions effectuées :Mise à jour du statut de la réservation à 2 (annulée).Mise à jour de la disponibilité de la chambre pour la rendre à nouveau disponible.Type de retour : true si l'annulation est réussie, false si la réservation ne peut pas être annulée.


    // Méthodes pour la page d'administration

    public function getAllReservations() {
        $pdo = $this->getPDO(); // Récupère l'objet PDO
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    r.id,
                    r.date_arrivee,
                    r.date_depart,
                    r.statut,
                    u.login,
                    COALESCE(u.nom, '') AS nom,
                    COALESCE(u.prenom, '') AS prenom,
                    c.numero_chambre,
                    COALESCE(c.type, 'Non spécifié') AS type,
                    c.prix_par_nuit
                FROM reservation r
                INNER JOIN utilisateur u ON r.login = u.login
                INNER JOIN chambre c ON r.numero_chambre = c.numero_chambre
                ORDER BY r.date_arrivee DESC
            ");
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Erreur lors de la récupération des réservations: " . $e->getMessage());
            return [];
        }
    }
    

    public function changerStatut($id, $statut) {
        $pdo = $this->getPDO();
        $stmt = $this->pdo->prepare("
            UPDATE reservation 
            SET statut = :statut 
            WHERE id = :id
        ");
        return $stmt->execute([':id' => $id, ':statut' => $statut]);
    }
    public function hasReservationsActives($numero_chambre)
{
    $pdo = $this->getPDO();
    try {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) 
            FROM reservation 
            WHERE numero_chambre = :numero_chambre 
            AND statut = 0
            AND date_depart >= CURDATE()
        ");
        $stmt->execute([':numero_chambre' => $numero_chambre]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Erreur lors de la vérification des réservations actives: " . $e->getMessage());
        return true; // Par sécurité, on considère qu'il y a des réservations actives en cas d'erreur
    }
}
}
?>