<?php
/**
 * View Partial: home/chapters
 * Variables: $chapters (array)
 */

$lang = get_current_lang();
$titles_map = [
    'th' => 'บทที่',
    'en' => 'Chapter',
    'zh' => '第'
];
$title_prefix = isset($titles_map[$lang]) ? $titles_map[$lang] : 'บทที่';
$title_suffix = ($lang === 'zh') ? ' 章' : '';

$tooltips_map = [
    'th' => ['lab' => 'เปิดห้องแล็บจำลองของบทนี้', 'sub' => 'ดูหัวข้อเรียนย่อย'],
    'en' => ['lab' => 'Open virtual lab for this chapter', 'sub' => 'View subtopics'],
    'zh' => ['lab' => '打开本章的虚拟实验室', 'sub' => '查看子主题']
];
$current_tooltips = isset($tooltips_map[$lang]) ? $tooltips_map[$lang] : $tooltips_map['th'];

$no_title_map = [
    'th' => 'เนื้อหาประจำบท',
    'en' => 'Chapter Content',
    'zh' => '章节内容'
];
$fallback_title = isset($no_title_map[$lang]) ? $no_title_map[$lang] : 'เนื้อหาประจำบท';
?>
<section class="chapter-grid" id="chapter-grid">
    <?php foreach ($chapters as $num => $chap): ?>
        <?php 
            // Set correct AR lab category
            $cat_map = [
                1 => 'measurement', 2 => 'vectors', 3 => 'mechanics', 4 => 'mechanics', 
                5 => 'mechanics', 6 => 'mechanics', 7 => 'mechanics', 8 => 'mechanics',
                9 => 'thermo', 10 => 'electromagnetism', 11 => 'optics', 12 => 'modern'
            ];
            $ar_cat = isset($cat_map[$num]) ? $cat_map[$num] : 'all';
        ?>
        <div class="chapter-card" id="chap-card-<?php echo $num; ?>" data-chapter="<?php echo $num; ?>">
            <div class="card-banner">
                <img src="<?php echo $chap['image']; ?>" alt="Banner Chapter <?php echo $num; ?>" onerror="this.src='https://via.placeholder.com/600x200?text=Chapter+<?php echo $num; ?>'">
                <span class="chapter-number-badge"><?php 
                    if ($lang === 'zh') {
                        echo "{$title_prefix} {$num} {$title_suffix}";
                    } else {
                        echo "{$title_prefix} {$num}";
                    }
                ?></span>
            </div>
            
            <div class="card-info">
                <h2><?php 
                    $title_parts = explode(':', $chap['title']);
                    $full_title = isset($title_parts[1]) ? trim($title_parts[1]) : (isset($chap['topics'][0]['chapter_title']) ? $chap['topics'][0]['chapter_title'] : $fallback_title);
                    
                    // Separate Thai/Chinese and English (in parentheses)
                    if (preg_match('/^(.*?)\s*\((.*?)\)$/', $full_title, $matches)) {
                        echo htmlspecialchars(trim($matches[1])) . '<br><span style="font-size: 0.85em; font-weight: 500; color: var(--text-muted); line-height: 1.4; display: inline-block; margin-top: 4px;">(' . htmlspecialchars($matches[2]) . ')</span>';
                    } else {
                        echo htmlspecialchars($full_title);
                    }
                ?></h2>
                
                <p class="desc-preview">
                    <?php 
                    // Render a small preview of the first topic
                    echo htmlspecialchars(mb_substr(strip_tags($chap['topics'][0]['description']), 0, 140, 'UTF-8')) . '...';
                    ?>
                </p>
                
                <div class="card-action-bar">
                    <a href="read.php?ch=<?php echo $num; ?>" class="btn-card-primary">
                        <i class="fas fa-book-open"></i> <span data-i18n="btn_read_chap">อ่านบทเรียน</span>
                    </a>
                    <a href="../AR_Physics/index.php?filter=<?php echo $ar_cat; ?>" target="_blank" class="btn-card-secondary" title="<?php echo h($current_tooltips['lab']); ?>">
                        <i class="fas fa-vr-cardboard"></i> <span data-i18n="btn_lab_simulate">แล็บจำลอง</span>
                    </a>
                    <button class="btn-card-secondary" onclick="toggleAccordion(<?php echo $num; ?>, this)" title="<?php echo h($current_tooltips['sub']); ?>">
                        <i class="fas fa-list"></i> <span data-i18n="btn_subtopics">หัวข้อย่อย</span>
                    </button>
                </div>
            </div>

            <!-- Accordion Submenu -->
            <div class="topics-accordion" id="accordion-<?php echo $num; ?>">
                <?php foreach ($chap['topics'] as $idx => $t): ?>
                    <?php 
                        // Multilingual tag detection
                        $desc_low = mb_strtolower($t['description'], 'UTF-8');
                        $is_micro = (
                            mb_strpos($desc_low, 'จุล') !== false || 
                            mb_strpos($desc_low, 'แบค') !== false || 
                            mb_strpos($desc_low, 'เซลล์') !== false ||
                            mb_strpos($desc_low, 'micro') !== false || 
                            mb_strpos($desc_low, 'bacteria') !== false || 
                            mb_strpos($desc_low, 'cell') !== false ||
                            mb_strpos($desc_low, '微') !== false || 
                            mb_strpos($desc_low, '菌') !== false || 
                            mb_strpos($desc_low, '细胞') !== false
                        );
                        $is_env = (
                            mb_strpos($desc_low, 'สิ่งแวดล้อม') !== false || 
                            mb_strpos($desc_low, 'มลพิษ') !== false || 
                            mb_strpos($desc_low, 'อากาศ') !== false ||
                            mb_strpos($desc_low, 'environ') !== false || 
                            mb_strpos($desc_low, 'pollut') !== false || 
                            mb_strpos($desc_low, 'air') !== false ||
                            mb_strpos($desc_low, '环境') !== false || 
                            mb_strpos($desc_low, '污染') !== false || 
                            mb_strpos($desc_low, '空气') !== false
                        );
                        $is_home = (
                            mb_strpos($desc_low, 'อาหาร') !== false || 
                            mb_strpos($desc_low, 'ความร้อน') !== false || 
                            mb_strpos($desc_low, 'ครัว') !== false || 
                            mb_strpos($desc_low, 'ถนอม') !== false ||
                            mb_strpos($desc_low, 'food') !== false || 
                            mb_strpos($desc_low, 'cook') !== false || 
                            mb_strpos($desc_low, 'kitchen') !== false ||
                            mb_strpos($desc_low, '食品') !== false || 
                            mb_strpos($desc_low, '烹饪') !== false || 
                            mb_strpos($desc_low, '厨房') !== false
                        );
                    ?>
                    <div class="accordion-topic-row" 
                         data-micro="<?php echo $is_micro ? 'true' : 'false'; ?>"
                         data-env="<?php echo $is_env ? 'true' : 'false'; ?>"
                         data-home="<?php echo $is_home ? 'true' : 'false'; ?>"
                         data-title="<?php echo htmlspecialchars($t['title']); ?>">
                        
                        <a href="read.php?ch=<?php echo $num; ?>&topic=<?php echo $idx; ?>" class="topic-row-title">
                            <i class="far fa-file-alt"></i>
                            <span><?php echo htmlspecialchars($t['title']); ?></span>
                        </a>
                        
                        <div class="topic-badge-container">
                            <?php if ($is_micro): ?><span class="mini-badge m-microbio">Micro</span><?php endif; ?>
                            <?php if ($is_env): ?><span class="mini-badge m-env">Env</span><?php endif; ?>
                            <?php if ($is_home): ?><span class="mini-badge m-homeeco">HomeEco</span><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>
