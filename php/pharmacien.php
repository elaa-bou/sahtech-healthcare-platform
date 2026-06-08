<?php 
include("medicament.php");
include("suppression.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace_Pharmacien</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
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
    </style>
</head>

<body>
    <!-- APPEL a la page header -->
    <?php include("header.php"); ?>
    <br><br><br>
    <?php
    $result = $conn->query("SELECT * FROM table_medicament");
    ?>
    <section class="page">
        <div style="display: flex;gap: 20px;">
            <a href="dashboard.php" style=" padding: 15px 25px; background: #117A8B; color: white; border-radius: 8px; font-size: 16px; font-weight: bold; margin-left: 27%; ">Voir les avis de nos clients</a>
            <a href="affichageavis.php" style=" padding: 15px 25px; background: #117A8B; color: white; border-radius: 8px; font-size: 16px; font-weight: bold; margin-left: 6px; ">Accéder aux messages clients</a>
        </div>
        <table border="2">
            <thead>
                <tr>
                    <th>Médicament</th>
                    <th>Catégorie</th>
                    <th>Stock</th>
                    <th>Prix de vente</th>
                    <th>Prix Coût</th>
                    <th>Marge</th>
                    <th>Fournisseur</th>
                    <th>Date d'expiration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row["nom_med"]; ?></td>
                        <td><?php echo $row["categorie_med"]; ?></td>
                        <td><?php echo $row["stock_med"]; ?></td>
                        <td><?php echo $row["prix_vente_med"]; ?></td>
                        <td><?php echo $row["prix_cout_med"]; ?></td>
                        <td><?php echo $row["marge_med"]; ?></td>
                        <td><?php echo $row["fournisseur_med"]; ?></td>
                        <td><?php echo $row["date_exp_med"]; ?></td>
                        <td style="text-align: center;">
                            <form method="GET">
                                <button class="sm" name="modifier" value="<?php echo $row["id"]; ?>"><img src="../uploads/modifier.png" class="icon1"></button>
                            </form>
                            <form method="POST">
                                <button class="sp" name="supprimer" value="<?php echo $row["id"]; ?>"><img src="../uploads/delete.png" class="icon1"></button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>
    </section>
    <br>
    <!-- formulaire de modification:*/-->
    <div style="padding-left: 30%;">
        <fieldset style="width: 60%; ">
            <legend class="l"> Modification:</legend>
            <!-- <form action="medicament.php" method="POST" class="form-grid"> -->
            <form action="medicament.php" method="POST" class="form-grid" enctype="multipart/form-data" onsubmit="return verfierchampsmedicaments()">
                <input type="hidden" name="id" value="<?php echo $data['id'] ?? ''; ?>">
                <label class="l">Médicament:</label>
                <input type="text" id="med" name="med" placeholder="Médicament" class="form-control" value="<?php echo $data['nom_med'] ?? ''; ?>">
                <br>

                <label class="l">Catégorie:</label>
                <input type="text" id="categorie" name="categorie" placeholder="Catégorie" class="form-control" value="<?php echo $data['categorie_med'] ?? ''; ?>">
                <br>

                <label class="l">Stock:</label>
                <input type="text" id="stock" name="stock" placeholder="Stock" class="form-control" value="<?php echo $data['stock_med'] ?? ''; ?>">
                <br>

                <label class="l">Prix de vente:</label>
                <input type="text" id="vente" name="prix_vente" placeholder="Prix de vente" class="form-control" value="<?php echo $data['prix_vente_med'] ?? ''; ?>">
                <br>

                <label class="l">Prix Coût:</label>
                <input type="text" id="cout" name="prix_cout" placeholder="Prix Coût" class="form-control" value="<?php echo $data['prix_cout_med'] ?? ''; ?>">
                <br>

                <label class="l">Fournisseur:</label>
                <input type="text" id="fournisseur" name="fournisseur" placeholder="Fournisseur" class="form-control" value="<?php echo $data['fournisseur_med'] ?? ''; ?>">
                <br>

                <label class="l">Date d'expiration:</label>
                <input type="date" id="date" name="date" placeholder="Date d'expiration" class="form-control" value="<?php echo $data['date_exp_med'] ?? ''; ?>">
                <!-- partie insertion image si formulaire ajout seulement-->
                <?php if (!isset($_GET["modifier"])) { ?>

                    <label class="l">Image médicament :</label>
                    <input type="file" name="image" accept="image/*">
                    <br><br>

                <?php } ?>
                <br>
                <div style="  padding-left: 35%;"><button type="submit" class="aj" style="width: 40%;" name="submit_med">Confirmer</button></div>
            </form>
        </fieldset>
    </div>

    <!-- APPEL a la page footer -->
    <?php include("footer.php"); ?>
    <script src="../javascript/tableau.js"></script>
    <script src="../javascript/javas.js"></script>
    <script>
        function verfierchampsmedicaments() {
            let med = document.getElementById("med").value;
            let categorie = document.getElementById("categorie").value;
            let stock = document.getElementById("stock").value;
            let fournisseur = document.getElementById("fournisseur").value;
            let vente = document.getElementById("vente").value;
            let cout = document.getElementById("cout").value;
            let date = document.getElementById("date").value;
            if (!med || !categorie || !stock || !fournisseur || !vente || !cout || !date) {
                alert("IL FAUT TOUT REMPLIR!");
                return false;
            }
            return true;

        }
    </script>
</body>


</html>