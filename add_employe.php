<?php  
  require_once 'employe.php'; 
  require_once 'service.php';

  $service = new Service();
  $services = $service->readAll();


  
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $service_id = $_POST['service_id'];

    $employe = new Employe(); 
    $employe->create($nom, $prenom, $service_id); 

    header("Location:liste_employe.php");

  }

  




?>


  <form method="POST">
    Nom: <input type="text" name="nom" required><br>
    prenom: <input type="text" name="prenom" required><br>
    service:
    <select name="service_id" required>
        <option value="">Selectioner un service</option>
        <?php foreach($services as $service){?>
        <option value="<?php echo $service['id']?>"><?php echo $service['nom_service']?></option>
        <?php } ?>
      </select><br>
    <button type="submit">Ajouter</button>
</form>

