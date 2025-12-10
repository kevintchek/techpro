<?php

require_once __DIR__ . '/../config/db.php';

// Creer 

function artisan_create($data) {
    $id = db_insert(
        "INSERT INTO artisans
            (user_id, category_id, ville, telephone, bio, photo)
         VALUES (?, ?, ?, ?, ?, ?)",
        [
            (int)$data['user_id'],
            (int)$data['category_id'],
            trim($data['ville']),
            trim($data['telephone']  ?? ''),
            trim($data['bio']        ?? ''),
            $data['photo']           ?? PHOTO_DEFAULT,
        ]
    );

    // Mise à jour du compteur dans categories
    category_increment_artisans($data['category_id']);

    return $id;
}


//  Lire


/** Retourne tous les artisans avec infos user et catégorie. */
function artisan_find_all($limit = ITEMS_PER_PAGE, $offset = 0) {
    return db_fetch_all( 
        "SELECT a.*,
                u.nom, u.prenom, u.email, u.is_active,
                c.nom AS categorie, c.slug AS categorie_slug
         FROM artisans a
         JOIN users      u ON u.id = a.user_id
         JOIN categories c ON c.id = a.category_id
         ORDER BY a.note_moyenne DESC
         LIMIT ? OFFSET ?",
        [$limit, $offset]
    );
}

/** Retourne un artisan complet par son ID. */

function artisan_find_by_id($id) {
    return db_fetch_one(
        "SELECT a.*,
                u.nom, u.prenom, u.email,
                c.nom AS categorie, c.slug AS categorie_slug
         FROM artisans a
         JOIN users      u ON u.id = a.user_id
         JOIN categories c ON c.id = a.category_id
         WHERE a.id = ?",
        [(int)$id]
    );
}

/** Retourne le profil artisan lié à un user_id. */

function artisan_find_by_user($user_id) {
    return db_fetch_one(
        "SELECT a.*,
                c.nom AS categorie, c.slug AS categorie_slug
         FROM artisans a
         JOIN categories c ON c.id = a.category_id
         WHERE a.user_id = ?",
        [(int)$user_id]
    );
}

/** Recherche d'artisans selon des filtres optionnels. */

function artisan_search($filtres = [], $limit = ITEMS_PER_PAGE, $offset = 0) {
    $sql    = "SELECT a.*,
                      u.nom, u.prenom,
                      c.nom AS categorie
               FROM artisans a
               JOIN users      u ON u.id = a.user_id
               JOIN categories c ON c.id = a.category_id
               WHERE 1=1";
    $params = [];

    if (!empty($filtres['ville'])) {
        $sql     .= " AND a.ville LIKE ?";
        $params[] = '%' . $filtres['ville'] . '%';
    }

    if (!empty($filtres['category_id'])) {
        $sql     .= " AND a.category_id = ?";
        $params[] = (int)$filtres['category_id'];
    }

    if (!empty($filtres['note_min'])) {
        $sql     .= " AND a.note_moyenne >= ?";
        $params[] = (float)$filtres['note_min'];
    }

    if (!empty($filtres['q'])) {
        $sql     .= " AND (u.nom LIKE ? OR u.prenom LIKE ? OR a.bio LIKE ?)";
        $kw       = '%' . $filtres['q'] . '%';
        $params   = array_merge($params, [$kw, $kw, $kw]);
    }

    $sql .= " ORDER BY a.note_moyenne DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    return db_fetch_all($sql, $params);
}

/** Compte le nombre d'artisans selon les mêmes filtres (pour la pagination). */

function artisan_count($filtres = []) {
    $sql    = "SELECT COUNT(*) FROM artisans a
               JOIN users u ON u.id = a.user_id
               WHERE 1=1";
    $params = [];

    if (!empty($filtres['ville'])) {
        $sql     .= " AND a.ville LIKE ?";
        $params[] = '%' . $filtres['ville'] . '%';
    }
    if (!empty($filtres['category_id'])) {
        $sql     .= " AND a.category_id = ?";
        $params[] = (int)$filtres['category_id'];
    }
    if (!empty($filtres['note_min'])) {
        $sql     .= " AND a.note_moyenne >= ?";
        $params[] = (float)$filtres['note_min'];
    }
    if (!empty($filtres['q'])) {
        $sql     .= " AND (u.nom LIKE ? OR u.prenom LIKE ? OR a.bio LIKE ?)";
        $kw       = '%' . $filtres['q'] . '%';
        $params   = array_merge($params, [$kw, $kw, $kw]);
    }

    return (int) db_scalar($sql, $params);
}

/** Les N meilleurs artisans (page d'accueil). */

function artisan_find_top($limit = 6) {
    return db_fetch_all(
        "SELECT a.*,
                u.nom, u.prenom,
                c.nom AS categorie
         FROM artisans a
         JOIN users      u ON u.id = a.user_id
         JOIN categories c ON c.id = a.category_id
         WHERE a.nb_avis > 0
         ORDER BY a.note_moyenne DESC, a.nb_avis DESC
         LIMIT ?",
        [$limit]
    );
}


//  UPDATE


// Met à jour le profil artisan.

function artisan_update($id, $data) {
    return db_execute(
        "UPDATE artisans
         SET category_id = ?, ville = ?, telephone = ?, bio = ?
         WHERE id = ?",
        [
            (int)$data['category_id'],
            trim($data['ville']),
            trim($data['telephone'] ?? ''),
            trim($data['bio']       ?? ''),
            (int)$id,
        ]
    );
}

/** Met à jour la photo de profil. */

function artisan_update_photo($id, $filename) {
    return db_execute(
        "UPDATE artisans SET photo = ? WHERE id = ?",
        [$filename, (int)$id]
    );
}

/** Recalcule manuellement note_moyenne et nb_avis (hors trigger). */

function artisan_recalculate_note($artisan_id) {
    $stats = db_fetch_one(
        "SELECT COUNT(*) as nb, COALESCE(AVG(note), 0) as moyenne 
         FROM reviews 
         WHERE artisan_id = ? AND is_approved = 1",
        [(int)$artisan_id]
    );

    // Correction : "nb_avis" au lieu de "total_avis"
    return db_execute(
        "UPDATE artisans SET note_moyenne = ?, nb_avis = ? WHERE id = ?",
        [
            round($stats['moyenne'], 2), 
            (int)$stats['nb'], 
            (int)$artisan_id
        ]
    );
}


//  DELETE

/** Supprime un profil artisan. */

function artisan_delete($id) {
    $artisan = artisan_find_by_id($id);
    if ($artisan) {
        category_decrement_artisans($artisan['category_id']);
    }
    return db_execute(
        "DELETE FROM artisans WHERE id = ?",
        [(int)$id]
    );
}
