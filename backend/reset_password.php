<?php
require_once __DIR__ . '/helpers/Database.php';
require_once __DIR__ . '/models/Admin.php';

try {
    $pdo = Database::getInstance();
    $adminModel = new Admin($pdo);
    
    $username = 'admin';
    $password = 'admin123!';
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if exists
    $stmt = $pdo->prepare("SELECT id FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        $stmt = $pdo->prepare("UPDATE admin SET password = ?, super_admin = 1 WHERE id = ?");
        $stmt->execute([$hashed, $admin['id']]);
        echo "Mot de passe mis à jour pour 'admin'. Nouveau MDP : $password\n";
    } else {
        $stmt = $pdo->prepare("INSERT INTO admin (username, password, super_admin) VALUES (?, ?, 1)");
        $stmt->execute([$username, $hashed]);
        echo "Compte 'admin' créé. MDP : $password\n";
    }
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
