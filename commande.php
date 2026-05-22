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
  <link rel="stylesheet" href="css/detailcommande.css">
  <link rel="stylesheet" href="css/sidebar.css">
  <link href="css/bootstrap.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/jquery_datatables.css">
  <link rel="stylesheet" href="css/bouton_datatables.css">
  <title>Commande</title>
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

  <div class="commande_title">Liste des commandes</div>

  <div class="content">
    <div class="row g-3 mt-1 px-2 py-3 rounded border shadow-sm">
      <div class="col-md-3 mt-0">
        <label for="inputEmail4" class="form-label">Date début</label>
        <input type="date" class="form-control form-control-sm" id="startDate">
      </div>
      <div class="col-md-3 mt-0">
        <label for="inputPassword4" class="form-label">Date fin</label>
        <input type="date" class="form-control form-control-sm" id="endDate">
      </div>
      <div class="col-md-3 mt-0 d-flex align-items-end">
        <button type="button" class="btn btn-secondary btn-sm" onclick="showDate()">Afficher</button>
      </div>
      <div class="col-md-3 mt-0 d-flex justify-content-end align-items-end">
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDetail">Ajouter</button>
      </div>
    </div>

    <table class="table table-striped table-bordered table-hover shadow-sm table-sm border" id="tableCommande">
      <thead>
        <tr class="table-dark align-middle" style="font-size:smaller;">
          <th class="col-0.5">BC</th>
          <th class="col-1.5">Date de commande</th>
          <th class="col-1">Codes</th>
          <th class="col-4">Noms</th>
          <th class="col-1.5">Net à payer</th>
          <th class="col-1">Etat</th>
          <th class="col-2.5">Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</body>

