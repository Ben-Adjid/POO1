<?php  
  require_once 'employe.php'; 
  require_once 'service.php';

  $employe = new Employe();
  $employes = $employe->readAll(); 

  if($employes){
    echo "<h2>Liste des employés</h2>";
      echo "<table border='1'>";
      echo "<tr>
              <th>Nom</th>
              <th>Prénom</th>
              <th>Service</th>
              <th>Action</th>
            </tr>";
      foreach ($employes as $emp) { 
        echo "<tr>";
          echo "<td>".$emp['nom']."</td>";
          echo "<td>".$emp['prenom']."</td>";
          echo "<td>".$emp['nom_service']."</td>";
          echo "<td><a href=\"edit.php?id=".$emp['id']."\">Modifier</a>
                    <a href=\"supp.php?id=".$emp['id']."\">Supprimer</a>
                </td>";
        echo "</tr>";
      }
      echo "</table>";
  } 

