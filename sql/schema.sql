CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);
INSERT INTO categorie (nom)
VALUES ('Men''s'),
    ('Women''s'),
    ('Kid''s');
PRAGMA foreign_keys = ON;
CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL,
    description TEXT,
    note INTEGER CHECK (
        note BETWEEN 1 AND 5
    ),
    photo TEXT,
    categorie_id INTEGER,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);
INSERT INTO produit (
        nom,
        prix,
        description,
        note,
        photo,
        categorie_id
    )
VALUES -- Men
    (
        'Chemise classique',
        45.00,
        'Chemise en coton, coupe droite, idéale au quotidien.',
        5,
        'men-01.jpg',
        1
    ),
    (
        'Veste en jean',
        89.90,
        'Veste en jean délavé, doublure légère.',
        4,
        'men-02.jpg',
        1
    ),
    (
        'Polo sport',
        32.50,
        'Polo respirant pour le sport et les loisirs.',
        3,
        'men-03.jpg',
        1
    ),
    -- Women
    (
        'Robe d''été',
        59.00,
        'Robe légère à fleurs, parfaite pour l''été.',
        5,
        'women-01.jpg',
        2
    ),
    (
        'Blouse élégante',
        42.00,
        'Blouse fluide en viscose.',
        4,
        'women-02.jpg',
        2
    ),
    (
        'Jupe plissée',
        38.90,
        'Jupe midi plissée, taille élastiquée.',
        4,
        'women-03.jpg',
        2
    ),
    -- Kids
    (
        'T-shirt imprimé',
        15.00,
        'T-shirt en coton doux avec motif coloré.',
        4,
        'kids-01.jpg',
        3
    ),
    (
        'Short de plage',
        18.50,
        'Short séchage rapide pour enfant.',
        3,
        'kids-02.jpg',
        3
    ),
    (
        'Sweat à capuche',
        29.90,
        'Sweat chaud avec poche kangourou.',
        5,
        'kids-03.jpg',
        3
    );