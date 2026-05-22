<?php
require('./fpdf/fpdf.php');
function nombreEnLettres($nombre)
{
    $chiffres = array(
        0 => 'zéro',
        1 => 'un',
        2 => 'deux',
        3 => 'trois',
        4 => 'quatre',
        5 => 'cinq',
        6 => 'six',
        7 => 'sept',
        8 => 'huit',
        9 => 'neuf',
        10 => 'dix',
        11 => 'onze',
        12 => 'douze',
        13 => 'treize',
        14 => 'quatorze',
        15 => 'quinze',
        16 => 'seize',
        17 => 'dix sept',
        18 => 'dix huit',
        19 => 'dix neuf',
        20 => 'vingt',
        30 => 'trente',
        40 => 'quarante',
        50 => 'cinquante',
        60 => 'soixante',
        70 => 'soixante dix',
        80 => 'quatre vingts',
        90 => 'quatre vingt dix'
    );

    // Séparation de la partie entière et de la partie décimale
    $parties = explode('.', $nombre);
    $partie_entiere = $parties[0];
    $partie_decimale = isset($parties[1]) ? $parties[1] : null;

    // Fonction pour convertir la partie entière en lettres
    function convertirPartieEntiere($nombre, $chiffres)
    {
        if (!is_numeric($nombre)) {
            return false;
        }

        if (($nombre < 0) || ($nombre > 999999999)) {
            return false;
        }

        $nombre = floor($nombre);

        if ($nombre < 20) {
            return $chiffres[$nombre];
        }

        if ($nombre < 100) {
            if ($nombre % 10 == 0) {
                return $chiffres[$nombre];
            } else {
                if ($chiffres[floor($nombre / 10) * 10] == 'soixante dix' || $chiffres[floor($nombre / 10) * 10] == 'quatre vingt dix') {
                    return $chiffres[floor($nombre / 10) * 10 - 10] . ' ' . $chiffres[$nombre % 10 + 10];
                } else {
                    return $chiffres[floor($nombre / 10) * 10] . ' ' . $chiffres[$nombre % 10];
                }
            }
        }

        if ($nombre < 1000) {
            if ($nombre % 100 == 0) {
                if ($chiffres[floor($nombre / 100)] == 'un') {
                    return ' cent';
                } else {
                    return $chiffres[floor($nombre / 100)] . ' cents';
                }
            } else {
                if ($chiffres[floor($nombre / 100)] == 'un') {
                    return ' cent ' . convertirPartieEntiere($nombre % 100, $chiffres);
                } else {
                    return $chiffres[floor($nombre / 100)] . ' cent ' . convertirPartieEntiere($nombre % 100, $chiffres);
                }
            }
        }

        if ($nombre < 1000000) {
            if ($nombre % 1000 == 0) {
                if (convertirPartieEntiere(floor($nombre / 1000), $chiffres) == 'un') {
                    return ' mille';
                } else {
                    return convertirPartieEntiere(floor($nombre / 1000), $chiffres) . ' mille';
                }
            } else {
                if (convertirPartieEntiere(floor($nombre / 1000), $chiffres) == 'un') {
                    return ' mille ' . convertirPartieEntiere($nombre % 1000, $chiffres);
                } else {
                    return convertirPartieEntiere(floor($nombre / 1000), $chiffres) . ' mille ' . convertirPartieEntiere($nombre % 1000, $chiffres);
                }
            }
        }

        if ($nombre < 1000000000) {
            if (($nombre % 1000000) == 0) {
                return convertirPartieEntiere(floor($nombre / 1000000), $chiffres) . ' million';
            } else {
                if (convertirPartieEntiere(floor($nombre / 1000000), $chiffres) == 'un') {
                    return convertirPartieEntiere(floor($nombre / 1000000), $chiffres) . ' million ' . convertirPartieEntiere($nombre % 1000000, $chiffres);
                } else {
                    return convertirPartieEntiere(floor($nombre / 1000000), $chiffres) . ' millions ' . convertirPartieEntiere($nombre % 1000000, $chiffres);
                }
            }
        }
    }

    // Convertir la partie entière en lettres
    $resultat = convertirPartieEntiere($partie_entiere, $chiffres) . ' Ariary ';

    // Ajouter la partie décimale si elle existe
    if ($partie_decimale > 0) {
        $resultat .= convertirPartieEntiere($partie_decimale, $chiffres);
    }

    return $resultat;
}
function countDecimals($number)
{
    $numberStr = (string)$number;
    $decimalPos = strpos($numberStr, '.');
    if ($decimalPos === false) {
        return 0;
    } else {
        return strlen($numberStr) - $decimalPos - 1;
    }
}


function getLastInvoiceNumber()
{
    $filename = 'numero_facture.txt';
    if (file_exists($filename)) {
        return intval(file_get_contents($filename));
    }
    return 0;
}

function updateInvoiceNumber($newNumber)
{
    $filename = 'numero_facture.txt';
    file_put_contents($filename, $newNumber);
}

