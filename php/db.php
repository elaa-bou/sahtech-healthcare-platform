<?php
$conn = new mysqli("sql303.infinityfree.com
", "if0_42128548 ", "mon_mot_de_passe ","if0_42128548_sahtech");

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}?>