<?php
require __DIR__ . '/../models/Database.php';

$pdo = Database::pdo();

$pdo->exec("

CREATE TABLE IF NOT EXISTS users (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT NOT NULL,
    email        TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    role         TEXT NOT NULL DEFAULT 'agent' CHECK (role IN ('agent', 'admin')),
    actif        INTEGER NOT NULL DEFAULT 1,
    created_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS types_bien (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS biens (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users(id),
    type_id    INTEGER NOT NULL REFERENCES types_bien(id),
    titre      TEXT NOT NULL,
    adresse    TEXT NOT NULL,
    ville      TEXT NOT NULL,
    surface    REAL NOT NULL,
    prix       REAL NOT NULL,
    statut     TEXT NOT NULL DEFAULT 'disponible'
               CHECK (statut IN ('disponible', 'reserve', 'vendu')),
    deleted_at TEXT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NULL
);

CREATE TABLE IF NOT EXISTS tentatives_connexion (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    email      TEXT NOT NULL,
    ip         TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categorie (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    nom         TEXT NOT NULL UNIQUE,
    description TEXT NULL,
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produit (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id      INTEGER NOT NULL REFERENCES users(id),
    categorie_id INTEGER NOT NULL REFERENCES categorie(id),
    titre        TEXT NOT NULL,
    description  TEXT NOT NULL,
    adresse      TEXT NULL,
    ville        TEXT NULL,
    prix         REAL NOT NULL,
    unite_prix   TEXT NOT NULL DEFAULT 'mois'
                 CHECK (unite_prix IN ('jour', 'semaine', 'mois')),
    statut       TEXT NOT NULL DEFAULT 'disponible'
                 CHECK (statut IN ('disponible', 'reserve', 'loue', 'indisponible')),
    deleted_at   TEXT NULL,
    created_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TEXT NULL
);

");

$pdo->exec("
CREATE TABLE IF NOT EXISTS journal_actions (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users(id),
    action     TEXT NOT NULL,
    bien_id    INTEGER NULL,
    details    TEXT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS historique_statuts (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    bien_id        INTEGER NOT NULL REFERENCES biens(id),
    ancien_statut  TEXT NULL,
    nouveau_statut TEXT NOT NULL,
    user_id        INTEGER NOT NULL REFERENCES users(id),
    created_at     TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_historique_bien
ON historique_statuts(bien_id);
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS orders (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users(id),
    status     TEXT NOT NULL DEFAULT 'draft'
               CHECK (status IN ('draft', 'validated', 'delivered', 'cancelled')),
    total      REAL NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS order_lines (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id   INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    bien_id    INTEGER NOT NULL REFERENCES biens(id),
    quantity   INTEGER NOT NULL CHECK (quantity > 0),
    unit_price REAL NOT NULL CHECK (unit_price >= 0)
);
");

$types = ['Appartement', 'Maison', 'Terrain', 'Local commercial'];

$stmt = $pdo->prepare('INSERT OR IGNORE INTO types_bien (nom) VALUES (?)');

foreach ($types as $type) {
    $stmt->execute([$type]);
}

$categories = [
    'Maison',
    'Appartement',
    'Terrain',
    'Local commercial',
    'Véhicule',
    'Matériel informatique',
    'Matériel événementiel',
    'Autre'
];

$stmt = $pdo->prepare('INSERT OR IGNORE INTO categorie (nom) VALUES (?)');

foreach ($categories as $categorie) {
    $stmt->execute([$categorie]);
}

echo "Base à jour : storage/immogest.sqlite\n";