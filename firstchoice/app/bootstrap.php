<?php
define('APP_ENV', 'development');

// Error display in dev
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

require_once dirname(__DIR__) . '/_dki-core/config.php';
require_once __DIR__ . '/helpers.php';
