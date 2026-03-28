<?php
// routes.php : point d'entrée des routes backend
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');

require_once __DIR__ . '/helpers/AuthHelper.php';

// CORS Configuration
$origin = $_SERVER['HTTP_ORIGIN'] ?? 'http://localhost:5173'; // Vite default
header("Access-Control-Allow-Origin: $origin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

// Permet de servir les fichiers du dossier uploads en statique via /api/uploads
if (preg_match('#^/api/uploads/(.+)$#', $_SERVER['REQUEST_URI'], $matches)) {
    $filename = urldecode($matches[1]);
    $file = __DIR__ . '/uploads/' . $filename;
    if (file_exists($file)) {
        $mime = mime_content_type($file);
        header('Content-Type: ' . $mime);
        header('Cache-Control: public, max-age=86400');
        readfile($file);
        exit;
    } else {
        http_response_code(404);
        echo 'Fichier non trouvé : ' . $file;
        exit;
    }
}

require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/GalleryController.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/AdminController.php';
require_once __DIR__ . '/controllers/UploadController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($uri) {
        case '/api/products':
            $controller = new ProductController();
            if ($method === 'GET') $controller->index();
            elseif ($method === 'POST') $controller->store();
            elseif ($method === 'PUT') $controller->update();
            elseif ($method === 'DELETE') $controller->delete();
            break;
        case '/api/gallery':
            $controller = new GalleryController();
            if ($method === 'GET') $controller->index();
            elseif ($method === 'POST') $controller->store();
            elseif ($method === 'DELETE') $controller->delete();
            break;
        case '/api/upload':
            $controller = new UploadController();
            if ($method === 'POST') $controller->handle();
            break;
        case '/api/login':
            $controller = new AuthController();
            if ($method === 'POST') $controller->login();
            break;
        case '/api/logout':
            $controller = new AuthController();
            if ($method === 'POST') $controller->logout();
            break;
        case '/api/auth-status':
            $controller = new AuthController();
            if ($method === 'GET') $controller->status();
            break;
        case '/api/admins':
            $controller = new AdminController();
            if ($method === 'GET') $controller->index();
            elseif ($method === 'POST') $controller->store();
            elseif ($method === 'PUT') $controller->update();
            elseif ($method === 'DELETE') $controller->delete();
            break;
        default:
            http_response_code(404);
            echo json_encode(['error' => 'Route non trouvée']);
            break;
    }
} catch (Throwable $e) {
    error_log("Fata Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur interne du serveur', 'message' => $e->getMessage()]);
}

