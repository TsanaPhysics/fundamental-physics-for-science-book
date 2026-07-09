<!-- Top Toolbar -->
<header class="top-bar">
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    
    <a href="index.php" class="btn-back-home">
        <i class="fas fa-arrow-left"></i> กลับหน้าหลักสารบัญ
    </a>

    <div class="toolbar-controls">
        <a href="<?php echo NOTEBOOK_LM_URL; ?>" id="notebooklm-trigger" target="_blank" class="audio-btn" style="background: linear-gradient(135deg, #4F46E5, #7C3AED); color: white; border-color: rgba(255,255,255,0.15); text-decoration: none;">
            <i class="fas fa-brain"></i> <span>ปรึกษา AI NotebookLM</span>
        </a>

        <button class="audio-btn" onclick="toggleTTS()" id="tts-trigger">
            <i class="fas fa-volume-up"></i> <span>ฟังเสียงอ่าน</span>
        </button>

        <?php if (isset($_SESSION['student_id']) && !empty($_SESSION['student_id'])): ?>
            <?php
            $lang = get_current_lang();
            $complete_txt = [
                'th' => ['done' => 'เรียนรู้แล้ว', 'todo' => 'ทำเครื่องหมายว่าเรียนแล้ว'],
                'en' => ['done' => 'Completed', 'todo' => 'Mark as Read'],
                'zh' => ['done' => '已学习', 'todo' => '标记为已学']
            ];
            $comp_label = isset($complete_txt[$lang]) ? $complete_txt[$lang] : $complete_txt['th'];
            ?>
            <form method="POST" style="margin: 0; display: inline-flex;">
                <input type="hidden" name="action" value="toggle_complete">
                <input type="hidden" name="completed" value="<?php echo $controller->is_completed ? '0' : '1'; ?>">
                <button type="submit" class="audio-btn" style="background: <?php echo $controller->is_completed ? '#4CAF50' : 'rgba(255,255,255,0.05)'; ?>; color: white; border-color: <?php echo $controller->is_completed ? '#4CAF50' : 'rgba(255,255,255,0.15)'; ?>;">
                    <i class="<?php echo $controller->is_completed ? 'fas fa-check-circle' : 'far fa-circle'; ?>"></i> 
                    <span><?php echo $controller->is_completed ? $comp_label['done'] : $comp_label['todo']; ?></span>
                </button>
            </form>
        <?php endif; ?>

        <div class="theme-selector">
            <button class="theme-btn active" onclick="setTheme('dark', this)" title="โหมดมืด"><i class="fas fa-moon"></i></button>
            <button class="theme-btn" onclick="setTheme('light', this)" title="โหมดสว่าง"><i class="fas fa-sun"></i></button>
            <button class="theme-btn" onclick="setTheme('sepia', this)" title="โหมดถนอมสายตา"><i class="fas fa-eye"></i></button>
        </div>

        <div class="font-adjuster">
            <button class="font-btn" onclick="changeFontSize('small')">A-</button>
            <button class="font-btn" onclick="changeFontSize('medium')">A</button>
            <button class="font-btn" onclick="changeFontSize('large')">A+</button>
        </div>

        <!-- Language Switcher -->
        <div class="reader-lang-switcher" id="reader-lang-switcher" role="group" aria-label="Language">
            <button class="reader-lang-btn active" id="rbtn-th" onclick="setLang('th')">TH</button>
            <button class="reader-lang-btn" id="rbtn-en" onclick="setLang('en')">EN</button>
            <button class="reader-lang-btn" id="rbtn-zh" onclick="setLang('zh')">中文</button>
        </div>
    </div>
</header>
