<?php
// ─── Site Identity ───────────────────────────────────────────────────────────
define('SITE_NAME',      'First Choice Painting');
define('SITE_URL',       'https://firstchoicepainting.dev.dkialpha.com');
define('SITE_TAGLINE',   'Premium Painting Services — Residential & Commercial');

// ─── Contact (placeholders until client discovery) ───────────────────────────
define('SITE_PHONE',     '(555) 000-0000');
define('SITE_PHONE_RAW', '5550000000');
define('SITE_EMAIL',     'info@firstchoicepainting.com');
define('SITE_ADDRESS',   '[City, State ZIP]');

// ─── Social (placeholders) ───────────────────────────────────────────────────
define('SOCIAL_FACEBOOK',  '#');
define('SOCIAL_INSTAGRAM', '#');
define('SOCIAL_GOOGLE',    '#');
define('SOCIAL_YELP',      '#');

// ─── SEO defaults ────────────────────────────────────────────────────────────
define('META_ROBOTS',   'noindex, nofollow');  // dev environment — prevent indexing
define('DEFAULT_TITLE', SITE_NAME . ' | Professional Painting Services');
define('DEFAULT_DESC',  'First Choice Painting delivers premium residential and commercial painting services. Request a free estimate today.');

// ─── Services ────────────────────────────────────────────────────────────────
$services = [
    [
        'slug'   => 'interior-painting',
        'name'   => 'Interior Painting',
        'icon'   => 'bi-house-heart-fill',
        'chip'   => '#D4C5B0',
        'short'  => 'Flawless finishes for every room — from accent walls to full-home transformations.',
    ],
    [
        'slug'   => 'exterior-painting',
        'name'   => 'Exterior Painting',
        'icon'   => 'bi-building-fill',
        'chip'   => '#7EB8D4',
        'short'  => 'Weather-resistant coatings that protect and beautify your home\'s curb appeal.',
    ],
    [
        'slug'   => 'cabinet-painting',
        'name'   => 'Cabinet Painting',
        'icon'   => 'bi-grid-3x3-gap-fill',
        'chip'   => '#1B2D5C',
        'short'  => 'Factory-smooth cabinet refinishing — a fraction of the cost of full replacement.',
    ],
    [
        'slug'   => 'commercial-painting',
        'name'   => 'Commercial Painting',
        'icon'   => 'bi-building-check',
        'chip'   => '#4A6FA5',
        'short'  => 'Minimal disruption, maximum quality — for offices, retail, and multi-unit properties.',
    ],
    [
        'slug'   => 'deck-fence-staining',
        'name'   => 'Deck & Fence Staining',
        'icon'   => 'bi-fence',
        'chip'   => '#8B6F47',
        'short'  => 'Penetrating stains and sealers that protect wood from the elements year-round.',
    ],
    [
        'slug'   => 'color-consultation',
        'name'   => 'Color Consultation',
        'icon'   => 'bi-palette-fill',
        'chip'   => 'linear-gradient(135deg,#E8D5C4,#7EB8D4,#1B2D5C)',
        'short'  => 'Expert color advice to help you choose the perfect palette for any space.',
    ],
];

// ─── Why Choose differentiators ──────────────────────────────────────────────
$differentiators = [
    [
        'icon'  => 'bi-shield-check',
        'title' => 'Licensed & Fully Insured',
        'body'  => 'Your home and investment are protected from start to finish. We carry full liability coverage on every project.',
    ],
    [
        'icon'  => 'bi-leaf',
        'title' => 'Eco-Friendly Paints Available',
        'body'  => 'Low-VOC and zero-VOC options for a healthier home environment and reduced environmental impact.',
    ],
    [
        'icon'  => 'bi-stars',
        'title' => 'Clean Job Site Guaranteed',
        'body'  => 'We protect your furnishings, floors, and landscaping — and leave your property spotless when we\'re done.',
    ],
    [
        'icon'  => 'bi-chat-quote-fill',
        'title' => 'Free Color Consultation',
        'body'  => 'Not sure what color? Our team offers complimentary color consulting to help you make the perfect choice.',
    ],
    [
        'icon'  => 'bi-clock-history',
        'title' => 'On-Time, On-Budget',
        'body'  => 'We show up when we say we will, finish when we say we will, and never surprise you with hidden costs.',
    ],
    [
        'icon'  => 'bi-person-check-fill',
        'title' => 'Skilled, Vetted Crews',
        'body'  => 'Every painter on our team is background-checked, trained, and personally accountable to our quality standard.',
    ],
];

// ─── Service areas (placeholder until client discovery) ──────────────────────
$service_areas = [
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
    '[City Name]',
];
