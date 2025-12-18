<?php

require_once __DIR__ . '/../models/models.php';
require_once __DIR__ . '/../includes/session.php';


//  ENVOYER UN MESSAGE À UN ARTISAN

function message_send() {
    session_require_login();

    $artisan_id = (int)($_POST['artisan_id'] ?? 0);
    $contenu    = trim($_POST['contenu']     ?? '');

    if (!$artisan_id || !artisan_find_by_id($artisan_id)) {
        session_flash('error', 'Artisan introuvable.');
        redirect(APP_URL . '/index.php?page=artisans');
    }

    if (strlen($contenu) < 5) {
        session_flash('error', 'Le message est trop court.');
        redirect(APP_URL . '/index.php?page=artisan-profil&id=' . $artisan_id);
    }

    message_create([
        'sender_id'  => $_SESSION['user_id'],
        'artisan_id' => $artisan_id,
        'contenu'    => $contenu,
    ]);

    session_flash('success', 'Message envoyé avec succès !');
    redirect(APP_URL . '/index.php?page=artisan-profil&id=' . $artisan_id);
}


//  BOÎTE DE RÉCEPTION ARTISAN


function message_inbox() {
    session_require_role('artisan');

    $artisan_id = $_SESSION['artisan_id'];
    $messages   = message_find_for_artisan($artisan_id);
    $non_lus    = message_count_unread($artisan_id);

    // Marquer tous comme lus à l'ouverture
    message_mark_all_read($artisan_id);

    include VIEWS_PATH . '/message/inbox.php';
}


//  LIRE UN MESSAGE (marquer comme lu)

function message_read() {
    session_require_role('artisan');

    $id      = (int)($_GET['id'] ?? 0);
    $message = message_find_by_id($id);

    // Vérifier que le message appartient à l'artisan connecté
    if (!$message || $message['artisan_id'] !== $_SESSION['artisan_id']) {
        session_flash('error', 'Message introuvable.');
        redirect(APP_URL . '/index.php?page=message-inbox');
    }

    message_mark_read($id);

    include VIEWS_PATH . '/message/read.php';
}


//  SUPPRIMER UN MESSAGE

function message_remove() {
    session_require_role('artisan');

    $id      = (int)($_GET['id'] ?? 0);
    $message = message_find_by_id($id);

    if (!$message || $message['artisan_id'] !== $_SESSION['artisan_id']) {
        session_flash('error', 'Message introuvable.');
        redirect(APP_URL . '/index.php?page=message-inbox');
    }

    message_delete($id);
    session_flash('success', 'Message supprimé.');
    redirect(APP_URL . '/index.php?page=message-inbox');
}
