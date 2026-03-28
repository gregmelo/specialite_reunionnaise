<?php
require_once __DIR__ . '/../helpers/AuthHelper.php';

class UploadController {
    public function handle() {
        AuthHelper::requireAuth();

        if (empty($_FILES['image'])) {
            http_response_code(400);
            echo json_encode(["error" => "Aucun fichier reçu"]);
            return;
        }

        $file = $_FILES['image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            http_response_code(500);
            echo json_encode(["error" => "Erreur d'upload : " . $file['error']]);
            return;
        }

        // Validation basique (extensions autorisées)
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            http_response_code(400);
            echo json_encode(["error" => "Format non supporté (jpg, png, webp uniquement)"]);
            return;
        }

        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        // Nom de fichier propre (on remplace les espaces)
        $cleanName = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
        $filename = uniqid('up_') . '_' . $cleanName . '.' . $ext;
        $targetFile = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $url = '/api/uploads/' . $filename;
            echo json_encode(["success" => true, "url" => $url]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Impossible d'enregistrer le fichier sur le serveur"]);
        }
    }
}
