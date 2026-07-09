<?php
$login_error = $controller->login_error;
?>
<!-- Login Screen -->
<div class="login-wrapper">
    <div class="login-card">
        <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;"></i>
        <h2>ระบบหลังบ้าน</h2>
        <p>Admin Dashboard สำหรับผู้สอน</p>
        <?php if ($login_error) echo "<div class='error-msg'>" . h($login_error) . "</div>"; ?>
        <form method="POST">
            <input type="hidden" name="action" value="login">
            <input type="password" name="password" class="form-control" placeholder="รหัสผ่านผู้ดูแลระบบ" required autofocus>
            <button type="submit" class="btn-primary">เข้าสู่ระบบ</button>
        </form>
        <div style="margin-top:20px; text-align:center;">
            <a href="index.php" style="color:var(--text-muted); font-size:0.85rem; text-decoration:none;"><i class="fas fa-arrow-left"></i> กลับหน้าหลัก</a>
        </div>
    </div>
</div>
