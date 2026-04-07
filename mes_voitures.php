<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f5f5f5;
    }

    section{
      flex : 1;
    }

    .vehicule-res {
      display: flex;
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

    .supp-btn {
      background-color:rgb(194, 0, 0);
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
      transition: background-color 0.3s ease;
    }

    .supp-btn:hover {
      background-color:rgb(153, 0, 0);
    }



  </style>
</head>
<body>

<?php include './incl/entete.php'; ?>

<section>
  <?php
  
      echo "<h2 style='text-align : center'>Mes voitures</h2>";

    require_once './incl/connexion.php';
    $q = "SELECT v.idVoiture, v.imageVoiture, v.marque, v.modele, v.anneeModele, v.prix_jour 
          FROM voiture v
          LEFT JOIN locataire l ON v.idLocataire = l.idLocataire 
          WHERE l.idLocataire = ".$_SESSION['idLocataire'];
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
            <div class='vh-action'>
            <form action='supprimer.php' method='POST'>
              <input type='hidden' name='idVoiture' value='".$l['idVoiture']."'>
              <input type='submit' value='Supprimer' class='supp-btn'>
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



