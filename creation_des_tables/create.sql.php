<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

/* CREATE DATABASE sahtech si elle n'existe pas */
if ($conn->query("CREATE DATABASE IF NOT EXISTS sahtech")) {
    // echo "BASE OK<br>";
} else {
    die("ERREUR DB : " . $conn->error);
}

$conn->select_db("sahtech");   // selectionner la base de donnees sahtech à utiliser

/* creer table MEDECIN automatique si il n'existe pas*/
$conn->query("
CREATE TABLE IF NOT EXISTS medecin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
)
");
// // 5 enregistrements pour tableau medecin "medecin"
$res = $conn->query("SELECT COUNT(*) as c FROM medecin");
$row = $res->fetch_assoc();

if ($row['c'] == 0) {
    $conn->query("INSERT INTO medecin (nom, prenom, password) VALUES
('farhati', 'lina', 'lina123'),
('mardani', 'youssef', 'youssef123'),
('el Hani', 'nour', 'nour123'),
('mansouri', 'karim', 'karim123'),
('ben Salah', 'aya', 'aya123')");
}

/* PATIENT */
$conn->query("
CREATE TABLE IF NOT EXISTS patient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    adresse VARCHAR(255) NOT NULL
)
");

/* PHARMACIEN */
$conn->query("
CREATE TABLE IF NOT EXISTS pharmacien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
)
");
// // 5 enregistrements pour tableau pharmacien "pharmacien"
$res = $conn->query("SELECT COUNT(*) as c FROM pharmacien");
$row = $res->fetch_assoc();

if ($row['c'] == 0) {
    $conn->query("INSERT INTO pharmacien (nom, prenom, password) VALUES
('zouari', 'ahmed', 'ahmed123'),
('khalfaoui', 'sarra', 'sarra123'),
('trabelsi', 'mouna', 'mouna123'),
('gharbi', 'walid', 'walid123')");
}

/* Medicaments */
$conn->query("
CREATE TABLE IF NOT EXISTS table_medicament (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_med VARCHAR(100) NOT NULL,
    categorie_med VARCHAR(100) NOT NULL,
    stock_med INT NOT NULL,
    prix_vente_med FLOAT NOT NULL,
    prix_cout_med FLOAT NOT NULL,
    marge_med INT NOT NULL,
    fournisseur_med VARCHAR(200) NOT NULL,
    date_exp_med DATE NOT NULL,
    image_med VARCHAR(250) NOT NULL DEFAULT ''
    )");

//ajoutee par elaa
//table crenaux
//creation la table si elle n'existe pas
$conn->query("
    CREATE TABLE IF NOT EXISTS creneaux (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_medecin int,
    date_rdv DATE,
    heure_rdv TIME,
    disponible BOOLEAN DEFAULT TRUE)");
// FOREIGN KEY (id_medecin) REFERENCES medecin(id));;
//le bon pratique on utilise id_medecin
//table rendez vous
//creation la table si elle n'existe pas
$conn->query("
          CREATE TABLE IF NOT EXISTS rendez_vous (
              id INT AUTO_INCREMENT PRIMARY KEY,
              id_creneau INT,
              nom_patient VARCHAR(100),
              prenom_patient VARCHAR(100),
              date_demande DATE,
              date_rdv Date,
              confirmation BOOLEAN DEFAULT FALSE,

              FOREIGN KEY (id_creneau) REFERENCES creneaux(id)
                                                          );");

//cretaion de la table panier
$conn->query("
CREATE TABLE IF NOT EXISTS panier (
    id INT AUTO_INCREMENT PRIMARY KEY,

    id_patient INT NOT NULL,
    id_medicament INT NOT NULL,
    quantite INT NOT NULL DEFAULT 1,

    FOREIGN KEY (id_patient) REFERENCES patient(id)
        ON DELETE CASCADE,

    FOREIGN KEY (id_medicament) REFERENCES table_medicament(id)
        ON DELETE CASCADE
);
");/* delete cascade:si un patient est supprimé -> son panier disparaît
si un médicament est supprimé -> il disparaît du panier*/

// 5 enregistrements pour tableau medicament "tab_medicament"
$res = $conn->query("SELECT COUNT(*) as c FROM table_medicament");
$row = $res->fetch_assoc();

if ($row['c'] == 0) {
    $conn->query("
INSERT INTO table_medicament 
(nom_med, categorie_med, stock_med, prix_vente_med, prix_cout_med, marge_med, fournisseur_med, date_exp_med, image_med)
VALUES
('doliprane', 'Antalgique', 3, 2.5, 1.0, 150, 'PharmaTunisie', '2027-12-01', 'doliprane.jpg'),
('amoxicilline', 'Antibiotique', 30, 5.0, 2.5, 100, 'MedSupply', '2026-08-15', 'amoxicilline.jpg'),
('aspirine', 'Antalgique', 80, 1.8, 0.8, 125, 'PharmaPlus', '2027-05-20', 'aspirine.jpg'),
('vitamine C', 'Complément', 100, 3.0, 1.5, 100, 'NutriMed', '2028-01-10', 'vitc.jpg'),
('ibuprofène', 'Anti-inflammatoire', 60, 4.2, 2.0, 110, 'HealthCare', '2026-11-30', 'ibuprofene.jpg')
");
}
$conn->query("CREATE TABLE IF NOT EXISTS table_avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomprenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(8) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    objet VARCHAR(255) NOT NULL,
    message TEXT NOT NULL
)");

//Concernant page questionnaire
$conn->query("CREATE TABLE IF NOT EXISTS table_questionnaire (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service VARCHAR(100),
    points_aimes TEXT,
    recommandation VARCHAR(50),
    suggestion TEXT,
    date_avis TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
