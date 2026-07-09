<?php
$current_page = basename($_SERVER['PHP_SELF']);

if (!defined('NOTEBOOK_LM_URL')) {
    if (file_exists('app/config.php')) {
        require_once 'app/config.php';
    } else {
        define('NOTEBOOK_LM_URL', 'https://notebooklm.google.com/notebook/7a0b4ba7-560b-4742-9234-ccf5e22f8cda');
    }
}
?>
<!-- Mobile Bottom Navigation (SciExHub 2026 Style) -->
<style>
/* ═══════════════════════════════════════
   Mobile Bottom Navigation (SciExHub Style)
   ═══════════════════════════════════════ */
.bottom-nav-bar {
    display: none; /* Hidden on desktop */
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: rgba(10, 13, 20, 0.95);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    z-index: 9999;
    padding: 10px 0;
    padding-bottom: env(safe-area-inset-bottom, 15px);
    box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.5);
    justify-content: space-around;
    align-items: center;
}

.bottom-nav-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: var(--text-muted, #94a3b8);
    font-family: 'Prompt', sans-serif;
    font-size: 0.7rem;
    font-weight: 500;
    transition: all 0.3s ease;
    flex: 1;
    -webkit-tap-highlight-color: transparent;
}

.bottom-nav-item i {
    font-size: 1.25rem;
    margin-bottom: 4px;
    transition: all 0.3s ease;
}

/* For 3D image icons */
.bottom-nav-item img.nav-icon-3d {
    width: 24px;
    height: 24px;
    margin-bottom: 4px;
    transition: all 0.3s ease;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

.bottom-nav-item:hover {
    color: #fff;
}
.bottom-nav-item:hover i,
.bottom-nav-item:hover img.nav-icon-3d {
    transform: translateY(-3px) scale(1.1);
}

.bottom-nav-item.active {
    color: var(--primary, #FF6B00);
}
.bottom-nav-item.active i {
    color: var(--primary, #FF6B00);
    text-shadow: 0 0 10px rgba(255, 107, 0, 0.5);
}

@media (max-width: 768px) {
    .bottom-nav-bar {
        display: flex;
    }
    body {
        padding-bottom: 70px !important;
    }
}
</style>

<div class="bottom-nav-bar">
    <a href="index.php" class="bottom-nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
        <i class="fas fa-home"></i>
        <span>หน้าแรก</span>
    </a>
    <a href="docs/student_manual_multilingual.html" class="bottom-nav-item" target="_blank">
        <img src="assets/images/icons/nav_book.png" alt="Book" class="nav-icon-3d" onerror="this.outerHTML='<i class=\'fas fa-book-reader\'></i>'">
        <span>คู่มือ</span>
    </a>
    <a href="../AR_Physics/index.php" class="bottom-nav-item" target="_blank">
        <img src="assets/images/icons/nav_ar.png" alt="AR" class="nav-icon-3d" onerror="this.outerHTML='<i class=\'fas fa-vr-cardboard\'></i>'">
        <span>AR Lab</span>
    </a>
    <a href="<?php echo NOTEBOOK_LM_URL; ?>" target="_blank" class="bottom-nav-item">
        <img src="assets/images/icons/nav_ai.png" alt="AI" class="nav-icon-3d" onerror="this.outerHTML='<i class=\'fas fa-brain\'></i>'">
        <span>AI</span>
    </a>
    <a href="portal.php" class="bottom-nav-item <?php echo ($current_page == 'portal.php') ? 'active' : ''; ?>">
        <img src="assets/images/icons/nav_portal.png" alt="Portal" class="nav-icon-3d" onerror="this.outerHTML='<i class=\'fas fa-user-graduate\'></i>'">
        <span>นักศึกษา</span>
    </a>
</div>
