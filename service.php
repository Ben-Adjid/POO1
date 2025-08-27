<?php 
  require_once 'Database.php'; 
  
  class Service { 
      private $conn; 
  
      public function __construct() { 
          $db = new Database(); 
          $this->conn = $db->connect(); 
      }

      // Créer un service 
      public function create($nom_service) { 
          $sql = "INSERT INTO service (nom_service) VALUES (:nom_service)"; 
          $stmt = $this->conn->prepare($sql); 
          $stmt->execute(['nom_service' => $nom_service]); 
      } 
    // Lire tous les services 
      public function readAll() { 
        $sql = "SELECT * FROM service"; 
        $stmt = $this->conn->prepare($sql); 
        $stmt->execute(); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
      } 
    // Lire un service par ID 
    public function readById($id) { 
      $sql = "SELECT * FROM service WHERE id = :id"; 
      $stmt = $this->conn->prepare($sql); 
      $stmt->execute(['id' => $id]); 
      return $stmt->fetch(PDO::FETCH_ASSOC); 
    } 
    // Mettre à jour un service 
    public function update($id, $nom_service) { 
      $sql = "UPDATE service SET nom_service = :nom_service WHERE id = :id"; 
      $stmt = $this->conn->prepare($sql); 
      $stmt->execute(['id' => $id, 'nom_service' => $nom_service]); 
    }
    // Supprimer un service 
    public function delete($id) { 
      $sql = "DELETE FROM service WHERE id = :id"; 
      $stmt = $this->conn->prepare($sql); 
      $stmt->execute(['id' => $id]); 
    } 
  } 