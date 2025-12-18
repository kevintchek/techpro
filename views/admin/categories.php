<?php

$page_title = 'Gestion des Catégories';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid p-0">
  <div class="row g-0">

    <?php include __DIR__ . '/../../includes/admin_sidebar.php'; ?>


    <!-- ===== CONTENU ===== -->
    <div class="col-lg-10" style="background:var(--cream);min-height:100vh">
      <div class="p-4">

        <!-- Header -->
        <div class="mb-4">
          <h2 style="font-size:1.6rem;margin-bottom:4px">Catégories</h2>
          <p class="text-muted mb-0" style="font-size:.88rem">
            Gérez les catégories de métiers disponibles sur la plateforme.
          </p>
        </div>

        <!-- MESSAGES FLASH -->
        <?php foreach (['success','error','info'] as $type): ?>
          <?php if ($msg = session_get_flash($type)): ?>
            <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show" role="alert">
              <?= e($msg) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>

        <div class="row g-4">

          <!-- ===== FORMULAIRE AJOUT ===== -->
          <div class="col-lg-4">
            <div style="background:var(--white);border-radius:16px;padding:1.5rem;box-shadow:var(--shadow)">
              <h5 class="mb-4"><i class="bi bi-plus-circle me-2" style="color:var(--gold-dark)"></i>Nouvelle catégorie</h5>
              <form method="POST" action="<?= APP_URL ?>/index.php?page=admin-categories">
                <input type="hidden" name="action" value="create">

                <div class="mb-3">
                  <label class="form-label fw-bold" for="nom">Nom de la catégorie <span class="text-danger">*</span></label>
                  <input type="text" name="nom" id="nom" class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                         placeholder="Ex : Plomberie, Électricité…"
                         value="<?= e($_POST['nom'] ?? '') ?>">
                  <?php if (isset($errors['nom'])): ?>
                    <div class="invalid-feedback"><?= e($errors['nom']) ?></div>
                  <?php endif; ?>
                </div>

                <div class="mb-4">
                  <label class="form-label fw-bold" for="icone">Icône Bootstrap (optionnel)</label>
                  <div class="input-group">
                    <span class="input-group-text bg-cream">bi-</span>
                    <input type="text" name="icone" id="icone" class="form-control"
                           placeholder="wrench, lightning, house…"
                           value="<?= e($_POST['icone'] ?? '') ?>">
                  </div>
                  <div class="form-text">
                    <a href="https://icons.getbootstrap.com" target="_blank">Voir les icônes disponibles</a>
                  </div>
                </div>

                <button type="submit" class="btn-gold w-100">
                  <i class="bi bi-plus-lg me-2"></i>Ajouter la catégorie
                </button>
              </form>
            </div>
          </div>

          <!-- ===== LISTE DES CATÉGORIES ===== -->
          <div class="col-lg-8">
            <div style="background:var(--white);border-radius:16px;overflow:hidden;box-shadow:var(--shadow)">
              <div class="p-4 pb-3">
                <h5 class="mb-0">Catégories existantes
                  <span class="badge ms-2" style="background:var(--navy);color:var(--gold);font-size:.75rem">
                    <?= count($categories) ?>
                  </span>
                </h5>
              </div>
              <table class="table mb-0" style="font-size:.88rem">
                <thead style="background:var(--cream)">
                  <tr>
                    <th style="padding:.85rem 1.5rem;border:0;color:var(--muted);font-weight:500">Catégorie</th>
                    <th style="padding:.85rem;border:0;color:var(--muted);font-weight:500">Icône</th>
                    <th style="padding:.85rem;border:0;color:var(--muted);font-weight:500">Artisans</th>
                    <th style="padding:.85rem 1.5rem;border:0;color:var(--muted);font-weight:500;text-align:right">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($categories as $cat): ?>
                  <tr style="border-bottom:1px solid var(--cream-dark);vertical-align:middle">
                    <td style="padding:.85rem 1.5rem">
                      <div class="d-flex align-items-center gap-2">
                        <?php if (!empty($cat['icone'])): ?>
                          <i class="bi bi-<?= e($cat['icone']) ?>" style="color:var(--gold-dark);font-size:1.1rem"></i>
                        <?php else: ?>
                          <i class="bi bi-tag" style="color:var(--muted);font-size:1.1rem"></i>
                        <?php endif; ?>
                        <span style="font-weight:600;color:var(--navy)"><?= e($cat['nom']) ?></span>
                      </div>
                    </td>
                    <td style="padding:.85rem;color:var(--muted);font-size:.82rem">
                      <?= $cat['icone'] ? 'bi-' . e($cat['icone']) : '—' ?>
                    </td>
                    <td style="padding:.85rem">
                      <span class="badge" style="background:var(--cream);color:var(--navy);padding:5px 12px">
                        <?= (int)($cat['nb_artisans'] ?? 0) ?>
                      </span>
                    </td>
                    <td style="padding:.85rem 1.5rem;text-align:right">
                      <form method="POST" action="<?= APP_URL ?>/index.php?page=admin-categories"
                            onsubmit="return confirm('Supprimer cette catégorie ? Les artisans liés ne seront pas supprimés.')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                        <button type="submit" class="btn btn-sm" style="background:#FEE2E2;color:#991B1B;border:none" title="Supprimer">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <?php if (empty($categories)): ?>
                  <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                      <i class="bi bi-tags d-block mb-2" style="font-size:2rem;opacity:.3"></i>
                      Aucune catégorie créée.
                    </td>
                  </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

        </div><!-- /row -->
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
