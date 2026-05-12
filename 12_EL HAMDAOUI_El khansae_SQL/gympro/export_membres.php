<?php
declare(strict_types=1);

require __DIR__ . '/config/database.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=membres_gympro.csv');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'Nom', 'Prenom', 'Email', 'Telephone', 'Sexe', 'Date inscription']);

$stmt = $pdo->query('SELECT id, nom, prenom, email, telephone, sexe, date_inscription FROM membres ORDER BY nom, prenom');
foreach ($stmt as $row) {
    fputcsv($out, $row);
}
fclose($out);

