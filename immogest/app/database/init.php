<?php

require_once __DIR__ . '/../models/Database.php';

$pdo = Database::getConnection();

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        mot_de_passe TEXT NOT NULL,
        role TEXT DEFAULT 'agent',
        actif INTEGER NOT NULL DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS tentatives_connexion (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT NOT NULL,
        ip TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS biens (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titre TEXT NOT NULL,
        description TEXT,
        type_bien TEXT NOT NULL,
        statut TEXT DEFAULT 'disponible',
        prix REAL NOT NULL,
        surface REAL,
        adresse TEXT,
        ville TEXT,
        deleted_at DATETIME DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )"
);

$pdo->exec(
    "CREATE TABLE IF NOT EXISTS journal (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        action TEXT NOT NULL,
        details TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )"
);

$userColumns = $pdo->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_COLUMN, 1);
if (!in_array('actif', $userColumns, true)) {
    $pdo->exec('ALTER TABLE users ADD COLUMN actif INTEGER NOT NULL DEFAULT 1');
}

$attemptColumns = $pdo->query('PRAGMA table_info(tentatives_connexion)')->fetchAll(PDO::FETCH_COLUMN, 1);
if (in_array('ip_address', $attemptColumns, true) && !in_array('ip', $attemptColumns, true)) {
    $pdo->exec('ALTER TABLE tentatives_connexion RENAME COLUMN ip_address TO ip');
}

echo "Base de données initialisée.\n";
