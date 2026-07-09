<?php
/**
 * Temporary script to reset Admin Password to 'physics'
 * DELETE THIS FILE IMMEDIATELY AFTER USE!
 */
require_once 'app/config.php';
require_once 'app/helpers.php';

try {
    $db = get_db_connection();
    $new_password = 'physics';
    $hash = password_hash($new_password, PASSWORD_BCRYPT);
    
    // Check if configuration table entry exists
    $chk = $db->prepare("SELECT COUNT(*) FROM fphy_admin_config WHERE cfg_key = 'admin_password'");
    $chk->execute();
    if ($chk->fetchColumn() > 0) {
        $stmt = $db->prepare("UPDATE fphy_admin_config SET cfg_value = ? WHERE cfg_key = 'admin_password'");
        $stmt->execute([$hash]);
    } else {
        $stmt = $db->prepare("INSERT INTO fphy_admin_config (cfg_key, cfg_value) VALUES ('admin_password', ?)");
        $stmt->execute([$hash]);
    }
    
    echo "<div style='font-family: sans-serif; padding: 20px; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; border-radius: 8px; max-width: 600px; margin: 40px auto;'>";
    echo "<h2>✅ รีเซ็ตรหัสผ่าน Admin สำเร็จ!</h2>";
    echo "<p>รหัสผ่านผู้ดูแลระบบถูกรีเซ็ตเป็น: <strong>physics</strong> เรียบร้อยแล้ว</p>";
    echo "<p style='color: #b91c1c; font-weight: bold;'>⚠️ สำคัญ: กรุณาลบไฟล์ <code>reset_admin.php</code> ออกจาก Server ทันทีเพื่อความปลอดภัย!</p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; border-radius: 8px; max-width: 600px; margin: 40px auto;'>";
    echo "<h2>❌ เกิดข้อผิดพลาด</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
