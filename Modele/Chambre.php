<?php
class Chambre
{
    
    private $numero_chambre;
    private $type;
    private $prix_par_nuit;
    private $disponibilite;
    private $description;


    public static $statusLabels = [
        0 => 'Disponible',
        1 => 'Réservée'
    ];

    public function __construct( $numero_chambre = null, $type = null, $prix_par_nuit = null, $disponibilite = null, $description = null)
    {
        
        $this->numero_chambre = $numero_chambre;
        $this->type = $type;
        $this->prix_par_nuit = $prix_par_nuit;
        $this->disponibilite = $disponibilite;
        $this->description = $description;
    }

    public function __get($attr)
    {
        if (property_exists($this, $attr)) {
            return $this->$attr;
        }
        return null;
    }

    public function __set($attr, $val)
    {
        if (property_exists($this, $attr)) {
            $this->$attr = $val;
        }
    }

    public function __isset($attr)
    {
        return isset($this->$attr);
    }

    public function __toString()
    {
        $etat = self::$statusLabels[$this->disponibilite] ?? 'Inconnu';
        $prix = number_format($this->prix_par_nuit, 2, ',', ' ') . ' €';
        $description = !empty($this->description) ? " - Description : {$this->description}" : '';

        return "Chambre {$this->numero_chambre} ({$this->type}) - Prix : {$prix} / nuit - Disponibilité : {$etat}{$description}";
    }

   
    public static function getAvailableChambres($prixMin = null, $prixMax = null, $type = null)// amalt null bech n5aliha dynamique Flexibilité : Adapte la requête SQL dynamiquement en fonction des paramètres fournis. nimim n3aytilha méthode sans parémtre wala 3andha parémtre null bech n5aliha flexible
       {
    try {
        require_once __DIR__ . '/../ConnexionHotel/ConnexionHotel.php';
        $database = new Database();
        $pdo = $database->connect();

        $query = "SELECT * FROM chambre WHERE disponibilite = 0";
        $params = [];

        if (!is_null($prixMin)) {
            $query .= " AND prix_par_nuit >= :prixMin";
            $params[':prixMin'] = $prixMin;
        }

        if (!is_null($prixMax)) {
            $query .= " AND prix_par_nuit <= :prixMax";
            $params[':prixMax'] = $prixMax;
        }

        if (!empty($type)) {
            $query .= " AND type = :type";
            $params[':type'] = $type;
        }

        $query .= " ORDER BY prix_par_nuit ASC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);

        $chambresData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $chambres = [];
        foreach ($chambresData as $chambreData) {
            $chambres[] = new Chambre(
                $chambreData['numero_chambre'],
                $chambreData['type'],
                $chambreData['prix_par_nuit'],
                $chambreData['disponibilite'],
                $chambreData['description']
            );
        }
        return $chambres;
    } catch (PDOException $e) {
        error_log("Erreur lors de la récupération des chambres filtrées : " . $e->getMessage());
        return [];
    }
    //Se connecte à la base de données

//Construit dynamiquement la requête SQL en fonction des filtres fournis
//Ajoute des conditions WHERE seulement si les paramètres sont renseignés
//Trie les résultats par prix croissant
//Retourne un tableau d'objets Chambre
   }
   
