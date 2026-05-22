<!DOCTYPE html>
<html>

<head>
  <link rel="icon" type="image/x-icon" href="images/socobis_icon.ico">
  <link rel="stylesheet" type="text/css" href="css/login.css">
  <title>Page de connexion</title>
</head>

<body>
  <div class="container">
    <div class="brand-logo"></div>
    <div class="brand-title">AUTHENTIFICATION</div>
    <div class="inputs">
      <label>Nom</label>
      <input type="text" placeholder="Entrer le nom" id="nom" required />
      <label>Mot de passe</label>
      <input type="password" placeholder="Entrer le mot de passe" id="mot_de_passe" required />
      <div id="error-message" style="color: red;"></div>
      <button type="button" onclick="connect()">Se connecter</button>
      <!-- <a href="inscription.php">Créer un compte</a> -->
    </div>
  </div>
</body>
<script src="scripts/login.js"></script>

</html>