<?php
include("db.php");

$sql1 = "SELECT service, COUNT(*) as total FROM table_questionnaire GROUP BY service";
$res1 = $conn->query($sql1);
$service = [];
$max1 = 0;
while ($row = $res1->fetch_assoc()) {
    $service[] = $row;
    if ($row['total'] > $max1) $max1 = $row['total'];
}

$pointsList = ["facilite utilisation", "informations claires", "prix", "rapidite livraison", "design du site", "service client"];
$points = [];
$max2 = 0;
foreach ($pointsList as $p) {
    $sql2 = "SELECT COUNT(*) as total FROM table_questionnaire WHERE points_aimes LIKE '%$p%'";
    $res2 = $conn->query($sql2);
    $row = $res2->fetch_assoc();
    $points[$p] = $row['total'];
    if ($row['total'] > $max2) $max2 = $row['total'];
}

$sql3 = "SELECT recommandation, COUNT(*) as total FROM table_questionnaire GROUP BY recommandation";
$res3 = $conn->query($sql3);
$reco = [];
$max3 = 0;
while ($row = $res3->fetch_assoc()) {
    $reco[] = $row;
    if ($row['total'] > $max3) $max3 = $row['total'];
}

$sql = "SELECT suggestion FROM table_questionnaire WHERE suggestion != ''";
$result = $conn->query($sql);
$suggestions = [];
while ($row = $result->fetch_assoc()) {
    $suggestions[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard_Questionnaire</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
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
        h1 { text-align: center; margin: 20px; }
        .container {
            display: flex;
            gap: 20px;
            padding: 20px;
            flex-wrap: nowrap;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 32%;
            box-shadow: 0 0 10px #ccc;
        }
        .bar-bg {
            background: #ddd;
            width: 100%;
            height: 18px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .bar { height: 18px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #333; color: white; }
        .full-card { width: calc(100% - 40px); margin: 20px; }
        @media(max-width:900px) {
            .container { flex-wrap: wrap; }
            .card { width: 100%; }
        }
    </style>
</head>
<body>
    <?php include("header.php"); ?>

    <div class="container">
        <div class="card">
            <h3>Quel service avez-vous utilisé ?</h3>
            <?php foreach ($service as $s) {
                $width = $max1 > 0 ? ($s['total'] / $max1) * 100 : 0;
            ?>
                <p><?= $s['service'] ?> (<?= $s['total'] ?>)</p>
                <div class="bar-bg">
                    <div class="bar" style="width:<?= $width ?>%; background:#2196F3;"></div>
                </div>
            <?php } ?>
        </div>

        <div class="card">
            <h3>Qu'est-ce qui vous a plu ?</h3>
            <?php foreach ($points as $label => $total) {
                $width = $max2 > 0 ? ($total / $max2) * 100 : 0;
            ?>
                <p><?= $label ?> (<?= $total ?>)</p>
                <div class="bar-bg">
                    <div class="bar" style="width:<?= $width ?>%; background:#FF9800;"></div>
                </div>
            <?php } ?>
        </div>

        <div class="card">
            <h3>Recommanderiez-vous SahTech à un proche ?</h3>
            <?php foreach ($reco as $r) {
                $width = $max3 > 0 ? ($r['total'] / $max3) * 100 : 0;
            ?>
                <p style="display:flex; justify-content:space-between;">
                    <span><?= $r['recommandation'] ?></span>
                    <span>(<?= $r['total'] ?>)</span>
                </p>
                <div class="bar-bg">
                    <div class="bar" style="width:<?= $width ?>%; background:#4CAF50;"></div>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="card full-card">
        <h3>Suggestions des utilisateurs</h3>
        <table>
            <tr><th>Suggestion</th></tr>
            <?php if (count($suggestions) > 0) { ?>
                <?php foreach ($suggestions as $s) { ?>
                    <tr><td><?= htmlspecialchars($s['suggestion']) ?></td></tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td>Aucune suggestion disponible</td></tr>
            <?php } ?>
        </table>
    </div>

    <?php include("footer.php"); ?>
</body>
</html>