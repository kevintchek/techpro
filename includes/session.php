<?php

//  Gestion de session + helpers globaux

require_once __DIR__ . '/../config/config.php';

// Démarrer la session une seule fois
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}


//  Initialiser la session utilisateur

function session_set_user($user) {
    session_regenerate_id(true); // protection contre la fixation de session
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_nom']   = $user['nom'];
    $_SESSION['user_prenom']= $user['prenom'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
    $_SESSION['logged_in']  = true;
}

//  Vérifications de session


function session_is_logged() {
    return !empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function session_require_login() {
    if (!session_is_logged()) {
        session_flash('error', 'Veuillez vous connecter.');
        redirect(APP_URL . '/index.php?page=login');
    }
}

function session_require_role($role) {
    session_require_login();
    if ($_SESSION['user_role'] !== $role) {
        session_flash('error', 'Accès non autorisé.');
        redirect(APP_URL . '/index.php?page=home');
    }
}


//  Détruire la session (déconnexion)

function session_destroy_all() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}


//  Messages flash (one-shot)

function session_flash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

function session_get_flash($type) {
    $msg = $_SESSION['flash'][$type] ?? null;
    unset($_SESSION['flash'][$type]);
    return $msg;
}

function session_has_flash($type) {
    return !empty($_SESSION['flash'][$type]);
}


//  Helpers globaux

/** Redirige vers une URL et arrête le script. */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/** Échappe une chaîne pour l'affichage HTML. */
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** Retourne une valeur POST nettoyée (pour re-remplir les formulaires). */
function old($key, $default = '') {
    return e($_POST[$key] ?? $default);
}

/** Formate une date MySQL en français. */
function format_date($date, $format = 'd/m/Y') {
    if (!$date) return '—';
    return date($format, strtotime($date));
}

/** Affiche les étoiles d'une note (1-5). */
function render_stars($note) {
    $note  = round((float)$note);
    $html  = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $note ? '★' : '☆';
    }
    return $html;
}

//  Upload de photo


/**
 * Traite l'upload d'une photo et retourne :
 *   ['error' => null, 'filename' => 'xxx.jpg']
 *   ['error' => 'message', 'filename' => null]
 */
function upload_photo($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'Erreur lors de l\'upload.', 'filename' => null];
    }

    if ($file['size'] > PHOTO_MAX_SIZE) {
        return ['error' => 'La photo ne doit pas dépasser 2 Mo.', 'filename' => null];
    }

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, PHOTO_TYPES)) {
        return ['error' => 'Format accepté : JPG, PNG, WEBP.', 'filename' => null];
    }

    // Extension déduite du MIME validé — jamais du nom fourni par l'utilisateur.
    // Empêche "shell.php.jpg" ou tout autre nom piégé de polluer le nom final.
    $mime_to_ext = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $ext      = $mime_to_ext[$mime];
    $filename = uniqid('photo_', true) . '.' . $ext;
    $dest     = UPLOADS_PATH . '/' . $filename;

    if (!is_dir(UPLOADS_PATH)) {
        mkdir(UPLOADS_PATH, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['error' => 'Impossible de sauvegarder la photo.', 'filename' => null];
    }

    return ['error' => null, 'filename' => $filename];
}

// ------------------------------------------------------------
//  Protection CSRF (token dans formulaires POST)
// ------------------------------------------------------------

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_check() {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Requête invalide (CSRF).');
    }
}
