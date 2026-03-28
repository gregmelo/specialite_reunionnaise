<?php
require_once __DIR__ . '/helpers/Database.php';
try {
    $pdo = Database::getInstance();
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables : " . implode(", ", $tables);
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
