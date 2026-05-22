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
        createUser($dbh);
        break;
    case 'read':
        readUsers($dbh);
        break;
    case 'update':
        updateUser($dbh);
        break;
    case 'delete':
        deleteUser($dbh);
        break;
    default:
        echo json_encode(['message' => 'Invalid action']);
        break;
}

function createUser($dbh) {
    $input = json_decode(file_get_contents('php://input'), true);
    $code_client = $input['code_client'];
    $nom_client = $input['nom_client'];
    $type_client = $input['type_client'];

    $stmt = $dbh->prepare('INSERT INTO client (code_client, nom_client,type_client) VALUES (:code_client, :nom_client,:type_client)');
    $stmt->bindParam(':code_client', $code_client);
    $stmt->bindParam(':nom_client', $nom_client);
    $stmt->bindParam(':type_client', $type_client);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'User created successfully']);
    } else {
        echo json_encode(['message' => 'Failed to create user']);
    }
}

function readUsers($dbh) {
    $stmt = $dbh->prepare('SELECT * FROM client');
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users);
}

function updateUser($dbh) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id_client = $input['id_client'];
    $code_client = $input['code_client'];
    $nom_client = $input['nom_client'];
    $type_client = $input['type_client'];

    $stmt = $dbh->prepare('UPDATE client SET code_client = :code_client, nom_client = :nom_client, type_client = :type_client WHERE id_client = :id_client');
    $stmt->bindParam(':id_client', $id_client);
    $stmt->bindParam(':code_client', $code_client);
    $stmt->bindParam(':nom_client', $nom_client);
    $stmt->bindParam(':type_client', $type_client);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'User updated successfully']);
    } else {
        echo json_encode(['message' => 'Failed to update user']);
    }
}

function deleteUser($dbh) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id_client = $input['id_client'];

    $stmt = $dbh->prepare('DELETE FROM client WHERE id_client = :id_client');
    $stmt->bindParam(':id_client', $id_client);
    
    if ($stmt->execute()) {
        echo json_encode(['message' => 'User deleted successfully']);
    } else {
        echo json_encode(['message' => 'Failed to delete user']);
    }
}
?>
