<?php
class PenggunaController
{
    public function index(): void
    {
        View::render('pengguna/index', ['daftar' => UserModel::semua(), 'judul' => 'Pengguna & Hak Akses']);
    }

    public function form(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = $id ? UserModel::cari($id) : null;
        if ($id && !$user) {
            redirect(url('pengguna'));
        }
        View::render('pengguna/form', [
            'user' => $user,
            'roles' => RoleModel::semua(),
            'judul' => $user ? 'Ubah Pengguna' : 'Tambah Pengguna',
        ]);
    }

    public function simpan(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $errors = UserModel::simpan($_POST, $id ?: null);
        if ($errors) {
            foreach ($errors as $e) {
                Flash::set('error', $e);
            }
            $old = $_POST;
            unset($old['password']);
            Flash::keepOld($old);
            redirect(url('pengguna', 'form', $id ? ['id' => $id] : []));
        }
        Flash::clearOld();
        Flash::set('success', 'Data pengguna berhasil disimpan.');
        redirect(url('pengguna'));
    }

    public function hapus(): void
    {
        $pesan = UserModel::hapus((int) ($_POST['id'] ?? 0));
        $pesan ? Flash::set('error', $pesan) : Flash::set('success', 'Pengguna berhasil dihapus.');
        redirect(url('pengguna'));
    }
}
