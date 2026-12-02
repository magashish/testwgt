<!-- =====================================================
     WHY CHOOSE FIRST CHOICE PAINTING
===================================================== -->
<section class="section-why" id="why-choose" aria-labelledby="why-heading">
  <div class="container">

    <div class="why-header fade-up">
      <span class="section-label">Why First Choice</span>
      <h2 id="why-heading" class="mt-3">
        The Standard Others<br>
        <span class="paint-underline">Are Measured Against</span>
      </h2>
      <p class="text-muted mt-3" style="max-width:560px;margin-inline:auto;">
        We don't cut corners — on materials, technique, or the way we treat your property. Here's what sets us apart.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
      <?php foreach ($differentiators as $i => $diff): ?>
        <div class="col fade-up" data-delay="<?= min($i + 1, 6) ?>">
          <div class="differentiator-card" role="article">
            <div class="diff-icon" aria-hidden="true">
              <i class="bi <?= htmlspecialchars($diff['icon']) ?>"></i>
            </div>
            <h3><?= htmlspecialchars($diff['title']) ?></h3>
            <p><?= htmlspecialchars($diff['body']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- CTA strip -->
    <div class="text-center mt-5 pt-3 fade-up">
      <p class="text-muted mb-3">Ready to experience the First Choice difference?</p>
      <a href="/contact.php" class="btn btn-fcp-primary">
        <i class="bi bi-calendar-check me-1" aria-hidden="true"></i>
        Request Your Free Estimate
      </a>
    </div>

  </div>
</section>
