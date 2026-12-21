<?php
class LaporanController
{
    public function index(): void
    {
        $aktif = PeriodeModel::aktif();
        $filter = [
            'periode' => isset($_GET['periode']) ? (int) $_GET['periode'] : (int) ($aktif['id_periode'] ?? 0),
            'divisi' => (int) ($_GET['divisi'] ?? 0),
            'kategori' => in_array($_GET['kategori'] ?? '', PenilaianModel::TINGKAT, true) ? $_GET['kategori'] : '',
            'q' => trim($_GET['q'] ?? ''),
        ];
        $baris = PenilaianModel::laporan($filter, Auth::is('penilai') ? Auth::id() : 0);
        $rata = $baris ? array_sum(array_column($baris, 'total_nilai')) / count($baris) : null;
        View::render('laporan/index', [
            'baris' => $baris,
            'rata' => $rata,
            'filter' => $filter,
            'periode' => PeriodeModel::semua(),
            'divisi' => DivisiModel::semua(),
            'judul' => 'Laporan Penilaian',
        ]);
    }

    public function riwayat(): void
    {
        $karyawan = KaryawanModel::cari((int) ($_GET['id'] ?? 0));
        if (!$karyawan) {
            redirect(url('laporan'));
        }
        View::render('laporan/riwayat', [
            'k' => $karyawan,
            'riwayat' => PenilaianModel::riwayat((int) $karyawan['id_karyawan'], Auth::is('penilai') ? Auth::id() : 0),
            'judul' => 'Riwayat Penilaian',
        ]);
    }
}
