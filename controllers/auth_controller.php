<?php

require_once __DIR__ . '/../models/models.php';
require_once __DIR__ . '/../includes/session.php';

//  INSCRIPTION

function auth_register() {
    $errors = [];
    $old    = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom      = trim($_POST['nom']      ?? '');
        $prenom   = trim($_POST['prenom']   ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');
        $role     = $_POST['role']          ?? 'client';

        $old = compact('nom', 'prenom', 'email', 'role');

        // --- Validation ---
        if (empty($nom))    $errors['nom']    = 'Le nom est obligatoire.';
        if (empty($prenom)) $errors['prenom'] = 'Le prénom est obligatoire.';

        if (empty($email)) {
            $errors['email'] = 'L\'email est obligatoire.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif ($password !== $confirm) {
            $errors['confirm'] = 'Les mots de passe ne correspondent pas.';
        }

        if (!in_array($role, ['client', 'artisan'])) {
            $errors['role'] = 'Rôle invalide.';
        }

        if (empty($errors)) {
            $user_id = user_create([
                'nom'      => $nom,
                'prenom'   => $prenom,
                'email'    => $email,
                'password' => $password,
                'role'     => $role,
            ]);

            if ($user_id === false) {
                $errors['email'] = 'Cet email est déjà utilisé.';
            } else {
                session_flash('success', 'Compte créé avec succès ! Connectez-vous.');
                redirect(APP_URL . '/index.php?page=login');
            }
        }
    }

    include VIEWS_PATH . '/auth/register.php';
}


//  CONNEXION


function auth_login() {
    if (session_is_logged()) {
        redirect(APP_URL . '/index.php?page=dashboard');
    }

    $errors = [];
    $old    = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $old      = ['email' => $email];

        if (empty($email) || empty($password)) {
            $errors['global'] = 'Email et mot de passe requis.';
        } else {
            $user = user_login($email, $password);

            if (!$user) {
                $errors['global'] = 'Identifiants incorrects ou compte désactivé.';
            } else {
                // --- Initialiser la session ---
                session_set_user($user);

                // Si artisan → charger le profil artisan
                if ($user['role'] === 'artisan') {
                    $artisan = artisan_find_by_user($user['id']);
                    if ($artisan) {
                        $_SESSION['artisan_id'] = $artisan['id'];
                    }
                }

                session_flash('success', 'Bienvenue ' . htmlspecialchars($user['prenom']) . ' !');
                redirect(APP_URL . '/index.php?page=dashboard');
            }
        }
    }

    include VIEWS_PATH . '/auth/login.php';
}

//  DÉCONNEXION


function auth_logout() {
    session_destroy_all();
    session_flash('success', 'Vous avez été déconnecté.');
    redirect(APP_URL . '/index.php?page=login');
}


//  MOT DE PASSE OUBLIÉ


function auth_forgot_password() {
    $errors  = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide.';
        } else {
            $user = user_find_by_email($email);

            if ($user) {
                $token   = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', time() + 3600);

                db_execute(
                    "UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?",
                    [$token, $expires, $user['id']]
                );

                $link = APP_URL . '/index.php?page=reset-password&token=' . $token;
                // mail($email, 'Réinitialisation du mot de passe',
                //     'Cliquez ici : ' . $link);
                // En dev : afficher le lien directement
                if (ENV === 'development') {
                    session_flash('info', 'Lien de réinitialisation : ' . $link);
                }
            }
            // Même message si l'email n'existe pas (sécurité)
            $success = true;
        }
    }

    include VIEWS_PATH . '/auth/forgot_password.php';
}


//  RÉINITIALISATION DU MOT DE PASSE


function auth_reset_password() {
    $token  = trim($_GET['token'] ?? '');
    $errors = [];

    $user = db_fetch_one(
        "SELECT * FROM users
         WHERE reset_token = ? AND reset_expires > NOW()",
        [$token]
    );

    if (!$user) {
        session_flash('error', 'Lien invalide ou expiré.');
        redirect(APP_URL . '/index.php?page=forgot-password');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        if (strlen($password) < 8) {
            $errors['password'] = 'Au moins 8 caractères requis.';
        } elseif ($password !== $confirm) {
            $errors['confirm'] = 'Les mots de passe ne correspondent pas.';
        }

        if (empty($errors)) {
            user_update_password($user['id'], $password);

            db_execute(
                "UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = ?",
                [$user['id']]
            );

            session_flash('success', 'Mot de passe mis à jour. Connectez-vous.');
            redirect(APP_URL . '/index.php?page=login');
        }
    }

    include VIEWS_PATH . '/auth/reset_password.php';
}
