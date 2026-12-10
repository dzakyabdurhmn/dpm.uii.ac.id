-- Update profil_dewans untuk fitur Profil Dewan dinamis (bisa dijalankan ulang).
-- Target: MySQL / MariaDB. Jalankan sekali di database produksi.

-- Tambah kolom baru hanya jika belum ada (idempotent).
SET @sql = IF(
  NOT EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'profil_dewans' AND column_name = 'foto_path'
  ),
  'ALTER TABLE `profil_dewans` ADD COLUMN `foto_path` VARCHAR(255) NULL AFTER `nama_lengkap`',
  'SELECT "foto_path sudah ada" AS pesan'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(
  NOT EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'profil_dewans' AND column_name = 'foto_detail_path'
  ),
  'ALTER TABLE `profil_dewans` ADD COLUMN `foto_detail_path` VARCHAR(255) NULL AFTER `foto_path`',
  'SELECT "foto_detail_path sudah ada" AS pesan'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(
  NOT EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'profil_dewans' AND column_name = 'tugas_wewenang'
  ),
  'ALTER TABLE `profil_dewans` ADD COLUMN `tugas_wewenang` LONGTEXT NULL AFTER `bio`',
  'SELECT "tugas_wewenang sudah ada" AS pesan'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = IF(
  NOT EXISTS (
    SELECT 1 FROM information_schema.columns
    WHERE table_schema = DATABASE() AND table_name = 'profil_dewans' AND column_name = 'linkedin'
  ),
  'ALTER TABLE `profil_dewans` ADD COLUMN `linkedin` VARCHAR(255) NULL AFTER `instagram`',
  'SELECT "linkedin sudah ada" AS pesan'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ---------------------------------------------------------------- Ketua Umum
UPDATE `profil_dewans` SET
    `email` = '23215075@students.uii.ac.id',
    `instagram` = 'https://www.instagram.com/troyamirul_',
    `linkedin` = 'https://www.linkedin.com/in/troy-amirul-akhmad',
    `tugas_wewenang` = CONCAT(
        'Memimpin rapat-rapat DPM UII sesuai dengan peraturan tata tertib DPM UII.', CHAR(10),
        'Menyampaikan hasil-hasil putusan DPM UII kepada Mandataris DPM UII untuk dilaksanakan.', CHAR(10),
        'Membuat laporan hasil kinerja dan anggaran tiap bulan dalam bentuk tertulis yang diserahkan kepada kesekretariatan jenderal.', CHAR(10),
        'Menjaga ketertiban dalam rapat DPM UII dengan melaksanakan pemusyawaratan untuk mencapai mufakat.', CHAR(10),
        'Mengawasi seluruh kinerja Perangkat DPM UII.', CHAR(10),
        'Melakukan konsolidasi dengan lembaga internal untuk mengupayakan sinergitas dan ketertiban pemerintahan mahasiswa.', CHAR(10),
        'Melakukan pengawasan kepada Lembaga Eksekutif Mahasiswa Universitas dan Lembaga Khusus Universitas.', CHAR(10),
        'Mempunyai hak untuk mengusulkan petunjuk pelaksanaan terhadap kelembagaan.', CHAR(10),
        'Mempunyai kewenangan untuk menerima dan menolak laporan kegiatan Lembaga Eksekutif Mahasiswa Universitas.', CHAR(10),
        'Internalisasi tujuan dan usaha KM UII dalam setiap kelembagaan dan kegiatan internal.', CHAR(10),
        'Melakukan advokasi terhadap internal dan eksternal kampus.', CHAR(10),
        'Bertanggung jawab penuh atas seluruh pelaksanaan kinerja Perangkat DPM UII.'
    )
WHERE `nim` = '23215075';

-- --------------------------------------------------------- Sekretaris Jenderal
UPDATE `profil_dewans` SET
    `email` = 'asep.subagya@students.uii.ac.id',
    `instagram` = 'https://www.instagram.com/asepbagya_',
    `linkedin` = 'https://www.linkedin.com/in/asep-subagya',
    `tugas_wewenang` = CONCAT(
        'Mengkoordinasikan agenda DPM UII dalam hal administrasi kepada seluruh lembaga di lingkungan keluarga mahasiswa UII.', CHAR(10),
        'Mengkoordinasikan agenda-agenda kegiatan DPM UII kepada seluruh anggota.', CHAR(10),
        'Mengatur jalannya rapat pleno DPM UII.', CHAR(10),
        'Menyimpulkan dan menginventarisasi hasil rapat pleno DPM UII.', CHAR(10),
        'Mengatur tata administrasi KM UII yang berhubungan dengan protokoler dan surat menyurat sesuai Pedoman Administrasi dan Protokoler KM UII.', CHAR(10),
        'Mendata dan mengelola inventaris DPM UII.', CHAR(10),
        'Mempunyai wewenang dalam hal pengelolaan dan pengembangan aset Keluarga Mahasiswa Universitas Islam Indonesia.', CHAR(10),
        'Mengusulkan rencana pengembangan, perbaikan dan pengelolaan Aset KM UII.', CHAR(10),
        'Merancang pengembangan Aset KM UII.', CHAR(10),
        'Membangun dan mengoptimalkan jaringan kemahasiswaan dengan lembaga mahasiswa universitas lain.', CHAR(10),
        'Mengatur dan mengawasi terhadap organ eksternal di lingkup KM UII.', CHAR(10),
        'Dalam pelaksanaan tugasnya, bertanggung jawab penuh kepada Ketua DPM UII.'
    )
WHERE `nim` = '23215044';

-- ------------------------------------------------------------ Ketua Komisi
UPDATE `profil_dewans` SET
    `email` = 'annisa.shafir@students.uii.ac.id',
    `instagram` = 'https://www.instagram.com/annishafir_',
    `linkedin` = 'https://www.linkedin.com/in/annisa-shafir',
    `tugas_wewenang` = CONCAT(
        'Bertanggung jawab terhadap tugas dan kewenangan Ketua Komisi.', CHAR(10),
        'Mengkoordinasikan agenda kerja komisi kepada Sekretaris Jenderal DPM UII minimal setiap 1 bulan sekali.', CHAR(10),
        'Membuat laporan hasil kinerja dan anggaran tiap bulan dalam bentuk tertulis yang diserahkan kepada kesekretariatan jenderal.', CHAR(10),
        'Berwenang dalam hal pengaturan alur atau mekanisme keuangan lembaga yang profesional, efektif, efisien, transparan dan akuntabel mulai dari penerimaan, pendistribusian hingga pertanggungjawaban.', CHAR(10),
        'Melakukan pendistribusian keuangan lembaga KM UII.', CHAR(10),
        'Mengupayakan kemandirian keuangan mahasiswa.', CHAR(10),
        'Mempunyai kewenangan untuk menerima, menolak dan menindaklanjuti laporan keuangan Lembaga Kemahasiswaan di lingkup KM UII.', CHAR(10),
        'Menjalin komunikasi dengan pimpinan kampus (Rektorat) dan pimpinan Yayasan (Badan Wakaf) sebagai upaya pengawasan.', CHAR(10),
        'Membangun atau mengoptimalkan jaringan kemahasiswaan dengan lembaga negara, organisasi masyarakat, dan/atau lembaga swadaya masyarakat.', CHAR(10),
        'Dalam pelaksanaan tugasnya, bertanggung jawab penuh kepada Ketua DPM UII.'
    )
WHERE `nim` = '23215020';

-- Profil pengurus lain yang belum punya tugas: isi bawaan agar halaman detail tidak kosong.
UPDATE `profil_dewans`
SET `tugas_wewenang` = `tugas_tanggung_jawab`
WHERE (`tugas_wewenang` IS NULL OR `tugas_wewenang` = '')
  AND `tugas_tanggung_jawab` IS NOT NULL;

-- Catat migrasi agar `php artisan migrate` tidak mengulang perubahan ini.
INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_12_09_174744_add_foto_to_profil_dewans_table', (SELECT next_batch FROM (SELECT MAX(`batch`) + 1 AS next_batch FROM `migrations`) AS t)),
    ('2026_12_09_174745_add_tugas_tanggung_jawab_to_profil_dewans_table', (SELECT next_batch FROM (SELECT MAX(`batch`) + 1 AS next_batch FROM `migrations`) AS t2));

-- Opsional: kolom lama bisa dihapus setelah data aman.
-- ALTER TABLE `profil_dewans` DROP COLUMN `tugas_tanggung_jawab`;

-- ================================================================
-- Pemindahan dewan dari Alat Kelengkapan ke Profil Dewan.
-- Pimpinan Dewan dan Komisi I-IV bukan alat kelengkapan, jadi data
-- SEMUA anggotanya dipindah ke profil_dewans lalu unitnya dihapus.
--
-- Daftar anggota dewan yang akan dipindah (semua periode, semua jabatan):
--
-- 2025/2026 (Aktif):
--   Troy Amirul Akhmad (Ketua Umum), Asep Subagya (Sekretaris Jenderal),
--   Annisa Fidanta Shafir (Ketua Komisi)
--
-- 2024/2025 (Selesai):
--   Cipta Aditya Pratama Kolopita (Ketua Umum),
--   Nawad Jamunnasyath Karobbi (Sekretaris Jenderal),
--   Shendy Pratama (Ketua Komisi I), Raka Aditya Faslah (Anggota Komisi I),
--   Ayutias Aulia Rahman (Anggota Komisi I),
--   Andi Arya Tri Buana Agung (Ketua Komisi II), Amy Dwi Kurnia (Anggota Komisi II),
--   Pasha Aulia Amanah (Anggota Komisi II),
--   Fatharani Raihan Firdaus (Ketua Komisi III), Audyo Turi Mesa (Anggota Komisi III),
--   Maryam Faizah Rosyadi (Anggota Komisi III)
--
-- 2023/2024 (Selesai):
--   M Rafsan Jzani (Ketua Umum), Nanda Revi Saputri (Sekretaris Jenderal),
--   Potrika Janno Vitanka (Ketua Komisi I), Muhammad Rafly Aryasatya (Anggota Komisi I),
--   Rafli Jaisy Muhammad (Anggota Komisi I),
--   M. Raihan Alfarizy (Ketua Komisi II), Ghiyats Fahim Abdulkarim (Anggota Komisi II),
--   Anis Banowati (Anggota Komisi II),
--   Syifa Aldora Cahyaimani (Ketua Komisi III), Nur Biyantara Efendi (Anggota Komisi III),
--   Muhammad Nawawi (Anggota Komisi III)
--
-- Total: 25 anggota dewan (bukan hanya 3 orang).
-- ================================================================

-- 1) Pindahkan anggota unit dewan yang belum punya baris di profil_dewans
--    (dicocokkan lewat nama + periode). NIM lama yang NULL diganti placeholder.
INSERT INTO `profil_dewans`
    (`nama_lengkap`, `nim`, `fakultas`, `program_studi`, `angkatan`, `email_kampus`,
     `jabatan`, `unit_kerja`, `periode`, `masa_jabatan`, `status`, `bio`,
     `tugas_tanggung_jawab`, `instagram`, `linkedin`, `email`, `created_at`, `updated_at`)
