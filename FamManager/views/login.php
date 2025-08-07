<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - FamManager</title>
  <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
  <h2>Connexion</h2>
  <form action="../controllers/login.php" method="POST">
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br>
    <button type="submit">Se connecter</button>
  </form>
  <p>vous n'avez pas de comptes? <a href="registre.php">Inscrivez-vous</a></p>
</body>
</html>
