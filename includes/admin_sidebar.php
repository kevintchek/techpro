<!-- Sidebar admin réutilisable avec support mobile -->
<?php
$current_page = $_GET['page'] ?? '';
$avis_count = (int) db_scalar("SELECT COUNT(*) FROM reviews WHERE is_approved = 0");
?>

<!-- ===== TOPBAR MOBILE ADMIN ===== -->
<div class="d-lg-none" style="background:var(--navy);padding:.75rem 1rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:1030">
  <div class="dash-logo" style="font-size:1.2rem;margin:0">Tech<span>Pro</span></div>
  <button class="btn btn-sm border-0" style="color:var(--gold)" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar">
    <i class="bi bi-list fs-4"></i>
  </button>
</div>

<!-- ===== OFFCANVAS MOBILE ===== -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="adminSidebar"
     style="width:260px;background:var(--navy)">
  <div class="offcanvas-header">
    <div class="dash-logo">Tech<span>Pro</span></div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body p-0">
    <nav class="nav flex-column gap-1 p-3">
      <a class="nav-link <?= $current_page === 'dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=dashboard">
        <i class="bi bi-grid-1x2"></i>Tableau de bord
      </a>
      <a class="nav-link <?= $current_page === 'admin-users' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-users">
        <i class="bi bi-people"></i>Utilisateurs
      </a>
      <a class="nav-link <?= $current_page === 'admin-artisans' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-artisans">
        <i class="bi bi-person-badge"></i>Artisans
      </a>
      <a class="nav-link <?= $current_page === 'admin-reviews' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-reviews">
        <i class="bi bi-star"></i>Modération avis
        <?php if ($avis_count > 0): ?>
          <span class="badge-notif"><?= $avis_count ?></span>
        <?php endif; ?>
      </a>
      <a class="nav-link <?= $current_page === 'admin-categories' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-categories">
        <i class="bi bi-tags"></i>Catégories
      </a>
      <hr style="border-color:rgba(255,255,255,.1)">
      <a class="nav-link" href="<?= APP_URL ?>/index.php?page=home">
        <i class="bi bi-house"></i>Voir le site
      </a>
      <a class="nav-link" href="<?= APP_URL ?>/index.php?page=logout" style="color:rgba(255,100,100,.7)">
        <i class="bi bi-box-arrow-right"></i>Déconnexion
      </a>
    </nav>
  </div>
</div>

<!-- ===== SIDEBAR Bureau ===== -->
<div class="col-lg-2 d-none d-lg-block">
  <div class="dash-sidebar">
    <div class="dash-logo">Tech<span>Pro</span></div>
    <nav class="nav flex-column gap-1">
      <a class="nav-link <?= $current_page === 'dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=dashboard">
        <i class="bi bi-grid-1x2"></i>Tableau de bord
      </a>
      <a class="nav-link <?= $current_page === 'admin-users' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-users">
        <i class="bi bi-people"></i>Utilisateurs
      </a>
      <a class="nav-link <?= $current_page === 'admin-artisans' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-artisans">
        <i class="bi bi-person-badge"></i>Artisans
      </a>
      <a class="nav-link <?= $current_page === 'admin-reviews' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-reviews">
        <i class="bi bi-star"></i>Modération avis
        <?php if ($avis_count > 0): ?>
          <span class="badge-notif"><?= $avis_count ?></span>
        <?php endif; ?>
      </a>
      <a class="nav-link <?= $current_page === 'admin-categories' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?page=admin-categories">
        <i class="bi bi-tags"></i>Catégories
      </a>
      <hr style="border-color:rgba(255,255,255,.1)">
      <a class="nav-link" href="<?= APP_URL ?>/index.php?page=home">
        <i class="bi bi-house"></i>Voir le site
      </a>
      <a class="nav-link" href="<?= APP_URL ?>/index.php?page=logout" style="color:rgba(255,100,100,.7)">
        <i class="bi bi-box-arrow-right"></i>Déconnexion
      </a>
    </nav>
  </div>
</div>
