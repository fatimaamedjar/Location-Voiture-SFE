<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact - AutoLoc</title>
  <link rel="stylesheet" href="./css/contact.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php
    include './incl/entete.php';
    ?>

  <section class="contact-section">
    <div class="container">
      <h2>Contactez-nous</h2>
      <p>Une question ? Une réservation ? N’hésitez pas à nous écrire !</p>

      <div class="contact-content">
        <form class="contact-form">
          <label for="name">Nom</label>
          <input type="text" id="name" name="name" placeholder="Votre nom" required>

          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Votre email" required>

          <label for="message">Message</label>
          <textarea id="message" name="message" rows="6" placeholder="Votre message" required></textarea>

          <button type="submit" class="btn">Envoyer</button>
        </form>

        <div class="contact-info">
          <h3>Nos coordonnées</h3>
          <p><i class="fas fa-map-marker-alt"></i> 123 rue de la Location, Ville, Maroc</p>
          <p><i class="fas fa-phone"></i> +212 666 00 00</p>
          <p><i class="fas fa-envelope"></i> contact@locationvoiture.ma</p>
          <h4>Horaires</h4>
          <p>Lundi - Samedi : 9h - 18h</p>
          <p>Dimanche : Fermé</p>
        </div>
      </div>
    </div>
  </section>

  <?php
  include './incl/pied.html';
  ?>

</body>
</html>
