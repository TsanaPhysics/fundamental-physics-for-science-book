<?php
/**
 * View Partial: admin/settings
 * Settings and System Information
 */
$download_code = get_download_code();
?>

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">ตั้งค่าระบบ (Settings)</div>
        <div class="page-subtitle">จัดการการตั้งค่าและตรวจสอบข้อมูลระบบ</div>
    </div>
</div>

<div class="grid-2">
    <!-- Config Settings -->
    <div class="settings-section" style="margin-bottom:0;">
        <h3><i class="fas fa-key"></i> รหัสผ่านดาวน์โหลดเอกสาร (Download Code)</h3>
        <p>รหัสสำหรับให้นักศึกษากรอกเพื่อดาวน์โหลดเอกสารประกอบการสอนแบบเต็ม (PDF)</p>
        
        <form method="POST">
            <input type="hidden" name="action" value="update_download_code">
            <div style="display:flex; gap:10px; max-width:350px;">
                <input type="text" name="download_code" class="form-control" value="<?php echo h($download_code); ?>" required style="margin-bottom:0; font-family:'Prompt',sans-serif; font-weight:600; letter-spacing:1px; text-align:center;">
                <button type="submit" class="btn-primary" style="width:auto; padding:0 20px;">บันทึก</button>
            </div>
        </form>

        <hr class="settings-divider">

        <h3><i class="fas fa-lock"></i> รหัสผ่านผู้ดูแลระบบ</h3>
        <p>คุณสามารถตั้งค่ารหัสผ่านใหม่ได้โดยใช้ไฟล์ <code>reset_admin.php</code> ในหน้าแรก</p>
        <div class="alert alert-warning" style="margin-bottom:0;">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>หมายเหตุ:</strong> การเปลี่ยนรหัสผ่านแอดมิน กรุณาติดต่อผู้ดูแลระบบเซิร์ฟเวอร์
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="settings-section" style="margin-bottom:0;">
        <h3><i class="fas fa-server"></i> ข้อมูลระบบ (System Information)</h3>
        <p>สถานะของเซิร์ฟเวอร์และแอปพลิเคชัน</p>

        <div class="sysinfo-grid">
            <div class="sysinfo-item">
                <div class="si-icon"><i class="fab fa-php"></i></div>
                <div>
                    <div class="si-label">PHP Version</div>
                    <div class="si-value"><?php echo phpversion(); ?></div>
                </div>
            </div>
            <div class="sysinfo-item">
                <div class="si-icon" style="background:rgba(34,197,94,0.1); color:var(--success);"><i class="fas fa-database"></i></div>
                <div>
                    <div class="si-label">Database Type</div>
                    <div class="si-value">SQLite (PDO)</div>
                </div>
            </div>
            <div class="sysinfo-item">
                <div class="si-icon" style="background:rgba(99,102,241,0.1); color:var(--accent);"><i class="fas fa-folder-open"></i></div>
                <div>
                    <div class="si-label">Base Path</div>
                    <div class="si-value" style="font-size:0.75rem; word-break:break-all;"><?php echo defined('BASE_PATH') ? BASE_PATH : '-'; ?></div>
                </div>
            </div>
            <div class="sysinfo-item">
                <div class="si-icon" style="background:rgba(245,158,11,0.1); color:var(--warning);"><i class="fas fa-cogs"></i></div>
                <div>
                    <div class="si-label">Server Software</div>
                    <div class="si-value" style="font-size:0.75rem; word-break:break-all;"><?php echo isset($_SERVER['SERVER_SOFTWARE']) ? h($_SERVER['SERVER_SOFTWARE']) : '-'; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
