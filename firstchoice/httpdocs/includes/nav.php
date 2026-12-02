<!-- =====================================================
     SITE NAVIGATION
===================================================== -->
<header class="site-header" id="siteHeader" role="banner">

  <!-- Top bar -->
  <div class="header-topbar d-none d-md-block">
    <div class="container d-flex justify-content-end align-items-center gap-4">
      <a href="mailto:<?= SITE_EMAIL ?>" class="topbar-link">
        <i class="bi bi-envelope me-1" aria-hidden="true"></i><?= SITE_EMAIL ?>
      </a>
      <a href="tel:<?= SITE_PHONE_RAW ?>" class="topbar-link">
        <i class="bi bi-telephone-fill me-1" aria-hidden="true"></i><?= SITE_PHONE ?>
      </a>
    </div>
  </div>

  <!-- Main nav -->
  <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Main navigation">
    <div class="container">

      <!-- Logo -->
      <a class="navbar-brand" href="/" aria-label="<?= SITE_NAME ?> — Home">
        <!-- Replace with actual logo image once provided -->
        <span class="logo-text"><?= SITE_NAME ?></span>
      </a>

      <!-- Mobile toggle -->
      <button class="navbar-toggler" type="button"
              data-bs-toggle="collapse" data-bs-target="#navMenu"
              aria-controls="navMenu" aria-expanded="false"
              aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Links -->
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav mx-auto gap-1" role="list">
          <li class="nav-item">
            <a class="nav-link<?= active('index') ?>" href="/">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= active('about') ?>" href="/about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= active('services') ?>" href="/services.php">Services</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= active('locations') ?>" href="/locations.php">Locations</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= active('contact') ?>" href="/contact.php">Contact</a>
          </li>
        </ul>

        <!-- CTA -->
        <div class="d-flex align-items-center gap-3 nav-cta">
          <a href="tel:<?= SITE_PHONE_RAW ?>" class="d-lg-none nav-phone">
            <i class="bi bi-telephone-fill me-1" aria-hidden="true"></i><?= SITE_PHONE ?>
          </a>
          <a href="/contact.php" class="btn btn-fcp-primary">
            Request a Quote
          </a>
        </div>
      </div>

    </div>
  </nav>
</header>
