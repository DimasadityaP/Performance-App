<?php if (!$periode): ?>
  <div class="card empty"><h2>Belum ada periode penilaian</h2><p>Admin perlu menambahkan periode terlebih dahulu.</p></div>
<?php else: ?>
  <p class="muted mb">Ringkasan periode <strong><?= e($periode['nama_periode']) ?></strong></p>
  <div class="stats">
    <div class="stat"><span class="stat-label">Jumlah Karyawan</span><span class="stat-value"><?= e($stat['total_karyawan']) ?></span></div>
    <div class="stat"><span class="stat-label">Sudah Dinilai</span><span class="stat-value text-green"><?= e($stat['sudah']) ?></span></div>
    <div class="stat"><span class="stat-label">Belum Dinilai</span><span class="stat-value text-amber"><?= e($stat['belum']) ?></span></div>
    <div class="stat"><span class="stat-label">Rata-rata Nilai</span><span class="stat-value"><?= $stat['rata'] === null ? '-' : e(angka($stat['rata'])) ?></span></div>
  </div>

  <div class="grid-2">
    <div class="card">
      <h3>Sebaran Kategori Kinerja</h3>
      <?php $maks = max(1, max($stat['sebaran'])); ?>
      <?php foreach ($stat['sebaran'] as $nama => $jumlah): ?>
        <div class="bar-row">
          <span class="bar-label"><?= e($nama) ?></span>
          <div class="bar-track"><div class="bar-fill" style="width: <?= e(round($jumlah / $maks * 100)) ?>%"></div></div>
          <span class="bar-num"><?= e($jumlah) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="card">
      <h3>Penilaian Terbaru</h3>
      <?php if (!$terbaru): ?>
        <p class="muted">Belum ada penilaian pada periode ini.</p>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>Karyawan</th><th class="num">Nilai</th><th>Kategori</th></tr></thead>
          <tbody>
          <?php foreach ($terbaru as $r): ?>
            <tr>
              <td><a href="<?= e(url('penilaian', 'hasil', ['id' => $r['id_penilaian']])) ?>"><?= e($r['nama']) ?></a><br><small class="muted"><?= e($r['nama_divisi']) ?></small></td>
              <td class="num"><?= e(angka($r['total_nilai'])) ?></td>
              <td><?= badge_kategori($r['kategori_kinerja']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
