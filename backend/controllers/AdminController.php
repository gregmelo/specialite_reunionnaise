<?php
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';

class AdminController {
    public function index() {
        AuthHelper::requireSuperAdmin();
        try {
            $pdo = Database::getInstance();
            $stmt = $pdo->query('SELECT id, username, super_admin FROM admin');
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['admins' => $admins]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => "Erreur lors de la récupération des administrateurs."]);
        }
    }

    public function store() {
        AuthHelper::requireSuperAdmin();
        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        $super_admin = !empty($input['super_admin']) ? 1 : 0;

        if (!$username || !$password) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs requis manquants']);
            return;
        }
        try {
            $pdo = Database::getInstance();
            $stmt = $pdo->prepare('INSERT INTO admin (username, password, super_admin) VALUES (?, ?, ?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $super_admin]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => "Erreur lors de la création de l'administrateur."]);
        }
    }

    public function update() {
        AuthHelper::requireSuperAdmin();
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
        $username = $input['username'] ?? null;
        $password = $input['password'] ?? null;
        $super_admin = isset($input['super_admin']) ? (int)$input['super_admin'] : null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID requis']);
            return;
        }
        try {
            $pdo = Database::getInstance();
            $fields = [];
            $params = [];
            if ($username !== null) {
                $fields[] = 'username = ?';
                $params[] = $username;
            }
            if ($password !== null && $password !== '') {
                $fields[] = 'password = ?';
                $params[] = password_hash($password, PASSWORD_DEFAULT);
            }
            if ($super_admin !== null) {
                $fields[] = 'super_admin = ?';
                $params[] = $super_admin;
            }
            if (empty($fields)) {
                http_response_code(400);
                echo json_encode(['error' => 'Aucune donnée à mettre à jour']);
                return;
            }
            $params[] = $id;
            $sql = 'UPDATE admin SET ' . implode(', ', $fields) . ' WHERE id = ?';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => "Erreur lors de la mise à jour de l'administrateur."]);
        }
    }

    public function delete() {
        AuthHelper::requireSuperAdmin();
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID requis']);
            return;
        }
        try {
            $pdo = Database::getInstance();
            $stmt = $pdo->prepare('DELETE FROM admin WHERE id = ?');
            $stmt->execute([$id]);

            // If deleting self, logout
            if (session_status() === PHP_SESSION_ACTIVE && $_SESSION['admin_id'] == $id) {
                AuthHelper::logout();
            }

            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => "Erreur lors de la suppression de l'administrateur."]);
        }
    }
}

