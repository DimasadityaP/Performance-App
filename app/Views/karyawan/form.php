<?php $v = fn ($f, $d = '') => old($f, $karyawan[$f] ?? $d); ?>
<div class="card form-card">
  <form method="post" action="<?= e(url('karyawan', 'simpan')) ?>">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= e($karyawan['id_karyawan'] ?? 0) ?>">
    <label for="nik">NIK</label>
    <input class="input" id="nik" name="nik" value="<?= e($v('nik')) ?>" required>
    <label for="nama">Nama Lengkap</label>
    <input class="input" id="nama" name="nama" value="<?= e($v('nama')) ?>" required>
    <label for="id_divisi">Departemen / Divisi</label>
    <select class="input" id="id_divisi" name="id_divisi" required>
      <option value="">Pilih divisi</option>
      <?php foreach ($divisi as $d): ?>
        <option value="<?= e($d['id_divisi']) ?>" <?= (string) $v('id_divisi') === (string) $d['id_divisi'] ? 'selected' : '' ?>><?= e($d['nama_divisi']) ?></option>
      <?php endforeach; ?>
    </select>
    <label for="jabatan">Jabatan</label>
    <input class="input" id="jabatan" name="jabatan" value="<?= e($v('jabatan')) ?>" required>
    <div class="form-actions">
      <a class="btn" href="<?= e(url('karyawan')) ?>">Batal</a>
      <button class="btn btn-primary" type="submit">Simpan Data</button>
    </div>
  </form>
</div>
<?php Flash::clearOld(); ?>
