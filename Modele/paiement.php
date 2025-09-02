<?php
class Paiement {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }//Le constructeur est utilisé pour initialiser l'objet. Dans ce cas, le constructeur reçoit une instance de PDO comme paramètre et l'assigne à la propriété privée $pdo de la classe

    public function getAllPaiements() {
        $stmt = $this->pdo->prepare("
            SELECT p.*, r.id as reservation_id, 
                   u.nom as nom_client
            FROM paiement p
            JOIN reservation r ON p.reservation_id = r.id
            JOIN utilisateur u ON r.login = u.login
            ORDER BY p.date_paiement DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function validerPaiement($id) {
        $stmt = $this->pdo->prepare("
            UPDATE paiement 
            SET statut = 'complet' 
            WHERE id = :id
        ");
        return $stmt->execute([':id' => $id]);//execute() exécute la requête avec le paramètre :id lié à la valeur réelle.execute() retourne un booléen :true → la mise à jour a réussi.false → une erreur s’est produite.
    }
    
    public function getRevenuMensuel() {
      try {
          $stmt = $this->pdo->query("
              SELECT COALESCE(SUM(montant), 0) as total
              FROM paiement
              WHERE statut = 'complet'
              AND YEAR(date_paiement) = YEAR(CURDATE())
              AND MONTH(date_paiement) = MONTH(CURDATE())
          ");
          return (float)$stmt->fetchColumn();//fetchColumn() récupère la première (et unique) valeur de la première ligne du résultat.

          //Elle est convertie en float explicitement, pour s’assurer que le retour est de type float (utile si tu veux faire des calculs ensuite).
      } catch (PDOException $e) {
          error_log("Erreur lors du calcul du revenu mensuel: " . $e->getMessage());
          return 0.0;
      }//float return
  }
  public function getStatutPaiement($reservationId)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT statut 
                FROM paiement 
                WHERE reservation_id = :reservation_id
                ORDER BY date_paiement DESC 
                LIMIT 1
                
            ");
            $stmt->execute([':reservation_id' => $reservationId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result ? $result['statut'] : 'en attente';//idha true trajaa statut sinon t5aliha en attente 
        } catch (PDOException $e) {
            error_log("Erreur lors de la récupération du statut de paiement: " . $e->getMessage());
            return 'en attente';
        }
    }//trajaa chaine fihe l'etat//Limite le nombre de résultats à 1. Cela signifie qu'on ne récupérera que le paiement le plus récent pour la réservation spécifiée
}