-- SQL untuk menambahkan kolom tanggal_mulai dan tanggal_selesai ke tabel rekap_laporan
ALTER TABLE `rekap_laporan` 
ADD COLUMN `tanggal_mulai` date DEFAULT NULL AFTER `periode`,
ADD COLUMN `tanggal_selesai` date DEFAULT NULL AFTER `tanggal_mulai`;
