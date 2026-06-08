//comportement du button refuser

const boutonsRefuser = document.querySelectorAll(".btn-refuser-e");

boutonsRefuser.forEach(btn => {
    btn.addEventListener("click", function (e) {

        const index = this.getAttribute("data-index");

        // supprimer du tableau
        demandes.splice(index, 1);

        // mettre a jour localStorage
        localStorage.setItem("demandes", JSON.stringify(demandes));

        // supprimer visuellement
        this.closest(".demande_card").remove();

        //  mettre à jour compteur
        compteur_update();
    });
});