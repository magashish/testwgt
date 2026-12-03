<!-- =====================================================
     SITE NAVIGATION
===================================================== -->
<header class="site-header" id="siteHeader" role="banner">

  <!-- Top contact bar -->
  <div class="header-topbar d-none d-md-block">
    <div class="container">
      <a href="mailto:<?= SITE_EMAIL ?>" class="topbar-link">
        <i class="bi bi-envelope" aria-hidden="true"></i><?= SITE_EMAIL ?>
      </a>
      <a href="tel:<?= SITE_PHONE_RAW ?>" class="topbar-link">
        <i class="bi bi-telephone-fill" aria-hidden="true"></i><?= SITE_PHONE ?>
      </a>
    </div>
  </div>

  <!-- Main nav — white bg, cyan accent bottom border -->
  <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Main navigation">
    <div class="container">

      <!-- Oversized logo — bleeds below navbar into hero -->
      <a class="navbar-brand" href="/" aria-label="<?= SITE_NAME ?> — Home">
        <img
          src="/assets/img/logo.png"
          alt="<?= SITE_NAME ?> logo"
          class="site-logo"
          width="265"
          height="auto"
          onerror="this.style.display='none';this.nextElementSibling.style.display='block';"
        >
        <span class="logo-text" style="display:none;"><?= SITE_NAME ?></span>
      </a>

      <!-- Mobile toggle -->
      <button class="navbar-toggler ms-auto" type="button"
              data-bs-toggle="collapse" data-bs-target="#navMenu"
              aria-controls="navMenu" aria-expanded="false"
              aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Right-aligned nav links -->
      <div class="collapse navbar-collapse justify-content-end" id="navMenu">
        <ul class="navbar-nav gap-1" role="list">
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
            <a class="nav-link<?= active('locations') ?>" href="/locations.php">Service Areas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= active('contact') ?>" href="/contact.php">Contact</a>
          </li>
        </ul>

        <!-- CTA group -->
        <div class="nav-cta">
          <a href="tel:<?= SITE_PHONE_RAW ?>" class="nav-phone d-none d-lg-inline-flex">
            <i class="bi bi-telephone-fill" aria-hidden="true"></i><?= SITE_PHONE ?>
          </a>
          <a href="/contact.php" class="btn btn-fcp-primary btn-sm">
            <i class="bi bi-calendar-check" aria-hidden="true"></i>
            Get a Free Quote
          </a>
        </div>
      </div>

    </div>
  </nav>
</header>
