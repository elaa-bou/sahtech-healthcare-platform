//ce code javascript gere page panier et page pharmacie

//bouton supprimer dans la page panier
function supprimer(bouton) {
    let divv = bouton.closest(".cart-card");
    let nom = divv.querySelector(".info h3").textContent.trim();
    let panier = JSON.parse(localStorage.getItem("panier") || "[]");
    panier = panier.filter(p => p.nom !== nom);
    localStorage.setItem("panier", JSON.stringify(panier));
    divv.remove();
}

//boutton commander maintenant dans la page panier
function commander(){
    alert("Votre commande est confirmée!Vous recevrez un Email avec les détails necessaires!");
    return;
}


    //seulement page panier possede class "info" 
    // donc c'est une verification si on est dans page pharmacie(check.length==0) ou panier(check.length > 0)  
let check = document.getElementsByClassName("info");
if (check.length > 0) {
    //on est dans page panier!!
    //recuperer les informations des medicaments ajoutés au panier via localstorage voir au dessous "panier", "produit" sont bien expliquer
    let listpanier = JSON.parse(localStorage.getItem("panier") || "[]");
    // pour chaque "produit" dans listpanier on cree dynamiquement un element div avec meme design qui contient les propres informations de chaque "produit"
    listpanier.forEach(produit => {
        const nouvelleDiv = document.createElement("div");      
        nouvelleDiv.className = "cart-card";
            nouvelleDiv.innerHTML = `
    <div class="image_medicament">
        <img width="32px" class="med_im" src="${produit.image}">
    </div>

    <div class="info">
        <h3>${produit.nom}</h3>
        <p>Prix unitaire : ${produit.prix} DT</p>
    </div>

    <div class="quantity">
        <span>${produit.quantite}</span>
    </div>

    <div class="price">${(produit.prix * produit.quantite).toFixed(2)} TND</div>

    <button class="Supprimer" onclick="supprimer(this)">&#10005;</button>

`;
            document.querySelector(".panier_contenu").appendChild(nouvelleDiv);
            //afficher cet element dans ".panier_contenu"
    });

    //partie .recap où on calcule automatiquement sous-total / total / promo
    //prliste contient les prix des medicaments deja ajoutés au panier
    let prliste=document.getElementsByClassName("price");
    let total=0;
    for  (let i = 0; i < prliste.length; i++){
        //total c'est la somme des prix des medicaments deja ajoutés au panier(on prend deux entiers apres la vergule)
        total+=parseFloat(( prliste[i].textContent).replace("TND", "").trim());

    }
    //affichage du sous-total
    let tt=document.getElementById("totalprix");
    tt.innerHTML=total+" TND";
    //affichage du total
    let t=document.getElementById("totall");
    let tot=total+8;
    t.innerHTML=tot+" TND";
    // si le patient applique code promo "sahtechfidele" il y aura reduction de 10% sur sous-total
    function promo(bouton){
        let promoo=document.getElementById("pro").value.trim();
        if(promoo=="sahtechfidele"){
         let totalReduit = (total * 90) / 100;
        tt.innerHTML = totalReduit.toFixed(2) + " TND";
        t.innerHTML = (totalReduit + 8).toFixed(2) + " TND";
    } else{
        //code promo incorrecte
        alert("Promo Invalide!");
        return;
    }
    }
    
}
else{
//on est dans la page pharmacie!!
window.ajouterAuPanier = function(index){
    //on ne peut pas ajouter au panier une quantité de medicament qui depasse stock limite
     if (document.querySelectorAll(".affichage")[index].textContent == "Stock épuisé!") {
        alert("Hors Stock!");
        return;
    }
    //on ne peut pas ajouter au panier zero comme quantité de medicament
    const qte= parseInt(document.querySelectorAll(".dd")[index].textContent);
    if(qte==0){alert("VEuillez vous selectionner une quantité?");
        return;
    }
    //sinon si tout va bien on extract les information de ce medicament 
    const nom=document.querySelectorAll(".h")[index].textContent.trim();
    const prixTexte= document.querySelectorAll(".cll h2[style]")[index].textContent;
    const prix=parseFloat(prixTexte.replace("Prix ", "").replace(" DT", ""))
    const image = document.querySelectorAll(".im")[index].src.split("/").pop();

    const panier = JSON.parse(localStorage.getItem("panier") || "[]");
    //si le medicament existe deja dans panier et fait ajouter au panier la quantiter augmente(quantite precedente+ nouvelle quantite)
    const existant = panier.find(i => i.nom === nom);
    if (existant) {
        existant.quantite += qte;
    }
    else {
        //si ce medicament n existe pas dans panier
        //on creer un nouveau objet "produit" qui possede ses propres informations(nom, prix, image, quantite)
        let produit={ nom, prix, image, quantite: qte };
        //on ajoute au "panier" ce nouveau produit ,on n 'ecrase pas  
        panier.push(produit);
    }
    localStorage.setItem("panier", JSON.stringify(panier));
     //A la fin, la case quantité dans pharmacie reprend valeur 0
    document.querySelectorAll(".dd")[index].textContent = "0";
}}