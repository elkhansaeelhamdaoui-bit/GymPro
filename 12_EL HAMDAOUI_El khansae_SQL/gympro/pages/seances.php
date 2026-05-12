<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $data = [(int) $_POST['cours_id'], $_POST['jour'], $_POST['heure_debut'], (int) $_POST['duree'], $_POST['salle']];
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE seances SET cours_id=?, jour=?, heure_debut=?, duree=?, salle=? WHERE id=?');
            $stmt->execute([...$data, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO seances (cours_id, jour, heure_debut, duree, salle) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute($data);
        }
        redirect('seances', 'Seance enregistree.');
    }
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM seances WHERE id=?');
        $stmt->execute([(int) $_POST['id']]);
        redirect('seances', 'Seance supprimee.');
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM seances WHERE id=?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}
$cours = $pdo->query('SELECT * FROM cours ORDER BY nom')->fetchAll();
$seances = $pdo->query("
    SELECT s.*, c.nom, c.coach, c.capacite_max, c.couleur, COUNT(i.id) AS inscrits
    FROM seances s
    JOIN cours c ON c.id = s.cours_id
    LEFT JOIN inscriptions_cours i ON i.seance_id = s.id
    GROUP BY s.id
    ORDER BY FIELD(s.jour, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'), s.heure_debut
")->fetchAll();
?>
<section class="panel two-col">
    <form method="post" class="form">
        <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
        <h2><?= $edit ? 'Modifier seance' : 'Nouvelle seance' ?></h2>
        <label>Cours<select name="cours_id"><?php foreach ($cours as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (($edit['cours_id'] ?? 0) == $c['id']) ? 'selected' : '' ?>><?= e($c['nom']) ?></option><?php endforeach; ?></select></label>
        <label>Jour<select name="jour"><?php foreach (['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'] as $j): ?><option <?= (($edit['jour'] ?? '') === $j) ? 'selected' : '' ?>><?= $j ?></option><?php endforeach; ?></select></label>
        <label>Heure debut<input type="time" name="heure_debut" value="<?= e(substr($edit['heure_debut'] ?? '08:00', 0, 5)) ?>"></label>
        <label>Duree minutes<input type="number" min="15" step="15" name="duree" value="<?= e((string) ($edit['duree'] ?? 60)) ?>"></label>
        <label>Salle<select name="salle"><?php foreach (['Salle A','Salle B','Salle C','Studio'] as $s): ?><option <?= (($edit['salle'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label>
        <button class="btn" type="submit"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Cours</th><th>Jour</th><th>Heure</th><th>Salle</th><th>Remplissage</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($seances as $s): ?>
                <?php $ratio = $s['capacite_max'] > 0 ? ($s['inscrits'] / $s['capacite_max']) : 0; ?>
                <tr>
                    <td><span class="dot" style="background: <?= e($s['couleur']) ?>"></span><?= e($s['nom']) ?><small><?= e($s['coach']) ?></small></td>
                    <td><?= e($s['jour']) ?></td>
                    <td><?= e(substr($s['heure_debut'], 0, 5)) ?> (<?= (int) $s['duree'] ?> min)</td>
                    <td><?= e($s['salle']) ?></td>
                    <td><span class="badge <?= $ratio >= 1 ? 'danger' : ($ratio >= .8 ? 'warn' : 'ok') ?>"><?= (int) $s['inscrits'] ?>/<?= (int) $s['capacite_max'] ?></span></td>
                    <td class="actions"><a class="icon-btn" href="index.php?page=seances&edit=<?= (int) $s['id'] ?>"><i class="fa-solid fa-pen"></i></a><form method="post" onsubmit="return confirm('Supprimer cette seance ?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $s['id'] ?>"><button class="icon-btn danger"><i class="fa-solid fa-trash"></i></button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

