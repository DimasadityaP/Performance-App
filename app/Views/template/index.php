<div class="toolbar">
  <form method="get" class="search">
    <input type="hidden" name="page" value="template">
    <select class="input" name="divisi" onchange="this.form.submit()">
      <option value="0">Semua divisi</option>
      <?php foreach ($divisi as $d): ?>
        <option value="<?= e($d['id_divisi']) ?>" <?= $filter === (int) $d['id_divisi'] ? 'selected' : '' ?>><?= e($d['nama_divisi']) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
  <a class="btn btn-primary" href="<?= e(url('template', 'form')) ?>">+ Buat Template Baru</a>
</div>
<div class="card p0">
  <table class="table">
    <thead><tr><th>Divisi / Jabatan Target</th><th class="num">Kategori Kompetensi</th><th class="num">Jumlah Pertanyaan</th><th>Status</th><th class="actions">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($daftar as $t): ?>
      <tr>
        <td><?= e(TemplateModel::target($t)) ?></td>
        <td class="num"><?= e($t['jumlah_kategori']) ?></td>
        <td class="num"><?= e($t['jumlah_pertanyaan']) ?></td>
        <td><?= $t['status'] === 'Aktif' ? '<span class="badge badge-green">Aktif</span>' : '<span class="badge badge-gray">Nonaktif</span>' ?></td>
        <td class="actions"><a class="btn btn-sm" href="<?= e(url('template', 'form', ['id' => $t['id_template']])) ?>">Ubah</a></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$daftar): ?><tr><td colspan="5" class="muted center">Belum ada template.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
