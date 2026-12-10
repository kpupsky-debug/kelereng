<?php
/**
 * Konfigurasi Database CAT KPU Pasangkayu.
 * Default tetap kompatibel dengan XAMPP lokal.
 * Untuk hosting/TiDB, atur environment variables pada panel hosting.
 */
function envValue(string $key, string $default = ''): string {
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

define('DB_HOST', envValue('DB_HOST', '127.0.0.1'));
define('DB_PORT', (int) envValue('DB_PORT', '3306'));
define('DB_NAME', envValue('DB_NAME', 'cbt_pro'));
define('DB_USER', envValue('DB_USER', 'root'));
define('DB_PASS', envValue('DB_PASS', ''));
define('DB_SSL_CA', envValue('DB_SSL_CA', ''));
define('DB_SSL_REQUIRED', filter_var(envValue('DB_SSL_REQUIRED', 'false'), FILTER_VALIDATE_BOOLEAN));
define('APP_SALT', 'CBT_PRO_SECURE_SALT_2026_#99');
define('SESSION_TTL', 21600); // 6 Jam
define('UPLOAD_DIR', __DIR__ . '/uploads/');

if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0777, true);
}

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Koneksi cloud TiDB wajib memakai TLS. Simpan file CA di server,
        // lalu isi DB_SSL_CA dengan path absolut file sertifikat tersebut.
        if (DB_SSL_REQUIRED) {
            if (DB_SSL_CA === '' || !is_file(DB_SSL_CA) || !is_readable(DB_SSL_CA)) {
                throw new RuntimeException('DB_SSL_CA wajib diisi dengan path sertifikat CA yang valid untuk koneksi database cloud.');
            }
            if (!defined('PDO::MYSQL_ATTR_SSL_CA') || !defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                throw new RuntimeException('Ekstensi PDO MySQL pada server tidak mendukung konfigurasi TLS yang diperlukan.');
            }
            $options[PDO::MYSQL_ATTR_SSL_CA] = DB_SSL_CA;
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }

        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

function getAppTimezoneConfig(): array {
    static $cfg = null;
    if ($cfg !== null) return $cfg;
    $tzCode = 'WIB';
    try {
        $stmt = getDB()->prepare("SELECT setting_value FROM settings WHERE setting_key = 'TIMEZONE' LIMIT 1");
        $stmt->execute();
        $val = $stmt->fetchColumn();
        if ($val) $tzCode = trim($val);
    } catch (Throwable $e) {}
    $map = [
        'WIB'  => ['code' => 'WIB',  'iana' => 'Asia/Jakarta',  'offset' => '+07:00'],
        'WITA' => ['code' => 'WITA', 'iana' => 'Asia/Makassar', 'offset' => '+08:00'],
        'WIT'  => ['code' => 'WIT',  'iana' => 'Asia/Jayapura', 'offset' => '+09:00'],
    ];
    $cfg = $map[$tzCode] ?? $map['WIB'];
    date_default_timezone_set($cfg['iana']);
    return $cfg;
}

function nowDateTime(): string {
    getAppTimezoneConfig();
    return date('Y-m-d H:i:s');
}

function generateId(string $prefix): string {
    return $prefix . '-' . strtoupper(bin2hex(random_bytes(5)));
}

/**
 * Hash baru menggunakan password_hash (bcrypt/Argon2 sesuai dukungan PHP).
 * PasswordHash lama berbentuk SHA-256 + APP_SALT tetap diverifikasi saat migrasi login.
 */
function hashPassword(string $plain): string {
    return password_hash(trim($plain), PASSWORD_DEFAULT);
}

function verifyPassword(string $plain, string $storedHash): bool {
    if ($storedHash === '') return false;
    if (password_verify(trim($plain), $storedHash)) return true;
    // Kompatibilitas satu arah untuk akun dari versi lama.
    $legacy = hash('sha256', trim($plain) . '|' . APP_SALT);
    return hash_equals($legacy, $storedHash);
}

function sanitize($val): string {
    if ($val === null) return '';
    return trim((string)$val);
}

function saveBase64Image(string $base64Data, string $mimeType = 'image/png', string $prefix = 'img_'): string {
    $clean = preg_replace('/^data:image\/[a-zA-Z0-9.+-]+;base64,/', '', trim($base64Data));
    $bin = base64_decode($clean, true);
    if ($bin === false || $bin === '' || strlen($bin) > 5 * 1024 * 1024) {
        throw new InvalidArgumentException('Gambar tidak valid atau melebihi batas 5 MB.');
    }
    $detected = function_exists('getimagesizefromstring') ? @getimagesizefromstring($bin) : false;
    $allowed = [
        IMAGETYPE_JPEG => ['mime' => 'image/jpeg', 'ext' => '.jpg'],
        IMAGETYPE_PNG  => ['mime' => 'image/png',  'ext' => '.png'],
        IMAGETYPE_GIF  => ['mime' => 'image/gif',  'ext' => '.gif'],
        IMAGETYPE_WEBP => ['mime' => 'image/webp', 'ext' => '.webp'],
    ];
    if (!$detected || !isset($allowed[$detected[2]])) {
        throw new InvalidArgumentException('Format gambar tidak didukung. Gunakan JPG, PNG, GIF, atau WebP.');
    }
    $actual = $allowed[$detected[2]];
    if (strtolower(trim($mimeType)) !== $actual['mime']) {
        throw new InvalidArgumentException('Tipe MIME gambar tidak sesuai dengan isi file.');
    }
    $safePrefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $prefix) ?: 'img_';
    $fname = $safePrefix . time() . '_' . bin2hex(random_bytes(6)) . $actual['ext'];
    $written = file_put_contents(UPLOAD_DIR . $fname, $bin, LOCK_EX);
    if ($written === false || $written !== strlen($bin)) {
        throw new RuntimeException('Gagal menyimpan gambar ke folder uploads.');
    }
    return 'uploads/' . $fname;
}

function logActivity(?array $user, string $action, $details): void {
    try {
        $stmt = getDB()->prepare("INSERT INTO activity_logs (LogID, Timestamp, UserID, Username, Role, Action, Details) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([
            generateId('LOG'),
            nowDateTime(),
            $user['UserID'] ?? 'SYSTEM',
            $user['Username'] ?? 'SYSTEM',
            $user['Role'] ?? 'SYSTEM',
            $action,
            is_array($details) ? json_encode($details, JSON_UNESCAPED_UNICODE) : (string)$details
        ]);
    } catch (Throwable $e) {}
}

if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool {
        return $needle === '' || strpos($haystack, $needle) === 0;
    }
}
