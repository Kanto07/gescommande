document.addEventListener('DOMContentLoaded', function () {
    showCommande();
    document.getElementById('commander').innerText = 'Nouvelle';
});

function showCommande() {
    fetch('DAO/requetecommande.php?action=read')
        .then(response => response.json())
        .then(data => {
            $('#tableCommande').DataTable({
                stateSave: true,
                "pagingType": "full_numbers",
                language: {
                    processing: "Traitement en cours...",
                    search: "Rechercher :",
                    lengthMenu: "Afficher _MENU_ &eacute;l&eacute;ments",
                    info: "Affichage de l'&eacute;lement _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
                    infoEmpty: "Affichage de l'&eacute;lement 0 &agrave; 0 sur 0 &eacute;l&eacute;ments",
                    infoFiltered: "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
                    infoPostFix: "",
                    loadingRecords: "Chargement en cours...",
                    zeroRecords: "Aucun &eacute;l&eacute;ment &agrave; afficher",
                    emptyTable: "Aucune donnée disponible dans le tableau",
                    paginate: {
                        first: "Premier",
                        previous: "Pr&eacute;c&eacute;dent",
                        next: "Suivant",
                        last: "Dernier"
                    },
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                dom: 'fltip',
                data: data,
                columns: [
                    { data: 'bc' },
                    {
                        data: 'date_commande',
                        /*render: function (data, type, row) {
                            const date = new Date(data);
                            const day = String(date.getDate()).padStart(2, '0');
                            const month = String(date.getMonth() + 1).padStart(2, '0');
                            const year = String(date.getFullYear());
                            const fullDate = `${day}/${month}/${year}`;
                            return fullDate;
                        },*/
                    },
                    { data: 'code_client' },
                    { data: 'nom_client' },
                    {
                        data: 'net_a_payer',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'observation',
                        render: (data, type, row) => {
                            return data == 1
                                ? `<span class="badge rounded-pill text-bg-success shadow-sm" onclick="IsFactured(${row.id_commande},0)" style="cursor:pointer;">Facturée</span>`
                                : data == 0 ?
                                    `<span class="badge rounded-pill text-bg-danger shadow-sm" onclick="IsFactured(${row.id_commande},1)" style="cursor:pointer;">Non-facturée</span>`
                                    :
                                    `<span class="badge rounded-pill text-bg-warning shadow-sm" onclick="IsFactured(${row.id_commande},2)" style="cursor:pointer;">Annulée</span>`;
                        }
                    },
                    {
                        data: null,
                        render: (data, type, row) => `
                            <div class="iconTable">
                                <select class="form-select form-select-sm facture" onchange="handleFactureAction(${row.id_commande},this)">
                                    <option selected disabled>Fact proforma</option>
                                    <option>Afficher</option>
                                    <option>Imprimer</option>
                                </select>
                                <i data-toggle="tooltip" data-placement="top" title="Annuler" class="iconDelete fa fa-times border px-2 py-1 bg-warning shadow-sm" onclick="showCancelModal(${row.id_commande})"></i>
                                <i data-toggle="tooltip" data-placement="top" title="Modifier" class="iconUpdate fa-solid fa-pen-to-square border px-2 py-1 bg-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addDetail" onclick="editCommande(${row.id_commande})"></i>
                                <i data-toggle="tooltip" data-placement="top" title="Supprimer" class="iconDelete fa-regular fa-trash-can border px-2 py-1 bg-danger shadow-sm" onclick="showDeleteModal('${row.id_commande}','${row.date_commande}')"></i>
                            </div>   
                    `,
                        orderable: false,
                        searchable: false
                    }
                ],
                columnDefs: [
                    { className: 'small', targets: '_all' },
                ],
                //changer par 1 en 2025
                order: [[0, 'asc']]
            });
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des données:', error);
        });
}

function showDeleteModal(id_commande, date_commande) {
    selectedCommandeId = id_commande;
    selectedCommandeDate = date_commande;
    $('#deleteCommandes').modal('show');
}

function showCancelModal(id_commande) {
    selectedCommandeId = id_commande;
    $('#cancelCommandes').modal('show');
}

document.getElementById('confirmDelete').addEventListener('click', function () {
    deleteCommande(selectedCommandeId, selectedCommandeDate);
});

document.getElementById('confirmCancel').addEventListener('click', function () {
    IsFactured(selectedCommandeId, 2);
});

function deleteCommande(id_commande, date_commande) {
    fetch('DAO/requetecommande.php?action=delete', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_commande, date_commande })
    })
        .then(response => response.json())
        .then(result => {
            $('#deleteCommandes').modal('hide');
            $('#tableCommande').DataTable().clear().destroy()
            showCommande();
        })
        .catch(error => {
            console.error('Erreur lors de la suppression de la commande:', error);
        });
}

