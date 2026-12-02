<!-- =====================================================
     PROJECT GALLERY / SHOWCASE
     Replace placeholder images with actual project photos.
     Each item: data-category = all | interior | exterior | commercial
===================================================== -->
<section class="section-gallery" id="gallery" aria-labelledby="gallery-heading">
  <div class="container">

    <div class="gallery-header fade-up">
      <span class="section-label">Our Projects</span>
      <h2 id="gallery-heading" class="mt-3">
        Work We're Proud<br>
        <span class="paint-underline">to Stand Behind</span>
      </h2>
      <p class="text-muted mt-3" style="max-width:520px;margin-inline:auto;">
        Browse a selection of recent projects from our portfolio. Photography to be replaced with actual client work.
      </p>
    </div>

    <!-- Filter tabs -->
    <div class="gallery-filter fade-up" role="group" aria-label="Filter projects by category">
      <button class="gallery-filter-btn active" data-filter="all" aria-pressed="true">All Projects</button>
      <button class="gallery-filter-btn" data-filter="interior" aria-pressed="false">Interior</button>
      <button class="gallery-filter-btn" data-filter="exterior" aria-pressed="false">Exterior</button>
      <button class="gallery-filter-btn" data-filter="commercial" aria-pressed="false">Commercial</button>
    </div>

    <!-- Gallery grid -->
    <div class="gallery-grid fade-up" data-delay="1">

      <div class="gallery-item" data-category="interior">
        <img src="/assets/img/gallery/gallery-1.webp"
             alt="Interior living room repaint — neutral palette"
             loading="lazy" width="800" height="600">
        <div class="gallery-item-overlay" aria-hidden="true">
          <span>Interior — Living Room</span>
        </div>
      </div>

      <div class="gallery-item" data-category="exterior">
        <img src="/assets/img/gallery/gallery-2.webp"
             alt="Exterior house repaint — fresh curb appeal"
             loading="lazy" width="600" height="440">
        <div class="gallery-item-overlay" aria-hidden="true">
          <span>Exterior — Residential</span>
        </div>
      </div>

      <div class="gallery-item" data-category="interior">
        <img src="/assets/img/gallery/gallery-3.webp"
             alt="Kitchen cabinet painting — bright white finish"
             loading="lazy" width="600" height="440">
        <div class="gallery-item-overlay" aria-hidden="true">
          <span>Cabinets — Kitchen</span>
        </div>
      </div>

      <div class="gallery-item" data-category="commercial">
        <img src="/assets/img/gallery/gallery-4.webp"
             alt="Commercial office interior paint project"
             loading="lazy" width="600" height="440">
        <div class="gallery-item-overlay" aria-hidden="true">
          <span>Commercial — Office</span>
        </div>
      </div>

      <div class="gallery-item" data-category="exterior">
        <img src="/assets/img/gallery/gallery-5.webp"
             alt="Deck staining and fence painting project"
             loading="lazy" width="600" height="440">
        <div class="gallery-item-overlay" aria-hidden="true">
          <span>Deck &amp; Fence Staining</span>
        </div>
      </div>

      <div class="gallery-item" data-category="interior">
        <img src="/assets/img/gallery/gallery-6.webp"
             alt="Accent wall feature — bold color transformation"
             loading="lazy" width="600" height="440">
        <div class="gallery-item-overlay" aria-hidden="true">
          <span>Interior — Accent Wall</span>
        </div>
      </div>

    </div>

    <div class="text-center mt-5 fade-up">
      <a href="/about.php#gallery" class="btn btn-fcp-blue">
        View Full Portfolio
        <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
      </a>
    </div>

  </div>
</section>
