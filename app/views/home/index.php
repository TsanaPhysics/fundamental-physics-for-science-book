<?php
/**
 * View: home/index
 * Homepage layout for FPHY 2569
 */
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <?php include_partial('head', [
        'title' => 'เอกสารคำสอน รายวิชาฟิสิกส์พื้นฐานและปัญญาประดิษฐ์ | คณะวิทยาศาสตร์และเทคโนโลยี',
        'extra_css' => 'home.css'
    ]); ?>
</head>
<body>

    <div class="aura-blob blob-1"></div>
    <div class="aura-blob blob-2"></div>
    <div class="aura-blob blob-3"></div>

    <!-- Navbar -->
    <?php include_partial('home_navbar'); ?>

    <!-- Hero Section -->
    <?php include_partial('home/hero'); ?>

    <main class="hub-container">
        <!-- Filter Controls -->
        <?php include_partial('home/filters'); ?>

        <!-- Cross-Disciplinary Integration Desk -->
        <?php include_partial('home/integration'); ?>

        <!-- Google NotebookLM AI Section -->
        <?php include_partial('home/notebooklm'); ?>

        <!-- Chapters Workspace Grid -->
        <?php include_partial('home/chapters', ['chapters' => $chapters]); ?>
    </main>

    <!-- Footer -->
    <?php include_partial('home_footer'); ?>

    <!-- Scripts (i18n, search, categories) -->
    <?php include_partial('home_scripts'); ?>

    <?php include_once BASE_PATH . 'includes/mobile_nav.php'; ?>

</body>
</html>
