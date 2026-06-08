window.onload = function() {
    let stocks = document.getElementsByClassName("stock");
    if (stocks.length > 0) {
        let noms = document.querySelectorAll("tbody td:first-child h4");
        for (let i = 0; i < stocks.length; i++) {
            localStorage.setItem(noms[i].textContent.trim(), parseInt(stocks[i].textContent));
        }
    }

    // pharmacie.html → affiche les médicaments ajoutés par le pharmacien
    let arr = document.querySelector(".arr");
    if (arr) {
        let liste = JSON.parse(localStorage.getItem("listeProduits")) || [];
        liste.forEach(produit => {
            let nouvelleDiv = document.createElement("div");
            nouvelleDiv.style.textAlign = "center";
            nouvelleDiv.innerHTML = `
                <img class="im" src="medicine1.png">
                <p class="h">${produit[0]}</p>
                <div class="cll">
                    <button class="ss" onclick="plus('${produit[0]}')">+</button>
                    <h2 class="dd">0</h2>
                    <button class="ss" onclick="moin('${produit[0]}')">-</button>
                    <h2 style="color: #242945">Prix ${produit[3]} DT</h2>
                </div>
                <div class="cll">
                    <h3 style="color: #242945" class="affichage">en stock</h3>
                    <button class="ss">Ajouter au panier</button>
                </div>
            `;
            arr.appendChild(nouvelleDiv);
        });
         // ✅ Vide la liste après affichage
        localStorage.removeItem("listeProduits");
    }
    
};

function supprimer(bouton) {
    let ligne = bouton.closest("tr");
    let nom = ligne.querySelector("td h4").textContent.trim();
    localStorage.removeItem(nom);
    ligne.remove();
}

function modifier(bouton) {
    let ligne = bouton.closest("tr");
    let cellules = ligne.querySelectorAll("td h4");

    let input = document.querySelectorAll(".form-control");
    input[0].value = cellules[0].textContent;
    input[1].value = cellules[1].textContent;
    input[2].value = cellules[2].textContent;
    input[3].value = cellules[3].textContent.replace(" DT", "");
    input[4].value = cellules[4].textContent.replace(" DT", "");
    input[5].value = cellules[6].textContent;
    input[6].value = cellules[7].textContent;

    ligne.remove();
}
function ajouter() {
    let input = document.querySelectorAll(".form-control");
    let medicament  = input[0].value.trim();
    let categorie   = input[1].value.trim();
    let stock       = input[2].value.trim();
    let prixvente   = input[3].value.trim();
    let prixcout    = input[4].value.trim();
    let fournisseur = input[5].value.trim();
    let date        = input[6].value.trim();

    if (!medicament || !categorie || !stock || !prixvente || !prixcout || !fournisseur || !date) {
        alert("Veuillez remplir tous les champs !");
        return;
    }

    // ✅ Envoyer vers PHP via fetch
    let formData = new FormData();
    formData.append("med", medicament);
    formData.append("categorie", categorie);
    formData.append("stock", stock);
    formData.append("prix_vente", prixvente);
    formData.append("prix_cout", prixcout);
    formData.append("fournisseur", fournisseur);
    formData.append("date", date);

    fetch("medicament.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(response => {

        if (response === "existe") {
            alert("❌ Ce médicament existe déjà dans la base !");

        } else if (response === "succes") {
            alert("✅ Médicament ajouté avec succès !");

            // Ajouter la ligne dans le tableau HTML
            let marge = Math.round(((prixvente - prixcout) / prixvente) * 100) + "%";
            let tbody = document.querySelector("tbody");
            let nouvelleLigne = document.createElement("tr");
            nouvelleLigne.innerHTML = `
                <td><h4>${medicament}</h4></td>
                <td><h4>${categorie}</h4></td>
                <td><h4 class="stock">${stock}</h4></td>
                <td><h4>${prixvente} DT</h4></td>
                <td><h4>${prixcout} DT</h4></td>
                <td><h4>${marge}</h4></td>
                <td><h4>${fournisseur}</h4></td>
                <td><h4>${date}</h4></td>
                <td style="text-align: center;">
                    <button class="sm" onclick="modifier(this)"><img src="modifier.png" class="icon1"></button>
                    <button class="sp" onclick="supprimer(this)"><img src="delete.png" class="icon1"></button>
                </td>
            `;
            tbody.appendChild(nouvelleLigne);

            // Vider les champs
            input.forEach(i => i.value = "");

        } else {
            alert("Erreur : " + response);
        }
    })
    .catch(err => alert("Erreur réseau : " + err));
}