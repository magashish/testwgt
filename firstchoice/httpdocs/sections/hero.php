<!-- =====================================================
     HERO SECTION
     Replace /assets/img/hero-bg.webp and hero-card.webp
     with licensed photography before launch.
===================================================== -->
<section class="hero" aria-labelledby="hero-heading">

  <div class="hero-bg" role="img" aria-label="Beautifully painted Columbus home interior"></div>
  <div class="hero-overlay" aria-hidden="true"></div>

  <div class="container hero-content">
    <div class="row align-items-center gy-5">

      <div class="col-lg-7">
        <span class="hero-eyebrow" aria-hidden="true">Professional Painting Services</span>
        <h1 id="hero-heading" class="fade-up">
          Premium Painting<br>
          <span class="paint-underline paint-underline--orange">Without the Price Tag.</span>
        </h1>
        <p class="hero-location fade-up" data-delay="1">
          <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
          Serving Columbus &amp; Central Ohio since 2018
        </p>
        <p class="hero-sub fade-up" data-delay="2">
          First Choice Painting does the same level of work as the large painting companies,
          but without the overhead — so we pass the savings directly to you.
          Most of our business comes from referrals. We only use high-quality paint.
        </p>
        <div class="hero-actions fade-up" data-delay="3">
          <a href="tel:<?= SITE_PHONE_RAW ?>" class="btn btn-fcp-primary btn-lg">
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
            Call Now
          </a>
          <a href="/contact.php" class="btn btn-fcp-secondary btn-lg">
            Get a Free Quote
            <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
          </a>
        </div>

        <div class="hero-trust fade-up" data-delay="4" role="list" aria-label="Company trust indicators">
          <div class="trust-item" role="listitem">
            <i class="bi bi-shield-check" aria-hidden="true"></i>
            Licensed &amp; Insured
          </div>
          <div class="trust-item" role="listitem">
            <i class="bi bi-award" aria-hidden="true"></i>
            Serving Ohio Since 2018
          </div>
          <div class="trust-item" role="listitem">
            <i class="bi bi-chat-heart" aria-hidden="true"></i>
            Referral-Driven
          </div>
          <div class="trust-item" role="listitem">
            <i class="bi bi-stars" aria-hidden="true"></i>
            High-Quality Paint Only
          </div>
        </div>
      </div>

      <div class="col-lg-5 d-none d-lg-block fade-up" data-delay="3">
        <div class="hero-card">
          <img src="/assets/img/hero-card.webp"
               alt="A freshly painted Columbus home — transformation by First Choice Painting"
               width="600" height="500">
          <div class="hero-card-badge">
            <div class="badge-title">Free<br>Estimate</div>
            <div class="badge-sub">No obligation quote</div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Brushstroke section transition -->
  <div class="hero-brush" aria-hidden="true">
    <svg viewBox="0 0 1440 90" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0 50 C120 30 180 65 320 42 C460 20 500 60 640 38 C780 16 820 55 960 35 C1100 15 1180 50 1300 38 C1360 32 1400 48 1440 40 L1440 90 L0 90 Z" fill="#ffffff"/>
      <path d="M0 62 C80 45 200 72 380 55 C560 38 620 68 760 50 C900 32 1000 65 1150 48 C1300 31 1380 56 1440 50 L1440 90 L0 90 Z" fill="#ffffff" opacity="0.65"/>
    </svg>
  </div>

</section>
