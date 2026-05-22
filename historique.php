<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <base target="_top">
    <link rel="icon" type="image/x-icon" href="images/socobis_icon.ico">
    <link rel="stylesheet" href="fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="css/clientArticle.css">
    <link rel="stylesheet" href="css/historique.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link href="css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="css/jquery_datatables.css">
    <link rel="stylesheet" href="css/bouton_datatables.css">
    <title>Historique</title>
</head>

<body>
    <div class="sidebar">
        <img src="images/socobis-logo.png" alt="">
        <div class="title">Gescommande</div>
        <hr>
        <div class="links" id="mySidebar">
            <a class="active" href="client.php"><i class="fa-solid fa-user"></i><span style="margin-left: 10px;">Client</span></a>
            <a href="article.php"><i class="fa-solid fa-kaaba"></i><span style="margin-left: 10px;">Article</span></a>
            <a href="commande.php"><i class="fa-solid fa-coins"></i><span style="margin-left: 10px;">Commande</span></a>
            <a href="historique.php"><i class="fa-regular fa-rectangle-list"></i><span style="margin-left: 10px;">Historique</span></a>
        </div>
        <a class="logout" href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i><span style="margin-left: 10px;">Se deconnecter</span></a>
    </div>

    <div class="commande_title">Historique des commandes</div>

    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-ralclient-tab" data-bs-toggle="tab" data-bs-target="#nav-ralclient" type="button">RAL/Article</button>
            <button class="nav-link" id="nav-ralarticle-tab" data-bs-toggle="tab" data-bs-target="#nav-ralarticle" type="button">RAL/Client</button>
        </div>
    </nav>

    <div class="tab-content" id="nav-tabContent">
        <!--RAL/Client-->
        <div class="tab-pane fade show active" id="nav-ralclient" role="tabpanel" aria-labelledby="nav-ralclient-tab" tabindex="0">
            <div class="row g-3 mt-2 px-2 py-3 rounded">
                <div class="col-md-2 mt-0">
                    <label for="inputEmail4" class="form-label">Date début</label>
                    <input type="date" class="form-control form-control-sm" id="debut_ralclient">
                </div>
                <div class="col-md-2 mt-0">
                    <label for="inputPassword4" class="form-label">Date fin</label>
                    <input type="date" class="form-control form-control-sm" id="fin_ralclient">
                </div>
                <div class="col-md-2 mt-0">
                    <label for="inputPassword4" class="form-label">Type client</label>
                    <select class="form-select form-select-sm" id="type2">
                        <option selected></option>
                        <option value="Grossiste">Grossiste</option>
                        <option value="GMS">GMS</option>
                    </select>
                </div>
                <div class="col-md-2 mt-0 d-flex align-items-end">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="historiqueRalclient()">Afficher</button>
                </div>
            </div>
            <table class="table table-striped table-bordered table-hover shadow-sm table-sm border" id="tableHistoriqueRalclient">
                <thead>
                    <tr class="table-dark align-middle">
                        <th class="col-1">Codes</th>
                        <th class="col-2">Désignation</th>
                        <th class="col-1">Unité</th>
                        <th class="col-3">Quantité commandée</th>
                        <th class="col-2">Valeur commande</th>
                        <th class="col-1">RAL</th>
                        <th class="col-2">Valeur RAL</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <th></th>
                    <th></th>
                    <th id="footerRalclient" colspan="5"></th>
                </tfoot>
            </table>
        </div>

        <!--RAL/Article-->
        <div class="tab-pane fade" id="nav-ralarticle" role="tabpanel" aria-labelledby="nav-ralarticle-tab" tabindex="0">
            <div class="row g-3 mt-2 px-2 py-3 rounded">
                <div class="col-md-2 mt-0">
                    <label for="inputEmail4" class="form-label">Date début</label>
                    <input type="date" class="form-control form-control-sm" id="debut_ralarticle">
                </div>
                <div class="col-md-2 mt-0">
                    <label for="inputPassword4" class="form-label">Date fin</label>
                    <input type="date" class="form-control form-control-sm" id="fin_ralarticle">
                </div>
                <div class="col-md-2 mt-0">
                    <label for="inputPassword4" class="form-label">Type client</label>
                    <select class="form-select form-select-sm" id="type3">
                        <option selected></option>
                        <option value="Grossiste">Grossiste</option>
                        <option value="GMS">GMS</option>
                    </select>
                </div>
                <div class="col-md-3 mt-0 d-flex align-items-end">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="historiqueRalArticle()">Afficher</button>
                </div>
            </div>
            <table class="table table-striped table-bordered table-hover shadow-sm table-sm border" id="tableHistoriqueRalArticle">
                <thead>
                    <tr class="table-dark align-middle">
                        <th class="col-1">Codes</th>
                        <th class="col-3">Noms</th>
                        <th class="col-2">Désignation</th>
                        <th class="col-1">Unité</th>
                        <th class="col-1">Quantité commandée</th>
                        <th class="col-2">Valeur commande</th>
                        <th class="col-1">RAL</th>
                        <th class="col-2">Valeur RAL</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th id="footerRalArticle" colspan="5"></th>
                </tfoot>
            </table>
        </div>

    </div>
</body>

<script src="scripts/bootstrap.js" crossorigin="anonymous"></script>
<script src="scripts/jquery.js" crossorigin="anonymous"></script>
<script src="scripts/jquery_datatables.js" crossorigin="anonymous"></script>
<script src="scripts/bouton_datatables.js" crossorigin="anonymous"></script>
<script src="scripts/boutons_html.js" crossorigin="anonymous"></script>
<script src="scripts/bouton_print.js" crossorigin="anonymous"></script>
<script src="scripts/bouton_pdfmake.js" crossorigin="anonymous"></script>
<script src="scripts/vfs_font.js" crossorigin="anonymous"></script>
<script src="scripts/bouton_datatables.js" crossorigin="anonymous"></script>
<script src="scripts/jszip.js" crossorigin="anonymous"></script>
<script src="scripts/sommeTables.js" crossorigin="anonymous"></script>
<script src="scripts/historique.js" crossorigin="anonymous"></script>
<script src="scripts/sidebar.js" crossorigin="anonymous"></script>

</html>