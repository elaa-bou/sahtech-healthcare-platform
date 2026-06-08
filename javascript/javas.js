//ce code javascript gere page pharmacien et page pharmacie
window.onload = function() {
    let stocks = document.getElementsByClassName("stock");
    //seulement page pharmacien possede class "stock" 
    // donc c'est une verification si on est dans page pharmacie(stocks.length==0) ou pharmacien(stocks.length > 0)
    
    if (stocks.length > 0) {
        // pharmacien.html → sauvegarde avec le nom comme clé
        let noms = document.querySelectorAll("tbody td:first-child h4");
        for (let i = 0; i < stocks.length; i++) {
            let nom = noms[i].textContent.trim();
            localStorage.setItem(nom, parseInt(stocks[i].textContent));
            //nom du médicament , stock de ce médicament d'apres tableau
        }
    }
}

//filtrage des médicaments(categories)
function categorie(c){
    let tous = document.querySelectorAll(".arr > div");

    tous.forEach(d => d.style.display = "block");

    if (c == 1) { 
        tous[0].style.display = "none"; 
        tous[3].style.display = "none"; 
        tous[4].style.display = "none"; 
    } else if (c == 2) { 
        tous[0].style.display = "none";
        tous[1].style.display = "none";
        tous[2].style.display = "none";
        tous[4].style.display = "none";
    } else if (c == 3) { 
        tous[0].style.display = "none";
        tous[1].style.display = "none";
        tous[2].style.display = "none";
        tous[3].style.display = "none";
        tous[4].style.display = "none";
    } else if (c == 4) { 
        tous[1].style.display = "none";
        tous[2].style.display = "none";
        tous[3].style.display = "none";
        tous[4].style.display = "none";
    }
}


//partie pharmacie en ligne
//boutton + pour augmenter quantité à acheter
function plus(t){
    let pp = document.getElementsByClassName("dd")[t];
    //on prend le nom du medicament de ce div(il faut nom du medicament dans pharmacie soit identique à celui dans le tableau)
    let nom = document.getElementsByClassName("h")[t].textContent.trim();
    
    let n = parseInt(pp.textContent);
    //stpckk=stock de ce medicament d'apres les donnés du tableau deja sauvgarder d aprer localstorage
    let stockk = parseInt(localStorage.getItem(nom));

    if (isNaN(stockk)){
        document.getElementsByClassName("affichage")[t].innerHTML = "Stock non disponible";
        return;
    }
    //on peut toujours augmeter +1 la quantité à acheter tant que ne depasse stockk
    if (n <= stockk){
        n = n + 1;
        pp.textContent  = n;
        document.getElementsByClassName("affichage")[t].innerHTML = "en stock";
    } else {
        //si on depasee stockk(stock limite) on change "en Stock">>"Stock épuisé!"
        n= n+1;
        let s=document.getElementsByClassName("affichage")[t];
        s.innerHTML = "Stock épuisé!";
      

    }
}

//boutton - pour reduire quantité à acheter
function moin(m){
    let pp = document.getElementsByClassName("dd")[m];
    let n = parseInt(pp.textContent);
    if (n > 0){
        // pas de quantité negative 
        n = n - 1;
        pp.textContent = n;
        document.getElementsByClassName("affichage")[m].innerHTML = "en stock";
    }
    if(n < stockk){
     let s=document.getElementsByClassName("affichage")[t];
     s.innerHTML = "en stock";
     
    }
}

//fin partie pharmacie en ligne

    function verifierStock(bouton) {
            const produit = bouton.closest('[data-stock]');
            const stock = parseInt(produit.getAttribute('data-stock'));
            const qte = parseInt(produit.querySelector('input[name="qte"]').value);
            const message = produit.querySelector('.affichage');

            if (qte > stock) {
                message.innerHTML = "<span style='color:red;'>Stock épuisé</span>";
            } else {
                message.innerHTML = "<span style='color:green;'>En stock ✓</span>";
            }
};