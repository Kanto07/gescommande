document.addEventListener('DOMContentLoaded', function () {
    showClient();
    let id_client = document.getElementById('id_client').value;  
    $('#addClient').on('show.bs.modal', function (e) {
        $(this).find('input').val('');
        if(id_client){
            $(this).find('.modal-title').text("Modification d'un client");
        }else{
            $(this).find('.modal-title').text("Ajout d'un client");
        }
    });
})

function createClient(code_client, nom_client, type_client) {
    fetch('DAO/requeteclient.php?action=create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ code_client, nom_client, type_client })
    }).then(response => response.json())
        .then(() => {
            console.log("ok");
            $('#addClient').modal('hide');
            $('#tableClient').DataTable().clear().destroy();
            showClient();
        });
}
function insertClient() {
    let id_client = document.getElementById('id_client').value;
    let code_client = document.getElementById('code_client').value;
    let nom_client = document.getElementById('nom_client').value;
    let type_client = document.getElementById('type_client').value;
    if (id_client) {
        updateClient(id_client, code_client, nom_client, type_client);
    } else {
        createClient(code_client, nom_client, type_client);
        console.log(code_client, nom_client, type_client)
    }
}
document.getElementById('formClient').addEventListener('submit', function (e) {
    e.preventDefault();
    insertClient();
})

function showClient() {
    fetch('DAO/requeteclient.php?action=read')
        .then(response => response.json())
        .then(data => {
            $('#tableClient').DataTable({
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
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'code_client' },
                    { data: 'nom_client' },
                    { data: 'type_client' },
                    {
                        data: null,
                        render: (data, type, row) => `
                            <div class="iconTable">
                                <i data-toggle="tooltip" data-placement="top" title="Modifier" class="iconUpdate fa-solid fa-pen-to-square border px-2 py-1 bg-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addClient" onclick="editClient('${row.id_client}','${row.code_client}','${row.nom_client}','${row.type_client}')">
                                </i>
                                <i data-toggle="tooltip" data-placement="top" title="Supprimer" class="iconDelete fa-regular fa-trash-can border px-2 py-1 bg-danger shadow-sm" onclick="showDeleteModal(${row.id_client})"></i>
                            </div>  
                    `,
                        orderable: false,
                        searchable: false
                    }
                ],
                columnDefs: [
                    { className: 'small', targets: '_all' }
                ],
            });
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des données:', error);
        });
}
function editClient(id_client, code_client, nom_client, type_client) {
    console.log(id_client, code_client, nom_client, type_client);
    document.getElementById('id_client').value = id_client;
    document.getElementById('code_client').value = code_client;
    document.getElementById('nom_client').value = nom_client;
    document.getElementById('type_client').value = type_client;

}
function updateClient(id_client, code_client, nom_client, type_client) {
    fetch('DAO/requeteclient.php?action=update', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_client, code_client, nom_client, type_client })
    }).then(response => response.json())
        .then(() => {
            console.log("ok");
            $('#addClient').modal('hide');
            $('#tableClient').DataTable().clear().destroy();
            showClient();
        });
}

function showDeleteModal(id_client) {
    selectedClientId = id_client;
    $('#deleteClients').modal('show');
}

document.getElementById('confirmDelete').addEventListener('click', function () {
    deleteClient(selectedClientId);
});

function deleteClient(id_client) {
    fetch('DAO/requeteclient.php?action=delete', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_client })
    }).then(response => response.json())
        .then(() => {
            console.log("ok");
            $('#deleteClients').modal('hide');
            $('#tableClient').DataTable().clear().destroy();
            showClient();
        });
}