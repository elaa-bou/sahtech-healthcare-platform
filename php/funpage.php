<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Memory Médical - SahTech</title>
    <link rel="stylesheet" href="../css/general.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/funpage.css">
    <link rel="stylesheet" href="../css/contenu.css">
    <link rel="stylesheet" href="../css/footer.css">
    <link rel="stylesheet" href="../css/style11.css">
    <link rel="icon" href="../uploads/icon_projet.jpeg">
    <script src="../javascript/funpage.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital@0;1&display=swap" rel="stylesheet">
    
    <style>
        body {
             margin: 0;
             font-weight: 600;
             background-color: rgb(233, 243, 243);
            font-family:Poppins, sans-serif;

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
</head>

<body>

    <!-- APPEL a la page header -->
    <?php include("header.php"); ?>
<section class="contenu">
 <div class="title_fun">
    <h1>🧠 Memory <span>Médical</span></h1>
    <p>SahTech · Associe les paires de médicaments</p>
 </div>

 <div class="cases_fun">
    <div class="box">
       <div class="label">Coups</div>
       <div id="coups_value">0</div>
    </div>
    <div class="box">
       <div class="label">Paires</div>
       <div id="nbr_pairs">0 / 8</div>
    </div>
 </div>
 
 <div id="message"> 👀 Memoriser les Cartes !</div>

 <div class="game_part">
   <div id="game">
   
     
   </div>
    
 </div>
 <button class=" btn-primary" style="margin-top:15px;margin-bottom:15px ;"onclick="restart()">Recommencer</button>
</section>
    <!-- APPEL a la page footer -->
    <?php include("footer.php"); ?>
</body>