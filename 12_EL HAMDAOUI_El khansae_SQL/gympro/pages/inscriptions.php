<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $membreId = (int) $_POST['membre_id'];
        $seanceId = (int) $_POST['seance_id'];
        $capacity = $pdo->prepare("
            SELECT c.capacite_max, COUNT(i.id) AS inscrits
            FROM seances s
            JOIN cours c ON c.id = s.cours_id
            LEFT JOIN inscriptions_cours i ON i.seance_id = s.id
            WHERE s.id = ?
            GROUP BY s.id
        ");
        $capacity->execute([$seanceId]);
        $row = $capacity->fetch();
        if (!$row || (int) $row['inscrits'] >= (int) $row['capacite_max']) {
            redirect('inscriptions', 'Seance complete.', 'error');
        }
        try {
            $stmt = $pdo->prepare('INSERT INTO inscriptions_cours (membre_id, seance_id) VALUES (?, ?)');
            $stmt->execute([$membreId, $seanceId]);
            redirect('inscriptions', 'Inscription ajoutee.');
        } catch (PDOException) {
            redirect('inscriptions', 'Ce membre est deja inscrit a cette seance.', 'error');
        }
    }
    if ($action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM inscriptions_cours WHERE id=?');
        $stmt->execute([(int) $_POST['id']]);
        redirect('inscriptions', 'Inscription annulee.');
    }
}

$membres = $pdo->query('SELECT id, nom, prenom FROM membres ORDER BY nom')->fetchAll();
$seances = $pdo->query("
    SELECT s.id, s.jour, s.heure_debut, s.salle, c.nom, c.capacite_max, c.couleur, COUNT(i.id) AS inscrits
    FROM seances s
    JOIN cours c ON c.id = s.cours_id
    LEFT JOIN inscriptions_cours i ON i.seance_id = s.id
    GROUP BY s.id
    ORDER BY FIELD(s.jour, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'), s.heure_debut
")->fetchAll();
$inscriptions = $pdo->query("
    SELECT i.id, i.date_inscription, m.nom, m.prenom, c.nom AS cours, c.couleur, s.jour, s.heure_debut, s.salle
    FROM inscriptions_cours i
    JOIN membres m ON m.id = i.membre_id
    JOIN seances s ON s.id = i.seance_id
    JOIN cours c ON c.id = s.cours_id
    ORDER BY i.date_inscription DESC
")->fetchAll();
?>
<section class="panel">
    <form method="post" class="form inline">
        <input type="hidden" name="action" value="save">
        <label>Membre<select name="membre_id"><?php foreach ($membres as $m): ?><option value="<?= (int) $m['id'] ?>"><?= e($m['prenom'] . ' ' . $m['nom']) ?></option><?php endforeach; ?></select></label>
        <label>Seance<select name="seance_id" id="seanceSelect"><?php foreach ($seances as $s): ?><option value="<?= (int) $s['id'] ?>" data-left="<?= (int) $s['capacite_max'] - (int) $s['inscrits'] ?>"><?= e($s['jour'] . ' ' . substr($s['heure_debut'], 0, 5) . ' - ' . $s['nom'] . ' (' . ((int) $s['capacite_max'] - (int) $s['inscrits']) . ' places)') ?></option><?php endforeach; ?></select></label>
        <span id="placesHint" class="hint"></span>
        <button class="btn" type="submit"><i class="fa-solid fa-check"></i> Inscrire</button>
    </form>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Membre</th><th>Cours</th><th>Seance</th><th>Salle</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($inscriptions as $i): ?>
                <tr>
                    <td><?= e($i['prenom'] . ' ' . $i['nom']) ?></td>
                    <td><span class="dot" style="background: <?= e($i['couleur']) ?>"></span><?= e($i['cours']) ?></td>
                    <td><?= e($i['jour']) ?> <?= e(substr($i['heure_debut'], 0, 5)) ?></td>
                    <td><?= e($i['salle']) ?></td>
                    <td><form method="post" onsubmit="return confirm('Annuler cette inscription ?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $i['id'] ?>"><button class="icon-btn danger"><i class="fa-solid fa-xmark"></i></button></form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