// Fonction pour générer une facture
function generateInvoice($invoiceNumber)
{
    $host = 'localhost';
    $db = 'dbgescom';
    $user = 'root';
    $pass = '';
    $maxLine = 19;
    $lineCourante = 0;
    try {
        $dbh = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Could not connect to the database $db :" . $e->getMessage());
    }

    // Récupérer les données des tables `commande` et `details_commande`
    $id_commande = $_GET['id_commande'];
    $stmt = $dbh->prepare('SELECT * FROM commande WHERE id_commande = :id_commande');
    $stmt->bindParam(':id_commande', $id_commande);
    $stmt->execute();
    $commande = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $dbh->prepare('SELECT * FROM detail_commande WHERE id_commande = :id_commande');
    $stmt->bindParam(':id_commande', $id_commande);
    $stmt->execute();
    $details_commande = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Créer le PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->AliasNbPages();
    //Entête
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Rect(7, 7, 70, 70);
    $pdf->Cell(5, 5, '', 0, 0);
    $pdf->Cell(130, 5, 'SOCOBIS S.A', 0, 0);
    $pdf->Cell(54, 5, '', 0, 1);

    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(120, 5, 'S.A au capital de 224 640 000 Ariary', 0, 0);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(79, 5, iconv('UTF-8', 'windows-1252', 'FACTURE PROFORMA N° ') . $invoiceNumber . ' /' . date('y'), 0, 1);

    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(130, 5, 'SAROPODY TANJOMBATO', 0, 0);
    $pdf->Cell(59, 5, '', 0, 1);

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(5, 5, '', 0, 0);
    $pdf->Cell(115, 5, '-ANTANANARIVO-', 0, 0);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(69, 5, 'Date: ' . date('d/m/y'), 0, 1);

    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(189, 5, 'Tel: 85 242 84 - 85 241 69', 0, 1);

    $pdf->Cell(120, 5, 'Mobile: 032 05 242 84 - 033 02 242 84', 0, 0);
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(20, 5, '', 0, 0);
    $pdf->Cell(49, 5, '-CLIENT-', 0, 1);

    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(120, 5, 'E-mail: socobis@malagasy.com', 0, 0);
    $pdf->Cell(69, 5, 'Code : ' . iconv('UTF-8', 'windows-1252', $commande['code_client']), 0, 1);

    $pdf->Cell(120, 5, 'BNI: 00005 00001 01462790100 - 32', 0, 0);
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    $pdf->MultiCell(69, 5, 'Nom : ' . iconv('UTF-8', 'windows-1252', $commande['nom_client']), 0, 'L');
    $pdf->SetXY($x, $y);

    //espace vide sur BNI
    $pdf->Cell(189, 5, '', 0, 1);

    $pdf->Cell(189, 5, 'SGM: 00008 00008 21010073423 - 17', 0, 1);

    $pdf->Cell(189, 5, 'BOA: 00009 07500 10018080006 - 96', 0, 1);

    $pdf->Cell(189, 5, 'BMOI: 00004 00001 01520600125 - 32', 0, 1);

    $pdf->Cell(189, 5, 'MCB: 00006 00001 00000609706 - 44', 0, 1);

    $pdf->Cell(189, 5, 'BAOBAB: 00013 00023 24297757315 - 15', 0, 1);

    $pdf->Ln(10);

    // Afficher les détails de la commande
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(20, 6, 'Codes', 1, 0, 'L');
    $pdf->Cell(45, 6, iconv('UTF-8', 'windows-1252', 'Désignation'), 1, 0, 'L');
    $pdf->Cell(20, 6, iconv('UTF-8', 'windows-1252', 'Quantité'), 1, 0, 'R');
    $pdf->Cell(15, 6, iconv('UTF-8', 'windows-1252', 'Unité'), 1, 0, 'L');
    $pdf->Cell(30, 6, 'Poids total en kg', 1, 0, 'R');
    $pdf->Cell(30, 6, 'PU HT', 1, 0, 'R');
    $pdf->Cell(30, 6, 'PT HT en Ar', 1, 0, 'R');
    $pdf->Ln();

    $pdf->SetFont('Arial', '', 9);
    $sumqte = 0;
    $unite = '';
    foreach ($details_commande as $detail) {
        if ($lineCourante == $maxLine) {
            $pdf->AddPage();
            $lineCourante = 0;
        }
        $pdf->Cell(20, 6, iconv('UTF-8', 'windows-1252', $detail['code_article']), 'LBT', 0, 'L');
        $pdf->Cell(45, 6, iconv('UTF-8', 'windows-1252', $detail['nom_article']), 'LBT', 0, 'L');
        $pdf->Cell(20, 6, iconv('UTF-8', 'windows-1252', $detail['quantite1']), 'LBT', 0, 'R');
        $pdf->Cell(15, 6, $detail['unite'], 'LBT', 0, 'L');
        $pdf->Cell(30, 6, $detail['poids_article'], 'LBT', 0, 'R');
        $pdf->Cell(30, 6, number_format($detail['prix'], countDecimals($detail['prix']), ',', ' '), 'LBT', 0, 'R');
        $pdf->Cell(30, 6, number_format($detail['montant'], countDecimals($detail['montant']), ',', ' '), 'LRBT', 0, 'R');
        $pdf->Ln();
        $sumqte = $sumqte + $detail['quantite1'];
        $unite = $detail['unite'];
        $lineCourante++;
    }
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(20, 6, '', 0, 0);
    $pdf->Cell(56, 6, 'Total colis / Total poids :', 0, 0);
    $pdf->Cell(46, 6, $sumqte, 0, 0);
    $pdf->Cell(68, 6, $commande['poids_total'], 0, 1);

    $pdf->Ln();

    $pdf->SetFont('Arial', '', 9);
    //$pdf->Cell(90, 6, iconv('UTF-8', 'windows-1252','N° facture : ') . iconv('UTF-8', 'windows-1252', $commande['lieu']), 0, 0);
    $pdf->Cell(130, 6, 'PT brut HT', 0, 0, 'R');
    $pdf->Cell(60, 6, number_format($commande['total_ht'], countDecimals($commande['total_ht']), ',', ' ') . ' Ar', 'TLRB', 0, 'R');
    $pdf->Ln();

    /*if ($commande['date_livraison'] != '0000-00-00') {
    $pdf->Cell(90, 6, 'Date de livraison : ' . date('d/m/Y', strtotime($commande['date_livraison'])), 0, 0);
} else {
    $pdf->Cell(90, 6, 'Date de livraison : ', 0, 0);
}*/
    $pdf->Cell(130, 6, 'Transport ' . $commande['frais'] . ' Ar', 0, 0, 'R');
    $pdf->Cell(60, 6, number_format($commande['frais_total'], countDecimals($commande['frais_total']), ',', ' ') . ' Ar', 'LRB', 0, 'R');
    $pdf->Ln();

    $pdf->Cell(90, 6, 'Mode de paiement : ' . iconv('UTF-8', 'windows-1252', $commande['paiement']), 0, 0);
    $pdf->Cell(40, 6, 'Ristourne ' . $commande['remise'] . ' %', 0, 0, 'R');
    $pdf->Cell(60, 6, number_format($commande['remise_total'], countDecimals($commande['remise_total']), ',', ' ') . ' Ar', 'LRB', 0, 'R');
    $pdf->Ln();

    $pdf->Cell(90, 6, '', 0, 0);
    $pdf->Cell(40, 6, 'PT net HT', 0, 0, 'R');
    $pdf->Cell(60, 6, number_format($commande['montant_net_ht'], countDecimals($commande['montant_net_ht']), ',', ' ') . ' Ar', 'LRB', 0, 'R');
    $pdf->Ln();

    $pdf->Cell(90, 6, '', 0, 0);
    $pdf->Cell(40, 6, 'Total Taxe', 0, 0, 'R');
    $pdf->Cell(60, 6, number_format($commande['tva'], countDecimals($commande['tva']), ',', ' ') . ' Ar', 'LRB', 0, 'R');
    $pdf->Ln();

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(90, 6, '', 0, 0);
    $pdf->Cell(40, 6, iconv('UTF-8', 'windows-1252', 'Net à payer'), 0, 0, 'R');
    $pdf->Cell(60, 6, number_format($commande['net_a_payer'], countDecimals($commande['net_a_payer']), ',', ' ') . ' Ar', 'LRB', 0, 'R');
    $pdf->Ln();
    $pdf->Ln();

    $pdf->SetFont('Arial', '', 9);
    $pdf->MultiCell(190, 6, iconv('UTF-8', 'windows-1252', 'La présente facture proforma est arrêtée à la somme de : ') . number_format($commande['net_a_payer'], countDecimals($commande['net_a_payer']), ',', ' ') . ' Ariary', 0, 0);
    $pdf->Cell(7, 6, 'Soit ', 0, 0);
    $pdf->SetFont('Arial', 'BI', 9);
    $pdf->Cell(180, 6, iconv('UTF-8', 'windows-1252', nombreEnLettres($commande['net_a_payer']) . '.'), 0, 1);
    $pdf->Ln();
    $pdf->Ln();
    //Pied de la page
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->Cell(20, 0, '', 0, 0);
    $pdf->Cell(110, 0, '', 0, 0);
    $pdf->Cell(59, 0, 'Le Directeur Commercial', 0, 1);

    return $pdf;
}

if (isset($_GET['action']) && $_GET['action'] == 'imprimer') {
    $invoiceNumber = getLastInvoiceNumber() + 1;
    updateInvoiceNumber($invoiceNumber);
    $pdf = generateInvoice($invoiceNumber);
    $pdf->Output('D', 'facture_proforma_' . $invoiceNumber . '.pdf');
} else {
    $invoiceNumber = getLastInvoiceNumber();
    $pdf = generateInvoice($invoiceNumber);
    $pdf->Output();
}
