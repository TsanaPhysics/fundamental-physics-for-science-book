<?php
/**
 * View Partial: portal/quiz (SPA-like Quiz Interface)
 * Variables: $controller, $student_name, $student_id, $major, $lang
 */

$selected_ch = isset($_GET['ch']) ? (int)$_GET['ch'] : 1;
if ($selected_ch < 1 || $selected_ch > 12) {
    $selected_ch = 1;
}
$quiz_type = isset($_GET['type']) && $_GET['type'] === 'pre-test' ? 'pre-test' : 'post-test';
$quiz_type_label = $quiz_type === 'pre-test' ? 'Pre-test' : 'Post-test';

$t = [
    'th' => [
        'taking_test' => 'กำลังทำการทดสอบ',
        'chapter' => 'บทที่',
        'question' => 'คำถามข้อที่',
        'of' => 'จากทั้งหมด',
        'items' => 'ข้อ',
        'completed' => 'ทำไปแล้ว',
        'prev' => 'ข้อก่อนหน้า',
        'next' => 'ข้อถัดไป',
        'submit' => 'ส่งแบบทดสอบ',
        'summary' => 'สรุปคะแนนสอบ',
        'score' => 'คะแนนสอบ',
        'back_dash' => 'กลับไปยังแดชบอร์ด',
        'review' => 'ทบทวนเฉลยและการวิเคราะห์ข้อมูล'
    ],
    'en' => [
        'taking_test' => 'Taking test',
        'chapter' => 'Chapter',
        'question' => 'Question',
        'of' => 'of',
        'items' => 'items',
        'completed' => 'Completed',
        'prev' => 'Previous',
        'next' => 'Next',
        'submit' => 'Submit Quiz',
        'summary' => 'Score Summary',
        'score' => 'Score',
        'back_dash' => 'Back to Dashboard',
        'review' => 'Review answers and analysis'
    ],
    'zh' => [
        'taking_test' => '正在测试',
        'chapter' => '第',
        'question' => '问题',
        'of' => '共',
        'items' => '题',
        'completed' => '已完成',
        'prev' => '上一题',
        'next' => '下一题',
        'submit' => '提交测验',
        'summary' => '分数总结',
        'score' => '分数',
        'back_dash' => '返回仪表板',
        'review' => '复习答案和分析'
    ]
];
$s = $t[$lang];
?>

<div class="quiz-app-container" data-ch="<?php echo $selected_ch; ?>" data-type="<?php echo $quiz_type; ?>" data-studentid="<?php echo htmlspecialchars($student_id); ?>" data-lang="<?php echo htmlspecialchars($lang); ?>">
    
    <!-- Loading Overlay -->
    <div id="quiz-loading-overlay" class="loading-overlay active">
        <div class="spinner-container">
            <div class="double-bounce1"></div>
            <div class="double-bounce2"></div>
        </div>
        <p class="loading-text">กำลังโหลดข้อสอบ...</p>
    </div>

    <!-- Quiz Attempt View -->
    <section id="quiz-view" class="view-section active">
        <div class="quiz-container glass">

            <!-- Quiz Header -->
            <div class="quiz-header">
                <div class="quiz-chapter-title">
                    <span class="quiz-badge"><i class="fa-solid fa-laptop-code"></i> <?php echo $quiz_type_label; ?></span>
                    <h2 id="quiz-title-display"><?php echo $s['chapter'] . ' ' . $selected_ch; ?></h2>
                </div>

                <div class="quiz-timer-box">
                    <i class="fa-solid fa-clock"></i>
                    <span id="quiz-timer">20:00</span>
                </div>
            </div>

            <!-- Progress Indicator -->
            <div class="quiz-progress-wrapper">
                <div class="quiz-progress-bar">
                    <div class="quiz-progress-fill" id="quiz-progress-fill" style="width: 0%;"></div>
                </div>
                <div class="quiz-progress-info">
                    <span><?php echo $s['question']; ?> <strong id="quiz-current-num">0</strong> <?php echo $s['of']; ?> <strong id="quiz-total-num">0</strong> <?php echo $s['items']; ?></span>
                    <span><?php echo $s['completed']; ?> <strong id="quiz-percent">0%</strong></span>
                </div>
            </div>

            <!-- Question Block -->
            <div class="question-card" id="question-card-container">
                <p class="question-text" id="question-text-display">คำถามแสดงตรงนี้</p>
                <div class="options-grid" id="options-container">
                    <!-- Options render here dynamically -->
                </div>
            </div>

            <!-- Quiz Navigation Controls -->
            <div class="quiz-navigation">
                <button id="quiz-prev-btn" class="btn btn-secondary" disabled>
                    <i class="fa-solid fa-chevron-left"></i> <?php echo $s['prev']; ?>
                </button>

                <div class="question-shortcuts" id="question-shortcuts-container">
                    <!-- Circular shortcuts 1-10 -->
                </div>

                <button id="quiz-next-btn" class="btn btn-primary">
                    <?php echo $s['next']; ?> <i class="fa-solid fa-chevron-right"></i>
                </button>

                <button id="quiz-submit-btn" class="btn btn-accent" style="display: none;">
                    <?php echo $s['submit']; ?> <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>

        </div>
    </section>

    <!-- Quiz Result View -->
    <section id="quiz-result-view" class="view-section" style="display:none;">
        <div class="result-wrapper">

            <!-- Score Circle Banner -->
            <div class="result-summary-card glass text-center">
                <div class="result-icon-glow">
                    <i class="fa-solid fa-circle-check" id="result-badge-icon"></i>
                </div>

                <span class="badge badge-accent">เสร็จสิ้นการประเมิน</span>
                <h2 id="result-chapter-title"><?php echo $s['summary']; ?></h2>

                <div class="score-circle">
                    <div class="score-number-wrapper">
                        <span class="score-number" id="result-score-num">0</span>
                        <span class="score-divider">/</span>
                        <span class="score-total" id="result-score-total">0</span>
                    </div>
                    <span class="score-caption"><?php echo $s['score']; ?></span>
                </div>

                <div class="result-actions">
                    <a href="?page=dashboard" class="btn btn-primary">
                        <i class="fa-solid fa-house"></i> <?php echo $s['back_dash']; ?>
                    </a>
                </div>
            </div>

            <!-- Detailed Explanation Review -->
            <div class="result-review-card glass">
                <div class="review-header">
                    <h3><i class="fa-solid fa-list-check"></i> <?php echo $s['review']; ?></h3>
                </div>
                <div class="review-questions-list" id="result-review-list">
                    <!-- Detailed reviews render here -->
                </div>
            </div>

        </div>
    </section>
</div>

<script src="public/js/quiz.js?v=<?php echo time(); ?>"></script>