function showDate() {
    let startDate = document.getElementById('startDate').value;
    let endDate = document.getElementById('endDate').value;
    fetch('DAO/requetecommande.php?action=readDate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ startDate, endDate })
    }).then(response => response.json())
        .then(data => {
            if ($.fn.DataTable.isDataTable('#tableCommande')) {
                $('#tableCommande').DataTable().clear().destroy();
            }
            $('#tableCommande').DataTable({
                stateSave: true,
                "pagingType": "full_numbers",
                language: {
                    processing: "Traitement en cours...",
                    search: "Rechercher :",
                    lengthMenu: "Afficher _MENU_ &eacute;l&eacute;ments",
                    info: "Affichage de l'&eacute;lement _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
                    infoEmpty: "Affichage de l'&eacute;lement 0 &agrave; 0 sur 0 &eacute;l&eacute;ments",
                    infoFiltered: "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
                    infoPostFix: "",
                    loadingRecords: "Chargement en cours...",
                    zeroRecords: "Aucun &eacute;l&eacute;ment &agrave; afficher",
                    emptyTable: "Aucune donnée disponible dans le tableau",
                    paginate: {
                        first: "Premier",
                        previous: "Pr&eacute;c&eacute;dent",
                        next: "Suivant",
                        last: "Dernier"
                    },
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                dom: 'fltip',
                data: data,
                columns: [
                    { data: 'bc' },
                    {
                        data: 'date_commande',
                        /*render: function (data, type, row) {
                            const date = new Date(data);
                            const day = String(date.getDate()).padStart(2, '0');
                            const month = String(date.getMonth() + 1).padStart(2, '0');
                            const year = String(date.getFullYear());
                            const fullDate = `${day}/${month}/${year}`;
                            return fullDate;
                        },*/
                    },
                    { data: 'code_client' },
                    { data: 'nom_client' },
                    {
                        data: 'net_a_payer',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'observation',
                        render: (data, type, row) => {
                            return data == 1
                                ? `<span class="badge rounded-pill text-bg-success shadow-sm" onclick="IsFactured(${row.id_commande},0)" style="cursor:pointer;">Facturée</span>`
                                : data == 0 ?
                                    `<span class="badge rounded-pill text-bg-danger shadow-sm" onclick="IsFactured(${row.id_commande},1)" style="cursor:pointer;">Non-facturée</span>`
                                    :
                                    `<span class="badge rounded-pill text-bg-warning shadow-sm" onclick="IsFactured(${row.id_commande},2)" style="cursor:pointer;">Annulée</span>`;
                        }
                    },
                    {
                        data: null,
                        render: (data, type, row) => `
                            <div class="iconTable">
                                <select class="form-select form-select-sm facture" onchange="handleFactureAction(${row.id_commande},this)">
                                    <option selected disabled>Fact proforma</option>
                                    <option>Afficher</option>
                                    <option>Imprimer</option>
                                </select>
                                <i data-toggle="tooltip" data-placement="top" title="Annuler" class="iconDelete fa fa-times border px-2 py-1 bg-warning shadow-sm" onclick="showCancelModal(${row.id_commande})"></i>
                                <i data-toggle="tooltip" data-placement="top" title="Modifier" class="iconUpdate fa-solid fa-pen-to-square border px-2 py-1 bg-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addDetail" onclick="editCommande(${row.id_commande})"></i>
                                <i data-toggle="tooltip" data-placement="top" title="Supprimer" class="iconDelete fa-regular fa-trash-can border px-2 py-1 bg-danger shadow-sm" onclick="showDeleteModal('${row.id_commande}','${row.date_commande}')"></i>
                            </div>   
                    `,
                        orderable: false,
                        searchable: false
                    }
                ],
                columnDefs: [
                    { className: 'small', targets: '_all' },
                ],
                //changer par 1 en 2025
                order: [[0, 'asc']]
            });
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des données:', error);
        });
}

function IsFactured(id_commande, observation) {
    fetch('DAO/requetecommande.php?action=updateObservation', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_commande, observation })
    }).then(response => response.json())
        .then((data) => {
            console.log(data);
            $('#cancelCommandes').modal('hide');
            //$('#tableCommande').DataTable().clear().destroy();
            //showCommande();
            resetModal();
        });
}
function handleFactureAction(idcommande, select) {
    var selectedValue = select.value;
    if (selectedValue === "Afficher") {
        goToPdf(idcommande);
    } else if (selectedValue === "Imprimer") {
        var modal = new bootstrap.Modal(document.getElementById('printModal'));
        modal.show();
        document.getElementById('confirmPrintBtn').onclick = function () {
            var form = document.createElement('form');
            form.action = 'facture.php';
            form.method = 'get';
            form.target = '_blank';

            var inputAction = document.createElement('input');
            inputAction.type = 'hidden';
            inputAction.name = 'action';
            inputAction.value = 'imprimer';

            var inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'id_commande';
            inputId.value = idcommande;

            form.appendChild(inputAction);
            form.appendChild(inputId);

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
            modal.hide();
        };
    }
}
function goToPdf(id_commande) {
    const url = `facture.php?id_commande=${id_commande}`;
    window.open(url, '_blank');
}

