<?php
$stats = [
    'membres' => (int) $pdo->query('SELECT COUNT(*) FROM membres')->fetchColumn(),
    'actifs' => (int) $pdo->query('SELECT COUNT(DISTINCT membre_id) FROM abonnements WHERE date_fin >= CURDATE()')->fetchColumn(),
    'cours' => (int) $pdo->query('SELECT COUNT(*) FROM cours')->fetchColumn(),
    'inscriptions' => (int) $pdo->query('SELECT COUNT(*) FROM inscriptions_cours')->fetchColumn(),
];

$revenueRows = $pdo->query("
    SELECT type, SUM(prix) AS total
    FROM abonnements
    GROUP BY type
")->fetchAll();
?>
<section class="grid stats">
    <article><span>Membres</span><strong><?= $stats['membres'] ?></strong><i class="fa-solid fa-users"></i></article>
    <article><span>Abonnements actifs</span><strong><?= $stats['actifs'] ?></strong><i class="fa-solid fa-heart-pulse"></i></article>
    <article><span>Cours</span><strong><?= $stats['cours'] ?></strong><i class="fa-solid fa-layer-group"></i></article>
    <article><span>Inscriptions cours</span><strong><?= $stats['inscriptions'] ?></strong><i class="fa-solid fa-clipboard-check"></i></article>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Statistiques</p>
            <h2>Revenus par type d'abonnement</h2>
        </div>
    </div>
    <canvas id="revenueChart" height="110" data-labels='<?= e(json_encode(array_column($revenueRows, 'type'))) ?>' data-values='<?= e(json_encode(array_map('floatval', array_column($revenueRows, 'total')))) ?>'></canvas>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Activite</p>
            <h2>Derniers membres inscrits</h2>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nom</th><th>Email</th><th>Date inscription</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($pdo->query('SELECT * FROM membres ORDER BY id DESC LIMIT 6') as $membre): ?>
                <tr>
                    <td><?= e($membre['prenom'] . ' ' . $membre['nom']) ?></td>
                    <td><?= e($membre['email']) ?></td>
                    <td><?= formatDate($membre['date_inscription']) ?></td>
                    <td><a class="icon-btn" href="index.php?page=qr&id=<?= (int) $membre['id'] ?>" title="QR Code"><i class="fa-solid fa-qrcode"></i></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

