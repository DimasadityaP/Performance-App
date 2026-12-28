<?php
$user = Auth::user();
$menu = [
    ['dashboard', 'Dashboard', ['admin', 'penilai', 'manajemen'], 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
    ['karyawan', 'Data Karyawan', ['admin'], 'M16 11a4 4 0 10-8 0 4 4 0 008 0zM4 21a8 8 0 0116 0'],
    ['template', 'Template KPI', ['admin'], 'M5 3h14v18H5zM9 8h6M9 12h6M9 16h4'],
    ['periode', 'Periode Penilaian', ['admin'], 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4'],
    ['penilaian', 'Penilaian Kinerja', ['admin', 'penilai'], 'M9 12l2 2 4-4M5 3h14v18H5z'],
    ['laporan', 'Laporan', ['admin', 'penilai', 'manajemen'], 'M4 20V10M10 20V4M16 20v-8M22 20H2'],
    ['pengguna', 'Pengguna & Hak Akses', ['admin'], 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z'],
];
$halaman = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Sistem Penilaian KPI') ?> | Sistem Penilaian KPI</title>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand"><span class="brand-mark">K</span><span>Penilaian KPI</span></div>
    <nav>
      <?php foreach ($menu as [$kode, $label, $roles, $ikon]): ?>
        <?php if (in_array($user['role'], $roles, true)): ?>
          <a class="nav-item <?= $halaman === $kode ? 'active' : '' ?>" href="<?= e(url($kode)) ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="<?= e($ikon) ?>"/></svg>
            <span><?= e($label) ?></span>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="menu-toggle" type="button" data-toggle="sidebar" aria-label="Menu">&#9776;</button>
      <h1><?= e($judul ?? '') ?></h1>
      <div class="user-box">
        <div class="user-info">
          <strong><?= e($user['nama']) ?></strong>
          <span><?= e($user['role_label']) ?></span>
        </div>
        <form method="post" action="<?= e(url('auth', 'logout')) ?>">
          <?= Csrf::field() ?>
          <button class="btn btn-ghost btn-sm" type="submit">Keluar</button>
        </form>
      </div>
    </header>
    <main class="content">
      <?php foreach (Flash::pull() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
      <?= $content ?>
    </main>
  </div>
</div>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
