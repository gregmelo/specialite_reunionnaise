<?php
// Contrôleur pour lister les fichiers du dossier uploads
class UploadsController {
    public function index() {
        $dir = __DIR__ . '/../uploads/';
        $files = [];
        if (is_dir($dir)) {
            foreach (scandir($dir) as $file) {
                if ($file !== '.' && $file !== '..' && !is_dir($dir . $file)) {
                    $files[] = $file;
                }
            }
        }
        echo json_encode(['files' => $files]);
    }
}
