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
  <link rel="stylesheet" href="css/sidebar.css">
  <link href="css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="css/jquery_datatables.css">
  <link rel="stylesheet" href="css/bouton_datatables.css">
  <title>Gescommande</title>
</head>

<body>
  <div class="sidebar">
    <img src="images/socobis-logo.png" alt="socobis">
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

  <div class="commande_title">Liste des clients</div>

  <div class="content mt-3">
    <div class="d-flex justify-content-end mb-3">
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addClient">Ajouter</button>
    </div>
    <table class="table table-striped table-bordered table-hover shadow-sm table-sm border" id="tableClient">
      <thead>
        <tr class="table-dark align-middle" style="font-size:smaller;">
          <th class="col-1">Numero</th>
          <th class="col-2">Codes</th>
          <th class="col-5">Noms</th>
          <th class="col-2">Types</th>
          <th class="col-2">Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</body>

<!-- Modal Inserer -->
<div class="modal fade" id="addClient" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5"></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form class="row g-3 p-4" id="formClient">
        <input type="text" class="form-control form-control-sm" id="id_client" style="display:none;">
        <div class="col-md-12">
          <label for="exampleFormControlInput1" class="form-label">Code</label>
          <input type="text" class="form-control form-control-sm" id="code_client">
        </div>
        <div class="col-md-12">
          <label for="exampleFormControlInput1" class="form-label">Nom</label>
          <input type="text" class="form-control form-control-sm" id="nom_client">
        </div>
        <div class="col-md-12 mb-3">
          <label for="type_client" class="form-label">Type</label>
          <select class="form-select form-select-sm" id="type_client">
            <option></option>
            <option value="GMS">GMS</option>
            <option value="Grossiste">Grossiste</option>
          </select>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary btn-sm" style="width:100%">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal de Confirmation -->
<div class="modal fade" id="deleteClients" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
<script src="scripts/client.js" crossorigin="anonymous"></script>
<script src="scripts/sidebar.js" crossorigin="anonymous"></script>

</html>