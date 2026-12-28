<form method="get" class="card filter-bar no-print">
  <input type="hidden" name="page" value="laporan">
  <div>
    <label for="periode">Periode</label>
    <select class="input" id="periode" name="periode">
      <option value="0">Semua periode</option>
      <?php foreach ($periode as $p): ?>
        <option value="<?= e($p['id_periode']) ?>" <?= (int) $filter['periode'] === (int) $p['id_periode'] ? 'selected' : '' ?>><?= e($p['nama_periode']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label for="divisi">Divisi</label>
    <select class="input" id="divisi" name="divisi">
      <option value="0">Semua divisi</option>
      <?php foreach ($divisi as $d): ?>
        <option value="<?= e($d['id_divisi']) ?>" <?= (int) $filter['divisi'] === (int) $d['id_divisi'] ? 'selected' : '' ?>><?= e($d['nama_divisi']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label for="kategori">Kategori</label>
    <select class="input" id="kategori" name="kategori">
      <option value="">Semua kategori</option>
      <?php foreach (PenilaianModel::TINGKAT as $t): ?>
        <option value="<?= e($t) ?>" <?= $filter['kategori'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label for="q">NIK / Nama</label>
    <input class="input" id="q" name="q" value="<?= e($filter['q']) ?>" placeholder="Cari karyawan">
  </div>
  <div class="filter-actions">
    <button class="btn btn-primary" type="submit">Terapkan</button>
    <button class="btn" type="button" data-print>Cetak Laporan</button>
  </div>
</form>

<div class="card p0">
  <div class="card-head">
    <h3>Laporan Hasil Penilaian</h3>
    <span class="muted"><?= e(count($baris)) ?> data<?= $rata !== null ? ' | rata-rata ' . e(angka($rata)) : '' ?></span>
  </div>
  <table class="table">
    <thead><tr><th>NIK</th><th>Karyawan</th><th>Divisi</th><th>Periode</th><th>Penilai</th><th class="num">Nilai</th><th>Kategori</th><th class="no-print"></th></tr></thead>
    <tbody>
    <?php foreach ($baris as $r): ?>
      <tr>
        <td><?= e($r['nik']) ?></td>
        <td><?= e($r['nama']) ?><br><small class="muted"><?= e($r['jabatan']) ?></small></td>
        <td><?= e($r['nama_divisi']) ?></td>
        <td><?= e($r['nama_periode']) ?></td>
        <td><?= e($r['nama_penilai']) ?></td>
        <td class="num"><?= e(angka($r['total_nilai'])) ?></td>
        <td><?= badge_kategori($r['kategori_kinerja']) ?></td>
        <td class="actions no-print">
          <a class="btn btn-sm" href="<?= e(url('penilaian', 'hasil', ['id' => $r['id_penilaian']])) ?>">Detail</a>
          <a class="btn btn-sm" href="<?= e(url('laporan', 'riwayat', ['id' => $r['id_karyawan']])) ?>">Riwayat</a>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$baris): ?><tr><td colspan="8" class="muted center">Tidak ada data untuk filter ini.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
