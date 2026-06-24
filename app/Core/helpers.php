<?php

use App\Core\Security;

function config(string $key, mixed $default = null): mixed
{
    static $config = null;
    $config ??= require __DIR__ . '/../../config/app.php';
    $segments = explode('.', $key);
    $value = $config;
    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }
    return $value;
}

function url(string $path = ''): string
{
    if (PHP_SAPI === 'cli' || empty($_SERVER['HTTP_HOST'])) {
        return rtrim((string) config('base_url'), '/') . '/' . ltrim($path, '/');
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if (str_ends_with($scriptDir, '/public')) {
        $scriptDir = substr($scriptDir, 0, -7) ?: '/';
    }
    $base = $scheme . '://' . $_SERVER['HTTP_HOST'] . ($scriptDir === '/' ? '' : $scriptDir);

    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $url = url('assets/' . $path);
    $file = __DIR__ . '/../../public/assets/' . str_replace('/', DIRECTORY_SEPARATOR, $path);

    return is_file($file) ? $url . '?v=' . filemtime($file) : $url;
}

function uploaded_asset(?string $path): string
{
    if (!$path) {
        return asset('css/book-cover.svg');
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return url($path);
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . Security::e(Security::csrfToken()) . '">';
}

function auth_check(?string $role = null): bool
{
    if (empty($_SESSION['user_id'])) {
        return false;
    }
    return $role === null || ($_SESSION['role'] ?? '') === $role;
}