SELECT
    o.`name`,
    CONCAT('arsip-', p.`name`, '-', o.`id`),
    o.`fakultas`, o.`prodi`, o.`angkatan`, o.`email`,
    COALESCE(o.`position`, 'Anggota Dewan'),
    'Dewan Permusyawaratan Mahasiswa',
    p.`name`,
    CONCAT(DATE_FORMAT(p.`starts_on`, '%e %M %Y'), ' - ', DATE_FORMAT(p.`ends_on`, '%e %M %Y')),
    'Selesai', o.`description`,
    o.`description`, o.`instagram`, o.`linkedin`, o.`email`,
    NOW(), NOW()
FROM `officials` o
JOIN `organizational_units` u ON u.`id` = o.`organizational_unit_id`
JOIN `periods` p ON p.`id` = o.`period_id`
WHERE u.`slug` IN ('pimpinan-dewan', 'komisi-i', 'komisi-ii', 'komisi-iii', 'komisi-iv')
  AND NOT EXISTS (
        SELECT 1 FROM `profil_dewans` d
        WHERE d.`nama_lengkap` = o.`name` AND d.`periode` = p.`name`
  );

-- 2) Hapus unit dewan beserta anggotanya dari alat kelengkapan.
DELETE FROM `officials`
WHERE `organizational_unit_id` IN (
    SELECT `id` FROM (
        SELECT `id` FROM `organizational_units`
        WHERE `slug` IN ('pimpinan-dewan', 'komisi-i', 'komisi-ii', 'komisi-iii', 'komisi-iv')
    ) AS dewan_units
);

