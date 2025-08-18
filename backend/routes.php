<?php
// routes.php : point d'entrée des routes backend

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Permet de servir les fichiers du dossier uploads en statique
if (preg_match('#^/uploads/(.+)$#', $_SERVER['REQUEST_URI'], $matches)) {
    $file = __DIR__ . '/uploads/' . $matches[1];
    if (file_exists($file)) {
        $mime = mime_content_type($file);
        header('Content-Type: ' . $mime);
        readfile($file);
        exit;
    } else {
        http_response_code(404);
        echo 'Fichier non trouvé';
        exit;
    }
}



require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/GalleryController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/UploadsController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($uri) {
    case '/api/products':
        $controller = new ProductController();
        if ($method === 'GET') {
            $controller->index();
        } elseif ($method === 'POST') {
            $controller->store();
        } elseif ($method === 'PUT') {
            $controller->update();
        } elseif ($method === 'DELETE') {
            $controller->delete();
        }
        break;
    case '/api/gallery':
        $controller = new GalleryController();
        if ($method === 'GET') {
            $controller->index();
        } elseif ($method === 'POST') {
            $controller->store();
        } elseif ($method === 'DELETE') {
            $controller->delete();
        }
        break;
    case '/api/login':
        $controller = new AuthController();
        if ($method === 'POST') {
            $controller->login();
        }
        break;
    case '/api/admins':
        $controller = new AdminController();
        if ($method === 'GET') {
            $controller->index();
        } elseif ($method === 'POST') {
            $controller->store();
        } elseif ($method === 'PUT') {
            $controller->update();
        } elseif ($method === 'DELETE') {
            $controller->delete();
        }
        break;
            case '/api/uploads':
        $controller = new UploadsController();
        if ($method === 'GET') {
            $controller->index();
        }
        break;
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Route non trouvée']);
        break;
}
