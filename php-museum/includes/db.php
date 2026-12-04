<?php
/**
 * Connexion à la base de données SQLite via PDO.
 * Le fichier SQLite est stocké hors du dossier public/ pour éviter tout téléchargement direct.
 */

declare(strict_types=1);

function getDb(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dataDir = dirname(__DIR__) . '/data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0755, true);
    }

    $dbPath = $dataDir . '/musee.sqlite';
    $dsn = 'sqlite:' . $dbPath;

    $pdo = new PDO($dsn);
    // Active les exceptions en cas d'erreur SQL et retourne des tableaux associatifs par défaut
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // Active la vérification des clés étrangères (désactivée par défaut dans SQLite)
    $pdo->exec('PRAGMA foreign_keys = ON;');

    return $pdo;
}
