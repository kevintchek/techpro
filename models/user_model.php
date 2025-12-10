<?php

require_once __DIR__ . '/../config/db.php';


//  CREER


/**
 * Insère un nouvel utilisateur.
 * Retourne l'ID généré ou false si l'email existe déjà.*/

function user_create($data) {
    if (user_find_by_email($data['email'])) {
        return false; // email déjà pris
    }

    $hash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

    return db_insert(
        "INSERT INTO users (nom, prenom, email, password, role)
         VALUES (?, ?, ?, ?, ?)",
        [
            trim($data['nom']),
            trim($data['prenom']),
            strtolower(trim($data['email'])),
            $hash,
            $data['role'] ?? 'client',
        ]
    );
}


//  LIRE


/** Retourne tous les utilisateurs (usage admin). */

function user_find_all($limit = 50, $offset = 0) {
    return db_fetch_all(
        "SELECT id, nom, prenom, email, role, is_active, created_at
         FROM users
         ORDER BY created_at DESC
         LIMIT ? OFFSET ?",
        [$limit, $offset]
    );
}

/** Retourne un utilisateur par son ID. */

function user_find_by_id($id) {
    return db_fetch_one(
        "SELECT id, nom, prenom, email, role, is_active, created_at
         FROM users WHERE id = ?",
        [(int)$id]
    );
}

/** Retourne un utilisateur par son email (avec password pour auth). */

function user_find_by_email($email) {
    return db_fetch_one(
        "SELECT * FROM users WHERE email = ?",
        [strtolower(trim($email))]
    );
}

/** Retourne le nombre total d'utilisateurs. */

function user_count($role = null) {
    if ($role) {
        return (int) db_scalar(
            "SELECT COUNT(*) FROM users WHERE role = ?",
            [$role]
        );
    }
    return (int) db_scalar("SELECT COUNT(*) FROM users");
}


//  MISE A JOUR


/**Met à jour les infos de base d'un utilisateur. */

function user_update($id, $data) {
    return db_execute(
        "UPDATE users SET nom = ?, prenom = ?, email = ?
         WHERE id = ?",
        [
            trim($data['nom']),
            trim($data['prenom']),
            strtolower(trim($data['email'])),
            (int)$id,
        ]
    );
}

/** Change le mot de passe d'un utilisateur. */

function user_update_password($id, $new_password) {
    $hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
    return db_execute(
        "UPDATE users SET password = ? WHERE id = ?",
        [$hash, (int)$id]
    );
}

/** Active ou désactive un compte (1 = actif, 0 = inactif). */

function user_set_active($id, $status) {
    return db_execute(
        "UPDATE users SET is_active = ? WHERE id = ?",
        [(int)$status, (int)$id]
    );
}


//  SUPPRIMER
// ------------------------------------------------------------

/** Supprime un utilisateur (CASCADE supprime artisan, reviews, messages). */
function user_delete($id) {
    return db_execute(
        "DELETE FROM users WHERE id = ?",
        [(int)$id]
    );
}

//  AUTHENTIFICATION


/** Vérifie les identifiants. Retourne le tableau user ou false. */

function user_login($email, $password) {
    $user = user_find_by_email($email);

    if (!$user)                                 return false;
    if (!$user['is_active'])                    return false;
    if (!password_verify($password, $user['password'])) return false;

    // Ne jamais renvoyer le hash dans la session
    unset($user['password']);
    return $user;
}
