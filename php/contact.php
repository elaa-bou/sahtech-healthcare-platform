<?php
include("db.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["envoyer"])) {
    $nomprenom = $_POST["nomprenom"];
    $telephone = $_POST["telephone"];
    $adresse   = $_POST["adresse"];
    $objet     = $_POST["objet"];
    $message   = $_POST["message"];
    if (empty($nomprenom) || empty($telephone) || empty($adresse) || empty($objet) || empty($message)) {
        echo "<script>alert('Veuillez remplir tous les champs !');</script>";
    } else {
        $req = $conn->prepare("
            INSERT INTO table_avis (nomprenom, telephone, adresse, objet, message)
            VALUES (?, ?, ?, ?, ?)
        ");
        if (!$req) {
            die("Erreur prepare : " . $conn->error);
        }
        $req->bind_param("sssss", $nomprenom, $telephone, $adresse, $objet, $message);
        if (!$req->execute()) {
            die("Erreur execute : " . $req->error);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact_Us</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/header.css">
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
        .slideshow-droite {
            position: fixed;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            width: 180px;
            z-index: 10;
        }
        .slide-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            opacity: 0;
            transform: translateX(40px);
            transition: opacity 0.6s ease, transform 0.6s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            pointer-events: none;
        }
        .slide-img.active {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }
        .slide-img img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            display: block;
        }
        .slide-img .slide-caption {
            background: white;
            padding: 8px 12px;
            font-family: Poppins, sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: rgb(13, 43, 42);
        }
        .slide-img .slide-caption span {
            font-weight: 400;
            color: rgb(0, 179, 164);
            display: block;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <?php include("header.php"); ?>

    <h3 id="welcome"><?php
        if (isset($_POST["envoyer"])) {
            $nomprenom = htmlspecialchars($_POST["nomprenom"]);
            $date  = date("d/m/Y");
            $heure = date("H:i:s");
            echo "Bienvenue " . $nomprenom . " au site web <img src='../uploads/logo.png' style='width:65px;'> , Aujourd'hui c'est le " . $date . ", et l'heure actuelle est " . $heure . "!";
        }
    ?></h3>

    <div class="log">
        <div class="grid">
            <div class="c1">
                <div style="margin-left: 10px; margin-right: 10px; font-family:Poppins, sans-serif; color: #242945;">
                    <h2>Contactez-nous <img src="../uploads/communication_11485781.png" class="icon1"></h2>
                    <h4>Une question ? Besoin d'un conseil ?</h4>
                    <p>Nous sommes à votre écoute pour répondre à toutes vos questions concernant nos services médicaux et notre pharmacie en ligne.</p>
                    <br>
                    <p>Notre équipe médicale et pharmaceutique est là pour vous accompagner rapidement et en toute confidentialité.</p>
                    <p>N'hésitez pas à nous contacter pour :</p>
                    <ul style="list-style:disc;">
                        <li>Des informations sur nos services</li>
                        <li>Le suivi de vos commandes</li>
                        <li>Des demandes de conseils pharmaceutiques</li>
                    </ul>
                    <p>Nous vous répondons dans les meilleurs délais.</p>
                    <br>
                    <img src="../uploads/map.jpeg" style="width: 100%; border-radius: 5px;">
                    <ul>
                        <li><img src="../uploads/phone.png" class="icon"> Tél : +216 52 190 632</li>
                        <br>
                        <li><img src="../uploads/communication.png" class="icon"> Email : contact@sahatech.tn</li>
                        <br>
                        <li><img src="../uploads/home-address.png" class="icon"> Adresse : Tunisie</li>
                    </ul>
                    <br>
                </div>
            </div>

            <div class="c2">
                <h2 style="font-family:Poppins, sans-serif; color: #242945;">Envoyez un message</h2>
                <form method="POST" action="">
                    <div>
                        <label for="nomprenom" class="choixch">Nom & Prénom</label><br>
                        <input type="text" placeholder="Nom & Prénom" class="form-control" name="nomprenom">
                    </div>
                    <div>
                        <label for="phone" class="choixch">Numéro de téléphone</label><br>
                        <input type="tel" placeholder="Numéro de téléphone" class="form-control" name="telephone">
                    </div>
                    <div>
                        <label for="adresse" class="choixch">Adresse</label><br>
                        <input type="text" placeholder="Adresse" class="form-control" name="adresse">
                    </div>
                    <div>
                        <label for="Objet" class="choixch">Objet</label><br>
                        <input type="text" placeholder="Objet" class="form-control" name="objet">
                    </div>
                    <div>
                        <label for="message" class="choixch">Message</label><br>
                        <input type="text" placeholder="Message" class="form-control" style="height: 200px; width: 100%;" name="message">
                    </div><br>
                    <button class="saa" style="font-family:Georgia, 'Times New Roman', Times, serif;" name="envoyer" type="submit">Envoyer</button><br><br>
                    <h6 style="margin-left: 10px; margin-right: 10px; font-family:Poppins, sans-serif; color: #242945;">Ne ratez pas notre Funpage:</h6>
                    <a href="funpage.php" style="margin-left: 10px; margin-right: 10px; font-family:Poppins, sans-serif; color: #242945; font-size: smaller;">Funpage</a>
                    <h6 style="margin-left: 10px; margin-right: 10px; font-family:Poppins, sans-serif; color: #242945;">Aidez nous à ameliorer nos services:</h6>
                    <a href="questionnaire.php" style="margin-left: 10px; margin-right: 10px; font-family:Poppins, sans-serif; color: #242945; font-size: smaller;">Questionnaire</a>
                    <br><br>
                </form>
            </div>
        </div>
    </div>

    <div class="slideshow-droite">
        <div class="slide-img active" id="slide-0">
            <img src="../uploads/medecin_2_e.avif" alt="Dr. 1">
            <div class="slide-caption">Dr. Karim B.<span>Cardiologie</span></div>
        </div>
        <div class="slide-img" id="slide-1">
            <img src="../uploads/medecin_1_e.webp" alt="Dr. 2">
            <div class="slide-caption">Dr. Sana M.<span>Pédiatrie</span></div>
        </div>
        <div class="slide-img" id="slide-2">
            <img src="../uploads/medecin_3_e.avif" alt="Dr. 3">
            <div class="slide-caption">Dr. Nour H.<span>Neurologie</span></div>
        </div>
    </div>

    <?php include("footer.php"); ?>
    <script src="../javascript/galerie.js"></script>
</body>
</html>