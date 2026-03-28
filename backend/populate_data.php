<?php
require_once __DIR__ . '/helpers/Database.php';

try {
    $pdo = Database::getInstance();

    // 1. Ajout de la colonne catégorie si elle n'existe pas
    try {
        $pdo->exec("ALTER TABLE produit ADD COLUMN categorie VARCHAR(50) AFTER nom");
    } catch (Exception $e) {}

    // 2. Nettoyage
    $pdo->exec("DELETE FROM produit");

    // 3. Insertion des Amuses-bouches
    $apero = [
        [
            'nom' => 'Le Bouchon',
            'categorie' => 'Amuse-bouche',
            'description' => 'Bouchée vapeur (poulet ou porc).',
            'details' => "Farce poulet ou porc. Réchauffage : 10-15 min au cuiseur vapeur sans décongélation. Tarifs : 8.00€ les 10 / 20.00€ les 25.",
            'prix' => 8.00,
            'image' => '/api/uploads/La_gamme_apéro.webp'
        ],
        [
            'nom' => 'Le Samoussa',
            'categorie' => 'Amuse-bouche',
            'description' => 'Beignet triangulaire croustillant.',
            'details' => "Farces : porc, poulet, jambon/fromage, surimi ou thon. Cuisson : friture jusqu'à dorure. Tarifs : 8.00€ les 10 / 20.00€ les 25.",
            'prix' => 8.00,
            'image' => '/api/uploads/La_gamme_apéro.webp'
        ],
        [
            'nom' => 'Le Nems',
            'categorie' => 'Amuse-bouche',
            'description' => 'Beignet en rouleau (porc ou poulet).',
            'details' => "Galette de riz, farce porc ou poulet. Réchauffage : 15-20 min au four à 180°. Tarif : 13.00€ les 10 pièces.",
            'prix' => 13.00,
            'image' => '/api/uploads/La_gamme_apéro.webp'
        ],
        [
            'nom' => 'Le Bonbon Piment',
            'categorie' => 'Amuse-bouche',
            'description' => 'Spécialité typique aux pois du cap.',
            'details' => "Pois du cap, épices et piment (ou sans). Réchauffage : 15 min au four. Tarifs : 8.00€ les 10 / 20.00€ les 25.",
            'prix' => 8.00,
            'image' => '/api/uploads/La_gamme_apéro.webp'
        ]
    ];

    // 4. Insertion des Plats
    $plats = [
        [
            'nom' => 'Rougail Saucisse',
            'categorie' => 'Plat',
            'description' => 'Plat emblématique de l’île de la Réunion.',
            'details' => "Saucisses en rondelles, tomates, ail, oignons et épices réunionnaises.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€",
            'prix' => 12.00,
            'image' => '/api/uploads/rougail_saucisse1.webp'
        ],
        [
            'nom' => 'Carry Poulet',
            'categorie' => 'Plat',
            'description' => 'Morceaux de poulet parfumés aux épices.',
            'details' => "Poulet, oignons, ail et épices réunionnaises.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€",
            'prix' => 12.00,
            'image' => '/api/uploads/carry_poulet.webp'
        ],
        [
            'nom' => 'Shop Suey',
            'categorie' => 'Plat',
            'description' => 'Escalope (poulet/porc) et légumes croquants.',
            'details' => "Escalope accompagnée de carottes, champignons noirs, poivrons, brocolis.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€",
            'prix' => 12.00,
            'image' => '/api/uploads/Shop_suey_poulet.webp'
        ],
        [
            'nom' => 'Carry Porc',
            'categorie' => 'Plat',
            'description' => 'Porc, curcuma et épices locales.',
            'details' => "Porc mijoté avec oignons, ail, curcuma et épices.\nOptions :\n- Viande uniquement : 9.50€\n- Riz, haricots/lentilles + viande : 12.00€",
            'prix' => 12.00,
            'image' => '/api/uploads/carry_porc.webp'
        ],
        [
            'nom' => 'Riz Cantonnais Réunionnais',
            'categorie' => 'Plat',
            'description' => 'Riz sauté complet aux saveurs locales.',
            'details' => "Crevettes, jambon, oeufs, champignons, lardons, sauce soja et persil.",
            'prix' => 12.00,
            'image' => '/api/uploads/riz_cantonnais.webp'
        ],
        [
            'nom' => 'Zembrocal',
            'categorie' => 'Plat',
            'description' => 'Riz jaune traditionnel au curcuma.',
            'details' => "Riz jaune, curcuma, pomme de terre et divers épices réunionnaises.",
            'prix' => 5.00,
            'image' => '/api/uploads/zembrocal_pomme_de_terre.webp'
        ]
    ];

    $stmt = $pdo->prepare("INSERT INTO produit (nom, categorie, description, details, prix, image) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($apero as $p) {
        $stmt->execute([$p['nom'], $p['categorie'], $p['description'], $p['details'], $p['prix'], $p['image']]);
    }
    foreach ($plats as $p) {
        $stmt->execute([$p['nom'], $p['categorie'], $p['description'], $p['details'], $p['prix'], $p['image']]);
    }

    echo "Données catégorisées avec succès !";

} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
