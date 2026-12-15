<?php
class PeriodeModel
{
    public static function semua(): array
    {
        return Database::all('SELECT p.*, (SELECT COUNT(*) FROM penilaian n WHERE n.id_periode = p.id_periode) AS jumlah_nilai FROM periode p ORDER BY p.nama_periode DESC');
    }

    public static function aktif(): ?array
    {
        $row = Database::one('SELECT * FROM periode WHERE aktif = 1 ORDER BY id_periode DESC LIMIT 1');
        return $row ?: Database::one('SELECT * FROM periode ORDER BY id_periode DESC LIMIT 1');
    }

    public static function cari(int $id): ?array
    {
        return Database::one('SELECT * FROM periode WHERE id_periode = ?', [$id]);
    }

    public static function tambah(string $nama): ?string
    {
        $nama = trim($nama);
        if ($nama === '') {
            return 'Nama periode wajib diisi.';
        }
        if (Database::value('SELECT COUNT(*) FROM periode WHERE nama_periode = ?', [$nama]) > 0) {
            return 'Periode dengan nama itu sudah ada.';
        }
        Database::insert('INSERT INTO periode (nama_periode, aktif) VALUES (?, 0)', [$nama]);
        return null;
    }

    public static function aktifkan(int $id): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        Database::run('UPDATE periode SET aktif = 0');
        Database::run('UPDATE periode SET aktif = 1 WHERE id_periode = ?', [$id]);
        $pdo->commit();
    }

    public static function hapus(int $id): ?string
    {
        if (Database::value('SELECT COUNT(*) FROM penilaian WHERE id_periode = ?', [$id]) > 0) {
            return 'Periode sudah dipakai pada penilaian, sehingga tidak dapat dihapus.';
        }
        Database::run('DELETE FROM periode WHERE id_periode = ?', [$id]);
        return null;
    }
}
