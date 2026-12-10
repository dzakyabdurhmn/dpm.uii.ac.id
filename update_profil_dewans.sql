-- Update tabel profil_dewans untuk fitur Profil Dewan dinamis.
-- Target: MySQL / MariaDB. Jalankan sekali di database produksi.

ALTER TABLE `profil_dewans`
    ADD COLUMN `foto_path` VARCHAR(255) NULL AFTER `nama_lengkap`,
    ADD COLUMN `foto_detail_path` VARCHAR(255) NULL AFTER `foto_path`,
    ADD COLUMN `tugas_wewenang` LONGTEXT NULL AFTER `bio`,
    ADD COLUMN `linkedin` VARCHAR(255) NULL AFTER `instagram`;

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
