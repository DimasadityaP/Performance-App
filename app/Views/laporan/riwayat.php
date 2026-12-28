<div class="card">
  <h2><?= e($k['nama']) ?></h2>
  <p class="muted"><?= e($k['nik']) ?> | <?= e($k['jabatan']) ?> | <?= e($k['nama_divisi']) ?></p>
</div>
<div class="card">
  <h3>Perkembangan Nilai per Periode</h3>
  <?php if (!$riwayat): ?>
    <p class="muted">Belum ada riwayat penilaian.</p>
  <?php endif; ?>
  <?php foreach ($riwayat as $r): ?>
    <div class="bar-row">
      <span class="bar-label"><?= e($r['nama_periode']) ?></span>
      <div class="bar-track"><div class="bar-fill" style="width: <?= e(round($r['total_nilai'])) ?>%"></div></div>
      <span class="bar-num"><?= e(angka($r['total_nilai'])) ?></span>
      <?= badge_kategori($r['kategori_kinerja']) ?>
      <a class="btn btn-sm no-print" href="<?= e(url('penilaian', 'hasil', ['id' => $r['id_penilaian']])) ?>">Detail</a>
    </div>
  <?php endforeach; ?>
</div>
<div class="form-actions no-print">
  <a class="btn" href="<?= e(url('laporan')) ?>">Kembali</a>
  <button class="btn btn-primary" type="button" data-print>Cetak</button>
</div>
