<!-- =====================================================
     PAINTING SERVICES GRID — photo-based cards
===================================================== -->
<section class="section-services" id="services" aria-labelledby="services-heading">
  <div class="container">

    <div class="services-header fade-up">
      <span class="section-label">What We Do</span>
      <h2 id="services-heading" class="mt-3">
        Expert Painting Services<br>
        <span class="paint-underline">for Every Project</span>
      </h2>
      <p class="mt-3" style="max-width:580px;margin-inline:auto;color:var(--text-muted);">
        From single-room refreshes to full commercial repaints, our crew delivers a flawless
        finish every time — with high-quality materials and no hidden costs.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
      <?php foreach ($services as $i => $svc): ?>
        <div class="col fade-up" data-delay="<?= min($i + 1, 6) ?>">
          <article class="service-card"
                   aria-label="<?= htmlspecialchars($svc['name']) ?> service">

            <!-- Photo area with gradient overlay -->
            <div class="service-card-img"
                 style="background-image:url('/assets/img/services/<?= htmlspecialchars($svc['slug']) ?>.webp');"
                 role="img"
                 aria-label="<?= htmlspecialchars($svc['name']) ?> project photo">

              <!-- Paint chip strip — unique color per card -->
              <span class="service-card-chip"
                    style="background:<?= htmlspecialchars($svc['chip']) ?>;"
                    aria-hidden="true"></span>

              <div class="service-card-img-overlay" aria-hidden="true"></div>

              <!-- Service name overlaid on photo -->
              <div class="service-card-img-title">
                <i class="bi <?= htmlspecialchars($svc['icon']) ?>" aria-hidden="true"></i>
                <h3><?= htmlspecialchars($svc['name']) ?></h3>
              </div>
            </div>

            <!-- Description + link below photo -->
            <div class="service-card-body">
              <p><?= htmlspecialchars($svc['short']) ?></p>
              <a href="/services.php#<?= htmlspecialchars($svc['slug']) ?>"
                 class="service-card-link">
                Learn More
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </a>
            </div>

          </article>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5 fade-up">
      <a href="/services.php" class="btn btn-fcp-blue">
        View All Services
        <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
      </a>
    </div>

  </div>
</section>
