<!-- =====================================================
     BEFORE / AFTER TRANSFORMATION SLIDER
     Replace placeholder images with real project photos.
     - before-after-1-before.webp / before-after-1-after.webp
     - before-after-2-before.webp / before-after-2-after.webp
===================================================== -->
<section class="section-before-after" id="transformations" aria-labelledby="ba-heading">
  <div class="container">

    <div class="text-center mb-5 fade-up">
      <span class="section-label section-label--light">Our Work</span>
      <h2 id="ba-heading" class="mt-3" style="color:var(--white);">
        See the
        <span class="paint-underline paint-underline--orange">Transformation</span>
      </h2>
      <p class="mt-3" style="color:rgba(255,255,255,.65);max-width:540px;margin-inline:auto;">
        Drag the handle left and right to compare the before and after on real client projects.
      </p>
    </div>

    <div class="row justify-content-center gy-4">

      <!-- Comparison 1 -->
      <div class="col-lg-10 fade-up" data-delay="1">
        <div class="ba-container"
             role="img"
             aria-label="Before and after comparison: interior living room transformation"
             tabindex="0">

          <!-- After (bottom layer — full width) -->
          <div class="ba-after-layer" aria-hidden="true">
            <!-- Replace with after photo -->
            <img src="/assets/img/before-after-1-after.webp"
                 alt="After: bright, freshly painted living room"
                 loading="lazy"
                 width="900" height="506">
            <span class="ba-label ba-label-after">After</span>
          </div>

          <!-- Before (top layer — clipped) -->
          <div class="ba-before-layer" aria-hidden="true">
            <!-- Replace with before photo -->
            <img src="/assets/img/before-after-1-before.webp"
                 alt="Before: dated, worn living room walls"
                 loading="lazy"
                 width="900" height="506">
            <span class="ba-label ba-label-before">Before</span>
          </div>

          <!-- Spacer maintains aspect ratio -->
          <div class="ba-spacer" aria-hidden="true"></div>

          <!-- Divider handle -->
          <div class="ba-divider" aria-hidden="true">
            <div class="ba-handle"></div>
          </div>

          <!-- Range input (interactive element) -->
          <input type="range"
                 class="ba-range"
                 min="0" max="100" value="50" step="1"
                 aria-label="Drag to compare before and after"
                 aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
        </div>

        <p class="ba-hint mt-2">
          <i class="bi bi-arrows-expand me-1" aria-hidden="true"></i>
          Drag to reveal — or use <kbd>←</kbd> <kbd>→</kbd> arrow keys
        </p>
      </div>

    </div>

  </div>
</section>
