<div class="hasil-head card">
  <div>
    <h2><?= e($h['nama']) ?></h2>
    <p class="muted"><?= e($h['nik']) ?> | <?= e($h['jabatan']) ?> | <?= e($h['nama_divisi']) ?></p>
    <p class="muted">Periode <?= e($h['nama_periode']) ?> | Dinilai oleh <?= e($h['nama_penilai']) ?> pada <?= e(tanggal($h['tanggal_nilai'])) ?></p>
    <?php if ($h['self_assessment']): ?><p class="muted">Self-Assessment: <strong><?= e($h['self_assessment']) ?></strong></p><?php endif; ?>
  </div>
  <div class="skor-box">
    <span class="skor"><?= e(angka($h['total_nilai'])) ?></span>
    <span class="muted">Nilai akhir (0 - 100)</span>
    <?= badge_kategori($h['kategori_kinerja']) ?>
  </div>
</div>

<div class="card">
  <h3>Rekap per Kategori Kompetensi</h3>
  <?php foreach ($rekap as $nama => $r): ?>
    <?php $persen = $r['bobot'] > 0 ? round($r['nilai'] / $r['bobot'] * 100) : 0; ?>
    <div class="bar-row">
      <span class="bar-label wide"><?= e($nama) ?></span>
      <div class="bar-track"><div class="bar-fill" style="width: <?= e($persen) ?>%"></div></div>
      <span class="bar-num"><?= e(angka($r['nilai'])) ?> / <?= e(angka($r['bobot'])) ?></span>
    </div>
  <?php endforeach; ?>
</div>

<div class="card p0">
  <div class="card-head"><h3>Rincian Jawaban</h3></div>
  <table class="table">
    <thead><tr><th>Kategori</th><th>Pertanyaan</th><th>Jawaban</th><th class="num">Score</th><th class="num">Bobot</th><th class="num">Kontribusi</th></tr></thead>
    <tbody>
    <?php foreach ($h['detail'] as $d): ?>
      <tr>
        <td><?= e($d['nama_kategori']) ?></td>
        <td><?= e($d['deskripsi']) ?></td>
        <td><?= e($d['teks_jawaban']) ?></td>
        <td class="num"><?= e($d['score']) ?> / <?= e($d['max_score']) ?></td>
        <td class="num"><?= e(angka($d['bobot'])) ?>%</td>
        <td class="num"><?= e(angka($d['bobot'] * $d['score'] / $d['max_score'])) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="5" class="num">Nilai Akhir</th><th class="num"><?= e(angka($h['total_nilai'])) ?></th></tr></tfoot>
  </table>
</div>
<div class="form-actions no-print">
  <a class="btn" href="<?= e(url('laporan')) ?>">Ke Laporan</a>
  <a class="btn" href="<?= e(url('laporan', 'riwayat', ['id' => $h['id_karyawan']])) ?>">Riwayat Karyawan</a>
  <button class="btn btn-primary" type="button" data-print>Cetak</button>
</div>
