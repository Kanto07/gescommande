document.addEventListener('DOMContentLoaded', function () {
    showArticle();
    $('#addArticle').on('show.bs.modal', function (e) {
        $(this).find('input').val('');
    });
})

function createArticle(code_article, nom_article, poids_article, prix_gms, prix_grossiste, prix_sachet) {
    fetch('DAO/requetearticle.php?action=create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ code_article, nom_article, poids_article, prix_gms, prix_grossiste, prix_sachet })
    }).then(response => response.json())
        .then(() => {
            console.log("ok");
            $('#addArticle').modal('hide');
            $('#tableArticle').DataTable().clear().destroy();
            showArticle();
        });
}

function parseNumber(value) {
    if (value) {
        return parseFloat(value.replace(/\s/g, ''));
    } else {
        return 0;
    }
}

function insertArticle() {
    let id_article = document.getElementById('id_article').value;
    let code_article = document.getElementById('code_article').value;
    let nom_article = document.getElementById('nom_article').value;
    let poids_article = document.getElementById('poids_article').value;
    let prix_gms = document.getElementById('prix_gms').value;
    let prix_grossiste = document.getElementById('prix_grossiste').value;
    let prix_sachet = document.getElementById('prix_sachet').value;
    if (id_article) {
        updateArticle(id_article, code_article, nom_article, parseNumber(poids_article), parseNumber(prix_gms), parseNumber(prix_grossiste), parseNumber(prix_sachet));
    } else {
        createArticle(code_article, nom_article, parseNumber(poids_article), parseNumber(prix_gms), parseNumber(prix_grossiste), parseNumber(prix_sachet));
    }
}
document.getElementById('formArticle').addEventListener('submit', function (e) {
    e.preventDefault();
    insertArticle();
})

function showArticle() {
    fetch('DAO/requetearticle.php?action=read')
        .then(response => response.json())
        .then(data => {
            $('#tableArticle').DataTable({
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
                    { data: 'code_article' },
                    { data: 'nom_article' },
                    {
                        data: 'poids_article',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'prix_gms',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'prix_grossiste',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'prix_sachet',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: null,
                        render: (data, type, row) => `
                                <div class="iconTable">
                                    <i data-toggle="tooltip" data-placement="top" title="Modifier" class="iconUpdate fa-solid fa-pen-to-square border px-2 py-1 bg-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addArticle" onclick="editArticle('${row.id_article}','${row.code_article}','${row.nom_article}','${row.poids_article.toLocaleString('fr')}','${row.prix_gms.toLocaleString('fr')}','${row.prix_grossiste.toLocaleString('fr')}','${row.prix_sachet.toLocaleString('fr')}')">
                                    </i>
                                    <i data-toggle="tooltip" data-placement="top" title="Supprimer" class="iconDelete fa-regular fa-trash-can border px-2 py-1 bg-danger shadow-sm" onclick="showDeleteModal(${row.id_article})"></i>
                                </div>  
                    `,
                        orderable: false,
                        searchable: false
                    }
                ],
                columnDefs: [
                    { className: 'small', targets: '_all' },
                    { width: '200px', targets: -1 },
                ],
            });
        })
        .catch(error => {
            console.error('Erreur lors de la récupération des données:', error);
        });
}
function editArticle(id_article, code_article, nom_article, poids_article, prix_gms, prix_grossiste, prix_sachet) {
    console.log(id_article, code_article, nom_article, poids_article, prix_gms, prix_grossiste);
    document.getElementById('id_article').value = id_article;
    document.getElementById('code_article').value = code_article;
    document.getElementById('nom_article').value = nom_article;
    document.getElementById('poids_article').value = poids_article;
    document.getElementById('prix_gms').value = prix_gms;
    document.getElementById('prix_grossiste').value = prix_grossiste;
    document.getElementById('prix_sachet').value = prix_sachet;

}
function updateArticle(id_article, code_article, nom_article, poids_article, prix_gms, prix_grossiste, prix_sachet) {
    fetch('DAO/requetearticle.php?action=update', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_article, code_article, nom_article, poids_article, prix_gms, prix_grossiste, prix_sachet })
    }).then(response => response.json())
        .then(() => {
            console.log("ok");
            $('#addArticle').modal('hide');
            $('#tableArticle').DataTable().clear().destroy();
            showArticle();
        });
}

function showDeleteModal(id_article) {
    selectedArticleId = id_article;
    $('#deleteArticles').modal('show');
}

document.getElementById('confirmDelete').addEventListener('click', function () {
    deleteArticle(selectedArticleId);
});

function deleteArticle(id_article) {
    fetch('DAO/requetearticle.php?action=delete', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id_article })
    }).then(response => response.json())
        .then(() => {
            console.log("ok");
            $('#deleteArticles').modal('hide');
            $('#tableArticle').DataTable().clear().destroy();
            showArticle();
        });
}