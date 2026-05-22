document.addEventListener('DOMContentLoaded', function () {
    showClient();
    attachArticleEvents();
    $('#addDetail').on('show.bs.modal', function (e) {
        $(this).find('input').not('[type="date"]').val('');
    });
    document.getElementById('date_commande').value = formatDateTime(currentDateTime);

});

function resetModal() {
    window.location.href = window.location.href;
}

function formatDateTime(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}
let currentDateTime = new Date();

function viderInputs() {
    var inputs = document.querySelectorAll('#tableDetailcommande tbody input');
    var selects = document.querySelectorAll('#tableDetailcommande tbody select');
    inputs.forEach(function (input) {
        input.value = '';
    });
    selects.forEach(function (select) {
        select.selectedIndex = 0;
    });
}

function showClient() {
    fetch('DAO/requeteclient.php?action=read')
        .then(response => response.json())
        .then(data => {
            let nomList = document.getElementById('nomList');
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.nom_client;
                option.label = item.code_client;
                option.setAttribute('data-code', item.code_client);
                option.setAttribute('data-type', item.type_client);
                nomList.appendChild(option);
            });
            document.getElementById('nom_client').addEventListener('change', function () {
                viderInputs();
                let nom_client = this.value;
                let selectedOption = Array.from(nomList.options).find(option => option.value === nom_client);
                if (selectedOption) {
                    let code_client = selectedOption.getAttribute('data-code');
                    let type_client = selectedOption.getAttribute('data-type');
                    document.getElementById('code_client').value = code_client;
                    document.getElementById('type_client').value = type_client;
                    document.getElementById('nom_article').readOnly = false;
                    showArticle(type_client);
                    selectedArticle=[];
                    console.log(selectedArticle)
                } else {
                    selectedArticle=[];
                    console.log(selectedArticle)
                    document.getElementById('code_client').value = '';
                    document.getElementById('type_client').value = '';
                    document.getElementById('nom_article').readOnly = true;
                }
            });
        })
        .catch(error => console.error('Error fetching data:', error));
}

function showArticle(type_client) {
    fetch('DAO/requetearticle.php?action=read')
        .then(response => response.json())
        .then(data => {
            let nomListe = document.getElementById('nomListe');
            nomListe.innerHTML = '';
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.nom_article;
                option.label = item.code_article;
                option.setAttribute('data-code', item.code_article);
                option.setAttribute('data-poids', item.poids_article);
                option.setAttribute('data-prixsachet', item.prix_sachet);
                if (type_client === "GMS") {
                    option.setAttribute('data-prix', item.prix_gms);
                } else {
                    option.setAttribute('data-prix', item.prix_grossiste);
                }
                nomListe.appendChild(option);
            });
        })
        .catch(error => console.error('Error fetching data:', error));
}

function ajouterLigne() {
    const newRow = `
                    <tr>
                        <td class="col-2" style="display:none;"><input type="text" class="form-control form-control-sm" id="id_detail"></td>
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
                        <td class="col-1" style="display:none;"><input type="text" class="form-control form-control-sm dt-body-right" id="quantite3" placeholder="Entrer la QAF"></td>
                        <td class="col-2"><input type="text" class="form-control form-control-sm dt-body-right" placeholder="0.00" id="poids_article"></td>
                        <td class="col-2"><input type="text" class="form-control form-control-sm dt-body-right" placeholder="0.00" id="prix"></td>
                        <td class="col-2"><input type="text" class="form-control form-control-sm dt-body-right" placeholder="0.00" id="montant"></td>
                        <td class="col-2">
                            <button  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" 
                            class="btn btn-outline-danger btn-sm" onclick="supprimerLigne(this)">Supprimer</button>
                        </td>
                    </tr>
    `;
    document.querySelector('#tableDetailcommande tbody').insertAdjacentHTML('beforeend', newRow);
    attachArticleEvents();
}
//afficher code,prix article sur la 2e ligne
function attachArticleEvents() {
    document.querySelectorAll('#nom_article').forEach(function (element) {
        element.removeEventListener('input', handleArticleInput);
        element.addEventListener('input', handleArticleInput);
    });
    document.querySelectorAll('#quantite1').forEach(function (element) {
        element.removeEventListener('input', handleQuantiteInput);
        element.addEventListener('input', handleQuantiteInput);
    });
    document.querySelectorAll('#unite').forEach(function (element) {
        element.removeEventListener('change', handleUniteChange);
        element.addEventListener('change', handleUniteChange);
    });
    document.getElementById('frais').addEventListener('input', calculFraisEtRemise);
    document.getElementById('remise').addEventListener('input', calculFraisEtRemise);
}
let selectedArticle = [];
function handleArticleInput(event) {
    let nom_article = event.target.value;
    let selectedOption = Array.from(document.getElementById('nomListe').options).find(option => option.value === nom_article);
    let row = event.target.closest('tr');
    if (selectedOption) {
        if (!selectedArticle.includes(selectedOption.value)) {
            let code_article = selectedOption.getAttribute('data-code');
            let poids_article = selectedOption.getAttribute('data-poids');
            let prix = selectedOption.getAttribute('data-prix');
            let prix_sachet = selectedOption.getAttribute('data-prixsachet');
            row.querySelector('#code_article').value = code_article;
            row.querySelector('#poids_article').value = poids_article;
            row.querySelector('#prix').value = '';
            row.querySelector('#prix').setAttribute('data-prixsachet', prix_sachet);
            row.querySelector('#prix').setAttribute('data-prix', prix);
            selectedArticle.push(nom_article);
            console.log(selectedArticle)
        } else {
            row.querySelector('#nom_article').value = '';
        }
    } else {
        selectedArticle = [];
        document.querySelectorAll('#nom_article').forEach(function (element) {
            if (element.value != "") {
                selectedArticle.push(element.value)
            }
        });
        console.log(selectedArticle)
       // row.querySelector('#nom_article').value = '';
        row.querySelector('#code_article').value = '';
        row.querySelector('#code_article').value = '';
        row.querySelector('#poids_article').value = '';
        row.querySelector('#prix').value = '';
        row.querySelector('#montant').value = '';
        row.querySelector('#prix').removeAttribute('data-prixsachet');
        row.querySelector('#prix').removeAttribute('data-prix');
    }
    calculDifferentPrix();
}

