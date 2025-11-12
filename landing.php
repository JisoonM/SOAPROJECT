<?php
// landing.php - ShadCN-inspired dark landing page
$extra_css = ['/SOA/assets/css/landing.css'];
require_once __DIR__ . '/includes/header.php';
?>
<div class="landing-hero">
  <div class="ui-container hero" style="text-align: center; max-width: 800px; margin: 0 auto;">
    <div class="hero-content">
      <h1 class="hero-title">Welcome to <span class="accent">Wellspring</span> of Grace <span style="background:linear-gradient(90deg,#60a5fa,#34d399);-webkit-background-clip:text;background-clip:text;color:transparent">School Inc.</span></h1>
      <p class="hero-sub">Modern Statement of Account System for efficient financial management.</p>
      <div class="cta-row" style="justify-content: center;">
        <a class="btn btn-cta btn-start" href="/SOA/login.php">Login</a>
      </div>
    </div>


  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php';
