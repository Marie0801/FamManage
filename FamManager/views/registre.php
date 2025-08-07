<?php
session_start();
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription - FamManager</title>
  <link rel="stylesheet" href="../styles/style.css">
  <script src="../styles/scripts.js"></script>
</head>
<body>
  <!-- Zone d'affichage des messages -->
  <?php if ($error): ?>
  <div id="errorModal" class="modal">
    <div class="modal-content">
      <p><?= htmlspecialchars($error) ?></p>
      <button onclick="closeModal()">OK</button>
    </div>
  </div>
<?php endif; ?>

  <h2 style="text-align:center">Inscription - FamManager</h2>

  <form action="../controllers/utilisateur.php" method="POST">
    <input type="text" name="nom" placeholder="Nom complet" required>
    <input type="email" name="email" placeholder="Adresse email" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    
    <select name="role">
      <option value="utilisateur">Utilisateur</option>
      <option value="admin">Administrateur</option>
    </select>

    <button type="submit">S'inscrire</button>
  </form>
  <p>avez-vous de comptes? <a href="login.php">connectez-vous</a></p>
</body>
</html>
