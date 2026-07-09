<?php
/**
 * FPHY 2569 — Central Configuration
 * แก้ไขที่นี่ที่เดียว ทุกหน้าจะเปลี่ยนพร้อมกัน
 */

// ─── Site Identity ────────────────────────────────────────────────
define('SITE_NAME',       'FPHY 2569');
define('SITE_FULL_NAME',  'ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์');
define('SITE_AUTHOR',     'ผศ.ดร.ชีวะ ทัศนา');
define('SITE_AUTHOR_EN',  'Asst. Prof. Dr. Cheewa Thatsana');
define('SITE_EMAIL',      'chewa.t@rbru.ac.th');
define('SITE_YEAR',       '2569');
define('CHAPTER_COUNT',   12);

// ─── MySQL Database (Auto-detect: local XAMPP ↔ Production Server) ──
$_host     = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'cli';
$_is_local = ($_host === 'localhost'
           || strpos($_host, '127.') === 0
           || strpos($_host, '192.168.') === 0);

if ($_is_local) {
    // ── XAMPP Local (Mac/Windows) ────────────────────────────────
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'chewa_local');   // ← ชื่อ DB บน XAMPP ของคุณ
    define('DB_USER', 'root');
    define('DB_PASS', '');              // XAMPP ปกติไม่มีรหัสผ่าน
} else {
    // ── Production Server (rbu-ubuntu.rbru.ac.th) ───────────────
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'chewa');
    define('DB_USER', 'chewa');
    define('DB_PASS', 'PhysiK66');
}
define('DB_CHARSET', 'utf8mb4');

// ─── Paths (relative to web root) ─────────────────────────────────
define('BASE_PATH',   __DIR__ . '/../');
define('PUBLIC_PATH', 'public/');
define('ASSETS_PATH', 'assets/');
define('DATA_PATH',   'src/data/');

// ─── External Links ───────────────────────────────────────────────
define('AR_LAB_URL',  '../AR_Physics/index.php');
define('NOTEBOOK_LM_URL', 'https://notebooklm.google.com/notebook/7a0b4ba7-560b-4742-9234-ccf5e22f8cda');

// ─── Colors / Theme ───────────────────────────────────────────────
define('COLOR_PRIMARY',  '#FF6B00');
define('COLOR_DARK',     '#0a0d14');

// ─── Feature Flags ────────────────────────────────────────────────
define('FEATURE_DOWNLOAD_GATE',  true);   // ต้องใส่รหัสก่อนดาวน์โหลด
define('FEATURE_STUDENT_PORTAL', true);   // เปิดระบบนักศึกษา
define('FEATURE_EMAIL_NOTIFY',   false);  // ส่ง email (ต้องมี Composer+PHPMailer)

// ─── Download Gate Settings ───────────────────────────────────────
define('DOWNLOAD_CODE',        '2569FPHY');
define('DOWNLOAD_MAX_ATTEMPTS', 5);

// ─── Mailer (ใช้ได้เมื่อ FEATURE_EMAIL_NOTIFY = true) ─────────────
define('MAIL_HOST',    'smtp.gmail.com');
define('MAIL_PORT',    587);
define('MAIL_FROM',    getenv('GMAIL_ADDRESS') ?: '');
define('MAIL_PASS',    getenv('GMAIL_APP_PASSWORD') ?: '');

// ─── Auto-load Composer if available ──────────────────────────────
$_vendor = BASE_PATH . 'vendor/autoload.php';
if (FEATURE_EMAIL_NOTIFY && file_exists($_vendor)) {
    require $_vendor;
}
