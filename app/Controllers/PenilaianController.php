<?php
class PenilaianController
{
    public function index(): void
    {
        $aktif = PeriodeModel::aktif();
        $penilai = Auth::is('penilai') ? Auth::id() : 0;
        View::render('penilaian/index', [
            'karyawan' => KaryawanModel::daftar(),
            'periode' => PeriodeModel::semua(),
            'aktif' => $aktif,
            'terakhir' => array_slice(PenilaianModel::laporan([], $penilai), 0, 8),
            'judul' => 'Penilaian Kinerja',
        ]);
    }

    public function form(): void
    {
        $idK = (int) ($_GET['karyawan'] ?? 0);
        $idP = (int) ($_GET['periode'] ?? 0);
        $karyawan = KaryawanModel::cari($idK);
        $periode = PeriodeModel::cari($idP);
        if (!$karyawan || !$periode) {
            Flash::set('error', 'Pilih karyawan dan periode terlebih dahulu.');
            redirect(url('penilaian'));
        }
        $ada = PenilaianModel::sudahDinilai($idK, $idP);
        if ($ada) {
            Flash::set('error', $karyawan['nama'] . ' sudah dinilai pada periode ' . $periode['nama_periode'] . '. Penilaian ganda tidak diizinkan.');
            redirect(url('penilaian', 'hasil', ['id' => $ada['id_penilaian']]));
        }
        $template = TemplateModel::untukKaryawan($karyawan);
        if (!$template) {
            Flash::set('error', 'Belum ada Template KPI aktif untuk divisi/jabatan karyawan ini maupun template Semua Karyawan.');
            redirect(url('penilaian'));
        }
        View::render('penilaian/form', [
            'karyawan' => $karyawan,
            'periode' => $periode,
            'template' => $template,
            'jawaban' => $_SESSION['old']['jawaban'] ?? [],
            'self' => $_SESSION['old']['self'] ?? '',
            'judul' => 'Penilaian Kinerja',
        ]);
        Flash::clearOld();
    }

    public function simpan(): void
    {
        $idK = (int) ($_POST['id_karyawan'] ?? 0);
        $idP = (int) ($_POST['id_periode'] ?? 0);
        $karyawan = KaryawanModel::cari($idK);
        $periode = PeriodeModel::cari($idP);
        $balik = url('penilaian', 'form', ['karyawan' => $idK, 'periode' => $idP]);
        if (!$karyawan || !$periode) {
            Flash::set('error', 'Karyawan atau periode tidak valid.');
            redirect(url('penilaian'));
        }
        if (PenilaianModel::sudahDinilai($idK, $idP)) {
            Flash::set('error', 'Karyawan ini sudah dinilai pada periode yang sama.');
            redirect(url('penilaian'));
        }
        $template = TemplateModel::untukKaryawan($karyawan);
        if (!$template) {
            Flash::set('error', 'Template KPI tidak tersedia.');
            redirect(url('penilaian'));
        }
        $jawaban = is_array($_POST['jawaban'] ?? null) ? $_POST['jawaban'] : [];
        $self = $_POST['self'] ?? '';
        Flash::keepOld(['jawaban' => $jawaban, 'self' => $self]);

        if (!in_array($self, PenilaianModel::TINGKAT, true)) {
            Flash::set('error', 'Self-Assessment wajib dipilih.');
            redirect($balik);
        }
        $hitung = PenilaianModel::hitung($template, $jawaban);
        if ($hitung['belum'] > 0) {
            Flash::set('error', 'Masih ada ' . $hitung['belum'] . ' pertanyaan yang belum dijawab. Lengkapi semua jawaban sebelum mengirim penilaian.');
            redirect($balik);
        }
        $id = PenilaianModel::simpan($idK, $idP, $template, Auth::id(), $self, $hitung);
        Flash::clearOld();
        Flash::set('success', 'Penilaian berhasil disimpan.');
        redirect(url('penilaian', 'hasil', ['id' => $id]));
    }

    public function hasil(): void
    {
        $hasil = PenilaianModel::hasil((int) ($_GET['id'] ?? 0));
        if (!$hasil || (Auth::is('penilai') && (int) $hasil['id_penilai'] !== Auth::id())) {
            http_response_code(404);
            View::render('errors/error', ['judul' => 'Data tidak ditemukan', 'pesan' => 'Hasil penilaian tidak tersedia atau bukan milik Anda.']);
            return;
        }
        View::render('penilaian/hasil', [
            'h' => $hasil,
            'rekap' => PenilaianModel::rekapKategori($hasil['detail']),
            'judul' => 'Hasil Penilaian',
        ]);
    }
}
