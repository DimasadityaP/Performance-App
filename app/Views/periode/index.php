<div class="card form-inline">
  <form method="post" action="<?= e(url('periode', 'tambah')) ?>" class="inline-form">
    <?= Csrf::field() ?>
    <input class="input" name="nama_periode" placeholder="Contoh: 2027 - Q1" required>
    <button class="btn btn-primary" type="submit">+ Tambah Periode</button>
  </form>
</div>
<div class="card p0">
  <table class="table">
    <thead><tr><th>Periode</th><th>Status</th><th class="num">Penilaian</th><th class="actions">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $p): ?>
      <tr>
        <td><?= e($p['nama_periode']) ?></td>
        <td><?= $p['aktif'] ? '<span class="badge badge-green">Aktif</span>' : '<span class="badge badge-gray">Tidak aktif</span>' ?></td>
        <td class="num"><?= e($p['jumlah_nilai']) ?></td>
        <td class="actions">
          <?php if (!$p['aktif']): ?>
          <form method="post" action="<?= e(url('periode', 'aktifkan')) ?>">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= e($p['id_periode']) ?>">
            <button class="btn btn-sm" type="submit">Jadikan Aktif</button>
          </form>
          <?php endif; ?>
          <form method="post" action="<?= e(url('periode', 'hapus')) ?>" data-confirm="Hapus periode <?= e($p['nama_periode']) ?>?">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= e($p['id_periode']) ?>">
            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
