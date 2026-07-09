<?php
$ch = $controller->ch;
$active_topic_idx = $controller->active_topic_idx;
$active_chapter = $controller->active_chapter;
$topics = $controller->topics;
$active_topic = $controller->active_topic;
$prev_link = $controller->prev_link;
$next_link = $controller->next_link;
?>
<!-- Main Reader Panel -->
<main class="reader-body" id="reader-content">
    <div class="chapter-heading-top">บทที่ <?php echo $ch; ?></div>
    <h1 class="main-title"><?php echo h($active_chapter['title']); ?></h1>

    <?php if ($active_topic): ?>
        <!-- Render specific topic -->
        <article class="lesson-card">
            <div class="topic-header">
                <h2><?php echo h($active_topic['title']); ?></h2>
            </div>

            <!-- Dynamic tags based on content analysis -->
            <div style="margin-bottom: 25px;">
                <?php
                $desc_lower = mb_strtolower($active_topic['description'], 'UTF-8');
                if (mb_strpos($desc_lower, 'จุล') !== false || mb_strpos($desc_lower, 'แบค') !== false || mb_strpos($desc_lower, 'เซลล์') !== false) {
                    echo '<span class="badge-app badge-microbio"><i class="fas fa-microscope"></i> จุลชีววิทยา</span>';
                }
                if (mb_strpos($desc_lower, 'สิ่งแวดล้อม') !== false || mb_strpos($desc_lower, 'มลพิษ') !== false || mb_strpos($desc_lower, 'อากาศ') !== false) {
                    echo '<span class="badge-app badge-env"><i class="fas fa-leaf"></i> สิ่งแวดล้อม</span>';
                }
                if (mb_strpos($desc_lower, 'อาหาร') !== false || mb_strpos($desc_lower, 'ความร้อน') !== false || mb_strpos($desc_lower, 'ครัว') !== false || mb_strpos($desc_lower, 'ถนอม') !== false) {
                    echo '<span class="badge-app badge-homeeco"><i class="fas fa-utensils"></i> คหกรรมศาสตร์</span>';
                }
                ?>
            </div>

            <?php if (isset($active_topic['tech_image']) && !empty($active_topic['tech_image'])): ?>
                <div class="tech-image-container">
                    <img src="assets/images/<?php echo $active_topic['tech_image']; ?>" alt="Tech Image">
                </div>
            <?php endif; ?>

            <div class="para-text">
                <?php 
                // If description is formatted with markdown paragraphs, display them cleanly
                echo nl2br($active_topic['description']); 
                ?>
            </div>

            <!-- Summary table if exists -->
            <?php if (isset($active_topic['summary_table']) && !empty($active_topic['summary_table'])): ?>
                <div class="content-section" style="margin-top: 35px;">
                    <h3 style="font-family:'Prompt'; font-size:1.15rem; color:var(--primary); margin-bottom:15px;"><i class="fas fa-table"></i> ตารางสรุปใจความสำคัญ</h3>
                    <div class="table-wrapper">
                        <?php echo $active_topic['summary_table']; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Examples -->
            <?php if (isset($active_topic['examples']) && count($active_topic['examples']) > 0 && $active_topic['examples'][0] !== 'เนื้อหาเชิงคำนวณขั้นสูงจะนำเสนอในชั้นเรียน'): ?>
                <div class="highlight-box example">
                    <div class="highlight-title"><i class="fas fa-lightbulb"></i> ตัวอย่างประกอบความเข้าใจ</div>
                    <?php foreach ($active_topic['examples'] as $ex): ?>
                        <div class="list-item-custom">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo nl2br(h($ex)); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Exercises -->
            <?php if (isset($active_topic['exercises']) && count($active_topic['exercises']) > 0 && $active_topic['exercises'][0] !== 'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning'): ?>
                <div class="highlight-box exercise">
                    <div class="highlight-title"><i class="fas fa-tasks"></i> แบบฝึกหัดท้าทายความคิด (PBL & OBE)</div>
                    <?php foreach ($active_topic['exercises'] as $exe): ?>
                        <div class="list-item-custom">
                            <i class="fas fa-question-circle"></i>
                            <span><?php echo nl2br(h($exe)); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>

    <?php else: ?>
        <!-- Render entire chapter overview -->
        <div class="lesson-card" style="padding: 40px 30px;">
            <div style="margin-bottom: 30px; text-align: center;">
                <img src="assets/images/ch<?php echo sprintf("%02d", $ch); ?>.png" alt="Chapter Image" style="max-width: 100%; height: auto; border-radius: 16px; box-shadow: var(--shadow);" onerror="this.style.display='none'">
            </div>
            <div class="topic-header" style="border-bottom: none; text-align: center; margin-bottom: 40px;">
                <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.6;">ยินดีต้อนรับเข้าสู่บทเรียนแบบละเอียด คุณสามารถเลือกอ่านหัวข้อต่างๆ ได้จากเมนูนำทางด้านซ้าย หรือเริ่มต้นอ่านเนื้อหาทีละหัวข้อโดยการคลิกปุ่มด้านล่าง</p>
            </div>

            <h3 style="font-size: 1.3rem; margin-bottom: 20px; border-left: 4px solid var(--primary); padding-left: 15px;">รายชื่อหัวข้อสำหรับบทนี้</h3>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($topics as $idx => $t): ?>
                    <a href="read.php?ch=<?php echo $ch; ?>&topic=<?php echo $idx; ?>" style="display: flex; justify-content: space-between; align-items: center; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border); padding: 20px; border-radius: 12px; text-decoration: none; color: var(--text-main); transition: all 0.2s ease;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--bg-active); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem;">
                                <?php echo $ch; ?>.<?php echo ($idx + 1); ?>
                            </div>
                            <div style="font-weight: 600; font-family: 'Prompt'; font-size: 1rem;"><?php echo h($t['title']); ?></div>
                        </div>
                        <span style="color: var(--primary); font-weight: 600; font-size: 0.85rem; font-family: 'Prompt';">เข้าสู่หัวข้อ <i class="fas fa-chevron-right" style="margin-left: 5px;"></i></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Navigation Footer buttons -->
    <div class="navigation-footer">
        <?php if ($prev_link): ?>
            <a href="<?php echo $prev_link; ?>" class="nav-btn">
                <i class="fas fa-arrow-left"></i> ก่อนหน้า
            </a>
        <?php else: ?>
            <div></div>
        <?php endif; ?>

        <?php if ($next_link): ?>
            <a href="<?php echo $next_link; ?>" class="nav-btn">
                ถัดไป <i class="fas fa-arrow-right"></i>
            </a>
        <?php else: ?>
            <div></div>
        <?php endif; ?>
    </div>
</main>
