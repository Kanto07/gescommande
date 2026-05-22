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
        <div class="brand-title">INSCRIPTION</div>
        <div class="inputs">
            <label>Nom</label>
            <input type="text" placeholder="Entrer le nom" id="nom" required />
            <label>Mot de passe</label>
            <input type="password" placeholder="Entrer le mot de passe" id="mot_de_passe" required />
            <label>Confirmation du mot de passe</label>
            <input type="password" placeholder="Confirmation mot de passe" id="mot_de_passe2" required />
            <div id="error-message" style="color: red;"></div>
            <div class="btn-register">
                <button type="button" onclick="inscrire()">Enregistrer</button>
                <button type="button" class="btn-cancel" onclick="retour()">Annuler</button>
            </div>
        </div>
    </div>
</body>
<script src="scripts/login.js"></script>

</html>