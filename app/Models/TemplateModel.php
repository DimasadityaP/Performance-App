<?php
class TemplateModel
{
    public static function daftar(int $divisi = 0): array
    {
        $sql = 'SELECT t.*, d.nama_divisi,
                (SELECT COUNT(*) FROM kategori_kompetensi k WHERE k.id_template = t.id_template) AS jumlah_kategori,
                (SELECT COUNT(*) FROM pertanyaan p JOIN kategori_kompetensi k ON k.id_kategori = p.id_kategori WHERE k.id_template = t.id_template AND p.aktif = 1) AS jumlah_pertanyaan
                FROM template_kpi t LEFT JOIN divisi d ON d.id_divisi = t.id_divisi';
        $params = [];
        if ($divisi > 0) {
            $sql .= ' WHERE t.id_divisi = ?';
            $params[] = $divisi;
        }
        return Database::all($sql . ' ORDER BY (t.id_divisi IS NULL) DESC, d.nama_divisi, t.jabatan', $params);
    }

    public static function target(array $t): string
    {
        $nama = $t['nama_divisi'] ?? null;
        if (!$nama) {
            return 'Semua Karyawan (General)';
        }
        return $t['jabatan'] ? $nama . ' - ' . $t['jabatan'] : $nama;
    }

    public static function lengkap(int $id): ?array
    {
        $t = Database::one('SELECT t.*, d.nama_divisi FROM template_kpi t LEFT JOIN divisi d ON d.id_divisi = t.id_divisi WHERE t.id_template = ?', [$id]);
        if (!$t) {
            return null;
        }
        $t['kategori'] = [];
        foreach (Database::all('SELECT * FROM kategori_kompetensi WHERE id_template = ? ORDER BY urutan, id_kategori', [$id]) as $k) {
            $k['pertanyaan'] = [];
            foreach (Database::all('SELECT * FROM pertanyaan WHERE id_kategori = ? ORDER BY urutan, id_pertanyaan', [$k['id_kategori']]) as $p) {
                $p['opsi'] = Database::all('SELECT id_opsi, teks_jawaban, score FROM opsi_jawaban WHERE id_pertanyaan = ? ORDER BY score, id_opsi', [$p['id_pertanyaan']]);
                $k['pertanyaan'][] = $p;
            }
            $t['kategori'][] = $k;
        }
        return $t;
    }

    public static function untukEditor(?array $t): array
    {
        if (!$t) {
            return ['id' => 0, 'id_divisi' => '', 'jabatan' => '', 'status' => 'Aktif', 'kategori' => []];
        }
        $kategori = [];
        foreach ($t['kategori'] as $k) {
            $pertanyaan = [];
            foreach ($k['pertanyaan'] as $p) {
                $opsi = [];
                foreach ($p['opsi'] as $o) {
                    $opsi[] = ['teks' => $o['teks_jawaban'], 'score' => (int) $o['score']];
                }
                $pertanyaan[] = [
                    'id' => (int) $p['id_pertanyaan'],
                    'deskripsi' => $p['deskripsi'],
                    'bobot' => (float) $p['bobot'],
                    'aktif' => (int) $p['aktif'] === 1,
                    'opsi' => $opsi,
                ];
            }
            $kategori[] = ['id' => (int) $k['id_kategori'], 'nama' => $k['nama_kategori'], 'pertanyaan' => $pertanyaan];
        }
        return [
            'id' => (int) $t['id_template'],
            'id_divisi' => $t['id_divisi'] === null ? '' : (int) $t['id_divisi'],
            'jabatan' => (string) ($t['jabatan'] ?? ''),
            'status' => $t['status'],
            'kategori' => $kategori,
        ];
    }

    public static function totalBobotAktif(array $data): float
    {
        $total = 0.0;
        foreach ($data['kategori'] ?? [] as $k) {
            foreach ($k['pertanyaan'] ?? [] as $p) {
                if (!empty($p['aktif'])) {
                    $total += (float) $p['bobot'];
                }
            }
        }
        return round($total, 2);
    }

