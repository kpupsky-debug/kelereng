-- Upgrade CAT KPU Pasangkayu v5.8 -> v5.9
USE cbt_pro;

CREATE TABLE IF NOT EXISTS `selection_levels` (
  `LevelID` VARCHAR(50) PRIMARY KEY,
  `LevelName` VARCHAR(100) NOT NULL UNIQUE,
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Pastikan nomor pendaftaran lama yang kosong disinkronkan dari NIS.
UPDATE `students` SET `RegistrationNo`=`NIS`
WHERE `RegistrationNo` IS NULL OR `RegistrationNo`='';

-- Kolom Gender dan IsActive pada tabel siswa tidak diperlukan: Gender sudah ditambahkan
-- oleh migrasi v5.8, sedangkan status aktif peserta mengikuti users.IsActive.
