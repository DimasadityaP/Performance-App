<?php
class PeriodeController
{
    public function index(): void
    {
        View::render('periode/index', ['daftar' => PeriodeModel::semua(), 'judul' => 'Periode Penilaian']);
    }

    public function tambah(): void
    {
        $pesan = PeriodeModel::tambah($_POST['nama_periode'] ?? '');
        $pesan ? Flash::set('error', $pesan) : Flash::set('success', 'Periode berhasil ditambahkan.');
        redirect(url('periode'));
    }

    public function aktifkan(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if (PeriodeModel::cari($id)) {
            PeriodeModel::aktifkan($id);
            Flash::set('success', 'Periode aktif berhasil diubah.');
        }
        redirect(url('periode'));
    }

    public function hapus(): void
    {
        $pesan = PeriodeModel::hapus((int) ($_POST['id'] ?? 0));
        $pesan ? Flash::set('error', $pesan) : Flash::set('success', 'Periode berhasil dihapus.');
        redirect(url('periode'));
    }
}
