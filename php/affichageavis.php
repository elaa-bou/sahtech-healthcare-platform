<?php
include("db.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avis_client</title>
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

    <?php include("header.php"); ?>
    <h2 style="text-align:center;">Liste des avis</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Nom & prénom</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Objet</th>
                <th>Message</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM table_avis");

            if ($result && $result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
            ?>
                    <tr>
                        <td><?= $row["nomprenom"] ?></td>
                        <td><?= $row["telephone"] ?></td>
                        <td><?= $row["adresse"] ?></td>
                        <td><?= $row["objet"] ?></td>
                        <td><?= $row["message"] ?></td>
                    </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='5'>Aucun avis trouvé</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <?php include("footer.php"); ?>
</body>

</html>