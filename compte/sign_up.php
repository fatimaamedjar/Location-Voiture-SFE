<?php
session_start();
require_once '../incl/connexion.php';

$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Récupération et validation
  $nom = trim($_POST['nom']);
  $prenom = trim($_POST['prenom']);
  $email = trim($_POST['email']);
  $telephone = trim($_POST['telephone']);
  $adresse = trim($_POST['adresse']);
  $mdp = $_POST['password'];
  $mdp_conf = $_POST['confirm_password'];
  $typeCmpt = $_POST['type'];

  if ($mdp !== $mdp_conf) {
    $err[] = "Les mots de passe ne correspondent pas !";
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err[] = "Adresse e-mail invalide !";
  }

  if (empty($err)) {
    $mdp_h = password_hash($mdp, PASSWORD_BCRYPT);

    if ($typeCmpt === 'client') {
      $q = "INSERT INTO client(nom, prenom, adresse, telephone, email, motDePasse) VALUES (?, ?, ?, ?, ?, ?)";
      $stmt = mysqli_prepare($conn, $q);
      mysqli_stmt_bind_param($stmt, "ssssss", $nom, $prenom, $adresse, $telephone, $email, $mdp_h);

      if (mysqli_stmt_execute($stmt)) {
        $idClient = mysqli_insert_id($conn);
        $_SESSION['idClient'] = $idClient;
        $_SESSION['emailClient'] = $email;
        $_SESSION['type'] = 'client';
        header("Location: ../index.php");
        exit();
      } else {
        $err[] = "Erreur lors de l'enregistrement du client.";
      }
    } elseif ($typeCmpt === 'locataire') {
      $q = "INSERT INTO locataire(nom, prenom, adresse, tel, email, motPasse) VALUES (?, ?, ?, ?, ?, ?)";
      $stmt = mysqli_prepare($conn, $q);
      mysqli_stmt_bind_param($stmt, "ssssss", $nom, $prenom, $adresse, $telephone, $email, $mdp_h);

      if (mysqli_stmt_execute($stmt)) {
        $idLocataire = mysqli_insert_id($conn);
        $_SESSION['idLocataire'] = $idLocataire;
        $_SESSION['emailLocataire'] = $email;
        $_SESSION['type'] = 'locataire';
        header("Location: ../index.php");
        exit();
      } else {
        $err[] = "Erreur lors de l'enregistrement du locataire.";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Sign Up</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style_su.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />
</head>
<body>

<div class="container">
  <div class="login-box">
    <div class="form-section">
      <h2>Sign Up</h2>

      <?php if (!empty($err)): ?>
        <div class="errors">
          <?php foreach ($err as $e): ?>
            <p style="color: red;"><?= htmlspecialchars($e) ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form action="" method="POST">
        <div class="input-group">
          <i class="fa fa-user"></i>
          <input type="text" name="nom" placeholder="Votre nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
        </div>

        <div class="input-group">
          <i class="fa fa-user"></i>
          <input type="text" name="prenom" placeholder="Votre prénom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
        </div>

        <div class="input-group">
          <i class="fa fa-envelope"></i>
          <input type="email" name="email" placeholder="Votre e-mail" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="input-group">
          <i class="fa fa-phone"></i>
          <input type="text" name="telephone" placeholder="N° Téléphone" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" required>
        </div>

        <div class="input-group">
          <i class="fa fa-map-marker"></i>
          <input type="text" name="adresse" placeholder="Votre adresse" value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>" required>
        </div>

        <div class="input-group">
          <i class="fa fa-lock"></i>
          <input type="password" name="password" placeholder="Mot de passe" required>
        </div>

        <div class="input-group">
          <i class="fa fa-lock"></i>
          <input type="password" name="confirm_password" placeholder="Resaisir le mot de passe" required>
        </div>

        <div class="input-group">
          <label>Type de compte :</label><br>
          <input type="radio" id="type1" name="type" value="client" <?= (($_POST['type'] ?? '') === 'client') ? 'checked' : '' ?> required>
          <label for="type1">Client</label>
          <input type="radio" id="type2" name="type" value="locataire" <?= (($_POST['type'] ?? '') === 'locataire') ? 'checked' : '' ?> required>
          <label for="type2">Locataire</label>
        </div>

        <button type="submit" class="btn">Sign Up</button>
      </form>

      <p class="register-link">
        Vous avez déjà un compte ? <a href="log_in.php">Connectez-vous</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>
