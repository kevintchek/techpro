<?php

require_once __DIR__ . '/../models/models.php';
require_once __DIR__ . '/../includes/session.php';


//  LISTE PUBLIQUE DES ARTISANS

function artisan_list() {
    $page       = max(1, (int)($_GET['p'] ?? 1));
    $offset     = ($page - 1) * ITEMS_PER_PAGE;
    $filtres    = [
        'ville'       => trim($_GET['ville']       ?? ''),
        'category_id' => (int)($_GET['category']   ?? 0),
        'note_min'    => (float)($_GET['note_min'] ?? 0),
        'q'           => trim($_GET['q']            ?? ''),
    ];

    $artisans   = artisan_search($filtres, ITEMS_PER_PAGE, $offset);
    $total      = artisan_count($filtres);
    $nb_pages   = (int) ceil($total / ITEMS_PER_PAGE);
    $categories = category_find_all();

    include VIEWS_PATH . '/artisan/liste.php';
}

//  PROFIL PUBLIC D'UN ARTISAN

function artisan_profil() {
    $id      = (int)($_GET['id'] ?? 0);
    $artisan = artisan_find_by_id($id);

    if (!$artisan) {
        http_response_code(404);
        include VIEWS_PATH . '/errors/404.php';
        return;
    }

    $reviews  = review_find_by_artisan($id);
    $annonces = annonce_find_by_artisan($id);

    // L'utilisateur connecté a-t-il déjà laissé un avis ?
    $deja_note = false;
    if (session_is_logged()) {
        $deja_note = review_exists($id, $_SESSION['user_id']);
    }

    include VIEWS_PATH . '/artisan/profil.php';
}


//  TABLEAU DE BORD ARTISAN (espace privé)


function artisan_dashboard() {
    session_require_role('artisan');

    // On récupère les infos de l'artisan liées à l'utilisateur connecté
    $artisan_data = artisan_find_by_user($_SESSION['user_id']);

    if (!$artisan_data) {
        // S'il est artisan mais n'a pas encore rempli son profil
        session_flash('info', 'Veuillez compléter votre profil professionnel pour accéder au tableau de bord.');
        redirect(APP_URL . '/index.php?page=artisan-create-profil');
        return;
    }

    $artisan_id = $artisan_data['id'];
    $_SESSION['artisan_id'] = $artisan_id; // On le stocke en session pour plus tard

    $artisan   = $artisan_data;
    $annonces  = annonce_find_by_artisan($artisan_id);
    $reviews   = review_find_by_artisan($artisan_id);
    $messages  = message_find_for_artisan($artisan_id);
    $non_lus   = message_count_unread($artisan_id);

    include VIEWS_PATH . '/artisan/dashboard.php';
}


//  CRÉATION DU PROFIL ARTISAN (après inscription)

function artisan_create_profil() {
    session_require_role('artisan');

    // Si le profil existe déjà → rediriger
    if (artisan_find_by_user($_SESSION['user_id'])) {
        redirect(APP_URL . '/index.php?page=artisan-dashboard');
    }

    $errors     = [];
    $old        = [];
    $categories = category_find_all();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $category_id = (int)($_POST['category_id'] ?? 0);
        $ville       = trim($_POST['ville']        ?? '');
        $telephone   = trim($_POST['telephone']    ?? '');
        $bio         = trim($_POST['bio']          ?? '');
        $old         = compact('category_id', 'ville', 'telephone', 'bio');

        if (!$category_id)    $errors['category_id'] = 'Choisissez une catégorie.';
        if (empty($ville))    $errors['ville']        = 'La ville est obligatoire.';
        if (strlen($bio) < 20) $errors['bio']         = 'La bio doit faire au moins 20 caractères.';

        $photo = PHOTO_DEFAULT;
        if (!empty($_FILES['photo']['name'])) {
            $upload = upload_photo($_FILES['photo']);
            if ($upload['error']) {
                $errors['photo'] = $upload['error'];
            } else {
                $photo = $upload['filename'];
            }
        }

        if (empty($errors)) {
            $artisan_id = artisan_create([
                'user_id'     => $_SESSION['user_id'],
                'category_id' => $category_id,
                'ville'       => $ville,
                'telephone'   => $telephone,
                'bio'         => $bio,
                'photo'       => $photo,
            ]);

            $_SESSION['artisan_id'] = $artisan_id;
            session_flash('success', 'Profil artisan créé avec succès !');
            redirect(APP_URL . '/index.php?page=artisan-dashboard');
        }
    }

    include VIEWS_PATH . '/artisan/create_profil.php';
}


//  ÉDITION DU PROFIL ARTISAN

function artisan_edit_profil() {
    session_require_role('artisan');

    // On récupère les données via le user_id de la session (plus fiable)
    $artisan_data = artisan_find_by_user($_SESSION['user_id']);

    // Si le profil n'existe pas, on redirige vers la création (vérifiez la clé dans votre routeur : 'artisan-create')
if (!$artisan_data) {
    session_flash('error', 'Aucun profil trouvé.');
    redirect(APP_URL . '/index.php?page=artisan-create'); // Clé du routeur
    return;
}

    // On synchronise l'ID artisan pour supprimer le Warning
    $artisan_id = $artisan_data['id'];
    $_SESSION['artisan_id'] = $artisan_id;

    $artisan    = $artisan_data;
    $categories = category_find_all();
    $errors     = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'ville'       => trim($_POST['ville']        ?? ''),
            'telephone'   => trim($_POST['telephone']    ?? ''),
            'bio'         => trim($_POST['bio']          ?? ''),
        ];

        if (!$data['category_id']) $errors['category_id'] = 'Choisissez une catégorie.';
        if (empty($data['ville'])) $errors['ville']        = 'La ville est obligatoire.';

        if (!empty($_FILES['photo']['name'])) {
            $upload = upload_photo($_FILES['photo']);
            if ($upload['error']) {
                $errors['photo'] = $upload['error'];
            } else {
                if ($artisan['photo'] !== PHOTO_DEFAULT) {
                    $old_file = UPLOADS_PATH . '/' . $artisan['photo'];
                    if (file_exists($old_file)) unlink($old_file);
                }
                artisan_update_photo($artisan_id, $upload['filename']);
                $artisan['photo'] = $upload['filename'];
            }
        }

        if (empty($errors)) {
            artisan_update($artisan_id, $data);
            session_flash('success', 'Profil mis à jour.');
            redirect(APP_URL . '/index.php?page=artisan-dashboard');
            return;
        }
        $artisan = array_merge($artisan, $data);
    }

    include VIEWS_PATH . '/artisan/edit_profil.php';
}