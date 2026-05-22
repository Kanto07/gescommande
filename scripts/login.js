document.addEventListener('DOMContentLoaded', (event) => {
    var nom = document.getElementById('nom');
    var mot_de_passe = document.getElementById('mot_de_passe');
    nom.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            connect();
        }
    });
    mot_de_passe.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            connect();
        }
    });
});

function connect() {
    var action = 'login';
    var nom = document.getElementById('nom').value;
    var mot_de_passe = document.getElementById('mot_de_passe').value;
    var errorMessage = document.getElementById('error-message');
    fetch('DAO/requetelogin.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: action, nom: nom, mot_de_passe: mot_de_passe })
    }).then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'client.php';
            } else {
                errorMessage.textContent = data.message;
            }
        });
}

function inscrire() {
    var action = 'register';
    var nom = document.getElementById('nom').value;
    var mot_de_passe = document.getElementById('mot_de_passe').value;
    var mot_de_passe2 = document.getElementById('mot_de_passe2').value;
    var errorMessage = document.getElementById('error-message');
    fetch('DAO/requetelogin.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: action, nom: nom, mot_de_passe: mot_de_passe, mot_de_passe2: mot_de_passe2 })
    }).then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log("utilisateur existe");
                window.location.href = 'login.php';
            } else {
                errorMessage.textContent = data.message;
            }
        });
}
function retour(){
    window.location.href = 'login.php'
}