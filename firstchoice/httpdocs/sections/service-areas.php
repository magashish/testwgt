<!-- =====================================================
     SERVICE AREAS SECTION
===================================================== -->
<section class="section-areas" id="service-areas" aria-labelledby="areas-heading">
  <div class="container">

    <div class="areas-header fade-up">
      <span class="section-label">Where We Work</span>
      <h2 id="areas-heading" class="mt-3">
        Serving Communities<br>
        <span class="paint-underline">Across the Region</span>
      </h2>
      <p class="text-muted mt-3" style="max-width:520px;margin-inline:auto;">
        First Choice Painting is proud to serve homeowners and businesses throughout the area. Service areas to be confirmed after client discovery.
      </p>
    </div>

    <div class="areas-grid fade-up" data-delay="1" role="list" aria-label="Service area cities">
      <?php foreach ($service_areas as $area): ?>
        <a href="/locations.php" class="area-pill" role="listitem">
          <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
          <?= htmlspecialchars($area) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-2 fade-up">
      <p class="text-muted mb-3 small">Don't see your city? Give us a call — we may still be able to help.</p>
      <a href="/locations.php" class="btn btn-fcp-blue">
        View All Service Areas
        <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
      </a>
    </div>

  </div>
</section>
