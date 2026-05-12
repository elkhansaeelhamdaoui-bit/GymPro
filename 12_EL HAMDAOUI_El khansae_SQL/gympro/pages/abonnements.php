<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $type = $_POST['type'] ?? 'Mensuel';
        $meta = subscriptionMeta($type);
        $dateDebut = $_POST['date_debut'] ?: date('Y-m-d');
        $dateFin = date('Y-m-d', strtotime($dateDebut . ' +' . $meta['days'] . ' days'));
        $stmt = $pdo->prepare('INSERT INTO abonnements (membre_id, type, date_debut, date_fin, prix) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([(int) $_POST['membre_id'], $type, $dateDebut, $dateFin, $meta['price']]);
        redirect('abonnements', 'Abonnement cree avec date de fin automatique.');
    }
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM abonnements WHERE id = ?');
        $stmt->execute([(int) $_POST['id']]);
        redirect('abonnements', 'Abonnement supprime.');
    }
    if ($action === 'renew') {
        $stmt = $pdo->prepare('SELECT membre_id, type FROM abonnements WHERE id = ?');
        $stmt->execute([(int) $_POST['id']]);
        $old = $stmt->fetch();
        if ($old) {
            $meta = subscriptionMeta($old['type']);
            $start = date('Y-m-d');
            $end = date('Y-m-d', strtotime($start . ' +' . $meta['days'] . ' days'));
            $insert = $pdo->prepare('INSERT INTO abonnements (membre_id, type, date_debut, date_fin, prix) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([(int) $old['membre_id'], $old['type'], $start, $end, $meta['price']]);
        }
        redirect('abonnements', 'Abonnement renouvele.');
    }
}

$membres = $pdo->query('SELECT id, nom, prenom FROM membres ORDER BY nom')->fetchAll();
$typeFilter = $_GET['type_filter'] ?? '';
$statusFilter = $_GET['status_filter'] ?? '';
$where = [];
$params = [];
if ($typeFilter !== '') {
    $where[] = 'a.type = :type';
    $params['type'] = $typeFilter;
}
if ($statusFilter === 'actif') {
    $where[] = 'a.date_fin >= CURDATE()';
} elseif ($statusFilter === 'expire') {
    $where[] = 'a.date_fin < CURDATE()';
}
$sql = "
    SELECT a.*, m.nom, m.prenom
    FROM abonnements a
    JOIN membres m ON m.id = a.membre_id
" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY a.date_fin DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$abonnements = $stmt->fetchAll();
?>
<section class="panel two-col">
    <form method="post" class="form">
        <input type="hidden" name="action" value="save">
        <h2>Nouvel abonnement</h2>
        <label>Membre<select name="membre_id" required><?php foreach ($membres as $m): ?><option value="<?= (int) $m['id'] ?>"><?= e($m['prenom'] . ' ' . $m['nom']) ?></option><?php endforeach; ?></select></label>
        <label>Type<select name="type"><option>Mensuel</option><option>Trimestriel</option><option>Annuel</option></select></label>
        <label>Date debut<input type="date" name="date_debut" value="<?= date('Y-m-d') ?>"></label>
        <button class="btn" type="submit"><i class="fa-solid fa-plus"></i> Ajouter</button>
    </form>
    <form method="get" class="form compact">
        <input type="hidden" name="page" value="abonnements">
        <h2>Filtres</h2>
        <label>Statut<select name="status_filter"><option value="">Tous</option><option value="actif" <?= $statusFilter === 'actif' ? 'selected' : '' ?>>Actif</option><option value="expire" <?= $statusFilter === 'expire' ? 'selected' : '' ?>>Expire</option></select></label>
        <label>Type<select name="type_filter"><option value="">Tous</option><?php foreach (['Mensuel','Trimestriel','Annuel'] as $t): ?><option <?= $typeFilter === $t ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select></label>
        <button class="btn ghost" type="submit"><i class="fa-solid fa-filter"></i> Filtrer</button>
    </form>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Membre</th><th>Type</th><th>Debut</th><th>Fin</th><th>Prix</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($abonnements as $a): ?>
                <?php $active = $a['date_fin'] >= date('Y-m-d'); ?>
                <tr>
                    <td><?= e($a['prenom'] . ' ' . $a['nom']) ?></td>
                    <td><?= e($a['type']) ?></td>
                    <td><?= formatDate($a['date_debut']) ?></td>
                    <td><?= formatDate($a['date_fin']) ?></td>
                    <td><?= number_format((float) $a['prix'], 2) ?> EUR</td>
                    <td><span class="badge <?= $active ? 'ok' : 'danger' ?>"><?= $active ? 'Actif' : 'Expire' ?></span></td>
                    <td class="actions">
                        <?php if (!$active): ?><form method="post"><input type="hidden" name="action" value="renew"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><button class="icon-btn" title="Renouveler"><i class="fa-solid fa-rotate"></i></button></form><?php endif; ?>
                        <form method="post" onsubmit="return confirm('Supprimer cet abonnement ?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><button class="icon-btn danger"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

