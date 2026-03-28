<?php
// Modèle Product.php
class Product {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function all() {
        $stmt = $this->pdo->query('SELECT * FROM produit ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->pdo->prepare('INSERT INTO produit (nom, categorie, description, details, prix, image) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['nom'],
            $data['categorie'] ?? 'Plat',
            $data['description'],
            $data['details'] ?? '',
            $data['prix'],
            $data['image']
        ]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare('UPDATE produit SET nom=?, categorie=?, description=?, details=?, prix=?, image=? WHERE id=?');
        return $stmt->execute([
            $data['nom'],
            $data['categorie'] ?? 'Plat',
            $data['description'],
            $data['details'] ?? '',
            $data['prix'],
            $data['image'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare('DELETE FROM produit WHERE id=?');
        return $stmt->execute([$id]);
    }
}
