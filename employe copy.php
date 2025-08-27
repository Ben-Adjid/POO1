<?php 
require_once 'Database.php'; 
class Employe { 
private $conn; 
public function __construct() { 
$db = new Database();      
$this->conn = $db->connect(); 
} 
// Créer un employé 
    public function create($nom, $prenom, $service_id) { 
        $sql = "INSERT INTO employe (nom, prenom, service_id) VALUES (:nom, :prenom, :service_id)"; 
        $stmt = $this->conn->prepare($sql); 
        $stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'service_id' => $service_id]); 
    } 
 
    // Lire tous les employés 
    public function readAll() { 
        $sql = "SELECT e.id, e.nom, e.prenom, s.nom_service  
                FROM employe e  
                INNER JOIN service s ON e.service_id = s.id"; 
        $stmt = $this->conn->prepare($sql); 
        $stmt->execute(); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    } 
 
    // Lire un employé par ID 
    public function readById($id) { 
        $sql = "SELECT * FROM employe WHERE id = :id"; 
        $stmt = $this->conn->prepare($sql); 
        $stmt->execute(['id' => $id]); 
        return $stmt->fetch(PDO::FETCH_ASSOC); 
    } 

    // Mettre à jour un employé 
    public function update($id, $nom, $prenom, $service_id) { 
        $sql = "UPDATE employe SET nom = :nom, prenom = :prenom, service_id :service_id WHERE id = :id"; 
        $stmt = $this->conn->prepare($sql); 
        $stmt->execute(['id' => $id, 'nom' => $nom, 'prenom' => $prenom, 'service_id' => $service_id]); 
    } 
 
    // Supprimer un employé 
    public function delete($id) { 
        $sql = "DELETE FROM employe WHERE id = :id"; 
        $stmt = $this->conn->prepare($sql); 
        $stmt->execute(['id' => $id]); 
    } 
} 