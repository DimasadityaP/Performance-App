<?php
class UserModel
{
    public static function semua(): array
    {
        return Database::all('SELECT u.*, r.nama_role FROM user u JOIN role r ON r.id_role = u.id_role ORDER BY u.username');
    }

    public static function cari(int $id): ?array
    {
        return Database::one('SELECT * FROM user WHERE id_user = ?', [$id]);
    }

    public static function simpan(array $in, ?int $id): array
    {
        $username = trim($in['username'] ?? '');
        $nama = trim($in['nama_lengkap'] ?? '');
        $nik = trim($in['nik'] ?? '');
        $password = (string) ($in['password'] ?? '');
        $role = (int) ($in['id_role'] ?? 0);
        $errors = [];

        if ($username === '' || $nama === '' || $role === 0) {
            $errors[] = 'Username, nama lengkap, dan role wajib diisi.';
        }
        if ($id === null && strlen($password) < 6) {
            $errors[] = 'Password baru minimal 6 karakter.';
        }
        if ($id !== null && $password !== '' && strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter.';
        }
        if (!Database::one('SELECT id_role FROM role WHERE id_role = ?', [$role])) {
            $errors[] = 'Role tidak valid.';
        }
        $dup = Database::value('SELECT COUNT(*) FROM user WHERE username = ? AND id_user <> ?', [$username, $id ?? 0]);
        if ($dup > 0) {
            $errors[] = 'Username sudah terdaftar.';
        }
        if ($nik !== '' && Database::value('SELECT COUNT(*) FROM user WHERE nik = ? AND id_user <> ?', [$nik, $id ?? 0]) > 0) {
            $errors[] = 'NIK sudah dipakai pengguna lain.';
        }
        if ($errors) {
            return $errors;
        }

        $nikValue = $nik === '' ? null : $nik;
        if ($id === null) {
            Database::insert(
                'INSERT INTO user (username, nik, nama_lengkap, password, id_role) VALUES (?, ?, ?, ?, ?)',
                [$username, $nikValue, $nama, password_hash($password, PASSWORD_BCRYPT), $role]
            );
        } else {
            Database::run(
                'UPDATE user SET username = ?, nik = ?, nama_lengkap = ?, id_role = ? WHERE id_user = ?',
                [$username, $nikValue, $nama, $role, $id]
            );
            if ($password !== '') {
                Database::run('UPDATE user SET password = ? WHERE id_user = ?', [password_hash($password, PASSWORD_BCRYPT), $id]);
            }
        }
        return [];
    }

    public static function hapus(int $id): ?string
    {
        if ($id === Auth::id()) {
            return 'Akun yang sedang dipakai tidak dapat dihapus.';
        }
        if (Database::value('SELECT COUNT(*) FROM penilaian WHERE id_penilai = ?', [$id]) > 0) {
            return 'Pengguna sudah pernah melakukan penilaian, sehingga tidak dapat dihapus.';
        }
        Database::run('DELETE FROM user WHERE id_user = ?', [$id]);
        return null;
    }
}
