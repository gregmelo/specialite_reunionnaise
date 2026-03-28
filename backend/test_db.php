<?php
require_once __DIR__ . '/helpers/Database.php';
try {
    $pdo = Database::getInstance();
    echo "Connexion réussie !";
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
