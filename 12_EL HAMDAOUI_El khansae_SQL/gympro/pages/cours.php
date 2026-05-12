<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $data = [trim($_POST['nom'] ?? ''), trim($_POST['description'] ?? ''), trim($_POST['coach'] ?? ''), (int) $_POST['capacite_max'], $_POST['couleur'] ?? '#00e676'];
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE cours SET nom=?, description=?, coach=?, capacite_max=?, couleur=? WHERE id=?');
            $stmt->execute([...$data, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO cours (nom, description, coach, capacite_max, couleur) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute($data);
        }
        redirect('cours', 'Cours enregistre.');
    }
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM cours WHERE id=?');
        $stmt->execute([(int) $_POST['id']]);
        redirect('cours', 'Cours supprime avec ses seances.');
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM cours WHERE id=?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}
$cours = $pdo->query("
    SELECT c.*, COUNT(i.id) AS total_inscrits
    FROM cours c
    LEFT JOIN seances s ON s.cours_id = c.id
    LEFT JOIN inscriptions_cours i ON i.seance_id = s.id
    GROUP BY c.id
    ORDER BY c.nom
")->fetchAll();
$colors = ['#00e676','#3498db','#ff4757','#ffa502','#a855f7','#14b8a6','#f97316','#ec4899','#22c55e','#6366f1','#eab308','#ef4444'];
?>
<section class="panel two-col">
    <form method="post" class="form">
        <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) ($edit['id'] ?? 0) ?>">
        <h2><?= $edit ? 'Modifier cours' : 'Nouveau cours' ?></h2>
        <label>Nom<input required name="nom" value="<?= e($edit['nom'] ?? '') ?>"></label>
        <label>Coach<input required name="coach" value="<?= e($edit['coach'] ?? '') ?>"></label>
        <label>Capacite max<input type="number" min="1" required name="capacite_max" value="<?= e((string) ($edit['capacite_max'] ?? 20)) ?>"></label>
        <label>Description<textarea name="description"><?= e($edit['description'] ?? '') ?></textarea></label>
        <label>Couleur<select name="couleur"><?php foreach ($colors as $c): ?><option value="<?= $c ?>" <?= (($edit['couleur'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></label>
        <button class="btn" type="submit"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
    </form>
    <div class="course-grid">
        <?php foreach ($cours as $c): ?>
            <article class="course-card" style="--course: <?= e($c['couleur']) ?>">
                <span></span>
                <h3><?= e($c['nom']) ?></h3>
                <p><?= e($c['description']) ?></p>
                <div><strong><?= e($c['coach']) ?></strong><small><?= (int) $c['total_inscrits'] ?> inscriptions</small></div>
                <div class="actions">
                    <a class="icon-btn" href="index.php?page=cours&edit=<?= (int) $c['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                    <form method="post" onsubmit="return confirm('Supprimer ce cours et ses seances ?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><button class="icon-btn danger"><i class="fa-solid fa-trash"></i></button></form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

