<?php
require_once __DIR__ . '/../ConnexionHotel/ConnexionHotel.php';

class Contact {
    
    private $nom;
    private $email;
    private $message;

    public function __construct($nom, $email, $message) {
        $this->nom = $nom;
        $this->email = $email;
        $this->message = $message;
    }
    public static function save($nom, $email, $message) {
        try {
          $database = new Database();
          $pdo = $database->connect();
          $stmt = $pdo->prepare("INSERT INTO contacts (nom, email, message, created_at) VALUES (?, ?, ?, NOW())");
           return $stmt->execute([$nom, $email, $message]);
        } catch (PDOException $e) {
           throw $e;
        }
    }//return boolean true/false
}
?>