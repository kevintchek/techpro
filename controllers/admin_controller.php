<?php

require_once __DIR__ . '/../models/models.php';
require_once __DIR__ . '/../includes/session.php';


//  TABLEAU DE BORD ADMIN

function admin_dashboard() {
    session_require_role('admin');

    $stats = [
        'total_users'     => user_count(),
        'total_clients'   => user_count('client'),
        'total_artisans'  => user_count('artisan'),
        'total_annonces'  => annonce_count(),
        'avis_en_attente' => (int) db_scalar(
            "SELECT COUNT(*) FROM reviews WHERE is_approved = 0"
        ),
        'messages_today'  => (int) db_scalar(
            "SELECT COUNT(*) FROM messages WHERE DATE(created_at) = CURDATE()"
        ),
    ];

    $derniers_inscrits = db_fetch_all(
        "SELECT id, nom, prenom, email, role, is_active, created_at
         FROM users ORDER BY created_at DESC LIMIT 10"
    );

    $avis_recents = db_fetch_all(
        "SELECT r.*, u.nom AS client_nom, ua.nom AS artisan_nom
         FROM reviews r
         JOIN users u    ON u.id  = r.user_id
         JOIN artisans a ON a.id  = r.artisan_id
         JOIN users ua   ON ua.id = a.user_id
         WHERE r.is_approved = 0
         ORDER BY r.created_at DESC LIMIT 5"
    );

    include VIEWS_PATH . '/admin/dashboard.php';
}

//  LISTE DES UTILISATEURS


function admin_users() {
    session_require_role('admin');

    $page   = max(1, (int)($_GET['p'] ?? 1));
    $offset = ($page - 1) * ITEMS_PER_PAGE;
    $role   = $_GET['role'] ?? '';

    if ($role) {
        $users = db_fetch_all(
            "SELECT id, nom, prenom, email, role, is_active, created_at
             FROM users WHERE role = ?
             ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$role, ITEMS_PER_PAGE, $offset]
        );
        $total = user_count($role);
    } else {
        $users = user_find_all(ITEMS_PER_PAGE, $offset);
        $total = user_count();
    }

    $nb_pages = (int) ceil($total / ITEMS_PER_PAGE);

    include VIEWS_PATH . '/admin/users.php';
}


//  ACTIVER / DÉSACTIVER UN COMPTE


function admin_toggle_user() {
    session_require_role('admin');

    // Action sensible : exige POST + token CSRF valide
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        session_flash('error', 'Méthode non autorisée.');
        redirect(APP_URL . '/index.php?page=admin-users');
    }
    csrf_check();

    $id   = (int)($_POST['id']     ?? 0);
    $act  = (int)($_POST['status'] ?? 1);
    $user = user_find_by_id($id);

    if (!$user) {
        session_flash('error', 'Utilisateur introuvable.');
        redirect(APP_URL . '/index.php?page=admin-users');
    }

    // Impossible de se désactiver soi-même
    if ($id === $_SESSION['user_id']) {
        session_flash('error', 'Vous ne pouvez pas modifier votre propre compte.');
        redirect(APP_URL . '/index.php?page=admin-users');
    }

    user_set_active($id, $act);
    $msg = $act ? 'Compte activé.' : 'Compte désactivé.';
    session_flash('success', $msg);
    redirect(APP_URL . '/index.php?page=admin-users');
}


//  SUPPRIMER UN UTILISATEUR


function admin_delete_user() {
    session_require_role('admin');

    // Suppression irréversible : exige POST + token CSRF valide
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        session_flash('error', 'Méthode non autorisée.');
        redirect(APP_URL . '/index.php?page=admin-users');
    }
    csrf_check();

    $id   = (int)($_POST['id'] ?? 0);
    $user = user_find_by_id($id);

    if (!$user || $id === $_SESSION['user_id']) {
        session_flash('error', 'Action impossible.');
        redirect(APP_URL . '/index.php?page=admin-users');
    }

    user_delete($id);
    session_flash('success', 'Utilisateur supprimé.');
    redirect(APP_URL . '/index.php?page=admin-users');
}


//  MODÉRATION DES AVIS

function admin_reviews() {
    session_require_role('admin');

    $avis_en_attente = review_find_pending();
    $avis_approuves  = db_fetch_all(
        "SELECT r.*, u.nom AS client_nom, ua.nom AS artisan_nom
         FROM reviews r
         JOIN users u    ON u.id  = r.user_id
         JOIN artisans a ON a.id  = r.artisan_id
         JOIN users ua   ON ua.id = a.user_id
         WHERE r.is_approved = 1
         ORDER BY r.created_at DESC LIMIT 50"
    );

    include VIEWS_PATH . '/admin/admin-reviews.php';
}


//  GESTION DES CATEGORIES


function admin_categories() {
    session_require_role('admin');

    $categories = category_find_all();
    $errors     = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'create') {
            $nom   = trim($_POST['nom']   ?? '');
            $icone = trim($_POST['icone'] ?? '');

            if (empty($nom)) {
                $errors['nom'] = 'Le nom est obligatoire.';
            } else {
                category_create($nom, $icone ?: null);
                session_flash('success', 'Catégorie ajoutée.');
                redirect(APP_URL . '/index.php?page=admin-categories');
            }
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            category_delete($id);
            session_flash('success', 'Catégorie supprimée.');
            redirect(APP_URL . '/index.php?page=admin-categories');
        }
    }

    include VIEWS_PATH . '/admin/categories.php';
}


//  LISTE DES ARTISANS (vue admin)


function admin_artisans() {
    session_require_role('admin');

    $page     = max(1, (int)($_GET['p'] ?? 1));
    $offset   = ($page - 1) * ITEMS_PER_PAGE;
    $q        = trim($_GET['q'] ?? '');

    if ($q) {
        $artisans = artisan_search(['q' => $q], ITEMS_PER_PAGE, $offset);
        $total    = artisan_count(['q' => $q]);
    } else {
        $artisans = artisan_find_all(ITEMS_PER_PAGE, $offset);
        $total    = (int) db_scalar("SELECT COUNT(*) FROM artisans");
    }
    $nb_pages = (int) ceil($total / ITEMS_PER_PAGE);

    include VIEWS_PATH . '/admin/artisans.php';
}


//  SUPPRIMER UN ARTISAN (admin)


function admin_delete_artisan() {
    session_require_role('admin');

    $id = (int)($_GET['id'] ?? 0);

    if (!$id) {
        session_flash('error', 'ID invalide.');
        redirect(APP_URL . '/index.php?page=admin-artisans');
    }

    artisan_delete($id);
    session_flash('success', 'Artisan supprimé.');
    redirect(APP_URL . '/index.php?page=admin-artisans');
}
