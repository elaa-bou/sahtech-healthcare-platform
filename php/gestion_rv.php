<?php
//$conn = new mysqli("localhost","root","","sahtech");

// if ($conn->connect_error) {
//     die("Erreur DB : " . $conn->connect_error);
// }
include_once("db.php");  // APPELER CONX BASE 
//Vérifier si les créneaux existent déjà
function creneau_existe($medecin,$date){
    global $conn;
    $req=$conn->prepare("
        SELECT COUNT(*) as total 
        FROM creneaux 
        WHERE id_medecin = ? AND date_rdv = ?");
    $req->bind_param("is",$medecin,$date);
    $req->execute();
    $result=$req->get_result()->fetch_assoc();
    return $result["total"]>0;
}
//fichier insertion
//ajouter une date au table creneaux corresspondante a un medecin specifique
//cette fonction prend comme parametres id du medecin et date de rendezvous
function creaneau_update_date($medecin,$date){
    global $conn;//permet dutiliser lma connexion mysql definit ailleurs
    $horaires = [
    "09:30", "10:00", "10:30", "11:00", "11:30",
    "14:00", "14:30", "15:30", "16:00" ];//tableaux contenant les creneaux fixes
    foreach($horaires as $heure){
        $req=$conn->prepare(" INSERT INTO creneaux (id_medecin, date_rdv, heure_rdv, disponible)
                              values(?,?,?,true)");
        $req->bind_param("iss",$medecin,$date,$heure);//i pour integer et s pour string
        $req->execute();
    }
}
//valider la date (pour la gestion des rendez vous)
function validateDate($date_rdv,&$erreurs){
    //verifier que la date n'est pas vide
    if (empty($date_rdv)){
        $erreurs["date_rdv"]="Veuillez choisir une date de rendez-vous.";
        return false;
    }
    //convertir en objet datetime pour le comparer a la date actuelle
   // La date choisie doit être STRICTEMENT après aujourd'hui
    $date_aujoudhui=new DateTime();
    $date_choisie=new DateTime($date_rdv);
    if($date_choisie<=$date_aujoudhui){
        $erreurs["date_rdv"]="La date du rendez-vous doit être dans le futur !";
        return false;
    }
    else{
        return true;
    }}

//fichier insertion
//fonction pour la gestion des rendez_vous
function traiterRDV($id_medecin_rdv, $date_rdv, $nom, $prenom) {
    global $conn;


    if (!creneau_existe($id_medecin_rdv, $date_rdv)) {
        creaneau_update_date($id_medecin_rdv, $date_rdv);
    }

    $conn->begin_transaction();

    $stmt = $conn->prepare("
        SELECT id FROM creneaux
        WHERE id_medecin = ? AND date_rdv = ? AND disponible = TRUE
        LIMIT 1 FOR UPDATE
    ");
    $stmt->bind_param("is", $id_medecin_rdv, $date_rdv);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $creneau = $result->fetch_assoc();

        $stmt2 = $conn->prepare("UPDATE creneaux SET disponible = FALSE WHERE id = ?");
        $stmt2->bind_param("i", $creneau["id"]);
        $stmt2->execute();

        $stmt3 = $conn->prepare("INSERT INTO rendez_vous (id_creneau, nom_patient, prenom_patient,date_rdv, date_demande)
                                  VALUES (?, ?, ?,?, CURDATE())");
        $stmt3->bind_param("isss", $creneau["id"], $nom, $prenom,$date_rdv);
        $stmt3->execute();

        $conn->commit();
        return true;
    } else {
        $conn->rollback();
        echo '<script>alert("Aucun créneau disponible !");</script>';
        return false;
    }
}
//test si le medecin existe deja
function medecin_existant($nom,$prenom){
    global $conn;
    $req=$conn->prepare("
    select count(*) as nbr
    from medecin where
    nom=? and prenom=?;");
    $req->bind_param("ss",$nom,$prenom);
    $req->execute();
    $result=$req->get_result()->fetch_assoc();
    return $result["nbr"]>0;
    }


//extraction : nom et prenom de la fromat dr.....
function extraireNomPrenom($medecin_string) {

    // 1. Supprimer "Dr "
    $medecin_string = trim(str_replace("Dr ", "", $medecin_string));

    // 2. Séparer les mots
    $parts = explode(" ", $medecin_string);

    // 3. Le prénom = premier mot
    $prenom = $parts[0];

    // 4. Le nom = reste (gère "Ben Salah" etc.)
    $nom = implode(" ", array_slice($parts, 1));

    return [$nom, $prenom];
}
//retourne lid du medecin
function getMedecinId($nom_1, $prenom_1) {
    global $conn;
     
    $nom=strtolower($nom_1);
    $prenom=strtolower($prenom_1);

    $stmt = $conn->prepare("
        SELECT id 
        FROM medecin 
        WHERE nom = ? AND prenom = ?
        LIMIT 1
    ");

    if (!$stmt) {
        die("Erreur Prepare : " . $conn->error);
    }

    $stmt->bind_param("ss", $nom, $prenom);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row["id"]; //  ID trouvé
    } else {
        return null; // médecin introuvable
    }
}

//class rendez_vous
class rendez_vous{
    public $id;
    public $date_demande;
    public $date_rdv;
    public $nom_patient;
    public $prenom_patient;
    public $id_medecin;
    public $confirmation;
    public $id_creneau;
    public $heure_rdv;
    //constructeur de la classe rendez_vous
    public function __construct($id,$nom_patient,$prenom_patient,$date_demande,$date_rdv,$id_medecin,$confirmation,$id_creneau,$h){
         $this->id=$id;
         $this->date_demande=$date_demande;
         $this->date_rdv=$date_rdv;
         $this->nom_patient=$nom_patient;
         $this->prenom_patient=$prenom_patient;
         $this->id_medecin=$id_medecin;
         $this->confirmation=$confirmation;
         $this->id_creneau=$id_creneau;
         $this->heure_rdv=$h;

}}
function getRendezVousByMedecin($id_medecin,$t) {
    global $conn;

    $stmt = $conn->prepare("
        SELECT rv.id, rv.nom_patient,rv.prenom_patient,rv.date_demande,rv.date_rdv, c.id_medecin, 
                rv.confirmation,rv.id_creneau,c.heure_rdv
        FROM rendez_vous rv
        JOIN creneaux c ON rv.id_creneau = c.id
        WHERE c.id_medecin = ? and rv.confirmation = ?;
    ");

    $stmt->bind_param("ii", $id_medecin,$t);
    $stmt->execute();
    $result = $stmt->get_result();

    $liste = [];

    while ($row = $result->fetch_assoc()) {
        $liste[] = new rendez_vous(
            $row["id"],
            $row["nom_patient"],
            $row["prenom_patient"],
            $row["date_demande"],
            $row["date_rdv"],
            $row["id_medecin"],
            $row["confirmation"],
            $row["id_creneau"],
            $row["heure_rdv"]
        );
    }

    return $liste;
}

?>