DELETE FROM `organizational_units`
WHERE `slug` IN ('pimpinan-dewan', 'komisi-i', 'komisi-ii', 'komisi-iii', 'komisi-iv');

-- 3) Menu tidak perlu diubah: navigasi situs ditulis langsung di
--    resources/views/layouts/site.blade.php, tidak ada tabel menu di database.
--    (Tabel `menu_items` tidak ada, jadi blok DELETE-nya dihapus dari file ini.)

-- ================================================================
-- Lengkapi tugas & wewenang semua anggota Dewan Permusyawaratan Mahasiswa
-- Menggunakan data tugas dan wewenang dari ketua DPM, sekretaris jenderal,
-- dan ketua komisi. Jalankan setelah blok pemindahan dewan di atas.
-- ================================================================

-- ------------------------------------------------------------ Ketua Umum / Ketua DPM UII
UPDATE `profil_dewans` SET
    `tugas_wewenang` = CONCAT(
        'Memimpin rapat-rapat DPM UII sesuai dengan peraturan tata tertib DPM UII.', CHAR(10),
        'Menyampaikan hasil-hasil putusan DPM UII kepada Mandataris DPM UII untuk dilaksanakan.', CHAR(10),
        'Membuat laporan hasil kinerja dan anggaran tiap bulan dalam bentuk tertulis yang diserahkan kepada kesekretariatan jenderal.', CHAR(10),
        'Menjaga ketertiban dalam rapat DPM UII dengan melaksanakan pemusyawaratan untuk mencapai mufakat.', CHAR(10),
        'Mengawasi seluruh kinerja Perangkat DPM UII.', CHAR(10),
        'Melakukan konsolidasi dengan lembaga internal untuk mengupayakan sinergitas dan ketertiban pemerintahan mahasiswa.', CHAR(10),
        'Melakukan pengawasan kepada Lembaga Eksekutif Mahasiswa Universitas dan Lembaga Khusus Universitas.', CHAR(10),
        'Mempunyai hak untuk mengusulkan petunjuk pelaksanaan terhadap kelembagaan.', CHAR(10),
        'Mempunyai kewenangan untuk menerima dan menolak laporan kegiatan Lembaga Eksekutif Mahasiswa Universitas.', CHAR(10),
        'Internalisasi tujuan dan usaha KM UII dalam setiap kelembagaan dan kegiatan internal.', CHAR(10),
        'Melakukan advokasi terhadap internal dan eksternal kampus.', CHAR(10),
        'Bertanggung jawab penuh atas seluruh pelaksanaan kinerja Perangkat DPM UII.'
    )
