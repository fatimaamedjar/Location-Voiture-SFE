<?php
  session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
  .entete-container * {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
  }

  .entete-container .header {
    background: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    padding: 1.5rem 10%;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
  }

  .entete-container .logo {
    font-size: 1.8rem;
    font-weight: bold;
    color: #0077b6;
  }

  .entete-container .navbar {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .entete-container .navbar a {
    color: #333;
    font-weight: 500;
    text-decoration: none;
  }

  .entete-container .navbar a:hover {
    color: #0077b6;
  }

  .entete-container .icons {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
    flex-wrap: wrap;
  }

  .entete-container .icons a i {
    font-size: 1.5rem;
    color: #0077b6;
  }

  .entete-container .btn-hdr {
    background-color: #0077b6;
    color: white;
    text-decoration: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    transition: background-color 0.3s ease, transform 0.2s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    display: inline-block;
  }

  .entete-container .btn-hdr:hover {
    background-color: #023e8a;
    transform: translateY(-2px);
    color: white;
  }

  @media (max-width: 768px) {
    .entete-container .header {
      flex-direction: column;
      align-items: flex-start;
      padding: 1rem 5%;
    }

    .entete-container .navbar {
      flex-direction: column;
      width: 100%;
      margin-top: 1rem;
    }

    .entete-container .icons {
      flex-direction: column;
      align-items: flex-start;
      width: 100%;
      margin-top: 1rem;
    }

    .entete-container .btn-hdr {
      width: 100%;
      text-align: center;
      margin-bottom: 0.5rem;
    }
  }
</style>
</head>



<body>
  <div class="entete-container">
  <div class="header">
    <div class="logo">Location Voiture</div>

    <nav class="navbar">
      <a href="index.php">Accueil</a>
      <a href="dashboard.php">Véhicules</a>
      <a href="contact.php">Contact</a>
    </nav>

    <div class="icons">
      <?php
        if (isset($_SESSION['type'])) {
          if ($_SESSION['type'] == 'locataire') {
            echo "<a href='./ajouter.php' class='btn-hdr'>Ajouter</a><a href='./profile.php'><i class='fas fa-user'></i></a>";
          } elseif ($_SESSION['type'] == 'client') {
            echo "<a href='./dashboard.php' class='btn-hdr'>Réserver</a><a href='./profile.php'><i class='fas fa-user'></i></a>";
          }
        } else {
          echo "<a href='./compte/log_in.php'><i class='fas fa-user'></i></a>";
        }
      ?>
    </div>
  </div>
</div>
</body>
</html>