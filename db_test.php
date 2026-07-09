<?php
/**
 * FPHY 2569 — MySQL Connection Test
 * เปิดไฟล์นี้ครั้งเดียวเพื่อทดสอบ จากนั้นลบออกทันที!
 * URL: https://chewa.rbru.ac.th/fundaphysics/db_test.php
 */
require_once 'app/config.php';

$result = [];

// 1. Check PDO MySQL extension
$result['pdo_mysql'] = (class_exists('PDO') && in_array('mysql', PDO::getAvailableDrivers()))
    ? '✅ พร้อมใช้งาน'
    : '❌ ไม่พบ pdo_mysql extension';

// 2. Try connect
try {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $db  = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $result['connection'] = '✅ เชื่อมต่อ MySQL สำเร็จ';

    // 3. Check/Create tables
    require_once 'app/helpers.php';
    get_db_connection(); // triggers auto-create tables
    $result['tables'] = '✅ ตาราง students, admin_config, student_progress, quiz_submissions พร้อมใช้งาน';

    // 4. Count rows
    $students = $db->query("SELECT COUNT(*) FROM fphy_students")->fetchColumn();
    $result['students'] = "👥 นักศึกษาในระบบ: $students คน";

} catch (PDOException $e) {
    $result['connection'] = '❌ เชื่อมต่อล้มเหลว: ' . $e->getMessage();
}

// 5. PHP + MySQL version
$result['php_version']   = '🐘 PHP ' . PHP_VERSION;
$result['server_host']   = '🖥️ Server: ' . (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'unknown');
$result['db_config']     = "🗄️ MySQL: " . DB_HOST . " / " . DB_NAME . " (user: " . DB_USER . ")";
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>DB Test — FPHY 2569</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; padding: 40px; max-width: 700px; margin: auto; }
    h1   { color: #f97316; font-size: 1.5rem; margin-bottom: 24px; }
    .row { display: flex; gap: 12px; align-items: flex-start; padding: 12px 16px;
           border-radius: 8px; background: rgba(255,255,255,0.04); margin-bottom: 10px;
           border: 1px solid rgba(255,255,255,0.08); font-size: 0.95rem; }
    .warn { background: #450a0a; border-color: #7f1d1d; color: #fca5a5; margin-top: 20px;
            padding: 16px; border-radius: 10px; font-size: 0.85rem; }
</style>
</head>
<body>
<h1>🔬 FPHY 2569 — MySQL Connection Test</h1>

<?php foreach ($result as $key => $value): ?>
<div class="row"><span><?php echo htmlspecialchars($value); ?></span></div>
<?php endforeach; ?>

<div class="warn">
    ⚠️ <strong>คำเตือน:</strong> กรุณาลบไฟล์ <code>db_test.php</code> ออกจาก server ทันทีหลังทดสอบ
    เนื่องจากไฟล์นี้เปิดเผยข้อมูล database credentials
</div>
</body>
</html>
