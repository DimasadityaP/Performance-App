<div class="card form-card wide">
  <h3>Mulai Penilaian Baru</h3>
  <form method="get" action="<?= e(url('penilaian', 'form')) ?>" class="grid-form">
    <input type="hidden" name="page" value="penilaian">
    <input type="hidden" name="action" value="form">
    <div>
      <label for="karyawan">Karyawan yang dinilai</label>
      <select class="input" id="karyawan" name="karyawan" required>
        <option value="">Pilih karyawan</option>
        <?php foreach ($karyawan as $k): ?>
          <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['nik'] . ' - ' . $k['nama'] . ' (' . $k['nama_divisi'] . ')') ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label for="periode">Periode penilaian</label>
      <select class="input" id="periode" name="periode" required>
        <?php foreach ($periode as $p): ?>
          <option value="<?= e($p['id_periode']) ?>" <?= $aktif && (int) $aktif['id_periode'] === (int) $p['id_periode'] ? 'selected' : '' ?>><?= e($p['nama_periode']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Lanjut ke Form Penilaian</button></div>
  </form>
</div>
<div class="card p0">
  <div class="card-head"><h3>Penilaian Terakhir</h3></div>
  <table class="table">
    <thead><tr><th>Karyawan</th><th>Periode</th><th class="num">Nilai</th><th>Kategori</th><th>Tanggal</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($terakhir as $r): ?>
      <tr>
        <td><?= e($r['nama']) ?></td>
        <td><?= e($r['nama_periode']) ?></td>
        <td class="num"><?= e(angka($r['total_nilai'])) ?></td>
        <td><?= badge_kategori($r['kategori_kinerja']) ?></td>
        <td><?= e(tanggal($r['tanggal_nilai'])) ?></td>
        <td class="actions"><a class="btn btn-sm" href="<?= e(url('penilaian', 'hasil', ['id' => $r['id_penilaian']])) ?>">Lihat</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$terakhir): ?><tr><td colspan="6" class="muted center">Belum ada penilaian.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
