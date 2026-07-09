<?php
$tab = $controller->tab;

// Count pending items for badges
try {
    $pending_quiz   = 0;
    $pending_assign = 0;
    $all_quiz = get_quiz_submissions();
    foreach ($all_quiz as $q) { if ($q['score'] === null) $pending_quiz++; }
    $all_assigns = get_all_assignment_submissions();
    foreach ($all_assigns as $a) { if ($a['score'] === null) $pending_assign++; }
} catch (Exception $e) {
    $pending_quiz   = 0;
    $pending_assign = 0;
}
?>
<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="brand-icon">⚛</div>
            <div class="brand-text">
                <div class="brand-title">FPHY Admin</div>
                <div class="brand-sub">ระบบจัดการหลังบ้าน 2569</div>
            </div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-section-label">เมนูหลัก</div>

        <a href="?tab=dashboard" class="menu-item <?php echo $tab === 'dashboard' ? 'active' : ''; ?>">
            <span class="menu-icon"><i class="fas fa-chart-pie"></i></span>
            ภาพรวม Dashboard
        </a>

        <a href="?tab=students" class="menu-item <?php echo $tab === 'students' ? 'active' : ''; ?>">
            <span class="menu-icon"><i class="fas fa-users"></i></span>
            ฐานข้อมูลนักศึกษา
            <?php if (count($controller->students) > 0): ?>
                <span class="menu-badge"><?php echo count($controller->students); ?></span>
            <?php endif; ?>
        </a>

        <div class="sidebar-section-label">การเรียนการสอน</div>

        <a href="?tab=manage_quizzes" class="menu-item <?php echo $tab === 'manage_quizzes' ? 'active' : ''; ?>">
            <span class="menu-icon"><i class="fas fa-edit"></i></span>
            จัดการเนื้อหาข้อสอบ
        </a>

        <a href="?tab=quizzes" class="menu-item <?php echo $tab === 'quizzes' ? 'active' : ''; ?>">
            <span class="menu-icon"><i class="fas fa-check-double"></i></span>
            ตรวจข้อสอบ
            <?php if ($pending_quiz > 0): ?>
                <span class="menu-badge warning"><?php echo $pending_quiz; ?></span>
            <?php endif; ?>
        </a>

        <a href="?tab=assignments" class="menu-item <?php echo $tab === 'assignments' ? 'active' : ''; ?>">
            <span class="menu-icon"><i class="fas fa-file-upload"></i></span>
            ส่งงาน / รายงาน
            <?php if ($pending_assign > 0): ?>
                <span class="menu-badge warning"><?php echo $pending_assign; ?></span>
            <?php endif; ?>
        </a>

        <a href="?tab=labs" class="menu-item <?php echo $tab === 'labs' ? 'active' : ''; ?>">
            <span class="menu-icon"><i class="fas fa-flask"></i></span>
            ความก้าวหน้า (Labs)
        </a>

        <div class="sidebar-section-label">ระบบ</div>

        <a href="?tab=settings" class="menu-item <?php echo $tab === 'settings' ? 'active' : ''; ?>">
            <span class="menu-icon"><i class="fas fa-shield-alt"></i></span>
            ตั้งค่าระบบ
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">A</div>
            <div class="user-info">
                <div class="user-name">ผศ.ดร.ชีวะ ทัศนา</div>
                <div class="user-role">System Administrator</div>
            </div>
            <a href="?action=logout" class="logout-btn" title="ออกจากระบบ">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</div>
