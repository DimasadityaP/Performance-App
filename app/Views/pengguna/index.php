<div class="toolbar">
  <span class="muted">Kelola akun dan peran pengguna sistem.</span>
  <a class="btn btn-primary" href="<?= e(url('pengguna', 'form')) ?>">+ Tambah Pengguna</a>
</div>
<div class="card p0">
  <table class="table">
    <thead><tr><th>Username</th><th>Nama Lengkap</th><th>NIK</th><th>Role</th><th class="actions">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $u): ?>
      <tr>
        <td><?= e($u['username']) ?></td>
        <td><?= e($u['nama_lengkap']) ?></td>
        <td><?= e($u['nik'] ?? '-') ?></td>
        <td><span class="badge badge-blue"><?= e($u['nama_role']) ?></span></td>
        <td class="actions">
          <a class="btn btn-sm" href="<?= e(url('pengguna', 'form', ['id' => $u['id_user']])) ?>">Ubah</a>
          <form method="post" action="<?= e(url('pengguna', 'hapus')) ?>" data-confirm="Hapus pengguna <?= e($u['username']) ?>?">
            <?= Csrf::field() ?>
            <input type="hidden" name="id" value="<?= e($u['id_user']) ?>">
            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
