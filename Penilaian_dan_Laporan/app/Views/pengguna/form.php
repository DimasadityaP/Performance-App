<?php $v = fn ($f, $d = '') => old($f, $user[$f] ?? $d); ?>
<div class="card form-card">
  <form method="post" action="<?= e(url('pengguna', 'simpan')) ?>" autocomplete="off">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= e($user['id_user'] ?? 0) ?>">
    <label for="username">Username</label>
    <input class="input" id="username" name="username" value="<?= e($v('username')) ?>" required>
    <label for="nama_lengkap">Nama Lengkap</label>
    <input class="input" id="nama_lengkap" name="nama_lengkap" value="<?= e($v('nama_lengkap')) ?>" required>
    <label for="nik">NIK (opsional, bisa dipakai untuk login)</label>
    <input class="input" id="nik" name="nik" value="<?= e($v('nik')) ?>">
    <label for="id_role">Role</label>
    <select class="input" id="id_role" name="id_role" required>
      <option value="">Pilih role</option>
      <?php foreach ($roles as $r): ?>
        <option value="<?= e($r['id_role']) ?>" <?= (string) $v('id_role') === (string) $r['id_role'] ? 'selected' : '' ?>><?= e($r['nama_role']) ?></option>
      <?php endforeach; ?>
    </select>
    <label for="password"><?= $user ? 'Password baru (kosongkan jika tidak diubah)' : 'Password' ?></label>
    <input class="input" type="password" id="password" name="password" <?= $user ? '' : 'required' ?>>
    <div class="form-actions">
      <a class="btn" href="<?= e(url('pengguna')) ?>">Batal</a>
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
<?php Flash::clearOld(); ?>
