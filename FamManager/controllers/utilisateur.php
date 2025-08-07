<?php
session_start(); // Nécessaire pour les messages d'erreur
require_once __DIR__ . '/../models/Utilisateur.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $role = $_POST['role'] ?? 'utilisateur';

    $result = Utilisateur::create($nom, $email, $mot_de_passe, $role);

    if ($result === true) {
        $_SESSION['success'] = " Inscription réussie.";
        header("Location: ../views/registre.php");
        exit();
    } elseif ($result === "MAX_ADMIN_REACHED") {
        $_SESSION['error'] = " Impossible d’ajouter un troisième administrateur.";
        header("Location: ../views/registre.php");
        exit();
    } else {
        $_SESSION['error'] = " Une erreur est survenue lors de l'inscription.";
        header("Location: ../views/registre.php");
        exit();
    }
}
