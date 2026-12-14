<?php
require_once __DIR__ . '/../app/bootstrap.php';

$seo = [
    'title'       => 'Painting Services in Columbus, OH | First Choice Painting',
    'description' => 'Residential and commercial painting services, interior and exterior, in Columbus and Central Ohio. High-quality paint. Free, no-obligation quotes.',
];
?>
<?php inc('head'); ?>
<?php inc('nav'); ?>

<main>

  <!-- ======================================================
       HERO
  ====================================================== -->
  <section class="hero hero--inner" aria-labelledby="services-hero-heading">
    <div class="hero-bg" role="img" aria-label="Painters at work on a Columbus home interior"></div>
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container hero-content">
      <div class="col-lg-8">
        <span class="hero-eyebrow" aria-hidden="true">Our Services</span>
        <h1 id="services-hero-heading" class="fade-up">
          Painting Services in<br>
          <span class="paint-underline paint-underline--orange">Columbus and Central Ohio</span>
        </h1>
        <p class="hero-location fade-up" data-delay="1">
          <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
          Interior and exterior painting for homes and businesses
        </p>
        <p class="hero-sub fade-up" data-delay="2">
          Whether it&rsquo;s the living room walls or the outside of an office building,
          First Choice Painting can help. We offer residential and commercial painting,
          inside and out, across Columbus and Central Ohio. Every project gets
          high-quality paint and a quote that&rsquo;s free, with no obligation.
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
      </div>
    </div>
    <div class="hero-brush" aria-hidden="true">
      <svg viewBox="0 0 1440 90" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <path d="M0 50 C120 30 180 65 320 42 C460 20 500 60 640 38 C780 16 820 55 960 35 C1100 15 1180 50 1300 38 C1360 32 1400 48 1440 40 L1440 90 L0 90 Z" fill="#ffffff"/>
        <path d="M0 62 C80 45 200 72 380 55 C560 38 620 68 760 50 C900 32 1000 65 1150 48 C1300 31 1380 56 1440 50 L1440 90 L0 90 Z" fill="#ffffff" opacity="0.65"/>
      </svg>
    </div>
  </section>


  <!-- ======================================================
       YOUR FIRST CALL
  ====================================================== -->
  <section class="section-first-call" style="padding:var(--section-py) 0;background:var(--white);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center fade-up">
          <span class="section-label">Why Choose Us First</span>
          <h2 class="mt-3 mb-4">Your First Call For<br><span class="paint-underline">Painting Services</span></h2>
          <p style="font-size:1.1rem;color:var(--text-muted);line-height:1.75;margin-bottom:2rem;">
            When you start looking for a painter, call us first and compare. You&rsquo;ll see
            what premium work looks like when it isn&rsquo;t priced for a big company&rsquo;s
            overhead. We believe in doing great work, and most of our customers come to us
            because someone they know already hired us.
          </p>
          <div class="d-flex flex-wrap gap-3 justify-content-center">
            <a href="tel:<?= SITE_PHONE_RAW ?>" class="btn btn-fcp-primary">
              <i class="bi bi-telephone-fill" aria-hidden="true"></i>
              Call Now
            </a>
            <a href="/contact.php" class="btn btn-fcp-blue">
              Get a Free Quote
              <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ======================================================
       BEFORE & AFTER
  ====================================================== -->
  <?php section('before-after'); ?>


  <!-- ======================================================
       OUR SERVICES — 4-category overview cards
  ====================================================== -->
  <section class="section-svc-overview" id="services" style="padding:var(--section-py) 0;background:var(--bg-light);">
    <div class="container">
      <div class="text-center fade-up mb-5">
        <span class="section-label">What We Paint</span>
        <h2 class="mt-3">Our Services</h2>
        <p style="color:var(--text-muted);max-width:520px;margin:1rem auto 0;">
          Pick the kind of project you have in mind to see more.
        </p>
      </div>
      <div class="row g-4 justify-content-center">

        <div class="col-sm-6 col-lg-3 fade-up" data-delay="1">
          <a href="#residential-interior" class="svc-overview-card text-decoration-none">
            <div class="svc-ov-icon"><i class="bi bi-house-heart-fill" aria-hidden="true"></i></div>
            <h3>Residential Interior Painting</h3>
            <p>Painting for the rooms inside your home.</p>
            <span class="svc-ov-link">Learn More <i class="bi bi-arrow-down-short"></i></span>
          </a>
        </div>

        <div class="col-sm-6 col-lg-3 fade-up" data-delay="2">
          <a href="#residential-exterior" class="svc-overview-card text-decoration-none">
            <div class="svc-ov-icon"><i class="bi bi-house-fill" aria-hidden="true"></i></div>
            <h3>Residential Exterior Painting</h3>
            <p>Painting for the outside of your home.</p>
            <span class="svc-ov-link">Learn More <i class="bi bi-arrow-down-short"></i></span>
          </a>
        </div>

        <div class="col-sm-6 col-lg-3 fade-up" data-delay="3">
          <a href="#commercial-interior" class="svc-overview-card text-decoration-none">
            <div class="svc-ov-icon"><i class="bi bi-building-check" aria-hidden="true"></i></div>
            <h3>Commercial Interior Painting</h3>
            <p>Painting for the inside of business properties.</p>
            <span class="svc-ov-link">Learn More <i class="bi bi-arrow-down-short"></i></span>
          </a>
        </div>

        <div class="col-sm-6 col-lg-3 fade-up" data-delay="4">
          <a href="#commercial-exterior" class="svc-overview-card text-decoration-none">
            <div class="svc-ov-icon"><i class="bi bi-buildings-fill" aria-hidden="true"></i></div>
            <h3>Commercial Exterior Painting</h3>
            <p>Painting for the outside of business properties.</p>
            <span class="svc-ov-link">Learn More <i class="bi bi-arrow-down-short"></i></span>
          </a>
        </div>

      </div>
      <div class="text-center mt-4 fade-up">
        <a href="/contact.php" class="btn btn-fcp-primary">
          Get a Free Quote
          <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>


  <!-- ======================================================
       RESIDENTIAL INTERIOR PAINTING
  ====================================================== -->
  <section class="section-svc-detail" id="residential-interior" style="padding:var(--section-py) 0;background:var(--white);">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-6 fade-up">
          <div class="svc-detail-img-wrap">
            <img src="/assets/img/services/interior-painting.webp"
                 alt="Interior painting project — Columbus home"
                 class="svc-detail-img"
                 onerror="this.parentElement.classList.add('img-placeholder')">
          </div>
        </div>
        <div class="col-lg-6 fade-up" data-delay="1">
          <span class="section-label">Residential Services</span>
          <h2 class="mt-3 mb-3">Residential Interior<br><span class="paint-underline">Painting</span></h2>
          <p style="color:var(--text-muted);line-height:1.75;margin-bottom:1.5rem;">
            A new color can change how a room feels. We paint interior spaces in homes
            throughout Columbus and Central Ohio, using high-quality paint from start to finish.
          </p>
          <p style="font-weight:700;color:var(--navy);margin-bottom:.75rem;">We paint:</p>
          <ul class="svc-detail-list">
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Interior walls</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Ceilings</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Trim and baseboards</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Interior doors and windows</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Cabinets</li>
          </ul>
          <a href="/contact.php" class="btn btn-fcp-primary mt-4">
            Get a Free Quote
            <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </section>


  <!-- ======================================================
       RESIDENTIAL EXTERIOR PAINTING
  ====================================================== -->
  <section class="section-svc-detail section-svc-detail--alt" id="residential-exterior" style="padding:var(--section-py) 0;background:var(--bg-light);">
    <div class="container">
      <div class="row align-items-center gy-5 flex-lg-row-reverse">
        <div class="col-lg-6 fade-up">
          <div class="svc-detail-img-wrap">
            <img src="/assets/img/services/exterior-painting.webp"
                 alt="Exterior painting project — Columbus home"
                 class="svc-detail-img"
                 onerror="this.parentElement.classList.add('img-placeholder')">
          </div>
        </div>
        <div class="col-lg-6 fade-up" data-delay="1">
          <span class="section-label">Residential Services</span>
          <h2 class="mt-3 mb-3">Residential Exterior<br><span class="paint-underline">Painting</span></h2>
          <p style="color:var(--text-muted);line-height:1.75;margin-bottom:1.5rem;">
            The outside of your home is the first thing people see, and it takes the weather
            year after year. We paint home exteriors across Central Ohio with high-quality paint.
          </p>
          <p style="font-weight:700;color:var(--navy);margin-bottom:.75rem;">We paint:</p>
          <ul class="svc-detail-list">
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Siding</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Exterior trim and shutters</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Exterior doors and windows</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Decks and fences</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Garages and outbuildings</li>
          </ul>
          <a href="/contact.php" class="btn btn-fcp-primary mt-4">
            Get a Free Quote
            <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </section>


  <!-- ======================================================
       COMMERCIAL INTERIOR PAINTING
  ====================================================== -->
  <section class="section-svc-detail" id="commercial-interior" style="padding:var(--section-py) 0;background:var(--white);">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-6 fade-up">
          <div class="svc-detail-img-wrap">
            <img src="/assets/img/services/commercial-painting.webp"
                 alt="Commercial interior painting — Columbus office"
                 class="svc-detail-img"
                 onerror="this.parentElement.classList.add('img-placeholder')">
          </div>
        </div>
        <div class="col-lg-6 fade-up" data-delay="1">
          <span class="section-label">Commercial Services</span>
          <h2 class="mt-3 mb-3">Commercial Interior<br><span class="paint-underline">Painting</span></h2>
          <p style="color:var(--text-muted);line-height:1.75;margin-bottom:1.5rem;">
            Your customers and employees notice the condition of your space. We paint commercial
            interiors in Columbus and the surrounding area, with premium work at a price that
            doesn&rsquo;t include big-company overhead.
          </p>
          <p style="font-weight:700;color:var(--navy);margin-bottom:.75rem;">We paint:</p>
          <ul class="svc-detail-list">
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Offices</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Retail interiors</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Common areas and hallways</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Warehouses</li>
          </ul>
          <a href="/contact.php" class="btn btn-fcp-primary mt-4">
            Get a Free Quote
            <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </section>


  <!-- ======================================================
       COMMERCIAL EXTERIOR PAINTING
  ====================================================== -->
  <section class="section-svc-detail section-svc-detail--alt" id="commercial-exterior" style="padding:var(--section-py) 0;background:var(--bg-light);">
    <div class="container">
      <div class="row align-items-center gy-5 flex-lg-row-reverse">
        <div class="col-lg-6 fade-up">
          <div class="svc-detail-img-wrap">
            <img src="/assets/img/services/commercial-exterior.webp"
                 alt="Commercial exterior painting — Columbus business"
                 class="svc-detail-img"
                 onerror="this.parentElement.classList.add('img-placeholder')">
          </div>
        </div>
        <div class="col-lg-6 fade-up" data-delay="1">
          <span class="section-label">Commercial Services</span>
          <h2 class="mt-3 mb-3">Commercial Exterior<br><span class="paint-underline">Painting</span></h2>
          <p style="color:var(--text-muted);line-height:1.75;margin-bottom:1.5rem;">
            A clean, freshly painted exterior helps a business look cared for. We handle
            commercial exterior painting for businesses in Columbus and Central Ohio, and we
            only use high-quality paint.
          </p>
          <p style="font-weight:700;color:var(--navy);margin-bottom:.75rem;">We paint:</p>
          <ul class="svc-detail-list">
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Building exteriors</li>
            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Exterior trim and entryways</li>
          </ul>
          <a href="/contact.php" class="btn btn-fcp-primary mt-4">
            Get a Free Quote
            <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </section>


  <!-- ======================================================
       REVIEWS / TESTIMONIALS
  ====================================================== -->
  <?php section('testimonials'); ?>


  <!-- ======================================================
       GALLERY
  ====================================================== -->
  <?php section('gallery'); ?>


  <!-- ======================================================
       SERVICE AREA
  ====================================================== -->
  <section style="padding:var(--section-py) 0;background:var(--white);">
    <div class="container">
      <div class="text-center fade-up mb-4">
        <span class="section-label">Coverage</span>
        <h2 class="mt-3">Where We Offer<br><span class="paint-underline">Painting Services</span></h2>
        <p style="color:var(--text-muted);max-width:580px;margin:1rem auto 0;line-height:1.75;">
          Our painting services are available in Columbus and nearby communities to the east
          and south. Not sure if we cover your town? Give us a call and ask.
        </p>
      </div>
      <div class="areas-grid fade-up" style="margin-bottom:2.5rem;">
        <?php
        $towns = [
          'Columbus, OH', 'Dublin', 'Grove City', 'Westerville', 'Gahanna',
          'Reynoldsburg', 'Pickerington', 'Lancaster', 'Newark', 'Zanesville',
        ];
        foreach ($towns as $town): ?>
          <span class="area-pill">
            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
            <?= htmlspecialchars($town) ?>
          </span>
        <?php endforeach; ?>
      </div>
      <div class="text-center fade-up">
        <a href="/locations.php" class="btn btn-fcp-blue me-3">
          View Service Area
          <i class="bi bi-map ms-1" aria-hidden="true"></i>
        </a>
        <a href="/contact.php" class="btn btn-fcp-primary">
          Get a Free Quote
          <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>


  <!-- ======================================================
       GET A FREE NO-OBLIGATION QUOTE
  ====================================================== -->
  <?php section('cta-final'); ?>


  <!-- ======================================================
       FREQUENTLY ASKED QUESTIONS
  ====================================================== -->
  <section class="section-faq" style="padding:var(--section-py) 0;background:var(--bg-light);">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">

          <div class="text-center fade-up mb-5">
            <span class="section-label">Common Questions</span>
            <h2 class="mt-3">Frequently Asked<br><span class="paint-underline">Questions</span></h2>
          </div>

          <div class="accordion fcp-accordion fade-up" id="servicesFaq">

            <div class="accordion-item fcp-accordion-item">
              <h3 class="accordion-header" id="faq1-head">
                <button class="accordion-button fcp-accordion-btn" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq1"
                        aria-expanded="true" aria-controls="faq1">
                  What painting services do you offer?
                </button>
              </h3>
              <div id="faq1" class="accordion-collapse collapse show" aria-labelledby="faq1-head" data-bs-parent="#servicesFaq">
                <div class="accordion-body fcp-accordion-body">
                  We offer residential interior, residential exterior, commercial interior,
                  and commercial exterior painting.
                </div>
              </div>
            </div>

            <div class="accordion-item fcp-accordion-item">
              <h3 class="accordion-header" id="faq2-head">
                <button class="accordion-button fcp-accordion-btn collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq2"
                        aria-expanded="false" aria-controls="faq2">
                  Do you paint cabinets?
                </button>
              </h3>
              <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faq2-head" data-bs-parent="#servicesFaq">
                <div class="accordion-body fcp-accordion-body">
                  Yes &mdash; cabinet painting is one of the services we offer. Give us a call
                  to talk through your project.
                </div>
              </div>
            </div>

            <div class="accordion-item fcp-accordion-item">
              <h3 class="accordion-header" id="faq3-head">
                <button class="accordion-button fcp-accordion-btn collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq3"
                        aria-expanded="false" aria-controls="faq3">
                  Do you paint decks and fences?
                </button>
              </h3>
              <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faq3-head" data-bs-parent="#servicesFaq">
                <div class="accordion-body fcp-accordion-body">
                  Yes &mdash; we offer deck and fence staining and painting. Call us to discuss
                  the material and what finish would work best.
                </div>
              </div>
            </div>

            <div class="accordion-item fcp-accordion-item">
              <h3 class="accordion-header" id="faq4-head">
                <button class="accordion-button fcp-accordion-btn collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq4"
                        aria-expanded="false" aria-controls="faq4">
                  What paint do you use?
                </button>
              </h3>
              <div id="faq4" class="accordion-collapse collapse" aria-labelledby="faq4-head" data-bs-parent="#servicesFaq">
                <div class="accordion-body fcp-accordion-body">
                  We only use high-quality paint on every project. &ldquo;Premium Painting
                  Without the Price Tag&rdquo; means the savings come from lower overhead
                  &mdash; not cheaper materials.
                </div>
              </div>
            </div>

            <div class="accordion-item fcp-accordion-item">
              <h3 class="accordion-header" id="faq5-head">
                <button class="accordion-button fcp-accordion-btn collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq5"
                        aria-expanded="false" aria-controls="faq5">
                  Does it cost anything to get a quote?
                </button>
              </h3>
              <div id="faq5" class="accordion-collapse collapse" aria-labelledby="faq5-head" data-bs-parent="#servicesFaq">
                <div class="accordion-body fcp-accordion-body">
                  No. Quotes are free, and there&rsquo;s no obligation to book.
                </div>
              </div>
            </div>

            <div class="accordion-item fcp-accordion-item">
              <h3 class="accordion-header" id="faq6-head">
                <button class="accordion-button fcp-accordion-btn collapsed" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq6"
                        aria-expanded="false" aria-controls="faq6">
                  How do you keep your prices lower than the big companies?
                </button>
              </h3>
              <div id="faq6" class="accordion-collapse collapse" aria-labelledby="faq6-head" data-bs-parent="#servicesFaq">
                <div class="accordion-body fcp-accordion-body">
                  We do the same level of work as large painting companies, but we
                  don&rsquo;t have their overhead. We pass the savings on to our customers.
                </div>
              </div>
            </div>

          </div><!-- /.accordion -->

          <div class="text-center mt-5 fade-up">
            <a href="/contact.php" class="btn btn-fcp-primary">
              Get a Free Quote
              <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
            </a>
          </div>

        </div>
      </div>
    </div>
  </section>

</main>

<?php inc('footer'); ?>
