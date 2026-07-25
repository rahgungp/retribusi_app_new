-- ============================================================
-- retribusi_desa_adat.sql
-- Sistem Retribusi Desa Adat Bali — AES-256 + Blockchain Hybrid
-- ============================================================
-- Import: mysql -u root -p < database/retribusi_desa_adat.sql
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+08:00';
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `retribusi_desa_adat`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `retribusi_desa_adat`;

-- ──────────────────────────────────────────────────────────────
-- users
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `users` (
  `id`                 INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `nama_terenkripsi`   TEXT            NOT NULL COMMENT 'AES-256-CBC ciphertext',
  `email`              VARCHAR(191)    NOT NULL UNIQUE,
  `password`           VARCHAR(255)    NOT NULL COMMENT 'bcrypt',
  `role`               ENUM('Admin','Petugas') NOT NULL DEFAULT 'Petugas',
  `created_at`         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────────────────────────
-- pedagang  (semua field PII di-AES sebelum INSERT)
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `pedagang` (
  `id`                 INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `nama_terenkripsi`   TEXT            NOT NULL COMMENT 'AES-256-CBC',
  `nik_terenkripsi`    TEXT            NOT NULL COMMENT 'AES-256-CBC',
  `no_hp_terenkripsi`  TEXT            NOT NULL COMMENT 'AES-256-CBC',
  `lokasi_nama`        VARCHAR(255)    NOT NULL,
  `lat`                DECIMAL(10,7)   NOT NULL,
  `lng`                DECIMAL(10,7)   NOT NULL,
  `tarif_bulanan`      INT UNSIGNED    NOT NULL DEFAULT 50000,
  `status`             ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at`         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────────────────────────
-- tagihan
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tagihan` (
  `id`                   INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `pedagang_id`          INT UNSIGNED    NOT NULL,
  `bulan`                TINYINT UNSIGNED NOT NULL COMMENT '1-12',
  `tahun`                SMALLINT UNSIGNED NOT NULL,
  `status`               ENUM('pending','lunas','terlambat') NOT NULL DEFAULT 'pending',
  `tanggal_jatuh_tempo`  DATE            NOT NULL,
  `tanggal_bayar`        DATETIME        NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tagihan` (`pedagang_id`,`bulan`,`tahun`),
  FOREIGN KEY (`pedagang_id`) REFERENCES `pedagang`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────────────────────────
-- transaksi  (nominal AES-encrypted)
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id`                   INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `tagihan_id`           INT UNSIGNED    NOT NULL,
  `tx_ref`               VARCHAR(64)     NOT NULL UNIQUE,
  `metode`               ENUM('qris','cash') NOT NULL,
  `nominal_terenkripsi`  TEXT            NOT NULL COMMENT 'AES-256-CBC',
  `status`               ENUM('sukses','gagal','pending') NOT NULL DEFAULT 'pending',
  `created_at`           DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`tagihan_id`) REFERENCES `tagihan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────────────────────────
-- blockchain_log  (append-only, SHA-256 chained hashes)
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `blockchain_log` (
  `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `block_number`     INT UNSIGNED    NOT NULL UNIQUE,
  `tx_ref`           VARCHAR(128)    NOT NULL,
  `event_type`       VARCHAR(64)     NOT NULL,
  `data_hash`        CHAR(64)        NOT NULL COMMENT 'SHA-256 of plaintext data',
  `encrypted_hash`   CHAR(64)        NULL DEFAULT NULL COMMENT 'SHA-256 of ciphertext',
  `prev_hash`        CHAR(64)        NOT NULL,
  `block_hash`       CHAR(64)        NOT NULL UNIQUE,
  `timestamp`        DATETIME        NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────────────────────────
-- aes_metrics  (longitudinal performance tracking for TAM/UTAUT)
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `aes_metrics` (
  `id`                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `operation`            ENUM('encrypt','decrypt') NOT NULL,
  `payload_size_bytes`   INT UNSIGNED    NOT NULL,
  `duration_ms`          DECIMAL(12,6)   NOT NULL,
  `cipher`               VARCHAR(32)     NOT NULL DEFAULT 'AES-256-CBC',
  `environment`          VARCHAR(32)     NOT NULL DEFAULT 'development',
  `created_at`           DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX idx_op_ts (`operation`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────────────────────────
-- security_scan_results  (Scopus research data logging)
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `security_scan_results` (
  `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `scan_type`   VARCHAR(64)     NOT NULL,
  `scenario`    VARCHAR(128)    NOT NULL,
  `result_json` JSON            NOT NULL,
  `score`       DECIMAL(5,2)    NULL DEFAULT NULL,
  `scanned_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX idx_scan_type (`scan_type`,`scanned_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ──────────────────────────────────────────────────────────────
-- security_events  (decision/audit log — Algorithm 1 branches)
-- Setiap cabang keputusan REJECT/DENY/ALERT pada MLSF-ISEF
-- (validasi input gagal, autentikasi gagal, blockchain tamper)
-- dicatat di sini agar "Decision" pada algoritma dapat diverifikasi,
-- bukan sekadar asumsi di narasi paper.
-- ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `security_events` (
  `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `event_type`     VARCHAR(64)     NOT NULL COMMENT 'INPUT_VALIDATION_FAILED | UNAUTHORIZED_ACCESS | LOGIN_FAILED | BLOCKCHAIN_INTEGRITY_BREACH | INVALID_TRANSACTION_STATE',
  `decision`       ENUM('REJECTED','DENIED','ALERT') NOT NULL,
  `severity`       ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
  `description`    TEXT            NULL DEFAULT NULL,
  `context_json`   JSON            NULL DEFAULT NULL,
  `user_id`        INT UNSIGNED    NULL DEFAULT NULL,
  `ip_address`     VARCHAR(45)     NULL DEFAULT NULL,
  `request_path`   VARCHAR(255)    NULL DEFAULT NULL,
  `created_at`     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX idx_event_type (`event_type`,`created_at`),
  INDEX idx_created_at (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ──────────────────────────────────────────────────────────────
-- Seed: default admin user
-- password = "password" (bcrypt)
-- PENTING: Setelah login, update nama via panel admin
--          agar nama_terenkripsi menggunakan APP_AES_KEY Anda.
-- ──────────────────────────────────────────────────────────────
INSERT IGNORE INTO `users` (`email`, `password`, `role`, `nama_terenkripsi`, `created_at`) VALUES
  ('admin@desaadat.id',
   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
   'Admin',
   'PLACEHOLDER_UPDATE_VIA_REGISTER',
   NOW()),
  ('petugas@desaadat.id',
   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
   'Petugas',
   'PLACEHOLDER_UPDATE_VIA_REGISTER',
   NOW());

-- ──────────────────────────────────────────────────────────────
-- Seed: sample pedagang (5 lokasi Pasar Bali, koordinat asli)
-- PENTING: nama_terenkripsi di bawah adalah placeholder.
--          Gunakan spark db:seed atau tambah via panel setelah app berjalan.
-- ──────────────────────────────────────────────────────────────
INSERT IGNORE INTO `pedagang`
  (`id`,`nama_terenkripsi`,`nik_terenkripsi`,`no_hp_terenkripsi`,`lokasi_nama`,`lat`,`lng`,`tarif_bulanan`,`status`)
VALUES
  (1,'PLACEHOLDER_AES','PLACEHOLDER_AES','PLACEHOLDER_AES','Pasar Badung Blok A-01',-8.6524000,115.2176000,75000,'aktif'),
  (2,'PLACEHOLDER_AES','PLACEHOLDER_AES','PLACEHOLDER_AES','Pasar Badung Blok A-02',-8.6526000,115.2178000,75000,'aktif'),
  (3,'PLACEHOLDER_AES','PLACEHOLDER_AES','PLACEHOLDER_AES','Pasar Sanur Blok B-01', -8.6988000,115.2650000,60000,'aktif'),
  (4,'PLACEHOLDER_AES','PLACEHOLDER_AES','PLACEHOLDER_AES','Pasar Kreneng Blok C-01',-8.6630000,115.2190000,50000,'aktif'),
  (5,'PLACEHOLDER_AES','PLACEHOLDER_AES','PLACEHOLDER_AES','Pasar Kuta Blok D-01',  -8.7180000,115.1700000,65000,'aktif');
