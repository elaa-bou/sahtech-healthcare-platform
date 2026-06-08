<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="css/general.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/partie2.css">
    <link rel="stylesheet" href="css/partie_3.css">
    <link rel="stylesheet" href="css/partie_4.css">
    <link rel="stylesheet" href="css/style11.css">
    </style>
    <link rel="stylesheet" href="css/footer.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link rel="icon" href="uploads/icon_projet.jpeg">
    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            font-weight: 600;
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

    <header class="partie_1">
        <div class="logo">
            <a href="index.php">
                <img src="uploads/logo.png" alt="logo">
            </a>
        </div>
        <div class="nav-links">
            <a class="Accueil" href="index.php">Accueil</a>
            <a class="pharmacie" href="php/pharmacie.php">Pharmacie</a>
            <a class="pharmacie" href="php/contact.php">Contactez-Nous</a>
            <a class="pharmacie" href="php/funpage.php">Fun Page</a>
            <a class="pharmacie" href="php/questionnaire.php">Questionnaire</a>
            <a class="pharmacie" href="php/apropos.php">à propos</a>
            <a class="panier" href="php/panier.php"><img src="uploads/shopping-basket_229541.png" class="icon1"></a>
            <a class="btn-primary" href="php/connexion.php">Connexion</a>
        </div>
    </header>
    <section class="partie_2">
        <div class="partie_2_contenu">
            <div style="margin-left: 60px;">

                <h1 class="partie_2_2">Bienvenue sur la plateforme <br><span>SahTech</span></h1>
                <div class="hero-actions">

                    <p class="storytellig">
                        Accédez facilement à vos médicaments, consultez des professionnels de santé et gérez votre bien-être — le tout en un seul endroit.
                    </p>
                    <div id="buttons">
                        <a href="php/pharmacie.php" class="pharmacie_butt">Voir la pharmacie</a>
                        <a href="php/contact.php" class="service_butt">Envoyer un message</a>
                    </div>
                </div>

            </div>

            <div class="phot_centre">
                <div class="img_1"><img src="uploads/image1.jpg"></div>
                <div class="img_2"><img src="uploads/image2.jpg"></div>
                <div class="img_3"><img src="uploads/image3.jpg"></div>
                <div class="img_4"><img src="uploads/image4.jpeg"></div>


            </div>

        </div>

    </section>
    <section class="partie_3_e" style="background-color: white;">
        <div class="service-card_e">
            <div class="icon2_e">
                <img src="uploads/pharmacy.png" alt="pharmacy_icon">
            </div>
            <a href="php/pharmacie.php" style="padding-left: 0px;">Pharmacie en ligne</a>
        </div>

        <div class="service-card_e">
            <div class="icon2_e">
                <img src="uploads/user.png" alt="pharmacy_icon">
            </div>
            <a href="php/connexion.php">Espace personnel</a>
        </div>

    </section>
    <section class="partie_4_e">
        <p class="section-label_e">Notre identité</p>
        <h2 class="section-title_e">Ce qui nous <span>définit</span></h2>

        <div class="cards-container_e">


            <div align="left" class="card_e">
                <span class="card-tag_e">Nos valeurs</span>
                <h3 class="card-title_e">Valeurs fondamentales</h3>
                <ul class="card-list_e">
                    <li>Excellence et qualité des soins</li>
                    <li>Transparence et éthique</li>
                    <li>Responsabilité et engagement professionnel</li>
                </ul>
            </div>

            <div class="card_e">
                <span class="card-tag_e">Ce que nous offrons</span>
                <h3 class="card-title_e">Nos services</h3>
                <p align="left" class="card-text_e">Nous mettons à disposition un système optimisé de commande et de livraison rapide de médicaments, ainsi qu'un espace professionnel dédié aux médecins et pharmaciens, favorisant une collaboration efficace et sécurisée.</p>
            </div>

            <div class="card_e">
                <span class="card-tag_e">Notre raison d'être</span>
                <h3 class="card-title_e">Notre mission</h3>
                <p align="left" class="card-text_e">Assurer un accès simplifié et sécurisé aux services de santé, grâce à une plateforme intégrant des prestations médicales fiables et une pharmacie en ligne performante.</p>
            </div>

        </div>
    </section>
    <!-- APPEL a la page footer -->
    <?php include("php/footer.php"); ?>

</body>

</html>