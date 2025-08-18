<?php
// Contrôleur pour l'authentification admin
class AuthController {
    public function login() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Admin.php';
        $config = include(__DIR__ . '/../config.php');
        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $adminModel = new Admin($pdo);
            $admin = $adminModel->findByUsername($username);
            if ($admin && password_verify($password, $admin['password'])) {
                // Authentification réussie : on retourne aussi le flag super_admin
                echo json_encode([
                    "success" => true,
                    "message" => "Connexion réussie",
                    "super_admin" => (bool)$admin['super_admin']
                ]);
            } else {
                http_response_code(401);
                echo json_encode(["success" => false, "message" => "Identifiants invalides"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}
