<?php
declare(strict_types=1);
// Only for PHP's local development server. Never dispatch arbitrary PHP paths.
if (PHP_SAPI !== 'cli-server') { http_response_code(404); exit; }
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if ($path === '/' || $path === '/index.php') { require __DIR__.'/index.php'; return true; }
if ($path === '/about.php') { require __DIR__.'/about.php'; return true; }
if ($path === '/studio.php') { require __DIR__.'/studio.php'; return true; }
if ($path === '/api/studio.php') { require __DIR__.'/api/studio.php'; return true; }
if ($path === '/mystery.php') { require __DIR__.'/mystery.php'; return true; }
if ($path === '/api/mystery.php') { require __DIR__.'/api/mystery.php'; return true; }
if ($path === '/api/game.php') { require __DIR__.'/api/game.php'; return true; }
if (preg_match('~^/assets/(css|js|svg)/[a-zA-Z0-9_-]+\.(css|js|svg)$~D', $path) && is_file(__DIR__.$path)) { return false; }
http_response_code(404); echo 'Not found'; return true;