WHERE `jabatan` = 'Ketua Umum' AND `unit_kerja` = 'Dewan Permusyawaratan Mahasiswa';

-- ------------------------------------------------------- Sekretaris Jenderal DPM UII
UPDATE `profil_dewans` SET
    `tugas_wewenang` = CONCAT(
        'Mengkoordinasikan agenda DPM UII dalam hal administrasi kepada seluruh lembaga di lingkungan keluarga mahasiswa UII.', CHAR(10),
        'Mengkoordinasikan agenda-agenda kegiatan DPM UII kepada seluruh anggota.', CHAR(10),
        'Mengatur jalannya rapat pleno DPM UII.', CHAR(10),
        'Menyimpulkan dan menginventarisasi hasil rapat pleno DPM UII.', CHAR(10),
        'Mengatur tata administrasi KM UII yang berhubungan dengan protokoler dan surat menyurat sesuai Pedoman Administrasi dan Protokoler KM UII.', CHAR(10),
        'Mendata dan mengelola inventaris DPM UII.', CHAR(10),
        'Mempunyai wewenang dalam hal pengelolaan dan pengembangan aset Keluarga Mahasiswa Universitas Islam Indonesia.', CHAR(10),
        'Mengusulkan rencana pengembangan, perbaikan dan pengelolaan Aset KM UII.', CHAR(10),
        'Merancang pengembangan Aset KM UII.', CHAR(10),
        'Membangun dan mengoptimalkan jaringan kemahasiswaan dengan lembaga mahasiswa universitas lain.', CHAR(10),
        'Mengatur dan mengawasi terhadap organ eksternal di lingkup KM UII.', CHAR(10),
        'Dalam pelaksanaan tugasnya, bertanggung jawab penuh kepada Ketua DPM UII.'
    )
