<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once './incl/connexion.php';

    $idLocation = $_POST['idLocation'];
    $prix_jour = floatval($_POST['prixJour']);

    $statut = "terminé";

    $dateLocation = $_POST['dateLocation'];
    $dateLoc = new DateTime($dateLocation);
    $dateRetour = new DateTime(); // aujourd'hui

    $interval = $dateLoc->diff($dateRetour);
    $jours = max(1, $interval->days); // minimum 1 jour

    $prix = $prix_jour * $jours;

    $q = "UPDATE location SET dateRetour = ?, prix = ?, statut_location = ? WHERE idLocation = ?";
    $stmt = mysqli_prepare($conn, $q);

    if ($stmt) {
        // conversion de l'objet DateTime en string
        $dateRetourStr = $dateRetour->format('Y-m-d');

        mysqli_stmt_bind_param($stmt, 'sdsi', $dateRetourStr, $prix, $statut, $idLocation);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "Mise à jour réussie.";
        } else {
            echo "Aucune ligne mise à jour.";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Erreur dans la préparation de la requête : " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
