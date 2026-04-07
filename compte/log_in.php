<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>
  <link rel="stylesheet" href="style_sl.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-...REMOVED_FOR_BREVITY..." crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
  <div class="container">
    <div class="login-box">
      <div class="form-section">
        <h2>Log In</h2>
        <form action="log_in.php" method="POST">
          <div class="input-group">
            <label for="email" class="visually-hidden">Email</label>
            <i class="fa-solid fa-envelope"></i>
            <input type="email" id="email" name="email" placeholder="Votre e-mail" required>
          </div>
          <div class="input-group">
            <label for="password" class="visually-hidden">Mot de passe</label>
            <i class="fa-solid fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Mot de passe" required>
          </div>
          <div class="input-group">
            <label for="type-cmpt">Type de compte :</label>
            <input type="radio" id="type1" name="type" value="client" required>
            <label for="type1">Client</label>
            <input type="radio" id="type2" name="type" value="locataire" required>
            <label for="type2">Locataire</label>
          </div>
          <button type="submit" class="btn">Log In</button>
        </form>
        <p class="register-link">
          Vous n'avez pas de compte ? <a href="sign_up.php">Créer un compte</a>
        </p>
      </div>
    </div>
  </div>

  <?php
  require_once '../incl/connexion.php';

  if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $mdp = $_POST['password'];
    $typeCmpt = $_POST['type'];

    $err = [];
    $error = 0;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $err[] = "Votre e-mail n'est pas valide !";
      $error = 1;
    }

    if ($error != 1) {
      if ($typeCmpt == 'client') {
        $q = "SELECT * FROM client WHERE email = ?";
        $stmt = mysqli_prepare($conn, $q);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($mdp, $user['motDePasse'])) {
          $_SESSION['idClient'] = $user['id_client'];
          $_SESSION['emailClient'] = $user['email'];
          $_SESSION['type'] = 'client';
          header("Location: ../index.php");
          exit;
        } else {
          echo "<p style='color:red;text-align:center;'>Email ou mot de passe incorrect.</p>";
        }
      } else if ($typeCmpt == 'locataire') {
        $q = "SELECT * FROM locataire WHERE email = ?";
        $stmt = mysqli_prepare($conn, $q);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($mdp, $user['motPasse'])) {
          $_SESSION['idLocataire'] = $user['idLocataire'];
          $_SESSION['emailLocataire'] = $user['email'];
          $_SESSION['type'] = 'locataire';
          header("Location: ../index.php");
          exit;
        } else {
          echo "<p style='color:red;text-align:center;'>Email ou mot de passe incorrect.</p>";
        }
      }
    }
  }
  ?>
</body>
</html>
