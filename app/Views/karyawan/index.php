<div class="toolbar">
  <form method="get" class="search">
    <input type="hidden" name="page" value="karyawan">
    <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari NIK atau nama">
    <button class="btn" type="submit">Cari</button>
  </form>
  <a class="btn btn-primary" href="<?= e(url('karyawan', 'form')) ?>">+ Tambah Karyawan</a>
</div>
<div class="card p0">
  <table class="table">
    <thead><tr><th>NIK</th><th>Nama Karyawan</th><th>Jabatan</th><th>Divisi</th><th class="actions">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $k): ?>
      <tr>
        <td><?= e($k['nik']) ?></td>
        <td><?= e($k['nama']) ?></td>
        <td><?= e($k['jabatan']) ?></td>
        <td><?= e($k['nama_divisi']) ?></td>
        <td class="actions">
          <a class="btn btn-sm" href="<?= e(url('karyawan', 'form', ['id' => $k['id_karyawan']])) ?>">Ubah</a>
          <form method="post" action="<?= e(url('karyawan', 'hapus')) ?>" data-confirm="Hapus data karyawan <?= e($k['nama']) ?>?">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= e($k['id_karyawan']) ?>">
            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$daftar): ?><tr><td colspan="5" class="muted center">Data karyawan tidak ditemukan.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
