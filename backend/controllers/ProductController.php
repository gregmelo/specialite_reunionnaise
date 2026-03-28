<?php
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    public function index() {
        try {
            $pdo = Database::getInstance();
            $productModel = new Product($pdo);
            $produits = $productModel->all();
            echo json_encode(["produits" => $produits]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors de la récupération des produits."]);
        }
    }

    public function store() {
        AuthHelper::requireAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        try {
            $pdo = Database::getInstance();
            $productModel = new Product($pdo);
            $id = $productModel->create($input);
            echo json_encode(["success" => true, "id" => $id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors de la création du produit."]);
        }
    }

    public function update() {
        AuthHelper::requireAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID manquant"]);
            return;
        }
        try {
            $pdo = Database::getInstance();
            $productModel = new Product($pdo);
            $ok = $productModel->update($id, $input);
            echo json_encode(["success" => $ok]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors de la mise à jour du produit."]);
        }
    }

    public function delete() {
        AuthHelper::requireAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID manquant"]);
            return;
        }
        try {
            $pdo = Database::getInstance();
            $productModel = new Product($pdo);
            $ok = $productModel->delete($id);
            echo json_encode(["success" => $ok]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors de la suppression du produit."]);
        }
    }
}

