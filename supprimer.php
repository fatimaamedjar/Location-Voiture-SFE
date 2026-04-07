<?php
  require_once 'connexion.php';

  if($_SERVER['REQUEST_METHOD']=="POST"){
    $idvoiture = $_POST['idVoiture'];
    $q = "DELETE FROM voiture WHERE idVoiture = ?";
    $stmt = mysqli_prepare($conn, $q);
    mysqli_stmt_bind_param($stmt, "i", $idvoiture);
    if(mysqli_stmt_execute($stmt)){
      header("Location: mes_voitures.php");
      exit();
    }
  }
?>