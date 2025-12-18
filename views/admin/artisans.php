<?php

$page_title = 'Gestion des Artisans';
include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid p-0">
  <div class="row g-0">

    <?php include __DIR__ . '/../../includes/admin_sidebar.php'; ?>


    <!-- ===== CONTENU ===== -->
    <div class="col-lg-10" style="background:var(--cream);min-height:100vh">
      <div class="p-4">

        <!-- Header & Actions -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h2 style="font-size:1.6rem;margin-bottom:4px">Artisans</h2>
            <p class="text-muted mb-0" style="font-size:.88rem">
              Supervisez les professionnels et leurs fiches d'entreprise.
            </p>
          </div>
          <!-- Recherche spécifique aux artisans -->
          <form class="d-flex gap-2" method="GET" action="<?= APP_URL ?>/index.php">
            <input type="hidden" name="page" value="admin-artisans">
            <div class="input-group">
              <span class="input-group-text bg-white border-0 shadow-sm"><i class="bi bi-search"></i></span>
              <input type="text" name="q" class="form-control border-0 shadow-sm" placeholder="Nom ou entreprise..." value="<?= e($_GET['q'] ?? '') ?>" style="font-size:.9rem;width:250px">
            </div>
          </form>
        </div>

        <!-- Liste des artisans -->
        <div style="background:var(--white);border-radius:16px;overflow:hidden;box-shadow:var(--shadow)">
          <table class="table mb-0" style="font-size:.88rem">
            <thead style="background:var(--cream)">
              <tr>
                <th style="padding:1rem 1.5rem;color:var(--muted);font-weight:500;border:0">Artisan / Entreprise</th>
                <th style="padding:1rem;color:var(--muted);font-weight:500;border:0">Catégorie</th>
                <th style="padding:1rem;color:var(--muted);font-weight:500;border:0">Ville</th>
                <th style="padding:1rem;color:var(--muted);font-weight:500;border:0">Note</th>
                <th style="padding:1rem;color:var(--muted);font-weight:500;border:0">Statut</th>
                <th style="padding:1rem 1.5rem;color:var(--muted);font-weight:500;border:0;text-align:right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($artisans as $a): ?>
              <tr style="border-bottom:1px solid var(--cream-dark);vertical-align:middle">
                <td style="padding:1rem 1.5rem">
                  <div class="d-flex align-items-center gap-3">
                    <img src="<?= UPLOADS_URL ?>/<?= e($a['photo'] ?? 'default.png') ?>"
                         alt="<?= e($a['nom']) ?>"
                         onerror="this.src='<?= APP_URL ?>/assets/images/default-avatar.png'"
                         style="width:40px;height:40px;border-radius:8px;object-fit:cover;border:2px solid var(--gold)">
                    <div>
                      <div style="font-weight:600;color:var(--navy)"><?= e($a['nom']) ?></div>
                      <div style="font-size:.78rem;color:var(--muted)"><?= e($a['prenom']) ?> <?= e($a['nom']) ?></div>
                    </div>
                  </div>
                </td>
                <td style="padding:1rem">
                  <span class="badge bg-light text-dark border fw-normal" style="padding:5px 10px">
                    <?= e($a['categorie'] ?? 'Non classé') ?>
                  </span>
                </td>
                <td style="padding:1rem;color:var(--muted)">
                  <i class="bi bi-geo-alt me-1"></i><?= e($a['ville']) ?>
                </td>
                <td style="padding:1rem">
                  <div class="text-warning">
                    <i class="bi bi-star-fill me-1"></i>
                    <span class="text-dark fw-bold"><?= number_format($a['note_moyenne'] ?? 0, 1) ?></span>
                  </div>
                </td>
                <td style="padding:1rem">
                  <span style="<?= $a['is_active'] ? 'color:#10B981' : 'color:#EF4444' ?>;font-size:.85rem;font-weight:600">
                    <i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>
                    <?= $a['is_active'] ? 'Actif' : 'Banni' ?>
                  </span>
                </td>
                <td style="padding:1rem 1.5rem;text-align:right">
                  <div class="dropdown">
                    <button class="btn btn-sm bg-light border" type="button" data-bs-toggle="dropdown">
                      <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="font-size:.85rem">
                      <li>
                        <a class="dropdown-item" href="<?= APP_URL ?>/index.php?page=artisan-profil&id=<?= $a['id'] ?>" target="_blank">
                          <i class="bi bi-eye me-2"></i>Voir la fiche
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="<?= APP_URL ?>/index.php?page=admin-toggle-user&id=<?= $a['user_id'] ?>">
                          <i class="bi bi-shield-lock me-2"></i><?= $a['is_active'] ? 'Désactiver' : 'Réactiver' ?>
                        </a>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <li>
                        <a class="dropdown-item text-danger" href="<?= APP_URL ?>/index.php?page=admin-delete-user&id=<?= $a['user_id'] ?>" 
                           onclick="return confirm('Supprimer cet artisan et toutes ses données ?')">
                          <i class="bi bi-trash me-2"></i>Supprimer
                        </a>
                      </li>
                    </ul>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          <?php if (empty($artisans)): ?>
            <div class="p-5 text-center">
              <i class="bi bi-person-badge" style="font-size:3rem;color:var(--cream-dark)"></i>
              <p class="text-muted mt-3">Aucun artisan trouvé.</p>
            </div>
          <?php endif; ?>

        </div>

        <!-- Pagination -->
        <?php if (($nb_pages ?? 1) > 1): ?>
          <nav class="mt-4 d-flex justify-content-center">
            <ul class="pagination mb-0">
              <?php for ($i = 1; $i <= $nb_pages; $i++): ?>
              <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                <a class="page-link" href="<?= APP_URL ?>/index.php?page=admin-artisans&p=<?= $i ?>">
                  <?= $i ?>
                </a>
              </li>
              <?php endfor; ?>
            </ul>
          </nav>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>