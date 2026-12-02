<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="<?= META_ROBOTS ?>">
  <title><?= isset($seo['title']) ? htmlspecialchars($seo['title']) : DEFAULT_TITLE ?></title>
  <meta name="description" content="<?= isset($seo['description']) ? htmlspecialchars($seo['description']) : DEFAULT_DESC ?>">

  <!-- Canonical -->
  <link rel="canonical" href="<?= SITE_URL . $_SERVER['REQUEST_URI'] ?>">

  <!-- Fonts: Plus Jakarta Sans (headings) + Inter (body) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3.3 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
  <!-- Bootstrap Icons 1.11.3 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

  <!-- Site stylesheet -->
  <link rel="stylesheet" href="/assets/css/style.css">

  <!-- Favicon placeholder -->
  <link rel="icon" type="image/svg+xml" href="/assets/img/favicon.svg">
</head>
<body>
