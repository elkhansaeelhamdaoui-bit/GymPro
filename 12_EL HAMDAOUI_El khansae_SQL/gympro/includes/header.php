<?php
$alertCount = fetchAlertCount($pdo);
$pageTitle = [
    'dashboard' => 'Dashboard',
    'membres' => 'Membres',
    'abonnements' => 'Abonnements',
    'cours' => 'Cours',
    'seances' => 'Seances',
    'planning' => 'Planning',
    'inscriptions' => 'Inscriptions',
    'alertes' => 'Alertes',
    'qr' => 'QR Code',
][currentPage()] ?? 'GymPro';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - GymPro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<aside class="sidebar">
    <a class="brand" href="index.php">
        <span class="brand-icon"><i class="fa-solid fa-dumbbell"></i></span>
        <span><strong>GymPro</strong><small>Gestion salle sport</small></span>
    </a>
    <nav>
        <a class="<?= isActive('dashboard') ?>" href="index.php?page=dashboard"><i class="fa-solid fa-chart-line"></i>Dashboard</a>
        <a class="<?= isActive('membres') ?>" href="index.php?page=membres"><i class="fa-solid fa-users"></i>Membres</a>
        <a class="<?= isActive('abonnements') ?>" href="index.php?page=abonnements"><i class="fa-solid fa-id-card"></i>Abonnements</a>
        <a class="<?= isActive('cours') ?>" href="index.php?page=cours"><i class="fa-solid fa-layer-group"></i>Cours</a>
        <a class="<?= isActive('seances') ?>" href="index.php?page=seances"><i class="fa-solid fa-clock"></i>Seances</a>
        <a class="<?= isActive('planning') ?>" href="index.php?page=planning"><i class="fa-solid fa-calendar-days"></i>Planning</a>
        <a class="<?= isActive('inscriptions') ?>" href="index.php?page=inscriptions"><i class="fa-solid fa-clipboard-check"></i>Inscriptions</a>
        <a class="<?= isActive('alertes') ?>" href="index.php?page=alertes"><i class="fa-solid fa-bell"></i>Alertes <span class="pill"><?= $alertCount ?></span></a>
    </nav>
</aside>
<main class="main">
    <header class="topbar">
        <div>
            <p class="eyebrow">Application PHP/MySQL</p>
            <h1><?= e($pageTitle) ?></h1>
        </div>
        <a class="btn ghost" href="export_membres.php"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
    </header>
    <?php if (!empty($_GET['message'])): ?>
        <div class="toast <?= e($_GET['type'] ?? 'success') ?>"><?= e($_GET['message']) ?></div>
    <?php endif; ?>

