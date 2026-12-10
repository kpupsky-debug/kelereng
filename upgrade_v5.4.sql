-- Migrasi hak akses akun Admin / Operator CAT KPU
USE `cbt_pro`;
ALTER TABLE `teachers` ADD COLUMN `AccessRole` VARCHAR(20) NOT NULL DEFAULT 'OPERATOR';
UPDATE `teachers` SET `AccessRole`='SUPER_ADMIN' WHERE LOWER(`Username`)='admin' OR UPPER(TRIM(COALESCE(`SubjectIDs`,'')))='ALL';
