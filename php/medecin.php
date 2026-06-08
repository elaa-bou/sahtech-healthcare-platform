<?php

include_once("db.php");
include_once("gestion_rv.php");
include_once("insertion.php");
// APPELER CONX BASE
session_start();

/*$nom = strtolower($_SESSION["nom"]) ?? null;
$prenom = strtolower($_SESSION["prenom"]) ?? null;*/
$nom = $_SESSION["nom"] ?? null;
$prenom = $_SESSION["prenom"] ?? null;

function getWeekDates()
{
    // Date actuelle
    $today = new DateTime();

    // Jour de la semaine (0 = dimanche, 1 = lundi, ..., 6 = samedi)
    $day = (int)$today->format('w');

    // Calcul pour obtenir le lundi
    $diff = ($day === 0) ? -6 : (1 - $day);

    // Cloner la date et aller au lundi
    $lundi = clone $today;
    $lundi->modify("$diff days");

    $dates = [];

    // Générer 6 jours (lundi → samedi)
    for ($i = 0; $i < 6; $i++) {
        $d = clone $lundi;
        $d->modify("+$i days");

        $dates[] = $d->format('Y-m-d');
    }

    return $dates;
}






//tester si le creneau est occupe ou non
function estReserve($heure, $j)
{
    global $liste_RendezVous;
    foreach ($liste_RendezVous as $rv) {
        if ($rv->date_rdv == $j and $rv->heure_rdv == $heure) {
            return $rv;
        }
    }
    return false;
}



//programme principale
$id_medecin = getMedecinId($nom, $prenom);

$horaires = [
    "09:30:00",
    "10:00:00",
    "10:30:00",
    "11:00:00",
    "11:30:00",
    "12:00:00",
    "14:00:00",
    "14:30:00",
    "15:30:00",
    "16:00:00"
];

$jours = getWeekDates();

$liste_RendezVous = getRendezVousByMedecin($id_medecin, 1);

function tableau_generation()
{
    global $horaires;
    global $jours;
?>

    <table>
        <thead>
            <tr>
                <th>HORAIRE</th>
                <?php foreach ($jours as $jour): ?>
                    <th><?php echo $jour ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($horaires as $heure): ?>
                <tr>
                    <td class="time"><?php echo date("H\hi", strtotime($heure)) ?></td>
                    <?php if ($heure == "12:00:00"): ?>
                        <td class="unavail pause-row" colspan=6>— Pause —</td>
                    <?php else: ?>
                        <?php foreach ($jours as $jour): ?>
                            <?php $rdv = estReserve($heure, $jour) ?>
                            <?php if ($rdv == false): ?>
                                <td>
                                    <span class="case free">libre</span>

                                </td>
                            <?php else: ?>
                                <td>
                                    <span class="case occupe"><?php echo $rdv->nom_patient . "<br>" . $rdv->prenom_patient; ?></span>
                                </td>

                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

<?php }; ?>













<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>medecin</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/espace_medecin.css">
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
            animation: fadeUp .8s ease both;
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

        
    .icon1{
        height: 30px;
        width: 30px;
        }
    </style>
</head>

<body>

    <?php include("header.php"); ?>
    <section class="page">
        <div class="contenu">
            <div class="titre">
                <h2>Planning de la semaine</h2>
                <a href="rendez_vous.php" class="rendez-vous">Gérer les rendez-vous</a>
            </div>
            <div class="table">

                <?php tableau_generation() ?>
            </div>
        </div>
    </section>
    <div style="display: flex;gap: 20px;">
            <a href="dashboard.php" style=" padding: 15px 25px; background: #117A8B; color: white; border-radius: 8px; font-size: 16px; font-weight: bold; margin-left: 27%;margin-bottom:6px; text-decoration: none; ">Voir les avis de nos clients</a>
            <a href="affichageavis.php" style=" padding: 15px 25px; background: #117A8B; color: white; border-radius: 8px; font-size: 16px; font-weight: bold; margin-left: 6px;margin-bottom:6px;  text-decoration: none;">Accéder aux messages clients</a>
    </div>

    <?php include("footer.php"); ?>

</body>

</html>