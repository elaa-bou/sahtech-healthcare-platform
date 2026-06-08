<?php
include("db.php");

if (session_status() === PHP_SESSION_NONE) {
        session_start();}
$nom = $_SESSION["nom"] ?? null;
$prenom = $_SESSION["prenom"] ?? null;
$nom_medicament=$_SESSION["nom_medicament"] ?? null;
$quantite=$_SESSION["quantite"] ?? null;

//en cliquant sur submit un message sera afficher dans la page pharmacie et la commande sera inserer dans la table panier et si le patient accede au page panier tout ses article serant afficher
//retourne l'id du patient
function getpatientId($nom_1, $prenom_1) {
    global $conn;
     
    $nom=strtolower($nom_1);
    $prenom=strtolower($prenom_1);

    $stmt = $conn->prepare("
        SELECT id 
        FROM patient 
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
        return null; // patient introuvable
    }
}
function getIdMedicament($nom){
    global $conn;
     


    $stmt = $conn->prepare("
        SELECT id 
        FROM table_medicament
        WHERE nom_med = ? 
        LIMIT 1
    ");

    if (!$stmt) {
        die("Erreur Prepare : " . $conn->error);
    }

    $stmt->bind_param("s", $nom);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row["id"]; //  medicament trouvé
    } else {
        return null; // medivcement  introuvable
    }


}

  

//creation dune classe commande
class commande{
    public $id;
    public $nom_medicament;
    public $pris_total;
    public $prix_unitaire;
    public $quantite;
    public $etat;
    //constructeur de la classe panier
    public function __construct($id,$nom,$t,$p,$q,$e){
        $this->id=$id;
        $this->nom_medicament=$nom;
        $this->pris_total=$t;
        $this->prix_unitaire=$p;
        $this->quantite=$q;
        $this->etat=$e;
    }
}


    
function getCommandeByPatientId($id_patient){
    global $conn;

    $req = $conn->prepare("
        SELECT p.id, t.nom_med, t.prix_vente_med, p.quantite
        FROM panier p
        JOIN table_medicament t ON p.id_medicament = t.id
        WHERE p.id_patient = ?
    ");

    $req->bind_param("i", $id_patient);
    $req->execute();

    $result = $req->get_result();

    $liste = [];

    while($c = $result->fetch_assoc()){

        $prix_total = $c["prix_vente_med"] * $c["quantite"];

        $liste[] = new commande(
            $c["id"],
            $c["nom_med"],
            $prix_total,
            $c["prix_vente_med"],
            $c["quantite"],
            "en cours"
        );
    }

    return $liste;
}
function supprimerCommande($id_commande){
     
    global $conn;

    $req=$conn->prepare("delete from panier where id=?;");
    $req->bind_param("i",$id_commande);
    $req->execute();
    
}
//elaa
//addition ou modification
function addArticlePanier($quantite,$id_medicament,$id_patient){
    if($id_patient!=null){
    global $conn;
    //verifier si deja dans le panier 
    $stmt=$conn->prepare("select id , quantite
                          from panier where id_medicament=? and id_patient=?;");
    $stmt->bind_param("ii",$id_medicament,$id_patient);
    $stmt->execute();
    $res=$stmt->get_result();
    if($res->num_rows >0){
        //modification
        $req=$conn->prepare("update panier set  
                             quantite = quantite + ?
                             WHERE id_patient=? AND id_medicament=?");
        $req->bind_param("iii",$quantite,$id_patient,$id_medicament);
        $req->execute();
    }else{    
        $req=$conn->prepare("insert into panier(quantite, id_medicament, id_patient)
                             values (?,?,?);");
        $req->bind_param("iii",$quantite,$id_medicament,$id_patient);
        $req->execute();};
    }}
function filtrerMedicaments($conn, $categorie = "")
{
    if ($categorie != "") {
        $stmt = $conn->prepare("SELECT * FROM table_medicament WHERE categorie_med = ?");
        $stmt->bind_param("s", $categorie);
        $stmt->execute();
        return $stmt->get_result();
    } else {
        return $conn->query("SELECT * FROM table_medicament");
    }
    if (isset($_GET['error'])) {
        echo "<script>alert('Veuillez vous connecter')</script>";
    }
}

function mettreAJourStock($id_medicament, $quantite_achetee) {
    global $conn;

    $req = $conn->prepare("UPDATE table_medicament 
                           SET stock_med = stock_med - ? 
                           WHERE id = ? ");
    $req->bind_param("ii", $quantite_achetee, $id_medicament);
    $req->execute();

}


function viderPanier($id_patient) {
    global $conn;
    $req = $conn->prepare("DELETE FROM panier WHERE id_patient = ?");
    $req->bind_param("i", $id_patient);
    $req->execute();
}?>

            