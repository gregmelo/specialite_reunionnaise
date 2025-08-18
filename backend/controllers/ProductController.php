<?php
// Contrôleur pour la gestion des produits
class ProductController {
    public function index() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Product.php';
        $config = include(__DIR__ . '/../config.php');
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $productModel = new Product($pdo);
            $produits = $productModel->all();
            echo json_encode(["produits" => $produits]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
    public function store() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Product.php';
        $config = include(__DIR__ . '/../config.php');
        $input = json_decode(file_get_contents('php://input'), true);
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $productModel = new Product($pdo);
            $id = $productModel->create($input);
            echo json_encode(["success" => true, "id" => $id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function update() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Product.php';
        $config = include(__DIR__ . '/../config.php');
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID manquant"]);
            return;
        }
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $productModel = new Product($pdo);
            $ok = $productModel->update($id, $input);
            echo json_encode(["success" => $ok]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function delete() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Product.php';
        $config = include(__DIR__ . '/../config.php');
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID manquant"]);
            return;
        }
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $productModel = new Product($pdo);
            $ok = $productModel->delete($id);
            echo json_encode(["success" => $ok]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}
