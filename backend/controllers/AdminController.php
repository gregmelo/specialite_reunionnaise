<?php
// Contrôleur pour la gestion des administrateurs
class AdminController {
    public function index() {
        require_once __DIR__ . '/../config.php';
        $config = include(__DIR__ . '/../config.php');
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->query('SELECT id, username, super_admin FROM admin');
            $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['admins' => $admins]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    public function store() {
        require_once __DIR__ . '/../config.php';
        $config = include(__DIR__ . '/../config.php');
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
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('INSERT INTO admin (username, password, super_admin) VALUES (?, ?, ?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), $super_admin]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function update() {
        require_once __DIR__ . '/../config.php';
        $config = include(__DIR__ . '/../config.php');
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
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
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
            // LOG : dump SQL et params dans un fichier
            file_put_contents(__DIR__ . '/../logs_admin_update.txt',
                date('Y-m-d H:i:s') . "\nSQL: $sql\nParams: " . var_export($params, true) . "\n\n",
                FILE_APPEND
            );
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            // LOG : dump erreur complète dans un fichier
            file_put_contents(__DIR__ . '/../logs_admin_update.txt',
                date('Y-m-d H:i:s') . "\nERREUR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n",
                FILE_APPEND
            );
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function delete() {
        require_once __DIR__ . '/../config.php';
        $config = include(__DIR__ . '/../config.php');
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID requis']);
            return;
        }
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('DELETE FROM admin WHERE id = ?');
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
