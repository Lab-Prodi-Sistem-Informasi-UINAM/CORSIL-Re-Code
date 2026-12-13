<?php
declare(strict_types=1);

/**
 * Render a view file from /views.
 */
function render(string $view, array $data = []): void
{
    $viewPath = __DIR__ . '/../views/' . $view . '.php';
    $resolved = realpath($viewPath);
    $viewsDir = realpath(__DIR__ . '/../views');

    if ($resolved === false || !str_starts_with($resolved, $viewsDir)) {
        throw new RuntimeException("Invalid view path: {$view}");
    }

    extract($data, EXTR_SKIP);
    require $resolved;
}

/**
 * Render a partial from /views/partials.
 */
function partial(string $partialName, array $data = []): void
{
    render('partials/' . $partialName, $data);
}

/**
 * HTML escaping helper.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Build an asset path relative to public root.
 */
defined('BASE_PATH') || define('BASE_PATH', '');

function asset(string $path): string
{
    // Jika sudah URL lengkap (https://...)
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        return $path;
    }

    return BASE_PATH . '/assets/' . ltrim($path, '/');
}
