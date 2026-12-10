-- ============================================================================
-- DATABASE CBT PRO — VERSI OFFLINE XAMPP (MySQL / MariaDB)
-- Import file ini melalui phpMyAdmin ke database: cbt_pro
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `cbt_pro` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `cbt_pro`;

CREATE TABLE IF NOT EXISTS `settings` (
  `setting_key` VARCHAR(100) PRIMARY KEY,
  `setting_value` TEXT,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `users` (
  `UserID` VARCHAR(50) PRIMARY KEY,
  `Username` VARCHAR(100) UNIQUE NOT NULL,
  `PasswordHash` VARCHAR(255) NOT NULL,
  `Role` ENUM('GURU','SISWA') NOT NULL,
  `RefID` VARCHAR(50) NOT NULL,
  `FullName` VARCHAR(150) NOT NULL,
  `IsActive` VARCHAR(10) DEFAULT 'TRUE',
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `user_sessions` (
  `token` VARCHAR(128) PRIMARY KEY,
  `UserID` VARCHAR(50) NOT NULL,
  `Role` VARCHAR(20) NOT NULL,
  `session_json` MEDIUMTEXT NOT NULL,
  `expires_at` DATETIME NOT NULL,
  INDEX `idx_user_role` (`UserID`, `Role`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `teachers` (
  `TeacherID` VARCHAR(50) PRIMARY KEY,
  `NIP` VARCHAR(50) DEFAULT '',
  `FullName` VARCHAR(150) NOT NULL,
  `Username` VARCHAR(100) NOT NULL,
  `SubjectIDs` TEXT,
  `Phone` VARCHAR(50) DEFAULT '',
  `AccessRole` VARCHAR(20) NOT NULL DEFAULT 'OPERATOR',
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `classes` (
  `ClassID` VARCHAR(50) PRIMARY KEY,
  `ClassName` VARCHAR(100) NOT NULL,
  `GradeLevel` VARCHAR(100) NOT NULL,
  `Major` VARCHAR(120) DEFAULT '',
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `selection_levels` (
  `LevelID` VARCHAR(50) PRIMARY KEY,
  `LevelName` VARCHAR(100) NOT NULL UNIQUE,
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `work_areas` (
  `AreaID` VARCHAR(50) PRIMARY KEY,
  `AreaName` VARCHAR(150) NOT NULL UNIQUE,
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `subjects` (
  `SubjectID` VARCHAR(50) PRIMARY KEY,
  `SubjectCode` VARCHAR(30) NOT NULL,
  `SubjectName` VARCHAR(150) NOT NULL,
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `students` (
  `StudentID` VARCHAR(50) PRIMARY KEY,
  `NIS` VARCHAR(50) UNIQUE NOT NULL,
  `NISN` VARCHAR(50) DEFAULT '',
  `NIK` VARCHAR(20) DEFAULT NULL,
  `RegistrationNo` VARCHAR(50) DEFAULT NULL,
  `Formasi` VARCHAR(100) NOT NULL DEFAULT '',
  `Kecamatan` VARCHAR(120) NOT NULL DEFAULT '',
  `DesaKelurahan` VARCHAR(120) NOT NULL DEFAULT '',
  `FullName` VARCHAR(150) NOT NULL,
  `ClassID` VARCHAR(50) NOT NULL,
  `ClassName` VARCHAR(100) NOT NULL,
  `Username` VARCHAR(100) NOT NULL,
  `PlainPassword` VARCHAR(100) DEFAULT '',
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `question_banks` (
  `BankID` VARCHAR(50) PRIMARY KEY,
  `BankTitle` VARCHAR(255) NOT NULL,
  `TeacherID` VARCHAR(50) NOT NULL,
  `TeacherName` VARCHAR(150) DEFAULT '',
  `SubjectID` VARCHAR(50) NOT NULL,
  `SubjectName` VARCHAR(150) DEFAULT '',
  `ClassLevel` VARCHAR(10) NOT NULL,
  `Topic` VARCHAR(255) DEFAULT '',
  `LearningObjective` TEXT,
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `questions` (
  `QuestionID` VARCHAR(50) PRIMARY KEY,
  `BankID` VARCHAR(50) NOT NULL,
  `QuestionType` VARCHAR(30) NOT NULL,
  `QuestionText` MEDIUMTEXT,
  `QuestionImageURL` TEXT,
  `ImagePosition` VARCHAR(20) DEFAULT 'bottom',
  `SortOrder` INT DEFAULT 0,
  `Difficulty` VARCHAR(30) DEFAULT 'Sedang',
  `Weight` DOUBLE DEFAULT 1,
  `AnswerKeyJSON` MEDIUMTEXT,
  `ScoringMode` VARCHAR(20) DEFAULT 'PARTIAL',
  `Discussion` MEDIUMTEXT,
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_bank` (`BankID`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `question_options` (
  `OptionID` VARCHAR(50) PRIMARY KEY,
  `QuestionID` VARCHAR(50) NOT NULL,
  `OptionLabel` VARCHAR(20) NOT NULL,
  `OptionText` TEXT,
  `OptionImageURL` TEXT,
  `PairText` TEXT,
  `IsCorrect` VARCHAR(10) DEFAULT 'FALSE',
  INDEX `idx_q` (`QuestionID`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `exams` (
  `ExamID` VARCHAR(50) PRIMARY KEY,
  `ExamTitle` VARCHAR(255) NOT NULL,
  `SubjectID` VARCHAR(50) NOT NULL,
  `SubjectName` VARCHAR(150) DEFAULT '',
  `ClassIDs` TEXT,
  `TeacherID` VARCHAR(50) NOT NULL,
  `TeacherName` VARCHAR(150) DEFAULT '',
  `ExamDate` DATE NOT NULL,
  `StartTime` VARCHAR(10) NOT NULL,
  `EndTime` VARCHAR(10) NOT NULL,
  `DurationMinutes` INT DEFAULT 60,
  `QuestionCount` INT DEFAULT 0,
  `BankID` VARCHAR(50) NOT NULL,
  `SelectionMethod` VARCHAR(20) DEFAULT 'RANDOM',
  `RandomizeQuestions` VARCHAR(10) DEFAULT 'TRUE',
  `RandomizeOptions` VARCHAR(10) DEFAULT 'TRUE',
  `MaxAttempts` INT DEFAULT 1,
  `MaxCheatViolations` INT DEFAULT 0,
  `MinSubmitMinutes` INT DEFAULT 0,
  `ManualExamURL` TEXT NULL,
  `MaxNonEssayScore` DOUBLE DEFAULT 100,
  `Token` VARCHAR(50) DEFAULT '',
  `ShowScore` VARCHAR(10) DEFAULT 'TRUE',
  `ShowDiscussion` VARCHAR(10) DEFAULT 'FALSE',
  `KKM` DOUBLE DEFAULT 75,
  `Status` VARCHAR(20) DEFAULT 'Draft',
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `exam_questions` (
  `ExamQuestionID` VARCHAR(50) PRIMARY KEY,
  `ExamID` VARCHAR(50) NOT NULL,
  `QuestionID` VARCHAR(50) NOT NULL,
  `OrderNumber` INT DEFAULT 1,
  `QuestionSnapshotJSON` LONGTEXT,
  INDEX `idx_exam` (`ExamID`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `exam_participants` (
  `ParticipantID` VARCHAR(50) PRIMARY KEY,
  `ExamID` VARCHAR(50) NOT NULL,
  `StudentID` VARCHAR(50) NOT NULL,
  `NIS` VARCHAR(50) DEFAULT '',
  `StudentName` VARCHAR(150) DEFAULT '',
  `ClassName` VARCHAR(100) DEFAULT '',
  `AttemptNumber` INT DEFAULT 1,
  `StartTime` DATETIME NULL,
  `ServerDeadline` VARCHAR(50) DEFAULT '',
  `SubmitTime` DATETIME NULL,
  `Status` VARCHAR(20) DEFAULT 'IN_PROGRESS',
  `QuestionOrderJSON` MEDIUMTEXT,
  `OptionOrderJSON` MEDIUMTEXT,
  `MonitoringCleared` VARCHAR(10) DEFAULT 'FALSE',
  INDEX `idx_ex_stu` (`ExamID`, `StudentID`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `answers` (
  `AnswerID` VARCHAR(50) PRIMARY KEY,
  `ParticipantID` VARCHAR(50) NOT NULL,
  `ExamID` VARCHAR(50) NOT NULL,
  `StudentID` VARCHAR(50) NOT NULL,
  `QuestionID` VARCHAR(50) NOT NULL,
  `StudentAnswerJSON` LONGTEXT,
  `IsDoubt` VARCHAR(10) DEFAULT 'FALSE',
  `ScoreObtained` DOUBLE DEFAULT 0,
  `MaxScore` DOUBLE DEFAULT 0,
  `IsCorrect` VARCHAR(15) DEFAULT 'FALSE',
  `UpdatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_part_q` (`ParticipantID`, `QuestionID`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `results` (
  `ResultID` VARCHAR(50) PRIMARY KEY,
  `ParticipantID` VARCHAR(50) NOT NULL,
  `ExamID` VARCHAR(50) NOT NULL,
  `StudentID` VARCHAR(50) NOT NULL,
  `NIS` VARCHAR(50) DEFAULT '',
  `StudentName` VARCHAR(150) DEFAULT '',
  `ClassID` VARCHAR(50) DEFAULT '',
  `ClassName` VARCHAR(100) DEFAULT '',
  `TotalScoreObtained` DOUBLE DEFAULT 0,
  `TotalMaxScore` DOUBLE DEFAULT 0,
  `FinalGrade` DOUBLE DEFAULT 0,
  `CorrectCount` INT DEFAULT 0,
  `WrongCount` INT DEFAULT 0,
  `UnansweredCount` INT DEFAULT 0,
  `IsPassed` VARCHAR(30) DEFAULT 'BELUM TUNTAS',
  `SubmitTime` DATETIME NULL,
  INDEX `idx_exam_res` (`ExamID`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `item_analysis` (
  `AnalysisID` VARCHAR(50) PRIMARY KEY,
  `ExamID` VARCHAR(50) NOT NULL,
  `QuestionID` VARCHAR(50) NOT NULL,
  `QuestionNumber` INT DEFAULT 1,
  `QuestionType` VARCHAR(30) DEFAULT '',
  `TotalParticipants` INT DEFAULT 0,
  `FullCorrectCount` INT DEFAULT 0,
  `DifficultyIndexP` DOUBLE DEFAULT 0,
  `DifficultyCategory` VARCHAR(30) DEFAULT '',
  `DiscIndexD` DOUBLE DEFAULT 0,
  `DiscCategory` VARCHAR(30) DEFAULT '',
  `OptionDistributionJSON` MEDIUMTEXT,
  `InactiveDistractors` VARCHAR(255) DEFAULT '-',
  `Recommendation` VARCHAR(50) DEFAULT '',
  `AnalysisNote` TEXT,
  `CalculatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_anl_exam` (`ExamID`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `activity_logs` (
  `LogID` VARCHAR(50) PRIMARY KEY,
  `Timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `UserID` VARCHAR(50) DEFAULT '',
  `Username` VARCHAR(100) DEFAULT '',
  `Role` VARCHAR(20) DEFAULT '',
  `Action` VARCHAR(100) DEFAULT '',
  `Details` TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `cheat_logs` (
  `LogID` VARCHAR(50) PRIMARY KEY,
  `Timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `ExamID` VARCHAR(50) NOT NULL,
  `ParticipantID` VARCHAR(50) NOT NULL,
  `StudentID` VARCHAR(50) NOT NULL,
  `NIS` VARCHAR(50) DEFAULT '',
  `StudentName` VARCHAR(150) DEFAULT '',
  `ClassName` VARCHAR(100) DEFAULT '',
  `ViolationType` VARCHAR(100) DEFAULT 'PINDAH_TAB',
  `ViolationCount` INT DEFAULT 1,
  INDEX `idx_cheat_exam` (`ExamID`)
) ENGINE=InnoDB;

-- Data Default Settings
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
('SCHOOL_NAME', 'KPU KABUPATEN PASANGKAYU'),
('SCHOOL_LOGO', 'uploads/default_logo.svg'),
('SCHOOL_ADDRESS', 'Jl. Ir. Soekarno'),
('PRINCIPAL_NAME', 'M. Alkahfi R. Lidda'),
('PRINCIPAL_NIP', '196805121994031005'),
('ACADEMIC_YEAR', 'Seleksi Badan Ad Hoc'),
('SEMESTER', 'CAT/CBT'),
('TIMEZONE', 'WITA'),
('TOKEN_ENABLED', 'TRUE'),
('SECURITY_ENABLED', 'TRUE'),
('TAMPILKAN_SKOR', 'TRUE');

-- Akun Default Admin (Username: admin | Password: admin123)
INSERT IGNORE INTO `teachers` (`TeacherID`, `NIP`, `FullName`, `Username`, `SubjectIDs`, `Phone`) VALUES
('TCH-ADMIN01', '198501012010011001', 'Administrator CBT', 'admin', 'ALL', '081234567890');

INSERT IGNORE INTO `users` (`UserID`, `Username`, `PasswordHash`, `Role`, `RefID`, `FullName`, `IsActive`) VALUES
('USR-ADMIN01', 'admin', SHA2(CONCAT('admin123', '|CBT_PRO_SECURE_SALT_2026_#99'), 256), 'GURU', 'TCH-ADMIN01', 'Administrator CBT', 'TRUE');

-- Contoh Mata Pelajaran & Kelas Awal
INSERT IGNORE INTO `subjects` (`SubjectID`, `SubjectCode`, `SubjectName`) VALUES
('SUB-001', 'IPA', 'Ilmu Pengetahuan Alam'),
('SUB-002', 'MAT', 'Matematika'),
('SUB-003', 'BIN', 'Bahasa Indonesia'),
('SUB-004', 'BIG', 'Bahasa Inggris'),
('SUB-005', 'INF', 'Informatika');

INSERT IGNORE INTO `classes` (`ClassID`, `ClassName`, `GradeLevel`) VALUES
('CLS-7A', 'VII-A', '7'),
('CLS-7B', 'VII-B', '7'),
('CLS-8A', 'VIII-A', '8'),
('CLS-9A', 'IX-A', '9');

CREATE TABLE IF NOT EXISTS `rooms` (
  `RoomID` VARCHAR(50) PRIMARY KEY,
  `RoomName` VARCHAR(100) NOT NULL,
  `ClassIDs` TEXT,
  `Capacity` INT DEFAULT 40,
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `supervisors` (
  `SupervisorID` VARCHAR(50) PRIMARY KEY,
  `FullName` VARCHAR(150) NOT NULL,
  `Username` VARCHAR(100) NOT NULL,
  `RoomID` VARCHAR(50) DEFAULT '',
  `RoomName` VARCHAR(100) DEFAULT 'Semua Ruang',
  `Phone` VARCHAR(50) DEFAULT '',
  `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;




-- Hak akses granular Operator (CAT/CBT KPU v5.5)
-- CAT/CBT KPU Pasangkayu v5.5: granular operator permissions
CREATE TABLE IF NOT EXISTS role_permissions (
  RoleName VARCHAR(30) NOT NULL,
  PermissionKey VARCHAR(100) NOT NULL,
  IsAllowed TINYINT(1) NOT NULL DEFAULT 0,
  UpdatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (RoleName, PermissionKey)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- INSERT IGNORE preserves permission choices already saved in the application.
INSERT IGNORE INTO role_permissions (RoleName, PermissionKey, IsAllowed) VALUES
('OPERATOR','dashboard.view',1),
('OPERATOR','settings.admin.view',0),
('OPERATOR','settings.admin.create',0),
('OPERATOR','settings.admin.edit',0),
('OPERATOR','settings.admin.delete',0),
('OPERATOR','settings.identity.view',0),
('OPERATOR','settings.identity.update',0),
('OPERATOR','participants.view',1),
('OPERATOR','participants.create',0),
('OPERATOR','participants.edit',0),
('OPERATOR','participants.delete',0),
('OPERATOR','participants.import',0),
('OPERATOR','territory.view',1),
('OPERATOR','territory.create',0),
('OPERATOR','territory.edit',0),
('OPERATOR','territory.delete',0),
('OPERATOR','rooms.view',1),
('OPERATOR','rooms.create',0),
('OPERATOR','rooms.edit',0),
('OPERATOR','rooms.delete',0),
('OPERATOR','rooms.staff.create',0),
('OPERATOR','rooms.staff.edit',0),
('OPERATOR','rooms.staff.delete',0),
('OPERATOR','materials.view',0),
('OPERATOR','materials.create',0),
('OPERATOR','materials.edit',0),
('OPERATOR','materials.delete',0),
('OPERATOR','questionbank.view',0),
('OPERATOR','questionbank.create',0),
('OPERATOR','questionbank.edit',0),
('OPERATOR','questionbank.delete',0),
('OPERATOR','questions.view',0),
('OPERATOR','questions.create',0),
('OPERATOR','questions.edit',0),
('OPERATOR','questions.delete',0),
('OPERATOR','questions.import',0),
('OPERATOR','questions.export',0),
('OPERATOR','schedule.view',1),
('OPERATOR','schedule.create',0),
('OPERATOR','schedule.edit',0),
('OPERATOR','schedule.delete',0),
('OPERATOR','monitoring.view',1),
('OPERATOR','monitoring.reset_login',0),
('OPERATOR','monitoring.add_time',0),
('OPERATOR','monitoring.force_submit',0),
('OPERATOR','monitoring.manage_logs',0),
('OPERATOR','results.view',1),
('OPERATOR','results.grade',0),
('OPERATOR','results.export',0),
('OPERATOR','results.print',1),
('OPERATOR','results.analysis',0),
('OPERATOR','results.manage_reports',0),
('OPERATOR','security.token.view',0),
('OPERATOR','security.token.manage',0);
