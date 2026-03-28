<?php
class AuthHelper {
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            // Secure session settings
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            // ini_set('session.cookie_secure', 1); // Enable if HTTPS is available
            session_start();
        }
    }

    public static function login($adminData) {
        self::startSession();
        $_SESSION['admin_id'] = $adminData['id'];
        $_SESSION['username'] = $adminData['username'];
        $_SESSION['super_admin'] = (bool)$adminData['super_admin'];
        $_SESSION['last_activity'] = time();
    }

    public static function logout() {
        self::startSession();
        $_SESSION = array();
        session_destroy();
    }

    public static function isAuthenticated() {
        self::startSession();
        if (!isset($_SESSION['admin_id'])) {
            return false;
        }

        // Session timeout (e.g., 2 hours)
        if (time() - $_SESSION['last_activity'] > 7200) {
            self::logout();
            return false;
        }
        $_SESSION['last_activity'] = time();
        return true;
    }

    public static function isSuperAdmin() {
        return self::isAuthenticated() && !empty($_SESSION['super_admin']);
    }

    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            http_response_code(401);
            echo json_encode(['error' => 'Non autorisé. Veuillez vous connecter.']);
            exit;
        }
    }

    public static function requireSuperAdmin() {
        self::requireAuth();
        if (!self::isSuperAdmin()) {
            http_response_code(403);
            echo json_encode(['error' => 'Accès refusé. Droits super-admin requis.']);
            exit;
        }
    }
}
