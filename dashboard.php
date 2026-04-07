<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Location Voiture</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #eaf4fb;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main-content {
      display: flex;
      flex-direction: row;
      padding: 2rem 10%;
      gap: 2rem;
    }


    .filters {
      width: 25%;
      background-color: #f9f9f9;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      height: fit-content;
    }

    .filter-group {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      margin-top: 1rem;
    }

    .filter-group div label {
      display: block;
      margin-top: 4px;
      font-size: 0.9rem;
    }

    .places, .prix {
      width: 300px;
    }

    input[type=range] {
      width: 100%;
      margin-top: 20px;
      background: #e0e3e7;
      height: 6px;
      border-radius: 3px;
      outline: none;
    }

    input[type=range]::-webkit-slider-thumb {
      -webkit-appearance: none;
      height: 18px;
      width: 18px;
      border-radius: 50%;
      background: #007aff;
      cursor: pointer;
      margin-top: -6px;
    }

    input[type=range]::-moz-range-thumb {
      height: 18px;
      width: 18px;
      border-radius: 50%;
      background: #007aff;
      cursor: pointer;
    }

    .slider-labels {
      display: flex;
      justify-content: space-between;
      margin-top: 10px;
      font-size: 14px;
      color: #555;
    }

    .vehicle-list {
      width: 75%;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 2rem;
    }

    .vehicle-card {
      background-color: #f0f0f0;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      width: 300px;
      height : 400px;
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
      text-decoration: none;
      color: white;
    }

  </style>

</head>


<body>

<?php
include './incl/entete.php';
require_once './incl/connexion.php';
?>

<main class="main-content">
  <section class="filters">
    <h3>Filtres de recherche :</h3>
    <form method="GET" action="">
      <div class="filter-group">

        <!-- Marque -->
        <div><strong>Marque :</strong><br>
          <?php
          $res = mysqli_query($conn, "SELECT DISTINCT marque FROM voiture");
          while ($l = mysqli_fetch_assoc($res)) {
            $checked = (isset($_GET['marque']) && in_array($l['marque'], $_GET['marque'])) ? 'checked' : '';
            echo "<label><input type='checkbox' name='marque[]' value='".htmlspecialchars($l['marque'])."' $checked> ".htmlspecialchars($l['marque'])."</label><br>";
          }
          ?>
        </div>

        <!-- Catégorie -->
        <div><strong>Catégorie :</strong><br>
          <?php
          $res = mysqli_query($conn, "SELECT DISTINCT categorie FROM voiture");
          while ($l = mysqli_fetch_assoc($res)) {
            $checked = (isset($_GET['categorie']) && in_array($l['categorie'], $_GET['categorie'])) ? 'checked' : '';
            echo "<label><input type='checkbox' name='categorie[]' value='".htmlspecialchars($l['categorie'])."' $checked> ".htmlspecialchars($l['categorie'])."</label><br>";
          }
          ?>
        </div>

        <!-- Énergie -->
        <div><strong>Énergie :</strong><br>
          <?php
          $res = mysqli_query($conn, "SELECT DISTINCT energie FROM voiture");
          while ($l = mysqli_fetch_assoc($res)) {
            $checked = (isset($_GET['energie']) && in_array($l['energie'], $_GET['energie'])) ? 'checked' : '';
            echo "<label><input type='checkbox' name='energie[]' value='".htmlspecialchars($l['energie'])."' $checked> ".htmlspecialchars($l['energie'])."</label><br>";
          }
          ?>
        </div>

        <!-- Transmission -->
        <div><strong>Transmission :</strong><br>
          <?php
          $res = mysqli_query($conn, "SELECT DISTINCT transmission FROM voiture");
          while ($l = mysqli_fetch_assoc($res)) {
            $checked = (isset($_GET['transmission']) && in_array($l['transmission'], $_GET['transmission'])) ? 'checked' : '';
            echo "<label><input type='checkbox' name='transmission[]' value='".htmlspecialchars($l['transmission'])."' $checked> ".htmlspecialchars($l['transmission'])."</label><br>";
          }
          ?>
        </div>

        <!-- Prix -->
        <?php
        $res = mysqli_query($conn, "SELECT MAX(prix_jour) AS maxPrix FROM voiture");
        $row = mysqli_fetch_assoc($res);
        $maxPrix = $row['maxPrix'] ?? 5000;
        $valPrix = isset($_GET['prix']) ? (int)$_GET['prix'] : $maxPrix;
        ?>
        <div class="prix">
          <label for="prix">Prix maximum (MAD)</label>
          <input type="range" id="prix" name="prix" min="0" max="<?= $maxPrix ?>" step="100" value="<?= $valPrix ?>" />
          <div class="slider-labels" id="sliderLabelsPrix"></div>
          <p>Prix sélectionné : <span id="prixValue"><?= $valPrix ?></span> MAD</p>
        </div>

      </div>
      <br>
      <button type="submit" class="btn-reserve">Appliquer les filtres</button>
    </form>
  </section>

  <script>
    const sliderPrix = document.getElementById('prix');
    const prixValue = document.getElementById('prixValue');
    sliderPrix.addEventListener('input', () => {
      prixValue.textContent = sliderPrix.value;
    });
  </script>

  <section class="vehicle-list">
    <?php
    $conditions = [];

    if (!empty($_GET['marque'])) {
      $marques = array_map('mysqli_real_escape_string', array_fill(0, count($_GET['marque']), $conn), $_GET['marque']);
      $conditions[] = "marque IN ('" . implode("','", $marques) . "')";
    }

    if (!empty($_GET['categorie'])) {
      $categories = array_map('mysqli_real_escape_string', array_fill(0, count($_GET['categorie']), $conn), $_GET['categorie']);
      $conditions[] = "categorie IN ('" . implode("','", $categories) . "')";
    }

    if (!empty($_GET['energie'])) {
      $energies = array_map('mysqli_real_escape_string', array_fill(0, count($_GET['energie']), $conn), $_GET['energie']);
      $conditions[] = "energie IN ('" . implode("','", $energies) . "')";
    }

    if (!empty($_GET['transmission'])) {
      $transmissions = array_map('mysqli_real_escape_string', array_fill(0, count($_GET['transmission']), $conn), $_GET['transmission']);
      $conditions[] = "transmission IN ('" . implode("','", $transmissions) . "')";
    }

    if (isset($_GET['prix']) && is_numeric($_GET['prix'])) {
      $prix = mysqli_real_escape_string($conn, $_GET['prix']);
      $conditions[] = "prix_jour <= $prix";
    }

    $sql = "SELECT * FROM voiture";
    if (count($conditions) > 0) {
      $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
      while ($l = mysqli_fetch_assoc($res)) {
        echo "<div class='vehicle-card'>
                <img src='".htmlspecialchars($l['imageVoiture'])."'>
                <h3>".htmlspecialchars($l['marque'])." - ".htmlspecialchars($l['modele'])."</h3>
                <p>".htmlspecialchars($l['categorie'])."</p>
                <p><strong>".htmlspecialchars($l['prix_jour'])." DHs/Jour</strong></p>
                <p>".htmlspecialchars($l['transmission'])." - ".htmlspecialchars($l['kilometrage'])."Km - ".htmlspecialchars($l['nb_places'])." Places</p>
                <button class='btn-reserve'><a href='voiture.php?idVoiture=".$l['idVoiture']."'>Réserver</a></button>
              </div>";
      }
    } else {
      echo "<p>Aucune voiture ne correspond aux filtres sélectionnés.</p>";
    }
    ?>
  </section>
</main>

<?php include './incl/pied.html'; ?>

</body>
</html>