function handleQuantiteInput(event) {
    let row = event.target.closest('tr');
    calculerPoids(row);
    calculerMontant(row);
    calculDifferentPrix();
}

function handleUniteChange(event) {
    let unite = event.target.value;
    let row = event.target.closest('tr');
    let prixElement = row.querySelector('#prix');
    let prix_sachet = parseFloat(prixElement.getAttribute('data-prixsachet'));
    let prix = parseFloat(prixElement.getAttribute('data-prix'));

    if (unite === 'carton') {
        prixElement.value = prix.toLocaleString('fr');
    } else if (unite === 'sachet') {
        prixElement.value = prix_sachet.toLocaleString('fr');
    } else {
        prixElement.value = '';
    }
    calculerPoids(row);
    calculerMontant(row);
    calculDifferentPrix();
}

function parseNumber(value) {
    return parseFloat(value.replace(/\s/g, '').replace(',', '.'));
}

function calculerPoids(row) {
    let nom_article = row.querySelector('#nom_article').value;
    let selectedOption = Array.from(document.getElementById('nomListe').options).find(option => option.value === nom_article);
    if (selectedOption) {
        let sumPoids = 0;
        let poids_article = parseFloat(selectedOption.getAttribute('data-poids'));
        let quantite = parseFloat(row.querySelector('#quantite1').value) || 0;
        sumPoids = quantite * poids_article;
        row.querySelector('#poids_article').value = Math.round(sumPoids * 100) / 100;
    }
}

function calculerMontant(row) {
    let quantite = parseNumber(row.querySelector('#quantite1').value) || 0;
    let prix = parseNumber(row.querySelector('#prix').value) || 0;
    let montant = quantite * prix;
    row.querySelector('#montant').value = montant.toLocaleString('fr');
}

function calculDifferentPrix() {
    let totalPoids = 0;
    let total_ht = 0;
    document.querySelectorAll('#poids_article').forEach(function (element) {
        let poids = parseNumber(element.value) || 0;
        totalPoids += poids;
    });
    document.querySelectorAll('#montant').forEach(function (element) {
        let totalht = parseNumber(element.value) || 0;
        total_ht += totalht;
    });
    document.getElementById('poids_total').value = totalPoids.toLocaleString('fr');
    document.getElementById('total_ht').value = total_ht.toLocaleString('fr');
    calculFraisEtRemise();
}

