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
        createCommande($dbh);
        break;
    case 'read':
        readCommande($dbh);
        break;
    case 'readDate':
        readCommandeByDate($dbh);
        break;
    case 'readCommandeById':
        readCommandeById($dbh);
        break;
    case 'readDetailById':
        readDetailById($dbh);
        break;
    case 'updateObservation':
        updateObservation($dbh);
        break;
    case 'updateDetail':
        updateDetail($dbh);
        break;
    case 'delete':
        deleteCommande($dbh);
        break;
    default:
        echo json_encode(['message' => 'Invalid action']);
        break;
}

function createCommande($dbh)
{
    $input = json_decode(file_get_contents('php://input'), true);
    $code_client = $input['code_client'];
    $nom_client = $input['nom_client'];
    $type_client = $input['type_client'];
    $date_commande = $input['date_commande'];
    $paiement = $input['paiement'];
    $transporteur = $input['transporteur'];
    $lieu = $input['lieu'];
    $date_livraison = $input['date_livraison'];
    $poids_total = $input['poids_total'];
    $total_ht = $input['total_ht'];
    $frais = $input['frais'];
    $frais_total = $input['frais_total'];
    $remise = $input['remise'];
    $remise_total = $input['remise_total'];
    $montant_net_ht = $input['montant_net_ht'];
    $tva = $input['tva'];
    $net_a_payer = $input['net_a_payer'];
    $observation = $input['observation'];

    $stmt = $dbh->prepare('INSERT INTO commande (code_client,nom_client,type_client,date_commande,paiement,transporteur,lieu,date_livraison,poids_total,total_ht,frais,frais_total,remise,remise_total,montant_net_ht,tva,net_a_payer,observation) VALUES (:code_client,:nom_client,:type_client,:date_commande,:paiement,:transporteur,:lieu,:date_livraison,:poids_total,:total_ht,:frais,:frais_total,:remise,:remise_total,:montant_net_ht,:tva,:net_a_payer,:observation)');
    $stmt->bindParam(':code_client', $code_client);
    $stmt->bindParam(':nom_client', $nom_client);
    $stmt->bindParam(':type_client', $type_client);
    $stmt->bindParam(':date_commande', $date_commande);
    $stmt->bindParam(':paiement', $paiement);
    $stmt->bindParam(':transporteur', $transporteur);
    $stmt->bindParam(':lieu', $lieu);
    $stmt->bindParam(':date_livraison', $date_livraison);
    $stmt->bindParam(':poids_total', $poids_total);
    $stmt->bindParam(':total_ht', $total_ht);
    $stmt->bindParam(':frais', $frais);
    $stmt->bindParam(':frais_total', $frais_total);
    $stmt->bindParam(':remise', $remise);
    $stmt->bindParam(':remise_total', $remise_total);
    $stmt->bindParam(':montant_net_ht', $montant_net_ht);
    $stmt->bindParam(':tva', $tva);
    $stmt->bindParam(':net_a_payer', $net_a_payer);
    $stmt->bindParam(':observation', $observation);
    $stmt->execute();
    $id_commande = $dbh->lastInsertId();

    foreach ($input['detailsCommande'] as $detail) {
        $code_article = $detail['code_article'];
        $nom_article = $detail['nom_article'];
        $quantite1 = $detail['quantite1'];
        $quantite2 = $detail['quantite3'];
        $unite = $detail['unite'];
        $poids_article = $detail['poids_article'];
        $prix = $detail['prix'];
        $montant = $detail['montant'];

        $stmt = $dbh->prepare('INSERT INTO detail_commande (id_commande, code_article, nom_article, poids_article,quantite1,quantite2,unite,prix,montant) VALUES (:id_commande, :code_article, :nom_article, :poids_article,:quantite1,:quantite2,:unite,:prix,:montant)');
        $stmt->bindParam(':id_commande', $id_commande);
        $stmt->bindParam(':code_article', $code_article);
        $stmt->bindParam(':nom_article', $nom_article);
        $stmt->bindParam(':quantite1', $quantite1);
        $stmt->bindParam(':quantite2', $quantite2);
        $stmt->bindParam(':unite', $unite);
        $stmt->bindParam(':poids_article', $poids_article);
        $stmt->bindParam(':prix', $prix);
        $stmt->bindParam(':montant', $montant);
        $stmt->execute();
    }
    echo json_encode(['message' => 'Commande créée avec succès', 'id_commande' => $id_commande]);
    exit();
}