   // Ajouter une nouvelle chambre
   //Tous les champs sont essentiels pour créer une chambre valide yaani mafamech null
//true ou false selon ajout réussi ou non
    //Vérifie d'abord que le numéro n'existe pas déjàSi disponible, l'ajoute avec disponibilité=0 (disponible)
    public function ajouterChambre($numero_chambre, $type, $prix_par_nuit, $description)
    {
        require_once __DIR__ . '/../ConnexionHotel/ConnexionHotel.php';
        $database = new Database();
        $pdo = $database->connect();
        // Vérifie que le numéro de chambre n'existe pas déjà
        $check = $this->pdo->prepare("SELECT COUNT(*) FROM chambre WHERE numero_chambre = :numero_chambre");
        $check->execute([':numero_chambre' => $numero_chambre]);//On vérifie que la chambre n'existe pas déjà dans la table chambre
    
        if ($check->fetchColumn() > 0) {
            return false; // Chambre déjà existante
        }
    
        // Préparation de l'insertion avec description incluse
        $stmt = $this->pdo->prepare("
            INSERT INTO chambre (numero_chambre, type, prix_par_nuit, description, disponibilite)
            VALUES (:numero_chambre, :type, :prix_par_nuit, :description, 0)
        ");
    
        return $stmt->execute([
            ':numero_chambre' => $numero_chambre,
            ':type' => $type,
            ':prix_par_nuit' => $prix_par_nuit,
            ':description' => $description
        ]);
    }
    


    // Modifier une chambre existante
    public function modifierChambre($nouveau_numero, $type, $prix_par_nuit, $description)
    {
        // Si le numéro de chambre actuel (l'attribut de l'objet) est différent du nouveau numéro
        if ($this->numero_chambre !== $nouveau_numero) {
            $this->numero_chambre = $nouveau_numero;
        }
        $this->type = $type;
        $this->prix_par_nuit = $prix_par_nuit;
        $this->description = $description;
    
        require_once __DIR__ . '/../ConnexionHotel/ConnexionHotel.php';
        $database = new Database();
        $pdo = $database->connect();
    
        try {
            // Préparation de la requête pour mettre à jour les informations de la chambre
            $stmt = $pdo->prepare("
                UPDATE chambre
                SET numero_chambre = :nouveau_numero,
                    type = :type,
                    prix_par_nuit = :prix,
                    description = :description
                WHERE numero_chambre = :ancien_numero
            ");
    
            // Exécution de la requête avec les paramètres
            return $stmt->execute([
                ':nouveau_numero' => $nouveau_numero,
                ':type' => $type,
                ':prix' => $prix_par_nuit,
                ':description' => $description,
                ':ancien_numero' => $this->numero_chambre // Utilisation de l'attribut de l'objet actuel
            ]);
        } catch (PDOException $e) {
            // Si une erreur survient, elle est enregistrée dans les logs
            error_log("Erreur lors de la modification de la chambre : " . $e->getMessage());
            return false;
        }
    }
    
    
// supprimer une chambre
public function supprimerChambre($numero_chambre)// houni lezim tifsa5 ken numero
{
    $database = new Database();
    $pdo = $database->connect();
    
    $stmt = $pdo->prepare("DELETE FROM chambre WHERE numero_chambre = :numero_chambre");
    return $stmt->execute([':numero_chambre' => $numero_chambre]);//true ou false selon suppression réussie ou non
}

    // Vérifier si une chambre existe
    public function chambreExiste($numero_chambre)
{
    $database = new Database();
    $pdo = $database->connect(); // Tu as bien obtenu le PDO ici

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM chambre WHERE numero_chambre = :numero_chambre");//Cette requête SQL demande combien de lignes ont un numero_chambre correspondant à celui passé en paramètre
    $stmt->execute([':numero_chambre' => $numero_chambre]);

    return $stmt->fetchColumn() > 0;//fetchColumn() récupère la première colonne de la première ligne du résultat (le COUNT(*)).

    //Si ce nombre est > 0, cela signifie que la chambre existe → on retourne true.
    
    //Sinon, false
    //true/false selon si la chambre existe ou non
    // Vérifie si le numéro de chambre existe dans la base de données
}

     
    public function getAllChambres()
    {
        $database = new Database();
        $pdo = $database->connect();
        $stmt = $pdo->prepare("SELECT * FROM chambre ORDER BY numero_chambre");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getChambreByNumero($numero_chambre)
{
    $database = new Database();
    $pdo = $database->connect();
    $stmt = $pdo->prepare("SELECT * FROM chambre WHERE numero_chambre = :numero_chambre");
    $stmt->bindParam(':numero_chambre', $numero_chambre, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC); // fetch() car une seule chambre attendue
}
 
    public function modifierDisponibilite($numeroChambre, $disponible) {
        try {
            $database = new Database();
            $pdo = $database->connect();
            $stmt = $pdo->prepare(
                "UPDATE chambre 
                SET disponible = :disponible 
                WHERE numero_chambre = :numero"
            );

            $stmt->bindParam(':numero', $numeroChambre, PDO::PARAM_INT);
            $stmt->bindParam(':disponible', $disponible, PDO::PARAM_INT);

            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Erreur modification disponibilité chambre: " . $e->getMessage());
            return false;//boolean
        }
    }
    public function verifierDisponibilite($numeroChambre, $dateArrivee, $dateDepart) {
        try {
            $database = new Database();
            $pdo = $database->connect();
            // 1. Vérifier si la chambre existe et est active
            $stmtCheck = $pdo->prepare(
                "SELECT COUNT(*) FROM chambre 
                 WHERE numero_chambre = :numero AND active = 1"
            );
            $stmtCheck->execute([':numero' => $numeroChambre]);
            if ($stmtCheck->fetchColumn() == 0) {
                return false;
            }

            // 2. Vérifier les conflits de réservation
            //On ajoute aussi une vérification si la chambre est demandée exactement à la date d’arrivée déjà réservée
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM reservation
                 WHERE numero_chambre = :numero
                 AND statut IN (0, 1) // 0=en attente, 1=confirmée
                 AND (
                     (date_arrivee < :date_depart AND date_depart > :date_arrivee)
                     OR (date_arrivee = :date_arrivee)
                 )"
            );

            $stmt->execute([
                ':numero' => $numeroChambre,
                ':date_arrivee' => $dateArrivee,
                ':date_depart' => $dateDepart
            ]);

            // Si aucun conflit trouvé, la chambre est disponible
            return $stmt->fetchColumn() == 0;//Si aucune réservation existante ne gêne → fetchColumn() retourne 0 → true (disponible).

        } catch (PDOException $e) {
            error_log("Erreur vérification disponibilité: " . $e->getMessage());
            return false; // En cas d'erreur, considérer comme non disponible
        }
    }//Elle retourne un booléen (true ou false) :

  }
?>