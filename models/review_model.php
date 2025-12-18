<?php

require_once __DIR__ . '/../config/db.php';

//  LIRE


/*Ajoute un avis. Retourne l'ID ou false si l'avis existe déjà. */

function review_create($data) {
    if (review_exists($data['artisan_id'], $data['user_id'])) {
        return false; // un seul avis par client/artisan
    }

    return db_insert(
        "INSERT INTO reviews (artisan_id, user_id, note, commentaire)
         VALUES (?, ?, ?, ?)",
        [
            (int)$data['artisan_id'],
            (int)$data['user_id'],
            (int)$data['note'],
            trim($data['commentaire'] ?? ''),
        ]
    );
}


//  LIRE


/** Tous les avis approuvés d'un artisan. */

function review_find_by_artisan($artisan_id) {
    return db_fetch_all(
        "SELECT r.*, u.nom, u.prenom
         FROM reviews r
         JOIN users u ON u.id = r.user_id
         WHERE r.artisan_id = ? AND r.is_approved = 1
         ORDER BY r.created_at DESC",
        [(int)$artisan_id]
    );
}

/** Tous les avis en attente de modération (usage admin). */

function review_find_pending() {
    return db_fetch_all(
        "SELECT r.*,
                u.nom AS client_nom, u.prenom AS client_prenom,
                ua.nom AS artisan_nom, ua.prenom AS artisan_prenom
         FROM reviews r
         JOIN users u  ON u.id  = r.user_id
         JOIN artisans a ON a.id = r.artisan_id
         JOIN users ua ON ua.id = a.user_id
         WHERE r.is_approved = 0
         ORDER BY r.created_at ASC"
    );
}

/** Vérifie si un user a déjà laissé un avis pour un artisan. */

function review_exists($artisan_id, $user_id) {
    return (bool) db_scalar(
        "SELECT COUNT(*) FROM reviews
         WHERE artisan_id = ? AND user_id = ?",
        [(int)$artisan_id, (int)$user_id]
    );
}

/** Note moyenne d'un artisan (calcul direct). */

function review_average($artisan_id) {
    return (float) db_scalar(
        "SELECT COALESCE(ROUND(AVG(note), 2), 0)
         FROM reviews
         WHERE artisan_id = ? AND is_approved = 1",
        [(int)$artisan_id]
    );
}


//  Mise à jour


/** Approuve un avis (déclenche le trigger de mise à jour de note). */

function review_approve($id) {
    return db_execute(
        "UPDATE reviews SET is_approved = 1 WHERE id = ?",
        [(int)$id]
    );
}

/** Rejette / masque un avis. */

function review_reject($id) {
    return db_execute(
        "UPDATE reviews SET is_approved = 0 WHERE id = ?",
        [(int)$id]
    );
}


//  SUPPRIMER

function review_delete($id) {
    return db_execute(
        "DELETE FROM reviews WHERE id = ?",
        [(int)$id]
    );
}


