<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_path(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    return rtrim($dir, '/');
}

function asset(string $path): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function url(string $page = 'dashboard', string $action = 'index', array $params = []): string
{
    $query = array_merge(['page' => $page, 'action' => $action], $params);
    return base_path() . '/index.php?' . http_build_query($query);
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}

function old(string $key, $default = '')
{
    return $_SESSION['old'][$key] ?? $default;
}

function angka($value, int $decimals = 2): string
{
    return number_format((float) $value, $decimals, ',', '.');
}

function tanggal(?string $date): string
{
    if (!$date) {
        return '-';
    }
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($date);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

function badge_kategori(string $kategori): string
{
    $map = ['Sangat Baik' => 'badge-green', 'Baik' => 'badge-blue', 'Cukup' => 'badge-amber', 'Kurang' => 'badge-red'];
    return '<span class="badge ' . ($map[$kategori] ?? 'badge-gray') . '">' . e($kategori) . '</span>';
}
