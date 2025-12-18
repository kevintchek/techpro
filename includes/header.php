<!-- ========== HEADER ========================================== -->
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? e($page_title) . ' — ' : '' ?><?= APP_NAME ?></title>
  <meta name="description" content="<?= isset($page_desc) ? e($page_desc) : 'Trouvez les meilleurs artisans près de chez vous.' ?>">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Styles personnalisés -->
  <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- ========== NAVBAR ========================================== -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand navbar-brand-name" href="<?= APP_URL ?>/index.php?page=home">
      Tech<span>Pro</span>
    </a>

    <!-- Toggle mobile -->
    <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navMain">
      <i class="bi bi-list text-white fs-4"></i>
    </button>

    <div class="collapse navbar-collapse" id="navMain">

      <!-- Liens centre -->
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link <?= ($page ?? '') === 'artisans' ? 'active' : '' ?>"
             href="<?= APP_URL ?>/index.php?page=artisans">
            <i class="bi bi-person-badge me-1"></i>Artisans
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($page ?? '') === 'annonces' ? 'active' : '' ?>"
             href="<?= APP_URL ?>/index.php?page=annonces">
            <i class="bi bi-grid me-1"></i>Annonces
          </a>
        </li>
        <?php if (session_is_logged() && $_SESSION['user_role'] === 'admin'): ?>
        <li class="nav-item">
          <a class="nav-link" href="<?= APP_URL ?>/index.php?page=dashboard">
            <i class="bi bi-shield-check me-1"></i>Admin
          </a>
        </li>
        <?php endif; ?>
      </ul>

      <!-- Droite : auth ou user menu -->
      <ul class="navbar-nav align-items-center gap-2">
        <?php if (session_is_logged()): ?>

          <!-- Notif messages (artisan) -->
          <?php if ($_SESSION['user_role'] === 'artisan' && !empty($_SESSION['artisan_id'])): ?>
            <?php $nb = message_count_unread($_SESSION['artisan_id']); ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= APP_URL ?>/index.php?page=message-inbox">
                <i class="bi bi-envelope"></i>
                <?php if ($nb > 0): ?><span class="badge-notif"><?= $nb ?></span><?php endif; ?>
              </a>
            </li>
          <?php endif; ?>

          <!-- Dropdown utilisateur -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
               data-bs-toggle="dropdown">
              <span style="width:32px;height:32px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:var(--navy)">
                <?= strtoupper(mb_substr($_SESSION['user_prenom'], 0, 1)) ?>
              </span>
              <span style="color:rgba(255,255,255,.85);font-size:.9rem">
                <?= e($_SESSION['user_prenom']) ?>
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="border-radius:12px;min-width:200px">
              <?php if ($_SESSION['user_role'] === 'artisan'): ?>
                <li><a class="dropdown-item" href="<?= APP_URL ?>/index.php?page=artisan-dashboard">
                  <i class="bi bi-house me-2"></i>Mon espace</a></li>
                <li><a class="dropdown-item" href="<?= APP_URL ?>/index.php?page=artisan-edit">
                  <i class="bi bi-pencil me-2"></i>Modifier le profil</a></li>
                <li><a class="dropdown-item" href="<?= APP_URL ?>/index.php?page=annonce-create">
                  <i class="bi bi-plus-circle me-2"></i>Nouvelle annonce</a></li>
              <?php elseif ($_SESSION['user_role'] === 'admin'): ?>
                <li><a class="dropdown-item" href="<?= APP_URL ?>/index.php?page=dashboard">
                  <i class="bi bi-shield-check me-2"></i>Administration</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/index.php?page=logout">
                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
            </ul>
          </li>

        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/index.php?page=login">Connexion</a>
          </li>
          <li class="nav-item">
            <a class="nav-link btn-nav-cta" href="<?= APP_URL ?>/index.php?page=register">
              Inscription gratuite
            </a>
          </li>
        <?php endif; ?>
      </ul>

    </div><!-- /collapse -->
  </div>
</nav>

<!-- ========== MESSAGES FLASH ================================== -->
<?php foreach (['success','error','info'] as $type): ?>
  <?php if (session_has_flash($type)): ?>
    <div class="container mt-3">
      <div class="flash-<?= $type ?> d-flex align-items-center gap-2">
        <i class="bi bi-<?= $type === 'success' ? 'check-circle' : ($type === 'error' ? 'x-circle' : 'info-circle') ?>"></i>
        <?= e(session_get_flash($type)) ?>
      </div>
    </div>
  <?php endif; ?>
<?php endforeach; ?>
