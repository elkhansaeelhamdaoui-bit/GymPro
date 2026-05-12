<?php
declare(strict_types=1);

require __DIR__ . '/config/database.php';
require __DIR__ . '/includes/functions.php';

$allowedPages = ['dashboard', 'membres', 'abonnements', 'cours', 'seances', 'planning', 'inscriptions', 'alertes', 'qr'];
$page = currentPage();
if (!in_array($page, $allowedPages, true)) {
    $page = 'dashboard';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/' . $page . '.php';
require __DIR__ . '/includes/footer.php';

