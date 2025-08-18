<?php
// Contrôleur pour la gestion de la galerie
class GalleryController {
    public function index() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Gallery.php';
        $config = include(__DIR__ . '/../config.php');
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $galleryModel = new Gallery($pdo);
            $images = $galleryModel->all();
            echo json_encode(["images" => $images]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
    public function store() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Gallery.php';
        $config = include(__DIR__ . '/../config.php');
        try {
            $pdo = new PDO(
                "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
                $config['db_user'],
                $config['db_pass']
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $galleryModel = new Gallery($pdo);

            // Gestion upload fichier
            if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $filename = uniqid('img_') . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $url = '/uploads/' . $filename;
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
            $id = $galleryModel->create($input);
            echo json_encode(["success" => true, "id" => $id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function delete() {
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../models/Gallery.php';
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
            $galleryModel = new Gallery($pdo);
            $ok = $galleryModel->delete($id);
            echo json_encode(["success" => $ok]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}
