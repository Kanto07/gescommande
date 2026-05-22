<?php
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

$action = $_GET['action'] ?? '';
switch ($action) {
    case 'create':
        createArticle($dbh);
        break;
    case 'read':
        readArticle($dbh);
        break;
    case 'update':
        updateArticle($dbh);
        break;
    case 'delete':
        deleteArticle($dbh);
        break;
    default:
        echo json_encode(['message' => 'Invalid action']);
        break;
}

function createArticle($dbh) {
    $input = json_decode(file_get_contents('php://input'), true);
    $code_article = $input['code_article'];
    $nom_article = $input['nom_article'];
    $poids_article = $input['poids_article'];
    $prix_gms = $input['prix_gms'];
    $prix_grossiste = $input['prix_grossiste'];
    $prix_sachet = $input['prix_sachet'];

    $stmt = $dbh->prepare('INSERT INTO article (code_article, nom_article,poids_article,prix_gms,prix_grossiste,prix_sachet) VALUES (:code_article, :nom_article,:poids_article,:prix_gms,:prix_grossiste,:prix_sachet)');
    $stmt->bindParam(':code_article', $code_article);
    $stmt->bindParam(':nom_article', $nom_article);
    $stmt->bindParam(':poids_article', $poids_article);
    $stmt->bindParam(':prix_gms', $prix_gms);
    $stmt->bindParam(':prix_grossiste', $prix_grossiste);
    $stmt->bindParam(':prix_sachet', $prix_sachet);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'User created successfully']);
    } else {
        echo json_encode(['message' => 'Failed to create user']);
    }
}

function readArticle($dbh) {
    $stmt = $dbh->prepare('SELECT * FROM article');
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users);
}

function updateArticle($dbh) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id_article = $input['id_article'];
    $code_article = $input['code_article'];
    $nom_article = $input['nom_article'];
    $poids_article = $input['poids_article'];
    $prix_gms = $input['prix_gms'];
    $prix_grossiste = $input['prix_grossiste'];
    $prix_sachet = $input['prix_sachet'];

    $stmt = $dbh->prepare('UPDATE article SET code_article = :code_article, nom_article = :nom_article, poids_article = :poids_article,prix_gms = :prix_gms, prix_grossiste = :prix_grossiste, prix_sachet = :prix_sachet WHERE id_article = :id_article');
    $stmt->bindParam(':id_article', $id_article);
    $stmt->bindParam(':code_article', $code_article);
    $stmt->bindParam(':nom_article', $nom_article);
    $stmt->bindParam(':poids_article', $poids_article);
    $stmt->bindParam(':prix_gms', $prix_gms);
    $stmt->bindParam(':prix_grossiste', $prix_grossiste);
    $stmt->bindParam(':prix_sachet', $prix_sachet);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'User updated successfully']);
    } else {
        echo json_encode(['message' => 'Failed to update user']);
    }
}

function deleteArticle($dbh) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id_article = $input['id_article'];

    $stmt = $dbh->prepare('DELETE FROM article WHERE id_article = :id_article');
    $stmt->bindParam(':id_article', $id_article);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'User deleted successfully']);
    } else {
        echo json_encode(['message' => 'Failed to delete user']);
    }
}
?>
