<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Ajouter une voiture</title>
    <style>
      body {
        background-color: #f0f8ff;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
      }

      h2 {
        text-align: center;
        color: #0077b6;
        margin-top: 40px;
        font-size: 28px;
      }

      form {
        background-color: #ffffff;
        width: 600px;
        margin: 40px auto;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      }

      label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        font-size: 16px;
        color: #333;
      }

      input[type="text"],
      input[type="number"],
      input[type="url"],
      input[type="file"],
      select {
        width: 60%;
        padding: 8px 10px;
        font-size: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
        outline: none;
        transition: border-color 0.2s ease-in-out;
      }

      input:focus,
      select:focus {
        border-color: #0077b6;
      }

      button {
        display: block;
        margin: 30px auto 0;
        padding: 10px 25px;
        background-color: #0077b6;
        color: #fff;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        transition: background-color 0.3s ease;
      }

      button:hover {
        background-color: #005f87;
      }
    </style>
</head>
<body>

<?php
include './incl/entete.php';
require_once './incl/connexion.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marque = mysqli_real_escape_string($conn, $_POST['marque']);
    $modele = mysqli_real_escape_string($conn, $_POST['modele']);
    $anneeModele = (int) $_POST['anneeModele'];
    $categorie = mysqli_real_escape_string($conn, $_POST['categorie']);
    $energie = mysqli_real_escape_string($conn, $_POST['energie']);
    $transmission = mysqli_real_escape_string($conn, $_POST['transmission']);
    $nb_places = (int) $_POST['nb_places'];
    $prix_jour = (float) $_POST['prix_jour'];
    $kilometrage = (int) $_POST['kilometrage'];

    if (isset($_FILES['imageVoiture']) && $_FILES['imageVoiture']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['imageVoiture']['tmp_name'];
        $fileName = $_FILES['imageVoiture']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedfileExtensions)) {
            $uploadFileDir = './imgs/voitures/';
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $query = "INSERT INTO voiture 
                    (marque, modele, anneeModele, categorie, energie, transmission, nb_places, prix_jour, kilometrage, imageVoiture, idLocataire, dateAnnonce)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $query);
                $dateAnnonce = date("Y-m-d");
                $idLocataire = $_SESSION['idLocataire'] ?? 1;

                mysqli_stmt_bind_param($stmt, "ssisssidisis",
                    $marque, $modele, $anneeModele, $categorie, $energie, $transmission,
                    $nb_places, $prix_jour, $kilometrage, $dest_path, $idLocataire, $dateAnnonce
                );

                if (mysqli_stmt_execute($stmt)) {
                    $message = "Voiture ajoutée avec succès !";
                } else {
                    $message = "Erreur lors de l'ajout : " . mysqli_error($conn);
                    unlink($dest_path);
                }
            } else {
                $message = "Erreur lors du déplacement du fichier.";
            }
        } else {
            $message = "Type de fichier non autorisé. Extensions autorisées : " . implode(", ", $allowedfileExtensions);
        }
    } else {
        $message = "Erreur lors de l'upload du fichier.";
    }
}
?>

<h2>Ajouter un véhicule</h2>

<?php if ($message): ?>
    <p style="text-align:center; color: green;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="ajouter.php" method="post" enctype="multipart/form-data">
    <label>Marque : <input type="text" name="marque" required></label>
    <label>Modèle : <input type="text" name="modele" required></label>
    <label>Année modèle : <input type="number" name="anneeModele" min="1900" max="2099" required></label>
    <label>Catégorie : <input type="text" name="categorie" required></label>
    <label>Énergie : <input type="text" name="energie" required></label>
    <label>Transmission :
        <select name="transmission" required>
            <option value="Manuelle">Manuelle</option>
            <option value="Automatique">Automatique</option>
        </select>
    </label>
    <label>Nombre de places : <input type="number" name="nb_places" min="1" required></label>
    <label>Prix par jour (DHs) : <input type="number" step="0.01" name="prix_jour" min="0" required></label>
    <label>Kilométrage : <input type="number" name="kilometrage" min="0" required></label>
    <label>Photo du véhicule : <input type="file" name="imageVoiture" accept="image/*" required></label>

    <button type="submit">Ajouter</button>
</form>

<?php include './incl/pied.html'; ?>

</body>
</html>
