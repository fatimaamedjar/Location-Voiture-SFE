<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Profil Client</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

  <style>
    html, body{
      margin: 0;
      padding: 0;
      height:100%;
    }
    body {
      background-color: #f5f5f5;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .profile-container {
      display: flex;
      flex: 1;
      justify-content: center;
      align-items: center;
      padding: 3rem 1rem;
    }
    .profile-card {
      background: #fff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      width: 100%;
    }
    .profile-header {
      text-align: center;
      margin-bottom: 2rem;
    }
    .profile-icon {
      font-size: 4rem;
      color: #0077b6;
    }
    .profile-info p {
      font-size: 1.1rem;
      margin: 0.5rem 0;
      color: #333;
    }
    .profile-actions {
      margin-top: 2rem;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .profile-actions .btn {
      display: inline-block;
      text-align: center;
      background-color: #0077b6;
      color: white;
      padding: 0.8rem;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }
    .profile-actions .btn:hover {
      background-color: #023e8a;
    }
    .profile-actions .logout {
      background-color: #d62828;
    }
    .profile-actions .logout:hover {
      background-color: #a4161a;
    }


  </style>
</head>
<body>

<?php 

  include("./incl/entete.php"); 

  require_once './incl/connexion.php';


  $tel = "";
  $l = [];

  if ($_SESSION['type'] == "client") {
      $q = "SELECT * FROM client WHERE id_client = ?";
      $stmt = mysqli_prepare($conn, $q);
      mysqli_stmt_bind_param($stmt, "i", $_SESSION['idClient']);
  } else {
      $q = "SELECT * FROM locataire WHERE idLocataire = ?";
      $stmt = mysqli_prepare($conn, $q);
      mysqli_stmt_bind_param($stmt, "i", $_SESSION['idLocataire']);
  }

  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  $l = mysqli_fetch_assoc($res);

  $tel = isset($l['telephone']) ? $l['telephone'] : (isset($l['tel']) ? $l['tel'] : 'Non renseigné');

?>

<div class="profile-container">
  <div class="profile-card">
    <div class="profile-header">
      <i class="fas fa-user-circle profile-icon"></i>
      <h2>Profil du <?= htmlspecialchars($_SESSION['type']) ?></h2>
    </div>

    <div class="profile-info">
      <p><strong>Nom :</strong> <?= htmlspecialchars($l['nom']) ?></p>
      <p><strong>Prénom :</strong> <?= htmlspecialchars($l['prenom']) ?></p>
      <p><strong>Email :</strong> <?= htmlspecialchars($l['email']) ?></p>
      <p><strong>Téléphone :</strong> <?= htmlspecialchars($tel) ?></p>
    </div>

    <div class="profile-actions">
      <?php
        if($_SESSION['type']=='client'){
          echo "<a href='./mes_reservations.php' class='btn'>Mes réservations</a>";
        }
        else{
          echo "<a href='./mes_voitures.php' class='btn'>Mes voitures</a>";
        }
      ?>
      <a href="./compte/logout.php" class="btn logout">Se déconnecter</a>
    </div>
  </div>
</div>


<?php include("./incl/pied.html"); ?>

</body>
</html>
