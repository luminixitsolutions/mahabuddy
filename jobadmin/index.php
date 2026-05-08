<?php
// Show explicit index.php in the URL when user opens .../jobadmin/ or .../jobadmin
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if (preg_match('#/mahabuddy/jobadmin/?$#', (string) $path)) {
    $query = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    $loc = '/mahabuddy/jobadmin/index.php' . ($query !== null && $query !== '' ? '?' . $query : '');
    header('Location: ' . $loc, true, 302);
    exit;
}

require __DIR__ . '/home.php';
