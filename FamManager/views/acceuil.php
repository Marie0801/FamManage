<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../views/login.php");
    exit();
}

$nom = htmlspecialchars($_SESSION['user']['nom']);
$role = $_SESSION['user']['role'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>FamManager - Tableau de bord</title>
  <link rel="stylesheet" href="../styles/style.css">
  <style>
    
  </style>
</head>
<body>

<header>
  <h2>FamManager - Bienvenue, <?= $nom ?></h2>
  <p>Rôle : <?= $role ?></p>
</header>

<div class="container">
  <div class="welcome">
    <h3> Que souhaitez-vous faire ?</h3>
  </div>

  <div class="links">
    <a href="../views/besoins/ajouterBesoin.php" class="link-box">Ajouter un besoin</a>
    <a href="../views/besoins/listeBesoins.php" class="link-box"> Voir mes besoins</a>
    <a href="../views/localisations/envoyerLocalisation.php" class="link-box">Envoyer ma localisation</a>

    <?php if ($role === 'admin'): ?>
      <a href="../views/finances/revenus.php" class="link-box"> Gérer les finances</a>
      <a href="../views/localisations/affichageLocalisation.php" class="link-box">voir les localisation</a>
      <?php endif; ?>
        <div class="link-box">
            <p><a href="../controllers/logout.php"> Se déconnecter</a></p>
        </div>
  </div>
 

  
</div>

</body>
</html>
