<?php

$page_title = 'Gestion des Utilisateurs';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid p-0">
  <div class="row g-0">

    <!-- SIDEBAR -->
        <?php include __DIR__ . '/../../includes/admin_sidebar.php'; ?>


    <!-- CONTENU -->
    <div class="col-lg-10" style="background:var(--cream);min-height:100vh">
      <div class="p-4">

        <!-- Flashs -->
        <?php foreach (['success','error','info'] as $type): ?>
          <?php if ($msg = session_get_flash($type)): ?>
            <div class="alert alert-<?= $type==='error'?'danger':$type ?> alert-dismissible fade show">
              <?= e($msg) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>

        <!-- Header & filtre rôle -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
          <div>
            <h2 style="font-size:1.6rem;margin-bottom:4px">Utilisateurs</h2>
            <p class="text-muted mb-0" style="font-size:.88rem">Total : <strong><?= $total ?></strong> inscrits</p>
          </div>
          <div class="d-flex gap-2 flex-wrap">
            <!-- Filtre par rôle -->
            <div class="d-flex gap-1">
              <?php foreach ([''=>'Tous', 'client'=>'Clients', 'artisan'=>'Artisans', 'admin'=>'Admins'] as $r => $label): ?>
              <a href="<?= APP_URL ?>/index.php?page=admin-users<?= $r?'&role='.$r:'' ?>"
                 class="btn btn-sm <?= ($_GET['role']??'')===$r?'btn-primary':'btn-outline-secondary' ?>"
                 style="border-radius:50px;font-size:.8rem">
                <?= $label ?>
              </a>
              <?php endforeach; ?>
            </div>
            <!-- Recherche -->
            <form class="d-flex" method="GET" action="<?= APP_URL ?>/index.php">
              <input type="hidden" name="page" value="admin-users">
              <div class="input-group">
                <span class="input-group-text bg-white border-0 shadow-sm"><i class="bi bi-search"></i></span>
                <input type="text" name="q" class="form-control border-0 shadow-sm" placeholder="Rechercher..." value="<?= e($_GET['q'] ?? '') ?>" style="font-size:.9rem;width:200px">
              </div>
            </form>
          </div>
        </div>

        <!-- Liste -->
        <div style="background:var(--white);border-radius:16px;overflow:hidden;box-shadow:var(--shadow)">
          <table class="table mb-0" style="font-size:.88rem">
            <thead style="background:var(--cream)">
              <tr>
                <th style="padding:1rem 1.5rem;color:var(--muted);font-weight:500;border:0">Utilisateur</th>
                <th style="padding:1rem;color:var(--muted);font-weight:500;border:0">Rôle</th>
                <th style="padding:1rem;color:var(--muted);font-weight:500;border:0">Inscription</th>
                <th style="padding:1rem;color:var(--muted);font-weight:500;border:0">Statut</th>
                <th style="padding:1rem 1.5rem;color:var(--muted);font-weight:500;border:0;text-align:right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
              <tr style="border-bottom:1px solid var(--cream-dark);vertical-align:middle">
                <td style="padding:1rem 1.5rem">
                  <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-weight:700">
                      <?= strtoupper(mb_substr($u['prenom'], 0, 1)) ?>
                    </div>
                    <div>
                      <div style="font-weight:600;color:var(--navy)"><?= e($u['prenom']) ?> <?= e($u['nom']) ?></div>
                      <div style="font-size:.78rem;color:var(--muted)"><?= e($u['email']) ?></div>
                    </div>
                  </div>
                </td>
                <td style="padding:1rem">
                  <?php
                  $role_colors = [
                    'client'  => 'background:#DBEAFE;color:#1E40AF',
                    'artisan' => 'background:#D1FAE5;color:#065F46',
                    'admin'   => 'background:#FEE2E2;color:#991B1B',
                  ];
                  ?>
                  <span style="<?= $role_colors[$u['role']] ?? '' ?>;padding:4px 12px;border-radius:50px;font-size:.75rem;font-weight:600;text-transform:uppercase">
                    <?= $u['role'] ?>
                  </span>
                </td>
                <td style="padding:1rem;color:var(--muted)"><?= format_date($u['created_at']) ?></td>
                <td style="padding:1rem">
                  <span style="<?= $u['is_active'] ? 'color:#10B981' : 'color:#EF4444' ?>;font-size:.85rem;font-weight:600">
                    <i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>
                    <?= $u['is_active'] ? 'Actif' : 'Banni' ?>
                  </span>
                </td>
                <td style="padding:1rem 1.5rem;text-align:right">
                  <div class="dropdown">
                    <button class="btn btn-sm bg-light border" type="button" data-bs-toggle="dropdown">
                      <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="font-size:.85rem">
                      <li>
                        <!-- Toggle activation : POST + CSRF -->
                        <form method="POST"
                              action="<?= APP_URL ?>/index.php?page=admin-toggle-user"
                              style="margin:0">
                          <?= csrf_field() ?>
                          <input type="hidden" name="id"     value="<?= $u['id'] ?>">
                          <input type="hidden" name="status" value="<?= $u['is_active'] ? 0 : 1 ?>">
                          <button type="submit" class="dropdown-item">
                            <i class="bi bi-shield-lock me-2"></i><?= $u['is_active'] ? 'Désactiver' : 'Réactiver' ?>
                          </button>
                        </form>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <!-- Suppression : POST + CSRF + confirmation JS -->
                        <form method="POST"
                              action="<?= APP_URL ?>/index.php?page=admin-delete-user"
                              style="margin:0"
                              onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')">
                          <?= csrf_field() ?>
                          <input type="hidden" name="id" value="<?= $u['id'] ?>">
                          <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-trash me-2"></i>Supprimer
                          </button>
                        </form>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($users)): ?>
              <tr>
                <td colspan="5" class="text-center py-5">
                  <i class="bi bi-people" style="font-size:3rem;color:var(--cream-dark)"></i>
                  <p class="text-muted mt-3">Aucun utilisateur trouvé.</p>
                </td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>

          <!-- Pagination -->
          <?php if (($nb_pages ?? 1) > 1): ?>
          <div class="p-3 d-flex justify-content-center">
            <nav><ul class="pagination mb-0">
              <?php for ($i=1; $i<=$nb_pages; $i++): ?>
              <li class="page-item <?= $i===$page?'active':'' ?>">
                <a class="page-link" href="<?= APP_URL ?>/index.php?page=admin-users&p=<?= $i ?><?= isset($_GET['role'])?'&role='.e($_GET['role']):'' ?>">
                  <?= $i ?>
                </a>
              </li>
              <?php endfor; ?>
            </ul></nav>
          </div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
