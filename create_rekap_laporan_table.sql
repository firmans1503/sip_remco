-- SQL untuk membuat tabel rekap_laporan
-- Jalankan SQL ini di database sip_remco

CREATE TABLE IF NOT EXISTS `rekap_laporan` (
  `id_rekap` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `periode` varchar(255) NOT NULL COMMENT 'minggu, bulan, tahun',
  `nama_pegawai` varchar(255) NOT NULL,
  `nip` varchar(255) DEFAULT NULL,
  `bagian` enum('Produksi 1','Produksi 2') NOT NULL,
  `total_kerja` decimal(10,2) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_rekap`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
