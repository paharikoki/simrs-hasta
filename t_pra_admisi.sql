-- =====================================================
-- SQL Script untuk Tabel Pra Admisi (General Consent)
-- Created: 2026-07-20
-- =====================================================

CREATE TABLE `t_pra_admisi` (
  `IDXPASIEN` int(11) NOT NULL ,
  `IDXDAFTAR` int(11) NOT NULL ,
  `TIDAK_PULANG_SABTU` tinyint(1) DEFAULT 0 ,
  `VEGETARIAN` tinyint(1) DEFAULT 0 ,
  `TOLAK_TRANSFUSI` tinyint(1) DEFAULT 0 ,
  `TOLAK_OBAT_BABI` tinyint(1) DEFAULT 0 ,
  `TOLAK_IMUNISASI_BAYI` tinyint(1) DEFAULT 0 ,
  `TOLAK_ASUHAN_LAKI` tinyint(1) DEFAULT 0 ,
  `TOLAK_ASUHAN_PEREMPUAN` tinyint(1) DEFAULT 0 ,
  `TOLAK_TINDAKAN_HARI` varchar(100) DEFAULT NULL ,
  `TOLAK_KAMAR_ANGKA` varchar(50) DEFAULT NULL ,
  `IBU_PASCA_LAHIR_TOLAK` varchar(200) DEFAULT NULL ,
  `LAIN_NILAI_KEYAKINAN` text DEFAULT NULL ,
  `TIDAK_DIKETAHUI_KEBERADAAN` tinyint(1) DEFAULT 0 ,
  `TIDAK_DIKUNJUNGI` tinyint(1) DEFAULT 0 ,
  `TIDAK_TERIMA_TELP` tinyint(1) DEFAULT 0 ,
  `TIDAK_IJIN_PENJELASAN` tinyint(1) DEFAULT 0 ,
  `IJIN_PENJELASAN_JSON` text DEFAULT NULL ,
  `LAIN_PRIVASI` text DEFAULT NULL ,
  `PRIVASI_KHUSUS_1` varchar(255) DEFAULT NULL ,
  `PRIVASI_KHUSUS_2` varchar(255) DEFAULT NULL ,
  `PRIVASI_KHUSUS_3` varchar(255) DEFAULT NULL ,
  `PELEPASAN_INFO_NAMA_1` varchar(100) DEFAULT NULL ,
  `PELEPASAN_INFO_HUBUNGAN_1` varchar(50) DEFAULT NULL ,
  `PELEPASAN_INFO_NAMA_2` varchar(100) DEFAULT NULL ,
  `PELEPASAN_INFO_HUBUNGAN_2` varchar(50) DEFAULT NULL ,
  `CREATED_AT` datetime DEFAULT CURRENT_TIMESTAMP ,
  `CREATED_BY` varchar(50) DEFAULT NULL ,
  `UPDATED_AT` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP ,
  `UPDATED_BY` varchar(50) DEFAULT NULL ,
  PRIMARY KEY (`IDXPASIEN`, `IDXDAFTAR`),
  KEY `idx_idxpasien` (`IDXPASIEN`),
  KEY `idx_idxdaftar` (`IDXDAFTAR`),
  KEY `idx_created_at` (`CREATED_AT`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
;

-- =====================================================
-- Contoh Data JSON untuk IJIN_PENJELASAN_JSON:
-- [
--   {"nama": "John Doe", "hubungan": "Suami"},
--   {"nama": "Jane Doe", "hubungan": "Anak"}
-- ]
-- =====================================================
