<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Location de Voitures</title>
  <link rel="stylesheet" href="./css/style-index.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .vehicules-list h2 {
      font-size: 2rem;
      margin-bottom: 2rem;
    }

    .vehicle-list {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 2rem;
    text-align: center;
    padding-top : 50px;
    padding-bottom : 50px;
    }

    .vehicle-card {
    background-color: #f0f0f0;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    width: 300px;
    text-align: center;
    transition: transform 0.3s ease;
    }

    .vehicle-card:hover {
    transform: translateY(-5px);
    }

    .vehicle-card img {
      width: 100%;
      height: auto;
      margin-bottom: 1rem;
      border-radius: 20px;
    }

    .btn-reserve {
      background-color: #0077b6;
      color: white;
      border: none;
      padding: 0.5rem 1.2rem;
      border-radius: 10px;
      cursor: pointer;
      margin-top: 10px;
      font-weight: bold;
    }

    .btn-reserve:hover {
      background-color: #023e8a;
    }
    a{
      text-decoration : none;
      color : white;
    }
  </style>
</head>
<body>

  <?php
  include './incl/entete.php';
  ?>

  <section class="hero">
    <div class="content">
      <h1>Louez votre voiture idéale dès aujourd'hui</h1>
      <p>Des voitures fiables à prix abordables pour tous vos trajets.</p>
      <a href="dashboard.php" class="btn">Voir les véhicules</a>
    </div>
  </section>

    <section class="vehicle-list">
    <h2>Voitures Suggérées</h2>
    <br>
    <?php
    require_once './incl/connexion.php';
    $q= "SELECT * FROM voiture LIMIT 0,4";
    $res = mysqli_query($conn, $q);
    if($res){
      while($l = mysqli_fetch_assoc($res)){
        echo "<div class='vehicle-card'>
                <img src='".$l['imageVoiture']."'>
                <h3>".$l['marque']." - ".$l['modele']."</h3>
                <p>".$l['categorie']."</p>
                <p><strong>".$l['prix_jour']." DHs/Jour</strong></p>
                <p>".$l['transmission']." - ".$l['kilometrage']."Km - ".$l['nb_places']." Persons</p>
                <button class='btn-reserve'><a href='voiture.php?idVoiture=".$l['idVoiture']."'>Réserver</a></button>
              </div>";
      }
    }
  ?>

  </section>

  <section class="services">
    <h2>Nos services</h2>
    <div class="service-boxes">
      <div class="box">
        <i class="fas fa-car"></i>
        <h3>Véhicules variés</h3>
        <p>Choisissez parmi une large gamme de véhicules récents.</p>
      </div>
      <div class="box">
        <i class="fas fa-shield-alt"></i>
        <h3>Assurance incluse</h3>
        <p>Conduisez l'esprit tranquille avec notre assurance complète.</p>
      </div>
      <div class="box">
        <i class="fas fa-clock"></i>
        <h3>Réservation rapide</h3>
        <p>Réservez en quelques clics, sans tracas.</p>
      </div>
    </div>
  </section>

  <?php
  include './incl/pied.html';
  ?>



</body>
</html>
