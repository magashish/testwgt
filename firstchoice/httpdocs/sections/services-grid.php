<!-- =====================================================
     PAINTING SERVICES GRID
===================================================== -->
<section class="section-services" id="services" aria-labelledby="services-heading">
  <div class="container" style="position:relative;z-index:2;">

    <div class="services-header fade-up">
      <span class="section-label">What We Do</span>
      <h2 id="services-heading" class="mt-3">
        Expert Painting Services<br>
        <span class="paint-underline">for Every Project</span>
      </h2>
      <p class="text-muted mt-3" style="max-width:580px;margin-inline:auto;">
        From single-room refreshes to full commercial repaints, our crew has the skills, tools, and passion to deliver a flawless finish every time.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
      <?php foreach ($services as $i => $svc): ?>
        <div class="col fade-up" data-delay="<?= min($i + 1, 6) ?>">
          <article class="service-card" aria-label="<?= htmlspecialchars($svc['name']) ?> service">
            <!-- Paint chip top — unique color per card -->
            <span class="service-card-chip"
                  style="background:<?= htmlspecialchars($svc['chip']) ?>;"
                  aria-hidden="true"></span>
            <div class="service-card-body">
              <div class="service-icon" aria-hidden="true">
                <i class="bi <?= htmlspecialchars($svc['icon']) ?>"></i>
              </div>
              <h3><?= htmlspecialchars($svc['name']) ?></h3>
              <p><?= htmlspecialchars($svc['short']) ?></p>
              <a href="/services.php#<?= htmlspecialchars($svc['slug']) ?>" class="service-card-link">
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
