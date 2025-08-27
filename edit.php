<?php  
  require_once 'service.php';
  require_once  'employe.php';

  $service = new Service();
  $services = $service->readAll();

  $employe = new Employe();
  $selectedEmploye = $employe->readById($_GET["id"]);

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $service_id = $_POST['service_id'];

    $employe = new Employe(); 
    $employe->update($id, $nom, $prenom, $service_id); 

    header("Location:liste_employe.php");

  }

?>

  <form method="POST">
    <input type="hidden" name="id" ><br>
    Nom: <input type="text" name="nom"  ><br>
    prenom: <input type="text" name="prenom" ><br>
    service:
    <select name="service_id" required>
        <option value="">Selectioner un service</option>
        <?php foreach($services as $service){?>

          <option <?php echo $selectedEmploye['service_id'] === $service['id']?"selected":"" ?> 
            value="<?php echo $service['id']?>"><?php echo $service['nom_service']?></option>
        <?php } ?>
      </select><br>
    <button type="submit">Ajouter</button>
</form>