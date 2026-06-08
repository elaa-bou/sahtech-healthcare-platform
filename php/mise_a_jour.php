<?php
$data = [];
if (isset($_GET["modifier"])) {
    $id_med = (int) $_GET["modifier"];
    $req = $conn->prepare("SELECT * FROM table_medicament WHERE id=?");
    $req->bind_param("i", $id_med);
    $req->execute();
    $r = $req->get_result();
    $data = $r->fetch_assoc();
}
