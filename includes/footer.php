<!-- ========== FOOTER ========================================== -->
<footer>
  <div class="container">
    <div class="row g-4">

      <!-- Colonne 1 : Brand -->
      <div class="col-lg-4">
        <div class="footer-brand mb-3">Tech<span>Pro</span></div>
        <p style="max-width:280px;line-height:1.7">
          La plateforme de référence pour trouver des artisans qualifiés près de chez vous.
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="d-flex align-items-center justify-content-center"
             style="width:36px;height:36px;background:rgba(255,255,255,.08);border-radius:8px">
            <i class="bi bi-facebook"></i>
          </a>
          <a href="#" class="d-flex align-items-center justify-content-center"
             style="width:36px;height:36px;background:rgba(255,255,255,.08);border-radius:8px">
            <i class="bi bi-whatsapp"></i>
          </a>
          <a href="#" class="d-flex align-items-center justify-content-center"
             style="width:36px;height:36px;background:rgba(255,255,255,.08);border-radius:8px">
            <i class="bi bi-linkedin"></i>
          </a>
        </div>
      </div>

      <!-- Colonne 2 : Navigation -->
      <div class="col-6 col-lg-2 offset-lg-1">
        <h6>Navigation</h6>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><a href="<?= APP_URL ?>/index.php?page=home">Accueil</a></li>
          <li><a href="<?= APP_URL ?>/index.php?page=artisans">Artisans</a></li>
          <li><a href="<?= APP_URL ?>/index.php?page=annonces">Annonces</a></li>
        </ul>
      </div>

      <!-- Colonne 3 : Compte -->
      <div class="col-6 col-lg-2">
        <h6>Mon compte</h6>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <?php if (!session_is_logged()): ?>
            <li><a href="<?= APP_URL ?>/index.php?page=register">Inscription</a></li>
            <li><a href="<?= APP_URL ?>/index.php?page=login">Connexion</a></li>
          <?php else: ?>
            <li><a href="<?= APP_URL ?>/index.php?page=<?= $_SESSION['user_role'] === 'artisan' ? 'artisan-dashboard' : 'dashboard' ?>">Mon espace</a></li>
            <li><a href="<?= APP_URL ?>/index.php?page=logout">Déconnexion</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Colonne 4 : Contact -->
      <div class="col-lg-3">
        <h6>Contact</h6>
        <ul class="list-unstyled d-flex flex-column gap-2">
          <li><i class="bi bi-envelope me-2"></i>contact@techpro.cm</li>
          <li><i class="bi bi-telephone me-2"></i>+237 699 777 888</li>
          <li><i class="bi bi-geo-alt me-2"></i>Cameroun</li>
        </ul>
      </div>

    </div><!-- /row -->

    <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span>&copy; <?= date('Y') ?> <?= APP_NAME ?>. Tous droits réservés.</span>
      <small>Site réalisé par <a href="https://votre-portfolio.com" class="text-decoration-none text-secondary fw-bold">Kevin Tchek</a></small>
    </div>
  </div>
</footer>

<!-- ========== SCRIPTS ========================================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>

</body>
</html>
