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
    case 'ralClient':
        ralClient($dbh);
        break;
    case 'ralArticle':
        ralArticle($dbh);
        break;
    default:
        echo json_encode(['message' => 'Invalid action']);
        break;
}

function ralClient($dbh)
{
    $input = json_decode(file_get_contents('php://input'), true);
    $debut_ralclient = $input['debut_ralclient'] ?? null;
    $fin_ralclient = $input['fin_ralclient'] ?? null;
    $type2 = $input['type2'] ?? null;

    $sql = 'SELECT dc.code_article, dc.nom_article, sum(dc.quantite1) as quantite1,sum(dc.quantite1-dc.quantite2) as difference, dc.unite, sum(dc.montant) as montant1,sum((dc.quantite1-dc.quantite2)*dc.prix) as montant
            FROM detail_commande dc 
            INNER JOIN commande c ON dc.id_commande = c.id_commande
            WHERE observation<>2';

    if (!empty($debut_ralclient) && !empty($fin_ralclient) && !empty($type2)) {
        $sql .= ' AND c.date_commande BETWEEN :debut_ralclient AND :fin_ralclient AND c.type_client = :type2 GROUP BY dc.code_article,dc.nom_article,dc.unite';
    } elseif (!empty($debut_ralclient) && !empty($fin_ralclient) && empty($type2)) {
        $sql .= ' AND c.date_commande BETWEEN :debut_ralclient AND :fin_ralclient GROUP BY dc.code_article,dc.nom_article,dc.unite';
    } elseif (empty($debut_ralclient) && empty($fin_ralclient) && !empty($type2)) {
        $sql .= ' AND c.type_client = :type2 GROUP BY dc.code_article,dc.nom_article,dc.unite';
    } else {
        $sql .= ' GROUP BY dc.code_article,dc.nom_article,dc.unite';
    }

    $stmt = $dbh->prepare($sql);

    if (!empty($debut_ralclient) && !empty($fin_ralclient) && !empty($type2)) {
        $stmt->bindParam(':debut_ralclient', $debut_ralclient);
        $stmt->bindParam(':fin_ralclient', $fin_ralclient);
        $stmt->bindParam(':type2', $type2);
    } elseif (!empty($debut_ralclient) && !empty($fin_ralclient) && empty($type2)) {
        $stmt->bindParam(':debut_ralclient', $debut_ralclient);
        $stmt->bindParam(':fin_ralclient', $fin_ralclient);
    } elseif (empty($debut_ralclient) && empty($fin_ralclient) && !empty($type2)) {
        $stmt->bindParam(':type2', $type2);
    }

    $stmt->execute();
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($clients);
}

function ralArticle($dbh)
{
    $input = json_decode(file_get_contents('php://input'), true);

    $debut_ralarticle = $input['debut_ralarticle'] ?? null;
    $fin_ralarticle = $input['fin_ralarticle'] ?? null;
    $type3 = $input['type3'] ?? null;

    $sql = 'SELECT c.code_client, c.nom_client, dc.nom_article, sum(dc.quantite1) as quantite1,sum(dc.quantite1-dc.quantite2) as difference, dc.unite,sum(dc.montant) as montant1 ,sum((dc.quantite1-dc.quantite2)*dc.prix) as montant 
            FROM commande c 
            INNER JOIN detail_commande dc ON c.id_commande = dc.id_commande
            WHERE observation<>2';

    if (!empty($debut_ralarticle) && !empty($fin_ralarticle) && !empty($type3)) {
        $sql .= ' AND c.date_commande BETWEEN :debut_ralarticle AND :fin_ralarticle  AND c.type_client = :type3 GROUP BY c.nom_client, dc.nom_article,dc.unite';
    } elseif (!empty($debut_ralarticle) && !empty($fin_ralarticle) && empty($type3)) {
        $sql .= ' AND c.date_commande BETWEEN :debut_ralarticle AND :fin_ralarticle GROUP BY c.nom_client, dc.nom_article,dc.unite';
    } elseif (empty($debut_ralarticle) && empty($fin_ralarticle) && !empty($type3)) {
        $sql .= ' AND c.type_client = :type3 GROUP BY c.nom_client, dc.nom_article,dc.unite';
    } else {
        $sql .= ' GROUP BY c.nom_client, dc.nom_article,dc.unite';
    }

    $stmt = $dbh->prepare($sql);

    if (!empty($debut_ralarticle) && !empty($fin_ralarticle) && !empty($type3)) {
        $stmt->bindParam(':debut_ralarticle', $debut_ralarticle);
        $stmt->bindParam(':fin_ralarticle', $fin_ralarticle);
        $stmt->bindParam(':type3', $type3);
    } elseif (!empty($debut_ralarticle) && !empty($fin_ralarticle) && empty($type3)) {
        $stmt->bindParam(':debut_ralarticle', $debut_ralarticle);
        $stmt->bindParam(':fin_ralarticle', $fin_ralarticle);
    } elseif (empty($debut_ralarticle) && empty($fin_ralarticle) && !empty($type3)) {
        $stmt->bindParam(':type3', $type3);
    }

    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($articles);
}
