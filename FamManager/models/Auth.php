<?php
require_once __DIR__ . '/../config/configuration.php';

class Auth {
    public static function login($email, $mot_de_passe) {
        $pdo = Database::connect();
        $sql = "SELECT * FROM utilisateurs WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            return $user;
        }
        return false;
    }
}
