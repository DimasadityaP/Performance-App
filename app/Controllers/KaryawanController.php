<?php
class KaryawanController
{
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        View::render('karyawan/index', ['daftar' => KaryawanModel::daftar($q), 'q' => $q, 'judul' => 'Data Karyawan']);
    }

    public function form(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $karyawan = $id ? KaryawanModel::cari($id) : null;
        if ($id && !$karyawan) {
            redirect(url('karyawan'));
        }
        View::render('karyawan/form', [
            'karyawan' => $karyawan,
            'divisi' => DivisiModel::semua(),
            'judul' => $karyawan ? 'Ubah Data Karyawan' : 'Tambah Karyawan',
        ]);
    }

    public function simpan(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $errors = KaryawanModel::simpan($_POST, $id ?: null);
        if ($errors) {
            foreach ($errors as $e) {
                Flash::set('error', $e);
            }
            Flash::keepOld($_POST);
            redirect(url('karyawan', 'form', $id ? ['id' => $id] : []));
        }
        Flash::clearOld();
        Flash::set('success', 'Data karyawan berhasil disimpan.');
        redirect(url('karyawan'));
    }

    public function hapus(): void
    {
        $pesan = KaryawanModel::hapus((int) ($_POST['id'] ?? 0));
        $pesan ? Flash::set('error', $pesan) : Flash::set('success', 'Data karyawan berhasil dihapus.');
        redirect(url('karyawan'));
    }
}
