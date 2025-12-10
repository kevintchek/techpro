<?php
require_once __DIR__ . '/../config/db.php';

//  creer 

function annonce_insert($data) {
    return db_insert(
        "INSERT INTO annonces
            (artisan_id, category_id, titre, description, tarif_min, tarif_max)
         VALUES (?, ?, ?, ?, ?, ?)",
        [
            (int)$data['artisan_id'],
            (int)$data['category_id'],
            trim($data['titre']),
            trim($data['description']),
            !empty($data['tarif_min']) ? (float)$data['tarif_min'] : null,
            !empty($data['tarif_max']) ? (float)$data['tarif_max'] : null,
        ]
    );
}


//  Lire

function annonce_find_all($limit = ITEMS_PER_PAGE, $offset = 0) {
    return db_fetch_all(
        "SELECT an.*,
                ar.ville, ar.note_moyenne, ar.photo,
                u.nom, u.prenom,
                c.nom AS categorie
         FROM annonces an
         JOIN artisans   ar ON ar.id = an.artisan_id
         JOIN users      u  ON u.id  = ar.user_id
         JOIN categories c  ON c.id  = an.category_id
         WHERE an.statut = 'active'
         ORDER BY an.created_at DESC
         LIMIT ? OFFSET ?",
        [$limit, $offset]
    );
}

// Une annonce par son ID. 

function annonce_find_by_id($id) {
    return db_fetch_one(
        "SELECT an.*,
                ar.ville, ar.note_moyenne, ar.photo, ar.bio,
                u.nom, u.prenom, u.email,
                c.nom AS categorie
         FROM annonces an
         JOIN artisans   ar ON ar.id = an.artisan_id
         JOIN users      u  ON u.id  = ar.user_id
         JOIN categories c  ON c.id  = an.category_id
         WHERE an.id = ?",
        [(int)$id]
    );
}

// Toutes les annonces d'un artisan donné.

function annonce_find_by_artisan($artisan_id) {
    return db_fetch_all(
        "SELECT an.*, c.nom AS categorie
         FROM annonces an
         JOIN categories c ON c.id = an.category_id
         WHERE an.artisan_id = ?
         ORDER BY an.created_at DESC",
        [(int)$artisan_id]
    );
}

// Recherche fulltext simple sur titre + description.

function annonce_search($q, $category_id = null, $limit = ITEMS_PER_PAGE, $offset = 0) {
    $sql    = "SELECT an.*,
                      ar.ville, ar.note_moyenne, ar.photo,
                      u.nom, u.prenom, c.nom AS categorie
               FROM annonces an
               JOIN artisans   ar ON ar.id = an.artisan_id
               JOIN users      u  ON u.id  = ar.user_id
               JOIN categories c  ON c.id  = an.category_id
               WHERE an.statut = 'active'
               AND (an.titre LIKE ? OR an.description LIKE ?)";
    $kw     = '%' . $q . '%';
    $params = [$kw, $kw];

    if ($category_id) {
        $sql     .= " AND an.category_id = ?";
        $params[] = (int)$category_id;
    }

    $sql .= " ORDER BY an.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    return db_fetch_all($sql, $params);
}

// Compte les annonces actives.

function annonce_count($artisan_id = null) {
    if ($artisan_id) {
        return (int) db_scalar(
            "SELECT COUNT(*) FROM annonces WHERE artisan_id = ?",
            [(int)$artisan_id]
        );
    }
    return (int) db_scalar(
        "SELECT COUNT(*) FROM annonces WHERE statut = 'active'"
    );
}

// Compte les annonces correspondant aux mêmes filtres qu'annonce_search().
// Utilisé pour calculer le nombre de pages lors d'une recherche.

function annonce_count_search($q, $category_id = null) {
    $kw    = '%' . $q . '%';
    $sql   = "SELECT COUNT(*)
              FROM annonces an
              WHERE an.statut = 'active'
              AND (an.titre LIKE ? OR an.description LIKE ?)";
    $params = [$kw, $kw];

    if ($category_id) {
        $sql     .= " AND an.category_id = ?";
        $params[] = (int)$category_id;
    }

    return (int) db_scalar($sql, $params);
}


// Met à jour une annonce.

function annonce_update($id, $data) {
    return db_execute(
        "UPDATE annonces
         SET titre = ?, description = ?, tarif_min = ?,
             tarif_max = ?, category_id = ?
         WHERE id = ?",
        [
            trim($data['titre']),
            trim($data['description']),
            !empty($data['tarif_min']) ? (float)$data['tarif_min'] : null,
            !empty($data['tarif_max']) ? (float)$data['tarif_max'] : null,
            (int)$data['category_id'],
            (int)$id,
        ]
    );
}

// Change le statut d'une annonce.
function annonce_set_statut($id, $statut) {
    $allowed = ['active', 'inactive', 'suspendue'];
    if (!in_array($statut, $allowed)) return false;

    return db_execute(
        "UPDATE annonces SET statut = ? WHERE id = ?",
        [$statut, (int)$id]
    );
}


//  Supprimer


function annonce_delete($id) {
    return db_execute(
        "DELETE FROM annonces WHERE id = ?",
        [(int)$id]
    );
}
