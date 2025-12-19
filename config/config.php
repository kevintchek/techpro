<?php

//  Configuration globale de l'application


// --- Base de données ---
define('DB_HOST',    'localhost');
define('DB_NAME',    'artisan_app');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// --- Application ---
define('APP_NAME',    'TechPro');
define('APP_URL',     'http://localhost/techpro-app');
define('APP_VERSION', '1.0.0');

// --- Environnement ('development' | 'production') ---
// Passer à 'production' avant le déploiement (désactive les infos de debug).
define('ENV', 'development');

// --- Chemins  ---
define('ROOT_PATH',    dirname(__DIR__));
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('UPLOADS_PATH', ROOT_PATH . '/assets/uploads');
define('UPLOADS_URL',  APP_URL   . '/assets/uploads');

// --- Upload photos ---
define('PHOTO_MAX_SIZE',  2 * 1024 * 1024); // 2 Mo
define('PHOTO_TYPES',     ['image/jpeg', 'image/png', 'image/webp']);
define('PHOTO_DEFAULT',   'default.png');

// --- Pagination ---
define('ITEMS_PER_PAGE', 12);

// --- Session ---
define('SESSION_NAME',     'artisan_session');
define('SESSION_LIFETIME', 3600); // 1 heure en secondes

// --- Sécurité ---
define('BCRYPT_COST', 12); // coût du hash bcrypt pour les mots de passe

// --- Emails (pour les notifications) ---
define('MAIL_FROM',    'noreply@techpro-app.com');
define('MAIL_FROM_NAME', APP_NAME);


date_default_timezone_set('Africa/Douala');