<!-- Modal de detail_commande  style="background-color: #FF9D1C; color:white" -->
<div class="modal fade" id="addDetail" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #FF9D1C; color:white">
        <h1 class="modal-title fs-6" id="staticBackdropLabel"><span id="commander"></span> commande <span id="numBC"></span></h1>
        <button type="button" class="btn-close" style="color:white" data-bs-dismiss="modal" aria-label="Close" onclick="resetModal()"></button>
      </div>
      <div class="modal-body">
        <div class="content-detail">
          <form class="row g-3 mt-2 px-2 py-3 border rounded shadow-sm">
            <div class="col-md-2 mt-0">
              <input type="text" class="form-control form-control-sm" id="id_commande" style="display: none;" readonly>
              <label for="inputEmail4" class="form-label">Code client</label>
              <input type="text" class="form-control form-control-sm" id="code_client" readonly>
            </div>
            <div class="col-md-4 mt-0">
              <label for="inputPassword4" class="form-label">Nom du client</label>
              <input id="nom_client" list="nomList" class="readonlyInputs form-control form-control-sm" placeholder="Selectionner un client">
              <datalist id="nomList">
              </datalist>
            </div>
            <div class="col-md-3 mt-0">
              <label for="inputAddress" class="form-label">Type</label>
              <input type="text" class="form-control form-control-sm" id="type_client" readonly>
            </div>
            <div class="col-md-3 mt-0">
              <label for="inputAddress" class="form-label">Date de commande</label>
              <input type="date" class="readonlyInputs form-control form-control-sm" id="date_commande">
            </div>
            <div class="col-md-2 mt-1">
              <label for="inputState" class="form-label">Mode de paiement</label>
              <select id="paiement" class="readonlyInputs form-select form-select-sm">
                <option></option>
                <option>Chèque</option>
                <option>Espèce</option>
                <option>Traite</option>
                <option>Virement</option>
              </select>
            </div>
            <div class="col-md-4 mt-1">
              <label for="inputCity" class="form-label">Transporteur / Lieu de livraison</label>
              <input type="text" class="readonlyInputs form-control form-control-sm" id="transporteur">
            </div>
            <div class="col-md-3 mt-1">
              <label for="inputCity" class="form-label">Numéro facture</label>
              <input type="text" class="readonlyInputs form-control form-control-sm" id="lieu">
            </div>
            <div class="col-md-3 mt-1">
              <label for="inputAddress" class="form-label">Date de livraison</label>
              <input type="date" class="readonlyInputs form-control form-control-sm" id="date_livraison">
            </div>
          </form>

          <div class="content-detail-commande mt-3 rounded">
            <div class="dtlcommande_title">
              <p>Articles</p>
              <button id="newline" type="button" class="btn btn-success btn-sm" onclick="ajouterLigne()"><i class="fa-solid fa-plus"></i><span style="margin-left: 7px;">Nouvelle ligne</span></button>
            </div>
            <datalist id="nomListe">
            </datalist>
            <table class="table table-striped table-bordered table-hover shadow-sm table-sm" id="tableDetailcommande">
              <thead>
                <tr class="table-dark align-middle" style="font-size: small;">
                  <th class="col-2" style="display:none;">ID</th>
                  <th class="col-2">Codes</th>
                  <th class="col-2">Articles</th>
                  <th class="d-flex"><span style="width:50%">Quantité</span><span style="width:50%">Unité</span></th>
                  <th class="col-1 dt-body-right" style="display:none;">Quantité à facturer</th>
                  <th class="col-2 dt-body-right">Poids</th>
                  <th class="col-2 dt-body-right">PU HT</th>
                  <th class="col-2 dt-body-right">Prix total</th>
                  <th class="col-2">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="col-2" style="display:none;"><input type="text" class="form-control form-control-sm" id="id_detail" readonly></td>
                  <td class="col-2"><input type="text" class="form-control form-control-sm" id="code_article" readonly></td>
                  <td class="col-2"><input id="nom_article" list="nomListe" class="form-control form-control-sm" placeholder="Selectionner un article">
                  </td>
                  <td class="col-2">
                    <div class="input-group">
                      <input type="text" class="form-control form-control-sm dt-body-right" id="quantite1" placeholder="Entrer la qté">
                      <select class="form-select form-select-sm" id="unite">
                        <option selected></option>
                        <option value="carton">carton</option>
                        <option value="sachet">sachet</option>
                      </select>
                    </div>
                  </td>
                  <td class="col-1" style="display:none;"><input type="text" class="form-control form-control-sm" id="quantite3" placeholder="Entrer la QAF"></td>
                  <td class="col-2"><input type="text" class="form-control form-control-sm dt-body-right" id="poids_article" placeholder="0.00" readonly></td>
                  <td class="col-2"><input type="text" class="form-control form-control-sm dt-body-right" id="prix" placeholder="0.00" readonly></td>
                  <td class="col-2"><input type="text" class="form-control form-control-sm dt-body-right" id="montant" placeholder="0.00" readonly></td>
                  <td class="col-2">
                    <button style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" class="btn btn-outline-danger btn-sm" onclick="supprimerLigne(this)">Supprimer</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="prixcommande">
            <div class="prix1 shadow-sm">
              <div class="col-md-3 mt-0 w-100">
                <label for="inputEmail4" class="form-label">Poids total</label>
                <div class="input-group input-group-sm">
                  <span class="input-group-text">Kg</span>
                  <input type="text" class="form-control form-control-sm" id="poids_total" placeholder="0.00" readonly>
                </div>
              </div>
              <div class="col-md-3 mt-0 w-100">
                <label for="inputEmail4" class="form-label">Montant brut HT</label>
                <div class="input-group input-group-sm">
                  <span class="input-group-text">Ar</span>
                  <input type="text" class="form-control form-control-sm" id="total_ht" placeholder="0.00" readonly>
                </div>
              </div>
            </div>
            <div class="prix2 shadow-sm">
              <div class="col-md-3 mt-0 w-100">
                <label for="inputEmail4" class="form-label">Frais de Transport</label>
                <div class="input-group input-group-sm">
                  <span class="input-group-text">Ar</span>
                  <input type="text" class="readonlyInputs form-control form-control-sm" id="frais" placeholder="0">
                  <input type="text" class="form-control form-control-sm" id="frais_total" placeholder="0.00" readonly>
                </div>
              </div>
              <div class="col-md-3 mt-0 w-100">
                <label for="inputEmail4" class="form-label">Ristourne</label>
                <div class="readonlyInputs input-group input-group-sm">
                  <span class="input-group-text">%</span>
                  <input type="text" class="form-control form-control-sm" id="remise" placeholder="0">
                  <span class="input-group-text">Ar</span>
                  <input type="text" class="form-control form-control-sm" id="remise_total" placeholder="0.00" readonly>
                </div>
              </div>
            </div>
            <div class="prix3 shadow-sm">
              <div class="col-md-12 mt-0 w-100">
                <label for="inputEmail4" class="form-label">Montant net HT</label>
                <div class="input-group input-group-sm">
                  <span class="input-group-text">Ar</span>
                  <input type="text" class="form-control form-control-sm" id="montant_net_ht" placeholder="0.00" readonly>
                </div>
              </div>
              <div class="col-md-3 mt-0 w-100">
                <label for="inputEmail4" class="form-label">TVA (20%)</label>
                <div class="input-group input-group-sm">
                  <span class="input-group-text">Ar</span>
                  <input type="text" class="form-control form-control-sm" id="tva" placeholder="0.00" readonly>
                </div>
              </div>
              <div class="col-md-3 mt-0 w-100">
                <label for="inputEmail4" class="form-label" style="font-weight:bold">Net à payer</label>
                <div class="input-group input-group-sm">
                  <span class="input-group-text" style="font-weight:bold">Ar</span>
                  <input type="text" class="form-control form-control-sm" style="font-weight:bold" id="net_a_payer" placeholder="0.00" readonly>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer shadow-sm">
        <button type="button" class="btn btn-primary btn-sm" id="enregistrerBtn">Enregistrer</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" onclick="resetModal()">Annuler</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de Confirmation -->
<div class="modal fade" id="confirmationDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmation</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Êtes-vous sûr de vouloir enregistrer ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm" onclick="creerCommande()">Confirmer</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de Confirmation -->
<div class="modal fade" id="deleteCommandes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Êtes-vous sûr de vouloir supprimer cette commande ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm" id="confirmDelete">Confirmer</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de Confirmation -->
<div class="modal fade" id="cancelCommandes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Confirmation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Êtes-vous sûr de vouloir annuler cette commande ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm" id="confirmCancel">Confirmer</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
      </div>
    </div>
  </div>
</div>

<!-- Modale de confirmation pour l'impression -->
<div class="modal fade" id="printModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmModalLabel">Confirmation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Voulez-vous vraiment télécharger puis imprimer la facture ?
      </div>
      <div class="modal-footer">
        <button type="button" id="confirmPrintBtn" class="btn btn-primary btn-sm">Télécharger</button>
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
<script src="scripts/commande.js" crossorigin="anonymous"></script>
<script src="scripts/detailcommande.js" crossorigin="anonymous"></script>
<script src="scripts/sidebar.js" crossorigin="anonymous"></script>
<script>
  document.getElementById('enregistrerBtn').addEventListener('click', function() {
    var myModal = new bootstrap.Modal(document.getElementById('confirmationDetail'));
    myModal.show();
  });
</script>

</html>