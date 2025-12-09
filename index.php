<?php

//  Point d'entrée unique — Router procédural

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/models/models.php';

// Charger les controllers selon la page demandée
$page = trim($_GET['page'] ?? 'home');

// Table de routage : page → [fichier controller, fonction]
$routes = [

    // --- Public ---
    'home'              => ['controllers/home_controller.php',    'home_index'],
    'artisans'          => ['controllers/artisan_controller.php', 'artisan_list'],
    'artisan-profil'    => ['controllers/artisan_controller.php', 'artisan_profil'],
    'annonces'          => ['controllers/annonce_controller.php', 'annonce_list'],
    'annonce-detail'    => ['controllers/annonce_controller.php', 'annonce_detail'],

    // --- Auth ---
    'register'          => ['controllers/auth_controller.php',    'auth_register'],
    'login'             => ['controllers/auth_controller.php',    'auth_login'],
    'logout'            => ['controllers/auth_controller.php',    'auth_logout'],
    'forgot-password'   => ['controllers/auth_controller.php',    'auth_forgot_password'],
    'reset-password'    => ['controllers/auth_controller.php',    'auth_reset_password'],

    // --- Espace artisan ---
    'artisan-dashboard' => ['controllers/artisan_controller.php', 'artisan_dashboard'],
    'artisan-create'    => ['controllers/artisan_controller.php', 'artisan_create_profil'],
    'artisan-edit'      => ['controllers/artisan_controller.php', 'artisan_edit_profil'],
    'annonce-create'    => ['controllers/annonce_controller.php', 'annonce_create'],
    'annonce-edit'      => ['controllers/annonce_controller.php', 'annonce_edit'],
    'annonce-statut'    => ['controllers/annonce_controller.php', 'annonce_toggle_statut'],
    'annonce-delete'    => ['controllers/annonce_controller.php', 'annonce_remove'],
    'message-inbox'     => ['controllers/message_controller.php', 'message_inbox'],
    'message-read'      => ['controllers/message_controller.php', 'message_read'],
    'message-delete'    => ['controllers/message_controller.php', 'message_remove'],

    // --- Client ---
    'review-submit'     => ['controllers/review_controller.php',  'review_submit'],
    'message-send'      => ['controllers/message_controller.php', 'message_send'],

    // --- Admin ---
    'dashboard'         => ['controllers/admin_controller.php',   'admin_dashboard'],
    'admin-users'       => ['controllers/admin_controller.php',   'admin_users'],
    'admin-toggle-user' => ['controllers/admin_controller.php',   'admin_toggle_user'],
    'admin-delete-user' => ['controllers/admin_controller.php',   'admin_delete_user'],
    'admin-artisans'    => ['controllers/admin_controller.php',   'admin_artisans'],
    'admin-delete-artisan' => ['controllers/admin_controller.php','admin_delete_artisan'],
    'admin-reviews'     => ['controllers/admin_controller.php',   'admin_reviews'],
    'admin-categories'  => ['controllers/admin_controller.php',   'admin_categories'],
    'review-approve'    => ['controllers/review_controller.php',  'review_do_approve'],
    'review-reject'     => ['controllers/review_controller.php',  'review_do_reject'],
    'review-delete'     => ['controllers/review_controller.php',  'review_do_delete'],
];

// --- Dispatcher ---
if (array_key_exists($page, $routes)) {
    [$file, $function] = $routes[$page];
    require_once __DIR__ . '/' . $file;
    $function();
} else {
    http_response_code(404);
    include __DIR__ . '/views/errors/404.php';
}
