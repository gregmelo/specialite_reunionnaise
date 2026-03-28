<?php
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';
require_once __DIR__ . '/../models/Admin.php';

class AuthController {
    public function login() {
        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';

        try {
            $pdo = Database::getInstance();
            $adminModel = new Admin($pdo);
            $admin = $adminModel->findByUsername($username);

            if ($admin && password_verify($password, $admin['password'])) {
                AuthHelper::login($admin);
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
            echo json_encode(["error" => "Une erreur est survenue lors de la connexion."]);
        }
    }

    public function logout() {
        AuthHelper::logout();
        echo json_encode(["success" => true]);
    }

    public function status() {
        echo json_encode([
            "isAuthenticated" => AuthHelper::isAuthenticated(),
            "super_admin" => AuthHelper::isSuperAdmin()
        ]);
    }
}

