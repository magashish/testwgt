<?php
require_once __DIR__ . '/../app/bootstrap.php';

$seo = [
    'title'       => 'First Choice Painting | Premium Residential & Commercial Painting',
    'description' => 'First Choice Painting delivers premium residential and commercial painting services. Free estimates, eco-friendly options, and a clean site guaranteed. Contact us today.',
];
?>
<?php inc('head'); ?>
<?php inc('nav'); ?>

<?php section('hero'); ?>
<?php section('intro'); ?>
<?php section('services-grid'); ?>
<?php section('before-after'); ?>
<?php section('why-choose'); ?>
<?php section('gallery'); ?>
<?php section('testimonials'); ?>
<?php section('service-areas'); ?>
<?php section('cta-final'); ?>

<?php inc('footer'); ?>
