<?php

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    include("db.php");
    //CHOIX UNIQUE
    $service = $_POST['service'] ?? "";
    $recommandation = $_POST['recommandation'] ?? "";
    $suggestion = $_POST['suggestion'] ?? "";
    //CHOIX MULTIPLE 
    if (isset($_POST['points'])) {
        $points = implode(", ", $_POST['points']);
    } else {
        $points = "";
    }

    $stmt = $conn->prepare("INSERT INTO table_questionnaire(service, points_aimes, recommandation, suggestion) VALUES (?, ?, ?, ?)");

    $stmt->bind_param("ssss", $service, $points, $recommandation, $suggestion);

    if ($stmt->execute()) {
        $message = "Merci pour votre temps!";
    } else {
        $message = "Erreur : " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questionnaire</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="icon" href="i../uploads/con_projet.jpeg">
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
    <div class="log">
        <div class="card">
            <form method="POST">
                <div style="background-color: #83c4be; margin-bottom: 30px;" class="card">
                    <h3>Votre avis nous intéresse <img src="../uploads/smile.png" class="icon1"></h3>
                    <p style="font-size: small;">Quelques questions pour améliorer nos services — moins d'une minute</p>
                </div>
                <div class="card" style=" margin-bottom: 30px;">
                    <p>1.Quel service avez-vous utilisé ?</p>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px;padding: 7px;">
                        <input type="radio" name="service" value="Pharmacie en ligne">
                        <label for="Pharmacie en ligne">Pharmacie en ligne</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px;padding: 7px;">
                        <input type="radio" name="service" value="Prise de rendez-vous">
                        <label for="Prise de rendez-vous">Prise de rendez-vous</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px;padding: 7px;">
                        <input type="radio" name="service" value="Espace personnel">
                        <label for="Espace personnel">Espace personnel</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px;padding: 7px;">
                        <input type="radio" name="service" value="Tous les services">
                        <label for="Tous les services">Tous les services</label>
                    </div>
                </div>
                <div class="card" style=" margin-bottom: 30px;">
                    <p>2. Qu'est-ce qui vous a plu ? (plusieurs choix possibles)</p>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px; padding: 7px;"><input type="checkbox" value='facilite utilisation' name="points[]">
                        <label for="Facilité d'utilisation">Facilité d'utilisation</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px; padding: 7px;"><input type="checkbox" value='informations claires' name="points[]">
                        <label for="Informations claires">Informations claires</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px; padding: 7px;"><input type="checkbox" value='prix' name="points[]">
                        <label for="Prix des médicaments">Prix des médicaments</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px; padding: 7px;"><input type="checkbox" value='rapidite livraison' name="points[]">
                        <label for="Rapidité de livraison">Rapidité de livraison</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px; padding: 7px;"><input type="checkbox" value='design du site' name="points[]">
                        <label for="Design du site">Design du site</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px; padding: 7px;"><input type="checkbox" value='service client' name="points[]">
                        <label for="Service client">Service client</label>
                    </div>
                </div>

                <div class="card" style=" margin-bottom: 30px;">
                    <p>3.Recommanderiez-vous SahTech à un proche ?</p>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px;padding: 7px;">
                        <input type="radio" value="Oui, certainement" name="recommandation">
                        <label for="Oui, certainement">Oui, certainement</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px;padding: 7px;">
                        <input type="radio" value="Peut-être" name="recommandation">
                        <label for="Peut-être">Peut-être</label>
                    </div>
                    <div class="form-check" style="border: solid 1px;border-radius: 10px;padding: 7px;">
                        <input type="radio" value="Non" name="recommandation">
                        <label for="Non">Non</label>
                    </div>
                </div>
                <div class="card" style=" margin-bottom: 30px;">
                    <p>Une suggestion pour améliorer SahTech ?</p>
                    <p style="font-size: small;">Facultatif — mais très précieux pour nous</p>
                    <input type="text" class="form-control" style="height: 200px; width: 100%;" name="suggestion">
                </div>
                <button class="saa" style=" font-family:Georgia, 'Times New Roman', Times, serif;" type="submit">Envoyer</button><br><br>
            </form>
        </div>
    </div>
    <?php include("footer.php"); ?>
</body>
<script>
    function avis() {
        alert("Merci pour votre confiance !Votre avis a bien été enregistré.");
        return;
    }
</script>

</html>