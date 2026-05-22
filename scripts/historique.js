function historiqueRalclient() {
    let debut_ralclient = document.getElementById('debut_ralclient').value;
    let fin_ralclient = document.getElementById('fin_ralclient').value;
    let type2 = document.getElementById('type2').value;
    fetch('DAO/requetehistorique.php?action=ralClient', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ debut_ralclient, fin_ralclient, type2 })
    }).then(response => response.json())
        .then(data => {
            if ($.fn.DataTable.isDataTable('#tableHistoriqueRalclient')) {
                $('#tableHistoriqueRalclient').DataTable().clear().destroy();
            }
            $('#tableHistoriqueRalclient').DataTable({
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
                dom: 'Bftip',
                buttons: [{
                    extend: 'excel',
                    text: 'Export excel',
                    exportOptions: {
                        format: {
                            body: function (data) {
                                return data.toString().replace(/\s/g, '');
                            }
                        }
                    }
                }],
                data: data,
                columns: [
                    { data: 'code_article' },
                    { data: 'nom_article' },
                    { data: 'unite' },
                    {
                        data: 'quantite1',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'montant1',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'difference',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'montant',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                ],
                columnDefs: [
                    { className: 'small', targets: '_all' }
                ],
                drawCallback: function () {
                    updateFooterClient($('#tableHistoriqueRalclient').DataTable());
                }
            });

            // Calcul des sommes par unité
            function updateFooterClient(table) {
                if (!table) return;
                var dataTable = table.rows({ search: 'applied' }).data().toArray();
                var totalsByUnit = {};

                dataTable.forEach(row => {
                    let unit = row.unite;
                    if (!totalsByUnit[unit]) {
                        totalsByUnit[unit] = {
                            difference: 0,
                            montant: 0,
                            quantite1: 0,
                            montant1: 0
                        };
                    }
                    totalsByUnit[unit].difference += parseFloat(row.difference);
                    totalsByUnit[unit].montant += parseFloat(row.montant);
                    totalsByUnit[unit].quantite1 += parseFloat(row.quantite1);
                    totalsByUnit[unit].montant1 += parseFloat(row.montant1);
                });

                // Formatage des totaux pour chaque unité
                var footerHtml = '<table style="width:100%"><thead><tr><th style="border:1px solid black">TOTAL</th><th style="border:1px solid black">Quantité commandée</th><th style="border:1px solid black">Valeur commande</th><th style="border:1px solid black">RAL</th><th style="border:1px solid black">Valeur RAL</th></tr></thead><tbody>';
                for (var unit in totalsByUnit) {
                    let totalQuantite1 = totalsByUnit[unit].quantite1.toLocaleString('fr');
                    let totalMontant1 = totalsByUnit[unit].montant1.toLocaleString('fr');
                    let totalDifference = totalsByUnit[unit].difference.toLocaleString('fr');
                    let totalMontant = totalsByUnit[unit].montant.toLocaleString('fr');
                    footerHtml += `<tr style="border:1px solid black"><td style="border:1px solid black">${unit.toUpperCase()}</td><td style="border:1px solid black">${totalQuantite1}</td><td style="border:1px solid black">${totalMontant1}</td><td style="border:1px solid black">${totalDifference}</td><td style="border:1px solid black">${totalMontant}</td></tr>`;
                }
                footerHtml += '</tbody></table>';
                $('#footerRalclient').html(footerHtml);
            }
        })
        .catch(error => console.error('Error fetching data:', error));
}

function historiqueRalArticle() {
    let debut_ralarticle = document.getElementById('debut_ralarticle').value;
    let fin_ralarticle = document.getElementById('fin_ralarticle').value;
    let type3 = document.getElementById('type3').value;

    fetch('DAO/requetehistorique.php?action=ralArticle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ debut_ralarticle, fin_ralarticle, type3 })
    }).then(response => response.json())
        .then(data => {
            if ($.fn.DataTable.isDataTable('#tableHistoriqueRalArticle')) {
                $('#tableHistoriqueRalArticle').DataTable().clear().destroy();
            }
            $('#tableHistoriqueRalArticle').DataTable({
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
                dom: 'Bftip',
                buttons: [{
                    extend: 'excel',
                    text: 'Export excel',
                    exportOptions: {
                        format: {
                            body: function (data) {
                                return data.toString().replace(/\s/g, '');
                            }
                        }
                    }
                }],
                data: data,
                columns: [
                    { data: 'code_client' },
                    { data: 'nom_client' },
                    { data: 'nom_article' },
                    { data: 'unite' },
                    {
                        data: 'quantite1',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'montant1',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'difference',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                    {
                        data: 'montant',
                        render: function (data, type, row) {
                            return parseFloat(data).toLocaleString('fr');
                        },
                        className: 'dt-body-right small',
                    },
                ],
                columnDefs: [
                    { className: 'small', targets: '_all' }
                ],
                drawCallback: function () {
                    updateFooterArticle($('#tableHistoriqueRalArticle').DataTable());
                }
            });

            function updateFooterArticle(table) {
                if (!table) return;
                var dataTable = table.rows({ search: 'applied' }).data().toArray();
                var totalsByUnit = {};
                dataTable.forEach(row => {
                    let unit = row.unite;
                    if (!totalsByUnit[unit]) {
                        totalsByUnit[unit] = {
                            difference: 0,
                            montant: 0,
                            quantite1: 0,
                            montant1: 0
                        };
                    }
                    totalsByUnit[unit].difference += parseFloat(row.difference);
                    totalsByUnit[unit].montant += parseFloat(row.montant);
                    totalsByUnit[unit].quantite1 += parseFloat(row.quantite1);
                    totalsByUnit[unit].montant1 += parseFloat(row.montant1);
                });

                // Formatage des totaux pour chaque unité
                var footerHtml = '<table style="width:100%"><thead><tr><th style="border:1px solid black">TOTAL</th><th style="border:1px solid black">Quantité commandée</th><th style="border:1px solid black">Valeur commande</th><th style="border:1px solid black">RAL</th><th style="border:1px solid black">Valeur RAL</th></tr></thead><tbody>';
                for (var unit in totalsByUnit) {
                    let totalQuantite1 = totalsByUnit[unit].quantite1.toLocaleString('fr');
                    let totalMontant1 = totalsByUnit[unit].montant1.toLocaleString('fr');
                    let totalDifference = totalsByUnit[unit].difference.toLocaleString('fr');
                    let totalMontant = totalsByUnit[unit].montant.toLocaleString('fr');
                    footerHtml += `<tr style="border:1px solid black"><td style="border:1px solid black">${unit.toUpperCase()}</td><td style="border:1px solid black">${totalQuantite1}</td><td style="border:1px solid black">${totalMontant1}</td><td style="border:1px solid black">${totalDifference}</td><td style="border:1px solid black">${totalMontant}</td></tr>`;
                }
                footerHtml += '</tbody></table>';
                $('#footerRalArticle').html(footerHtml);
            }

        })
        .catch(error => console.error('Error fetching data:', error));
}

