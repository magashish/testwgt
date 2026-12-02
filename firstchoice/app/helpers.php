<?php
function base_path(string $path = ''): string {
    return dirname(__DIR__) . '/httpdocs/' . ltrim($path, '/');
}

function asset(string $path = ''): string {
    return '/assets/' . ltrim($path, '/');
}

function url(string $path = ''): string {
    return '/' . ltrim($path, '/');
}

function inc(string $name): void {
    require base_path('includes/' . $name . '.php');
}

function section(string $name, array $data = []): void {
    extract($data);
    require base_path('sections/' . $name . '.php');
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function active(string $page): string {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return $current === $page ? ' active' : '';
}
