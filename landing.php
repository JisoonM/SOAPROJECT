<?php
// landing.php - Branded landing page
$extra_css = ['/SOA/assets/css/landing.css'];
require_once __DIR__ . '/includes/header.php';
?>
<div class="landing-hero">
  <div class="hero-shell">
    <section class="hero-content" aria-label="Landing introduction">
      <div class="hero-top">
        <div class="hero-badge" aria-hidden="true">
          <img src="/SOA/assets/images/logo.jpg" alt="Wellspring of Grace School logo" class="hero-logo">
        </div>
        <h1 class="hero-title">Wellspring of Grace School</h1>
      </div>
      <div class="hero-body">
        <p class="hero-sub">Statement of Account System</p>
        <a class="btn btn-cta btn-start" href="/SOA/login.php">Sign In</a>
      </div>
    </section>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php';