function editCommande(id_commande) {
    const detailsCommande = [];
    document.getElementById('newline').disabled = true;
    document.getElementById('commander').innerText = '';
    document.getElementById('tableDetailcommande').innerHTML = '';
    document.getElementById('tableDetailcommande').innerHTML = `
        <thead>
            <tr class="table-dark align-middle" style="font-size: small;">
                <th class="col-1" style="display:none;">ID</th>
                <th class="col-1">Code</th>
                <th class="col-2">Article</th>
                <th class="d-flex"><span style="width:50%">Quantité</span><span style="width:50%">Unité</span></th>
                <th class="col-2">Quantité à facturer</th>
                <th class="col-1">Poids</th>
                <th class="col-2">PU HT</th>
                <th class="col-2">Prix total</th>
                <th class="col-2">Action</th>
            </tr>
        </thead>
        <tbody>
          
        </tbody>`;
    Promise.all([
        fetch(`DAO/requetecommande.php?action=readCommandeById&id_commande=${id_commande}`),
        fetch(`DAO/requetecommande.php?action=readDetailById&id_commande=${id_commande}`)
    ])
        .then(responses => Promise.all(responses.map(response => response.json())))
        .then(([commande, detail_commande]) => {
            document.getElementById('id_commande').value = commande.id_commande;
            document.getElementById('numBC').innerText = 'n° ' + commande.bc;
            document.getElementById('code_client').value = commande.code_client;
            document.getElementById('nom_client').value = commande.nom_client;
            document.getElementById('nom_client').readOnly = true;
            document.getElementById('type_client').value = commande.type_client;
            document.getElementById('date_commande').value = commande.date_commande;
            document.getElementById('date_commande').readOnly = true;
            document.getElementById('paiement').value = commande.paiement;
            document.getElementById('transporteur').value = commande.transporteur;
            document.getElementById('lieu').value = commande.lieu;
            document.getElementById('date_livraison').value = commande.date_livraison;
            document.getElementById('date_livraison').readOnly = true;
            document.getElementById('poids_total').value = commande.poids_total.toLocaleString('fr');
            document.getElementById('total_ht').value = commande.total_ht.toLocaleString('fr');
            document.getElementById('frais').value = commande.frais;
            document.getElementById('frais').readOnly = true;
            document.getElementById('frais_total').value = commande.frais_total.toLocaleString('fr');
            document.getElementById('remise').value = commande.remise;
            document.getElementById('remise').readOnly = true;
            document.getElementById('remise_total').value = commande.remise_total.toLocaleString('fr');
            document.getElementById('montant_net_ht').value = commande.montant_net_ht.toLocaleString('fr');
            document.getElementById('tva').value = commande.tva.toLocaleString('fr');
            document.getElementById('net_a_payer').value = commande.net_a_payer.toLocaleString('fr');

            const inputs = document.querySelectorAll('.readonlyInputs');
            inputs.forEach(input => {
                input.readonly = true;
            });

            // Ajouter les détails de la commande au tableau
            const tbody = document.getElementById('tableDetailcommande').querySelector('tbody');
            detail_commande.forEach(detail => {
                console.log(detail.unite)
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="col-1" style="display:none;"><input type="text" class="form-control form-control-sm" id="id_detail" value="${detail.id_detail}" readonly></td>
                    <td class="col-1"><input type="text" class="form-control form-control-sm" id="code_article" value="${detail.code_article}" readonly></td>
                    <td class="col-2"><input list="nomListe" class="form-control form-control-sm" id="nom_article" value="${detail.nom_article}" readonly>
                        <datalist id="nomListe">
                        </datalist>
                    </td>
                    <td class="col-2">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-sm" id="quantite1" value="${detail.quantite1}" readonly>
                        <select class="form-select form-select-sm" id="unite">
                            <option value="${detail.unite}" selected> ${detail.unite}</option>
                        </select>
                    </div>
                    </td>
                    <td class="col-2"><input type="text" class="form-control form-control-sm shadow-sm qte2" id="quantite3" value="${detail.quantite2}"></td>
                    <td class="col-1"><input type="text" class="form-control form-control-sm" id="poids_article" value="${detail.poids_article}" readonly></td>
                    <td class="col-2"><input type="text" class="form-control form-control-sm" id="prix" value="${detail.prix.toLocaleString('fr')}" readonly></td>
                    <td class="col-2"><input type="text" class="form-control form-control-sm" id="montant" value="${detail.montant.toLocaleString('fr')}" readonly></td>
                    <td class="col-2">
                      <button style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" class="btn btn-outline-danger btn-sm" onclick="supprimerLigne(this)" disabled>Supprimer</button>
                    </td>
                `;
                tbody.appendChild(tr);
                detailsCommande.push({ id_detail: detail.id_detail, code_article: detail.code_article, nom_article: detail.nom_article, quantite1: detail.quantite1, quantite3: detail.quantite2, unite: detail.unite, poids_article: detail.poids_article, prix: detail.prix, montant: detail.montant });
            });
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des détails de la commande:', error);
        });

}