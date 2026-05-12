<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $page, string $message = '', string $type = 'success'): never
{
    $query = ['page' => $page];
    if ($message !== '') {
        $query['message'] = $message;
        $query['type'] = $type;
    }
    header('Location: index.php?' . http_build_query($query));
    exit;
}

function subscriptionMeta(string $type): array
{
    return match ($type) {
        'Trimestriel' => ['days' => 90, 'price' => 90.00],
        'Annuel' => ['days' => 365, 'price' => 300.00],
        default => ['days' => 30, 'price' => 35.00],
    };
}

function formatDate(?string $date): string
{
    if (!$date) {
        return '-';
    }
    return date('d/m/Y', strtotime($date));
}

function currentPage(): string
{
    return $_GET['page'] ?? 'dashboard';
}

function isActive(string $page): string
{
    return currentPage() === $page ? 'active' : '';
}

function fetchAlertCount(PDO $pdo): int
{
    $sql = "
        SELECT COUNT(*) FROM membres m
        LEFT JOIN (
            SELECT membre_id, MAX(date_fin) AS last_end
            FROM abonnements
            GROUP BY membre_id
        ) a ON a.membre_id = m.id
        WHERE a.last_end IS NULL OR a.last_end < CURDATE() OR DATEDIFF(a.last_end, CURDATE()) <= 7
    ";
    return (int) $pdo->query($sql)->fetchColumn();
}

