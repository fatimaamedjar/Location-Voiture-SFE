<?php
  $conn = mysqli_connect("localhost", "root", "", "location_de_voiture");
  if(!$conn){
    die("Erreur lors de la connexion");
  }
?>