<?php
$stmt = $pdo->query("
    SELECT m.*, a.last_end,
        CASE
            WHEN a.last_end IS NULL THEN 'Info'
            WHEN a.last_end < CURDATE() THEN 'Critique'
            WHEN DATEDIFF(a.last_end, CURDATE()) <= 7 THEN 'Urgent'
            WHEN DATEDIFF(a.last_end, CURDATE()) <= 30 THEN 'Attention'
            ELSE 'OK'
        END AS niveau,
        DATEDIFF(a.last_end, CURDATE()) AS jours
    FROM membres m
    LEFT JOIN (SELECT membre_id, MAX(date_fin) AS last_end FROM abonnements GROUP BY membre_id) a ON a.membre_id = m.id
    HAVING niveau <> 'OK'
    ORDER BY FIELD(niveau, 'Critique','Urgent','Attention','Info'), last_end
");
$alertes = $stmt->fetchAll();
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <p class="eyebrow">Suivi automatique</p>
            <h2>Abonnements a surveiller</h2>
        </div>
        <button class="btn ghost" onclick="alert('Rappels simules envoyes aux membres selectionnes.')"><i class="fa-solid fa-paper-plane"></i> Envoyer rappels</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Membre</th><th>Email</th><th>Derniere fin</th><th>Niveau</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($alertes as $a): ?>
                <?php $class = ['Critique' => 'danger', 'Urgent' => 'warn', 'Attention' => 'info', 'Info' => 'muted'][$a['niveau']] ?? 'muted'; ?>
                <tr>
                    <td><?= e($a['prenom'] . ' ' . $a['nom']) ?></td>
                    <td><?= e($a['email']) ?></td>
                    <td><?= formatDate($a['last_end']) ?></td>
                    <td><span class="badge <?= $class ?>"><?= e($a['niveau']) ?></span></td>
                    <td><a class="btn small" href="index.php?page=abonnements"><i class="fa-solid fa-id-card"></i> Renouveler</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