function readCommande($dbh)
{
    $stmt = $dbh->prepare('SELECT * FROM commande');
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users);
}

function readCommandeByDate($dbh)
{
    $input = json_decode(file_get_contents('php://input'), true);
    $startDate = $input['startDate'] ?? null;
    $endDate = $input['endDate'] ?? null;
    $stmt = $dbh->prepare('SELECT * FROM commande WHERE date_commande BETWEEN :startDate AND :endDate order by date_commande,bc');
    $stmt->bindParam(':startDate', $startDate);
    $stmt->bindParam(':endDate', $endDate);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($users);
}

function readCommandeById($dbh)
{
    $id_commande = $_GET['id_commande'];
    $stmt = $dbh->prepare('SELECT * FROM commande WHERE id_commande = :id_commande');
    $stmt->bindParam(':id_commande', $id_commande);
    $stmt->execute();
    $users = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($users);
}

function readDetailById($dbh){
    $id_commande = $_GET['id_commande'];
    $stmt = $dbh->prepare('SELECT * FROM detail_commande WHERE id_commande = :id_commande');
    $stmt->bindParam(':id_commande', $id_commande);
    $stmt->execute();
    $details_commande = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($details_commande);
}

function deleteCommande($dbh)
{
    $input = json_decode(file_get_contents('php://input'), true);
    $id_commande = $input['id_commande'];
    $date_commande = $input['date_commande'];
    $year = date('Y', strtotime($date_commande));
    $stmt1 = $dbh->prepare('DELETE FROM detail_commande WHERE id_commande = :id_commande');
    $stmt1->bindParam(':id_commande', $id_commande);

    $stmt2 = $dbh->prepare('DELETE FROM commande WHERE id_commande = :id_commande');
    $stmt2->bindParam(':id_commande', $id_commande);

    $stmt3 = $dbh->prepare('SET @order_number = 0; 
    UPDATE commande SET bc = (@order_number := @order_number + 1) WHERE YEAR(date_commande) = :year');
    $stmt3->bindParam(':year', $year, PDO::PARAM_INT);

    $success1 = $stmt1->execute();
    $success2 = $stmt2->execute();
    $success3 = $stmt3->execute();

    if ($success1 && $success2 && $success3) {
        echo json_encode(['message' => 'Commande deleted successfully']);
    } else {
        echo json_encode(['message' => 'Failed to delete Commande']);
    }
}

function updateObservation($dbh)
{
    $input = json_decode(file_get_contents('php://input'), true);
    $id_commande = $input['id_commande'];
    $observation = $input['observation'];

    $stmt = $dbh->prepare('UPDATE commande SET observation = :observation WHERE id_commande = :id_commande');
    $stmt->bindParam(':id_commande', $id_commande);
    $stmt->bindParam(':observation', $observation);

    if ($stmt->execute()) {
        echo json_encode(['message' => 'User updated successfully']);
    } else {
        echo json_encode(['message' => 'Failed to update user']);
    }
}

function updateDetail($dbh)
{
    $input = json_decode(file_get_contents('php://input'), true);

        $id_commande = $input['id_commande'];
        $lieu = $input['lieu'];
        $paiement = $input['paiement'];
        $transporteur = $input['transporteur'];

        $stmt = $dbh->prepare('UPDATE commande SET lieu = :lieu,paiement = :paiement, transporteur = :transporteur WHERE id_commande = :id_commande');
        $stmt->bindParam(':id_commande', $id_commande);
        $stmt->bindParam(':lieu', $lieu);
        $stmt->bindParam(':paiement', $paiement);
        $stmt->bindParam(':transporteur', $transporteur);
        $stmt->execute();

    foreach ($input['detailsCommande'] as $detail) {
        $id_detail = $detail['id_detail'];
        $quantite2 = $detail['quantite3'];

        $stmt = $dbh->prepare('UPDATE detail_commande SET quantite2 = :quantite2 WHERE id_detail = :id_detail');
        $stmt->bindParam(':id_detail', $id_detail);
        $stmt->bindParam(':quantite2', $quantite2);
        $stmt->execute();
    }
    
    echo json_encode(['message' => 'Détail de la commande mis à jour avec succès']);
    exit();
    
}

