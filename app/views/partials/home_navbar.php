<?php
/**
 * Partial: home_navbar
 */
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">
            <i class="fas fa-atom pulse"></i>
            <span>Fundamental Physics<span><sup style="font-size: 1rem; font-family: 'Arial', sans-serif; font-weight: bold; color: #f23e07ff">+xAI</sup></span></span>
        </a>
        <div class="nav-right">
            <div class="nav-links">
                <a href="docs/student_manual_multilingual.html" target="_blank"><img src="assets/images/icons/nav_book.png" alt="Book" class="nav-icon-3d"> <span data-i18n="nav_student_manual">คู่มือนักศึกษา</span></a>
                <a href="../AR_Physics/index.php" target="_blank" style="background: var(--primary); color: white; border-color: var(--primary);"><img src="assets/images/icons/nav_ar.png" alt="AR Lab" class="nav-icon-3d"> <span data-i18n="nav_ar_lab">Virtual AR Lab</span></a>
                <a href="<?php echo NOTEBOOK_LM_URL; ?>" target="_blank" class="btn-notebooklm"><img src="assets/images/icons/nav_ai.png" alt="NotebookLM" class="nav-icon-3d"> <span data-i18n="btn_notebooklm">NotebookLM เพื่อนคู่คิด AI</span></a>
                <a href="portal.php" class="btn-portal"><img src="assets/images/icons/nav_portal.png" alt="Portal" class="nav-icon-3d"> <span data-i18n="btn_portal_nav">ระบบนักศึกษา</span></a>
            </div>
            <!-- Language Switcher TH / EN / ZH -->
            <div class="lang-switcher" id="lang-switcher" role="group" aria-label="Language Selector">
                <button class="lang-btn active" id="btn-th" onclick="setLang('th')">TH</button>
                <button class="lang-btn" id="btn-en" onclick="setLang('en')">EN</button>
                <button class="lang-btn" id="btn-zh" onclick="setLang('zh')">中文</button>
            </div>
        </div>
    </div>
</nav>
