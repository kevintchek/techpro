<?php

require_once __DIR__ . '/../models/models.php';
require_once __DIR__ . '/../includes/session.php';


//  LISTE PUBLIQUE DES ANNONCES


function annonce_list() {
    $page   = max(1, (int)($_GET['p'] ?? 1));
    $offset = ($page - 1) * ITEMS_PER_PAGE;
    $q      = trim($_GET['q']         ?? '');
    $cat_id = (int)($_GET['category'] ?? 0);

    if ($q) {
        $annonces = annonce_search($q, $cat_id ?: null, ITEMS_PER_PAGE, $offset);
        // Compter uniquement les résultats correspondant aux filtres actifs
        $total    = annonce_count_search($q, $cat_id ?: null);
    } else {
        $annonces = annonce_find_all(ITEMS_PER_PAGE, $offset);
        $total    = annonce_count();
    }

    $nb_pages   = (int) ceil($total / ITEMS_PER_PAGE);
    $categories = category_find_all();

    include VIEWS_PATH . '/annonce/liste.php';
}


//  DÉTAIL D'UNE ANNONCE

function annonce_detail() {
    $id      = (int)($_GET['id'] ?? 0);
    $annonce = annonce_find_by_id($id);

    if (!$annonce || $annonce['statut'] !== 'active') {
        http_response_code(404);
        include VIEWS_PATH . '/errors/404.php';
        return;
    }

    // Annonces similaires (même catégorie)
    $similaires = annonce_search(
        $annonce['titre'],
        $annonce['category_id'],
        4
    );

    // CORRECTION ICI : Remplacez /annonce/create.php par /annonce/detail.php
    include VIEWS_PATH . '/annonce/detail.php';
}


//  CRÉER UNE ANNONCE (artisan connecté)


function annonce_create() {
    session_require_role('artisan');

    $artisan_id = $_SESSION['artisan_id'];
    $categories = category_find_all();
    $errors     = [];
    $old        = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'artisan_id'  => $artisan_id,
            'category_id' => (int)($_POST['category_id']  ?? 0),
            'titre'       => trim($_POST['titre']         ?? ''),
            'description' => trim($_POST['description']   ?? ''),
            'tarif_min'   => $_POST['tarif_min']          ?? '',
            'tarif_max'   => $_POST['tarif_max']          ?? '',
        ];
        $old = $data;

        // --- Validation ---
        if (!$data['category_id'])      $errors['category_id'] = 'Choisissez une catégorie.';
        if (empty($data['titre']))      $errors['titre']       = 'Le titre est obligatoire.';
        if (strlen($data['description']) < 30)
                                        $errors['description'] = 'La description doit faire au moins 30 caractères.';
        if (!empty($data['tarif_min']) && !is_numeric($data['tarif_min']))
                                        $errors['tarif_min']   = 'Tarif invalide.';
        if (!empty($data['tarif_max']) && !is_numeric($data['tarif_max']))
                                        $errors['tarif_max']   = 'Tarif invalide.';

        if (empty($errors)) {
            $id = annonce_insert($data);
            session_flash('success', 'Annonce publiée avec succès !');
            redirect(APP_URL . '/index.php?page=annonce-detail&id=' . $id);
        }
    }

    include VIEWS_PATH . '/annonce/create.php';
}


//  MODIFIER UNE ANNONCE


function annonce_edit() {
    session_require_role('artisan');

    $id      = (int)($_GET['id'] ?? 0);
    $annonce = annonce_find_by_id($id);

    // Vérifier que l'annonce appartient à l'artisan connecté
    if (!$annonce || $annonce['artisan_id'] !== $_SESSION['artisan_id']) {
        session_flash('error', 'Action non autorisée.');
        redirect(APP_URL . '/index.php?page=artisan-dashboard');
    }

    $categories = category_find_all();
    $errors     = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'category_id' => (int)($_POST['category_id']  ?? 0),
            'titre'       => trim($_POST['titre']         ?? ''),
            'description' => trim($_POST['description']   ?? ''),
            'tarif_min'   => $_POST['tarif_min']          ?? '',
            'tarif_max'   => $_POST['tarif_max']          ?? '',
        ];

        if (!$data['category_id'])   $errors['category_id'] = 'Choisissez une catégorie.';
        if (empty($data['titre']))   $errors['titre']       = 'Le titre est obligatoire.';
        if (strlen($data['description']) < 30)
                                     $errors['description'] = 'Description trop courte.';

        if (empty($errors)) {
            annonce_update($id, $data);
            session_flash('success', 'Annonce modifiée.');
            redirect(APP_URL . '/index.php?page=artisan-dashboard');
        }

        $annonce = array_merge($annonce, $data);
    }

    include VIEWS_PATH . '/annonce/edit.php';
}


//  CHANGER LE STATUT D'UNE ANNONCE

function annonce_toggle_statut() {
    session_require_role('artisan');

    // Action d'état : exige POST + token CSRF valide
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        session_flash('error', 'Méthode non autorisée.');
        redirect(APP_URL . '/index.php?page=artisan-dashboard');
    }
    csrf_check();

    $id      = (int)($_POST['id']    ?? 0);
    $statut  = trim($_POST['statut'] ?? '');
    $annonce = annonce_find_by_id($id);

    if (!$annonce || $annonce['artisan_id'] !== $_SESSION['artisan_id']) {
        session_flash('error', 'Action non autorisée.');
        redirect(APP_URL . '/index.php?page=artisan-dashboard');
    }

    // annonce_set_statut() valide la valeur en interne (whitelist)
    if (annonce_set_statut($id, $statut) === false) {
        session_flash('error', 'Statut invalide.');
        redirect(APP_URL . '/index.php?page=artisan-dashboard');
    }

    session_flash('success', 'Statut de l\'annonce mis à jour.');
    redirect(APP_URL . '/index.php?page=artisan-dashboard');
}

//  SUPPRIMER UNE ANNONCE


function annonce_remove() {
    session_require_role('artisan');

    $id      = (int)($_GET['id'] ?? 0);
    $annonce = annonce_find_by_id($id);

    if (!$annonce || $annonce['artisan_id'] !== $_SESSION['artisan_id']) {
        session_flash('error', 'Action non autorisée.');
        redirect(APP_URL . '/index.php?page=artisan-dashboard');
    }

    annonce_delete($id);
    session_flash('success', 'Annonce supprimée.');
    redirect(APP_URL . '/index.php?page=artisan-dashboard');
}
