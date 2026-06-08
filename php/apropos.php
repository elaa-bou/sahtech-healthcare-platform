<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>à Propos</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/funpage.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="icon" href="../uploads/icon_projet.jpeg">
    <link rel="stylesheet" href="../css/partie_4.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    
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
        body { animation: fadeUp .8s ease both; }

        /* HEADER */
        .partie_1 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            height: 65px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg,#0d2b2a,#2abfbf);
            color: white;
        }
        .hero h1 { font-size: 38px; }
        .hero span { color: #5ee8e2; }

        /* STATS */
        .stats-bar {
            display: flex;
            flex-wrap: wrap;
            text-align: center;
            background: white;
        }
        .stat-item { flex: 1; padding: 25px; }
        .stat-num {
            font-size: 32px;
            color: #2abfbf;
            font-weight: bold;
        }

        /* STORY */
        .story_part { align-items: center; }
        .story {
            max-width: 1100px;
            margin: 80px auto;
            padding: 0 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }
        .story-visual { position: relative; }
        .story-img-box {
            width: 100%;
            aspect-ratio: 4/3;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(42,191,191,.25);
        }
        .story-badge-float {
            position: absolute;
            bottom: -20px;
            right: -20px;
            background: white;
            border-radius: 16px;
            padding: 16px 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,.12);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
        }
        .story-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .25s;
        }
        .story-img-box img:hover { transform: scale(1.04); }
        .badge-text strong {
            display: block;
            font-size: 17.5px;
            color: #2abfbf;
        }
        .badge-text span {
            color: #999;
            font-size: 12px;
            font-weight: 400;
        }
        .story-text h2 {
            font-family: Georgia, "Times New Roman";
            font-size: 2.2rem;
            color: #0d2b2a;
            margin-bottom: 18px;
            line-height: 1.25;
        }
        .story-text h2 span { color: #2abfbf; }
        .story-text p {
            color: #4a6362;
            font-size: 15.5px;
            line-height: 1.85;
            font-weight: 400;
            margin-bottom: 16px;
        }

        /* VALUES */
        .values-section {
            background: white;
            padding: 60px 20px;
            text-align: center;
        }

        /* ÉQUIPE */
        .team-section {
            padding: 80px 30px;
            text-align: center;
            background: rgb(233, 243, 243);
        }
        .team-grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 32px;
            margin-top: 10px;
        }
        .team-card {
            background: white;
            border-radius: 20px;
            padding: 32px 28px 28px;
            width: 220px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
            transition: transform .25s;
        }
        .team-card:hover { transform: translateY(-8px); }
        .team-avatar img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 16px;
            overflow: hidden;
        }
        .team-card h4 { font-size: 15.5px; color: #0d2b2a; margin-bottom: 5px; }
        .team-card p { font-size: 12.5px; color: #2abfbf; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-badge">&#9734; Notre histoire</div>
        <h1>La santé tunisienne,<br><span>réinventée</span></h1>
        <p>SahTech est née d'une ambition simple : rendre les soins de santé accessibles, rapides et humains pour tous les Tunisiens — où qu'ils soient.</p>
    </section>

    <!-- STATS -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-num">3 000+</div>
            <div class="stat-label">Patients inscrits</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">50+</div>
            <div class="stat-label">Médecins partenaires</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">12</div>
            <div class="stat-label">Gouvernorats couverts</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">98%</div>
            <div class="stat-label">Satisfaction client</div>
        </div>
    </div>

    <!-- STORY -->
    <section class="story_part">
        <div class="story">
            <div class="story-visual">
                <div class="story-img-box">
                    <img src="../uploads/image2.jpg" alt="SahTech clinique">
                </div>
                <div class="story-badge-float">
                    <div class="badge-text">
                        <strong>Fondée en 2026</strong>
                        <span>Manouba, Tunisie</span>
                    </div>
                </div>
            </div>

            <div class="story-text">
                <h2>Pourquoi <span>SahTech</span> existe ?</h2>
                <p>
                    En Tunisie, obtenir un rendez-vous médical ou trouver un médicament peut s'avérer un véritable parcours du combattant. Longues attentes, déplacements inutiles, informations incomplètes…
                </p>
                <p>
                    SahTech a été créée pour briser ces barrières. Notre plateforme connecte patients, médecins et pharmaciens en un écosystème digital fluide et sécurisé.
                </p>
                <p>
                    De la pharmacie en ligne à la prise de rendez-vous, chaque fonctionnalité est pensée pour vous faire gagner du temps — et vous permettre de vous concentrer sur l'essentiel : votre santé.
                </p>
            </div>
        </div>
    </section>

    <!-- VALEURS -->
    <section class="values-section">
        <p class="section-label_e">Ce qui nous guide</p>
        <h2 class="section-title_e">Nos <span>valeurs</span> fondamentales</h2>
        <div class="cards-container_e">
            <div align="left" class="card_e" style="margin-bottom:60px;">
                <span class="card-tag_e">Accessibilité</span>
                <p align="left" class="card-text_e">Une interface conçue pour tous — jeunes, seniors, zones rurales. La santé numérique ne doit laisser personne de côté.</p>
            </div>
            <div class="card_e">
                <span class="card-tag_e">Excellence médicale</span>
                <p align="left" class="card-text_e">Tous nos médecins et pharmaciens partenaires sont vérifiés, diplômés et évalués. La qualité n'est pas négociable.</p>
            </div>
            <div class="card_e">
                <span class="card-tag_e">Rapidité</span>
                <p align="left" class="card-text_e">Moins de 2 minutes pour trouver un médecin, réserver un créneau ou commander un médicament. Votre temps est précieux.</p>
            </div>
        </div>
    </section>

    <!-- ÉQUIPE -->
    <section class="team-section">
        <p class="section-label_e">Les personnes derrière SahTech</p>
        <h2 class="section-title_e">Notre <span>équipe</span></h2>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-avatar"><img src="../uploads/chayma_photo.jpg"></div>
                <h4>Chayma Souissi</h4>
                <p>Lead Developer & UX Designer</p>
            </div>
            <div class="team-card">
                <div class="team-avatar"><img src="../uploads/elaa_photo.JPG"></div>
                <h4>Elaa Boujemaa</h4>
                <p>Co-fondateur & CEO</p>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>
</body>
</html>