    public static function validasi(array $data, int $id): array
    {
        $errors = [];
        $divisi = $data['id_divisi'] === '' || $data['id_divisi'] === null ? null : (int) $data['id_divisi'];
        $jabatan = trim((string) ($data['jabatan'] ?? ''));
        if ($divisi !== null && !Database::one('SELECT id_divisi FROM divisi WHERE id_divisi = ?', [$divisi])) {
            $errors[] = 'Divisi target tidak valid.';
        }
        if ($divisi === null && $jabatan !== '') {
            $errors[] = 'Jabatan target hanya dapat diisi jika divisi dipilih.';
        }
        if (!in_array($data['status'] ?? '', ['Aktif', 'Nonaktif'], true)) {
            $errors[] = 'Status template tidak valid.';
        }
        $kategori = $data['kategori'] ?? [];
        if (!$kategori) {
            $errors[] = 'Template harus memiliki minimal satu kategori kompetensi.';
        }
        $adaAktif = false;
        foreach ($kategori as $ki => $k) {
            $nomorK = $ki + 1;
            if (trim((string) ($k['nama'] ?? '')) === '') {
                $errors[] = "Kategori nomor $nomorK belum memiliki nama.";
            }
            foreach ($k['pertanyaan'] ?? [] as $pi => $p) {
                $label = 'Pertanyaan ' . ($pi + 1) . ' pada kategori ' . ($k['nama'] ?: $nomorK);
                if (trim((string) ($p['deskripsi'] ?? '')) === '') {
                    $errors[] = "$label belum memiliki deskripsi.";
                }
                $bobot = $p['bobot'] ?? null;
                if (!is_numeric($bobot) || (float) $bobot <= 0 || (float) $bobot > 100) {
                    $errors[] = "$label memiliki bobot yang tidak valid (harus lebih dari 0 dan paling besar 100).";
                }
                $opsi = $p['opsi'] ?? [];
                if (count($opsi) < 2) {
                    $errors[] = "$label harus memiliki minimal dua pilihan jawaban.";
                }
                $skor = [];
                foreach ($opsi as $o) {
                    if (trim((string) ($o['teks'] ?? '')) === '' || !isset($o['score']) || !is_numeric($o['score'])) {
                        $errors[] = "$label memiliki pilihan jawaban yang belum lengkap.";
                        break;
                    }
                    $skor[] = (int) $o['score'];
                }
                if ($skor && max($skor) <= 0) {
                    $errors[] = "$label harus memiliki score tertinggi lebih dari 0.";
                }
                if (!empty($p['aktif'])) {
                    $adaAktif = true;
                }
            }
        }
        if (!$adaAktif) {
            $errors[] = 'Template harus memiliki minimal satu pertanyaan aktif.';
        }
        $total = self::totalBobotAktif($data);
        if (abs($total - 100) > 0.001) {
            $errors[] = 'Total bobot pertanyaan aktif harus 100%. Saat ini ' . angka($total) . '%.';
        }
        if (($data['status'] ?? '') === 'Aktif') {
            $sql = 'SELECT COUNT(*) FROM template_kpi WHERE status = ? AND id_template <> ? AND ';
            $params = ['Aktif', $id];
            if ($divisi === null) {
                $sql .= 'id_divisi IS NULL';
            } elseif ($jabatan === '') {
                $sql .= 'id_divisi = ? AND (jabatan IS NULL OR jabatan = ?)';
                array_push($params, $divisi, '');
            } else {
                $sql .= 'id_divisi = ? AND jabatan = ?';
                array_push($params, $divisi, $jabatan);
            }
            if (Database::value($sql, $params) > 0) {
                $errors[] = 'Sudah ada template aktif untuk target divisi/jabatan tersebut. Nonaktifkan yang lama terlebih dahulu.';
            }
        }
        return $errors;
    }

