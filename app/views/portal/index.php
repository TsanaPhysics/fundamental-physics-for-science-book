<?php
/**
 * View: portal/index  (Trilingual: th / en / zh)
 * Variables: $controller (PortalController)
 */
$is_logged_in = $controller->is_logged_in;
$theme_color  = $controller->theme_color;
$error_msg    = $controller->error_msg;
$student_name = $controller->student_name;
$student_id   = $controller->student_id;
$major        = $controller->major;
$lang         = get_current_lang();

$nav_t = [
    'th' => ['logout' => 'ออกจากระบบ', 'home' => 'กลับหน้าหลัก', 'title' => 'ระบบนักศึกษา (Student Portal) | FPHY 2569'],
    'en' => ['logout' => 'Sign Out',    'home' => 'Back to Home',   'title' => 'Student Portal | FPHY 2569'],
    'zh' => ['logout' => '退出登录',     'home' => '返回主页',        'title' => '学生门户 | FPHY 2569'],
];
$nav = $nav_t[$lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <?php include_partial('head', [
        'title'     => $nav['title'],
        'extra_css' => 'portal.css'
    ]); ?>
    <?php if (isset($_GET['page']) && $_GET['page'] === 'quiz'): ?>
    <link rel="stylesheet" href="public/css/quiz.css?v=1.0.0">
    <?php endif; ?>
    <style>
        :root {
            --primary:      <?php echo $theme_color; ?>;
            --primary-glow: <?php echo $theme_color; ?>40;
        }

        /* ── Language Switcher Bar ──────────────────────────── */
        .lang-switcher-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .lang-label {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.55);
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .lang-pills {
            display: flex;
            gap: 6px;
        }
        .lang-pill {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid rgba(255,255,255,0.18);
            color: rgba(255,255,255,0.7);
            background: rgba(255,255,255,0.05);
            transition: all 0.2s ease;
        }
        .lang-pill:hover {
            background: rgba(255,255,255,0.12);
            color: #fff;
        }
        .lang-pill.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 2px 10px var(--primary-glow);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-atom"></i>
                <span>FPHY <span>2569</span></span>
            </a>
            <div class="nav-links">
                <button id="theme-toggle" class="btn-theme-toggle" aria-label="Toggle Theme" title="Toggle Light/Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>
                <?php if ($is_logged_in): ?>
                    <a href="?action=logout" style="color:#ef4444;">
                        <i class="fas fa-sign-out-alt"></i> <?php echo $nav['logout']; ?>
                    </a>
                <?php else: ?>
                    <a href="index.php" class="btn-back">
                        <i class="fas fa-home"></i> <?php echo $nav['home']; ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-container">
        <?php if (!$is_logged_in): ?>
            <?php include_partial('portal/auth_forms', ['error_msg' => $error_msg, 'lang' => $lang]); ?>
        <?php else: ?>
            <?php
                $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
                if ($page === 'quiz') {
                    include_partial('portal/quiz', [
                        'controller'   => $controller,
                        'student_name' => $student_name,
                        'student_id'   => $student_id,
                        'major'        => $major,
                        'lang'         => $lang,
                    ]);
                } elseif ($page === 'assignments') {
                    include_partial('portal/assignments', [
                        'controller'   => $controller,
                        'student_name' => $student_name,
                        'student_id'   => $student_id,
                        'major'        => $major,
                        'lang'         => $lang,
                    ]);
                } else {
                    include_partial('portal/dashboard', [
                        'controller'   => $controller,
                        'student_name' => $student_name,
                        'student_id'   => $student_id,
                        'major'        => $major,
                        'lang'         => $lang,
                    ]);
                }
            ?>
        <?php endif; ?>
    </main>

    <?php include_once BASE_PATH . 'includes/mobile_nav.php'; ?>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const currentTheme = localStorage.getItem('theme') || 'dark';
        
        if (currentTheme === 'light') {
            document.documentElement.setAttribute('data-theme', 'light');
            if (themeToggleBtn) {
                themeToggleBtn.innerHTML = '<i class="fas fa-sun"></i>';
            }
        }

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                let theme = document.documentElement.getAttribute('data-theme');
                if (theme === 'light') {
                    document.documentElement.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'dark');
                    themeToggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
                } else {
                    document.documentElement.setAttribute('data-theme', 'light');
                    localStorage.setItem('theme', 'light');
                    themeToggleBtn.innerHTML = '<i class="fas fa-sun"></i>';
                }
            });
        }
    </script>
</body>
</html>
