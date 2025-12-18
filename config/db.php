<?php

require_once __DIR__ . '/config.php';

// --- Connexion unique (singleton procédural via variable statique)
function db_connect(): PDO {
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log('[TechPro] Erreur PDO : ' . $e->getMessage());
        die('Erreur de connexion à la base de données. Veuillez réessayer plus tard.');
    }

    return $pdo;
}


//  Fonctions utilitaires de base


// Exécute une requête préparée et retourne le statement PDO.

function db_query($sql, $params = []) {
    $pdo  = db_connect();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Retourne toutes les lignes d'une requête SELECT.

function db_fetch_all($sql, $params = []) {
    return db_query($sql, $params)->fetchAll();
}

// Retourne une seule ligne (la première).

function db_fetch_one($sql, $params = []) {
    return db_query($sql, $params)->fetch();
}

// Insère une ligne et retourne son ID auto-généré.

function db_insert($sql, $params = []) {
    $pdo  = db_connect();            // une seule instance (singleton)
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $pdo->lastInsertId(); // même connexion → ID correct
}

// Met à jour ou supprime des lignes et retourne le nombre de lignes affectées.

function db_execute($sql, $params = []) {
    return db_query($sql, $params)->rowCount();
}

// Retourne une valeur scalaire unique (COUNT, SUM, MAX…).

function db_scalar($sql, $params = []) {
    $row = db_query($sql, $params)->fetch(PDO::FETCH_NUM);
    return $row ? $row[0] : null;
}

// Démarre une transaction.
// db_connect() étant un singleton, begin/commit/rollback opèrent bien sur la même connexion.

function db_begin(): void {
    db_connect()->beginTransaction();
}

// Valide une transaction.

function db_commit(): void {
    db_connect()->commit();
}

// Annule une transaction.

function db_rollback(): void {
    db_connect()->rollBack();
}