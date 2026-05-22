<?php
session_start();
header('Content-Type: application/json');

$host = 'localhost';
$db = 'dbgescom';
$user = 'root';
$pass = '';

try {
    $dbh = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database $db :" . $e->getMessage());
}

$input = json_decode(file_get_contents("php://input"), true);
$nom = $input['nom'];
$mot_de_passe = $input['mot_de_passe'];
$mot_de_passe2 = isset($input['mot_de_passe2']) ? $input['mot_de_passe2'] : null;
$action = $input['action'];

if ($action == 'login') {
    if ($nom && $mot_de_passe) {
        $stmt = $dbh->prepare("SELECT * FROM utilisateur WHERE nom = :nom");
        $stmt->bindParam(':nom', $nom);
        $stmt->execute();

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
            $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
            $_SESSION['nom'] = $utilisateur['nom'];
            echo json_encode(["success" => true, "message" => "Authentification réussie"]);
        } else {
            echo json_encode(["success" => false, "message" => "Nom ou mot de passe incorrect"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Complétez tous les champs"]);
    }
} elseif ($action == 'register') {
    if ($nom && $mot_de_passe && $mot_de_passe2) {
        if ($mot_de_passe !== $mot_de_passe2) {
            echo json_encode(["success" => false, "message" => "Les mots de passe ne correspondent pas"]);
            exit();
        }
        // Vérifier si le nom existe déjà
        $stmt = $dbh->prepare("SELECT * FROM utilisateur WHERE nom = :nom");
        $stmt->bindParam(':nom', $nom);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo json_encode(["success" => false, "message" => "Le nom d'utilisateur existe déjà"]);
        } else {
            // Hacher le mot de passe
            $mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            
            // Insérer le nouvel utilisateur
            $stmt = $dbh->prepare("INSERT INTO utilisateur (nom, mot_de_passe) VALUES (:nom, :mot_de_passe)");
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':mot_de_passe', $mot_de_passe_hache);
            if ($stmt->execute()) {
                echo json_encode(["success" => true, "message" => "Inscription réussie"]);
            } else {
                echo json_encode(["success" => false, "message" => "Erreur lors de l'inscription"]);
            }
        }
    } else {
        echo json_encode(["success" => false, "message" => "Complétez tous les champs"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Action non valide"]);
}
