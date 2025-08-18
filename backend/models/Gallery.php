<?php
// Modèle Gallery.php
class Gallery {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function all() {
        $stmt = $this->pdo->query('SELECT * FROM galerie ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->pdo->prepare('INSERT INTO galerie (url, titre) VALUES (?, ?)');
        $stmt->execute([
            $data['url'],
            $data['titre']
        ]);
        return $this->pdo->lastInsertId();
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare('DELETE FROM galerie WHERE id=?');
        return $stmt->execute([$id]);
    }
}
