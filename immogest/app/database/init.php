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
    email_verified_at TEXT NULL,
    created_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS user_preferences (
    user_id               INTEGER PRIMARY KEY REFERENCES users(id) ON DELETE CASCADE,
    language              TEXT NOT NULL DEFAULT 'fr' CHECK (language IN ('fr', 'en')),
    notifications_enabled INTEGER NOT NULL DEFAULT 1 CHECK (notifications_enabled IN (0, 1)),
    updated_at            TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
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

// Migration additive pour les bases créées avant la vérification des adresses.
$colonnesUsers = array_column($pdo->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC), 'name');
if (!in_array('email_verified_at', $colonnesUsers, true)) {
    $pdo->exec('ALTER TABLE users ADD COLUMN email_verified_at TEXT NULL');
    // Les comptes déjà existants sont considérés comme vérifiés pour préserver leur accès.
    $pdo->exec('UPDATE users SET email_verified_at = CURRENT_TIMESTAMP');
}

$pdo->exec("
CREATE TABLE IF NOT EXISTS email_verification_tokens (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id      INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    target_email TEXT NOT NULL,
    token_hash   TEXT NOT NULL UNIQUE,
    expires_at   TEXT NOT NULL,
    used_at      TEXT NULL,
    created_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_email_verification_user_created
ON email_verification_tokens(user_id, created_at);

CREATE TABLE IF NOT EXISTS email_verification_requests (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id      INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    requested_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_email_verification_requests_user_date
ON email_verification_requests(user_id, requested_at);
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

CREATE TABLE IF NOT EXISTS audit_log (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id     INTEGER NULL REFERENCES users(id) ON DELETE SET NULL,
    action      TEXT NOT NULL CHECK (action IN (
                    'connexion_echouee',
                    'bien_supprime_logiquement',
                    'bien_supprime_definitivement',
                    'bien_restaure',
                    'produit_supprime_logiquement',
                    'role_modifie'
                )),
    entity_type TEXT NULL CHECK (entity_type IN ('authentification', 'bien', 'produit', 'utilisateur')),
    entity_id   INTEGER NULL,
    old_role    TEXT NULL CHECK (old_role IS NULL OR old_role IN ('agent', 'admin')),
    new_role    TEXT NULL CHECK (new_role IS NULL OR new_role IN ('agent', 'admin')),
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_audit_log_action_created
ON audit_log(action, created_at DESC);
CREATE INDEX IF NOT EXISTS idx_audit_log_user_created
ON audit_log(user_id, created_at DESC);
CREATE INDEX IF NOT EXISTS idx_audit_log_created
ON audit_log(created_at DESC);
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
CREATE TABLE IF NOT EXISTS order_status_history (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id    INTEGER NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    old_status  TEXT NULL,
    new_status  TEXT NOT NULL CHECK (new_status IN ('draft', 'validated', 'delivered', 'cancelled')),
    user_id     INTEGER NOT NULL REFERENCES users(id),
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_order_status_history_order
ON order_status_history(order_id, created_at, id);
");

$pdo->exec("
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at    TEXT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_password_reset_user_created
ON password_reset_tokens(user_id, created_at);

CREATE TABLE IF NOT EXISTS password_reset_requests (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    ip           TEXT NOT NULL,
    requested_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_password_reset_requests_ip_date
ON password_reset_requests(ip, requested_at);

CREATE TABLE IF NOT EXISTS idempotency_receipts (
    user_id     INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    action      TEXT NOT NULL CHECK (action IN ('bien:create', 'order:create')),
    request_key TEXT NOT NULL,
    resource_id INTEGER NOT NULL,
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, action, request_key)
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
