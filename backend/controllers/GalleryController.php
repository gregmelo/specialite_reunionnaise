<?php
require_once __DIR__ . '/../helpers/Database.php';
require_once __DIR__ . '/../helpers/AuthHelper.php';
require_once __DIR__ . '/../models/Gallery.php';

class GalleryController {
    public function index() {
        try {
            $pdo = Database::getInstance();
            $galleryModel = new Gallery($pdo);
            $images = $galleryModel->all();
            echo json_encode(["images" => $images]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors de la récupération de la galerie."]);
        }
    }

    public function store() {
        AuthHelper::requireAuth();
        try {
            $pdo = Database::getInstance();
            $galleryModel = new Gallery($pdo);

            // Gestion upload fichier
            if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $filename = uniqid('img_') . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $url = '/api/uploads/' . $filename; // On passe par la route backend
                    $titre = $_POST['titre'] ?? '';
                    $id = $galleryModel->create(['url' => $url, 'titre' => $titre]);
                    echo json_encode(["success" => true, "id" => $id, "url" => $url]);
                    return;
                } else {
                    http_response_code(500);
                    echo json_encode(["error" => "Erreur lors de l'upload"]);
                    return;
                }
            }

            // Cas ajout par URL
            $input = json_decode(file_get_contents('php://input'), true);
            if ($input) {
                $id = $galleryModel->create($input);
                echo json_encode(["success" => true, "id" => $id]);
            } else {
                http_response_code(400);
                echo json_encode(["error" => "Données manquantes"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors de l'ajout à la galerie."]);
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
            $galleryModel = new Gallery($pdo);
            $ok = $galleryModel->delete($id);
            echo json_encode(["success" => $ok]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur lors de la suppression de l'image."]);
        }
    }
}

