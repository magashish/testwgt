<!-- =====================================================
     CUSTOMER TESTIMONIALS
     NOTE: Placeholder quotes below use Lorem Ipsum to show
     layout. Replace with actual verified customer reviews
     after client provides them. Do NOT publish with fabricated
     testimonials — section is clearly marked as placeholder.
===================================================== -->
<section class="section-testimonials" id="testimonials" aria-labelledby="testimonials-heading">
  <div class="container" style="position:relative;z-index:2;">

    <div class="testimonials-header fade-up">
      <span class="section-label section-label--light">What Our Clients Say</span>
      <h2 id="testimonials-heading" class="mt-3">
        Real Results,
        <span class="paint-underline paint-underline--orange">Real Clients</span>
      </h2>
      <p class="mt-3" style="color:rgba(255,255,255,.6);max-width:520px;margin-inline:auto;">
        Actual customer reviews will appear here after client consultation.
      </p>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">

      <?php
      // Placeholder testimonial structure — replace with real data
      $testimonials_placeholder = [
          [
              'quote'    => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque fringilla magna in neque malesuada, at consequat neque fringilla. Duis ornare lorem vel nibh finibus.',
              'area'     => '[City, State]',
              'service'  => 'Interior Painting',
          ],
          [
              'quote'    => 'Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae. Curabitur pretium tincidunt lacus nec ornare. Donec eu libero sit amet quam.',
              'area'     => '[City, State]',
              'service'  => 'Exterior Painting',
          ],
          [
              'quote'    => 'Fusce bibendum, augue at posuere porta, est orci tristique arcu, in aliquet dolor quam rhoncus nisl. Nam tempor lorem vitae enim scelerisque, id sodales lorem dignissim.',
              'area'     => '[City, State]',
              'service'  => 'Cabinet Painting',
          ],
      ];
      ?>

      <?php foreach ($testimonials_placeholder as $i => $t): ?>
        <div class="col fade-up" data-delay="<?= $i + 1 ?>">
          <blockquote class="testimonial-card">
            <div class="testimonial-quote-icon" aria-hidden="true">
              <i class="bi bi-quote"></i>
            </div>
            <p class="testimonial-text">
              &ldquo;<?= htmlspecialchars($t['quote']) ?>&rdquo;
              <span class="testimonial-placeholder-note">
                [Placeholder — replace with verified customer quote]
              </span>
            </p>
            <footer class="testimonial-author">
              <div class="testimonial-author-avatar" aria-hidden="true">
                <i class="bi bi-person"></i>
              </div>
              <div>
                <div class="testimonial-author-name">[Client Name]</div>
                <div class="testimonial-author-loc">
                  <?= htmlspecialchars($t['service']) ?> · <?= htmlspecialchars($t['area']) ?>
                </div>
              </div>
            </footer>
          </blockquote>
        </div>
      <?php endforeach; ?>

    </div>

  </div>
</section>
