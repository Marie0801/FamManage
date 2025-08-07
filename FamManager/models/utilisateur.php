<?php
require_once __DIR__ . '/../config/configuration.php';

class Utilisateur {
    public static function create($nom, $email, $mot_de_passe, $role) {
        $pdo = Database::connect();

        // Vérifier s'il y a déjà deux admins
        if ($role === 'admin') {
            $check = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin'");
            $check->execute();
            $nb_admins = $check->fetchColumn();

            if ($nb_admins >= 2) {
                return "MAX_ADMIN_REACHED";  // signaler que la limite est atteinte
            }
        }

        $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$nom, $email, $mot_de_passe, $role]);
    }
}



?>
