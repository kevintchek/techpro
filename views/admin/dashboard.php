<?php

$page_title = 'Mon espace artisan';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid p-0">
  <div class="row g-0">

    <!-- ===== SIDEBAR ===== -->
    <div class="col-lg-2 d-none d-lg-block">
      <div class="dash-sidebar">
        <div class="dash-logo">Artisan<span>App</span></div>

        <nav class="nav flex-column gap-1">
          <a class="nav-link active" href="<?= APP_URL ?>/index.php?page=artisan-dashboard">
            <i class="bi bi-house"></i>Tableau de bord
          </a>
          <a class="nav-link" href="<?= APP_URL ?>/index.php?page=annonce-create">
            <i class="bi bi-plus-circle"></i>Nouvelle annonce
          </a>
          <a class="nav-link" href="<?= APP_URL ?>/index.php?page=message-inbox">
            <i class="bi bi-envelope"></i>Messages
            <?php if ($non_lus > 0): ?>
              <span class="badge-notif"><?= $non_lus ?></span>
            <?php endif; ?>
          </a>
          <a class="nav-link" href="<?= APP_URL ?>/index.php?page=artisan-edit">
            <i class="bi bi-pencil-square"></i>Mon profil
          </a>
          <a class="nav-link" href="<?= APP_URL ?>/index.php?page=artisan-profil&id=<?= $artisan['id'] ?>">
            <i class="bi bi-eye"></i>Voir mon profil
          </a>
          <hr style="border-color:rgba(255,255,255,.1);margin:.5rem 0">
          <a class="nav-link" href="<?= APP_URL ?>/index.php?page=logout"
             style="color:rgba(255,100,100,.7)">
            <i class="bi bi-box-arrow-right"></i>Déconnexion
          </a>
        </nav>
      </div>
    </div>

    <!-- ===== CONTENU ===== -->
    <div class="col-lg-10" style="background:var(--cream);min-height:100vh">
      <div class="p-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
          <div>
            <h2 style="font-size:1.6rem;margin-bottom:2px">
              Bonjour, <?= e($_SESSION['user_prenom']) ?> 👋
            </h2>
            <p class="text-muted mb-0" style="font-size:.88rem">
              <?= e($artisan['categorie']) ?> — <?= e($artisan['ville']) ?>
            </p>
          </div>
          <a href="<?= APP_URL ?>/index.php?page=annonce-create" class="btn-gold">
            <i class="bi bi-plus-lg me-2"></i>Nouvelle annonce
          </a>
        </div>

        <!-- Stat cards -->
        <div class="row g-3 mb-4">
          <div class="col-6 col-md-3">
            <div class="stat-card">
              <div class="stat-num"><?= count($annonces) ?></div>
              <div class="stat-label"><i class="bi bi-grid me-1"></i>Annonces</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-card" style="border-left-color:#10B981">
              <div class="stat-num"><?= count($reviews) ?></div>
              <div class="stat-label"><i class="bi bi-star me-1"></i>Avis reçus</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-card" style="border-left-color:#3B82F6">
              <div class="stat-num"><?= $artisan['nb_avis'] > 0 ? number_format($artisan['note_moyenne'], 1) : '—' ?></div>
              <div class="stat-label"><i class="bi bi-star-fill me-1"></i>Note moyenne</div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="stat-card" style="border-left-color:#8B5CF6">
              <div class="stat-num"><?= $non_lus ?></div>
              <div class="stat-label"><i class="bi bi-envelope me-1"></i>Non lus</div>
            </div>
          </div>
        </div>

        <div class="row g-4">

          <!-- Mes annonces -->
          <div class="col-lg-8">
            <div style="background:var(--white);border-radius:16px;padding:1.5rem;box-shadow:var(--shadow)">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Mes annonces</h5>
                <a href="<?= APP_URL ?>/index.php?page=annonce-create"
                   style="font-size:.85rem;color:var(--gold-dark);font-weight:600">
                  + Ajouter
                </a>
              </div>

              <?php if (empty($annonces)): ?>
              <div class="text-center py-4">
                <i class="bi bi-grid" style="font-size:2.5rem;color:var(--muted)"></i>
                <p class="text-muted mt-2 mb-3">Aucune annonce pour le moment</p>
                <a href="<?= APP_URL ?>/index.php?page=annonce-create" class="btn-gold btn-sm">
                  Créer ma première annonce
                </a>
              </div>
              <?php else: ?>
              <div class="table-responsive">
                <table class="table mb-0" style="font-size:.9rem">
                  <thead>
                    <tr style="border-bottom:2px solid var(--cream-dark)">
                      <th style="color:var(--muted);font-weight:500;padding:.8rem 0">Titre</th>
                      <th style="color:var(--muted);font-weight:500">Tarif</th>
                      <th style="color:var(--muted);font-weight:500">Statut</th>
                      <th style="color:var(--muted);font-weight:500">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($annonces as $ann): ?>
                    <tr style="border-bottom:1px solid var(--cream-dark)">
                      <td style="padding:.85rem 0">
                        <div class="fw-500" style="color:var(--navy)"><?= e($ann['titre']) ?></div>
                        <small class="text-muted"><?= format_date($ann['created_at']) ?></small>
                      </td>
                      <td>
                        <?php if ($ann['tarif_min']): ?>
                          <span style="color:var(--gold-dark);font-weight:600">
                            <?= number_format($ann['tarif_min'], 0, ',', ' ') ?> FCFA
                          </span>
                        <?php else: ?>
                          <span class="text-muted">—</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php
                        $badge_colors = [
                          'active'    => 'background:#D1FAE5;color:#065F46',
                          'inactive'  => 'background:#FEF3C7;color:#92400E',
                          'suspendue' => 'background:#FEE2E2;color:#991B1B',
                        ];
                        $style = $badge_colors[$ann['statut']] ?? '';
                        ?>
                        <span style="<?= $style ?>;padding:3px 10px;border-radius:50px;font-size:.78rem;font-weight:600">
                          <?= ucfirst(e($ann['statut'])) ?>
                        </span>
                      </td>
                      <td>
                        <div class="d-flex gap-2">
                          <a href="<?= APP_URL ?>/index.php?page=annonce-edit&id=<?= $ann['id'] ?>"
                             class="btn btn-sm" style="background:var(--cream);border-radius:6px;padding:4px 10px;font-size:.8rem;color:var(--navy)">
                            <i class="bi bi-pencil"></i>
                          </a>
                          <!-- Toggle statut : POST + CSRF (protection contre les attaques CSRF via lien) -->
                          <form method="POST"
                                action="<?= APP_URL ?>/index.php?page=annonce-statut"
                                style="display:inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id"     value="<?= $ann['id'] ?>">
                            <input type="hidden" name="statut" value="<?= $ann['statut'] === 'active' ? 'inactive' : 'active' ?>">
                            <button type="submit"
                                    class="btn btn-sm"
                                    style="background:var(--cream);border-radius:6px;padding:4px 10px;font-size:.8rem;color:var(--navy);border:0"
                                    title="<?= $ann['statut'] === 'active' ? 'Désactiver' : 'Activer' ?>">
                              <i class="bi bi-<?= $ann['statut'] === 'active' ? 'pause-circle' : 'play-circle' ?>"></i>
                            </button>
                          </form>
                          <a href="<?= APP_URL ?>/index.php?page=annonce-delete&id=<?= $ann['id'] ?>"
                             onclick="return confirm('Supprimer cette annonce ?')"
                             class="btn btn-sm" style="background:#FEE2E2;border-radius:6px;padding:4px 10px;font-size:.8rem;color:#991B1B">
                            <i class="bi bi-trash"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Derniers avis + messages -->
          <div class="col-lg-4 d-flex flex-column gap-4">

            <!-- Avis récents -->
            <div style="background:var(--white);border-radius:16px;padding:1.5rem;box-shadow:var(--shadow)">
              <h5 class="mb-3">Derniers avis</h5>
              <?php if (empty($reviews)): ?>
                <p class="text-muted" style="font-size:.88rem">Aucun avis reçu.</p>
              <?php else: ?>
                <?php foreach (array_slice($reviews, 0, 3) as $rev): ?>
                <div class="mb-3 pb-3" style="border-bottom:1px solid var(--cream-dark)">
                  <div class="d-flex justify-content-between">
                    <span style="font-size:.88rem;font-weight:500;color:var(--navy)">
                      <?= e($rev['prenom'] ?? '') ?> <?= e(mb_substr($rev['nom'] ?? '', 0, 1)) ?>.
                    </span>
                    <span class="stars" style="font-size:.82rem"><?= render_stars($rev['note']) ?></span>
                  </div>
                  <p class="text-muted mb-0" style="font-size:.82rem">
                    <?= e(mb_substr($rev['commentaire'], 0, 70)) ?>…
                  </p>
                </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <!-- Messages récents -->
            <div style="background:var(--white);border-radius:16px;padding:1.5rem;box-shadow:var(--shadow)">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Messages</h5>
                <?php if ($non_lus > 0): ?>
                <span class="badge-notif"><?= $non_lus ?> non lu<?= $non_lus > 1 ? 's' : '' ?></span>
                <?php endif; ?>
              </div>
              <?php if (empty($messages)): ?>
                <p class="text-muted" style="font-size:.88rem">Aucun message reçu.</p>
              <?php else: ?>
                <?php foreach (array_slice($messages, 0, 4) as $msg): ?>
                <a href="<?= APP_URL ?>/index.php?page=message-read&id=<?= $msg['id'] ?>"
                   class="text-decoration-none">
                  <div class="mb-3 p-2 rounded" style="<?= !$msg['is_read'] ? 'background:var(--cream);border-left:3px solid var(--gold)' : '' ?>">
                    <div class="d-flex justify-content-between">
                      <span style="font-size:.88rem;font-weight:<?= !$msg['is_read'] ? '600' : '400' ?>;color:var(--navy)">
                        <?= e($msg['nom']) ?> <?= e($msg['prenom']) ?>
                      </span>
                      <small class="text-muted"><?= format_date($msg['created_at'], 'd/m') ?></small>
                    </div>
                    <p class="text-muted mb-0" style="font-size:.82rem">
                      <?= e(mb_substr($msg['contenu'], 0, 55)) ?>…
                    </p>
                  </div>
                </a>
                <?php endforeach; ?>
                <a href="<?= APP_URL ?>/index.php?page=message-inbox"
                   style="font-size:.85rem;color:var(--gold-dark);font-weight:600">
                  Voir tous les messages <i class="bi bi-arrow-right"></i>
                </a>
              <?php endif; ?>
            </div>

          </div><!-- /col-4 -->
        </div><!-- /row -->
      </div><!-- /p-4 -->
    </div><!-- /col-10 -->
  </div><!-- /row -->
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
