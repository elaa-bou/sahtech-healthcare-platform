
<?php
// boutton supprimer
if (isset($_POST["supprimer"])) {

    $id_med = (int) $_POST["supprimer"];

    $req = $conn->prepare("DELETE FROM table_medicament WHERE id=?");
    $req->bind_param("i", $id_med);
    $req->execute();

    header("Location: pharmacien.php");
    exit();
}
?>