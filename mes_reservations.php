<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background-color: #f5f5f5;
    }

    section{
      flex: 1;
    }

    .vehicule-res {
      display: flex;
      flex : 1;
      background-color: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      max-width: 800px;
      margin: auto;
      border: 1px solid #ddd;
    }

    .vh-img {
      flex: 0 0 250px;
      position: relative;
    }

    .vh-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .vh-info {
      flex: 1;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .vh-nom {
      font-size: 22px;
      color: #0071c2;
      margin: 0 0 10px;
    }

    .vh-loc-date {
      font-size: 15px;
      color: #333;
      margin-bottom: 20px;
    }

    .vh-action {
      margin-top: 20px; 
      text-align: left; 
    }

    .retour-btn {
      background-color: #0071c2;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
      transition: background-color 0.3s ease;
    }

    .retour-btn:hover {
      background-color: #005999;
    }



  </style>
</head>
<body>

<?php include './incl/entete.php'; ?>

<section>
  <?php
  
  echo "<h2 style='text-align : center'>Mes reservations</h2>";

    require_once './incl/connexion.php';
    $q = "SELECT v.idVoiture, v.imageVoiture, v.marque, v.modele, v.anneeModele, v.prix_jour, l.idLocation, l.dateLocation
          FROM voiture v
          LEFT JOIN location l ON v.idVoiture = l.idVoiture AND l.statut_location = 'en cours'
          WHERE l.idClient = ".$_SESSION['idClient'];
    $res = mysqli_query($conn, $q);
    if($res){
      while($l = mysqli_fetch_assoc($res)){
        echo "
        <div class='vehicule-res'>
          <div class='vh-img'>
            <img src='".$l['imageVoiture']."'>
          </div>
          <div class='vh-info'>
            <h2 class='vh-nom'>".$l['marque']." - ".$l['modele']." - ".$l['anneeModele']."</h2>
            <h3 class='vh-loc-date'>Date location : ".$l['dateLocation'] ."</h3>
            <div class='vh-action'>
            <form action='retour.php' method='POST'>
              <input type='hidden' name='idLocation' value=".$l['idLocation'].">
              <input type='hidden' name='dateLocation' value='".$l['dateLocation']."'>
              <input type='hidden' name='prixJour' value='".$l['prix_jour']."'>
              <input type='submit' value='Retourner' class='retour-btn'>
            </form>
          </div>
          </div>
        </div>
        ";
      }

    }

  ?>
</section>
    

<?php include './incl/pied.html'; ?>



</body>
</html>



