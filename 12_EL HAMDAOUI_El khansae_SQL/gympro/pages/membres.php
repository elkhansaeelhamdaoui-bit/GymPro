<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'date_naissance' => $_POST['date_naissance'] ?: null,
            'sexe' => $_POST['sexe'] ?? 'Homme',
        ];
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE membres SET nom=:nom, prenom=:prenom, email=:email, telephone=:telephone, date_naissance=:date_naissance, sexe=:sexe WHERE id=:id');
                $stmt->execute($data + ['id' => $id]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO membres (nom, prenom, email, telephone, date_naissance, sexe) VALUES (:nom, :prenom, :email, :telephone, :date_naissance, :sexe)');
                $stmt->execute($data);
            }
            redirect('membres', 'Membre enregistre avec succes.');
        } catch (PDOException) {
            redirect('membres', 'Email deja utilise ou donnees invalides.', 'error');
        }
    }
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM membres WHERE id = ?');
        $stmt->execute([(int) $_POST['id']]);
        redirect('membres', 'Membre supprime avec ses abonnements et inscriptions.');
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM membres WHERE id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(m.nom LIKE :q OR m.prenom LIKE :q OR m.email LIKE :q OR m.telephone LIKE :q)';
    $params['q'] = "%{$q}%";
}
if ($status === 'actif') {
    $where[] = 'a.last_end >= CURDATE()';
} elseif ($status === 'expire') {
    $where[] = 'a.last_end < CURDATE()';
} elseif ($status === 'sans') {
    $where[] = 'a.last_end IS NULL';
}
$sql = "
    SELECT m.*, a.last_end
    FROM membres m
    LEFT JOIN (SELECT membre_id, MAX(date_fin) AS last_end FROM abonnements GROUP BY membre_id) a ON a.membre_id = m.id
" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY m.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$membres = $stmt->fetchAll();
?>
<section class="panel two-col">
    <form method="post" class="form">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
        <h2><?= $edit ? 'Modifier membre' : 'Nouveau membre' ?></h2>
        <div class="fields">
            <label>Nom<input required name="nom" value="<?= e($edit['nom'] ?? '') ?>"></label>
            <label>Prenom<input required name="prenom" value="<?= e($edit['prenom'] ?? '') ?>"></label>
            <label>Email<input required type="email" name="email" value="<?= e($edit['email'] ?? '') ?>"></label>
            <label>Telephone<input name="telephone" value="<?= e($edit['telephone'] ?? '') ?>"></label>
            <label>Date naissance<input type="date" name="date_naissance" value="<?= e($edit['date_naissance'] ?? '') ?>"></label>
            <label>Sexe<select name="sexe"><?php foreach (['Homme','Femme','Autre'] as $s): ?><option <?= (($edit['sexe'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label>
        </div>
        <button class="btn" type="submit"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
    </form>

    <form method="get" class="form compact">
        <input type="hidden" name="page" value="membres">
        <h2>Recherche</h2>
        <label>Mot cle<input name="q" value="<?= e($q) ?>" placeholder="Nom, email, telephone"></label>
        <label>Statut<select name="status">
            <option value="">Tous</option>
            <option value="actif" <?= $status === 'actif' ? 'selected' : '' ?>>Actif</option>
            <option value="expire" <?= $status === 'expire' ? 'selected' : '' ?>>Expire</option>
            <option value="sans" <?= $status === 'sans' ? 'selected' : '' ?>>Sans abonnement</option>
        </select></label>
        <button class="btn ghost" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Filtrer</button>
    </form>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Membre</th><th>Email</th><th>Telephone</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($membres as $membre): ?>
                <?php $active = $membre['last_end'] && $membre['last_end'] >= date('Y-m-d'); ?>
                <tr>
                    <td><strong><?= e($membre['prenom'] . ' ' . $membre['nom']) ?></strong><small>GYM-<?= str_pad((string) $membre['id'], 4, '0', STR_PAD_LEFT) ?></small></td>
                    <td><?= e($membre['email']) ?></td>
                    <td><?= e($membre['telephone']) ?></td>
                    <td><span class="badge <?= $active ? 'ok' : 'danger' ?>"><?= $active ? 'Actif' : ($membre['last_end'] ? 'Expire' : 'Sans abonnement') ?></span></td>
                    <td class="actions">
                        <a class="icon-btn" href="index.php?page=membres&edit=<?= (int) $membre['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                        <a class="icon-btn" href="index.php?page=qr&id=<?= (int) $membre['id'] ?>"><i class="fa-solid fa-qrcode"></i></a>
                        <form method="post" onsubmit="return confirm('Supprimer ce membre et toutes ses donnees ?')">
                            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $membre['id'] ?>">
                            <button class="icon-btn danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

