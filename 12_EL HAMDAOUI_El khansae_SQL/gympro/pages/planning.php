<?php
$days = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'];
$hours = ['08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00'];
$stmt = $pdo->query("
    SELECT s.*, c.nom, c.coach, c.capacite_max, c.couleur, COUNT(i.id) AS inscrits
    FROM seances s
    JOIN cours c ON c.id = s.cours_id
    LEFT JOIN inscriptions_cours i ON i.seance_id = s.id
    GROUP BY s.id
");
$events = [];
foreach ($stmt as $s) {
    $events[$s['jour']][substr($s['heure_debut'], 0, 5)][] = $s;
}
?>
<section class="panel">
    <div class="planning">
        <div class="planning-head empty"></div>
        <?php foreach ($days as $day): ?><div class="planning-head"><?= $day ?></div><?php endforeach; ?>
        <?php foreach ($hours as $hour): ?>
            <div class="time"><?= $hour ?></div>
            <?php foreach ($days as $day): ?>
                <div class="slot">
                    <?php foreach ($events[$day][$hour] ?? [] as $event): ?>
                        <a class="event" href="index.php?page=seances&edit=<?= (int) $event['id'] ?>" style="--course: <?= e($event['couleur']) ?>">
                            <strong><?= e($event['nom']) ?></strong>
                            <span><?= e($event['coach']) ?> - <?= e($event['salle']) ?></span>
                            <small><?= (int) $event['inscrits'] ?>/<?= (int) $event['capacite_max'] ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
</section>

