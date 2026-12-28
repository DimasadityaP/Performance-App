CREATE DATABASE IF NOT EXISTS kpi_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kpi_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detail_penilaian, penilaian, opsi_jawaban, pertanyaan, kategori_kompetensi, template_kpi, periode, user, karyawan, divisi, role;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE role (
  id_role INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_role VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE divisi (
  id_divisi INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_divisi VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE karyawan (
  id_karyawan INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nik VARCHAR(30) NOT NULL UNIQUE,
  nama VARCHAR(120) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  id_divisi INT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (id_divisi) REFERENCES divisi (id_divisi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE user (
  id_user INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nik VARCHAR(30) NULL UNIQUE,
  nama_lengkap VARCHAR(120) NOT NULL,
  password VARCHAR(255) NOT NULL,
  id_role INT NOT NULL,
  FOREIGN KEY (id_role) REFERENCES role (id_role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE periode (
  id_periode INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_periode VARCHAR(50) NOT NULL UNIQUE,
  aktif TINYINT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE template_kpi (
  id_template INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_divisi INT NULL,
  jabatan VARCHAR(100) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (id_divisi) REFERENCES divisi (id_divisi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE kategori_kompetensi (
  id_kategori INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_template INT NOT NULL,
  nama_kategori VARCHAR(120) NOT NULL,
  urutan INT NOT NULL DEFAULT 1,
  FOREIGN KEY (id_template) REFERENCES template_kpi (id_template)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pertanyaan (
  id_pertanyaan INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  deskripsi TEXT NOT NULL,
  bobot DECIMAL(6,2) NOT NULL,
  aktif TINYINT NOT NULL DEFAULT 1,
  urutan INT NOT NULL DEFAULT 1,
  FOREIGN KEY (id_kategori) REFERENCES kategori_kompetensi (id_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE opsi_jawaban (
  id_opsi INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_pertanyaan INT NOT NULL,
  teks_jawaban VARCHAR(255) NOT NULL,
  score INT NOT NULL,
  FOREIGN KEY (id_pertanyaan) REFERENCES pertanyaan (id_pertanyaan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE penilaian (
  id_penilaian INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_karyawan INT NOT NULL,
  id_periode INT NOT NULL,
  id_template INT NOT NULL,
  id_penilai INT NOT NULL,
  tanggal_nilai DATE NOT NULL,
  self_assessment VARCHAR(30) NULL,
  total_nilai DECIMAL(6,2) NOT NULL,
  kategori_kinerja VARCHAR(30) NOT NULL,
  UNIQUE (id_karyawan, id_periode),
  FOREIGN KEY (id_karyawan) REFERENCES karyawan (id_karyawan),
  FOREIGN KEY (id_periode) REFERENCES periode (id_periode),
  FOREIGN KEY (id_template) REFERENCES template_kpi (id_template),
  FOREIGN KEY (id_penilai) REFERENCES user (id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE detail_penilaian (
  id_detail INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_penilaian INT NOT NULL,
  id_pertanyaan INT NOT NULL,
  nama_kategori VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  bobot DECIMAL(6,2) NOT NULL,
  teks_jawaban VARCHAR(255) NOT NULL,
  score INT NOT NULL,
  max_score INT NOT NULL,
  FOREIGN KEY (id_penilaian) REFERENCES penilaian (id_penilaian),
  FOREIGN KEY (id_pertanyaan) REFERENCES pertanyaan (id_pertanyaan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO role VALUES (1,'Admin');
INSERT INTO role VALUES (2,'Penilai');
INSERT INTO role VALUES (3,'Manajemen');
INSERT INTO divisi VALUES (1,'Produksi');
INSERT INTO divisi VALUES (2,'HRD');
INSERT INTO divisi VALUES (3,'Keuangan');
INSERT INTO divisi VALUES (4,'IT');
INSERT INTO divisi VALUES (5,'Pemasaran');
INSERT INTO karyawan VALUES (1,'EMP-0101','Budi Santoso','Staf Produksi',1,'Aktif');
INSERT INTO karyawan VALUES (2,'EMP-0102','Siti Rahayu','Staf Produksi',1,'Aktif');
INSERT INTO karyawan VALUES (3,'EMP-0201','Rina Marlina','Staf HRD',2,'Aktif');
INSERT INTO karyawan VALUES (4,'EMP-0301','Agus Prasetyo','Staf Keuangan',3,'Aktif');
INSERT INTO karyawan VALUES (5,'EMP-0401','Dewi Lestari','Programmer',4,'Aktif');
INSERT INTO karyawan VALUES (6,'EMP-0501','Andi Wijaya','Staf Pemasaran',5,'Aktif');
INSERT INTO user VALUES (1,'admin',NULL,'Administrator','$2y$10$m3hOikdfDQ9.ApLrHHc0nuD5Vbt2ofrAJyDZiQnEEcx3lnMv1jJ3S',1);
INSERT INTO user VALUES (2,'penilai',NULL,'Penilai Demo','$2y$10$ncp.L1ym8YVRR/iEOZ69ZuwG3nTuj4F021uQMpFmeF4GovLwn6b/e',2);
INSERT INTO user VALUES (3,'manajemen',NULL,'Manajemen Demo','$2y$10$bPuLoByMzBbRqUBWdceogOYncKek50Ti/.kONkoKLFAQNgfN4zcZS',3);
INSERT INTO periode VALUES (1,'2026 - Q1',0);
INSERT INTO periode VALUES (2,'2026 - Q2',0);
INSERT INTO periode VALUES (3,'2026 - Q3',0);
INSERT INTO periode VALUES (4,'2026 - Q4',1);
INSERT INTO template_kpi VALUES (1,NULL,NULL,'Aktif');
INSERT INTO template_kpi VALUES (2,1,NULL,'Aktif');
INSERT INTO kategori_kompetensi VALUES (1,1,'Kompetensi Inti',1);
INSERT INTO kategori_kompetensi VALUES (2,1,'Kompetensi Manajerial',2);
INSERT INTO kategori_kompetensi VALUES (3,2,'Kompetensi Inti',1);
INSERT INTO pertanyaan VALUES (1,1,'Kualitas hasil kerja yang dihasilkan sesuai standar',20,1,1);
INSERT INTO pertanyaan VALUES (2,1,'Ketepatan waktu dalam menyelesaikan tugas',20,1,2);
INSERT INTO pertanyaan VALUES (3,1,'Kemampuan bekerja sama dengan tim',15,1,3);
INSERT INTO pertanyaan VALUES (4,1,'Kemampuan berkomunikasi dengan rekan dan atasan',15,1,4);
INSERT INTO pertanyaan VALUES (5,2,'Inisiatif dalam memperbaiki cara kerja',15,1,1);
INSERT INTO pertanyaan VALUES (6,2,'Tanggung jawab terhadap hasil pekerjaan',15,1,2);
INSERT INTO pertanyaan VALUES (7,3,'Ketepatan waktu produksi',40,1,1);
INSERT INTO pertanyaan VALUES (8,3,'Kualitas hasil kerja',35,1,2);
INSERT INTO pertanyaan VALUES (9,3,'Kerja sama tim',25,1,3);
INSERT INTO opsi_jawaban VALUES (1,1,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (2,1,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (3,1,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (4,1,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (5,2,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (6,2,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (7,2,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (8,2,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (9,3,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (10,3,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (11,3,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (12,3,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (13,4,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (14,4,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (15,4,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (16,4,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (17,5,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (18,5,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (19,5,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (20,5,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (21,6,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (22,6,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (23,6,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (24,6,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (25,7,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (26,7,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (27,7,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (28,7,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (29,8,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (30,8,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (31,8,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (32,8,'Sangat baik, melampaui harapan',4);
INSERT INTO opsi_jawaban VALUES (33,9,'Perlu perbaikan besar',1);
INSERT INTO opsi_jawaban VALUES (34,9,'Cukup, masih perlu bimbingan',2);
INSERT INTO opsi_jawaban VALUES (35,9,'Baik, sesuai harapan',3);
INSERT INTO opsi_jawaban VALUES (36,9,'Sangat baik, melampaui harapan',4);
INSERT INTO penilaian VALUES (1,1,3,2,2,'2026-10-04','Baik',68.75,'Cukup');
INSERT INTO penilaian VALUES (2,1,4,2,2,'2026-12-02','Baik',85.0,'Baik');
INSERT INTO penilaian VALUES (3,2,4,2,2,'2026-12-02','Cukup',58.75,'Kurang');
INSERT INTO penilaian VALUES (4,3,4,1,2,'2026-12-03','Sangat Baik',92.5,'Sangat Baik');
INSERT INTO detail_penilaian VALUES (1,1,7,'Kompetensi Inti','Ketepatan waktu produksi',40,'Baik, sesuai harapan',3,4);
INSERT INTO detail_penilaian VALUES (2,1,8,'Kompetensi Inti','Kualitas hasil kerja',35,'Baik, sesuai harapan',3,4);
INSERT INTO detail_penilaian VALUES (3,1,9,'Kompetensi Inti','Kerja sama tim',25,'Cukup, masih perlu bimbingan',2,4);
INSERT INTO detail_penilaian VALUES (4,2,7,'Kompetensi Inti','Ketepatan waktu produksi',40,'Sangat baik, melampaui harapan',4,4);
INSERT INTO detail_penilaian VALUES (5,2,8,'Kompetensi Inti','Kualitas hasil kerja',35,'Baik, sesuai harapan',3,4);
INSERT INTO detail_penilaian VALUES (6,2,9,'Kompetensi Inti','Kerja sama tim',25,'Baik, sesuai harapan',3,4);
INSERT INTO detail_penilaian VALUES (7,3,7,'Kompetensi Inti','Ketepatan waktu produksi',40,'Cukup, masih perlu bimbingan',2,4);
INSERT INTO detail_penilaian VALUES (8,3,8,'Kompetensi Inti','Kualitas hasil kerja',35,'Baik, sesuai harapan',3,4);
INSERT INTO detail_penilaian VALUES (9,3,9,'Kompetensi Inti','Kerja sama tim',25,'Cukup, masih perlu bimbingan',2,4);
INSERT INTO detail_penilaian VALUES (10,4,1,'Kompetensi Inti','Kualitas hasil kerja yang dihasilkan sesuai standar',20,'Sangat baik, melampaui harapan',4,4);
INSERT INTO detail_penilaian VALUES (11,4,2,'Kompetensi Inti','Ketepatan waktu dalam menyelesaikan tugas',20,'Sangat baik, melampaui harapan',4,4);
INSERT INTO detail_penilaian VALUES (12,4,3,'Kompetensi Inti','Kemampuan bekerja sama dengan tim',15,'Baik, sesuai harapan',3,4);
INSERT INTO detail_penilaian VALUES (13,4,4,'Kompetensi Inti','Kemampuan berkomunikasi dengan rekan dan atasan',15,'Sangat baik, melampaui harapan',4,4);
INSERT INTO detail_penilaian VALUES (14,4,5,'Kompetensi Manajerial','Inisiatif dalam memperbaiki cara kerja',15,'Sangat baik, melampaui harapan',4,4);
INSERT INTO detail_penilaian VALUES (15,4,6,'Kompetensi Manajerial','Tanggung jawab terhadap hasil pekerjaan',15,'Baik, sesuai harapan',3,4);
