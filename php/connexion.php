<?php

include("db.php");
include("insertion.php");
include_once("gestion_rv.php");
$erreurs = [];
$submitted = false;
function validatephone($telephone, &$erreurs)
{
    if (empty($telephone)) {
        $erreurs["telephone"] = "Numéro de téléphone obligatoire";
        return false;
    } elseif (verifiernumerotelephone($telephone) == "longueur") {
        $erreurs["telephone"] = "Numéro de téléphone doit être composè de 8 chiffres !";
        return false;
    } elseif (verifiernumerotelephone($telephone) == "caractere") {
        $erreurs["telephone"] = "Numéro de téléphone invalide (8 chiffres)!";
        return false;
    }
    return true;
}
function validateUser($nom, $prenom, $password, &$erreurs)
{
    if (empty($nom)) {
        $erreurs["nom"] = "Nom obligatoire";
    }
    if (empty($prenom)) {
        $erreurs["prenom"] = "Prénom obligatoire";
    }
    if (empty($password)) {
        $erreurs["password"] = "Mot de passe obligatoire";
    }
    return empty($erreurs);
}
function verifiernumerotelephone($telephone)
{
    if (strlen($telephone) != 8) {
        return "longueur";
    }
    for ($i = 0; $i < 8; $i++) {
        if ($telephone[$i] < '0' || $telephone[$i] > '9') {
            return "caractere";
        }
    }
    return "ok";
}
function motdepassecorrect($password, $correctmdp)
{
    return ($password == $correctmdp);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submitted = true;
    $role = $_POST["userRole"] ?? "";
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $password = $_POST["password"];
    $telephone = $_POST["telephone"];
    $adresse = $_POST["adresse"];

    session_start();
    $_SESSION["nom"] = $nom;
    $_SESSION["prenom"] = $prenom;

    if ($role == "medecin") {
        if (validateUser($nom, $prenom, $password, $erreurs)) {
            $verification = $conn->prepare("SELECT * from medecin where nom=? and prenom=?");
            $verification->bind_param("ss", $nom, $prenom);
            $verification->execute();
            $r = $verification->get_result();
            if ($r->num_rows > 0) {
                $medecin = $r->fetch_assoc();
                if (motdepassecorrect($password, $medecin["password"])) {
                    header("Location: medecin.php");
                    exit();
                } else {
                    $erreurs["password"] = "MOT DE PASSE INCORRECTE !";
                }
            } else {
                addMedecin($nom, $prenom, $password); ?>
                <script>
                    alert("<?php echo "Compte Medecin crée avec succès!"; ?>");
                </script>
            <?php
                header("Location: medecin.php");
                exit();
            }
        }
    } elseif ($role == "patient") {
        if (validateUser($nom, $prenom, $password, $erreurs) && validatephone($telephone, $erreurs)) {
            $verification = $conn->prepare("SELECT * from patient where telephone=? AND nom=? and prenom=? and adresse=?");
            $verification->bind_param("ssss", $telephone, $nom, $prenom, $adresse);
            $verification->execute();
            $r = $verification->get_result();
            if ($r->num_rows > 0) {
                $patient = $r->fetch_assoc();
                if (motdepassecorrect($password, $patient["password"])) {
                    $confirmRDV = isset($_POST["confirmRDV"]);
                    if ($confirmRDV) {
                        $medecin_rdv = $_POST["medecin_rdv"] ?? "";
                        $date_rdv    = $_POST["date_rdv"]    ?? "";
                        $t = extraireNomPrenom($medecin_rdv);
                        $id_medecin_rdv = getMedecinId($t[0], $t[1]);
                        if (validateDate($date_rdv, $erreurs)) {
                            $test = traiterRDV($id_medecin_rdv, $date_rdv, $nom, $prenom, $erreurs);
                            header("Location: pharmacie.php");
                            exit();
                        }
                    } else {
                        header("Location: pharmacie.php");
                        exit();
                    }
                } else {
                    $erreurs["password"] = "MOT DE PASSE INCORRECTE !";
                }
            } else {
                addpatient($nom, $prenom, $password, $telephone, $adresse);
                $confirmRDV = isset($_POST["confirmRDV"]);
                if ($confirmRDV) {
                    $medecin_rdv = $_POST["medecin_rdv"] ?? "";
                    $date_rdv    = $_POST["date_rdv"]    ?? "";
                    $t = extraireNomPrenom($medecin_rdv);
                    $id_medecin_rdv = getMedecinId($t[0], $t[1]);
                    if (validateDate($date_rdv, $erreurs)) {
                        $test = traiterRDV($id_medecin_rdv, $date_rdv, $nom, $prenom);
                        header("Location: pharmacie.php");
                        exit();
                    }
                } else {
                    header("Location: pharmacie.php");
                    exit();
                }
            }
        }
    } elseif ($role == "pharmacien") {
        if (validateUser($nom, $prenom, $password, $erreurs)) {
            $verification = $conn->prepare("SELECT * from pharmacien where nom=? and prenom=?");
            $verification->bind_param("ss", $nom, $prenom);
            $verification->execute();
            $r = $verification->get_result();
            if ($r->num_rows > 0) {
                $pharmacien = $r->fetch_assoc();
                if (motdepassecorrect($password, $pharmacien["password"])) {
                    header("Location: pharmacien.php");
                    exit();
                } else {
                    $erreurs["password"] = "MOT DE PASSE INCORRECTE !";
                }
            } else {
                addpharmacien($nom, $prenom, $password); ?>
                <script>
                    alert("<?php echo "Compte Pharmacien crée avec succès!"; ?>");
                </script>
<?php }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log_In</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/header.css">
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

    <?php if ($submitted && !empty($erreurs["nom"])): ?>
        <script>alert("<?php echo $erreurs["nom"]; ?>");</script>
    <?php endif; ?>
    <?php if ($submitted && !empty($erreurs["prenom"])): ?>
        <script>alert("<?php echo $erreurs["prenom"]; ?>");</script>
    <?php endif; ?>
    <?php if ($submitted && !empty($erreurs["password"])): ?>
        <script>alert("<?php echo $erreurs["password"]; ?>");</script>
    <?php endif; ?>
    <?php if ($submitted && !empty($erreurs["adresse"])): ?>
        <script>alert("<?php echo $erreurs["adresse"]; ?>");</script>
    <?php endif; ?>
    <?php if ($submitted && !empty($erreurs["telephone"])): ?>
        <script>alert("<?php echo $erreurs["telephone"]; ?>");</script>
    <?php endif; ?>
    <?php if ($submitted && !empty($erreurs["date_rdv"])): ?>
        <script>alert("<?php echo $erreurs["date_rdv"]; ?>");</script>
    <?php endif; ?>

    <div class="log">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="" onsubmit="return (verfierchamps() && verifiertelephone())">
                    <br>
                    <div class="form-check">
                        <input type="radio" name="userRole" id="patient" value="patient" checked>
                        <img src="../uploads/patient_15090905.png" class="icon1">
                        <label class="choixch" for="patient">Patient</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="userRole" id="medecin" value="medecin">
                        <img src="../uploads/doctor_5065188.png" class="icon1">
                        <label class="choixch" for="medecin">Médecin</label>
                    </div>
                    <div class="form-check">
                        <input type="radio" name="userRole" id="pharmacien" value="pharmacien">
                        <img src="../uploads/people_13781399.png" class="icon1">
                        <label class="choixch" for="pharmacien">Pharmacien</label>
                    </div>
                    <br><br>
                    <div class="gridc">
                        <label for="nom" class="choixch" style="display:grid; grid-column: 1; grid-row: 1; padding-left: 20px; padding-top: 15px;">Nom</label><br>
                        <label for="prenom" class="choixch" style="display:grid; grid-column: 1; grid-row: 2;padding-left: 20px; padding-top: 15px;">Prénom</label><br>
                        <label for="password" class="choixch" style="display:grid; grid-column: 1; grid-row: 3;padding-left:20px; padding-top: 15px;">Mot de passe</label>
                        <label for="phone" class="choixch" style="display:grid; grid-column: 1; grid-row: 4;padding-left: 20px; padding-top: 15px;">Numéro de téléphone</label><br>
                        <label for="adresse" class="choixch" style="display:grid; grid-column: 1; grid-row: 5;padding-left: 20px; padding-top: 15px;">Adresse</label>
                        <input type="text" name="nom" placeholder="Nom" class="form-control" style="display:grid; grid-column: 2; grid-row: 1;">
                        <input type="text" name="prenom" placeholder="Prénom" class="form-control" style="display:grid; grid-column: 2; grid-row: 2;">
                        <input type="password" name="password" placeholder="Mot de passe" class="form-control" style="display:grid; grid-column: 2; grid-row: 3;">
                        <input type="tel" name="telephone" placeholder="Numéro de téléphone" class="form-control" style="display:grid; grid-column: 2; grid-row: 4;">
                        <input type="text" name="adresse" placeholder="Adresse" class="form-control" style="display:grid; grid-column: 2; grid-row: 5;">
                    </div>
                    <div id="rendez-vous">
                        <h4 class="choixch">Prendre un Rendez-vous?</h4>
                        <div style="grid-column: 1; text-align: center;">
                            <h6 class="choixch">Veuillez sélectionner votre médecin traitant.</h6>
                            <select name="medecin_rdv" style="padding: 5px; background-color: #f5f5f5; border-radius: 5px; border: solid;">
                                <option>Dr Lina Farhati</option>
                                <option>Dr Youssef Mardani</option>
                                <option>Dr Nour El Hani</option>
                                <option>Dr Karim Mansouri</option>
                                <option>Dr Rami Benyounes</option>
                                <option>Dr Aya Ben Salah</option>
                                <option>Dr Sami Gharbi</option>
                            </select>
                        </div>
                        <div style="grid-column: 2; text-align: center;">
                            <h6 class="choixch">Date de Rendez-vous</h6>
                            <input name="date_rdv" type="date" style="padding: 5px; border: solid; background-color: #f5f5f5; border-radius: 5px;">
                        </div>
                        <div style="grid-column: 1/ span2; text-align: center; padding-top: 60px;">
                            <input name="confirmRDV" type="checkbox" id="confirmRDV">
                            <label for="confirmRDV">Je confirme la demande.</label>
                        </div>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="confirmPasswordSwitch">
                        <label class="choixch" for="confirmPasswordSwitch">
                            Je confirme mon mot de passe.
                        </label>
                    </div>
            </div>
            <button class="ss" type="submit">Se connecter</button>
            </form>
        </div>
    </div>

    <?php include("footer.php"); ?>
    <script src="../javascript/connexion.js"></script>
</body>
</html>