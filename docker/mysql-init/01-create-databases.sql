-- ---------------------------------------------------------------------------
-- Membuat seluruh database yang dipakai aplikasi (lihat app/Config/Database.php)
-- Dijalankan otomatis oleh container MySQL saat volume data pertama kali dibuat.
-- ---------------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `esirs_rshasta`          DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `esirs_rshasta_antrian`  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `esirs_rshasta_farmasi`  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS `esirs_rshasta_genlogs`  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Beri akses penuh user aplikasi ke keempat database di atas
GRANT ALL PRIVILEGES ON `esirs_rshasta`.*         TO 'simrs'@'%';
GRANT ALL PRIVILEGES ON `esirs_rshasta_antrian`.* TO 'simrs'@'%';
GRANT ALL PRIVILEGES ON `esirs_rshasta_farmasi`.* TO 'simrs'@'%';
GRANT ALL PRIVILEGES ON `esirs_rshasta_genlogs`.* TO 'simrs'@'%';
FLUSH PRIVILEGES;
