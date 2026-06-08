<?php
/* INSERT MEDECIN */
function addMedecin($nom_1, $prenom_1, $password)
{
    $nom=strtolower($nom_1);
    $prenom=strtolower($prenom_1);
    global $conn;
    $stmt = $conn->prepare("INSERT INTO medecin(nom,prenom,password) VALUES (?,?,?)");

    if (!$stmt) {
        die("Erreur Prepare : " . $conn->error);
    } //!!!!!!!!!!!!!!!!!!!pourquoi ceci peut echouer

    $stmt->bind_param("sss", $nom, $prenom, $password);
    // on envoye a la requete preparee 3 string ("sss")
    if (!$stmt->execute()) {
        die("Erreur Execute : " . $stmt->error);
    }
}

/* INSERT PATIENT */
function addpatient($nom_1, $prenom_1, $password, $telephone, $adresse)
{
    
    $nom=strtolower($nom_1);
    $prenom=strtolower($prenom_1);
    global $conn;

    $stmt = $conn->prepare("INSERT INTO patient (nom,prenom,password,telephone,adresse) VALUES (?,?,?,?,?)");

    if (!$stmt) {
        die("Erreur Prepare : " . $conn->error);
    }

    $stmt->bind_param("sssss", $nom, $prenom, $password, $telephone, $adresse);
    if (!$stmt->execute()) {
        die("Erreur Execute : " . $stmt->error);
    }
}

/* INSERT PHARMACIEN */
function addpharmacien($nom_1, $prenom_1, $password)
{
    $nom=strtolower($nom_1);
    $prenom=strtolower($prenom_1);

    global $conn;

    $stmt = $conn->prepare("INSERT INTO pharmacien(nom,prenom,password) VALUES (?,?,?)");
    if (!$stmt) {
        die("Erreur Prepare : " . $conn->error);
    }

    $stmt->bind_param("sss", $nom, $prenom, $password);
    if (!$stmt->execute()) {
        die("Erreur Execute : " . $stmt->error);
    }
}

/* INSERT MEDICAMENTS */
function  addmedicament($med_1, $categorie, $stock, $prix_vente, $prix_cout, $marge, $fournisseur, $date, $imageName)
{   $med=strtolower($med_1);
    return "INSERT INTO table_medicament 
        (nom_med, categorie_med, stock_med, prix_vente_med, prix_cout_med, marge_med, fournisseur_med, date_exp_med, image_med)
        VALUES 
        ('$med', '$categorie', '$stock', '$prix_vente', '$prix_cout', '$marge', '$fournisseur', '$date', '$imageName')";
}
