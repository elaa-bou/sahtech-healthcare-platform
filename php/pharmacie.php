<?php //include("medicament.php");
include_once("gestion_panier.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();

}?>

<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacie en ligne</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link rel="icon" href="../uploads/icon_projet.jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            font-weight: 600;
            background-color: rgb(233, 243, 243);
        }
    </style>

</head>

<body>
    <!-- APPEL a la page header -->
    <?php include("header.php"); ?>
    <nav>
        <a href="pharmacie.php">Tous</a>
        <a href="pharmacie.php?categorie=Complément">Vitamines</a>
        <a href="pharmacie.php?categorie=Anti-inflammatoire">Anti-inflammatoires</a>
        <a href="pharmacie.php?categorie=Antibiotique">Antibiotiques</a>
        <a href="pharmacie.php?categorie=Antalgique">Antalgiques</a>
        <span></span>
    </nav>
    <div class="arr">
        <?php
        // filtrer par categorie

        $categorie = isset($_GET['categorie']) ? $_GET['categorie'] : "";
        $result = filtrerMedicaments($conn, $categorie);

        //elaa
        //Défini ici pour être disponible partout
        $id_patient = ($nom && $prenom) ? getpatientId($nom, $prenom) : null;


        $nom = $_SESSION["nom"] ?? null;
        $prenom = $_SESSION["prenom"] ?? null;

            function quantite_deja($id_patient, $id_p){
                global $conn;
                $req2 = $conn->prepare("SELECT quantite FROM panier 
                                        WHERE id_patient = ? AND id_medicament = ?");
                $req2->bind_param("ii", $id_patient, $id_p);
                $req2->execute();
                $res2 = $req2->get_result();
                $deja= ($res2->num_rows > 0) ? $res2->fetch_assoc()["quantite"] : 0;
                return $deja;
                }
  
            function messageStock($qte, $stock, $deja) {
                if ($stock <= 0) {
                    return "<span style='color:red;'>Stock épuisé</span>";
                }
                $total = $deja + $qte;
                if ($total > $stock) {
                    return "<span style='color:red;'>Stock insuffisant </span>";
                }
                return "<span style='color:green;'>En stock </span>";
            }


            $id_p = null;
            $qte_p =null;
        

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $id_p = $_POST["id_p"];
                    $qte_p = $_POST["qte_p"];
                     // Récupérer le stock du médicament
                    $req = $conn->prepare("SELECT stock_med, nom_med FROM table_medicament WHERE id=?");
                    $req->bind_param("i", $id_p);
                    $req->execute();
                    $res = $req->get_result();
                    $med = $res->fetch_assoc();
                    $stock = $med["stock_med"];

            if (isset($_POST["ajouter_panier"])) {
                if (!$nom || !$prenom) {
                    echo "<script>alert('Veuillez vous connecter')</script>";
                } else {
                    
                    // Récupérer la quantité déjà dans le panier pour ce médicament

                    $deja=quantite_deja($id_patient,$id_p);
                    $total=$deja+$qte_p;
                    if ($qte_p <= 0) {
                        echo "<script>alert('Quantité invalide')</script>";
                        
                    } elseif ($total > $stock) { //  ajout
                        echo "<script>alert('Stock épuise')</script>";
                    } else {
                        addArticlePanier($qte_p, $id_p, $id_patient);
                        header("Location: pharmacie.php");
                        exit();
                    }
                }
            }
        }
        //fin
        ?>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div style="text-align: center;">
                <!--modifier ici affichage image de la base-->
                <img class="im" src="../uploads/<?php echo htmlspecialchars($row['image_med']); ?>">
                <p class="h"><?php echo $row["nom_med"]; ?></p>
                <div class="cll">
                    <form method="POST">
                        <input type="hidden" name="id_p" value="<?php echo $row["id"]; ?>">
                        <!-- + button: increment the input -->
                        <button type="button" class="ss" onclick="this.nextElementSibling.value=Math.max(0,+this.nextElementSibling.value+1)">+</button>
                        <!-- quantity input: visible and submitted -->
                        <input type="number" class="dd" name="qte_p" value="0" min="0" readonly style="width:40px;text-align:center;border:none;background:transparent;font-size:1.2em;font-weight:bold;">
                        <!-- - button: decrement the input -->
                        <button type="button" class="ss" onclick="this.previousElementSibling.value=Math.max(0,+this.previousElementSibling.value-1)">-</button>
                        <h2 style="color: #242945">Prix <?php echo $row["prix_vente_med"]; ?> DT</h2>
                        <div class="cll">
                            <h3 style="color: #242945" class="affichage"><?php if ($id_p == $row["id"]) {
                                                                                    $deja=quantite_deja($id_patient,$id_p);
                                                                                
                                                                                    echo messageStock($qte_p, $row["stock_med"],$deja);
                                                                                }
                                                                                elseif( $row["stock_med"]<=0){
                                                                                    echo"<h2 style='color:red;'>Stock épuisé</h2>";}
                                                                                else{
                                                                                        echo "<span style='color:green;'>En stock</span>";
                                                                                    }?></h3>
                           <button type="submit" name="ajouter_panier" class="ss">Ajouter au panier</button>
                        </div>
                    </form>
                </div>
                
            </div>
        <?php } ?>
    </div>
    <!-- APPEL a la page footer -->
    <?php include("footer.php"); ?>
    <script src="../javascript/javas.js"></script>
</body>

</html>
<!-- les classes:arr h im cll ss dd  -->