function calculFraisEtRemise() {
    let frais = parseNumber(document.getElementById('frais').value) || 0;
    let poids_total = parseNumber(document.getElementById('poids_total').value) || 0;
    let frais_total = frais * poids_total;
    document.getElementById('frais_total').value = frais_total.toLocaleString('fr');

    let total_ht = parseNumber(document.getElementById('total_ht').value) || 0;
    let remise = parseNumber(document.getElementById('remise').value) || 0;
    let remise_total = (total_ht * remise) / 100;
    document.getElementById('remise_total').value = remise_total.toLocaleString('fr');

    let montant_ht = total_ht - frais_total - remise_total;
    document.getElementById('montant_net_ht').value = montant_ht.toLocaleString('fr');

    let tva = (montant_ht * 20) / 100;
    document.getElementById('tva').value = tva.toLocaleString('fr');

    let net_a_payer = montant_ht + tva;
    document.getElementById('net_a_payer').value = net_a_payer.toLocaleString('fr');
}

function supprimerLigne(btn) {
    const row = btn.closest('tr');
    const nomArticle = row.querySelector('#nom_article').value;
    const tab = selectedArticle.filter(item => item !== nomArticle);
    selectedArticle = tab;
    row.remove();
    attachArticleEvents();
    calculDifferentPrix();
}

// enregistrer dans BD les commandes
async function creerCommande() {
    const detailsCommande = [];
    document.querySelectorAll('#tableDetailcommande tbody tr').forEach(row => {
        const id_detail = row.querySelector('#id_detail') ? row.querySelector('#id_detail').value : null;
        const code_article = row.querySelector('#code_article').value;
        const nom_article = row.querySelector('#nom_article').value;
        const quantite1 = row.querySelector('#quantite1').value;
        const quantite3 = row.querySelector('#quantite3').value;
        const unite = row.querySelector('#unite').value;
        const poids_article = row.querySelector('#poids_article').value;
        const prix = parseNumber(row.querySelector('#prix').value);
        const montant = parseNumber(row.querySelector('#montant').value);
        detailsCommande.push({ id_detail: id_detail, code_article: code_article, nom_article: nom_article, quantite1: quantite1, quantite3: quantite3, unite: unite, poids_article: poids_article, prix: prix, montant: montant });
    });
    //console.log(detailsCommande);
    let id_commande = document.getElementById('id_commande').value;
    let code_client = document.getElementById('code_client').value;
    let nom_client = document.getElementById('nom_client').value;
    let type_client = document.getElementById('type_client').value;
    let date_commande = document.getElementById('date_commande').value;
    let paiement = document.getElementById('paiement').value;
    let transporteur = document.getElementById('transporteur').value;
    let lieu = document.getElementById('lieu').value;
    let date_livraison = document.getElementById('date_livraison').value;
    let poids_total = parseNumber(document.getElementById('poids_total').value);
    let total_ht = parseNumber(document.getElementById('total_ht').value);
    let frais = document.getElementById('frais').value;
    let frais_total = parseNumber(document.getElementById('frais_total').value);
    let remise = document.getElementById('remise').value;
    let remise_total = parseNumber(document.getElementById('remise_total').value);
    let montant_net_ht = parseNumber(document.getElementById('montant_net_ht').value);
    let tva = parseNumber(document.getElementById('tva').value);
    let net_a_payer = parseNumber(document.getElementById('net_a_payer').value);
    let observation = '';

    if (!id_commande) {
        try {
            const response = await fetch('DAO/requetecommande.php?action=create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ code_client: code_client, nom_client: nom_client, type_client: type_client, date_commande: date_commande, paiement: paiement, transporteur: transporteur, lieu: lieu, date_livraison: date_livraison, poids_total: poids_total, total_ht: total_ht, frais: frais, frais_total: frais_total, remise: remise, remise_total: remise_total, montant_net_ht: montant_net_ht, tva: tva, net_a_payer: net_a_payer, observation: observation, detailsCommande: detailsCommande })
            });

            if (!response.ok) {
                throw new Error('Erreur lors de la création de la commande');
            }
            $('#addDetail').modal('hide');
            $('#confirmationDetail').modal('hide');
            $('#tableCommande').DataTable().clear().destroy();
            showCommande();
            resetModal();
            const responseData = await response.json();
            console.log(responseData.message);
        } catch (error) {
            console.error('Erreur:', error.message);
        }
    } else {
        try {
            const response = await fetch('DAO/requetecommande.php?action=updateDetail', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id_commande: id_commande, paiement: paiement, transporteur: transporteur, lieu: lieu, detailsCommande: detailsCommande })

            });
            console.log(lieu)
            if (!response.ok) {
                throw new Error('Erreur lors de la mise à jour du détail de la commande');
            }
            $('#addDetail').modal('hide');
            $('#confirmationDetail').modal('hide');
            $('#tableCommande').DataTable().clear().destroy();
            showCommande();
        } catch (error) {
            console.error('Erreur:', error.message);
        }
    }

}