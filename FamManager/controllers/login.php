<?php
session_start();
require_once __DIR__ . '/../models/Auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    $user = Auth::login($email, $mot_de_passe);
    if ($user) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'role' => $user['role']
        ];
        header("Location: ../views/acceuil.php");
        exit();
    } else {
        echo "❌ Email ou mot de passe incorrect.";
    }
}
