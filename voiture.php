<?php
  if(@$_SESSION['type']=='locataire'){
    header("Location: ./compte/log_in.php");
  }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Détails Voiture</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-HG48EZ5WdxA9/3y0iMZzHslmIMfTke+NzZDPiIbjMTLmgRtIdcXU7B0bm3Ik7YY2H9bfNXRco9A1EzjHODcZ9A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
  <style>
body {
  font-family: 'Segoe UI', sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f8f9fa;
}

.container {
  background-color: #fff;
  max-width: 800px;
  width: 95%;
  margin: 30px auto;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

main {
  padding: 20px;
}

.main-image {
  width: 100%;
  height: 320px;
  object-fit: cover;
  display: block;
  border-radius: 12px 12px 0 0;
}

.details {
  padding: 20px;
}

.title {
  font-size: 1.8em;
  color: #0077b6;
  font-weight: bold;
  margin-bottom: 10px;
}

.location-time {
  color: #555;
  font-size: 0.95em;
  margin-bottom: 15px;
}

.location-time i {
  margin-right: 5px;
}

.seller-info {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}

.avatar {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  background-color: #dee2e6;
  margin-right: 12px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 1rem;
  color: #495057;
}

.seller-name {
  font-weight: 600;
  color: #343a40;
}

.actions {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

.actions button {
  padding: 10px 18px;
  border-radius: 8px;
  font-size: 0.95em;
  font-weight: 600;
  cursor: pointer;
  border: none;
  transition: background-color 0.3s ease, transform 0.2s ease;
  display: flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 3px 6px rgba(0,0,0,0.08);
}

.actions .price {
  background-color: #00acc1;
  color: white;
}

.actions .price:hover {
  background-color: #007f91;
  transform: translateY(-2px);
}

.actions .confirmer {
  background-color: #0077b6;
  color: white;
}

.actions .confirmer:hover {
  background-color: #023e8a;
  transform: translateY(-2px);
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
  padding: 20px;
  background-color: #f1f3f5;
}

.item {
  background: white;
  border-radius: 10px;
  padding: 15px;
  text-align: center;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.icon {
  font-size: 1.8em;
  color: #0077b6;
  margin-bottom: 5px;
}

.label {
  font-size: 0.85em;
  color: #6c757d;
}

.value {
  font-weight: bold;
  color: #343a40;
}


.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.5);
}

.modal-content {
  background-color: #fff;
  margin: 10% auto;
  padding: 20px 30px;
  border-radius: 10px;
  width: 80%;
  max-width: 500px;
  text-align: center;
  position: relative;
}

.close {
  color: #aaa;
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;
}

.close:hover {
  color: #000;
}

.contact-button {
  background-color: #f8f9fa;
  border: 1px solid #007bff;
  color: #000;
  padding: 10px 20px;
  font-size: 16px;
  border-radius: 8px;
  cursor: pointer;
}

.contact-button:hover {
  background-color: #e2e6ea;
}


.contact-button:first-child{
  margin-bottom: 40px;
}


  </style>
</head>



<body>

<?php include './incl/entete.php'; ?>

<div class='container'>
<?php
require_once './incl/connexion.php';

$idVoiture = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['idVoiture'])) {
  $idVoiture = intval($_GET['idVoiture']);

  $q = "SELECT imageVoiture, CONCAT(marque, ' ', modele) AS nomVoiture, marque, modele, anneeModele, transmission, energie, kilometrage, nb_places,
        CONCAT(prenom, ' ', nom) AS nomLocataire, SUBSTR(prenom, 1, 1) AS prLettre, adresse, tel, email,
        CASE
          WHEN TIMESTAMPDIFF(SECOND, dateAnnonce, NOW()) < 60 THEN CONCAT('il y a ', TIMESTAMPDIFF(SECOND, dateAnnonce, NOW()), ' secondes')
          WHEN TIMESTAMPDIFF(MINUTE, dateAnnonce, NOW()) < 60 THEN CONCAT('il y a ', TIMESTAMPDIFF(MINUTE, dateAnnonce, NOW()), ' minutes')
          WHEN TIMESTAMPDIFF(HOUR, dateAnnonce, NOW()) < 24 THEN CONCAT('il y a ', TIMESTAMPDIFF(HOUR, dateAnnonce, NOW()), ' heures')
          WHEN TIMESTAMPDIFF(DAY, dateAnnonce, NOW()) < 30 THEN CONCAT('il y a ', TIMESTAMPDIFF(DAY, dateAnnonce, NOW()), ' jours')
          WHEN TIMESTAMPDIFF(MONTH, dateAnnonce, NOW()) < 12 THEN CONCAT('il y a ', TIMESTAMPDIFF(MONTH, dateAnnonce, NOW()), ' mois')
          ELSE CONCAT('il y a ', TIMESTAMPDIFF(YEAR, dateAnnonce, NOW()), ' ans')
        END AS tempsEcoule
        FROM voiture
        INNER JOIN locataire ON voiture.idLocataire = locataire.idLocataire
        WHERE idVoiture = ?";
  $stmt = mysqli_prepare($conn, $q);
  mysqli_stmt_bind_param($stmt, "i", $idVoiture);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);

  if ($l = mysqli_fetch_assoc($res)) {
    ?>
    <main>
      <div class='image-gallery'>
        <div class='main-image-container'>
          <img src="<?= htmlspecialchars($l['imageVoiture']) ?>" alt='Voiture' class='main-image'>
        </div>
      </div>

      <div class='details'>
        <h2 class='title'><?= htmlspecialchars($l['nomVoiture']) ?></h2>
        <p class='location-time'>
          <i class='fas fa-map-marker-alt'></i> <?= htmlspecialchars($l['adresse']) ?>
          <br><i class='far fa-clock'></i> <?= htmlspecialchars($l['tempsEcoule']) ?>
        </p>
        <div class='seller-info'>
          <div class='avatar'><?= htmlspecialchars($l['prLettre']) ?></div>
          <div class='seller-name'><?= htmlspecialchars($l['nomLocataire']) ?></div>
        </div>
        <div class='actions'>
          <button class='price' id="openModal"><i class='fas fa-phone'></i> Contacter le locataire</button>
          <form method='POST'>
            <input type="hidden" name="idVoiture" value="<?= $idVoiture ?>">
            <button type='submit' name='confirmer' class='confirmer'><i class='fas fa-check'></i> Confirmer la location</button>
          </form>
        </div>
      </div>
    </main>

    <div id="modal" class="modal">
      <div class="modal-content">
        <span class="close">&times;</span>
        <p><strong>Appeler le locataire</strong></p>
        <button class="contact-button"><?php echo $l['tel'] ?></button>
        <p><strong>Contacter le locataire par e-mail</strong></p>
        <button class="contact-button"><?php echo $l['email'] ?></button>
      </div>
    </div>

    <section class='features-grid'>
      <div class='item'><i class='fa fa-calendar icon'></i><div class='label'>Année-Modèle</div><div class='value'><?= $l['anneeModele'] ?></div></div>
      <div class='item'><i class='fa fa-cog icon'></i><div class='label'>Transmission</div><div class='value'><?= $l['transmission'] ?></div></div>
      <div class='item'><i class='fa fa-gas-pump icon'></i><div class='label'>Énergie</div><div class='value'><?= $l['energie'] ?></div></div>
      <div class='item'><i class='fa fa-tachometer-alt icon'></i><div class='label'>Kilométrage</div><div class='value'><?= $l['kilometrage'] ?></div></div>
      <div class='item'><i class='fa fa-car icon'></i><div class='label'>Marque</div><div class='value'><?= $l['marque'] ?></div></div>
      <div class='item'><i class='fa fa-bus icon'></i><div class='label'>Modèle</div><div class='value'><?= $l['modele'] ?></div></div>
      <div class='item'><i class='fa fa-door-open icon'></i><div class='label'>Places</div><div class='value'><?= $l['nb_places'] ?></div></div>
    </section>
    <?php
  } else {
    echo "<p style='text-align:center;color:red;'>Voiture introuvable.</p>";
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'], $_POST['idVoiture'], $_SESSION['idClient'])) {
  $idVoiture = intval($_POST['idVoiture']);
  $idClient = intval($_SESSION['idClient']);
  $date = date("Y-m-d");
  $statut = "confirmé";

  $q = "INSERT INTO location(idClient, idVoiture, dateLocation, statut_location) VALUES (?, ?, ?, ?)";
  $stmt = mysqli_prepare($conn, $q);
  mysqli_stmt_bind_param($stmt, "iiss", $idClient, $idVoiture, $date, $statut);

  if (mysqli_stmt_execute($stmt)) {
    header("Location: mes_reservations.php");
    exit();
  } else {
    echo "<p style='color:red; text-align:center;'>❌ Erreur lors de la confirmation.</p>";
  }
}
?>
</div>

<script>
const modal = document.getElementById("modal");
const btn = document.getElementById("openModal");
const closeBtn = document.querySelector(".close");

btn.onclick = function() {
  modal.style.display = "block";
};

closeBtn.onclick = function() {
  modal.style.display = "none";
};

window.onclick = function(event) {
  if (event.target === modal) {
    modal.style.display = "none";
  }
};

</script>

<?php include './incl/pied.html'; ?>
</body>
</html>