    public static function simpan(array $data, int $id): array
    {
        $errors = self::validasi($data, $id);
        if ($errors) {
            return ['errors' => $errors, 'id' => $id];
        }
        $divisi = $data['id_divisi'] === '' || $data['id_divisi'] === null ? null : (int) $data['id_divisi'];
        $jabatan = trim((string) ($data['jabatan'] ?? ''));
        $jabatan = $jabatan === '' ? null : $jabatan;

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            if ($id === 0) {
                $id = Database::insert('INSERT INTO template_kpi (id_divisi, jabatan, status) VALUES (?, ?, ?)', [$divisi, $jabatan, $data['status']]);
            } else {
                Database::run('UPDATE template_kpi SET id_divisi = ?, jabatan = ?, status = ? WHERE id_template = ?', [$divisi, $jabatan, $data['status'], $id]);
            }

            $kategoriLama = array_column(Database::all('SELECT id_kategori FROM kategori_kompetensi WHERE id_template = ?', [$id]), 'id_kategori');
            $kategoriDipakai = [];

            foreach ($data['kategori'] as $urutK => $k) {
                $idK = (int) ($k['id'] ?? 0);
                if ($idK > 0 && in_array($idK, array_map('intval', $kategoriLama), true)) {
                    Database::run('UPDATE kategori_kompetensi SET nama_kategori = ?, urutan = ? WHERE id_kategori = ?', [trim($k['nama']), $urutK + 1, $idK]);
                } else {
                    $idK = Database::insert('INSERT INTO kategori_kompetensi (id_template, nama_kategori, urutan) VALUES (?, ?, ?)', [$id, trim($k['nama']), $urutK + 1]);
                }
                $kategoriDipakai[] = $idK;

                $pertanyaanLama = array_map('intval', array_column(Database::all('SELECT id_pertanyaan FROM pertanyaan WHERE id_kategori = ?', [$idK]), 'id_pertanyaan'));
                $pertanyaanDipakai = [];

                foreach ($k['pertanyaan'] ?? [] as $urutP => $p) {
                    $idP = (int) ($p['id'] ?? 0);
                    $aktif = !empty($p['aktif']) ? 1 : 0;
                    $bobot = round((float) $p['bobot'], 2);
                    if ($idP > 0 && in_array($idP, $pertanyaanLama, true)) {
                        Database::run('UPDATE pertanyaan SET deskripsi = ?, bobot = ?, aktif = ?, urutan = ? WHERE id_pertanyaan = ?', [trim($p['deskripsi']), $bobot, $aktif, $urutP + 1, $idP]);
                        Database::run('DELETE FROM opsi_jawaban WHERE id_pertanyaan = ?', [$idP]);
                    } else {
                        $idP = Database::insert('INSERT INTO pertanyaan (id_kategori, deskripsi, bobot, aktif, urutan) VALUES (?, ?, ?, ?, ?)', [$idK, trim($p['deskripsi']), $bobot, $aktif, $urutP + 1]);
                    }
                    $pertanyaanDipakai[] = $idP;
                    foreach ($p['opsi'] as $o) {
                        Database::insert('INSERT INTO opsi_jawaban (id_pertanyaan, teks_jawaban, score) VALUES (?, ?, ?)', [$idP, trim($o['teks']), (int) $o['score']]);
                    }
                }

                foreach ($pertanyaanLama as $idLama) {
                    if (in_array($idLama, $pertanyaanDipakai, true)) {
                        continue;
                    }
                    if (Database::value('SELECT COUNT(*) FROM detail_penilaian WHERE id_pertanyaan = ?', [$idLama]) > 0) {
                        Database::run('UPDATE pertanyaan SET aktif = 0 WHERE id_pertanyaan = ?', [$idLama]);
                    } else {
                        Database::run('DELETE FROM opsi_jawaban WHERE id_pertanyaan = ?', [$idLama]);
                        Database::run('DELETE FROM pertanyaan WHERE id_pertanyaan = ?', [$idLama]);
                    }
                }
            }

            foreach ($kategoriLama as $idLama) {
                if (in_array((int) $idLama, $kategoriDipakai, true)) {
                    continue;
                }
                $dipakai = Database::value('SELECT COUNT(*) FROM detail_penilaian d JOIN pertanyaan p ON p.id_pertanyaan = d.id_pertanyaan WHERE p.id_kategori = ?', [$idLama]);
                if ($dipakai > 0) {
                    throw new RuntimeException('Kategori yang pertanyaannya sudah pernah dipakai penilaian tidak dapat dihapus. Nonaktifkan pertanyaannya saja.');
                }
                Database::run('DELETE FROM opsi_jawaban WHERE id_pertanyaan IN (SELECT id_pertanyaan FROM pertanyaan WHERE id_kategori = ?)', [$idLama]);
                Database::run('DELETE FROM pertanyaan WHERE id_kategori = ?', [$idLama]);
                Database::run('DELETE FROM kategori_kompetensi WHERE id_kategori = ?', [$idLama]);
            }
            $pdo->commit();
        } catch (RuntimeException $ex) {
            $pdo->rollBack();
            return ['errors' => [$ex->getMessage()], 'id' => $id];
        } catch (Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
        return ['errors' => [], 'id' => $id];
    }

    public static function untukKaryawan(array $karyawan): ?array
    {
        $kandidat = [];
        if ($karyawan['jabatan'] !== '') {
            $kandidat[] = ['SELECT id_template FROM template_kpi WHERE status = ? AND id_divisi = ? AND jabatan = ? ORDER BY id_template DESC LIMIT 1', ['Aktif', $karyawan['id_divisi'], $karyawan['jabatan']]];
        }
        $kandidat[] = ['SELECT id_template FROM template_kpi WHERE status = ? AND id_divisi = ? AND (jabatan IS NULL OR jabatan = ?) ORDER BY id_template DESC LIMIT 1', ['Aktif', $karyawan['id_divisi'], '']];
        $kandidat[] = ['SELECT id_template FROM template_kpi WHERE status = ? AND id_divisi IS NULL ORDER BY id_template DESC LIMIT 1', ['Aktif']];
        foreach ($kandidat as [$sql, $params]) {
            $id = Database::value($sql, $params);
            if ($id) {
                return self::lengkap((int) $id);
            }
        }
        return null;
    }
}
