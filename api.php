<?php
/**
 * ============================================================================
 * CBT PRO — API BACKEND OFFLINE (PHP 8.x Native + MySQL)
 * Mendukung 100% fitur CBT Pro:
 * - Kelas 1-12, Zona Waktu WIB/WITA/WIT, Single-Login & Reset Login
 * - 5 Jenis Soal: PG, PGK, Menjodohkan, Benar/Salah, Essay (Manual)
 * - Impor Word (.docx) + Ekstraksi Gambar Lokal + Konversi Math Equation (oMath -> LaTeX)
 * - Deteksi Kecurangan Pindah Tab, Monitoring Real-Time, Analisis Butir Soal 27%
 * ============================================================================
 */
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Referrer-Policy: same-origin');
require_once __DIR__ . '/config.php';

getAppTimezoneConfig();
ensureKpuSchema();

$rawBody = file_get_contents('php://input');
$req = json_decode($rawBody, true);
if (!is_array($req) || empty($req['action'])) {
    echo json_encode(['success' => false, 'message' => 'Permintaan API tidak valid.']);
    exit;
}

$action = $req['action'];
$args = $req['args'] ?? [];

try {
    // Otorisasi granular berbasis menu + tindakan. Berlaku di backend pada setiap request.
    $permissionKey = permissionForApiAction($action, $args);
    if ($permissionKey !== null && !in_array($action, ['getPermissionMatrix','savePermissionMatrix'], true)) {
        $authToken = (string)($args[0] ?? '');
        $authSession = requireAuth($authToken, ['GURU']);
        if (empty($authSession['IsProctor'])) {
            $GLOBALS['CURRENT_PERMISSION_KEY'] = $permissionKey;
            assertPermission($authSession, $permissionKey);
        }
    }
    switch ($action) {
        case 'getPublicSettings': echo json_encode(getPublicSettings()); break;
        case 'getAnnouncement': echo json_encode(getAnnouncement($args[0] ?? '')); break;
        case 'saveAnnouncement': echo json_encode(saveAnnouncement($args[0] ?? '', $args[1] ?? [])); break;
        case 'loginUser': echo json_encode(loginUser($args[0] ?? [])); break;
        case 'validateSessionToken': echo json_encode(validateSessionToken($args[0] ?? '')); break;
        case 'logoutUser': echo json_encode(logoutUser($args[0] ?? '')); break;
        case 'resetStudentLogin': echo json_encode(resetStudentLogin($args[0] ?? '', $args[1] ?? '')); break;
        case 'setStudentActive': echo json_encode(setStudentActive($args[0] ?? '', $args[1] ?? '', (bool)($args[2] ?? false))); break;
        case 'saveSelectionLevel': echo json_encode(saveSelectionLevel($args[0] ?? '', $args[1] ?? '', $args[2] ?? '')); break;
        case 'deleteSelectionLevel': echo json_encode(deleteSelectionLevel($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveWorkArea': echo json_encode(saveWorkArea($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteWorkArea': echo json_encode(deleteWorkArea($args[0] ?? '', $args[1] ?? '')); break;
        case 'grantParticipantExtraTime': echo json_encode(grantParticipantExtraTime($args[0] ?? '', $args[1] ?? '', (int)($args[2] ?? 0), $args[3] ?? '')); break;
        case 'forceSubmitParticipant': echo json_encode(forceSubmitParticipant($args[0] ?? '', $args[1] ?? '', $args[2] ?? '')); break;
        case 'clearLoginHistory': echo json_encode(clearLoginHistory($args[0] ?? '', $args[1] ?? '', $args[2] ?? '')); break;
        case 'clearExamReports': echo json_encode(clearExamReports($args[0] ?? '', $args[1] ?? '')); break;
        case 'resetStudentPasswords': echo json_encode(resetStudentPasswords($args[0] ?? '', $args[1] ?? '')); break;
        case 'resetExamCheatViolations': echo json_encode(resetExamCheatViolations($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveSchoolSettings': echo json_encode(saveSchoolSettings($args[0] ?? '', $args[1] ?? [])); break;
        case 'getTeacherDashboardBundle': echo json_encode(getTeacherDashboardBundle($args[0] ?? '')); break;
        case 'getPermissionMatrix': echo json_encode(getPermissionMatrix($args[0] ?? '')); break;
        case 'savePermissionMatrix': echo json_encode(savePermissionMatrix($args[0] ?? '', $args[1] ?? [])); break;
        case 'saveTeacher': echo json_encode(saveTeacher($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteTeacher': echo json_encode(deleteTeacher($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveSubject': echo json_encode(saveSubject($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteSubject': echo json_encode(deleteSubject($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveClass': echo json_encode(saveClass($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteClass': echo json_encode(deleteClass($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveStudent': echo json_encode(saveStudent($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteStudent': echo json_encode(deleteStudent($args[0] ?? '', $args[1] ?? '')); break;
        case 'importStudentsBatch': echo json_encode(importStudentsBatch($args[0] ?? '', $args[1] ?? [])); break;
        case 'saveQuestionBank': echo json_encode(saveQuestionBank($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteQuestionBank': echo json_encode(deleteQuestionBank($args[0] ?? '', $args[1] ?? '')); break;
        case 'getQuestionsByFilter': echo json_encode(getQuestionsByFilter($args[0] ?? '', $args[1] ?? [])); break;
        case 'saveQuestionItem': echo json_encode(saveQuestionItem($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteQuestionItem': echo json_encode(deleteQuestionItem($args[0] ?? '', $args[1] ?? '')); break;
        case 'moveQuestionToBank': echo json_encode(moveQuestionToBank($args[0] ?? '', $args[1] ?? '', $args[2] ?? '')); break;
        case 'generateOfficialWordTemplate': echo json_encode(generateOfficialWordTemplate($args[0] ?? '')); break;
        case 'parseWordDocumentForPreview': echo json_encode(parseWordDocumentForPreview($args[0] ?? '', $args[1] ?? [])); break;
        case 'commitWordImportQuestions': echo json_encode(commitWordImportQuestions($args[0] ?? '', $args[1] ?? '', $args[2] ?? [])); break;
        case 'saveExam': echo json_encode(saveExam($args[0] ?? '', $args[1] ?? [])); break;
        case 'getExamSelectedQuestionIds': echo json_encode(getExamSelectedQuestionIds($args[0] ?? '', $args[1] ?? '')); break;
        case 'deleteExam': echo json_encode(deleteExam($args[0] ?? '', $args[1] ?? '')); break;
        case 'getStudentDashboardBundle': echo json_encode(getStudentDashboardBundle($args[0] ?? '')); break;
        case 'startOrResumeExam': echo json_encode(startOrResumeExam($args[0] ?? '', $args[1] ?? '', $args[2] ?? '')); break;
        case 'saveStudentAnswer': echo json_encode(saveStudentAnswer($args[0] ?? '', $args[1] ?? [])); break;
        case 'submitStudentExam': echo json_encode(submitStudentExam($args[0] ?? '', $args[1] ?? '', (bool)($args[2] ?? false))); break;
        case 'getParticipantResultDetail': echo json_encode(getParticipantResultDetail($args[0] ?? '', $args[1] ?? '')); break;
        case 'calculateExamItemAnalysis': echo json_encode(calculateExamItemAnalysis($args[0] ?? '', $args[1] ?? '')); break;
        case 'getAnalysisBySubject': echo json_encode(getAnalysisBySubject($args[0] ?? '', $args[1] ?? '')); break;
        case 'recordCheatViolation': echo json_encode(recordCheatViolation($args[0] ?? '', $args[1] ?? [])); break;
        case 'getExamMonitoringData': echo json_encode(getExamMonitoringData($args[0] ?? '', $args[1] ?? '')); break;
        case 'getExamEssayAnswers': echo json_encode(getExamEssayAnswers($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveEssayScores': echo json_encode(saveEssayScores($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteStudentsByClass': echo json_encode(deleteStudentsByClass($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveRoom': echo json_encode(saveRoom($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteRoom': echo json_encode(deleteRoom($args[0] ?? '', $args[1] ?? '')); break;
        case 'saveSupervisor': echo json_encode(saveSupervisor($args[0] ?? '', $args[1] ?? [])); break;
        case 'deleteSupervisor': echo json_encode(deleteSupervisor($args[0] ?? '', $args[1] ?? '')); break;
        case 'getTokenStatus': echo json_encode(getTokenStatus($args[0] ?? '')); break;
        case 'setTokenConfig': echo json_encode(setTokenConfig($args[0] ?? '', $args[1] ?? [])); break;
        default:
            echo json_encode(['success' => false, 'message' => 'Fungsi tidak ditemukan: ' . $action]);
    }
} catch (Throwable $e) {
    // Detail teknis dicatat di log server; jangan bocorkan SQL/struktur internal ke klien.
    if ($e instanceof PDOException) {
        error_log('[CAT CBT DB] ' . $e->getMessage());
        $publicMessage = 'Terjadi kesalahan pada penyimpanan data. Periksa konfigurasi database atau hubungi administrator.';
    } else {
        $publicMessage = $e->getMessage();
    }
    http_response_code(200);
    echo json_encode(['success' => false, 'message' => $publicMessage], JSON_UNESCAPED_UNICODE);
}
exit;

/* ============================================================================
 * 1. AUTENTIKASI, SESI & RESET LOGIN
 * ============================================================================ */




function ensureKpuSchema(): void {
    $db = getDB();
    $db->exec("CREATE TABLE IF NOT EXISTS selection_levels (LevelID VARCHAR(50) PRIMARY KEY, LevelName VARCHAR(100) NOT NULL UNIQUE, CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
    $db->exec("CREATE TABLE IF NOT EXISTS work_areas (AreaID VARCHAR(50) PRIMARY KEY, AreaName VARCHAR(150) NOT NULL UNIQUE, CreatedAt DATETIME DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB");
    try { $db->exec("ALTER TABLE classes MODIFY GradeLevel VARCHAR(100) NOT NULL"); } catch (Throwable $e) {}
    $columns = [
        'NIK' => "ALTER TABLE students ADD COLUMN NIK VARCHAR(20) NULL AFTER NISN",
        'RegistrationNo' => "ALTER TABLE students ADD COLUMN RegistrationNo VARCHAR(50) NULL AFTER NIK",
        'Formasi' => "ALTER TABLE students ADD COLUMN Formasi VARCHAR(100) NOT NULL DEFAULT ''",
        'Kecamatan' => "ALTER TABLE students ADD COLUMN Kecamatan VARCHAR(120) NOT NULL DEFAULT ''",
        'DesaKelurahan' => "ALTER TABLE students ADD COLUMN DesaKelurahan VARCHAR(120) NOT NULL DEFAULT ''"
    ];
    foreach ($columns as $col => $ddl) {
        $q = $db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='students' AND COLUMN_NAME=?");
        $q->execute([$col]);
        if (!(int)$q->fetchColumn()) $db->exec($ddl);
    }
    try { $db->exec("UPDATE students SET RegistrationNo=NIS WHERE RegistrationNo IS NULL OR RegistrationNo=''"); } catch (Throwable $e) {}
    foreach (['SessionLocked' => "ALTER TABLE exam_participants ADD COLUMN SessionLocked VARCHAR(10) NOT NULL DEFAULT 'FALSE'", 'LockReason' => "ALTER TABLE exam_participants ADD COLUMN LockReason VARCHAR(255) NOT NULL DEFAULT ''"] as $col => $ddl) {
        $q=$db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='exam_participants' AND COLUMN_NAME=?");
        $q->execute([$col]); if (!(int)$q->fetchColumn()) $db->exec($ddl);
    }
    $db->exec("INSERT INTO settings(setting_key,setting_value) VALUES
      ('SCHOOL_NAME','KPU KABUPATEN PASANGKAYU'),
      ('SCHOOL_ADDRESS','Jl. Ir. Soekarno'),
      ('PRINCIPAL_NAME','M. Alkahfi R. Lidda'),
      ('ACADEMIC_YEAR','Seleksi Badan Ad Hoc'),
      ('SEMESTER','CAT/CBT'),
      ('TAMPILKAN_SKOR','TRUE'),
      ('TOKEN_ENABLED','TRUE'),('SECURITY_ENABLED','TRUE')
      ON DUPLICATE KEY UPDATE setting_value=IF(setting_key IN ('SCHOOL_NAME','SCHOOL_ADDRESS','PRINCIPAL_NAME'),VALUES(setting_value),setting_value)");
}

function ensureMaxCheatColumn(): void {
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        $chk = getDB()->query("SHOW COLUMNS FROM exams LIKE 'MaxCheatViolations'")->fetch();
        if (!$chk) {
            getDB()->exec("ALTER TABLE exams ADD COLUMN MaxCheatViolations INT DEFAULT 0 AFTER MaxAttempts");
        }
        $chk2 = getDB()->query("SHOW COLUMNS FROM exams LIKE 'MinSubmitMinutes'")->fetch();
        if (!$chk2) {
            getDB()->exec("ALTER TABLE exams ADD COLUMN MinSubmitMinutes INT DEFAULT 0 AFTER MaxCheatViolations");
        }
        $chk3 = getDB()->query("SHOW COLUMNS FROM exams LIKE 'ManualExamURL'")->fetch();
        if (!$chk3) getDB()->exec("ALTER TABLE exams ADD COLUMN ManualExamURL TEXT NULL AFTER MinSubmitMinutes");
        $chk4 = getDB()->query("SHOW COLUMNS FROM exams LIKE 'MaxNonEssayScore'")->fetch();
        if (!$chk4) getDB()->exec("ALTER TABLE exams ADD COLUMN MaxNonEssayScore DOUBLE DEFAULT 100 AFTER ManualExamURL");
        $chk5 = getDB()->query("SHOW COLUMNS FROM questions LIKE 'ImagePosition'")->fetch();
        if (!$chk5) getDB()->exec("ALTER TABLE questions ADD COLUMN ImagePosition VARCHAR(20) DEFAULT 'bottom' AFTER QuestionImageURL");
        $chk6 = getDB()->query("SHOW COLUMNS FROM exam_participants LIKE 'MonitoringCleared'")->fetch();
        if (!$chk6) getDB()->exec("ALTER TABLE exam_participants ADD COLUMN MonitoringCleared VARCHAR(10) DEFAULT 'FALSE' AFTER OptionOrderJSON");
        $chk7 = getDB()->query("SHOW COLUMNS FROM questions LIKE 'SortOrder'")->fetch();
        if (!$chk7) getDB()->exec("ALTER TABLE questions ADD COLUMN SortOrder INT DEFAULT 0 AFTER ImagePosition");
        $chk8 = getDB()->query("SHOW COLUMNS FROM students LIKE 'PlainPassword'")->fetch();
        if (!$chk8) getDB()->exec("ALTER TABLE students ADD COLUMN PlainPassword VARCHAR(100) DEFAULT '' AFTER Username");
        $chk9 = getDB()->query("SHOW COLUMNS FROM classes LIKE 'Major'")->fetch();
        if (!$chk9) getDB()->exec("ALTER TABLE classes ADD COLUMN Major VARCHAR(120) DEFAULT '' AFTER GradeLevel");
        getDB()->exec("CREATE TABLE IF NOT EXISTS `rooms` (
            `RoomID` VARCHAR(50) PRIMARY KEY,
            `RoomName` VARCHAR(100) NOT NULL,
            `ClassIDs` TEXT,
            `Capacity` INT DEFAULT 40,
            `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");
        getDB()->exec("CREATE TABLE IF NOT EXISTS `supervisors` (
            `SupervisorID` VARCHAR(50) PRIMARY KEY,
            `FullName` VARCHAR(150) NOT NULL,
            `Username` VARCHAR(100) NOT NULL,
            `RoomID` VARCHAR(50) DEFAULT '',
            `RoomName` VARCHAR(100) DEFAULT 'Semua Ruang',
            `Phone` VARCHAR(50) DEFAULT '',
            `CreatedAt` DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");
    } catch (Throwable $e) {}
}

function permissionCatalog(): array {
    return [
        'dashboard' => ['label'=>'Dashboard Monitoring','icon'=>'fa-chart-pie','items'=>[
            'dashboard.view'=>'Melihat dashboard monitoring']],
        'settings_admin' => ['label'=>'Pengaturan Admin','icon'=>'fa-user-shield','items'=>[
            'settings.admin.view'=>'Melihat daftar Admin','settings.admin.create'=>'Menambah Admin','settings.admin.edit'=>'Mengubah Admin','settings.admin.delete'=>'Menghapus Admin']],
        'settings_identity' => ['label'=>'Identitas Instansi','icon'=>'fa-building-columns','items'=>[
            'settings.identity.view'=>'Melihat identitas instansi','settings.identity.update'=>'Mengubah identitas instansi']],
        'participants' => ['label'=>'Peserta Seleksi','icon'=>'fa-users','items'=>[
            'participants.view'=>'Melihat data peserta','participants.create'=>'Menambah peserta','participants.edit'=>'Mengubah peserta','participants.delete'=>'Menghapus peserta','participants.import'=>'Impor peserta']],
        'territory' => ['label'=>'Wilayah Kerja','icon'=>'fa-map-location-dot','items'=>[
            'territory.view'=>'Melihat wilayah kerja','territory.create'=>'Menambah wilayah kerja','territory.edit'=>'Mengubah wilayah kerja','territory.delete'=>'Menghapus wilayah kerja']],
        'rooms' => ['label'=>'Ruang & Panitia','icon'=>'fa-building-user','items'=>[
            'rooms.view'=>'Melihat ruang dan panitia','rooms.create'=>'Menambah ruang','rooms.edit'=>'Mengubah ruang','rooms.delete'=>'Menghapus ruang','rooms.staff.create'=>'Menambah akun panitia ruang','rooms.staff.edit'=>'Mengubah akun panitia ruang','rooms.staff.delete'=>'Menghapus akun panitia ruang']],
        'materials' => ['label'=>'Materi Uji','icon'=>'fa-book','items'=>[
            'materials.view'=>'Melihat materi uji','materials.create'=>'Menambah materi uji','materials.edit'=>'Mengubah materi uji','materials.delete'=>'Menghapus materi uji']],
        'questionbank' => ['label'=>'Bank Soal','icon'=>'fa-folder-tree','items'=>[
            'questionbank.view'=>'Melihat bank soal','questionbank.create'=>'Menambah bank soal','questionbank.edit'=>'Mengubah bank soal','questionbank.delete'=>'Menghapus bank soal']],
        'questions' => ['label'=>'Editor & Impor Soal','icon'=>'fa-list-check','items'=>[
            'questions.view'=>'Melihat daftar soal','questions.create'=>'Menambah soal','questions.edit'=>'Mengubah / memindahkan soal','questions.delete'=>'Menghapus soal','questions.import'=>'Impor soal Word','questions.export'=>'Ekspor bank / daftar soal']],
        'schedule' => ['label'=>'Jadwal CAT','icon'=>'fa-calendar-days','items'=>[
            'schedule.view'=>'Melihat jadwal CAT','schedule.create'=>'Membuat jadwal CAT','schedule.edit'=>'Mengubah jadwal CAT','schedule.delete'=>'Menghapus jadwal CAT']],
        'monitoring' => ['label'=>'Monitoring & Kontrol Sesi','icon'=>'fa-shield-halved','items'=>[
            'monitoring.view'=>'Melihat monitoring peserta','monitoring.reset_login'=>'Reset login / buka kunci sesi','monitoring.add_time'=>'Menambah waktu khusus','monitoring.force_submit'=>'Paksa selesai (force submit)','monitoring.manage_logs'=>'Mengelola log pelanggaran']],
        'results' => ['label'=>'Hasil Seleksi & Analisis','icon'=>'fa-award','items'=>[
            'results.view'=>'Melihat hasil seleksi','results.grade'=>'Menilai jawaban essay','results.export'=>'Ekspor hasil seleksi','results.print'=>'Mencetak rekap / Berita Acara','results.analysis'=>'Melihat analisis hasil','results.manage_reports'=>'Menghapus / membersihkan laporan hasil']],
        'security' => ['label'=>'Token & Keamanan','icon'=>'fa-key','items'=>[
            'security.token.view'=>'Melihat status token','security.token.manage'=>'Mengatur token dan keamanan ujian']],
    ];
}

function defaultOperatorPermissions(): array {
    return ['dashboard.view','participants.view','territory.view','rooms.view','schedule.view','monitoring.view','results.view','results.print'];
}

function ensurePermissionSchema(): void {
    static $ready = false;
    if ($ready) return;
    $db = getDB();
    $db->exec("CREATE TABLE IF NOT EXISTS role_permissions (
        RoleName VARCHAR(30) NOT NULL,
        PermissionKey VARCHAR(100) NOT NULL,
        IsAllowed TINYINT(1) NOT NULL DEFAULT 0,
        UpdatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (RoleName, PermissionKey)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $insert = $db->prepare("INSERT IGNORE INTO role_permissions (RoleName, PermissionKey, IsAllowed) VALUES ('OPERATOR', ?, ?)");
    $defaults = defaultOperatorPermissions();
    foreach (permissionCatalog() as $group) foreach ($group['items'] as $key=>$label) $insert->execute([$key, in_array($key,$defaults,true) ? 1 : 0]);
    $ready = true;
}

function getRolePermissions(string $role='OPERATOR'): array {
    ensurePermissionSchema();
    if ($role === 'SUPER_ADMIN') {
        $all=[]; foreach(permissionCatalog() as $g) foreach($g['items'] as $k=>$v) $all[$k]=true; return $all;
    }
    $rows=getDB()->query("SELECT PermissionKey, IsAllowed FROM role_permissions WHERE RoleName='OPERATOR'")->fetchAll();
    $map=[]; foreach($rows as $r) $map[$r['PermissionKey']]=(bool)$r['IsAllowed'];
    return $map;
}

function assertPermission(array $session, string $permissionKey): void {
    if (($session['AccessRole'] ?? '') === 'SUPER_ADMIN' || !empty($session['IsAdmin'])) return;
    if (($session['Role'] ?? '') !== 'GURU' || !empty($session['IsProctor'])) throw new Exception('Akses ditolak.');
    $permissions=getRolePermissions('OPERATOR');
    if (empty($permissions[$permissionKey])) throw new Exception('Akses ditolak: kewenangan "'.$permissionKey.'" belum diberikan kepada Operator.');
}

function permissionForApiAction(string $action, array $args): ?string {
    $payload = is_array($args[1] ?? null) ? $args[1] : [];
    $map = [
            'saveTeacher'=>!empty($payload['TeacherID'])?'settings.admin.edit':'settings.admin.create', 'deleteTeacher'=>'settings.admin.delete',
        'saveSchoolSettings'=>'settings.identity.update',
        'saveStudent'=>!empty($payload['StudentID'])?'participants.edit':'participants.create', 'setStudentActive'=>'participants.edit', 'deleteStudent'=>'participants.delete','importStudentsBatch'=>'participants.import','deleteStudentsByClass'=>'participants.delete',
        'saveClass'=>!empty($payload['ClassID'])?'territory.edit':'territory.create','deleteClass'=>'territory.delete','saveSelectionLevel'=>!empty($args[2])?'territory.edit':'territory.create','deleteSelectionLevel'=>'territory.delete','saveWorkArea'=>!empty($payload['AreaID'])?'territory.edit':'territory.create','deleteWorkArea'=>'territory.delete',
        'saveRoom'=>!empty($payload['RoomID'])?'rooms.edit':'rooms.create','deleteRoom'=>'rooms.delete','saveSupervisor'=>!empty($payload['SupervisorID'])?'rooms.staff.edit':'rooms.staff.create','deleteSupervisor'=>'rooms.staff.delete',
        'saveSubject'=>!empty($payload['SubjectID'])?'materials.edit':'materials.create','deleteSubject'=>'materials.delete',
        'saveQuestionBank'=>!empty($payload['BankID'])?'questionbank.edit':'questionbank.create','deleteQuestionBank'=>'questionbank.delete',
        'getQuestionsByFilter'=>'questions.view','saveQuestionItem'=>!empty($payload['QuestionID'])?'questions.edit':'questions.create','deleteQuestionItem'=>'questions.delete','moveQuestionToBank'=>'questions.edit','generateOfficialWordTemplate'=>'questions.import','parseWordDocumentForPreview'=>'questions.import','commitWordImportQuestions'=>'questions.import',
        'saveExam'=>!empty($payload['ExamID'])?'schedule.edit':'schedule.create','deleteExam'=>'schedule.delete','getExamSelectedQuestionIds'=>'schedule.view',
        'saveAnnouncement'=>'schedule.edit','getAnnouncement'=>'schedule.view',
        'getExamMonitoringData'=>'monitoring.view','resetStudentLogin'=>'monitoring.reset_login','resetStudentPasswords'=>'monitoring.reset_login','grantParticipantExtraTime'=>'monitoring.add_time','forceSubmitParticipant'=>'monitoring.force_submit','resetExamCheatViolations'=>'monitoring.manage_logs','clearLoginHistory'=>'monitoring.manage_logs',
        'getExamEssayAnswers'=>'results.view','getParticipantResultDetail'=>'results.view','saveEssayScores'=>'results.grade','calculateExamItemAnalysis'=>'results.analysis','getAnalysisBySubject'=>'results.analysis','clearExamReports'=>'results.manage_reports',
        'getTokenStatus'=>'security.token.view','setTokenConfig'=>'security.token.manage'
    ];
    return $map[$action] ?? null;
}

function getPermissionMatrix(string $token): array {
    $session=requireAuth($token,['GURU']);
    if (($session['AccessRole'] ?? '') !== 'SUPER_ADMIN') throw new Exception('Hanya Super Admin yang dapat melihat pengaturan hak akses.');
    return ['success'=>true,'catalog'=>permissionCatalog(),'permissions'=>getRolePermissions('OPERATOR')];
}

function savePermissionMatrix(string $token, array $payload): array {
    $session=requireAuth($token,['GURU']);
    if (($session['AccessRole'] ?? '') !== 'SUPER_ADMIN') throw new Exception('Hanya Super Admin yang dapat mengubah hak akses.');
    ensurePermissionSchema();
    $submitted=$payload['permissions'] ?? [];
    if (!is_array($submitted)) throw new Exception('Format matriks hak akses tidak valid.');
    $valid=[]; foreach(permissionCatalog() as $g) foreach($g['items'] as $k=>$v) $valid[$k]=true;
    $db=getDB(); $db->beginTransaction();
    try {
        $st=$db->prepare("INSERT INTO role_permissions (RoleName,PermissionKey,IsAllowed) VALUES ('OPERATOR',?,?) ON DUPLICATE KEY UPDATE IsAllowed=VALUES(IsAllowed)");
        foreach($valid as $key=>$unused) { $v=$submitted[$key] ?? false; $allowed=($v === true || $v === 1 || $v === '1'); $st->execute([$key, $allowed ? 1 : 0]); }
        $db->commit();
    } catch(Throwable $e) { if($db->inTransaction())$db->rollBack(); throw $e; }
    logActivity($session,'UPDATE_ROLE_PERMISSIONS','Memperbarui matriks kewenangan Operator');
    return ['success'=>true,'message'=>'Kewenangan Operator berhasil disimpan.','permissions'=>getRolePermissions('OPERATOR')];
}

function ensureAccessRoleColumn(): void {
    $db = getDB();
    ensurePermissionSchema();
    try {
        $check = $db->query("SHOW COLUMNS FROM teachers LIKE 'AccessRole'")->fetch();
        if (!$check) $db->exec("ALTER TABLE teachers ADD COLUMN AccessRole VARCHAR(20) NOT NULL DEFAULT 'OPERATOR'");
        $db->exec("UPDATE teachers SET AccessRole='SUPER_ADMIN' WHERE (LOWER(Username)='admin' OR UPPER(TRIM(COALESCE(SubjectIDs,'')))='ALL') AND AccessRole='OPERATOR'");
    } catch (Throwable $e) {
        throw new Exception('Gagal menyiapkan kolom hak akses. Jalankan upgrade_v5.5.sql atau periksa hak ALTER database.');
    }
}

function getTeacherScope(array $session): array {
    $isAdmin = !empty($session['IsAdmin']) || (($session['AccessRole'] ?? '') === 'SUPER_ADMIN');
    if ($isAdmin) return ['isAdmin' => true, 'subjectIds' => []];
    $raw = trim((string)($session['SubjectIDs'] ?? ''));
    if (strtoupper($raw) === 'ALL') return ['isAdmin' => true, 'subjectIds' => []];
    $ids = array_values(array_filter(array_map('trim', explode(',', $raw))));
    return ['isAdmin' => false, 'subjectIds' => $ids];
}

function requireAdmin(array $session): void {
    $sc = getTeacherScope($session);
    if (!$sc['isAdmin']) {
        $permissionKey = $GLOBALS['CURRENT_PERMISSION_KEY'] ?? null;
        if ($permissionKey) { assertPermission($session, $permissionKey); return; }
        throw new Exception('Akses Ditolak: Fitur ini hanya untuk Administrator.');
    }
}

function assertSubjectAllowed(array $session, string $subjectId): void {
    $sc = getTeacherScope($session);
    if ($sc['isAdmin']) return;
    if (!$subjectId || !in_array($subjectId, $sc['subjectIds'], true)) {
        throw new Exception('Akses Ditolak: Anda hanya dapat mengelola mata pelajaran yang Anda ampu.');
    }
}

function isTrueFlag($val): bool {
    if ($val === true || $val === 1) return true;
    if ($val === false || $val === 0 || $val === null) return false;
    return in_array(strtoupper(trim((string)$val)), ['TRUE', '1', 'YES', 'ON'], true);
}

function requireAuth(string $token, array $allowedRoles = []): array {
    if (!$token) throw new Exception('Sesi tidak ditemukan. Silakan login kembali.');
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM user_sessions WHERE token = ? AND expires_at > NOW() LIMIT 1");
    $stmt->execute([$token]);
    $row = $stmt->fetch();
    if (!$row) throw new Exception('Sesi Anda telah berakhir. Silakan login kembali.');

    $newExp = date('Y-m-d H:i:s', time() + SESSION_TTL);
    $db->prepare("UPDATE user_sessions SET expires_at = ? WHERE token = ?")->execute([$newExp, $token]);

    ensurePermissionSchema();
    $session = json_decode($row['session_json'], true);
    // Sinkronkan peran dari database pada setiap request agar perubahan/downgrade
    // hak akses berlaku segera, bukan menunggu sesi login berakhir.
    if (($session['Role'] ?? '') === 'GURU' && empty($session['IsProctor'])) {
        $roleStmt = $db->prepare("SELECT AccessRole, SubjectIDs, Username FROM teachers WHERE TeacherID=? LIMIT 1");
        $roleStmt->execute([$session['RefID'] ?? '']);
        $currentRole = $roleStmt->fetch();
        if ($currentRole) {
            $session['AccessRole'] = strtoupper((string)($currentRole['AccessRole'] ?? 'OPERATOR'));
            $session['SubjectIDs'] = trim((string)($currentRole['SubjectIDs'] ?? ''));
            if (strtolower((string)$currentRole['Username']) === 'admin' || strtoupper($session['SubjectIDs']) === 'ALL') $session['AccessRole'] = 'SUPER_ADMIN';
            $session['IsAdmin'] = ($session['AccessRole'] === 'SUPER_ADMIN');
            $db->prepare("UPDATE user_sessions SET session_json=? WHERE token=?")->execute([json_encode($session, JSON_UNESCAPED_UNICODE), $token]);
        } else {
            $session['AccessRole'] = 'OPERATOR';
            $session['IsAdmin'] = false;
        }
    }
    if (!empty($allowedRoles) && !in_array($session['Role'], $allowedRoles, true)) {
        throw new Exception('Akses Ditolak: Anda tidak memiliki izin untuk fitur ini.');
    }
    return $session;
}

function getPublicSettings(): array {
    $rows = getDB()->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
    $map = [];
    foreach ($rows as $r) $map[$r['setting_key']] = $r['setting_value'];
    return [
        'SCHOOL_NAME'    => $map['SCHOOL_NAME'] ?? 'KPU KABUPATEN PASANGKAYU',
        'SCHOOL_LOGO'    => $map['SCHOOL_LOGO'] ?? '',
        'SCHOOL_ADDRESS' => $map['SCHOOL_ADDRESS'] ?? 'Jl. Ir. Soekarno',
        'PRINCIPAL_NAME' => $map['PRINCIPAL_NAME'] ?? 'M. Alkahfi R. Lidda',
        'PRINCIPAL_NIP'  => $map['PRINCIPAL_NIP'] ?? '-',
        'ACADEMIC_YEAR'           => $map['ACADEMIC_YEAR'] ?? '2026/2027',
        'SEMESTER'                => $map['SEMESTER'] ?? 'Ganjil',
        'TIMEZONE'                => $map['TIMEZONE'] ?? 'WIB',
        'SCHOOL_CITY'             => $map['SCHOOL_CITY'] ?? '',
        'LETTERHEAD_MODE'         => $map['LETTERHEAD_MODE'] ?? 'STANDARD',
        'SCHOOL_LETTERHEAD_IMAGE' => $map['SCHOOL_LETTERHEAD_IMAGE'] ?? '',
        'EXAM_PORTAL_URL'         => $map['EXAM_PORTAL_URL'] ?? '',
        'TOKEN_ENABLED'           => $map['TOKEN_ENABLED'] ?? 'FALSE',
        'SECURITY_ENABLED'        => $map['SECURITY_ENABLED'] ?? 'TRUE',
        'TAMPILKAN_SKOR'          => $map['TAMPILKAN_SKOR'] ?? 'TRUE'
    ];
}

function loginUser(array $cred): array {
    ensureAccessRoleColumn();
    $identifier = sanitize($cred['identifier'] ?? $cred['username'] ?? '');
    $secret = sanitize($cred['token'] ?? $cred['password'] ?? '');
    if (!$identifier || !$secret) return ['success' => false, 'message' => 'Nomor Pendaftaran dan Password wajib diisi.'];
    $db = getDB();
    $db->exec("DELETE FROM user_sessions WHERE expires_at <= NOW()");

    // Jalur peserta: nomor pendaftaran/NIK + token sesi aktif.
    $stuQ = $db->prepare("SELECT * FROM students WHERE RegistrationNo=? LIMIT 1");
    $stuQ->execute([$identifier]);
    $stu = $stuQ->fetch();
    if ($stu) {
        $uQ = $db->prepare("SELECT * FROM users WHERE RefID=? AND Role='SISWA' AND UPPER(IsActive)!='FALSE' LIMIT 1");
        $uQ->execute([$stu['StudentID']]);
        $user = $uQ->fetch();
        if (!$user) return ['success' => false, 'message' => 'Akun peserta belum diaktifkan oleh Panitia.'];
        // Gunakan password tersimpan (termasuk hasil fitur reset password).
        // Akun lama tanpa PlainPassword tetap memakai nomor pendaftaran sebagai fallback.
        $studentPassword = (string)($stu['PlainPassword'] ?? '');
        if ($studentPassword === '') $studentPassword = (string)($stu['RegistrationNo'] ?? '');
        if ($studentPassword === '' || !hash_equals($studentPassword, $secret)) {
            return ['success' => false, 'message' => 'Nomor Pendaftaran atau Password tidak sesuai.'];
        }
        // Sinkronkan hash modern setelah validasi password peserta berhasil.
        if (!password_verify($studentPassword, (string)$user['PasswordHash']) ||
            password_needs_rehash((string)$user['PasswordHash'], PASSWORD_DEFAULT)) {
            $db->prepare("UPDATE users SET PasswordHash=? WHERE UserID=?")->execute([hashPassword($studentPassword), $user['UserID']]);
        }
        // Kolom plaintext dipertahankan sementara karena ekspor kredensial lama menggunakannya.
        if ((string)($stu['PlainPassword'] ?? '') !== $studentPassword) {
            $db->prepare("UPDATE students SET PlainPassword=? WHERE StudentID=?")->execute([$studentPassword, $stu['StudentID']]);
        }
        $chk = $db->prepare("SELECT token FROM user_sessions WHERE UserID=? AND expires_at>NOW() LIMIT 1");
        $chk->execute([$user['UserID']]);
        if ($chk->fetch()) return ['success' => false, 'message' => 'Sesi peserta masih aktif pada perangkat lain. Hubungi Panitia untuk membuka kunci sesi.'];
        $user['ClassID'] = $stu['ClassID'] ?? '';
        $user['ClassName'] = $stu['ClassName'] ?? '';
        $user['NIS'] = $stu['NIS'] ?? '';
        $user['NIK'] = $stu['NIK'] ?? '';
        $user['RegistrationNo'] = $stu['RegistrationNo'] ?: ($stu['NIS'] ?? '');
        $user['Formasi'] = $stu['Formasi'] ?? '';
        $user['Kecamatan'] = $stu['Kecamatan'] ?? '';
        $user['DesaKelurahan'] = $stu['DesaKelurahan'] ?? '';
    } else {
        // Jalur administrator/panitia tetap menggunakan kredensial admin yang sudah ada.
        $stmt = $db->prepare("SELECT * FROM users WHERE LOWER(Username)=LOWER(?) AND UPPER(IsActive)!='FALSE' LIMIT 1");
        $stmt->execute([$identifier]);
        $user = $stmt->fetch();
        if (!$user || $user['Role'] !== 'GURU' || !verifyPassword($secret, (string)($user['PasswordHash'] ?? ''))) {
            return ['success' => false, 'message' => 'Identitas atau token/kata sandi tidak valid.'];
        }
        // Migrasikan hash SHA-256 lama ke password_hash setelah autentikasi berhasil.
        if (password_needs_rehash((string)$user['PasswordHash'], PASSWORD_DEFAULT)) {
            $db->prepare("UPDATE users SET PasswordHash=? WHERE UserID=?")->execute([hashPassword($secret), $user['UserID']]);
        }
    }

    ensureMaxCheatColumn();
    $isAdmin = false; $isProctor = false; $proctorRoomId = ''; $proctorRoomName = ''; $subjectIds = '';
    $accessRole = 'OPERATOR';
    if ($user['Role'] === 'GURU') {
        $sStmt = $db->prepare("SELECT RoomID, RoomName FROM supervisors WHERE SupervisorID=? LIMIT 1");
        $sStmt->execute([$user['RefID']]); $supRow = $sStmt->fetch();
        if ($supRow) { $isProctor=true; $proctorRoomId=(string)($supRow['RoomID']??''); $proctorRoomName=(string)($supRow['RoomName']??'Semua Ruang'); }
        else {
            $tStmt=$db->prepare("SELECT SubjectIDs, AccessRole FROM teachers WHERE TeacherID=? LIMIT 1"); $tStmt->execute([$user['RefID']]);
            $teacherAccess=$tStmt->fetch() ?: [];
            $subjectIds=trim((string)($teacherAccess['SubjectIDs']??''));
            $accessRole=strtoupper((string)($teacherAccess['AccessRole']??'OPERATOR'));
            if (strtolower($user['Username'])==='admin'||$user['RefID']==='TCH-ADMIN01'||strtoupper($subjectIds)==='ALL') $accessRole='SUPER_ADMIN';
            $isAdmin=($accessRole==='SUPER_ADMIN');
        }
    }
    $session = [
        'token'=>bin2hex(random_bytes(24)), 'IsProctor'=>$isProctor, 'RoomID'=>$proctorRoomId, 'RoomName'=>$proctorRoomName,
        'UserID'=>$user['UserID'], 'Username'=>$user['Username'], 'Role'=>$user['Role'], 'RefID'=>$user['RefID'],
        'FullName'=>$user['FullName'], 'IsAdmin'=>$isAdmin, 'AccessRole'=>$accessRole, 'SubjectIDs'=>$subjectIds,
        'ClassID'=>$user['ClassID']??'', 'ClassName'=>$user['ClassName']??'', 'NIS'=>$user['NIS']??'',
        'NIK'=>$user['NIK']??'', 'RegistrationNo'=>$user['RegistrationNo']??'', 'Formasi'=>$user['Formasi']??'',
        'Kecamatan'=>$user['Kecamatan']??'', 'DesaKelurahan'=>$user['DesaKelurahan']??'', 'loginAt'=>time()*1000
    ];
    $exp=date('Y-m-d H:i:s',time()+SESSION_TTL);
    $db->prepare("INSERT INTO user_sessions(token,UserID,Role,session_json,expires_at) VALUES(?,?,?,?,?)")
       ->execute([$session['token'],$user['UserID'],$user['Role'],json_encode($session,JSON_UNESCAPED_UNICODE),$exp]);
    logActivity($session,'LOGIN', $user['Role']==='SISWA'?'Login peserta menggunakan nomor pendaftaran + password':'Login admin/panitia');
    return ['success'=>true,'session'=>$session,'settings'=>getPublicSettings()];
}

function validateSessionToken(string $token): array {
    try {
        $s = requireAuth($token, []);
        return ['success' => true, 'session' => $s, 'settings' => getPublicSettings()];
    } catch (Throwable $e) {
        return ['success' => false, 'message' => $e->getMessage(), 'settings' => getPublicSettings()];
    }
}

function logoutUser(string $token): array {
    if ($token) {
        getDB()->prepare("DELETE FROM user_sessions WHERE token = ?")->execute([$token]);
    }
    return ['success' => true];
}

function setStudentActive(string $token, string $studentId, bool $active): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    $db = getDB();
    $st = $db->prepare("SELECT FullName FROM students WHERE StudentID=? LIMIT 1");
    $st->execute([$studentId]); $name = $st->fetchColumn();
    if (!$name) return ['success'=>false,'message'=>'Peserta tidak ditemukan.'];
    $db->prepare("UPDATE users SET IsActive=? WHERE RefID=? AND Role='SISWA'")->execute([$active?'TRUE':'FALSE',$studentId]);
    if (!$active) $db->prepare("DELETE us FROM user_sessions us INNER JOIN users u ON u.UserID=us.UserID WHERE u.RefID=? AND u.Role='SISWA'")->execute([$studentId]);
    logActivity($session, $active?'ACTIVATE_STUDENT':'DEACTIVATE_STUDENT', ($active?'Mengaktifkan ':'Menonaktifkan ').'peserta '.$name);
    return ['success'=>true,'message'=>'Peserta '.($active?'berhasil diaktifkan.':'berhasil dinonaktifkan dan sesi aktif dihentikan.')];
}

function resetStudentLogin(string $token, string $studentId): array {
    $session = requireAuth($token, ['GURU']);
    $db = getDB();
    $u = $db->prepare("SELECT UserID, FullName FROM users WHERE RefID = ? AND Role = 'SISWA' LIMIT 1");
    $u->execute([$studentId]);
    $uRow = $u->fetch();
    if (!$uRow) return ['success' => false, 'message' => 'Akun login siswa tidak ditemukan.'];

    $db->prepare("DELETE FROM user_sessions WHERE UserID = ?")->execute([$uRow['UserID']]);
    $db->prepare("UPDATE exam_participants SET SessionLocked='FALSE', LockReason='' WHERE StudentID=? AND Status='IN_PROGRESS'")->execute([$studentId]);
    logActivity($session, 'RESET_LOGIN', 'Reset login siswa: ' . $uRow['FullName']);
    return ['success' => true, 'message' => 'Login siswa "' . $uRow['FullName'] . '" berhasil di-reset. Siswa kini dapat login kembali.'];
}


function grantParticipantExtraTime(string $token, string $participantId, int $minutes, string $reason): array {
    $admin = requireAuth($token, ['GURU']); requireAdmin($admin);
    if ($minutes < 1 || $minutes > 180) return ['success'=>false,'message'=>'Penambahan waktu harus 1 sampai 180 menit.'];
    if (trim($reason)==='') return ['success'=>false,'message'=>'Alasan penambahan waktu wajib diisi.'];
    $db=getDB(); $db->beginTransaction();
    try {
        $q=$db->prepare("SELECT * FROM exam_participants WHERE ParticipantID=? FOR UPDATE"); $q->execute([$participantId]); $p=$q->fetch();
        if (!$p || $p['Status']!=='IN_PROGRESS') throw new Exception('Sesi aktif peserta tidak ditemukan.');
        $newDeadline=date('Y-m-d H:i:s',max(time(),strtotime($p['ServerDeadline']))+$minutes*60);
        $db->prepare("UPDATE exam_participants SET ServerDeadline=? WHERE ParticipantID=?")->execute([$newDeadline,$participantId]);
        $db->commit();
        logActivity($admin,'EXTRA_TIME',['ParticipantID'=>$participantId,'Minutes'=>$minutes,'Reason'=>$reason,'NewDeadline'=>$newDeadline]);
        return ['success'=>true,'message'=>"Waktu peserta ditambah $minutes menit.",'serverDeadline'=>$newDeadline];
    } catch(Throwable $e) { if($db->inTransaction())$db->rollBack(); return ['success'=>false,'message'=>$e->getMessage()]; }
}

function forceSubmitParticipant(string $token, string $participantId, string $reason): array {
    $admin=requireAuth($token,['GURU']); requireAdmin($admin);
    if (trim($reason)==='') return ['success'=>false,'message'=>'Alasan force submit wajib diisi.'];
    $db=getDB();
    $q=$db->prepare("SELECT Status FROM exam_participants WHERE ParticipantID=? LIMIT 1"); $q->execute([$participantId]); $status=$q->fetchColumn();
    if (!$status) return ['success'=>false,'message'=>'Sesi peserta tidak ditemukan.'];
    if ($status==='SUBMITTED') return ['success'=>true,'message'=>'Peserta sudah menyelesaikan ujian.'];
    $res=submitStudentExam($token,$participantId,true);
    if (!empty($res['success'])) logActivity($admin,'FORCE_SUBMIT',['ParticipantID'=>$participantId,'Reason'=>$reason]);
    return $res;
}

function clearLoginHistory(string $token, string $studentId = '', string $examId = ''): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    ensureMaxCheatColumn();
    $db = getDB();
    $clearedSessions = 0;
    $clearedRows = 0;
    $clearedLogs = 0;

    if ($studentId !== '') {
        $u = $db->prepare("SELECT UserID, Username FROM users WHERE RefID=? AND Role='SISWA' LIMIT 1");
        $u->execute([$studentId]);
        $uRow = $u->fetch();
        if (!$uRow) return ['success' => false, 'message' => 'Akun siswa tidak ditemukan.'];

        $stS = $db->prepare("DELETE FROM user_sessions WHERE UserID=?");
        $stS->execute([$uRow['UserID']]);
        $clearedSessions = $stS->rowCount();

        if ($examId !== '') {
            $stM = $db->prepare("UPDATE exam_participants SET MonitoringCleared='TRUE' WHERE StudentID=? AND ExamID=? AND UPPER(COALESCE(MonitoringCleared,'FALSE')) != 'TRUE'");
            $stM->execute([$studentId, $examId]);
        } else {
            $stM = $db->prepare("UPDATE exam_participants SET MonitoringCleared='TRUE' WHERE StudentID=? AND UPPER(COALESCE(MonitoringCleared,'FALSE')) != 'TRUE'");
            $stM->execute([$studentId]);
        }
        $clearedRows = $stM->rowCount();

        $st = $db->prepare("DELETE FROM activity_logs WHERE Username=? AND Action IN ('LOGIN','RESET_LOGIN')");
        $st->execute([$uRow['Username']]);
        $clearedLogs = $st->rowCount();
    } elseif ($examId !== '') {
        $stS = $db->prepare("DELETE us FROM user_sessions us INNER JOIN users u ON u.UserID=us.UserID WHERE u.Role='SISWA' AND u.RefID IN (SELECT DISTINCT StudentID FROM exam_participants WHERE ExamID=?)");
        $stS->execute([$examId]);
        $clearedSessions = $stS->rowCount();

        $stM = $db->prepare("UPDATE exam_participants SET MonitoringCleared='TRUE' WHERE ExamID=? AND UPPER(COALESCE(MonitoringCleared,'FALSE')) != 'TRUE'");
        $stM->execute([$examId]);
        $clearedRows = $stM->rowCount();

        $st = $db->prepare("DELETE al FROM activity_logs al INNER JOIN users u ON u.Username=al.Username WHERE u.Role='SISWA' AND al.Action IN ('LOGIN','RESET_LOGIN') AND u.RefID IN (SELECT DISTINCT StudentID FROM exam_participants WHERE ExamID=?)");
        $st->execute([$examId]);
        $clearedLogs = $st->rowCount();
    } else {
        $stS = $db->prepare("DELETE FROM user_sessions WHERE Role='SISWA'");
        $stS->execute();
        $clearedSessions = $stS->rowCount();

        $stM = $db->prepare("UPDATE exam_participants SET MonitoringCleared='TRUE' WHERE UPPER(COALESCE(MonitoringCleared,'FALSE')) != 'TRUE'");
        $stM->execute();
        $clearedRows = $stM->rowCount();

        $st = $db->prepare("DELETE FROM activity_logs WHERE Role='SISWA' AND Action IN ('LOGIN','RESET_LOGIN')");
        $st->execute();
        $clearedLogs = $st->rowCount();
    }

    logActivity($session, 'CLEAR_LOGIN_HISTORY', "Membersihkan $clearedSessions sesi login & $clearedRows baris monitoring (exam: " . ($examId ?: 'ALL') . ")");
    return [
        'success' => true,
        'deletedSessions' => $clearedSessions,
        'clearedMonitoring' => $clearedRows,
        'deletedLogs' => $clearedLogs,
        'message' => "Berhasil membersihkan $clearedSessions sesi login aktif & $clearedRows baris monitoring. Nilai dan laporan hasil ujian tetap aman."
    ];
}

function clearExamReports(string $token, string $examId = ''): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    $db = getDB();
    $db->beginTransaction();
    try {
        if ($examId !== '') {
            $params = [$examId];
            foreach (['answers','results','cheat_logs','item_analysis','exam_participants'] as $table) {
                $col = ($table === 'answers') ? 'ExamID' : 'ExamID';
                $st = $db->prepare("DELETE FROM `$table` WHERE `$col`=?");
                $st->execute($params);
            }
        } else {
            foreach (['answers','results','cheat_logs','item_analysis','exam_participants'] as $table) {
                $db->exec("DELETE FROM `$table`");
            }
        }
        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
    logActivity($session, 'CLEAR_EXAM_REPORTS', 'Menghapus laporan ' . ($examId ?: 'seluruh ujian'));
    return ['success'=>true, 'message'=>'Data laporan ujian berhasil dibersihkan. Konfigurasi ujian dan bank soal tetap dipertahankan.'];
}

function resetStudentPasswords(string $token, string $classId): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    if ($classId === '') return ['success'=>false, 'message'=>'Pilih kelas terlebih dahulu.'];
    $db = getDB();
    $st = $db->prepare("SELECT s.StudentID, s.NIS, s.FullName, u.UserID FROM students s INNER JOIN users u ON u.RefID=s.StudentID AND u.Role='SISWA' WHERE s.ClassID=? ORDER BY s.FullName");
    $st->execute([$classId]);
    $rows = $st->fetchAll();
    if (!$rows) return ['success'=>false, 'message'=>'Tidak ditemukan akun siswa pada kelas tersebut.'];
    ensureMaxCheatColumn();
    $upd = $db->prepare("UPDATE users SET PasswordHash=? WHERE UserID=?");
    $updStu = $db->prepare("UPDATE students SET PlainPassword=? WHERE StudentID=?");
    $credentials = [];
    foreach ($rows as $r) {
        $password = (string)random_int(100000, 999999) . (string)random_int(10,99);
        $upd->execute([hashPassword($password), $r['UserID']]);
        $updStu->execute([$password, $r['StudentID']]);
        $credentials[] = ['StudentID'=>$r['StudentID'], 'FullName'=>$r['FullName'], 'NIS'=>$r['NIS'], 'Password'=>$password];
    }
    logActivity($session, 'RESET_STUDENT_PASSWORDS', 'Reset password kartu ujian kelas ' . $classId);
    return ['success'=>true, 'credentials'=>$credentials, 'message'=>'Password baru berhasil dibuat. Simpan atau cetak kartu sekarang; password tidak dapat ditampilkan kembali setelah halaman ditutup.'];
}

function resetExamCheatViolations(string $token, string $participantId): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    $db = getDB();
    $st = $db->prepare("SELECT * FROM exam_participants WHERE ParticipantID=? LIMIT 1");
    $st->execute([$participantId]);
    $p = $st->fetch();
    if (!$p) return ['success'=>false, 'message'=>'Data peserta ujian tidak ditemukan.'];
    $db->beginTransaction();
    try {
        $db->prepare("DELETE FROM cheat_logs WHERE ParticipantID=?")->execute([$participantId]);
        // Reset percobaan peserta agar dapat memulai ulang, hapus jawaban/hasil sebelumnya.
        $db->prepare("DELETE FROM answers WHERE ParticipantID=?")->execute([$participantId]);
        $db->prepare("DELETE FROM results WHERE ParticipantID=?")->execute([$participantId]);
        $db->prepare("DELETE FROM exam_participants WHERE ParticipantID=?")->execute([$participantId]);
        $db->commit();
    } catch (Throwable $e) {
        $db->rollBack();
        throw $e;
    }
    logActivity($session, 'RESET_CHEAT_VIOLATIONS', 'Reset pelanggaran dan percobaan siswa ' . $p['StudentName'] . ' pada ujian ' . $p['ExamID']);
    return ['success'=>true, 'message'=>'Pelanggaran dan percobaan lama dihapus. Siswa dapat memulai ujian kembali sesuai jadwal dan batas percobaan.'];
}

/* ============================================================================
 * 2. SETTINGS & DASHBOARD MASTER
 * ============================================================================ */

function saveSchoolSettings(string $token, array $payload): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    $cur = getPublicSettings();
    $logoUrl = array_key_exists('SCHOOL_LOGO', $payload) ? sanitize($payload['SCHOOL_LOGO']) : $cur['SCHOOL_LOGO'];
    if (!empty($payload['logoBase64']) && !empty($payload['logoMimeType'])) {
        $logoUrl = saveBase64Image($payload['logoBase64'], $payload['logoMimeType'], 'school_logo_');
    }
    $lhUrl = array_key_exists('SCHOOL_LETTERHEAD_IMAGE', $payload) ? sanitize($payload['SCHOOL_LETTERHEAD_IMAGE']) : $cur['SCHOOL_LETTERHEAD_IMAGE'];
    if (!empty($payload['letterheadBase64']) && !empty($payload['letterheadMimeType'])) {
        $lhUrl = saveBase64Image($payload['letterheadBase64'], $payload['letterheadMimeType'], 'school_kop_');
    }
    $entries = [
        'SCHOOL_NAME'             => array_key_exists('SCHOOL_NAME', $payload) ? sanitize($payload['SCHOOL_NAME']) : $cur['SCHOOL_NAME'],
        'SCHOOL_LOGO'             => $logoUrl,
        'SCHOOL_ADDRESS'          => array_key_exists('SCHOOL_ADDRESS', $payload) ? sanitize($payload['SCHOOL_ADDRESS']) : $cur['SCHOOL_ADDRESS'],
        'PRINCIPAL_NAME'          => array_key_exists('PRINCIPAL_NAME', $payload) ? sanitize($payload['PRINCIPAL_NAME']) : $cur['PRINCIPAL_NAME'],
        'PRINCIPAL_NIP'           => array_key_exists('PRINCIPAL_NIP', $payload) ? sanitize($payload['PRINCIPAL_NIP']) : $cur['PRINCIPAL_NIP'],
        'ACADEMIC_YEAR'           => array_key_exists('ACADEMIC_YEAR', $payload) ? sanitize($payload['ACADEMIC_YEAR']) : $cur['ACADEMIC_YEAR'],
        'SEMESTER'                => array_key_exists('SEMESTER', $payload) ? sanitize($payload['SEMESTER']) : $cur['SEMESTER'],
        'TIMEZONE'                => array_key_exists('TIMEZONE', $payload) ? sanitize($payload['TIMEZONE']) : $cur['TIMEZONE'],
        'SCHOOL_CITY'             => array_key_exists('SCHOOL_CITY', $payload) ? sanitize($payload['SCHOOL_CITY']) : $cur['SCHOOL_CITY'],
        'LETTERHEAD_MODE'         => array_key_exists('LETTERHEAD_MODE', $payload) ? sanitize($payload['LETTERHEAD_MODE']) : $cur['LETTERHEAD_MODE'],
        'SCHOOL_LETTERHEAD_IMAGE' => $lhUrl,
        'EXAM_PORTAL_URL'         => array_key_exists('EXAM_PORTAL_URL', $payload) ? sanitize($payload['EXAM_PORTAL_URL']) : $cur['EXAM_PORTAL_URL'],
        'SECURITY_ENABLED'        => array_key_exists('SECURITY_ENABLED', $payload) ? sanitize($payload['SECURITY_ENABLED']) : $cur['SECURITY_ENABLED'],
        'TOKEN_ENABLED'           => array_key_exists('TOKEN_ENABLED', $payload) ? sanitize($payload['TOKEN_ENABLED']) : $cur['TOKEN_ENABLED']
    ];
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    foreach ($entries as $k => $v) $stmt->execute([$k, $v]);
    logActivity($session, 'UPDATE_SETTINGS', 'Memperbarui identitas sekolah');
    return ['success' => true, 'message' => 'Identitas sekolah berhasil disimpan.', 'settings' => getPublicSettings()];
}

function getTeacherDashboardBundle(string $token): array {
    ensureAccessRoleColumn();
    $session = requireAuth($token, ['GURU']);
    ensureMaxCheatColumn();
    ensureStudentGenderColumn();
    ensureStudentGradeLevelColumn();
    $scope = getTeacherScope($session);
    $db = getDB();
    $db->exec("DELETE FROM user_sessions WHERE expires_at <= NOW()");

    $permMap = getRolePermissions(($session['AccessRole'] ?? '') === 'SUPER_ADMIN' ? 'SUPER_ADMIN' : 'OPERATOR');
    $teachers = ($scope['isAdmin'] || !empty($permMap['settings.admin.view'])) ? $db->query("SELECT * FROM teachers ORDER BY CreatedAt ASC")->fetchAll() : [];
    $students = ($scope['isAdmin'] || !empty($permMap['participants.view'])) ? $db->query("SELECT s.*, c.GradeLevel AS ClassGradeLevel, COALESCE((SELECT u.IsActive FROM users u WHERE u.RefID=s.StudentID AND u.Role='SISWA' LIMIT 1),'TRUE') AS IsActive, (SELECT COUNT(*) FROM user_sessions us INNER JOIN users u ON u.UserID = us.UserID WHERE u.RefID = s.StudentID AND u.Role='SISWA' AND us.expires_at > NOW()) > 0 AS IsLoggedIn FROM students s LEFT JOIN classes c ON c.ClassID=s.ClassID ORDER BY s.ClassName, s.FullName")->fetchAll() : [];
    foreach ($students as &$st) $st['IsLoggedIn'] = (bool)$st['IsLoggedIn'];

    $isProctor = !empty($session['IsProctor']);
    $classes  = $db->query("SELECT * FROM classes ORDER BY GradeLevel, ClassName")->fetchAll();
    $levels = $db->query("SELECT * FROM selection_levels ORDER BY LevelName")->fetchAll();
    $workAreas = $db->query("SELECT * FROM work_areas ORDER BY AreaName")->fetchAll();
    $rooms    = $db->query("SELECT * FROM rooms ORDER BY RoomName ASC")->fetchAll();
    $supervisors = ($scope['isAdmin'] || !empty($permMap['rooms.view'])) ? $db->query("SELECT * FROM supervisors ORDER BY FullName ASC")->fetchAll() : [];
    $subjects = $isProctor ? [] : $db->query("SELECT * FROM subjects ORDER BY SubjectName")->fetchAll();
    $banks    = $isProctor ? [] : $db->query("SELECT b.*, (SELECT COUNT(*) FROM questions q WHERE q.BankID = b.BankID) AS QuestionCount FROM question_banks b ORDER BY b.CreatedAt DESC")->fetchAll();
    $exams    = $db->query("SELECT e.*, (SELECT COUNT(*) FROM results r WHERE r.ExamID = e.ExamID) AS CompletedCount FROM exams e ORDER BY e.CreatedAt DESC")->fetchAll();
    if (!$scope['isAdmin'] && !$isProctor) {
        if (empty($permMap['territory.view'])) $classes=[];
        if (empty($permMap['rooms.view'])) { $rooms=[]; $supervisors=[]; }
        if (empty($permMap['materials.view'])) $subjects=[];
        if (empty($permMap['questionbank.view'])) $banks=[];
        if (empty($permMap['schedule.view'])) $exams=[];
    }

    if ($isProctor) {
        $totalQ = 0;
    } elseif (!$scope['isAdmin']) {
        $allowed = $scope['subjectIds'];
        $subjects = array_values(array_filter($subjects, fn($s) => in_array($s['SubjectID'], $allowed, true)));
        $banks    = array_values(array_filter($banks, fn($b) => in_array($b['SubjectID'], $allowed, true)));
        $exams    = array_values(array_filter($exams, fn($e) => in_array($e['SubjectID'], $allowed, true)));
        $totalQ   = array_sum(array_map(fn($b) => (int)($b['QuestionCount'] ?? 0), $banks));
    } else {
        $totalQ   = (int)$db->query("SELECT COUNT(*) FROM questions")->fetchColumn();
    }

    return [
        'success'  => true,
        'settings' => getPublicSettings(),
        'stats'    => [
            'totalTeachers'  => count($teachers),
            'totalStudents'  => count($students),
            'totalClasses'   => count($classes),
            'totalSubjects'  => count($subjects),
            'totalBanks'     => count($banks),
            'totalQuestions' => $totalQ,
            'totalExams'     => count($exams),
            'activeExams'    => count(array_filter($exams, fn($e) => $e['Status'] === 'Aktif'))
        ],
        'teachers'    => $teachers,
        'students'    => $students,
        'classes'     => $classes,
        'levels'      => $levels,
        'workAreas'   => $workAreas,
        'subjects'    => $subjects,
        'banks'       => $banks,
        'exams'       => $exams,
        'rooms'       => $rooms,
        'supervisors' => $supervisors,
        'permissions' => getRolePermissions('OPERATOR'),
        'permissionCatalog' => permissionCatalog()
    ];
}

/* --- CRUD GURU --- */
function saveTeacher(string $token, array $d): array {
    ensureAccessRoleColumn();
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    $db = getDB();
    $fullName = sanitize($d['FullName'] ?? '');
    $nip      = sanitize($d['NIP'] ?? '');
    $username = sanitize($d['Username'] ?? '');
    $password = sanitize($d['Password'] ?? '');
    $subjIds  = is_array($d['SubjectIDs'] ?? null) ? implode(',', $d['SubjectIDs']) : sanitize($d['SubjectIDs'] ?? '');
    $phone    = sanitize($d['Phone'] ?? '');
    $accessRole = strtoupper(sanitize($d['AccessRole'] ?? 'OPERATOR'));
    if (!in_array($accessRole, ['SUPER_ADMIN', 'OPERATOR'], true)) $accessRole = 'OPERATOR';
    // Operator tidak boleh menaikkan akun menjadi Super Admin atau mengubah akun Super Admin.
    if (($session['AccessRole'] ?? '') !== 'SUPER_ADMIN') {
        if ($accessRole !== 'OPERATOR') throw new Exception('Operator tidak berwenang membuat akun Super Admin.');
        if (strtolower($username) === 'admin' || strtoupper(trim($subjIds)) === 'ALL') throw new Exception('Operator tidak dapat menggunakan identitas akun khusus Super Admin.');
        if (!empty($d['TeacherID'])) {
            $targetRole=$db->prepare("SELECT AccessRole FROM teachers WHERE TeacherID=? LIMIT 1");
            $targetRole->execute([$d['TeacherID']]);
            if (strtoupper((string)$targetRole->fetchColumn()) === 'SUPER_ADMIN') throw new Exception('Operator tidak berwenang mengubah akun Super Admin.');
        }
    }

    if (!$fullName || !$username) return ['success' => false, 'message' => 'Nama lengkap dan username wajib diisi.'];

    if (!empty($d['TeacherID'])) {
        $chk = $db->prepare("SELECT UserID FROM users WHERE LOWER(Username)=LOWER(?) AND RefID != ? LIMIT 1");
        $chk->execute([$username, $d['TeacherID']]);
        if ($chk->fetch()) return ['success' => false, 'message' => 'Username sudah digunakan pengguna lain.'];

        $db->prepare("UPDATE teachers SET NIP=?, FullName=?, Username=?, SubjectIDs=?, Phone=?, AccessRole=? WHERE TeacherID=?")
           ->execute([$nip, $fullName, $username, $subjIds, $phone, $accessRole, $d['TeacherID']]);
        if ($password) {
            $db->prepare("UPDATE users SET Username=?, FullName=?, PasswordHash=? WHERE RefID=? AND Role='GURU'")
               ->execute([$username, $fullName, hashPassword($password), $d['TeacherID']]);
        } else {
            $db->prepare("UPDATE users SET Username=?, FullName=? WHERE RefID=? AND Role='GURU'")
               ->execute([$username, $fullName, $d['TeacherID']]);
        }
        return ['success' => true, 'message' => 'Data guru berhasil diperbarui.'];
    } else {
        if (!$password) return ['success' => false, 'message' => 'Password wajib diisi untuk akun guru baru.'];
        $chk = $db->prepare("SELECT UserID FROM users WHERE LOWER(Username)=LOWER(?) LIMIT 1");
        $chk->execute([$username]);
        if ($chk->fetch()) return ['success' => false, 'message' => 'Username sudah digunakan.'];

        $tid = generateId('TCH');
        $db->prepare("INSERT INTO teachers (TeacherID, NIP, FullName, Username, SubjectIDs, Phone, AccessRole, CreatedAt) VALUES (?,?,?,?,?,?,?,?)")
           ->execute([$tid, $nip, $fullName, $username, $subjIds, $phone, $accessRole, nowDateTime()]);
        $db->prepare("INSERT INTO users (UserID, Username, PasswordHash, Role, RefID, FullName, IsActive, CreatedAt) VALUES (?,?,?,?,?,?,?,?)")
           ->execute([generateId('USR'), $username, hashPassword($password), 'GURU', $tid, $fullName, 'TRUE', nowDateTime()]);
        logActivity($session, 'CREATE_TEACHER', $fullName);
        return ['success' => true, 'message' => 'Data guru baru berhasil ditambahkan.'];
    }
}

function deleteTeacher(string $token, string $teacherId): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    if ($session['RefID'] === $teacherId) return ['success' => false, 'message' => 'Anda tidak dapat menghapus akun sendiri.'];
    $db = getDB();
    if (($session['AccessRole'] ?? '') !== 'SUPER_ADMIN') {
        $targetRole=$db->prepare("SELECT AccessRole, Username FROM teachers WHERE TeacherID=? LIMIT 1");
        $targetRole->execute([$teacherId]); $target=$targetRole->fetch();
        if (strtoupper((string)($target['AccessRole'] ?? '')) === 'SUPER_ADMIN' || strtolower((string)($target['Username'] ?? '')) === 'admin') throw new Exception('Operator tidak berwenang menghapus akun Super Admin.');
    }
    $db->prepare("DELETE FROM teachers WHERE TeacherID=?")->execute([$teacherId]);
    $db->prepare("DELETE FROM users WHERE RefID=? AND Role='GURU'")->execute([$teacherId]);
    return ['success' => true, 'message' => 'Data guru berhasil dihapus.'];
}

function saveSelectionLevel(string $token, string $name, string $id = ''): array {
    requireAdmin(requireAuth($token, ['GURU']));
    $name = sanitize($name);
    if ($name === '') return ['success'=>false,'message'=>'Nama tingkatan wajib diisi.'];
    $db=getDB();
    try {
        if ($id !== '') {
            $st=$db->prepare("SELECT LevelName FROM selection_levels WHERE LevelID=? LIMIT 1"); $st->execute([$id]); $oldName=$st->fetchColumn();
            if (!$oldName) return ['success'=>false,'message'=>'Tingkatan tidak ditemukan.'];
            $dup=$db->prepare("SELECT COUNT(*) FROM selection_levels WHERE LevelName=? AND LevelID<>?"); $dup->execute([$name,$id]);
            if ((int)$dup->fetchColumn()>0) return ['success'=>false,'message'=>'Nama tingkatan sudah digunakan.'];
            $db->beginTransaction();
            $db->prepare("UPDATE selection_levels SET LevelName=? WHERE LevelID=?")->execute([$name,$id]);
            $db->commit();
            return ['success'=>true,'message'=>'Nama tingkatan master berhasil diperbarui. Data Wilayah Kerja Seleksi tidak diubah.'];
        }
        $db->prepare("INSERT INTO selection_levels(LevelID,LevelName,CreatedAt) VALUES(?,?,?)")->execute([generateId('LVL'),$name,nowDateTime()]);
    } catch(Throwable $e) { if ($db->inTransaction()) $db->rollBack(); return ['success'=>false,'message'=>'Tingkatan sudah ada atau tidak dapat disimpan.']; }
    return ['success'=>true,'message'=>'Tingkatan berhasil ditambahkan.'];
}
function deleteSelectionLevel(string $token, string $id): array {
    requireAdmin(requireAuth($token, ['GURU']));
    $db=getDB(); $st=$db->prepare("SELECT LevelName FROM selection_levels WHERE LevelID=?"); $st->execute([$id]); $name=$st->fetchColumn();
    if (!$name) return ['success'=>false,'message'=>'Tingkatan tidak ditemukan.'];
    $db->prepare("DELETE FROM selection_levels WHERE LevelID=?")->execute([$id]);
    return ['success'=>true,'message'=>'Tingkatan berhasil dihapus.'];
}

/* --- MASTER WILAYAH KERJA (TERPISAH DARI WILAYAH KERJA SELEKSI) --- */
function saveWorkArea(string $token, array $d): array {
    requireAdmin(requireAuth($token, ['GURU']));
    $name = sanitize($d['AreaName'] ?? '');
    $id = sanitize($d['AreaID'] ?? '');
    if ($name === '') return ['success'=>false,'message'=>'Nama wilayah kerja wajib diisi.'];
    $db = getDB();
    try {
        if ($id !== '') {
            $db->prepare("UPDATE work_areas SET AreaName=? WHERE AreaID=?")->execute([$name,$id]);
            return ['success'=>true,'message'=>'Nama wilayah kerja master berhasil diperbarui. Data Wilayah Kerja Seleksi tidak diubah.'];
        }
        $db->prepare("INSERT INTO work_areas(AreaID,AreaName,CreatedAt) VALUES(?,?,?)")->execute([generateId('AREA'),$name,nowDateTime()]);
        return ['success'=>true,'message'=>'Wilayah kerja master berhasil ditambahkan.'];
    } catch (Throwable $e) { return ['success'=>false,'message'=>'Nama wilayah kerja sudah ada atau tidak dapat disimpan.']; }
}
function deleteWorkArea(string $token, string $id): array {
    requireAdmin(requireAuth($token, ['GURU']));
    $st=getDB()->prepare("DELETE FROM work_areas WHERE AreaID=?"); $st->execute([$id]);
    return ['success'=>true,'message'=>'Data wilayah kerja master dihapus. Data Wilayah Kerja Seleksi tidak diubah.'];
}

/* --- CRUD MAPEL --- */
function saveSubject(string $token, array $d): array {
    requireAdmin(requireAuth($token, ['GURU']));
    $code = strtoupper(sanitize($d['SubjectCode'] ?? ''));
    $name = sanitize($d['SubjectName'] ?? '');
    if (!$code || !$name) return ['success' => false, 'message' => 'Kode dan Nama Mata Pelajaran wajib diisi.'];
    $db = getDB();
    if (!empty($d['SubjectID'])) {
        $db->prepare("UPDATE subjects SET SubjectCode=?, SubjectName=? WHERE SubjectID=?")->execute([$code, $name, $d['SubjectID']]);
        return ['success' => true, 'message' => 'Mata pelajaran berhasil diperbarui.'];
    }
    $db->prepare("INSERT INTO subjects (SubjectID, SubjectCode, SubjectName, CreatedAt) VALUES (?,?,?,?)")
       ->execute([generateId('SUB'), $code, $name, nowDateTime()]);
    return ['success' => true, 'message' => 'Mata pelajaran berhasil ditambahkan.'];
}

function deleteSubject(string $token, string $id): array {
    requireAdmin(requireAuth($token, ['GURU']));
    getDB()->prepare("DELETE FROM subjects WHERE SubjectID=?")->execute([$id]);
    return ['success' => true, 'message' => 'Mata pelajaran berhasil dihapus.'];
}

/* --- CRUD KELAS --- */
function saveClass(string $token, array $d): array {
    requireAdmin(requireAuth($token, ['GURU']));
    ensureMaxCheatColumn();
    $name  = sanitize($d['ClassName'] ?? '');
    $lvl   = sanitize($d['GradeLevel'] ?? '');
    $major = sanitize($d['Major'] ?? '');
    if (!$name || !$lvl) return ['success' => false, 'message' => 'Nama kelas dan tingkat kelas wajib diisi.'];
    $db = getDB();
    if (!empty($d['ClassID'])) {
        $db->prepare("UPDATE classes SET ClassName=?, GradeLevel=?, Major=? WHERE ClassID=?")->execute([$name, $lvl, $major, $d['ClassID']]);
        return ['success' => true, 'message' => 'Data kelas berhasil diperbarui.'];
    }
    $db->prepare("INSERT INTO classes (ClassID, ClassName, GradeLevel, Major, CreatedAt) VALUES (?,?,?,?,?)")
       ->execute([generateId('CLS'), $name, $lvl, $major, nowDateTime()]);
    return ['success' => true, 'message' => 'Data kelas berhasil ditambahkan.'];
}

function deleteClass(string $token, string $id): array {
    requireAdmin(requireAuth($token, ['GURU']));
    getDB()->prepare("DELETE FROM classes WHERE ClassID=?")->execute([$id]);
    return ['success' => true, 'message' => 'Data kelas berhasil dihapus.'];
}

/* --- CRUD SISWA & IMPOR EXCEL --- */

function ensureStudentGenderColumn(): void {
    $db = getDB();
    try {
        $cols = $db->query("SHOW COLUMNS FROM students LIKE 'Gender'")->fetchAll();
        if (!$cols) $db->exec("ALTER TABLE students ADD COLUMN Gender VARCHAR(20) NOT NULL DEFAULT '' AFTER FullName");
    } catch (Throwable $e) {}
}

function ensureStudentGradeLevelColumn(): void {
    $db = getDB();
    try {
        $cols = $db->query("SHOW COLUMNS FROM students LIKE 'GradeLevel'")->fetchAll();
        if (!$cols) $db->exec("ALTER TABLE students ADD COLUMN GradeLevel VARCHAR(100) NOT NULL DEFAULT '' AFTER Gender");
    } catch (Throwable $e) {}
}

function saveStudent(string $token, array $d): array {
    ensureStudentGenderColumn();
    ensureStudentGradeLevelColumn();
    requireAdmin(requireAuth($token, ['GURU']));
    $db = getDB();
    $nis  = sanitize($d['NIS'] ?? '');
    $nisn = sanitize($d['NISN'] ?? '');
    $nik = sanitize($d['NIK'] ?? '');
    $regNo = sanitize($d['RegistrationNo'] ?? $d['No_Pendaftaran'] ?? $nis);
    $formasi = sanitize($d['Formasi'] ?? '');
    $kecamatan = sanitize($d['Kecamatan'] ?? '');
    $desa = sanitize($d['DesaKelurahan'] ?? $d['Desa_Kelurahan'] ?? '');
    $name = sanitize($d['FullName'] ?? '');
    $gender = sanitize($d['Gender'] ?? '');
    if (!in_array($gender, ['Laki-laki','Perempuan'], true)) $gender = '';
    $gradeLevel = sanitize($d['GradeLevel'] ?? '');
    $cid  = sanitize($d['ClassID'] ?? '');
    $user = $regNo;
    $pass = $regNo;

    if (!$nis || !$name || !$cid || !$gradeLevel) return ['success' => false, 'message' => 'Nomor Pendaftaran, Nama Peserta, Tingkatan, dan Wilayah Kerja wajib diisi.'];
    $levelCheck = $db->prepare("SELECT COUNT(*) FROM selection_levels WHERE LevelName=?");
    $levelCheck->execute([$gradeLevel]);
    if ((int)$levelCheck->fetchColumn() < 1) return ['success' => false, 'message' => 'Tingkatan tidak ditemukan pada master Pengaturan. Silakan pilih Tingkatan yang tersedia.'];
    $cStmt = $db->prepare("SELECT ClassName FROM classes WHERE ClassID=? LIMIT 1");
    $cStmt->execute([$cid]);
    $cname = $cStmt->fetchColumn() ?: sanitize($d['ClassName'] ?? '');

    ensureMaxCheatColumn();
    if (!empty($d['StudentID'])) {
        if ($pass) {
            $db->prepare("UPDATE students SET NIS=?,NISN=?,NIK=?,RegistrationNo=?,Formasi=?,Kecamatan=?,DesaKelurahan=?,FullName=?,Gender=?,GradeLevel=?,ClassID=?,ClassName=?,Username=?,PlainPassword=? WHERE StudentID=?")
               ->execute([$nis,$nisn,$nik,$regNo,$formasi,$kecamatan,$desa,$name,$gender,$gradeLevel,$cid,$cname,$user,$pass,$d['StudentID']]);
            $db->prepare("UPDATE users SET Username=?, FullName=?, PasswordHash=? WHERE RefID=? AND Role='SISWA'")
               ->execute([$user, $name, hashPassword($pass), $d['StudentID']]);
        } else {
            $db->prepare("UPDATE students SET NIS=?,NISN=?,NIK=?,RegistrationNo=?,Formasi=?,Kecamatan=?,DesaKelurahan=?,FullName=?,Gender=?,GradeLevel=?,ClassID=?,ClassName=?,Username=? WHERE StudentID=?")
               ->execute([$nis,$nisn,$nik,$regNo,$formasi,$kecamatan,$desa,$name,$gender,$gradeLevel,$cid,$cname,$user,$d['StudentID']]);
            $db->prepare("UPDATE users SET Username=?, FullName=? WHERE RefID=? AND Role='SISWA'")
               ->execute([$user, $name, $d['StudentID']]);
        }
        return ['success' => true, 'message' => 'Data siswa berhasil diperbarui.'];
    } else {
        $sid = generateId('STD');
        $finalPass = $pass ?: ($regNo ?: $nis);
        $db->prepare("INSERT INTO students (StudentID,NIS,NISN,NIK,RegistrationNo,Formasi,Kecamatan,DesaKelurahan,FullName,Gender,GradeLevel,ClassID,ClassName,Username,PlainPassword,CreatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
           ->execute([$sid,$nis,$nisn,$nik,$regNo,$formasi,$kecamatan,$desa,$name,$gender,$gradeLevel,$cid,$cname,$user,$finalPass,nowDateTime()]);
        $db->prepare("INSERT INTO users (UserID, Username, PasswordHash, Role, RefID, FullName, IsActive, CreatedAt) VALUES (?,?,?,?,?,?,?,?)")
           ->execute([generateId('USR'), $user, hashPassword($finalPass), 'SISWA', $sid, $name, 'TRUE', nowDateTime()]);
        return ['success' => true, 'message' => 'Siswa baru berhasil ditambahkan.'];
    }
}

function deleteStudent(string $token, string $id): array {
    requireAdmin(requireAuth($token, ['GURU']));
    $db = getDB();
    $db->prepare("DELETE FROM students WHERE StudentID=?")->execute([$id]);
    $db->prepare("DELETE FROM users WHERE RefID=? AND Role='SISWA'")->execute([$id]);
    return ['success' => true, 'message' => 'Data siswa berhasil dihapus.'];
}

function importStudentsBatch(string $token, array $rows): array {
    ensureStudentGenderColumn();
    requireAdmin(requireAuth($token, ['GURU']));
    if (empty($rows)) return ['success' => false, 'message' => 'Tidak ada data siswa untuk diimpor.'];
    $db = getDB();
    $classes = $db->query("SELECT * FROM classes")->fetchAll();
    $clsByName = [];
    foreach ($classes as $c) $clsByName[strtolower($c['ClassName'])] = $c;

    $imported = 0; $skipped = 0;
    foreach ($rows as $r) {
        $nis  = sanitize($r['No_Pendaftaran'] ?? $r['NIS'] ?? $r['nis'] ?? '');
        $nisn = sanitize($r['NISN'] ?? $r['nisn'] ?? '');
        $nik = sanitize($r['NIK'] ?? $r['nik'] ?? '');
        $regNo = sanitize($r['No_Pendaftaran'] ?? $r['RegistrationNo'] ?? $nis);
        $name = sanitize($r['Nama_Lengkap'] ?? $r['Nama'] ?? $r['FullName'] ?? $r['nama'] ?? '');
        $gender = sanitize($r['Jenis_Kelamin'] ?? $r['Gender'] ?? '');
        if (!in_array($gender, ['Laki-laki','Perempuan'], true)) $gender = '';
        $kec = sanitize($r['Kecamatan'] ?? $r['kecamatan'] ?? '');
        $desa = sanitize($r['Desa_Kelurahan'] ?? $r['DesaKelurahan'] ?? $r['desa_kelurahan'] ?? '');
        $formasi = sanitize($r['Formasi'] ?? $r['formasi'] ?? '');
        $clsIn = sanitize($r['Kelas'] ?? $r['ClassName'] ?? $r['kelas'] ?? trim($kec . ' - ' . $desa, ' -'));
        $user = $regNo;
        $pass = '';

        if (!$nis || !$name || !$clsIn) { $skipped++; continue; }

        $key = strtolower($clsIn);
        if (!isset($clsByName[$key])) {
            $newCid = generateId('CLS');
            preg_match('/\d+/', $clsIn, $m);
            $lvl = $m[0] ?? '7';
            $db->prepare("INSERT INTO classes (ClassID, ClassName, GradeLevel, CreatedAt) VALUES (?,?,?,?)")
               ->execute([$newCid, $clsIn, $lvl, nowDateTime()]);
            $clsByName[$key] = ['ClassID' => $newCid, 'ClassName' => $clsIn, 'GradeLevel' => $lvl];
        }
        $cObj = $clsByName[$key];
        try {
            ensureMaxCheatColumn();
            $sid = generateId('STD');
            $db->prepare("INSERT INTO students (StudentID,NIS,NISN,NIK,RegistrationNo,Formasi,Kecamatan,DesaKelurahan,FullName,Gender,ClassID,ClassName,Username,PlainPassword,CreatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
               ->execute([$sid,$nis,$nisn,$nik,$regNo,$formasi,$kec,$desa,$name,$gender,$cObj['ClassID'],$cObj['ClassName'],$user,($regNo ?: $nis),nowDateTime()]);
            $db->prepare("INSERT INTO users (UserID, Username, PasswordHash, Role, RefID, FullName, IsActive, CreatedAt) VALUES (?,?,?,?,?,?,?,?)")
               ->execute([generateId('USR'), $user, hashPassword($regNo ?: $nis), 'SISWA', $sid, $name, 'TRUE', nowDateTime()]);
            $imported++;
        } catch (Throwable $e) {
            $skipped++;
        }
    }
    return ['success' => true, 'importedCount' => $imported, 'skippedCount' => $skipped, 'message' => "Berhasil mengimpor $imported siswa ($skipped dilewati/duplikat)."];
}

/* ============================================================================
 * 3. BANK SOAL & 5 JENIS SOAL (PG, PGK, MENJODOHKAN, BENAR_SALAH, ESSAY)
 * ============================================================================ */

function saveQuestionBank(string $token, array $d): array {
    $session = requireAuth($token, ['GURU']);
    $db = getDB();
    $title = sanitize($d['BankTitle'] ?? '');
    $tid   = sanitize($d['TeacherID'] ?? '') ?: $session['RefID'];
    $sid   = sanitize($d['SubjectID'] ?? '');
    $lvl   = sanitize($d['ClassLevel'] ?? '');
    $topic = sanitize($d['Topic'] ?? '');
    $obj   = sanitize($d['LearningObjective'] ?? '');
    if (!$title || !$sid || !$lvl) return ['success' => false, 'message' => 'Judul Bank Soal, Mapel, dan Tingkat Kelas wajib diisi.'];
    assertSubjectAllowed($session, $sid);

    $tName = $db->query("SELECT FullName FROM teachers WHERE TeacherID=" . $db->quote($tid))->fetchColumn() ?: $session['FullName'];
    $sName = $db->query("SELECT SubjectName FROM subjects WHERE SubjectID=" . $db->quote($sid))->fetchColumn() ?: '';

    if (!empty($d['BankID'])) {
        $db->prepare("UPDATE question_banks SET BankTitle=?, TeacherID=?, TeacherName=?, SubjectID=?, SubjectName=?, ClassLevel=?, Topic=?, LearningObjective=? WHERE BankID=?")
           ->execute([$title, $tid, $tName, $sid, $sName, $lvl, $topic, $obj, $d['BankID']]);
        return ['success' => true, 'message' => 'Bank soal berhasil diperbarui.'];
    }
    $bid = generateId('BNK');
    $db->prepare("INSERT INTO question_banks (BankID, BankTitle, TeacherID, TeacherName, SubjectID, SubjectName, ClassLevel, Topic, LearningObjective, CreatedAt) VALUES (?,?,?,?,?,?,?,?,?,?)")
       ->execute([$bid, $title, $tid, $tName, $sid, $sName, $lvl, $topic, $obj, nowDateTime()]);
    return ['success' => true, 'BankID' => $bid, 'message' => 'Bank soal baru berhasil dibuat.'];
}

function deleteQuestionBank(string $token, string $bankId): array {
    requireAuth($token, ['GURU']);
    $db = getDB();
    $qIds = $db->prepare("SELECT QuestionID FROM questions WHERE BankID=?");
    $qIds->execute([$bankId]);
    foreach ($qIds->fetchAll(PDO::FETCH_COLUMN) as $qid) {
        $db->prepare("DELETE FROM question_options WHERE QuestionID=?")->execute([$qid]);
    }
    $db->prepare("DELETE FROM questions WHERE BankID=?")->execute([$bankId]);
    $db->prepare("DELETE FROM question_banks WHERE BankID=?")->execute([$bankId]);
    return ['success' => true, 'message' => 'Bank soal beserta seluruh butir soalnya berhasil dihapus.'];
}

function getQuestionsByFilter(string $token, array $f = []): array {
    $session = requireAuth($token, ['GURU']);
    ensureMaxCheatColumn();
    ensureStudentGenderColumn();
    $scope = getTeacherScope($session);
    $db = getDB();
    $sql = "SELECT q.*, b.BankTitle, b.SubjectID, b.SubjectName, b.ClassLevel, b.Topic
            FROM questions q LEFT JOIN question_banks b ON b.BankID = q.BankID WHERE 1=1";
    $params = [];
    if (!$scope['isAdmin']) {
        if (empty($scope['subjectIds'])) return ['success' => true, 'questions' => []];
        $ph = implode(',', array_fill(0, count($scope['subjectIds']), '?'));
        $sql .= " AND b.SubjectID IN ($ph)";
        $params = array_merge($params, $scope['subjectIds']);
    }
    if (!empty($f['BankID'])) { $sql .= " AND q.BankID = ?"; $params[] = $f['BankID']; }
    if (!empty($f['SubjectID'])) { $sql .= " AND b.SubjectID = ?"; $params[] = $f['SubjectID']; }
    if (!empty($f['ClassLevel'])) { $sql .= " AND b.ClassLevel = ?"; $params[] = $f['ClassLevel']; }
    if (!empty($f['QuestionType'])) { $sql .= " AND q.QuestionType = ?"; $params[] = $f['QuestionType']; }
    if (!empty($f['Topic'])) { $sql .= " AND LOWER(b.Topic) LIKE ?"; $params[] = '%' . strtolower($f['Topic']) . '%'; }
    $sql .= " ORDER BY COALESCE(q.SortOrder, 0) ASC, q.CreatedAt ASC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $qs = $stmt->fetchAll();

    $optStmt = $db->prepare("SELECT * FROM question_options WHERE QuestionID = ? ORDER BY OptionLabel ASC");
    foreach ($qs as &$q) {
        $decoded = json_decode($q['AnswerKeyJSON'], true);
        $q['AnswerKey'] = ($decoded !== null) ? $decoded : $q['AnswerKeyJSON'];
        $optStmt->execute([$q['QuestionID']]);
        $q['Options'] = $optStmt->fetchAll();
    }
    return ['success' => true, 'questions' => $qs];
}

function saveQuestionItem(string $token, array $p): array {
    requireAuth($token, ['GURU']);
    ensureMaxCheatColumn();
    $db = getDB();
    $bankId = sanitize($p['BankID'] ?? '');
    $qType  = sanitize($p['QuestionType'] ?? '');
    $qText  = sanitize($p['QuestionText'] ?? '');
    $diff   = sanitize($p['Difficulty'] ?? 'Sedang');
    $weight = (float)($p['Weight'] ?? 1);
    $sMode  = sanitize($p['ScoringMode'] ?? 'PARTIAL');
    $disc   = sanitize($p['Discussion'] ?? '');

    if (!$bankId || !$qType || !$qText) return ['success' => false, 'message' => 'Bank Soal, Jenis Soal, dan Teks Soal wajib diisi.'];

    $qImg = sanitize($p['QuestionImageURL'] ?? '');
    if (!empty($p['questionImageBase64']) && !empty($p['questionImageMime'])) {
        $qImg = saveBase64Image($p['questionImageBase64'], $p['questionImageMime'], 'q_img_');
    }
    $imgPos = strtolower(sanitize($p['ImagePosition'] ?? 'bottom'));
    if (!in_array($imgPos, ['bottom', 'top', 'left', 'right'], true)) $imgPos = 'bottom';

    $optsIn = is_array($p['Options'] ?? null) ? $p['Options'] : [];
    $prepOpts = [];
    $answerKey = null;

    if ($qType === 'PG') {
        if (count($optsIn) !== 5) return ['success' => false, 'message' => 'Soal PG wajib memiliki tepat 5 opsi (A, B, C, D, E).'];
        $correctLbl = '';
        foreach ($optsIn as $idx => $o) {
            $lbl = chr(65 + $idx);
            $oImg = sanitize($o['OptionImageURL'] ?? '');
            if (!empty($o['imageBase64']) && !empty($o['imageMime'])) $oImg = saveBase64Image($o['imageBase64'], $o['imageMime'], 'opt_');
            $isCorr = isTrueFlag($o['IsCorrect'] ?? false);
            if ($isCorr) $correctLbl = $lbl;
            $prepOpts[] = [$lbl, sanitize($o['OptionText'] ?? ''), $oImg, '', $isCorr ? 'TRUE' : 'FALSE'];
        }
        if (!$correctLbl) return ['success' => false, 'message' => 'Pilih 1 kunci jawaban benar untuk soal PG.'];
        $answerKey = $correctLbl;
    } elseif ($qType === 'PGK') {
        if (count($optsIn) < 3) return ['success' => false, 'message' => 'Soal PGK minimal memiliki 3 opsi.'];
        $corrArr = [];
        foreach ($optsIn as $idx => $o) {
            $lbl = sanitize($o['OptionLabel'] ?? '') ?: chr(65 + $idx);
            $oImg = sanitize($o['OptionImageURL'] ?? '');
            if (!empty($o['imageBase64']) && !empty($o['imageMime'])) $oImg = saveBase64Image($o['imageBase64'], $o['imageMime'], 'opt_');
            $isCorr = isTrueFlag($o['IsCorrect'] ?? false);
            if ($isCorr) $corrArr[] = $lbl;
            $prepOpts[] = [$lbl, sanitize($o['OptionText'] ?? ''), $oImg, '', $isCorr ? 'TRUE' : 'FALSE'];
        }
        if (empty($corrArr)) return ['success' => false, 'message' => 'Pilih minimal 1 kunci jawaban benar untuk PGK.'];
        $answerKey = $corrArr;
    } elseif ($qType === 'MENJODOHKAN') {
        if (count($optsIn) < 2) return ['success' => false, 'message' => 'Soal Menjodohkan minimal memiliki 2 pasangan.'];
        $pairMap = [];
        foreach ($optsIn as $idx => $o) {
            $lbl = sanitize($o['OptionLabel'] ?? '') ?: (string)($idx + 1);
            $oImg = sanitize($o['OptionImageURL'] ?? '');
            if (!empty($o['imageBase64']) && !empty($o['imageMime'])) $oImg = saveBase64Image($o['imageBase64'], $o['imageMime'], 'pair_');
            $pair = sanitize($o['PairText'] ?? '');
            $pairMap[$lbl] = $pair;
            $prepOpts[] = [$lbl, sanitize($o['OptionText'] ?? ''), $oImg, $pair, 'TRUE'];
        }
        $answerKey = $pairMap;
    } elseif ($qType === 'BENAR_SALAH') {
        if (count($optsIn) < 1) return ['success' => false, 'message' => 'Soal Benar/Salah minimal memiliki 1 pernyataan.'];
        $tfMap = [];
        foreach ($optsIn as $idx => $o) {
            $lbl = sanitize($o['OptionLabel'] ?? '') ?: (string)($idx + 1);
            $oImg = sanitize($o['OptionImageURL'] ?? '');
            if (!empty($o['imageBase64']) && !empty($o['imageMime'])) $oImg = saveBase64Image($o['imageBase64'], $o['imageMime'], 'tf_');
            $val = strtoupper(sanitize($o['PairText'] ?? ($o['IsCorrect'] ? 'BENAR' : 'SALAH')));
            $norm = ($val === 'SALAH' || $val === 'S' || $val === 'FALSE') ? 'SALAH' : 'BENAR';
            $tfMap[$lbl] = $norm;
            $prepOpts[] = [$lbl, sanitize($o['OptionText'] ?? ''), $oImg, $norm, $norm === 'BENAR' ? 'TRUE' : 'FALSE'];
        }
        $answerKey = $tfMap;
    } elseif ($qType === 'ESSAY') {
        $answerKey = 'KOREKSI_MANUAL';
    }

    $qid = sanitize($p['QuestionID'] ?? '');
    $keyJson = json_encode($answerKey, JSON_UNESCAPED_UNICODE);
    $now = nowDateTime();
    $createdAt = !empty($p['CreatedAtOverride']) ? sanitize($p['CreatedAtOverride']) : $now;

    if ($qid) {
        $db->prepare("UPDATE questions SET BankID=?, QuestionType=?, QuestionText=?, QuestionImageURL=?, ImagePosition=?, Difficulty=?, Weight=?, AnswerKeyJSON=?, ScoringMode=?, Discussion=?, UpdatedAt=? WHERE QuestionID=?")
           ->execute([$bankId, $qType, $qText, $qImg, $imgPos, $diff, $weight, $keyJson, $sMode, $disc, $now, $qid]);
        $db->prepare("DELETE FROM question_options WHERE QuestionID=?")->execute([$qid]);
    } else {
        $sortOrder = isset($p['SortOrder']) ? (int)$p['SortOrder'] : 0;
        if ($sortOrder <= 0) {
            $maxSt = $db->prepare("SELECT COALESCE(MAX(SortOrder), 0) FROM questions WHERE BankID=?");
            $maxSt->execute([$bankId]);
            $sortOrder = ((int)$maxSt->fetchColumn()) + 1;
        }
        $qid = generateId('QST');
        $db->prepare("INSERT INTO questions (QuestionID, BankID, QuestionType, QuestionText, QuestionImageURL, ImagePosition, SortOrder, Difficulty, Weight, AnswerKeyJSON, ScoringMode, Discussion, CreatedAt, UpdatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
           ->execute([$qid, $bankId, $qType, $qText, $qImg, $imgPos, $sortOrder, $diff, $weight, $keyJson, $sMode, $disc, $createdAt, $now]);
    }

    $insOpt = $db->prepare("INSERT INTO question_options (OptionID, QuestionID, OptionLabel, OptionText, OptionImageURL, PairText, IsCorrect) VALUES (?,?,?,?,?,?,?)");
    foreach ($prepOpts as $o) {
        $insOpt->execute([generateId('OPT'), $qid, $o[0], $o[1], $o[2], $o[3], $o[4]]);
    }
    return ['success' => true, 'QuestionID' => $qid, 'message' => 'Butir soal berhasil disimpan.'];
}

function deleteQuestionItem(string $token, string $qid): array {
    requireAuth($token, ['GURU']);
    $db = getDB();
    $db->prepare("DELETE FROM question_options WHERE QuestionID=?")->execute([$qid]);
    $db->prepare("DELETE FROM questions WHERE QuestionID=?")->execute([$qid]);
    return ['success' => true, 'message' => 'Butir soal berhasil dihapus.'];
}

function moveQuestionToBank(string $token, string $qid, string $targetBankId): array {
    requireAuth($token, ['GURU']);
    getDB()->prepare("UPDATE questions SET BankID=?, UpdatedAt=? WHERE QuestionID=?")->execute([$targetBankId, nowDateTime(), $qid]);
    return ['success' => true, 'message' => 'Soal berhasil dipindahkan ke bank soal tujuan.'];
}

/* ============================================================================
 * 4. IMPOR SOAL MICROSOFT WORD (.DOCX) + GAMBAR + MATH EQUATION (OMATH -> LATEX)
 * ============================================================================ */

function generateOfficialWordTemplate(string $token): array {
    requireAuth($token, ['GURU']);
    if (!class_exists('ZipArchive')) {
        return ['success' => false, 'message' => 'Ekstensi PHP ZipArchive belum aktif di XAMPP (aktifkan extension=zip di php.ini).'];
    }
    $lines = [
        'TEMPLATE RESMI IMPOR SOAL CBT PRO (MENDUKUNG GAMBAR & MATH EQUATION)',
        'Petunjuk Penggunaan:',
        '1. Pisahkan setiap nomor soal dengan penanda [SOAL].',
        '2. Sisipkan gambar langsung di bawah baris soal atau opsi jawaban.',
        '3. Anda dapat menulis rumus menggunakan Equation bawaan Word atau LaTeX.',
        '--------------------------------------------------------------------------------',
        '[SOAL]', 'NO: 1', 'JENIS: PG', 'BOBOT: 2', 'KESULITAN: Mudah',
        'SOAL: Zat hijau daun yang berfungsi menyerap cahaya matahari pada proses fotosintesis disebut...',
        'A. Stomata', 'B. Klorofil', 'C. Kambium', 'D. Xilem', 'E. Floem', 'KUNCI: B',
        'PEMBAHASAN: Klorofil adalah pigmen hijau penyerap energi cahaya.', '',
        '[SOAL]', 'NO: 2', 'JENIS: PGK', 'BOBOT: 3', 'KESULITAN: Sedang',
        'SOAL: Manakah yang termasuk perangkat keluaran (Output Device)? (Pilih lebih dari satu)',
        'A. Monitor', 'B. Speaker', 'C. Keyboard', 'D. Printer', 'E. Scanner', 'KUNCI: A, B, D',
        'PEMBAHASAN: Monitor, Speaker, dan Printer menghasilkan keluaran.', '',
        '[SOAL]', 'NO: 3', 'JENIS: MENJODOHKAN', 'BOBOT: 4', 'KESULITAN: Sedang',
        'SOAL: Pasangkan besaran pokok berikut dengan satuan SI yang tepat!',
        'PASANGAN_1: Panjang => Meter (m)', 'PASANGAN_2: Massa => Kilogram (kg)', 'PASANGAN_3: Suhu => Kelvin (K)',
        'PEMBAHASAN: Satuan SI standar.', '',
        '[SOAL]', 'NO: 4', 'JENIS: BENAR_SALAH', 'BOBOT: 3', 'KESULITAN: Sukar',
        'SOAL: Tentukan apakah pernyataan berikut BENAR atau SALAH!',
        'PERNYATAAN_1: Bumi mengelilingi matahari dalam ~365,25 hari. => BENAR',
        'PERNYATAAN_2: Planet terdekat dari matahari adalah Venus. => SALAH',
        'PEMBAHASAN: Planet terdekat adalah Merkurius.', '',
        '[SOAL]', 'NO: 5', 'JENIS: ESSAY', 'BOBOT: 10', 'KESULITAN: Sedang',
        'SOAL: Jelaskan perbedaan besaran pokok dan besaran turunan beserta contohnya!',
        'PEMBAHASAN: Koreksi manual oleh guru.'
    ];

    $bodyXml = '';
    foreach ($lines as $ln) {
        $esc = htmlspecialchars($ln, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $bodyXml .= '<w:p><w:r><w:t xml:space="preserve">' . $esc . '</w:t></w:r></w:p>';
    }

    $tmp = tempnam(sys_get_temp_dir(), 'cbt_tpl_') . '.docx';
    $zip = new ZipArchive();
    $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
    $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>' . $bodyXml . '</w:body></w:document>');
    $zip->close();

    $b64 = base64_encode(file_get_contents($tmp));
    @unlink($tmp);
    return ['success' => true, 'fileName' => 'Template_Soal_CBT_Pro.docx', 'base64Docx' => $b64];
}

function oMathToLatex(DOMNode $node): string {
    $name = $node->localName;
    if ($name === 't') return $node->textContent;
    if ($name === 'f') { // Fraction
        $num = ''; $den = '';
        foreach ($node->childNodes as $ch) {
            if ($ch->localName === 'num') $num = oMathToLatex($ch);
            if ($ch->localName === 'den') $den = oMathToLatex($ch);
        }
        return '\\frac{' . trim($num) . '}{' . trim($den) . '}';
    }
    if ($name === 'sSup') { // Superscript
        $e = ''; $sup = '';
        foreach ($node->childNodes as $ch) {
            if ($ch->localName === 'e') $e = oMathToLatex($ch);
            if ($ch->localName === 'sup') $sup = oMathToLatex($ch);
        }
        return trim($e) . '^{' . trim($sup) . '}';
    }
    if ($name === 'sSub') { // Subscript
        $e = ''; $sub = '';
        foreach ($node->childNodes as $ch) {
            if ($ch->localName === 'e') $e = oMathToLatex($ch);
            if ($ch->localName === 'sub') $sub = oMathToLatex($ch);
        }
        return trim($e) . '_{' . trim($sub) . '}';
    }
    if ($name === 'rad') { // Radical / sqrt
        $deg = ''; $e = '';
        foreach ($node->childNodes as $ch) {
            if ($ch->localName === 'deg') $deg = trim(oMathToLatex($ch));
            if ($ch->localName === 'e') $e = trim(oMathToLatex($ch));
        }
        return $deg !== '' ? '\\sqrt[' . $deg . ']{' . $e . '}' : '\\sqrt{' . $e . '}';
    }
    $out = '';
    foreach ($node->childNodes as $ch) $out .= oMathToLatex($ch);
    return $out;
}

function parseWordDocumentForPreview(string $token, array $filePayload): array {
    requireAuth($token, ['GURU']);
    if (!class_exists('ZipArchive')) {
        return ['success' => false, 'message' => 'Ekstensi PHP ZipArchive belum aktif di XAMPP.'];
    }
    $b64 = preg_replace('/^data:.*;base64,/', '', $filePayload['base64Data'] ?? '');
    if (!$b64) return ['success' => false, 'message' => 'File dokumen Word kosong.'];

    $tmp = tempnam(sys_get_temp_dir(), 'cbt_docx_') . '.docx';
    file_put_contents($tmp, base64_decode($b64));

    $zip = new ZipArchive();
    if ($zip->open($tmp) !== true) {
        @unlink($tmp);
        return ['success' => false, 'message' => 'Gagal membuka file .docx. Pastikan format file benar.'];
    }

    // 1. Baca relasi gambar (word/_rels/document.xml.rels)
    $relMap = [];
    $relsXml = $zip->getFromName('word/_rels/document.xml.rels');
    if ($relsXml) {
        $rDom = new DOMDocument();
        @$rDom->loadXML($relsXml);
        foreach ($rDom->getElementsByTagName('Relationship') as $rel) {
            $id = $rel->getAttribute('Id');
            $target = $rel->getAttribute('Target');
            if (stripos($target, 'media/') !== false) {
                $mediaPath = 'word/' . ltrim($target, '/');
                $bin = $zip->getFromName($mediaPath);
                if ($bin !== false) {
                    $ext = pathinfo($mediaPath, PATHINFO_EXTENSION) ?: 'png';
                    $fname = 'word_img_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                    file_put_contents(UPLOAD_DIR . $fname, $bin);
                    $relMap[$id] = 'uploads/' . $fname;
                }
            }
        }
    }

    // 2. Parse word/document.xml (teks + oMath + gambar)
    $docXml = $zip->getFromName('word/document.xml');
    $zip->close();
    @unlink($tmp);
    if (!$docXml) return ['success' => false, 'message' => 'Struktur word/document.xml tidak ditemukan.'];

    $dom = new DOMDocument();
    @$dom->loadXML($docXml);
    $xpath = new DOMXPath($dom);
    $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
    $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
    $xpath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
    $xpath->registerNamespace('m', 'http://schemas.openxmlformats.org/officeDocument/2006/math');

    $extractedLines = [];
    foreach ($xpath->query('//w:body//w:p') as $p) {
        $text = '';
        $images = [];
        foreach ($p->childNodes as $ch) {
            $ln = $ch->localName;
            if ($ln === 'oMath' || $ln === 'oMathPara') {
                $latex = trim(oMathToLatex($ch));
                if ($latex !== '') $text .= ' \\(' . $latex . '\\) ';
            } elseif ($ln === 'r') {
                foreach ($xpath->query('.//w:t', $ch) as $tNode) {
                    $text .= $tNode->textContent;
                }
                foreach ($xpath->query('.//a:blip', $ch) as $blip) {
                    $rid = $blip->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed');
                    if ($rid && isset($relMap[$rid])) $images[] = $relMap[$rid];
                }
            }
        }
        $text = trim($text);
        if ($text !== '' || !empty($images)) {
            $extractedLines[] = ['text' => $text, 'images' => $images];
        }
    }

    // Kelompokkan blok soal
    $rawBlocks = [];
    $curBlock = [];
    foreach ($extractedLines as $line) {
        $t = $line['text'];
        if (str_starts_with($t, 'TEMPLATE RESMI IMPOR SOAL') || str_starts_with($t, 'Petunjuk Penggunaan:') || str_starts_with($t, '---')) continue;
        if (preg_match('/^[123]\.\s*(Pisahkan|Sisipkan|Jangan|Anda dapat)/i', $t)) continue;

        if (preg_match('/^\[SOAL\]$/i', $t)) {
            if (!empty($curBlock)) { $rawBlocks[] = $curBlock; $curBlock = []; }
            continue;
        }
        $curBlock[] = $line;
    }
    if (!empty($curBlock)) $rawBlocks[] = $curBlock;

    $parsed = [];
    foreach ($rawBlocks as $i => $blk) {
        $parsed[] = parseSingleWordBlockPhp($blk, $i + 1);
    }

    return [
        'success'      => true,
        'totalRead'    => count($parsed),
        'validCount'   => count(array_filter($parsed, fn($q) => $q['isValid'])),
        'invalidCount' => count(array_filter($parsed, fn($q) => !$q['isValid'])),
        'questions'    => $parsed
    ];
}

function parseSingleWordBlockPhp(array $lines, int $defaultNo): array {
    $item = [
        'Number' => $defaultNo, 'QuestionType' => 'PG', 'Weight' => 1, 'Difficulty' => 'Sedang',
        'QuestionText' => '', 'QuestionImageURL' => '', 'Options' => [], 'AnswerKeyRaw' => '',
        'Discussion' => '', 'ScoringMode' => 'PARTIAL', 'isValid' => true, 'errors' => []
    ];
    $active = 'QUESTION';
    $optIdx = -1;

    foreach ($lines as $ln) {
        $txt = $ln['text'] ?? '';
        $imgs = $ln['images'] ?? [];

        if (preg_match('/^NO\s*:\s*(\d+)/i', $txt, $m)) { $item['Number'] = (int)$m[1]; continue; }
        if (preg_match('/^JENIS\s*:\s*(.+)/i', $txt, $m)) {
            $rt = strtoupper(trim($m[1]));
            if (in_array($rt, ['PG','PILIHAN GANDA'])) $item['QuestionType'] = 'PG';
            elseif (in_array($rt, ['PGK','PILIHAN GANDA KOMPLEKS'])) $item['QuestionType'] = 'PGK';
            elseif ($rt === 'MENJODOHKAN') $item['QuestionType'] = 'MENJODOHKAN';
            elseif (in_array($rt, ['BENAR_SALAH','BENAR/SALAH','BS'])) $item['QuestionType'] = 'BENAR_SALAH';
            elseif (in_array($rt, ['ESSAY','ESAI','URAIAN','ISIAN'])) $item['QuestionType'] = 'ESSAY';
            else { $item['QuestionType'] = $rt; $item['errors'][] = "Jenis soal '$rt' tidak dikenali."; }
            continue;
        }
        if (preg_match('/^BOBOT\s*:\s*(.+)/i', $txt, $m)) { $item['Weight'] = (float)trim($m[1]) ?: 1; continue; }
        if (preg_match('/^KESULITAN\s*:\s*(.+)/i', $txt, $m)) { $item['Difficulty'] = trim($m[1]) ?: 'Sedang'; continue; }
        if (preg_match('/^KUNCI\s*:\s*(.+)/i', $txt, $m)) { $item['AnswerKeyRaw'] = trim($m[1]); $active = 'KEY'; continue; }
        if (preg_match('/^PEMBAHASAN\s*:\s*(.*)/i', $txt, $m)) { $item['Discussion'] = trim($m[1]); $active = 'DISCUSSION'; continue; }
        if (preg_match('/^(SOAL|PERTANYAAN|PETUNJUK)\s*:\s*(.*)/i', $txt, $m)) {
            $item['QuestionText'] = trim($m[2]);
            if (!empty($imgs) && !$item['QuestionImageURL']) $item['QuestionImageURL'] = $imgs[0];
            $active = 'QUESTION'; $optIdx = -1; continue;
        }
        if (preg_match('/^PASANGAN[_\s]*(\d+)\s*:\s*(.+)/i', $txt, $m)) {
            $parts = preg_split('/\s*=>\s*|\s*\|\s*/', trim($m[2]));
            $item['Options'][] = ['OptionLabel' => $m[1], 'OptionText' => trim($parts[0] ?? ''), 'OptionImageURL' => $imgs[0] ?? '', 'PairText' => trim($parts[1] ?? ''), 'IsCorrect' => true];
            $active = 'OPTION'; $optIdx = count($item['Options']) - 1; continue;
        }
        if (preg_match('/^PERNYATAAN[_\s]*(\d+)\s*:\s*(.+)/i', $txt, $m)) {
            $parts = preg_split('/\s*=>\s*|\s*\|\s*/', trim($m[2]));
            $rk = strtoupper(trim($parts[1] ?? 'BENAR'));
            $nk = in_array($rk, ['SALAH','S','FALSE']) ? 'SALAH' : 'BENAR';
            $item['Options'][] = ['OptionLabel' => $m[1], 'OptionText' => trim($parts[0] ?? ''), 'OptionImageURL' => $imgs[0] ?? '', 'PairText' => $nk, 'IsCorrect' => ($nk === 'BENAR')];
            $active = 'OPTION'; $optIdx = count($item['Options']) - 1; continue;
        }
        if (preg_match('/^([A-F])[\.\)]\s*(.*)/i', $txt, $m)) {
            $item['Options'][] = ['OptionLabel' => strtoupper($m[1]), 'OptionText' => trim($m[2]), 'OptionImageURL' => $imgs[0] ?? '', 'PairText' => '', 'IsCorrect' => false];
            $active = 'OPTION'; $optIdx = count($item['Options']) - 1; continue;
        }

        if ($active === 'OPTION' && $optIdx >= 0) {
            if ($txt) $item['Options'][$optIdx]['OptionText'] .= ' ' . $txt;
            if (!empty($imgs) && !$item['Options'][$optIdx]['OptionImageURL']) $item['Options'][$optIdx]['OptionImageURL'] = $imgs[0];
        } elseif ($active === 'DISCUSSION') {
            if ($txt) $item['Discussion'] .= ' ' . $txt;
        } else {
            if ($txt) $item['QuestionText'] .= ($item['QuestionText'] ? "\n" : '') . $txt;
            if (!empty($imgs) && !$item['QuestionImageURL']) $item['QuestionImageURL'] = $imgs[0];
        }
    }

    if ($item['QuestionType'] === 'PG') {
        $k = strtoupper(trim($item['AnswerKeyRaw']));
        foreach ($item['Options'] as &$o) $o['IsCorrect'] = ($o['OptionLabel'] === $k);
        if (!$item['QuestionText'] && !$item['QuestionImageURL']) $item['errors'][] = 'Teks soal kosong.';
        $pgLabels = array_column($item['Options'], 'OptionLabel'); sort($pgLabels);
        if ($pgLabels !== ['A','B','C','D','E']) $item['errors'][] = 'PG wajib memiliki tepat lima opsi berlabel A, B, C, D, E.';
        if (!$k) $item['errors'][] = 'Kunci PG belum ditentukan.';
    } elseif ($item['QuestionType'] === 'PGK') {
        $keys = array_filter(preg_split('/[\s,;]+/', strtoupper($item['AnswerKeyRaw'])));
        foreach ($item['Options'] as &$o) $o['IsCorrect'] = in_array($o['OptionLabel'], $keys, true);
        if (empty($keys)) $item['errors'][] = 'Kunci PGK belum ditentukan.';
    } elseif ($item['QuestionType'] === 'ESSAY') {
        $item['Options'] = [];
        $item['AnswerKeyRaw'] = 'KOREKSI_MANUAL';
        if (!$item['QuestionText'] && !$item['QuestionImageURL']) $item['errors'][] = 'Teks soal Essay kosong.';
    }
    $item['isValid'] = empty($item['errors']);
    return $item;
}

function commitWordImportQuestions(string $token, string $bankId, array $list): array {
    requireAuth($token, ['GURU']);
    ensureMaxCheatColumn();
    $db = getDB();
    $maxSt = $db->prepare("SELECT COALESCE(MAX(SortOrder), 0) FROM questions WHERE BankID=?");
    $maxSt->execute([$bankId]);
    $baseOrder = (int)$maxSt->fetchColumn();
    $baseTs = time();

    $saved = 0; $failed = [];
    foreach (array_values($list) as $idx => $q) {
        $q['BankID'] = $bankId;
        $q['SortOrder'] = $baseOrder + $idx + 1;
        $q['CreatedAtOverride'] = date('Y-m-d H:i:s', $baseTs + $idx);
        $r = saveQuestionItem($token, $q);
        if ($r['success']) $saved++;
        else $failed[] = 'No ' . ($q['Number'] ?? ($idx + 1)) . ': ' . $r['message'];
    }
    return ['success' => true, 'savedCount' => $saved, 'failedItems' => $failed, 'message' => "Berhasil mengimpor $saved butir soal ke Bank Soal sesuai urutan template!"];
}

/* ============================================================================
 * 5. MANAJEMEN UJIAN, SISWA, PENILAIAN, ANALISIS & MONITORING
 * ============================================================================ */

function saveExam(string $token, array $p): array {
    $session = requireAuth($token, ['GURU']);
    $db = getDB();
    $title = sanitize($p['ExamTitle'] ?? '');
    $sid   = sanitize($p['SubjectID'] ?? '');
    $cids  = is_array($p['ClassIDs'] ?? null) ? implode(',', $p['ClassIDs']) : sanitize($p['ClassIDs'] ?? '');
    $tid   = sanitize($p['TeacherID'] ?? '') ?: $session['RefID'];
    $date  = sanitize($p['ExamDate'] ?? '');
    $start = substr(sanitize($p['StartTime'] ?? '07:00'), 0, 5);
    $end   = substr(sanitize($p['EndTime'] ?? '09:00'), 0, 5);
    $dur   = (int)($p['DurationMinutes'] ?? 60);
    $bid   = sanitize($p['BankID'] ?? '');
    $meth  = sanitize($p['SelectionMethod'] ?? 'RANDOM');
    $randQ = isTrueFlag($p['RandomizeQuestions'] ?? false) ? 'TRUE' : 'FALSE';
    $randO = isTrueFlag($p['RandomizeOptions'] ?? false) ? 'TRUE' : 'FALSE';
    ensureMaxCheatColumn();
    assertSubjectAllowed($session, $sid);
    $maxA  = (int)($p['MaxAttempts'] ?? 1);
    $maxCh = max(0, (int)($p['MaxCheatViolations'] ?? 0));
    $minSb = max(0, (int)($p['MinSubmitMinutes'] ?? 0));
    $manualUrl = sanitize($p['ManualExamURL'] ?? '');
    if ($manualUrl !== '' && !preg_match('/^https?:\/\//i', $manualUrl)) {
        return ['success' => false, 'message' => 'Link ujian harus menggunakan alamat http:// atau https://.'];
    }
    $maxNonEssay = (float)($p['MaxNonEssayScore'] ?? 100);
    if ($maxNonEssay <= 0 || $maxNonEssay > 100) $maxNonEssay = 100;
    $tok   = strtoupper(sanitize($p['Token'] ?? ''));
    $shSc  = isTrueFlag($p['ShowScore'] ?? false) ? 'TRUE' : 'FALSE';
    $shDi  = isTrueFlag($p['ShowDiscussion'] ?? false) ? 'TRUE' : 'FALSE';
    $kkm   = (float)($p['KKM'] ?? 75);
    $stat  = sanitize($p['Status'] ?? 'Draft');

    if (!$title || !$sid || !$cids || !$date || !$bid) return ['success' => false, 'message' => 'Lengkapi Nama Ujian, Mapel, Kelas, Tanggal, dan Bank Soal.'];

    $allQs = getQuestionsByFilter($token, ['BankID' => $bid])['questions'];
    if (empty($allQs)) return ['success' => false, 'message' => 'Bank soal yang dipilih masih kosong.'];

    if ($meth === 'MANUAL') {
        $selIds = $p['SelectedQuestionIDs'] ?? [];
        $selIds = array_values(array_unique($selIds));
        $selected = array_values(array_filter($allQs, fn($q) => in_array($q['QuestionID'], $selIds, true))); 
        if (empty($selected)) return ['success' => false, 'message' => 'Pilih minimal 1 soal secara manual.'];
    } else {
        $uniqueQuestions = [];
        foreach ($allQs as $question) $uniqueQuestions[$question['QuestionID']] = $question;
        $allQs = array_values($uniqueQuestions);
        shuffle($allQs);
        $cnt = (int)($p['QuestionCount'] ?? count($allQs));
        $selected = array_slice($allQs, 0, min($cnt, count($allQs)));
    }

    $sName = $db->query("SELECT SubjectName FROM subjects WHERE SubjectID=" . $db->quote($sid))->fetchColumn() ?: '';
    $tName = $db->query("SELECT FullName FROM teachers WHERE TeacherID=" . $db->quote($tid))->fetchColumn() ?: $session['FullName'];
    $examId = sanitize($p['ExamID'] ?? '');

    if ($examId) {
        $db->prepare("UPDATE exams SET ExamTitle=?, SubjectID=?, SubjectName=?, ClassIDs=?, TeacherID=?, TeacherName=?, ExamDate=?, StartTime=?, EndTime=?, DurationMinutes=?, QuestionCount=?, BankID=?, SelectionMethod=?, RandomizeQuestions=?, RandomizeOptions=?, MaxAttempts=?, MaxCheatViolations=?, MinSubmitMinutes=?, ManualExamURL=?, MaxNonEssayScore=?, Token=?, ShowScore=?, ShowDiscussion=?, KKM=?, Status=? WHERE ExamID=?")
           ->execute([$title,$sid,$sName,$cids,$tid,$tName,$date,$start,$end,$dur,count($selected),$bid,$meth,$randQ,$randO,$maxA,$maxCh,$minSb,$manualUrl,$maxNonEssay,$tok,$shSc,$shDi,$kkm,$stat,$examId]);
        $db->prepare("DELETE FROM exam_questions WHERE ExamID=?")->execute([$examId]);
    } else {
        $examId = generateId('EXM');
        $db->prepare("INSERT INTO exams (ExamID, ExamTitle, SubjectID, SubjectName, ClassIDs, TeacherID, TeacherName, ExamDate, StartTime, EndTime, DurationMinutes, QuestionCount, BankID, SelectionMethod, RandomizeQuestions, RandomizeOptions, MaxAttempts, MaxCheatViolations, MinSubmitMinutes, ManualExamURL, MaxNonEssayScore, Token, ShowScore, ShowDiscussion, KKM, Status, CreatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
           ->execute([$examId,$title,$sid,$sName,$cids,$tid,$tName,$date,$start,$end,$dur,count($selected),$bid,$meth,$randQ,$randO,$maxA,$maxCh,$minSb,$manualUrl,$maxNonEssay,$tok,$shSc,$shDi,$kkm,$stat,nowDateTime()]);
    }

    $insEq = $db->prepare("INSERT INTO exam_questions (ExamQuestionID, ExamID, QuestionID, OrderNumber, QuestionSnapshotJSON) VALUES (?,?,?,?,?)");
    foreach ($selected as $idx => $q) {
        $insEq->execute([generateId('EXQ'), $examId, $q['QuestionID'], $idx + 1, json_encode($q, JSON_UNESCAPED_UNICODE)]);
    }
    return ['success' => true, 'ExamID' => $examId, 'message' => 'Jadwal ujian berhasil disimpan (' . count($selected) . ' soal).'];
}

function getExamSelectedQuestionIds(string $token, string $examId): array {
    requireAuth($token, ['GURU']);
    $st = getDB()->prepare("SELECT QuestionID FROM exam_questions WHERE ExamID=?");
    $st->execute([$examId]);
    return ['success' => true, 'questionIds' => $st->fetchAll(PDO::FETCH_COLUMN)];
}

function deleteExam(string $token, string $examId): array {
    requireAuth($token, ['GURU']);
    $db = getDB();
    $db->prepare("DELETE FROM exam_questions WHERE ExamID=?")->execute([$examId]);
    $db->prepare("DELETE FROM exams WHERE ExamID=?")->execute([$examId]);
    return ['success' => true, 'message' => 'Data ujian berhasil dihapus.'];
}

function isExamCurrentlyOpen(array $exam): array {
    if ($exam['Status'] === 'Draft') return ['open' => false, 'reason' => 'Ujian masih Draft.'];
    if ($exam['Status'] === 'Selesai') return ['open' => false, 'reason' => 'Ujian telah ditutup.'];
    $tz = getAppTimezoneConfig();
    $now = time();
    $startTs = strtotime($exam['ExamDate'] . ' ' . $exam['StartTime'] . ':00');
    $endTs   = strtotime($exam['ExamDate'] . ' ' . $exam['EndTime'] . ':59');

    if ($now < $startTs) return ['open' => false, 'reason' => "Belum dimulai (Mulai: {$exam['ExamDate']} {$exam['StartTime']} {$tz['code']})."];
    if ($now > $endTs) return ['open' => false, 'reason' => 'Batas waktu jadwal ujian telah berakhir.'];
    return ['open' => true, 'reason' => 'Ujian sedang berlangsung.'];
}

function getAnnouncement(string $token): array {
    $session = requireAuth($token, ['GURU','SISWA']);
    $db = getDB();
    $row = $db->query("SELECT setting_value FROM settings WHERE setting_key='PARTICIPANT_ANNOUNCEMENT' LIMIT 1")->fetchColumn();
    $data = $row ? json_decode((string)$row, true) : [];
    if (!is_array($data)) $data = [];
    return ['success'=>true, 'announcement'=>['title'=>(string)($data['title'] ?? ''),'body'=>(string)($data['body'] ?? ''),'active'=>!empty($data['active'])]];
}

function saveAnnouncement(string $token, array $payload): array {
    $session = requireAuth($token, ['GURU']);
    $title = trim((string)($payload['title'] ?? ''));
    $body = trim((string)($payload['body'] ?? ''));
    if ($title === '' || $body === '') return ['success'=>false,'message'=>'Judul dan isi pengumuman wajib diisi.'];
    $data = json_encode(['title'=>$title,'body'=>$body,'active'=>!empty($payload['active'])], JSON_UNESCAPED_UNICODE);
    $db = getDB();
    $st = $db->prepare("INSERT INTO settings(setting_key,setting_value) VALUES('PARTICIPANT_ANNOUNCEMENT',?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
    $st->execute([$data]);
    logActivity($session,'SAVE_ANNOUNCEMENT','Memperbarui pengumuman peserta');
    return ['success'=>true,'message'=>'Pengumuman berhasil disimpan.'];
}

function getStudentDashboardBundle(string $token): array {
    $session = requireAuth($token, ['SISWA']);
    $db = getDB();
    $exams = $db->query("SELECT * FROM exams WHERE Status != 'Draft' ORDER BY ExamDate DESC")->fetchAll();
    $pStmt = $db->prepare("SELECT * FROM exam_participants WHERE StudentID=?");
    $pStmt->execute([$session['RefID']]);
    $parts = $pStmt->fetchAll();

    $rStmt = $db->prepare("SELECT * FROM results WHERE StudentID=? ORDER BY SubmitTime DESC");
    $rStmt->execute([$session['RefID']]);
    $results = $rStmt->fetchAll();

    $avail = [];
    $examMap = [];
    foreach ($exams as $ex) {
        $examMap[$ex['ExamID']] = $ex;
        $clsList = array_map('trim', explode(',', $ex['ClassIDs'] ?? ''));
        if (!in_array($session['ClassID'], $clsList, true) && !in_array('ALL', $clsList, true)) continue;

        $myP = array_filter($parts, fn($p) => $p['ExamID'] === $ex['ExamID']);
        $active = array_filter($myP, fn($p) => $p['Status'] === 'IN_PROGRESS');
        $done   = array_filter($myP, fn($p) => $p['Status'] === 'SUBMITTED');
        $sched  = isExamCurrentlyOpen($ex);

        $avail[] = [
            'ExamID' => $ex['ExamID'], 'ExamTitle' => $ex['ExamTitle'], 'SubjectName' => $ex['SubjectName'],
            'ExamDate' => $ex['ExamDate'], 'StartTime' => $ex['StartTime'], 'EndTime' => $ex['EndTime'],
            'DurationMinutes' => (int)$ex['DurationMinutes'], 'QuestionCount' => (int)$ex['QuestionCount'],
            'MaxAttempts' => (int)$ex['MaxAttempts'], 'AttemptsUsed' => count($done),
            'HasToken' => (getOrRotateGlobalToken(false)['enabled']), 'Status' => $ex['Status'],
            'IsScheduleOpen' => $sched['open'], 'ScheduleMessage' => $sched['reason'],
            'HasActiveAttempt' => !empty($active)
        ];
    }

    $history = [];
    foreach ($results as $r) {
        $ex = $examMap[$r['ExamID']] ?? [];
        $shSc = isTrueFlag($ex['ShowScore'] ?? false);
        $shDi = isTrueFlag($ex['ShowDiscussion'] ?? false);
        $history[] = [
            'ResultID' => $r['ResultID'], 'ParticipantID' => $r['ParticipantID'], 'ExamID' => $r['ExamID'],
            'ExamTitle' => $ex['ExamTitle'] ?? 'Ujian', 'SubjectName' => $ex['SubjectName'] ?? '-',
            'SubmitTime' => $r['SubmitTime'], 'ShowScore' => $shSc, 'ShowDiscussion' => $shDi,
            'FinalGrade' => $shSc ? $r['FinalGrade'] : 'Disembunyikan',
            'CorrectCount' => $shSc ? $r['CorrectCount'] : '-', 'WrongCount' => $shSc ? $r['WrongCount'] : '-',
            'IsPassed' => $shSc ? $r['IsPassed'] : '-'
        ];
    }

    $annRow = $db->query("SELECT setting_value FROM settings WHERE setting_key='PARTICIPANT_ANNOUNCEMENT' LIMIT 1")->fetchColumn();
    $announcement = $annRow ? json_decode((string)$annRow, true) : [];
    if (!is_array($announcement)) $announcement = [];
    return [
        'success' => true, 'settings' => getPublicSettings(),
        'announcement' => ['title'=>(string)($announcement['title'] ?? ''),'body'=>(string)($announcement['body'] ?? ''),'active'=>!empty($announcement['active'])],
        'student' => ['StudentID' => $session['RefID'], 'FullName' => $session['FullName'], 'NIS' => $session['NIS'], 'NIK' => $session['NIK'] ?? '', 'RegistrationNo' => $session['RegistrationNo'] ?? '', 'Formasi' => $session['Formasi'] ?? '', 'Kecamatan' => $session['Kecamatan'] ?? '', 'DesaKelurahan' => $session['DesaKelurahan'] ?? '', 'ClassName' => $session['ClassName']],
        'availableExams' => $avail, 'history' => $history
    ];
}

function startOrResumeExam(string $token, string $examId, string $inputToken = ''): array {
    $session = requireAuth($token, ['SISWA']);
    $db = getDB();
    $exStmt = $db->prepare("SELECT * FROM exams WHERE ExamID=? LIMIT 1");
    $exStmt->execute([$examId]);
    $exam = $exStmt->fetch();
    if (!$exam) return ['success' => false, 'message' => 'Data ujian tidak ditemukan.'];

    $eqStmt = $db->prepare("SELECT * FROM exam_questions WHERE ExamID=? ORDER BY OrderNumber ASC");
    $eqStmt->execute([$examId]);
    $eqRows = $eqStmt->fetchAll();
    if (empty($eqRows)) return ['success' => false, 'message' => 'Soal ujian belum tersedia.'];

    $pStmt = $db->prepare("SELECT * FROM exam_participants WHERE ExamID=? AND StudentID=?");
    $pStmt->execute([$examId, $session['RefID']]);
    $myParts = $pStmt->fetchAll();
    $active = null; $doneCount = 0;
    foreach ($myParts as $p) {
        if ($p['Status'] === 'IN_PROGRESS') $active = $p;
        if ($p['Status'] === 'SUBMITTED') $doneCount++;
    }

    ensureMaxCheatColumn();
    if ($active && strtoupper((string)($active['SessionLocked'] ?? 'FALSE')) === 'TRUE') {
        return ['success'=>false,'locked'=>true,'message'=>'Sesi ujian dikunci karena pelanggaran keamanan. Hubungi Panitia Seleksi untuk pemeriksaan dan pembukaan kunci.'];
    }
    if ($active && strtoupper((string)($active['MonitoringCleared'] ?? 'FALSE')) === 'TRUE') {
        $db->prepare("UPDATE exam_participants SET MonitoringCleared='FALSE' WHERE ParticipantID=?")->execute([$active['ParticipantID']]);
    }
    if (!$active) {
        $sched = isExamCurrentlyOpen($exam);
        if (!$sched['open']) return ['success' => false, 'message' => $sched['reason']];
        if ($doneCount >= (int)$exam['MaxAttempts']) return ['success' => false, 'message' => 'Batas percobaan ujian telah habis.'];
        $tokState = getOrRotateGlobalToken(false);
        if ($tokState['enabled']) {
            $inTok = strtoupper(trim($inputToken));
            $validCur = ($inTok !== '' && $inTok === strtoupper($tokState['token']));
            $validPrev = ($inTok !== '' && $tokState['prevToken'] !== '' && $inTok === strtoupper($tokState['prevToken']) && (time() - (int)$tokState['updatedAt']) <= 45);
            if (!$validCur && !$validPrev) {
                return ['success' => false, 'message' => 'Token ujian tidak sesuai atau sudah kedaluwarsa. Minta token terbaru dari Pengawas.'];
            }
        }

        $qIds = array_values(array_unique(array_column($eqRows, 'QuestionID')));
        if (isTrueFlag($exam['RandomizeQuestions'] ?? false)) shuffle($qIds);

        $optOrder = [];
        foreach ($eqRows as $eq) {
            $snap = json_decode($eq['QuestionSnapshotJSON'], true);
            if (isset($optOrder[$snap['QuestionID'] ?? ''])) continue;
            $opts = $snap['Options'] ?? [];
            if (in_array($snap['QuestionType'], ['PG','PGK'], true)) {
                $lbls = array_column($opts, 'OptionLabel');
                if (isTrueFlag($exam['RandomizeOptions'] ?? false)) shuffle($lbls);
                $optOrder[$snap['QuestionID']] = $lbls;
            } elseif ($snap['QuestionType'] === 'MENJODOHKAN') {
                $rc = array_column($opts, 'PairText');
                shuffle($rc);
                $optOrder[$snap['QuestionID']] = $rc;
            }
        }

        $deadlineIso = date('c', time() + ((int)$exam['DurationMinutes'] * 60));
        $pid = generateId('PRT');
        $db->prepare("INSERT INTO exam_participants (ParticipantID, ExamID, StudentID, NIS, StudentName, ClassName, AttemptNumber, StartTime, ServerDeadline, Status, QuestionOrderJSON, OptionOrderJSON) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
           ->execute([$pid, $examId, $session['RefID'], $session['NIS'], $session['FullName'], $session['ClassName'], $doneCount + 1, nowDateTime(), $deadlineIso, 'IN_PROGRESS', json_encode($qIds), json_encode($optOrder, JSON_UNESCAPED_UNICODE)]);
        $active = ['ParticipantID' => $pid, 'ServerDeadline' => $deadlineIso, 'QuestionOrderJSON' => json_encode($qIds), 'OptionOrderJSON' => json_encode($optOrder, JSON_UNESCAPED_UNICODE)];
    }

    $remSec = max(0, strtotime($active['ServerDeadline']) - time());
    if ($remSec <= 0) {
        $sub = submitStudentExam($token, $active['ParticipantID'], true);
        return ['success' => false, 'autoSubmitted' => true, 'message' => 'Waktu pengerjaan telah habis dan jawaban dikumpulkan otomatis.', 'submitResult' => $sub];
    }

    $snapMap = [];
    foreach ($eqRows as $eq) { $s = json_decode($eq['QuestionSnapshotJSON'], true); $snapMap[$s['QuestionID']] = $s; }
    $qOrder = json_decode($active['QuestionOrderJSON'], true) ?: [];
    $optOrder = json_decode($active['OptionOrderJSON'], true) ?: [];

    $aStmt = $db->prepare("SELECT QuestionID, StudentAnswerJSON, IsDoubt FROM answers WHERE ParticipantID=?");
    $aStmt->execute([$active['ParticipantID']]);
    $savedAns = [];
    foreach ($aStmt->fetchAll() as $a) {
        $savedAns[$a['QuestionID']] = ['answer' => json_decode($a['StudentAnswerJSON'], true), 'isDoubt' => isTrueFlag($a['IsDoubt'] ?? false)];
    }

    $sanitized = [];
    foreach ($qOrder as $idx => $qid) {
        if (!isset($snapMap[$qid])) continue;
        $raw = $snapMap[$qid];
        $cOpts = []; $mChoices = [];
        if (in_array($raw['QuestionType'], ['PG','PGK'], true)) {
            $byLbl = []; foreach ($raw['Options'] ?? [] as $o) $byLbl[$o['OptionLabel']] = $o;
            foreach ($optOrder[$qid] ?? array_keys($byLbl) as $lbl) {
                $o = $byLbl[$lbl] ?? [];
                $cOpts[] = ['OptionLabel' => $o['OptionLabel'] ?? $lbl, 'OptionText' => $o['OptionText'] ?? '', 'OptionImageURL' => $o['OptionImageURL'] ?? ''];
            }
        } elseif ($raw['QuestionType'] === 'MENJODOHKAN') {
            foreach ($raw['Options'] ?? [] as $o) $cOpts[] = ['OptionLabel' => $o['OptionLabel'], 'OptionText' => $o['OptionText'], 'OptionImageURL' => $o['OptionImageURL'] ?? ''];
            $mChoices = $optOrder[$qid] ?? [];
        } elseif ($raw['QuestionType'] === 'BENAR_SALAH') {
            foreach ($raw['Options'] ?? [] as $o) $cOpts[] = ['OptionLabel' => $o['OptionLabel'], 'OptionText' => $o['OptionText'], 'OptionImageURL' => $o['OptionImageURL'] ?? ''];
        }
        $sanitized[] = [
            'Number' => $idx + 1, 'QuestionID' => $raw['QuestionID'], 'QuestionType' => $raw['QuestionType'],
            'QuestionText' => $raw['QuestionText'], 'QuestionImageURL' => $raw['QuestionImageURL'] ?? '',
            'ImagePosition' => $raw['ImagePosition'] ?? 'bottom',
            'Options' => $cOpts, 'MatchingChoices' => $mChoices
        ];
    }

    return [
        'success' => true, 'participantId' => $active['ParticipantID'],
        'exam' => ['ExamID' => $exam['ExamID'], 'ExamTitle' => $exam['ExamTitle'], 'SubjectName' => $exam['SubjectName'], 'DurationMinutes' => (int)$exam['DurationMinutes'], 'QuestionCount' => count($sanitized), 'MaxCheatViolations' => (int)($exam['MaxCheatViolations'] ?? 0), 'MinSubmitMinutes' => (int)($exam['MinSubmitMinutes'] ?? 0)],
        'student' => ['FullName' => $session['FullName'], 'NIS' => $session['NIS'], 'NIK' => $session['NIK'] ?? '', 'RegistrationNo' => $session['RegistrationNo'] ?? '', 'Formasi' => $session['Formasi'] ?? '', 'Kecamatan' => $session['Kecamatan'] ?? '', 'DesaKelurahan' => $session['DesaKelurahan'] ?? '', 'ClassName' => $session['ClassName']],
        'remainingSeconds' => $remSec, 'questions' => $sanitized, 'savedAnswers' => $savedAns
    ];
}

function saveStudentAnswer(string $token, array $p): array {
    $session = requireAuth($token, ['SISWA']);
    $db = getDB();
    $pid = sanitize($p['participantId'] ?? '');
    $qid = sanitize($p['questionId'] ?? '');
    $ansJson = json_encode($p['answer'] ?? null, JSON_UNESCAPED_UNICODE);
    $doubt = isTrueFlag($p['isDoubt'] ?? false) ? 'TRUE' : 'FALSE';

    $ps = $db->prepare("SELECT * FROM exam_participants WHERE ParticipantID=? AND StudentID=? LIMIT 1");
    $ps->execute([$pid, $session['RefID']]);
    $part = $ps->fetch();
    if (!$part) return ['success' => false, 'message' => 'Sesi peserta tidak ditemukan.'];
    if (strtoupper((string)($part['SessionLocked'] ?? 'FALSE')) === 'TRUE') return ['success'=>false,'code'=>'SESSION_LOCKED','message'=>'Sesi ujian dikunci oleh sistem. Hubungi Panitia Seleksi.'];
    if ($part['Status'] !== 'IN_PROGRESS') return ['success' => false, 'code' => 'EXAM_CLOSED', 'message' => 'Ujian sudah dikumpulkan.'];
    if (time() > strtotime($part['ServerDeadline']) + 30) return ['success' => false, 'code' => 'TIME_EXPIRED', 'message' => 'Waktu habis.'];

    $chk = $db->prepare("SELECT AnswerID FROM answers WHERE ParticipantID=? AND QuestionID=? LIMIT 1");
    $chk->execute([$pid, $qid]);
    $aid = $chk->fetchColumn();
    if ($aid) {
        $db->prepare("UPDATE answers SET StudentAnswerJSON=?, IsDoubt=?, UpdatedAt=? WHERE AnswerID=?")->execute([$ansJson, $doubt, nowDateTime(), $aid]);
    } else {
        $db->prepare("INSERT INTO answers (AnswerID, ParticipantID, ExamID, StudentID, QuestionID, StudentAnswerJSON, IsDoubt, UpdatedAt) VALUES (?,?,?,?,?,?,?,?)")
           ->execute([generateId('ANS'), $pid, $part['ExamID'], $session['RefID'], $qid, $ansJson, $doubt, nowDateTime()]);
    }
    return ['success' => true, 'remainingSeconds' => max(0, strtotime($part['ServerDeadline']) - time())];
}

function gradeSingleQuestionPhp(array $snap, $stuAns): array {
    $w = (float)($snap['Weight'] ?? 1);
    $t = $snap['QuestionType'];
    $key = $snap['AnswerKey'];
    if ($t === 'ESSAY') {
        $empty = ($stuAns === null || trim((string)$stuAns) === '');
        return ['score' => 0, 'max' => $w, 'full' => false, 'empty' => $empty, 'manual' => true];
    }
    if ($stuAns === null || $stuAns === '' || (is_array($stuAns) && empty($stuAns))) {
        return ['score' => 0, 'max' => $w, 'full' => false, 'empty' => true, 'manual' => false];
    }
    if ($t === 'PG') {
        $ok = strtoupper(trim((string)$stuAns)) === strtoupper(trim((string)$key));
        return ['score' => $ok ? $w : 0, 'max' => $w, 'full' => $ok, 'empty' => false, 'manual' => false];
    }
    if ($t === 'PGK') {
        $kArr = array_map('strtoupper', is_array($key) ? $key : explode(',', (string)$key));
        $sArr = array_map('strtoupper', is_array($stuAns) ? $stuAns : [$stuAns]);
        $c = count(array_intersect($sArr, $kArr));
        $wr = count(array_diff($sArr, $kArr));
        $exact = ($c === count($kArr) && $wr === 0);
        $sc = ($snap['ScoringMode'] === 'FULL') ? ($exact ? $w : 0) : round(max(0, ($c - $wr) / max(1, count($kArr))) * $w, 2);
        return ['score' => $sc, 'max' => $w, 'full' => $exact, 'empty' => false, 'manual' => false];
    }
    if ($t === 'MENJODOHKAN' || $t === 'BENAR_SALAH') {
        $kMap = is_array($key) ? $key : [];
        $sMap = is_array($stuAns) ? $stuAns : [];
        $tot = count($kMap); $ok = 0;
        foreach ($kMap as $lbl => $kv) {
            if (strtolower(trim((string)($sMap[$lbl] ?? ''))) === strtolower(trim((string)$kv))) $ok++;
        }
        $sc = $tot > 0 ? round(($ok / $tot) * $w, 2) : 0;
        return ['score' => $sc, 'max' => $w, 'full' => ($tot > 0 && $ok === $tot), 'empty' => false, 'manual' => false];
    }
    return ['score' => 0, 'max' => $w, 'full' => false, 'empty' => true, 'manual' => false];
}

function submitStudentExam(string $token, string $pid, bool $isAuto): array {
    $session = requireAuth($token, ['SISWA', 'GURU']);
    $db = getDB();
    $ps = $db->prepare("SELECT * FROM exam_participants WHERE ParticipantID=? LIMIT 1");
    $ps->execute([$pid]);
    $part = $ps->fetch();
    if (!$part) return ['success' => false, 'message' => 'Data peserta tidak ditemukan.'];
    if (($session['Role'] ?? '') === 'SISWA' && ($part['StudentID'] ?? '') !== ($session['RefID'] ?? '')) return ['success'=>false,'message'=>'Akses sesi peserta ditolak.'];
    if (($session['Role'] ?? '') === 'GURU') requireAdmin($session);
    if ($part['Status'] === 'SUBMITTED') {
        $er = $db->prepare("SELECT * FROM results WHERE ParticipantID=? LIMIT 1"); $er->execute([$pid]);
        return ['success' => true, 'alreadySubmitted' => true, 'result' => $er->fetch()];
    }

    $ex = $db->query("SELECT * FROM exams WHERE ExamID=" . $db->quote($part['ExamID']))->fetch();
    $minSubMin = (int)($ex['MinSubmitMinutes'] ?? 0);
    if (!$isAuto && ($session['Role'] ?? '') === 'SISWA' && $minSubMin > 0) {
        $totalDurSec = ((int)($ex['DurationMinutes'] ?? 60)) * 60;
        $remSecNow = max(0, strtotime($part['ServerDeadline']) - time());
        $elapsedSec = $totalDurSec - $remSecNow;
        if ($elapsedSec < ($minSubMin * 60)) {
            return ['success' => false, 'message' => "Belum dapat mengumpulkan ujian. Minimal waktu pengerjaan adalah $minSubMin menit."];
        }
    }
    $eqs = $db->query("SELECT * FROM exam_questions WHERE ExamID=" . $db->quote($part['ExamID']) . " ORDER BY OrderNumber")->fetchAll();
    $ansRows = $db->query("SELECT QuestionID, StudentAnswerJSON FROM answers WHERE ParticipantID=" . $db->quote($pid))->fetchAll();
    $ansMap = [];
    foreach ($ansRows as $a) $ansMap[$a['QuestionID']] = json_decode($a['StudentAnswerJSON'], true);

    $db->prepare("DELETE FROM answers WHERE ParticipantID=?")->execute([$pid]);
    $insA = $db->prepare("INSERT INTO answers (AnswerID, ParticipantID, ExamID, StudentID, QuestionID, StudentAnswerJSON, IsDoubt, ScoreObtained, MaxScore, IsCorrect, UpdatedAt) VALUES (?,?,?,?,?,?,?,?,?,?,?)");

    $totObt = 0; $totMax = 0; $corr = 0; $wrong = 0; $unans = 0; $now = nowDateTime();
    foreach ($eqs as $eq) {
        $snap = json_decode($eq['QuestionSnapshotJSON'], true);
        $sa = $ansMap[$snap['QuestionID']] ?? null;
        $g = gradeSingleQuestionPhp($snap, $sa);
        if ($g['manual']) {
            if ($g['empty']) $unans++;
            $insA->execute([generateId('ANS'), $pid, $part['ExamID'], $part['StudentID'], $snap['QuestionID'], $sa !== null ? json_encode($sa, JSON_UNESCAPED_UNICODE) : '', 'FALSE', 0, $g['max'], 'MANUAL', $now]);
        } else {
            $totObt += $g['score']; $totMax += $g['max'];
            if ($g['empty']) $unans++; elseif ($g['full']) $corr++; else $wrong++;
            $insA->execute([generateId('ANS'), $pid, $part['ExamID'], $part['StudentID'], $snap['QuestionID'], $sa !== null ? json_encode($sa, JSON_UNESCAPED_UNICODE) : '', 'FALSE', $g['score'], $g['max'], $g['full'] ? 'TRUE' : 'FALSE', $now]);
        }
    }

    $maxNonEssay = (float)($ex['MaxNonEssayScore'] ?? 100);
    if ($maxNonEssay <= 0) $maxNonEssay = 100;
    $finalGrade = $totMax > 0 ? round(($totObt / $totMax) * $maxNonEssay, 2) : 0;
    $isPassed = $finalGrade >= (float)($ex['KKM'] ?? 75) ? 'TUNTAS' : 'BELUM TUNTAS';
    $db->prepare("UPDATE exam_participants SET SubmitTime=?, Status='SUBMITTED' WHERE ParticipantID=?")->execute([$now, $pid]);

    $cid = $db->query("SELECT ClassID FROM students WHERE StudentID=" . $db->quote($part['StudentID']))->fetchColumn() ?: '';
    $resObj = [
        'ResultID' => generateId('RES'), 'ParticipantID' => $pid, 'ExamID' => $part['ExamID'], 'StudentID' => $part['StudentID'],
        'NIS' => $part['NIS'], 'StudentName' => $part['StudentName'], 'ClassID' => $cid, 'ClassName' => $part['ClassName'],
        'TotalScoreObtained' => round($totObt, 2), 'TotalMaxScore' => round($totMax, 2), 'FinalGrade' => $finalGrade,
        'CorrectCount' => $corr, 'WrongCount' => $wrong, 'UnansweredCount' => $unans, 'IsPassed' => $isPassed, 'SubmitTime' => $now
    ];
    $db->prepare("INSERT INTO results (ResultID, ParticipantID, ExamID, StudentID, NIS, StudentName, ClassID, ClassName, TotalScoreObtained, TotalMaxScore, FinalGrade, CorrectCount, WrongCount, UnansweredCount, IsPassed, SubmitTime) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
       ->execute(array_values($resObj));

    $shSc = isTrueFlag($ex['ShowScore'] ?? false) && strtoupper((string)(getPublicSettings()['TAMPILKAN_SKOR'] ?? 'TRUE')) !== 'FALSE';
    return ['success' => true, 'showScore' => $shSc, 'showDiscussion' => isTrueFlag($ex['ShowDiscussion'] ?? false), 'result' => $shSc ? $resObj : ['FinalGrade' => 'Disembunyikan'], 'message' => 'Ujian berhasil dikumpulkan!'];
}

function getParticipantResultDetail(string $token, string $pid): array {
    $session = requireAuth($token, ['GURU', 'SISWA']);
    $db = getDB();
    $resObj = $db->query("SELECT * FROM results WHERE ParticipantID=" . $db->quote($pid))->fetch();
    if (!$resObj) return ['success' => false, 'message' => 'Hasil tidak ditemukan.'];
    $exam = $db->query("SELECT * FROM exams WHERE ExamID=" . $db->quote($resObj['ExamID']))->fetch();
    $allowDisc = ($session['Role'] === 'GURU') || isTrueFlag($exam['ShowDiscussion'] ?? false);
    $globalShowScore = strtoupper((string)(getPublicSettings()['TAMPILKAN_SKOR'] ?? 'TRUE')) !== 'FALSE';
    if ($session['Role'] === 'SISWA' && (!$globalShowScore || !isTrueFlag($exam['ShowScore'] ?? true))) {
        $resObj['FinalGrade'] = null;
        $resObj['ScoreHidden'] = true;
    } else {
        $resObj['ScoreHidden'] = false;
    }

    $eqs = $db->query("SELECT * FROM exam_questions WHERE ExamID=" . $db->quote($resObj['ExamID']) . " ORDER BY OrderNumber")->fetchAll();
    $ansRows = $db->query("SELECT * FROM answers WHERE ParticipantID=" . $db->quote($pid))->fetchAll();
    $ansMap = []; foreach ($ansRows as $a) $ansMap[$a['QuestionID']] = $a;

    $details = [];
    foreach ($eqs as $idx => $eq) {
        $snap = json_decode($eq['QuestionSnapshotJSON'], true);
        $a = $ansMap[$snap['QuestionID']] ?? [];
        $parsedStu = isset($a['StudentAnswerJSON']) ? json_decode($a['StudentAnswerJSON'], true) : '-';
        $details[] = [
            'Number' => $idx + 1, 'QuestionID' => $snap['QuestionID'], 'QuestionType' => $snap['QuestionType'],
            'QuestionText' => $snap['QuestionText'], 'QuestionImageURL' => $snap['QuestionImageURL'] ?? '',
            'StudentAnswer' => $parsedStu ?? '-', 'AnswerKey' => $allowDisc ? $snap['AnswerKey'] : 'Disembunyikan',
            'ScoreObtained' => $a['ScoreObtained'] ?? 0, 'MaxScore' => $a['MaxScore'] ?? $snap['Weight'] ?? 1,
            'IsCorrect' => isTrueFlag($a['IsCorrect'] ?? false), 'Discussion' => $allowDisc ? ($snap['Discussion'] ?: '-') : 'Disembunyikan.'
        ];
    }
    return ['success' => true, 'exam' => $exam, 'summary' => $resObj, 'details' => $details];
}

function calculateExamItemAnalysis(string $token, string $examId): array {
    requireAuth($token, ['GURU']);
    ensureStudentGenderColumn();
    $db = getDB();
    $exam = $db->query("SELECT * FROM exams WHERE ExamID=" . $db->quote($examId))->fetch();
    if (!$exam) return ['success' => false, 'message' => 'Ujian tidak ditemukan.'];

    $eqs = $db->query("SELECT * FROM exam_questions WHERE ExamID=" . $db->quote($examId) . " ORDER BY OrderNumber")->fetchAll();
    $allRes = $db->query("SELECT r.*, s.Gender, s.RegistrationNo FROM results r LEFT JOIN students s ON s.StudentID=r.StudentID WHERE r.ExamID=" . $db->quote($examId) . " ORDER BY r.FinalGrade DESC")->fetchAll();
    if (empty($allRes)) return ['success' => false, 'message' => 'Belum ada peserta yang menyelesaikan ujian ini.'];
    $pTimeRows = $db->query("SELECT ParticipantID, StartTime, SubmitTime FROM exam_participants WHERE ExamID=" . $db->quote($examId))->fetchAll();
    $pTimeMap = [];
    foreach ($pTimeRows as $pt) $pTimeMap[$pt['ParticipantID']] = $pt;
    foreach ($allRes as &$resRow) {
        $pt = $pTimeMap[$resRow['ParticipantID']] ?? null;
        $stStr = $pt ? (string)($pt['StartTime'] ?? '') : '';
        $subStr = (string)($resRow['SubmitTime'] ?? ($pt ? ($pt['SubmitTime'] ?? '') : ''));
        $resRow['StartTime'] = $stStr;
        $durMin = 0;
        if ($stStr && $subStr) {
            $t1 = strtotime($stStr); $t2 = strtotime($subStr);
            if ($t1 !== false && $t2 !== false && $t2 >= $t1) {
                $durMin = round(($t2 - $t1) / 60, 1);
            }
        }
        $resRow['DurationMinutesUsed'] = $durMin;
    }
    unset($resRow);

    $JS = count($allRes);
    $gSize = max(1, (int)round($JS * 0.27));
    $upIds = array_column(array_slice($allRes, 0, $gSize), 'ParticipantID');
    $loIds = array_column(array_slice($allRes, $JS - $gSize), 'ParticipantID');

    $allAns = $db->query("SELECT * FROM answers WHERE ExamID=" . $db->quote($examId))->fetchAll();
    $mat = []; foreach ($allAns as $a) $mat[$a['QuestionID']][$a['ParticipantID']] = $a;

    $items = [];
    foreach ($eqs as $idx => $eq) {
        $snap = json_decode($eq['QuestionSnapshotJSON'], true);
        $qid = $snap['QuestionID']; $qt = $snap['QuestionType']; $mw = (float)($snap['Weight'] ?? 1);
        $B = 0; $sumProp = 0; $upSum = 0; $loSum = 0;
        $optCnt = []; foreach ($snap['Options'] ?? [] as $o) $optCnt[$o['OptionLabel']] = 0; $optCnt['KOSONG'] = 0;

        foreach ($allRes as $r) {
            $pid = $r['ParticipantID'];
            $a = $mat[$qid][$pid] ?? null;
            $sc = $a ? (float)$a['ScoreObtained'] : 0;
            $isC = $a && isTrueFlag($a['IsCorrect'] ?? false);
            $prop = $mw > 0 ? ($sc / $mw) : 0;
            if ($isC) $B++;
            $sumProp += $prop;
            if (in_array($pid, $upIds, true)) $upSum += ($qt === 'PG' ? ($isC ? 1 : 0) : $prop);
            if (in_array($pid, $loIds, true)) $loSum += ($qt === 'PG' ? ($isC ? 1 : 0) : $prop);
            if ($qt === 'PG') {
                $ch = $a ? strtoupper(trim((string)json_decode($a['StudentAnswerJSON'], true))) : '';
                if ($ch && isset($optCnt[$ch])) $optCnt[$ch]++; else $optCnt['KOSONG']++;
            }
        }
        $P = $qt === 'PG' ? round($B / $JS, 3) : round($sumProp / $JS, 3);
        $dCat = $P > 0.70 ? 'Mudah' : ($P < 0.30 ? 'Sukar' : 'Sedang');
        $D = round(($upSum / $gSize) - ($loSum / $gSize), 3);
        $discCat = $D >= 0.40 ? 'Sangat Baik' : ($D >= 0.30 ? 'Baik' : ($D >= 0.20 ? 'Cukup' : 'Kurang'));
        $rec = $D < 0 ? 'Dibuang' : (($D < 0.20 || $P < 0.10 || $P > 0.95) ? 'Direvisi' : 'Dipertahankan');
        $note = ($qt === 'ESSAY') ? 'Soal Essay tidak diperiksa otomatis. Gunakan menu Lihat Jawaban Essay.' : 'Analisis standar kelompok 27%.';
        if ($qt === 'ESSAY') { $dCat = 'Manual'; $discCat = 'Manual'; $rec = 'Koreksi Manual'; }

        $optDist = []; $inact = []; $pgKey = ($qt === 'PG') ? strtoupper((string)$snap['AnswerKey']) : '';
        foreach ($optCnt as $lbl => $cnt) {
            $pct = round(($cnt / $JS) * 100, 1);
            $optDist[$lbl] = ['count' => $cnt, 'percentage' => $pct, 'isKey' => ($qt === 'PG' && $lbl === $pgKey)];
            if ($qt === 'PG' && $lbl !== 'KOSONG' && $lbl !== $pgKey && ($cnt === 0 || $pct < 5)) $inact[] = $lbl;
        }
        $items[] = [
            'QuestionNumber' => $idx + 1, 'QuestionType' => $qt, 'QuestionText' => $snap['QuestionText'], 'AnswerKey' => $snap['AnswerKey'],
            'TotalParticipants' => $JS, 'FullCorrectCount' => $B, 'DifficultyIndexP' => $P, 'DifficultyCategory' => $dCat,
            'DiscIndexD' => $D, 'DiscCategory' => $discCat, 'OptionDistribution' => $optDist,
            'InactiveDistractors' => implode(', ', $inact) ?: '-', 'Recommendation' => $rec, 'AnalysisNote' => $note
        ];
    }

    $grades = array_map(fn($r) => (float)$r['FinalGrade'], $allRes);
    $passed = count(array_filter($allRes, fn($r) => $r['IsPassed'] === 'TUNTAS'));
    return [
        'success' => true, 'exam' => $exam, 'items' => $items, 'participantResults' => $allRes,
        'summaryStats' => [
            'totalParticipants' => $JS, 'upperLowerGroupSize' => $gSize,
            'averageGrade' => round(array_sum($grades) / $JS, 2), 'highestGrade' => max($grades), 'lowestGrade' => min($grades),
            'passedCount' => $passed, 'failedCount' => $JS - $passed, 'passPercentage' => round(($passed / $JS) * 100, 1),
            'gradeDistribution' => [
                '0 - 40' => count(array_filter($grades, fn($g) => $g <= 40)),
                '41 - 60' => count(array_filter($grades, fn($g) => $g > 40 && $g <= 60)),
                '61 - 74' => count(array_filter($grades, fn($g) => $g > 60 && $g < 75)),
                '75 - 85' => count(array_filter($grades, fn($g) => $g >= 75 && $g <= 85)),
                '86 - 100' => count(array_filter($grades, fn($g) => $g > 85))
            ],
            'retainedCount' => count(array_filter($items, fn($i) => $i['Recommendation'] === 'Dipertahankan')),
            'revisedCount'  => count(array_filter($items, fn($i) => $i['Recommendation'] === 'Direvisi')),
            'discardedCount'=> count(array_filter($items, fn($i) => $i['Recommendation'] === 'Dibuang'))
        ]
    ];
}

function getAnalysisBySubject(string $token, string $subjectId): array {
    requireAuth($token, ['GURU']);
    $db = getDB();
    $sql = "SELECT e.ExamID, e.ExamTitle, e.SubjectName, e.ExamDate,
            (SELECT COUNT(*) FROM results r WHERE r.ExamID=e.ExamID) AS ParticipantCount,
            COALESCE((SELECT ROUND(AVG(FinalGrade),2) FROM results r WHERE r.ExamID=e.ExamID), 0) AS AverageGrade,
            COALESCE((SELECT ROUND(SUM(IsPassed='TUNTAS')*100/NULLIF(COUNT(*),0),1) FROM results r WHERE r.ExamID=e.ExamID), 0) AS PassPercentage
            FROM exams e" . ($subjectId ? " WHERE e.SubjectID=" . $db->quote($subjectId) : "");
    return ['success' => true, 'examsSummary' => $db->query($sql)->fetchAll()];
}

function recordCheatViolation(string $token, array $p): array {
    $session=requireAuth($token,['SISWA']); $db=getDB();
    $pid=sanitize($p['participantId']??''); $examId=sanitize($p['examId']??'');
    $db->prepare("INSERT INTO cheat_logs (LogID,Timestamp,ExamID,ParticipantID,StudentID,NIS,StudentName,ClassName,ViolationType,ViolationCount) VALUES (?,?,?,?,?,?,?,?,?,?)")
       ->execute([generateId('CHT'),nowDateTime(),$examId,$pid,$session['RefID'],$session['NIS'],$session['FullName'],$session['ClassName'],sanitize($p['violationType']??'PINDAH_TAB'),(int)($p['count']??1)]);
    $q=$db->prepare("SELECT e.MaxCheatViolations FROM exam_participants p INNER JOIN exams e ON e.ExamID=p.ExamID WHERE p.ParticipantID=? AND p.StudentID=? LIMIT 1");
    $q->execute([$pid,$session['RefID']]); $limit=(int)$q->fetchColumn();
    $countQ=$db->prepare("SELECT COUNT(*) FROM cheat_logs WHERE ParticipantID=?"); $countQ->execute([$pid]); $count=(int)$countQ->fetchColumn();
    if ($limit>0 && $count >= $limit) {
        $db->prepare("UPDATE exam_participants SET SessionLocked='TRUE',LockReason=? WHERE ParticipantID=? AND Status='IN_PROGRESS'")
           ->execute(["Batas pelanggaran keamanan tercapai ($count/$limit)",$pid]);
        logActivity($session,'SESSION_AUTO_LOCK',['ParticipantID'=>$pid,'ViolationCount'=>$count,'Limit'=>$limit]);
        return ['success'=>true,'locked'=>true,'message'=>'Batas pelanggaran tercapai. Sesi dikunci otomatis.'];
    }
    return ['success'=>true,'locked'=>false,'violationCount'=>$count,'limit'=>$limit];
}

function getExamMonitoringData(string $token, string $examId = ''): array {
    $session = requireAuth($token, ['GURU']);
    ensureMaxCheatColumn();
    ensureStudentGenderColumn();
    $scope = getTeacherScope($session);
    $db = getDB();
    $where = ["UPPER(COALESCE(p.MonitoringCleared, 'FALSE')) != 'TRUE'"];
    if ($examId) $where[] = "p.ExamID=" . $db->quote($examId);
    $isProctor = !empty($session['IsProctor']);
    if ($isProctor) {
        $pRoomId = trim((string)($session['RoomID'] ?? ''));
        if ($pRoomId !== '') {
            $rStmt = $db->prepare("SELECT ClassIDs FROM rooms WHERE RoomID=? LIMIT 1");
            $rStmt->execute([$pRoomId]);
            $rCids = array_values(array_filter(array_map('trim', explode(',', (string)$rStmt->fetchColumn()))));
            if (!empty($rCids)) {
                $cIn = implode(',', array_map(fn($id) => $db->quote($id), $rCids));
                $where[] = "s.ClassID IN ($cIn)";
            }
        }
    } elseif (!$scope['isAdmin']) {
        if (empty($scope['subjectIds'])) return ['success' => true, 'monitoring' => []];
        $inList = implode(',', array_map(fn($id) => $db->quote($id), $scope['subjectIds']));
        $where[] = "e.SubjectID IN ($inList)";
    }
    $wSql = !empty($where) ? (" WHERE " . implode(" AND ", $where)) : "";
    $sql = "SELECT p.*, s.ClassID, e.ExamTitle,
            (SELECT COUNT(*) FROM user_sessions us INNER JOIN users u ON u.UserID=us.UserID WHERE u.RefID=p.StudentID AND u.Role='SISWA' AND us.expires_at > NOW()) > 0 AS IsLoggedIn
            FROM exam_participants p LEFT JOIN students s ON s.StudentID=p.StudentID LEFT JOIN exams e ON e.ExamID=p.ExamID" . $wSql . " ORDER BY p.StartTime DESC";
    $rows = $db->query($sql)->fetchAll();
    $cheats = $db->query("SELECT * FROM cheat_logs" . ($examId ? " WHERE ExamID=" . $db->quote($examId) : ""))->fetchAll();
    $cMap = [];
    foreach ($cheats as $c) {
        $cMap[$c['ParticipantID']]['count'] = ($cMap[$c['ParticipantID']]['count'] ?? 0) + 1;
        $cMap[$c['ParticipantID']]['last']  = $c['Timestamp'];
        $cMap[$c['ParticipantID']]['logs'][] = $c['Timestamp'] . ' — ' . $c['ViolationType'];
    }
    foreach ($rows as &$r) {
        $cm = $cMap[$r['ParticipantID']] ?? ['count' => 0, 'last' => '-', 'logs' => []];
        $r['IsLoggedIn']    = (bool)$r['IsLoggedIn'];
        $r['CheatCount']    = $cm['count'];
        $r['LastCheatTime'] = $cm['last'];
        $r['CheatDetails']  = $cm['logs'];
    }
    return ['success' => true, 'monitoring' => $rows];
}

function getExamEssayAnswers(string $token, string $examId): array {
    requireAuth($token, ['GURU']);
    $db = getDB();
    $exam = $db->query("SELECT ExamID, ExamTitle, SubjectName, MaxNonEssayScore FROM exams WHERE ExamID=" . $db->quote($examId))->fetch();
    if (!$exam) return ['success' => false, 'message' => 'Ujian tidak ditemukan.'];
    $eqs = $db->query("SELECT * FROM exam_questions WHERE ExamID=" . $db->quote($examId) . " ORDER BY OrderNumber")->fetchAll();
    $essayQs = [];
    $qInfo = [];
    $hasNonEssay = false;
    foreach ($eqs as $idx => $eq) {
        $s = json_decode($eq['QuestionSnapshotJSON'], true);
        if (!$s) continue;
        $t = $s['QuestionType'] ?? 'PG';
        $w = (float)($s['Weight'] ?? 1);
        if ($w <= 0) $w = 1.0;
        $qInfo[$s['QuestionID']] = ['type' => $t, 'weight' => $w];
        if ($t === 'ESSAY') {
            $essayQs[] = ['OrderNumber' => $idx + 1, 'QuestionID' => $s['QuestionID'], 'QuestionText' => $s['QuestionText'], 'Weight' => $w];
        } else {
            $hasNonEssay = true;
        }
    }
    if (empty($essayQs)) return ['success' => false, 'message' => 'Ujian ini tidak memiliki soal Essay.'];

    $maxNonEssay = (isset($exam['MaxNonEssayScore']) && (float)$exam['MaxNonEssayScore'] > 0) ? (float)$exam['MaxNonEssayScore'] : 100.0;
    $maxEssayBudget = $hasNonEssay ? max(0.0, 100.0 - $maxNonEssay) : 100.0;
    if ($maxEssayBudget <= 0) $maxEssayBudget = 100.0;

    // Tidak dibagi rata: setiap soal essay diberi rentang maksimal sebesar jatah total essay
    foreach ($essayQs as &$eqItem) {
        $eqItem['AllocatedMaxScore'] = round($maxEssayBudget, 2);
    }
    unset($eqItem);

    $parts = $db->query("SELECT * FROM exam_participants WHERE ExamID=" . $db->quote($examId) . " AND Status='SUBMITTED'")->fetchAll();
    $ans = $db->query("SELECT ParticipantID, QuestionID, StudentAnswerJSON, ScoreObtained, IsCorrect FROM answers WHERE ExamID=" . $db->quote($examId))->fetchAll();
    $aMap = [];
    foreach ($ans as $a) {
        $aMap[$a['ParticipantID']][$a['QuestionID']] = [
            'val' => json_decode($a['StudentAnswerJSON'], true),
            'score' => (float)($a['ScoreObtained'] ?? 0),
            'isCorrect' => (string)($a['IsCorrect'] ?? 'MANUAL')
        ];
    }

    $rows = [];
    foreach ($parts as $p) {
        $pid = $p['ParticipantID'];
        $nonObt = 0.0; $nonMax = 0.0;
        foreach ($qInfo as $qid => $info) {
            if ($info['type'] !== 'ESSAY') {
                $nonMax += $info['weight'];
                if (isset($aMap[$pid][$qid])) $nonObt += $aMap[$pid][$qid]['score'];
            }
        }
        $nonGrade = $nonMax > 0 ? round(($nonObt / $nonMax) * $maxNonEssay, 2) : 0.0;

        foreach ($essayQs as $q) {
            $entry = $aMap[$pid][$q['QuestionID']] ?? ['val' => '', 'score' => 0, 'isCorrect' => 'MANUAL'];
            $val = $entry['val'];
            $ansText = is_array($val) ? trim((string)($val['text'] ?? '')) : trim((string)$val);
            $rows[] = [
                'ParticipantID' => $pid, 'NIS' => $p['NIS'], 'StudentName' => $p['StudentName'],
                'ClassName' => $p['ClassName'], 'SubmitTime' => $p['SubmitTime'], 'QuestionNumber' => $q['OrderNumber'],
                'QuestionID' => $q['QuestionID'], 'QuestionText' => $q['QuestionText'],
                'Weight' => $q['Weight'], 'AllocatedMaxScore' => $q['AllocatedMaxScore'],
                'NonEssayGrade' => $nonGrade,
                'ScoreObtained' => $entry['score'], 'IsGraded' => ($entry['isCorrect'] === 'GRADED'),
                'StudentAnswer' => $ansText !== '' ? $ansText : '(Tidak Dijawab)'
            ];
        }
    }
    $exam['MaxNonEssayScore'] = $maxNonEssay;
    $exam['MaxEssayBudget'] = round($maxEssayBudget, 2);
    return ['success' => true, 'exam' => $exam, 'essayQuestions' => $essayQs, 'rows' => $rows];
}

function saveEssayScores(string $token, array $payload): array {
    $session = requireAuth($token, ['GURU']);
    $scope = getTeacherScope($session);
    $db = getDB();
    $examId = sanitize($payload['examId'] ?? '');
    $scores = is_array($payload['scores'] ?? null) ? $payload['scores'] : [];
    if (!$examId || empty($scores)) {
        return ['success' => false, 'message' => 'Data nilai essay tidak lengkap.'];
    }
    $exam = $db->query("SELECT * FROM exams WHERE ExamID=" . $db->quote($examId))->fetch();
    if (!$exam) return ['success' => false, 'message' => 'Ujian tidak ditemukan.'];
    if (!$scope['isAdmin'] && !in_array($exam['SubjectID'], $scope['subjectIds'], true)) {
        return ['success' => false, 'message' => 'Akses ditolak untuk mata pelajaran ini.'];
    }

    $eqs = $db->query("SELECT QuestionID, QuestionSnapshotJSON FROM exam_questions WHERE ExamID=" . $db->quote($examId))->fetchAll();
    $qInfo = [];
    $hasNonEssay = false;
    foreach ($eqs as $eq) {
        $s = json_decode($eq['QuestionSnapshotJSON'], true);
        if ($s) {
            $w = (float)($s['Weight'] ?? 1);
            if ($w <= 0) $w = 1.0;
            $t = $s['QuestionType'] ?? 'PG';
            $qInfo[$s['QuestionID']] = ['type' => $t, 'weight' => $w];
            if ($t !== 'ESSAY') $hasNonEssay = true;
        }
    }

    $maxNonEssay = (isset($exam['MaxNonEssayScore']) && (float)$exam['MaxNonEssayScore'] > 0) ? (float)$exam['MaxNonEssayScore'] : 100.0;
    $maxEssayBudget = $hasNonEssay ? max(0.0, 100.0 - $maxNonEssay) : 100.0;
    if ($maxEssayBudget <= 0) $maxEssayBudget = 100.0;

    // Kelompokkan skor baru per peserta untuk validasi SEBELUM menyimpan ke database
    $incomingByPid = [];
    foreach ($scores as $item) {
        $pid = sanitize($item['participantId'] ?? '');
        $qid = sanitize($item['questionId'] ?? '');
        if (!$pid || !$qid || !isset($qInfo[$qid]) || $qInfo[$qid]['type'] !== 'ESSAY') continue;
        $sc = (float)($item['score'] ?? 0);
        if ($sc < 0) $sc = 0.0;
        if ($sc > $maxEssayBudget) {
            return ['success' => false, 'message' => "Peringatan: Skor essay tidak boleh melebihi batas maksimal ($maxEssayBudget). Silakan sesuaikan nilai terlebih dahulu."];
        }
        $incomingByPid[$pid][$qid] = $sc;
    }

    if (empty($incomingByPid)) {
        return ['success' => false, 'message' => 'Tidak ada skor essay valid yang dikirim.'];
    }

    // Validasi total nilai akhir (Non-Essay + Essay) tidak boleh melebihi 100
    $overLimitList = [];
    $partNames = [];
    foreach ($db->query("SELECT ParticipantID, StudentName FROM exam_participants WHERE ExamID=" . $db->quote($examId))->fetchAll() as $pr) {
        $partNames[$pr['ParticipantID']] = $pr['StudentName'];
    }

    foreach ($incomingByPid as $pid => $qScores) {
        $ansRows = $db->prepare("SELECT QuestionID, ScoreObtained, IsCorrect FROM answers WHERE ParticipantID=?");
        $ansRows->execute([$pid]);
        $ansByQ = [];
        foreach ($ansRows->fetchAll() as $ar) $ansByQ[$ar['QuestionID']] = $ar;

        $nonObt = 0.0; $nonMax = 0.0; $essayObt = 0.0;
        foreach ($qInfo as $qid => $info) {
            if ($info['type'] === 'ESSAY') {
                if (array_key_exists($qid, $qScores)) {
                    $essayObt += $qScores[$qid];
                } elseif (isset($ansByQ[$qid]) && ($ansByQ[$qid]['IsCorrect'] ?? '') === 'GRADED') {
                    $essayObt += (float)$ansByQ[$qid]['ScoreObtained'];
                }
            } else {
                $nonMax += $info['weight'];
                if (isset($ansByQ[$qid])) $nonObt += (float)$ansByQ[$qid]['ScoreObtained'];
            }
        }
        $nonGrade = $nonMax > 0 ? (($nonObt / $nonMax) * $maxNonEssay) : 0.0;
        $projectedFinal = round($nonGrade + $essayObt, 2);
        if ($projectedFinal > 100.0) {
            $pName = $partNames[$pid] ?? $pid;
            $overLimitList[] = "$pName ($projectedFinal)";
        }
    }

    if (!empty($overLimitList)) {
        return [
            'success' => false,
            'message' => 'Peringatan: Nilai akhir melebihi 100 untuk peserta: ' . implode(', ', $overLimitList) . '. Silakan sesuaikan skor essay sebelum menyimpan!'
        ];
    }

    // Semua valid (<= 100): simpan ke database
    $now = nowDateTime();
    foreach ($incomingByPid as $pid => $qScores) {
        foreach ($qScores as $qid => $sc) {
            $chk = $db->prepare("SELECT AnswerID FROM answers WHERE ParticipantID=? AND QuestionID=? LIMIT 1");
            $chk->execute([$pid, $qid]);
            $aid = $chk->fetchColumn();
            if ($aid) {
                $db->prepare("UPDATE answers SET ScoreObtained=?, MaxScore=?, IsCorrect='GRADED', UpdatedAt=? WHERE AnswerID=?")
                   ->execute([$sc, $maxEssayBudget, $now, $aid]);
            } else {
                $pRow = $db->prepare("SELECT StudentID FROM exam_participants WHERE ParticipantID=? LIMIT 1");
                $pRow->execute([$pid]);
                $stuId = $pRow->fetchColumn() ?: '';
                $db->prepare("INSERT INTO answers (AnswerID, ParticipantID, ExamID, StudentID, QuestionID, StudentAnswerJSON, IsDoubt, ScoreObtained, MaxScore, IsCorrect, UpdatedAt) VALUES (?,?,?,?,?,'\"\"','FALSE',?,?,'GRADED',?)")
                   ->execute([generateId('ANS'), $pid, $examId, $stuId, $qid, $sc, $maxEssayBudget, $now]);
            }
        }
    }

    $kkm = (float)($exam['KKM'] ?? 75);
    $updated = 0;
    foreach (array_keys($incomingByPid) as $pid) {
        $ansRows = $db->prepare("SELECT QuestionID, ScoreObtained, IsCorrect FROM answers WHERE ParticipantID=?");
        $ansRows->execute([$pid]);
        $ansByQ = [];
        foreach ($ansRows->fetchAll() as $ar) $ansByQ[$ar['QuestionID']] = $ar;

        $nonObt = 0.0; $nonMax = 0.0; $essayObt = 0.0; $essayGraded = 0;
        foreach ($qInfo as $qid => $info) {
            $ar = $ansByQ[$qid] ?? null;
            if ($info['type'] === 'ESSAY') {
                if ($ar && ($ar['IsCorrect'] ?? '') === 'GRADED') {
                    $essayObt += (float)$ar['ScoreObtained'];
                    $essayGraded++;
                }
            } else {
                $nonMax += $info['weight'];
                if ($ar) $nonObt += (float)$ar['ScoreObtained'];
            }
        }
        $nonGrade = $nonMax > 0 ? (($nonObt / $nonMax) * $maxNonEssay) : 0.0;
        if ($essayGraded > 0) {
            $finalGrade = round($nonGrade + $essayObt, 2);
            $totObt = round($nonGrade + $essayObt, 2);
            $totMax = round(($nonMax > 0 ? $maxNonEssay : 0.0) + $maxEssayBudget, 2);
        } else {
            $finalGrade = round($nonGrade, 2);
            $totObt = round($nonObt, 2);
            $totMax = round($nonMax, 2);
        }
        $isPassed = $finalGrade >= $kkm ? 'TUNTAS' : 'BELUM TUNTAS';
        $db->prepare("UPDATE results SET TotalScoreObtained=?, TotalMaxScore=?, FinalGrade=?, IsPassed=? WHERE ParticipantID=?")
           ->execute([$totObt, $totMax, $finalGrade, $isPassed, $pid]);
        $updated++;
    }

    logActivity($session, 'GRADE_ESSAY', "Menilai essay ujian $examId ($updated peserta diperbarui)");
    return ['success' => true, 'updatedParticipants' => $updated, 'message' => "Nilai essay berhasil disimpan & nilai akhir $updated peserta diperbarui!"];
}

function deleteStudentsByClass(string $token, string $classId = ''): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    $db = getDB();
    $cid = sanitize($classId);
    if ($cid !== '') {
        $st = $db->prepare("SELECT StudentID FROM students WHERE ClassID=?");
        $st->execute([$cid]);
        $sids = $st->fetchAll(PDO::FETCH_COLUMN);
        if (empty($sids)) return ['success' => false, 'message' => 'Tidak ada siswa pada kelas tersebut.'];
        $ph = implode(',', array_fill(0, count($sids), '?'));
        $db->prepare("DELETE us FROM user_sessions us INNER JOIN users u ON u.UserID=us.UserID WHERE u.Role='SISWA' AND u.RefID IN ($ph)")->execute($sids);
        $db->prepare("DELETE FROM users WHERE Role='SISWA' AND RefID IN ($ph)")->execute($sids);
        $del = $db->prepare("DELETE FROM students WHERE ClassID=?");
        $del->execute([$cid]);
        $cnt = $del->rowCount();
        logActivity($session, 'DELETE_STUDENTS_CLASS', "Menghapus $cnt siswa pada kelas $cid");
        return ['success' => true, 'deletedCount' => $cnt, 'message' => "Berhasil menghapus $cnt siswa pada kelas terpilih beserta akun loginnya."];
    } else {
        $db->exec("DELETE FROM user_sessions WHERE Role='SISWA'");
        $db->exec("DELETE FROM users WHERE Role='SISWA'");
        $cnt = $db->exec("DELETE FROM students");
        logActivity($session, 'DELETE_ALL_STUDENTS', "Menghapus seluruh siswa ($cnt siswa)");
        return ['success' => true, 'deletedCount' => $cnt, 'message' => "Berhasil menghapus seluruh data siswa ($cnt siswa) beserta akun loginnya."];
    }
}

/* ============================================================================
   CBT PRO v5.1 — RUANG UJIAN, PENGAWAS RUANG, & TOKEN ROTASI 5 MENIT
   ============================================================================ */
function generateRandomTokenCode(int $len = 6): string {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $out = '';
    for ($i = 0; $i < $len; $i++) {
        $out .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $out;
}

function getOrRotateGlobalToken(bool $forceRotate = false): array {
    $db = getDB();
    $rows = $db->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('TOKEN_ENABLED','CURRENT_TOKEN','PREV_TOKEN','TOKEN_UPDATED_AT','SECURITY_ENABLED','TOKEN_MODE')")->fetchAll();
    $map = [];
    foreach ($rows as $r) $map[$r['setting_key']] = $r['setting_value'];

    $enabled = strtoupper((string)($map['TOKEN_ENABLED'] ?? 'FALSE')) === 'TRUE';
    $secEnabled = strtoupper((string)($map['SECURITY_ENABLED'] ?? 'TRUE')) !== 'FALSE';
    $curTok = strtoupper(trim((string)($map['CURRENT_TOKEN'] ?? '')));
    $prevTok = strtoupper(trim((string)($map['PREV_TOKEN'] ?? '')));
    $updAt = (int)($map['TOKEN_UPDATED_AT'] ?? 0);
    $mode = strtoupper((string)($map['TOKEN_MODE'] ?? 'AUTO'));
    $manualMode = $mode === 'MANUAL';
    $now = time();

    if ($enabled && !$manualMode && ($forceRotate || $curTok === '' || ($now - $updAt) >= 300)) {
        $newTok = generateRandomTokenCode(6);
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->execute(['PREV_TOKEN', $curTok]);
        $stmt->execute(['CURRENT_TOKEN', $newTok]);
        $stmt->execute(['TOKEN_UPDATED_AT', (string)$now]);
        $prevTok = $curTok;
        $curTok = $newTok;
        $updAt = $now;
    }

    $rem = ($enabled && !$manualMode) ? max(0, 300 - ($now - $updAt)) : 0;
    return [
        'enabled'          => $enabled,
        'mode'             => $manualMode ? 'MANUAL' : 'AUTO',
        'securityEnabled'  => $secEnabled,
        'token'            => $enabled ? $curTok : '',
        'prevToken'        => $prevTok,
        'updatedAt'        => $updAt,
        'remainingSeconds' => $rem
    ];
}

function getTokenStatus(string $token): array {
    requireAuth($token, ['GURU']);
    $st = getOrRotateGlobalToken(false);
    return array_merge(['success' => true], $st);
}

function setTokenConfig(string $token, array $payload): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    if (array_key_exists('tokenEnabled', $payload)) {
        $val = !empty($payload['tokenEnabled']) ? 'TRUE' : 'FALSE';
        $stmt->execute(['TOKEN_ENABLED', $val]);
    }
    if (array_key_exists('tokenMode', $payload)) {
        $mode = strtoupper((string)$payload['tokenMode']) === 'MANUAL' ? 'MANUAL' : 'AUTO';
        $stmt->execute(['TOKEN_MODE', $mode]);
    }
    if (array_key_exists('manualToken', $payload)) {
        $manualToken = strtoupper(trim((string)$payload['manualToken']));
        if ($manualToken !== '' && !preg_match('/^[A-Z0-9]{4,12}$/', $manualToken)) {
            return ['success' => false, 'message' => 'Token manual harus 4-12 karakter (huruf/angka).'];
        }
        if ($manualToken !== '') {
            $stmt->execute(['CURRENT_TOKEN', $manualToken]);
            $stmt->execute(['TOKEN_UPDATED_AT', (string)time()]);
        }
    }
    if (array_key_exists('securityEnabled', $payload)) {
        $val = !empty($payload['securityEnabled']) ? 'TRUE' : 'FALSE';
        $stmt->execute(['SECURITY_ENABLED', $val]);
    }
    $forceRotate = !empty($payload['forceRotate']);
    $st = getOrRotateGlobalToken($forceRotate);
    logActivity($session, 'UPDATE_TOKEN_SECURITY', 'Token=' . ($st['enabled'] ? 'ON' : 'OFF') . ', Security=' . ($st['securityEnabled'] ? 'ON' : 'OFF'));
    return array_merge(['success' => true, 'settings' => getPublicSettings(), 'message' => 'Pengaturan Token & Keamanan berhasil diperbarui.'], $st);
}

function saveRoom(string $token, array $d): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    ensureMaxCheatColumn();
    $name = sanitize($d['RoomName'] ?? '');
    $cap  = max(1, (int)($d['Capacity'] ?? 40));
    $cids = is_array($d['ClassIDs'] ?? null) ? implode(',', array_map('sanitize', $d['ClassIDs'])) : sanitize($d['ClassIDs'] ?? '');
    if ($name === '') return ['success' => false, 'message' => 'Nama ruang wajib diisi.'];
    $db = getDB();
    if (!empty($d['RoomID'])) {
        $db->prepare("UPDATE rooms SET RoomName=?, ClassIDs=?, Capacity=? WHERE RoomID=?")->execute([$name, $cids, $cap, $d['RoomID']]);
        $db->prepare("UPDATE supervisors SET RoomName=? WHERE RoomID=?")->execute([$name, $d['RoomID']]);
        return ['success' => true, 'message' => 'Data ruang ujian berhasil diperbarui.'];
    }
    $db->prepare("INSERT INTO rooms (RoomID, RoomName, ClassIDs, Capacity, CreatedAt) VALUES (?,?,?,?,?)")
       ->execute([generateId('RM'), $name, $cids, $cap, nowDateTime()]);
    return ['success' => true, 'message' => 'Ruang ujian baru berhasil ditambahkan.'];
}

function deleteRoom(string $token, string $roomId): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    ensureMaxCheatColumn();
    $db = getDB();
    $db->prepare("UPDATE supervisors SET RoomID='', RoomName='Semua Ruang' WHERE RoomID=?")->execute([$roomId]);
    $db->prepare("DELETE FROM rooms WHERE RoomID=?")->execute([$roomId]);
    return ['success' => true, 'message' => 'Ruang ujian berhasil dihapus.'];
}

function saveSupervisor(string $token, array $d): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    ensureMaxCheatColumn();
    $name   = sanitize($d['FullName'] ?? '');
    $user   = sanitize($d['Username'] ?? '');
    $pass   = sanitize($d['Password'] ?? '');
    $roomId = sanitize($d['RoomID'] ?? '');
    $phone  = sanitize($d['Phone'] ?? '');
    if ($name === '' || $user === '') return ['success' => false, 'message' => 'Nama pengawas dan username wajib diisi.'];

    $db = getDB();
    $roomName = 'Semua Ruang';
    if ($roomId !== '') {
        $rStmt = $db->prepare("SELECT RoomName FROM rooms WHERE RoomID=? LIMIT 1");
        $rStmt->execute([$roomId]);
        $roomName = $rStmt->fetchColumn() ?: 'Semua Ruang';
    }

    if (!empty($d['SupervisorID'])) {
        $supId = sanitize($d['SupervisorID']);
        $db->prepare("UPDATE supervisors SET FullName=?, Username=?, RoomID=?, RoomName=?, Phone=? WHERE SupervisorID=?")
           ->execute([$name, $user, $roomId, $roomName, $phone, $supId]);
        if ($pass !== '') {
            $db->prepare("UPDATE users SET Username=?, FullName=?, PasswordHash=? WHERE RefID=? AND Role='GURU'")
               ->execute([$user, $name, hashPassword($pass), $supId]);
        } else {
            $db->prepare("UPDATE users SET Username=?, FullName=? WHERE RefID=? AND Role='GURU'")
               ->execute([$user, $name, $supId]);
        }
        return ['success' => true, 'message' => 'Data pengawas ruang berhasil diperbarui.'];
    } else {
        if ($pass === '') return ['success' => false, 'message' => 'Password wajib diisi untuk pengawas baru.'];
        $chk = $db->prepare("SELECT UserID FROM users WHERE LOWER(Username)=LOWER(?) LIMIT 1");
        $chk->execute([$user]);
        if ($chk->fetch()) return ['success' => false, 'message' => 'Username sudah digunakan akun lain.'];
        $supId = generateId('SUP');
        $db->prepare("INSERT INTO supervisors (SupervisorID, FullName, Username, RoomID, RoomName, Phone, CreatedAt) VALUES (?,?,?,?,?,?,?)")
           ->execute([$supId, $name, $user, $roomId, $roomName, $phone, nowDateTime()]);
        $db->prepare("INSERT INTO users (UserID, Username, PasswordHash, Role, RefID, FullName, IsActive, CreatedAt) VALUES (?,?,?,?,?,?,?,?)")
           ->execute([generateId('USR'), $user, hashPassword($pass), 'GURU', $supId, $name, 'TRUE', nowDateTime()]);
        return ['success' => true, 'message' => 'Pengawas ruang baru berhasil ditambahkan.'];
    }
}

function deleteSupervisor(string $token, string $supId): array {
    $session = requireAuth($token, ['GURU']);
    requireAdmin($session);
    ensureMaxCheatColumn();
    $db = getDB();
    $db->prepare("DELETE us FROM user_sessions us INNER JOIN users u ON u.UserID=us.UserID WHERE u.RefID=? AND u.Role='GURU'")->execute([$supId]);
    $db->prepare("DELETE FROM users WHERE RefID=? AND Role='GURU'")->execute([$supId]);
    $db->prepare("DELETE FROM supervisors WHERE SupervisorID=?")->execute([$supId]);
    return ['success' => true, 'message' => 'Akun pengawas ruang berhasil dihapus.'];
}
