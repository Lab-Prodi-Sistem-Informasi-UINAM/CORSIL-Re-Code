<?php
declare(strict_types=1);

require_once __DIR__ . '/src/helpers.php';

$pageData = require __DIR__ . '/config/site.php';

$page = $_GET['page'] ?? 'home';

if ($page === 'penelitian') {
    render('pages/penelitian', $pageData);
} elseif ($page === 'hosting') {
    render('pages/hosting', $pageData);
} else {
    render('layout', $pageData);
}