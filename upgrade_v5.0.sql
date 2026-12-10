-- ============================================================================
-- MIGRASI DATABASE CBT PRO OFFLINE XAMPP v4.2 -> v4.3
-- Jalankan di phpMyAdmin pada database `cbt_pro` jika memperbarui instalasi lama.
-- (api.php juga menjalankan pengecekan kolom otomatis saat dibuka)
-- ============================================================================
USE `cbt_pro`;

ALTER TABLE `questions`
  ADD COLUMN IF NOT EXISTS `ImagePosition` VARCHAR(20) DEFAULT 'bottom' AFTER `QuestionImageURL`,
  ADD COLUMN IF NOT EXISTS `SortOrder` INT DEFAULT 0 AFTER `ImagePosition`;

ALTER TABLE `exams`
  ADD COLUMN IF NOT EXISTS `MaxCheatViolations` INT DEFAULT 0 AFTER `MaxAttempts`,
  ADD COLUMN IF NOT EXISTS `MinSubmitMinutes` INT DEFAULT 0 AFTER `MaxCheatViolations`,
  ADD COLUMN IF NOT EXISTS `ManualExamURL` TEXT NULL AFTER `MinSubmitMinutes`,
  ADD COLUMN IF NOT EXISTS `MaxNonEssayScore` DOUBLE DEFAULT 100 AFTER `ManualExamURL`;

ALTER TABLE `exam_participants`
  ADD COLUMN IF NOT EXISTS `MonitoringCleared` VARCHAR(10) DEFAULT 'FALSE' AFTER `OptionOrderJSON`;

ALTER TABLE `students`
  ADD COLUMN IF NOT EXISTS `PlainPassword` VARCHAR(100) DEFAULT '' AFTER `Username`;
ALTER TABLE `classes`
  ADD COLUMN IF NOT EXISTS `Major` VARCHAR(120) DEFAULT '' AFTER `GradeLevel`;
