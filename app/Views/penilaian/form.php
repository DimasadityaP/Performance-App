<?php
$aktif = PenilaianModel::pertanyaanAktif($template);
$totalSoal = count($aktif);
$no = 0;
$terjawab = 0;
foreach ($aktif as $p) {
    if (!empty($jawaban[$p['id_pertanyaan']])) {
        $terjawab++;
    }
}
$persen = $totalSoal ? round($terjawab / $totalSoal * 100) : 0;
?>
<form method="post" action="<?= e(url('penilaian', 'simpan')) ?>" id="form-penilaian" data-total="<?= e($totalSoal) ?>">
  <?= Csrf::field() ?>
  <input type="hidden" name="id_karyawan" value="<?= e($karyawan['id_karyawan']) ?>">
  <input type="hidden" name="id_periode" value="<?= e($periode['id_periode']) ?>">

  <div class="card">
    <h3>Data Karyawan yang Dinilai</h3>
    <div class="info-grid">
      <div><span class="muted">Nama</span><input class="input" value="<?= e($karyawan['nama']) ?>" readonly></div>
      <div><span class="muted">Jabatan</span><input class="input" value="<?= e($karyawan['jabatan']) ?>" readonly></div>
      <div><span class="muted">Divisi</span><input class="input" value="<?= e($karyawan['nama_divisi']) ?>" readonly></div>
      <div><span class="muted">Periode</span><input class="input" value="<?= e($periode['nama_periode']) ?>" readonly></div>
    </div>
  </div>

  <div class="card">
    <h3>Self-Assessment</h3>
    <p class="muted">Pilih tingkat kinerja karyawan secara umum pada periode ini.</p>
    <div class="chips">
      <?php foreach (PenilaianModel::TINGKAT as $t): ?>
        <label class="chip"><input type="radio" name="self" value="<?= e($t) ?>" <?= $self === $t ? 'checked' : '' ?> required><span><?= e($t) ?></span></label>
      <?php endforeach; ?>
    </div>
  </div>

  <?php foreach ($template['kategori'] as $kat): ?>
    <?php $soalKat = array_filter($kat['pertanyaan'], fn ($p) => (int) $p['aktif'] === 1); ?>
    <?php if (!$soalKat) { continue; } ?>
    <section class="kategori">
      <h2><?= e($kat['nama_kategori']) ?></h2>
      <?php foreach ($soalKat as $p): ?>
        <?php $no++; $pilih = (int) ($jawaban[$p['id_pertanyaan']] ?? 0); ?>
        <div class="card soal" data-soal>
          <div class="soal-head">
            <span class="soal-no"><?= e($no) ?></span>
            <p><?= e($p['deskripsi']) ?></p>
            <span class="badge badge-green status-jawab" <?= $pilih ? '' : 'hidden' ?>>Sudah dijawab</span>
          </div>
          <div class="opsi-grid">
            <?php foreach ($p['opsi'] as $o): ?>
              <label class="opsi">
                <input type="radio" name="jawaban[<?= e($p['id_pertanyaan']) ?>]" value="<?= e($o['id_opsi']) ?>" <?= $pilih === (int) $o['id_opsi'] ? 'checked' : '' ?>>
                <span class="opsi-card"><span class="opsi-score"><?= e($o['score']) ?></span><span class="opsi-teks"><?= e($o['teks_jawaban']) ?></span></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </section>
  <?php endforeach; ?>

  <div class="submit-bar">
    <div class="progress-wrap">
      <div class="progress-text"><span>Kemajuan Assessment</span><strong id="progress-text"><?= e($persen) ?>%</strong></div>
      <div class="progress"><div class="progress-bar" id="progress-bar" style="width: <?= e($persen) ?>%"></div></div>
    </div>
    <a class="btn" href="<?= e(url('penilaian')) ?>">Batal</a>
    <button class="btn btn-primary" type="submit">Kirim Penilaian</button>
  </div>
</form>
