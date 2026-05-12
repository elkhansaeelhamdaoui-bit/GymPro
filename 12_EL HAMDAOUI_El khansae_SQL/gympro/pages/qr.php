<?php
$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT m.*, MAX(a.date_fin) AS last_end
    FROM membres m
    LEFT JOIN abonnements a ON a.membre_id = m.id
    WHERE m.id = ?
    GROUP BY m.id
");
$stmt->execute([$id]);
$membre = $stmt->fetch();
if (!$membre): ?>
    <section class="panel"><p>Membre introuvable.</p></section>
<?php else:
    $active = $membre['last_end'] && $membre['last_end'] >= date('Y-m-d');
    $code = 'GYMPRO-' . $membre['id'] . '-' . $membre['nom'] . '-' . $membre['prenom'];
?>
<section class="panel qr-wrap">
    <div class="qr-card" id="qrCard">
        <p class="eyebrow">Carte membre</p>
        <h2><?= e($membre['prenom'] . ' ' . $membre['nom']) ?></h2>
        <canvas id="qrCanvas" width="188" height="188" data-code="<?= e($code) ?>"></canvas>
        <strong>GYM-<?= str_pad((string) $membre['id'], 4, '0', STR_PAD_LEFT) ?></strong>
        <span class="badge <?= $active ? 'ok' : 'danger' ?>"><?= $active ? 'Abonnement actif' : 'Non actif' ?></span>
    </div>
    <div class="qr-actions">
        <button class="btn" onclick="printQr()"><i class="fa-solid fa-print"></i> Imprimer</button>
        <button class="btn ghost" onclick="downloadQr()"><i class="fa-solid fa-download"></i> Telecharger PNG</button>
        <a class="btn ghost" href="index.php?page=membres"><i class="fa-solid fa-arrow-left"></i> Retour</a>
    </div>
</section>
<?php endif; ?>

