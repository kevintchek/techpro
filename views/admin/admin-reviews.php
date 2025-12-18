<?php

$page_title = 'Modération des avis';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid p-0">
  <div class="row g-0">

    <?php include __DIR__ . '/../../includes/admin_sidebar.php'; ?>


    <!-- ===== CONTENU ===== -->
    <div class="col-lg-10" style="background:var(--cream);min-height:100vh">
      <div class="p-4">

        <!-- HEADER -->
        <div class="mb-4">
          <h2 style="font-size:1.6rem;margin-bottom:4px">Modération des avis</h2>
          <p class="text-muted mb-0" style="font-size:.88rem">
            Gérez et validez les avis des utilisateurs
          </p>
        </div>

        <!-- MESSAGES FLASH -->
        <?php foreach (['success','error','info'] as $type): ?>
            <?php if ($msg = session_get_flash($type)): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show" role="alert">
                    <?= e($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <!-- ONGLETS -->
        <ul class="nav nav-tabs mb-0" style="border-bottom:2px solid var(--cream-dark)">
          <li class="nav-item">
            <a class="nav-link <?= (!isset($_GET['tab']) || $_GET['tab'] === 'pending') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/index.php?page=admin-reviews&tab=pending"
               style="font-size:.88rem;font-weight:600">
              En attente
              <?php if (!empty($avis_en_attente)): ?>
                <span class="badge ms-1" style="background:var(--gold);color:var(--navy)">
                  <?= count($avis_en_attente) ?>
                </span>
              <?php endif; ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= (isset($_GET['tab']) && $_GET['tab'] === 'approved') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/index.php?page=admin-reviews&tab=approved"
               style="font-size:.88rem;font-weight:600">
              Approuvés
            </a>
          </li>
        </ul>

        <!-- TABLEAU -->
        <div style="background:var(--white);border-radius:0 0 16px 16px;overflow:hidden;box-shadow:var(--shadow)">

          <?php
          $tab = $_GET['tab'] ?? 'pending';
          $reviews_to_show = ($tab === 'approved') ? ($avis_approuves ?? []) : ($avis_en_attente ?? []);
          ?>

          <table class="table mb-0" style="font-size:.88rem">
            <thead style="background:var(--cream)">
              <tr>
                <th style="padding:.75rem 1.5rem;border:0">Client</th>
                <th style="padding:.75rem;border:0">Artisan</th>
                <th style="padding:.75rem;border:0">Note</th>
                <th style="padding:.75rem;border:0">Commentaire</th>
                <th style="padding:.75rem;border:0">Date</th>
                <th style="padding:.75rem;border:0">Statut</th>
                <th style="padding:.75rem;border:0">Actions</th>
              </tr>
            </thead>

            <tbody>
              <?php foreach ($reviews_to_show as $r): ?>
              <?php $is_approved = (int)($r['is_approved'] ?? 0); ?>
              <tr style="border-bottom:1px solid var(--cream-dark); vertical-align: middle;">

                <!-- CLIENT -->
                <td style="padding:.85rem 1.5rem">
                  <strong><?= e($r['client_prenom'] ?? '') ?> <?= e($r['client_nom'] ?? '') ?></strong>
                </td>

                <!-- ARTISAN -->
                <td style="padding:.85rem">
                  <?= e($r['artisan_prenom'] ?? '') ?> <?= e($r['artisan_nom'] ?? '') ?>
                </td>

                <!-- NOTE -->
                <td style="padding:.85rem">
                  <span class="text-warning"><?= render_stars($r['note']) ?></span>
                  <span class="ms-1 fw-bold" style="font-size:.82rem"><?= $r['note'] ?>/5</span>
                </td>

                <!-- COMMENTAIRE -->
                <td style="padding:.85rem;max-width:260px">
                  <span title="<?= e($r['commentaire']) ?>">
                    <?= e(mb_substr($r['commentaire'], 0, 70)) ?><?= mb_strlen($r['commentaire']) > 70 ? '…' : '' ?>
                  </span>
                </td>

                <!-- DATE -->
                <td style="padding:.85rem;color:var(--muted);font-size:.82rem">
                  <?= format_date($r['created_at']) ?>
                </td>

                <!-- STATUT -->
                <td style="padding:.85rem">
                  <?php if ($is_approved === 1): ?>
                    <span class="badge" style="background:#D1FAE5;color:#065F46;border-radius:50px;padding:5px 12px">Approuvé</span>
                  <?php else: ?>
                    <span class="badge" style="background:#FEF3C7;color:#92400E;border-radius:50px;padding:5px 12px">En attente</span>
                  <?php endif; ?>
                </td>

                <!-- ACTIONS -->
                <td style="padding:.85rem">
                  <div class="d-flex gap-2">
                    <?php if ($is_approved === 0): ?>
                        <!-- Approuver : POST + CSRF -->
                        <form method="POST"
                              action="<?= APP_URL ?>/index.php?page=review-approve"
                              style="margin:0">
                          <?= csrf_field() ?>
                          <input type="hidden" name="id" value="<?= $r['id'] ?>">
                          <button type="submit"
                                  class="btn btn-sm"
                                  style="background:#D1FAE5;color:#065F46;border:0"
                                  title="Approuver cet avis">
                            <i class="bi bi-check-lg"></i>
                          </button>
                        </form>

                        <!-- Rejeter : POST + CSRF + confirmation JS -->
                        <form method="POST"
                              action="<?= APP_URL ?>/index.php?page=review-reject"
                              style="margin:0"
                              onsubmit="return confirm('Rejeter cet avis ? Il ne sera pas visible sur le site.')">
                          <?= csrf_field() ?>
                          <input type="hidden" name="id" value="<?= $r['id'] ?>">
                          <button type="submit"
                                  class="btn btn-sm"
                                  style="background:#FFF7ED;color:#C2410C;border:0"
                                  title="Rejeter cet avis">
                            <i class="bi bi-eye-slash"></i>
                          </button>
                        </form>
                    <?php endif; ?>

                    <!-- Supprimer : POST + CSRF + confirmation JS -->
                    <form method="POST"
                          action="<?= APP_URL ?>/index.php?page=review-delete"
                          style="margin:0"
                          onsubmit="return confirm('Supprimer définitivement cet avis ?')">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id" value="<?= $r['id'] ?>">
                      <button type="submit"
                              class="btn btn-sm"
                              style="background:#FEE2E2;color:#991B1B;border:0"
                              title="Supprimer">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>

              </tr>
              <?php endforeach; ?>

              <?php if (empty($reviews_to_show)): ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="bi bi-chat-left-dots d-block mb-2" style="font-size: 2rem; opacity: .3;"></i>
                  <?= $tab === 'approved' ? 'Aucun avis approuvé.' : 'Aucun avis en attente de modération.' ?>
                </td>
              </tr>
              <?php endif; ?>

            </tbody>
          </table>

        </div><!-- Fin Table Wrapper -->

      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
