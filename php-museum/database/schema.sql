-- Schéma de la base de données SQLite pour HUMANITY 2046 (version PHP pure)
-- Toutes les tables utilisent des clés étrangères explicites.

PRAGMA foreign_keys = ON;

-- 1. Salles thématiques du musée (8 ailes d'exposition)
CREATE TABLE IF NOT EXISTS salles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT NOT NULL UNIQUE,
    titre TEXT NOT NULL,
    sous_titre TEXT NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    image TEXT NOT NULL DEFAULT '',
    ordre INTEGER NOT NULL DEFAULT 0
);

-- 2. Oeuvres et découvertes (2006-2025 réelles / 2026-2046 scénarios fictifs)
CREATE TABLE IF NOT EXISTS oeuvres (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    salle_id INTEGER NOT NULL,
    annee INTEGER NOT NULL,
    nom TEXT NOT NULL,
    description TEXT NOT NULL,
    impact TEXT NOT NULL DEFAULT '',
    ethique TEXT NOT NULL DEFAULT '',
    recit_2046 TEXT NOT NULL DEFAULT '',
    est_reelle INTEGER NOT NULL CHECK (est_reelle IN (0, 1)),
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE CASCADE
);

-- 3. Messages du livre d'or (capsule temporelle 2046)
CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pseudo TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
);

-- 4. Questions de quiz liées à leur salle (4 choix réels + explication)
CREATE TABLE IF NOT EXISTS questions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    salle_id INTEGER NOT NULL,
    question TEXT NOT NULL,
    choix_a TEXT NOT NULL,
    choix_b TEXT NOT NULL,
    choix_c TEXT NOT NULL,
    choix_d TEXT NOT NULL,
    bonne_reponse TEXT NOT NULL CHECK (bonne_reponse IN ('A', 'B', 'C', 'D')),
    explication TEXT NOT NULL,
    FOREIGN KEY (salle_id) REFERENCES salles(id) ON DELETE CASCADE
);
