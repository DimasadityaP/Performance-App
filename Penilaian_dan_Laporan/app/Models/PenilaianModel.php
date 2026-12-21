<?php
class PenilaianModel
{
    public const TINGKAT = ['Sangat Baik', 'Baik', 'Cukup', 'Kurang'];

    public static function kategori(float $nilai): string
    {
        if ($nilai >= 90) {
            return 'Sangat Baik';
        }
        if ($nilai >= 75) {
            return 'Baik';
        }
        if ($nilai >= 60) {
            return 'Cukup';
        }
        return 'Kurang';
    }

    public static function sudahDinilai(int $karyawan, int $periode): ?array
    {
        return Database::one('SELECT * FROM penilaian WHERE id_karyawan = ? AND id_periode = ?', [$karyawan, $periode]);
    }

    public static function pertanyaanAktif(array $template): array
    {
        $hasil = [];
        foreach ($template['kategori'] as $k) {
            foreach ($k['pertanyaan'] as $p) {
                if ((int) $p['aktif'] === 1) {
                    $p['nama_kategori'] = $k['nama_kategori'];
                    $hasil[] = $p;
                }
            }
        }
        return $hasil;
    }

    public static function hitung(array $template, array $jawaban): array
    {
        $baris = [];
        $belum = 0;
        $total = 0.0;
        foreach (self::pertanyaanAktif($template) as $p) {
            $idP = (int) $p['id_pertanyaan'];
            $pilih = (int) ($jawaban[$idP] ?? 0);
            $opsi = null;
            foreach ($p['opsi'] as $o) {
                if ((int) $o['id_opsi'] === $pilih) {
                    $opsi = $o;
                }
            }
            if (!$opsi) {
                $belum++;
                continue;
            }
            $max = max(array_map(fn ($o) => (int) $o['score'], $p['opsi']));
            $total += (float) $p['bobot'] * (int) $opsi['score'] / $max;
            $baris[] = [
                'id_pertanyaan' => $idP,
                'nama_kategori' => $p['nama_kategori'],
                'deskripsi' => $p['deskripsi'],
                'bobot' => (float) $p['bobot'],
                'teks_jawaban' => $opsi['teks_jawaban'],
                'score' => (int) $opsi['score'],
                'max_score' => $max,
            ];
        }
        return ['baris' => $baris, 'belum' => $belum, 'total' => round($total, 2)];
    }

    public static function simpan(int $karyawan, int $periode, array $template, int $penilai, string $self, array $hitung): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $id = Database::insert(
                'INSERT INTO penilaian (id_karyawan, id_periode, id_template, id_penilai, tanggal_nilai, self_assessment, total_nilai, kategori_kinerja) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$karyawan, $periode, $template['id_template'], $penilai, date('Y-m-d'), $self, $hitung['total'], self::kategori($hitung['total'])]
            );
            foreach ($hitung['baris'] as $b) {
                Database::insert(
                    'INSERT INTO detail_penilaian (id_penilaian, id_pertanyaan, nama_kategori, deskripsi, bobot, teks_jawaban, score, max_score) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$id, $b['id_pertanyaan'], $b['nama_kategori'], $b['deskripsi'], $b['bobot'], $b['teks_jawaban'], $b['score'], $b['max_score']]
                );
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    public static function hasil(int $id): ?array
    {
        $p = Database::one(
            'SELECT n.*, k.nik, k.nama, k.jabatan, d.nama_divisi, pr.nama_periode, u.nama_lengkap AS nama_penilai
             FROM penilaian n
             JOIN karyawan k ON k.id_karyawan = n.id_karyawan
             JOIN divisi d ON d.id_divisi = k.id_divisi
             JOIN periode pr ON pr.id_periode = n.id_periode
             JOIN user u ON u.id_user = n.id_penilai
             WHERE n.id_penilaian = ?',
            [$id]
        );
        if (!$p) {
            return null;
        }
        $p['detail'] = Database::all('SELECT * FROM detail_penilaian WHERE id_penilaian = ? ORDER BY id_detail', [$id]);
        return $p;
    }

    public static function laporan(array $filter, int $penilai = 0): array
    {
        $sql = 'SELECT n.*, k.nik, k.nama, k.jabatan, d.nama_divisi, pr.nama_periode, u.nama_lengkap AS nama_penilai
                FROM penilaian n
                JOIN karyawan k ON k.id_karyawan = n.id_karyawan
                JOIN divisi d ON d.id_divisi = k.id_divisi
                JOIN periode pr ON pr.id_periode = n.id_periode
                JOIN user u ON u.id_user = n.id_penilai
                WHERE 1 = 1';
        $params = [];
        if (!empty($filter['periode'])) {
            $sql .= ' AND n.id_periode = ?';
            $params[] = (int) $filter['periode'];
        }
        if (!empty($filter['divisi'])) {
            $sql .= ' AND k.id_divisi = ?';
            $params[] = (int) $filter['divisi'];
        }
        if (!empty($filter['kategori'])) {
            $sql .= ' AND n.kategori_kinerja = ?';
            $params[] = $filter['kategori'];
        }
        if (!empty($filter['q'])) {
            $sql .= ' AND (k.nik LIKE ? OR k.nama LIKE ?)';
            $params[] = '%' . $filter['q'] . '%';
            $params[] = '%' . $filter['q'] . '%';
        }
        if ($penilai > 0) {
            $sql .= ' AND n.id_penilai = ?';
            $params[] = $penilai;
        }
        return Database::all($sql . ' ORDER BY pr.nama_periode DESC, n.total_nilai DESC', $params);
    }

    public static function riwayat(int $karyawan, int $penilai = 0): array
    {
        $sql = 'SELECT n.id_penilaian, n.total_nilai, n.kategori_kinerja, n.tanggal_nilai, pr.nama_periode
             FROM penilaian n JOIN periode pr ON pr.id_periode = n.id_periode
             WHERE n.id_karyawan = ?';
        $params = [$karyawan];
        if ($penilai > 0) {
            $sql .= ' AND n.id_penilai = ?';
            $params[] = $penilai;
        }
        return Database::all($sql . ' ORDER BY pr.nama_periode', $params);
    }

    public static function rekapKategori(array $detail): array
    {
        $rekap = [];
        foreach ($detail as $d) {
            $nama = $d['nama_kategori'];
            $rekap[$nama] ??= ['bobot' => 0.0, 'nilai' => 0.0];
            $rekap[$nama]['bobot'] += (float) $d['bobot'];
            $rekap[$nama]['nilai'] += (float) $d['bobot'] * (int) $d['score'] / (int) $d['max_score'];
        }
        return $rekap;
    }

    public static function statistik(int $periode): array
    {
        $totalKaryawan = (int) Database::value('SELECT COUNT(*) FROM karyawan');
        $sudah = (int) Database::value('SELECT COUNT(*) FROM penilaian WHERE id_periode = ?', [$periode]);
        $rata = Database::value('SELECT AVG(total_nilai) FROM penilaian WHERE id_periode = ?', [$periode]);
        $sebaran = [];
        foreach (self::TINGKAT as $t) {
            $sebaran[$t] = (int) Database::value('SELECT COUNT(*) FROM penilaian WHERE id_periode = ? AND kategori_kinerja = ?', [$periode, $t]);
        }
        return [
            'total_karyawan' => $totalKaryawan,
            'sudah' => $sudah,
            'belum' => max(0, $totalKaryawan - $sudah),
            'rata' => $rata === null ? null : round((float) $rata, 2),
            'sebaran' => $sebaran,
        ];
    }
}
