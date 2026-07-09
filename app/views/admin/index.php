<?php
// Main Layout for Admin panel
$is_admin = $controller->is_admin;
$tab = $controller->tab;
$students = $controller->students;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบผู้ดูแลระบบ (Admin) | FPHY 2569</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/admin.css?v=<?php echo filemtime('public/css/admin.css'); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php if (!$is_admin): ?>
    <?php render_view('admin/login', ['controller' => $controller]); ?>
<?php else: ?>
    <!-- Admin Dashboard Layout -->
    <div class="admin-layout">
        <?php render_view('admin/sidebar', ['controller' => $controller]); ?>

        <!-- Main Content Panel -->
        <div class="main-content">
            <?php 
            if ($tab === 'dashboard') {
                render_view('admin/dashboard', ['controller' => $controller]);
            } elseif ($tab === 'students') {
                render_view('admin/students', ['controller' => $controller]);
            } elseif ($tab === 'quizzes') {
                render_view('admin/quizzes', ['controller' => $controller]);
            } elseif ($tab === 'manage_quizzes') {
                render_view('admin/manage_quizzes', ['controller' => $controller]);
            } elseif ($tab === 'assignments') {
                render_view('admin/assignments', ['controller' => $controller]);
            } elseif ($tab === 'labs') {
                render_view('admin/labs', ['controller' => $controller]);
            } elseif ($tab === 'settings') {
                render_view('admin/settings', ['controller' => $controller]);
            } else {
                render_view('admin/placeholder', ['controller' => $controller]);
            }
            ?>
        </div>
    </div>
<?php endif; ?>

<?php include_once BASE_PATH . "includes/mobile_nav.php"; ?>

</body>
</html>
