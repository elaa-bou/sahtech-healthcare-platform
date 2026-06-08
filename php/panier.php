<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("db.php");
include_once("insertion.php");
include_once("gestion_panier.php");

$nom = $_SESSION["nom"] ?? null;
$prenom = $_SESSION["prenom"] ?? null;
$nom_medicament = $_SESSION["nom_medicament"] ?? null;
$quantite = $_SESSION["quantite"] ?? null;

//en cliquant sur submit un message sera afficher dans la page pharmacie et la commande sera inserer dans la table panier et si le patient accede au page panier tout ses article serant afficher
function afficherCommande($id_patient)
{

    $liste = getCommandeByPatientId($id_patient); ?>
    <?php foreach ($liste as $c): ?>
        <div class="cart-card">
            <div class="image_medicament">
                <img width=32px class="med_im" src="../uploads/medicament.png">
            </div>
            <div class="info">
                <h3><?php echo $c->nom_medicament; ?></h3>
                <p>Prix unitaire : <?php echo $c->prix_unitaire; ?> TND</p>
            </div>

            <div class="quantity">
                <span><?php echo $c->quantite; ?></span>
            </div>

            <div class="price"><?php echo $c->pris_total; ?> TND</div>
            <form method="POST">
                <input type="hidden" name="id_commande" value="<?php echo $c->id; ?>">
                <button class="Supprimer" name="supprimer">&#10005;</button>
            </form>
        </div>


    <?php endforeach; ?>

<?php
}
$id_patient = getpatientId($nom, $prenom);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["supprimer"])) {
        $id_commande = $_POST["id_commande"];
        supprimerCommande($id_commande);
        header("Location: panier.php"); // recharge propre
        exit();
    }

  if (isset($_POST["commander"])) {
    $commandes = getCommandeByPatientId($id_patient);
    foreach ($commandes as $c) {
        $id_medicament=getIdMedicament($c->nom_medicament);
        mettreAJourStock($id_medicament, $c->quantite);
        supprimerCommande($c->id);
    }
    viderPanier($id_patient);
    header("Location: panier.php");
    exit();
}}


if (!$id_patient) {
    header("Location: pharmacie.php?error=login_required");
    exit();
} ?>


<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/panier.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link rel="icon" href="../uploads/icon_projet.jpeg">
    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            font-weight: 600;
            background-color: rgb(233, 243, 243);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body {
            animation: fadeUp .8s ease both;
        }
    </style>
</head>

<body>

    <!-- APPEL a la page header -->
    <?php include("header.php"); ?>

    <div class="suivie">
        <h1>🛒 Mon Panier</h1>
        <p>Vérifiez vos produits avant de finaliser votre commande</p>
        <div class="steps">
            <div class="step done">
                <div class="step-num">&#10003;</div>
                <div class="step-label">Panier</div>
            </div>
            <div class="step-line"></div>
            <div class="step active">
                <div class="step-num">2</div>
                <div class="step-label">Livraison</div>
            </div>
            <div class="step-line"></div>
            <div class="step future">
                <div class="step-num">3</div>
                <div class="step-label">Paiement</div>
            </div>
            <div class="step-line"></div>
            <div class="step future">
                <div class="step-num">4</div>
                <div class="step-label">Confirmation</div>
            </div>
        </div>
    </div>

    <section class="page_e">
        <div class="panier_contenu">
            <?php afficherCommande($id_patient); ?>

        </div>


        <div class="recap">
            <h2>Récapitulatif</h2>
            <div class="line">
                <span>Sous-total</span>
                <span id="totalprix">----</span>
            </div>
            <div class="line">
                <span>Frais de livraison</span>
                <span>8 TND</span>
            </div>
            <div class="line">
                <span>Remise promo</span>
                <span>&mdash;</span>
            </div>
            <div style=" font-size: 19px;
                     font-weight: 800; 
                     margin-bottom: 20px;
                     display:flex;
                     justify-content: space-between;">
                <span>Total</span>
                <span style="color:rgb(42, 191, 191);" id="totall">--- TND</span>
            </div>
            <div class="text_bar">
                <input placeholder="Code promo" id="pro">
                <button onclick="promo(this)">Appliquer</button>
            </div>
            <div class="confirmer">
                <form method="POST">
                    <button type="submit" name="commander">Commander maintenant</button>
                </form>
            </div>
            <div class="secure-note">
                🔒 Paiement 100 % sécurisé
            </div>
            <div class="delivery-info">
                🚚 Livraison estimée : 24&ndash;48h après validation
            </div>
        </div>


    </section>



    </div>



    <!-- APPEL a la page footer -->
    <?php include("footer.php"); ?>
    <script src="../javascript/pharmaciepanier.js"></script>
</body>