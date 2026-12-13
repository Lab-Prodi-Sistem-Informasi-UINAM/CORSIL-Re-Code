<?php
declare(strict_types=1);

require_once __DIR__ . '/src/helpers.php';

$pageData = require __DIR__ . '/config/site.php';

render('layout', $pageData);