WHERE `jabatan` = 'Sekretaris Jenderal' AND `unit_kerja` = 'Dewan Permusyawaratan Mahasiswa';

-- -------------------------------------------------------- Ketua Komisi DPM UII
UPDATE `profil_dewans` SET
    `tugas_wewenang` = CONCAT(
        'Bertanggung jawab terhadap tugas dan kewenangan ketua komisi.', CHAR(10),
        'Mengkoordinasikan agenda kerja komisi kepada Sekretaris Jenderal DPM UII minimal setiap 1 bulan sekali.', CHAR(10),
        'Membuat laporan hasil kinerja dan anggaran tiap bulan dalam bentuk tertulis yang diserahkan kepada kesekretariatan jenderal.', CHAR(10),
        'Berwenang dalam hal pengaturan alur atau mekanisme keuangan lembaga yang profesional, efektif, efisien, transparan dan akuntabel mulai dari penerimaan, pendistribusian hingga pertanggungjawaban.', CHAR(10),
        'Melakukan pendistribusian keuangan lembaga KM UII.', CHAR(10),
        'Mengupayakan kemandirian keuangan mahasiswa.', CHAR(10),
        'Mempunyai kewenangan untuk menerima, menolak dan menindaklanjuti laporan keuangan Lembaga Kemahasiswaan di lingkup KM UII.', CHAR(10),
        'Menjalin komunikasi dengan pimpinan kampus (Rektorat) dan pimpinan Yayasan (Badan Wakaf) sebagai upaya pengawasan.', CHAR(10),
        'Membangun atau mengoptimalkan jaringan kemahasiswaan dengan lembaga negara, Organisasi Masyarakat dan/atau Lembaga Swadaya Masyarakat.', CHAR(10),
        'Dalam pelaksanaan tugasnya, bertanggung jawab penuh kepada Ketua DPM UII.'
    )
WHERE `jabatan` LIKE 'Ketua Komisi%' AND `unit_kerja` = 'Dewan Permusyawaratan Mahasiswa';

-- ------------------------------------------------------- Anggota Komisi DPM UII
UPDATE `profil_dewans` SET
    `tugas_wewenang` = CONCAT(
        'Membantu Ketua Komisi dalam menyusun dan menjalankan agenda kerja komisi.', CHAR(10),
        'Melakukan penelitian dan studi kasus sesuai bidang tugas komisi.', CHAR(10),
        'Mengikuti dan mengawal pembahasan kebijakan pada rapat komisi.', CHAR(10),
        'Menyampaikan masukan serta laporan hasil kerja kepada Ketua Komisi.'
    )
WHERE `jabatan` LIKE 'Anggota Komisi%' AND `unit_kerja` = 'Dewan Permusyawaratan Mahasiswa';

-- -------------------------------------------------------------- NIM arsip
-- NIM dipakai sebagai alamat halaman detail. Anggota arsip lama belum punya
-- NIM, jadi kartunya tidak bisa diklik dan tugas di atas tidak terbaca.
-- Isi placeholder unik per baris; ganti dengan NIM asli bila sudah ada.
UPDATE `profil_dewans`
SET `nim` = CONCAT('arsip-', `id`)
WHERE (`nim` IS NULL OR `nim` = '');

