-- Update tabel profil_dewans untuk fitur Profil Dewan dinamis
-- (foto kartu vs foto detail terpisah + Tugas, Wewenang, dan Tanggung Jawab per baris).
-- Target: MySQL / MariaDB. Jalankan sekali di database produksi.

ALTER TABLE `profil_dewans`
    ADD COLUMN `foto_path` VARCHAR(255) NULL AFTER `nama_lengkap`,
    ADD COLUMN `foto_detail_path` VARCHAR(255) NULL AFTER `foto_path`,
    ADD COLUMN `tugas_wewenang` LONGTEXT NULL AFTER `bio`;

-- Pindahkan isi tugas lama ke kolom baru bila belum terisi.
UPDATE `profil_dewans`
SET `tugas_wewenang` = `tugas_tanggung_jawab`
WHERE (`tugas_wewenang` IS NULL OR `tugas_wewenang` = '')
  AND `tugas_tanggung_jawab` IS NOT NULL;

-- Profil pengurus yang belum punya tugas: isi bawaan agar halaman detail tidak kosong.
UPDATE `profil_dewans`
SET `tugas_wewenang` = CONCAT(
        'Memimpin dan mengoordinasikan kerja komisi sesuai pembagian tugas.', CHAR(10),
        'Melaporkan hasil kerja komisi pada Sidang Pleno DPM UII.', CHAR(10),
        'Berkoordinasi dengan pimpinan dan alat kelengkapan dewan terkait.'
    )
WHERE (`tugas_wewenang` IS NULL OR `tugas_wewenang` = '')
  AND `status` = 'Aktif';

-- Catat migrasi agar `php artisan migrate` tidak mengulang perubahan ini.
INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('2026_12_09_174744_add_foto_to_profil_dewans_table', (SELECT next_batch FROM (SELECT MAX(`batch`) + 1 AS next_batch FROM `migrations`) AS t),
    ('2026_12_09_174745_add_tugas_tanggung_jawab_to_profil_dewans_table', (SELECT next_batch FROM (SELECT MAX(`batch`) + 1 AS next_batch FROM `migrations`) AS t2));

-- Opsional: kolom lama bisa dihapus setelah data aman.
-- ALTER TABLE `profil_dewans` DROP COLUMN `tugas_tanggung_jawab`;
