<?php

require_once __DIR__ . '/../config/db.php';

//  CREER

function message_create($data) {
    if (empty(trim($data['contenu']))) {
        return false;
    }

    return db_insert(
        "INSERT INTO messages (sender_id, artisan_id, contenu)
         VALUES (?, ?, ?)",
        [
            (int)$data['sender_id'],
            (int)$data['artisan_id'],
            trim($data['contenu']),
        ]
    );
}


//  LIRE


/* Tous les messages reçus par un artisan */

function message_find_for_artisan($artisan_id) {
    return db_fetch_all(
        "SELECT m.*, u.nom, u.prenom, u.email
         FROM messages m
         JOIN users u ON u.id = m.sender_id
         WHERE m.artisan_id = ?
         ORDER BY m.created_at DESC",
        [(int)$artisan_id]
    );
}

/* Tous les messages envoyés par un client.*/

function message_find_by_sender($sender_id) {
    return db_fetch_all(
        "SELECT m.*,
                u.nom AS artisan_nom, u.prenom AS artisan_prenom
         FROM messages m
         JOIN artisans a ON a.id = m.artisan_id
         JOIN users    u ON u.id = a.user_id
         WHERE m.sender_id = ?
         ORDER BY m.created_at DESC",
        [(int)$sender_id]
    );
}

/** Un message par ID. */

function message_find_by_id($id) {
    return db_fetch_one(
        "SELECT m.*, u.nom, u.prenom, u.email
         FROM messages m
         JOIN users u ON u.id = m.sender_id
         WHERE m.id = ?",
        [(int)$id]
    );
}

/** Nombre de messages non lus pour un artisan. */

function message_count_unread($artisan_id) {
    return (int) db_scalar(
        "SELECT COUNT(*) FROM messages
         WHERE artisan_id = ? AND is_read = 0",
        [(int)$artisan_id]
    );
}


//  MISE A JOUR


/** Marque un message comme lu. */

function message_mark_read($id) {
    return db_execute(
        "UPDATE messages SET is_read = 1 WHERE id = ?",
        [(int)$id]
    );
}

/** Marque tous les messages d'un artisan comme lus. */

function message_mark_all_read($artisan_id) {
    return db_execute(
        "UPDATE messages SET is_read = 1
         WHERE artisan_id = ? AND is_read = 0",
        [(int)$artisan_id]
    );
}


//  DELETE

function message_delete($id) {
    return db_execute(
        "DELETE FROM messages WHERE id = ?",
        [(int)$id]
    );
}
