<?php

require_once __DIR__ . '/../config/db.php';


//  Lire


/** Retourne toutes les catégories. */

function category_find_all() {
    return db_fetch_all(
        "SELECT * FROM categories ORDER BY nom ASC"
    );
}

/** Retourne une catégorie par ID. */

function category_find_by_id($id) {
    return db_fetch_one(
        "SELECT * FROM categories WHERE id = ?",
        [(int)$id]
    );
}

/** Retourne une catégorie par slug. */

function category_find_by_slug($slug) {
    return db_fetch_one(
        "SELECT * FROM categories WHERE slug = ?",
        [trim($slug)]
    );
}

/** Retourne les catégories avec au moins 1 artisan. */

function category_find_active() {
    return db_fetch_all(
        "SELECT * FROM categories
         WHERE nb_artisans > 0
         ORDER BY nb_artisans DESC"
    );
}


//  LIRE / MISE A JOUR / SUPPRIMER

function category_create($nom, $icone = null) {
    $slug = category_make_slug($nom);
    return db_insert(
        "INSERT INTO categories (nom, slug, icone) VALUES (?, ?, ?)",
        [trim($nom), $slug, $icone]
    );
}

function category_update($id, $nom, $icone = null) {
    return db_execute(
        "UPDATE categories SET nom = ?, icone = ? WHERE id = ?",
        [trim($nom), $icone, (int)$id]
    );
}

function category_delete($id) {
    return db_execute(
        "DELETE FROM categories WHERE id = ?",
        [(int)$id]
    );
}


//  HELPERS internes

function category_increment_artisans($category_id) {
    db_execute(
        "UPDATE categories SET nb_artisans = nb_artisans + 1 WHERE id = ?",
        [(int)$category_id]
    );
}

function category_decrement_artisans($category_id) {
    db_execute(
        "UPDATE categories
         SET nb_artisans = GREATEST(nb_artisans - 1, 0)
         WHERE id = ?",
        [(int)$category_id]
    );
}

function category_make_slug($nom) {
    $slug = strtolower(trim($nom));
    $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}
