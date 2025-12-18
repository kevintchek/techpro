<?php

require_once __DIR__ . '/../models/models.php';
require_once __DIR__ . '/../includes/session.php';


//  SOUMETTRE UN AVIS (client connecté)

function review_submit() {
    session_require_login();

    // Seuls les clients peuvent noter
    if ($_SESSION['user_role'] === 'artisan') {
        session_flash('error', 'Les artisans ne peuvent pas laisser d\'avis.');
        redirect($_SERVER['HTTP_REFERER'] ?? APP_URL);
    }

    $artisan_id = (int)($_POST['artisan_id'] ?? 0);
    $note       = (int)($_POST['note']       ?? 0);
    $commentaire = trim($_POST['commentaire'] ?? '');
    $errors      = [];

    if (!$artisan_id || !artisan_find_by_id($artisan_id)) {
        session_flash('error', 'Artisan introuvable.');
        redirect(APP_URL . '/index.php?page=artisans');
    }

    if ($note < 1 || $note > 5)    $errors[] = 'La note doit être entre 1 et 5.';
    if (strlen($commentaire) < 10) $errors[] = 'Le commentaire doit faire au moins 10 caractères.';

    if (!empty($errors)) {
        session_flash('error', implode(' ', $errors));
        redirect(APP_URL . '/index.php?page=artisan-profil&id=' . $artisan_id);
    }

    $result = review_create([
        'artisan_id'  => $artisan_id,
        'user_id'     => $_SESSION['user_id'],
        'note'        => $note,
        'commentaire' => $commentaire,
    ]);

    if ($result === false) {
        session_flash('error', 'Vous avez déjà laissé un avis pour cet artisan.');
    } else {
        session_flash('success', 'Avis soumis. Il sera visible après modération.');
    }

    redirect(APP_URL . '/index.php?page=artisan-profil&id=' . $artisan_id);
}


//  APPROUVER UN AVIS (admin)

function review_do_approve() {
    session_require_role('admin');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        session_flash('error', 'Méthode non autorisée.');
        redirect(APP_URL . '/index.php?page=admin-reviews');
    }
    csrf_check();

    $id     = (int)($_POST['id'] ?? 0);
    $review = db_fetch_one("SELECT * FROM reviews WHERE id = ?", [$id]);

    if ($review) {
        review_approve($id);
        artisan_recalculate_note($review['artisan_id']);
        session_flash('success', 'Avis approuvé.');
    }

    redirect(APP_URL . '/index.php?page=admin-reviews');
}


//  REJETER UN AVIS (admin)

function review_do_reject() {
    session_require_role('admin');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        session_flash('error', 'Méthode non autorisée.');
        redirect(APP_URL . '/index.php?page=admin-reviews');
    }
    csrf_check();

    $id     = (int)($_POST['id'] ?? 0);
    $review = db_fetch_one("SELECT * FROM reviews WHERE id = ?", [$id]);

    if ($review) {
        review_reject($id);
        artisan_recalculate_note($review['artisan_id']);
        session_flash('info', 'Avis masqué (non approuvé).');
    }

    redirect(APP_URL . '/index.php?page=admin-reviews');
}


//  SUPPRIMER UN AVIS (admin)

function review_do_delete() {
    session_require_role('admin');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        session_flash('error', 'Méthode non autorisée.');
        redirect(APP_URL . '/index.php?page=admin-reviews');
    }
    csrf_check();

    $id     = (int)($_POST['id'] ?? 0);
    $review = db_fetch_one("SELECT * FROM reviews WHERE id = ?", [$id]);

    if ($review) {
        review_delete($id);
        artisan_recalculate_note($review['artisan_id']);
        session_flash('success', 'Avis supprimé.');
    }

    redirect(APP_URL . '/index.php?page=admin-reviews');
}


