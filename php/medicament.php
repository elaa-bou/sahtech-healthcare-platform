<?php

include("db.php");

//insertion image 
$imageName = "";





if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST["supprimer"])) {
    $id = $_POST["id"] ?? "";
    $med = $_POST["med"];
    $categorie = $_POST["categorie"];
    $stock = $_POST["stock"];
    $prix_vente = $_POST["prix_vente"];
    $prix_cout = $_POST["prix_cout"];
    $fournisseur = $_POST["fournisseur"];
    $date = $_POST["date"];

    if (!empty($_FILES["image"]["name"])) {

        $imageName = time() . "_" . $_FILES["image"]["name"];
move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            "../uploads/" . $imageName
        );
    }

    $marge = round((($prix_vente - $prix_cout) / $prix_vente) * 100) . "%";
    if (!empty($id)) {

        $req = $conn->prepare("UPDATE table_medicament 
            SET nom_med=?, categorie_med=?, stock_med=?, prix_vente_med=?, prix_cout_med=?, marge_med=?, fournisseur_med=?, date_exp_med=?
            WHERE id=?");

        $req->bind_param("ssssssssi", $med, $categorie, $stock, $prix_vente, $prix_cout, $marge, $fournisseur, $date, $id);
        $req->execute();
        header("Location: pharmacien.php");
        exit();
    } else {
        /*
1. Vérifier si le medicament existe déjà
*/
        $sql_check = "SELECT * FROM table_medicament WHERE nom_med = '$med'";
        $result = $conn->query($sql_check); //!!!!!!!!!pour executer et recuperer

        if ($result->num_rows > 0) {
            echo "<script>alert('Ce médicament existe dèja!Ajout impossibl. Mais Vous pouvez le modifier!');</script>";
        } else {
            /*Sinon on insere un medicament */
            include("insertion.php");
            $sql_insert = addmedicament($med, $categorie, $stock, $prix_vente, $prix_cout, $marge, $fournisseur, $date, $imageName);
            if ($conn->query($sql_insert) === TRUE) {
                header("Location: pharmacien.php");
                exit();
            } else {
                echo "Erreur : " . $conn->error;
            }
        }

        $conn->close();
    }
}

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

/*boutton supprimer */
include("suppression.php");

/*boutton modifier*/                       
include("mise_a_jour.php");
