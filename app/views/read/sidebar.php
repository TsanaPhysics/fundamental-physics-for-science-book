<?php
$ch = $controller->ch;
$active_topic_idx = $controller->active_topic_idx;
$chapters = $controller->chapters;
?>
<!-- Sidebar Navigation -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="index.php" class="logo-text">
            <i class="fas fa-atom"></i> <span>FPHY 2569</span>
        </a>
        <button class="close-sidebar" onclick="toggleSidebar()"><i class="fas fa-times"></i></button>
    </div>
    <div class="sidebar-menu">
        <?php foreach ($chapters as $num => $chap): ?>
            <div class="chapter-group <?php echo ($ch == $num) ? 'active' : ''; ?>">
                <a href="read.php?ch=<?php echo $num; ?>" class="chapter-header-link">
                    <span>บทที่ <?php echo $num; ?>: <?php 
                        // Extract main chapter name (split colon if exists)
                        $title_parts = explode(':', $chap['title']);
                        echo h(isset($title_parts[1]) ? trim($title_parts[1]) : $chap['title']);
                    ?></span>
                    <i class="fas <?php echo ($ch == $num) ? 'fa-chevron-up' : 'fa-chevron-down'; ?>" style="font-size: 0.7rem; color: var(--text-muted);"></i>
                </a>
                <ul class="topics-list">
                    <li>
                        <a href="read.php?ch=<?php echo $num; ?>" class="topic-link <?php echo ($ch == $num && $active_topic_idx === -1) ? 'active' : ''; ?>">
                            <i class="fas fa-book-open"></i> ภาพรวมเนื้อหาประจำบท
                        </a>
                    </li>
                    <?php foreach ($chap['topics'] as $idx => $t): ?>
                        <li>
                            <a href="read.php?ch=<?php echo $num; ?>&topic=<?php echo $idx; ?>" class="topic-link <?php echo ($ch == $num && $active_topic_idx === $idx) ? 'active' : ''; ?>">
                                <?php echo h($t['title']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</aside>
