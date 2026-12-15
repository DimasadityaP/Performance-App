<?php
class KaryawanModel
{
    public static function daftar(string $q = ''): array
    {
        $sql = 'SELECT k.*, d.nama_divisi FROM karyawan k JOIN divisi d ON d.id_divisi = k.id_divisi';
        $params = [];
        if ($q !== '') {
            $sql .= ' WHERE k.nik LIKE ? OR k.nama LIKE ?';
            $params = ['%' . $q . '%', '%' . $q . '%'];
        }
        return Database::all($sql . ' ORDER BY k.nama', $params);
    }

    public static function cari(int $id): ?array
    {
        return Database::one('SELECT k.*, d.nama_divisi FROM karyawan k JOIN divisi d ON d.id_divisi = k.id_divisi WHERE k.id_karyawan = ?', [$id]);
    }

    public static function simpan(array $in, ?int $id): array
    {
        $nik = trim($in['nik'] ?? '');
        $nama = trim($in['nama'] ?? '');
        $jabatan = trim($in['jabatan'] ?? '');
        $divisi = (int) ($in['id_divisi'] ?? 0);
        $errors = [];

        if ($nik === '' || $nama === '' || $jabatan === '' || $divisi === 0) {
            $errors[] = 'Semua isian wajib diisi.';
        } elseif (!Database::one('SELECT id_divisi FROM divisi WHERE id_divisi = ?', [$divisi])) {
            $errors[] = 'Divisi tidak valid.';
        }
        if ($nik !== '' && Database::value('SELECT COUNT(*) FROM karyawan WHERE nik = ? AND id_karyawan <> ?', [$nik, $id ?? 0]) > 0) {
            $errors[] = 'NIK sudah terdaftar. NIK harus unik.';
        }
        if ($errors) {
            return $errors;
        }

        if ($id === null) {
            Database::insert('INSERT INTO karyawan (nik, nama, jabatan, id_divisi, status) VALUES (?, ?, ?, ?, ?)', [$nik, $nama, $jabatan, $divisi, 'Aktif']);
        } else {
            Database::run('UPDATE karyawan SET nik = ?, nama = ?, jabatan = ?, id_divisi = ? WHERE id_karyawan = ?', [$nik, $nama, $jabatan, $divisi, $id]);
        }
        return [];
    }

    public static function hapus(int $id): ?string
    {
        if (Database::value('SELECT COUNT(*) FROM penilaian WHERE id_karyawan = ?', [$id]) > 0) {
            return 'Karyawan sudah memiliki riwayat penilaian, sehingga tidak dapat dihapus.';
        }
        Database::run('DELETE FROM karyawan WHERE id_karyawan = ?', [$id]);
        return null;
    }
}
