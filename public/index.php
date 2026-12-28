<?php
require dirname(__DIR__) . '/app/bootstrap.php';

$routes = require APP_PATH . '/routes.php';

$page = preg_replace('/[^a-z]/', '', strtolower($_GET['page'] ?? ''));
$action = preg_replace('/[^a-z]/', '', strtolower($_GET['action'] ?? 'index'));

if ($page === '') {
    redirect(Auth::check() ? url('dashboard') : url('auth', 'login'));
}

$key = $page . '/' . $action;
if (!isset($routes[$key])) {
    http_response_code(404);
    View::render('errors/error', ['judul' => 'Halaman tidak ditemukan', 'pesan' => 'Alamat yang dibuka tidak tersedia.'], Auth::check() ? 'layout/main' : 'layout/guest');
    exit;
}

[$controller, $method, $roles, $verbs] = $routes[$key];

if (!in_array($_SERVER['REQUEST_METHOD'], $verbs, true)) {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

if ($roles !== null) {
    if (!Auth::check()) {
        redirect(url('auth', 'login'));
    }
    if (!Auth::is(...$roles)) {
        http_response_code(403);
        View::render('errors/error', ['judul' => 'Akses ditolak', 'pesan' => 'Peran Anda tidak memiliki hak akses ke halaman ini.']);
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verify();
}

(new $controller())->$method();
