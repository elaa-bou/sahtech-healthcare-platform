<?php 

include_once("gestion_rv.php");  // APPELER CONX BASE 


session_start();


$nom = strtolower($_SESSION["nom"] ?? null);
$prenom = strtolower($_SESSION["prenom"] ?? null);
//$format_creneau_medecin ='Dr'.' '.ucfirst($nom).' '.ucfirst($prenom);
$format_creneau_medecin ='Dr'.' '.$nom.' '.$prenom;


//creation d'une classe rendez_vous(existante dans le fichier gestion_rv)

//extraire le nom et prenom de medecin a partir de son id
function getMedecinNom($id_medecin) {
    global $conn;

    $stmt = $conn->prepare("
        SELECT nom,prenom
        FROM medecin 
        WHERE id=?
        LIMIT 1
    ");

    if (!$stmt) {
        die("Erreur Prepare : " . $conn->error);
    }

    $stmt->bind_param("i", $id_medecin);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $format_creneau_medecin ='Dr'.' '.ucfirst($row["nom"]).' '.ucfirst($row["prenom"]);
        return $format_creneau_medecin;//sous la forme approprie
    } else {
        return null; // médecin introuvable
    }
}
//cette fonction retourne la liste des rendezvous (getrRendezVousByMedecin existante dans le fichier gestion_rdv)


// Couleurs pour les avatars
$couleurs = [
    "linear-gradient(135deg, #f97316, #ea580c)",
    "linear-gradient(135deg, #8b5cf6, #6d28d9)",
    "linear-gradient(135deg, #14b8a6, #0d9488)",
    "linear-gradient(135deg, #3b82f6, #1d4ed8)",
    "linear-gradient(135deg, #ec4899, #be185d)"
];
//refusrRendezVous(fonction modification /delete)
function refuserRendezVous($id){
    global $conn;

    $req=$conn->prepare("update creneaux c 
                         join rendez_vous r 
                         on r.id_creneau=c.id 
                         set c.disponible=1 
                         where r.id= ? ;");

    $req->bind_param("i",$id);
    $req->execute();

    $stmt=$conn->prepare("delete from rendez_vous where id= ? ;");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    
} ;
function accepterRendezVous($id){
    global $conn;
    $req=$conn->prepare("update rendez_vous
                        set confirmation=1 where id = ? ;");
    $req->bind_param("i",$id);
    $req->execute();

}
//affichage des rendez_vous
function afficherCartesRendezVous($liste) {

    global $couleurs;
   
    if (empty($liste)) {
        return;
    }?>
    <?php foreach ($liste as $i => $rdv)://$i représente l’indice (0, 1, 2, ...)$rdv représente l’élément courant du tableau
         $medecin=getMedecinNom($rdv->id_medecin); ?>

<div class="demande_card">

    <div class="patient-avatar" style="background: <?= $couleurs[$i % count($couleurs)] ?>">
        <?= strtoupper(substr($rdv->nom_patient,0,1)).substr($rdv->prenom_patient,0,1) ?>
    </div>

    <div class="demande-info">
        <h4><?= $rdv->nom_patient ?> <?= $rdv->prenom_patient ?></h4>

        <div class="demande-meta">
            <span>👤 ID # <span class="id_RDV"><?= $rdv->id ?></span></span>
            <span>📅 Demande le <?= $rdv->date_demande ?></span>
            <span>📅 Souhaite : <?= $rdv->date_rdv ?></span>
            <span>👨‍⚕️ <?= $medecin ?></span>
        </div>
    </div>

    <div class="demande-actions">

        <!-- ACCEPTER -->
        <form method="POST">
            <input type="hidden" name="id_rdv" value="<?= $rdv->id ?>">
            <button class="btn-accepter-e" name="accepter">✔ Accepter</button>
        </form>

        <!-- REFUSER -->
        <form method="POST" action="">
            <input type="hidden" name="id_rdv" value="<?= $rdv->id ?>">
            <button class="btn-refuser-e" name="refuser">❌ Refuser</button>
        </form>

    </div>

</div>

<?php endforeach; }

$id=getMedecinId($nom ,$prenom); 
$l=getRendezVousByMedecin($id,0);
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST["refuser"])){
        $id=$_POST["id_rdv"];
        refuserRendezVous($id);
        header("Location: " . $_SERVER['PHP_SELF']);//rediriger le navigateur vers la même page
        exit();
        
    }
    if(isset($_POST["accepter"])){
        $id=$_POST["id_rdv"];
        accepterRendezVous($id);
        header("Location: medecin.php");//rediriger le navigateur vers la même page
        exit();
        
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>rendez-vous</title>
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="stylesheet" href="../css/rendez_vous.css">
   <script src="../javascript/rendez_vous_part4.js" defer></script>
    <link rel="icon" href="../uploads/icon_projet.jpeg">
</head>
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
      }}
      body { animation: fadeUp .8s ease both; }

    </style>
<body>

    <!-- APPEL a la page header -->
    <?php include("header.php"); ?>
        <section class="container_total">
            <div class="container_rd">
                <div class="titre_rd">
                    <h1>Demandes de rendez-vous en attente</h1>
                    <span class="nb_demande"><?php echo count($l);?> demandes</span>
                </div>
                <div class="liste_demande">
                    <?php afficherCartesRendezVous($l);?>
                        
                </div>
            </div>
        </section>
    <!-- APPEL a la page footer -->
    <?php include("footer.php"); ?>
</body>
</html>
//matinsech fonction nombre de demandes