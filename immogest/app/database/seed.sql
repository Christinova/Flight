-- Données de référence. Ce fichier est rejouable sans dupliquer les lignes.
-- Les comptes de démonstration sont créés avec des mots de passe hachés par
-- `php app/database/seed_proprietaires.php` (ne pas stocker de mots de passe
-- en clair dans un fichier SQL).

INSERT OR IGNORE INTO types_bien (nom) VALUES
    ('Appartement'),
    ('Maison'),
    ('Terrain'),
    ('Local commercial');

INSERT OR IGNORE INTO categorie (nom) VALUES
    ('Maison'),
    ('Appartement'),
    ('Terrain'),
    ('Local commercial'),
    ('Véhicule'),
    ('Matériel informatique'),
    ('Matériel événementiel'),
    ('Autre');
