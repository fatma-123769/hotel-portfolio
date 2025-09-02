<?php
class Utilisateur
{
    private $login;
    private $password;
    private $nom;
    private $role;
    private $email;
    private $adresse;
    private $tel;

    public function __construct($login, $password, $nom , $role , $email , $adresse , $tel )
    {
        $this->login = $login;
        $this->password = $password;
        $this->nom = $nom;
        $this->role = $role;
        $this->email = $email;
        $this->adresse = $adresse;
        $this->tel = $tel;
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
        return "L'utilisateur : " . $this->login . " - " . $this->nom;
    }

    
    public static function connect($login, $password)
{
    require_once __DIR__ . '/../ConnexionHotel/ConnexionHotel.php';

    try {
        $database = new Database();
        $pdo = $database->connect();

        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE login = :login");
        $stmt->bindParam(':login', $login);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['password'] === $password) { // en prod : utiliser password_verify()
            return new Utilisateur(
                $user['login'],
                $user['password'],
                $user['nom'],
                $user['role'],
                $user['email'],
                $user['adresse'],
                $user['tel']
            );
        }
    } catch (PDOException $e) {
        error_log("Erreur de connexion utilisateur : " . $e->getMessage());
    }

    return false;
}

   
    public static function getAllUsers()
    {
     
      require_once __DIR__ . '/../ConnexionHotel/ConnexionHotel.php';
      
      try {
          $database = new Database();
          $pdo = $database->connect();
      
          // Requête simple pour tester la récupération des chambres disponibles
          $stmt = $pdo->prepare("SELECT * FROM chambre WHERE disponibilite = 0");
          $stmt->execute();
          $chambres = $stmt->fetchAll(PDO::FETCH_ASSOC);
      
          if (empty($chambres)) {
              echo "<p style='color:red;'>Aucune chambre disponible dans la base (disponibilite = 0).</p>";
          } else {
              echo "<h2>Chambres disponibles :</h2><ul>";
              foreach ($chambres as $chambre) {
                  echo "<li>Chambre {$chambre['numero_chambre']} - Type : {$chambre['type']} - Prix : {$chambre['prix_par_nuit']} €</li>";
              }
              echo "</ul>";
          }
      } catch (PDOException $e) {
          echo "<p style='color:red;'>Erreur PDO : " . $e->getMessage() . "</p>";
      }
      
      
    }
    
  
    public static function modifierClient($login, $nom, $email, $adresse, $tel) {
        require_once __DIR__ . '../ConnexionHotel/ConnexionHotel.php';
        $database = new Database();
        $pdo = $database->connect();
        
        try {
            // Préparation de la requête SQL
            $stmt = $db->prepare("UPDATE clients SET 
                                nom = :nom, 
                                email = :email, 
                                adresse = :adresse, 
                                tel = :tel 
                                WHERE login = :login");
            
            // Liaison des paramètres
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':adresse', $adresse);
            $stmt->bindParam(':tel', $tel);
            $stmt->bindParam(':login', $login);
            
            // Exécution de la requête
            $result = $stmt->execute();
            
            // Retourne true si au moins une ligne a été modifiée
            return $stmt->rowCount() > 0;
            
        } catch (PDOException $e) {
            // Journalisation de l'erreur
            error_log("Erreur lors de la modification du client: " . $e->getMessage());
            throw new Exception("Erreur lors de la mise à jour du profil");
        }
    }
    public static function getClientBylogin($login) {
        require_once __DIR__ . '../ConnexionHotel/ConnexionHotel.php';
        $database = new Database();
        $pdo = $database->connect();
        
        try {
            // Préparation de la requête SQL
            $stmt = $db->prepare("SELECT * FROM utilisateur WHERE login = :login LIMIT 1");
            
            // Liaison du paramètre
            $stmt->bindParam(':login', $login);
            
            // Exécution de la requête
            $stmt->execute();
            
            // Récupération du résultat sous forme d'objet
            $client = $stmt->fetch(PDO::FETCH_OBJ);
            
            if (!$client) {
                throw new Exception("Client non trouvé");
            }
            
            return $client;
            
        } catch (PDOException $e) {
            // Journalisation de l'erreur
            error_log("Erreur lors de la récupération du client: " . $e->getMessage());
            throw new Exception("Erreur lors de la récupération des informations du client");
        }
    }
}
?>