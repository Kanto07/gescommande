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
  <link rel="stylesheet" href="css/sidebar.css">
  <link rel="stylesheet" href="css/clientArticle.css">
  <link href="css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="css/jquery_datatables.css">
  <link rel="stylesheet" href="css/bouton_datatables.css">
  <title>Gescommande</title>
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

  <div class="commande_title">Liste des articles</div>

  <div class="content mt-3">
    <div class="d-flex justify-content-end mb-3">
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addArticle">Ajouter</button>
    </div>
    <table class="table table-striped table-bordered table-hover shadow-sm table-sm border" id="tableArticle">
      <thead>
        <tr class="table-dark align-middle" style="font-size:smaller;">
          <th class="col-1">Numero</th>
          <th class="col-1">Codes</th>
          <th class="col-2">Désignation</th>
          <th class="col-1">Poids</th>
          <th class="col-2">PU GMS en carton</th>
          <th class="col-2">PU Grossiste en carton</th>
          <th class="col-2">PU en sachet</th>
          <th class="col-1">Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</body>

<!-- Modal Inserer -->
<div class="modal fade" id="addArticle" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="titreModal">Ajout d'un article</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="row g-3 p-4" id="formArticle">
        <input type="text" class="form-control form-control-sm" id="id_article" style="display:none;">
        <div class="col-md-12">
          <label for="exampleFormControlInput1" class="form-label">Code</label>
          <input type="text" class="form-control form-control-sm" id="code_article">
        </div>
        <div class="col-md-12">
          <label for="exampleFormControlInput1" class="form-label">Nom</label>
          <input type="text" class="form-control form-control-sm" id="nom_article">
        </div>
        <div class="col-md-6">
          <label for="exampleFormControlInput1" class="form-label">Poids</label>
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" id="poids_article" placeholder="0">
            <span class="input-group-text">Kg</span>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <label for="exampleFormControlInput1" class="form-label">PU en sachet</label>
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" id="prix_sachet" placeholder="0.00">
            <span class="input-group-text">Ar</span>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <label for="exampleFormControlInput1" class="form-label">PU GMS en carton</label>
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" id="prix_gms" placeholder="0.00">
            <span class="input-group-text">Ar</span>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <label for="exampleFormControlInput1" class="form-label">PU Grossiste en carton</label>
          <div class="input-group input-group-sm">
            <input type="text" class="form-control" id="prix_grossiste" placeholder="0.00">
            <span class="input-group-text">Ar</span>
          </div>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary btn-sm" style="width:100%">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal de Confirmation -->
<div class="modal fade" id="deleteArticles" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Êtes-vous sûr de vouloir supprimer?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm" id="confirmDelete">Confirmer</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
      </div>
    </div>
  </div>
</div>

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
<script src="scripts/article.js" crossorigin="anonymous"></script>
<script src="scripts/sidebar.js" crossorigin="anonymous"></script>

</html>