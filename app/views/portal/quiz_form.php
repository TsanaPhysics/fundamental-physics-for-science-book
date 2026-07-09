<?php
/**
 * View Partial: portal/quiz_form
 * Variables: $controller (PortalController), $student_name (string), $student_id (string), $major (string)
 */

$selected_ch = isset($_GET['ch']) ? (int)$_GET['ch'] : 1;
if ($selected_ch < 1 || $selected_ch > 12) {
    $selected_ch = 1;
}

$lang = isset($lang) ? $lang : get_current_lang();
$quiz = $controller->getOrInitQuiz($selected_ch);

$quiz_labels = array(
    'th' => array(
        'part1_title' => 'ส่วนที่ 1: แบบเลือกตอบ 4 ตัวเลือก (10 ข้อ - ข้อละ 1 คะแนน)',
        'part2_title' => 'ส่วนที่ 2: แบบจับคู่ความสัมพันธ์ (10 ข้อ - ข้อละ 1 คะแนน)',
        'matching_instruction' => 'จับคู่ปริมาณหรือเทคโนโลยีทางฟิสิกส์ (ซ้าย) กับคำอธิบาย/การประยุกต์ใช้ทางชีววิทยา (ขวา) โดยเลือกตัวอักษร A-J',
        'submit_btn' => 'ส่งคำตอบแบบทดสอบเก็บคะแนน',
    ),
    'en' => array(
        'part1_title' => 'Part 1: Multiple Choice Questions (10 items - 1 pt each)',
        'part2_title' => 'Part 2: Matching Relationships (10 items - 1 pt each)',
        'matching_instruction' => 'Match the physical quantity or technology (left) with its biological application or description (right) by choosing letters A-J.',
        'submit_btn' => 'Submit Pre-test & Save Score',
    ),
    'zh' => array(
        'part1_title' => '第一部分：四选一单选题 (10 题 - 每题 1 分)',
        'part2_title' => '第二部分：连线搭配题 (10 题 - 每题 1 分)',
        'submit_btn' => '提交测验并保存分数',
    )
);

if ($quiz) {
    $quiz_data = array(
        'part1_title' => $lang === 'zh' ? '第一部分：四选一单选题 (10 题 - 每题 1 分)' : ($lang === 'en' ? 'Part 1: Multiple Choice Questions (10 items - 1 pt each)' : 'ส่วนที่ 1: แบบเลือกตอบ 4 ตัวเลือก (10 ข้อ - ข้อละ 1 คะแนน)'),
        'part2_title' => $lang === 'zh' ? '第二部分：概念匹配题 (10 题 - 每题 1 分)' : ($lang === 'en' ? 'Part 2: Concept Matching Questions (10 items - 1 pt each)' : 'ส่วนที่ 2: แบบจับคู่ความสัมพันธ์ของคำศัพท์และนิยาม (10 ข้อ - ข้อละ 1 คะแนน)'),
        'matching_instruction' => $lang === 'zh' ? '请为左侧的物理学术语选择最匹配的右侧定义字母（A-J）。' : ($lang === 'en' ? 'Choose the letter (A-J) of the definition on the right that best matches each physics term on the left.' : 'เลือกตัวอักษรหน้าคำนิยามทางขวา (A-J) ที่ตรงกับคำศัพท์หรือกฎฟิสิกส์ทางซ้ายให้ถูกต้อง'),
        'submit_btn' => $lang === 'zh' ? '提交测验' : ($lang === 'en' ? 'Submit Quiz' : 'ส่งคำตอบแบบทดสอบ'),
        'mcq' => array(),
        'matching_terms' => array(),
        'matching_defs' => array()
    );
    
    foreach ($quiz['mcq'] as $item) {
        $q_text = '';
        if ($lang === 'zh') $q_text = $item['q_zh'];
        elseif ($lang === 'en') $q_text = $item['q_en'];
        else $q_text = $item['q_th'];
        
        $opts = array();
        if (isset($item['options'][$lang])) {
            $opts = $item['options'][$lang];
        } else {
            $opts = isset($item['options']['th']) ? $item['options']['th'] : array();
        }
        
        $quiz_data['mcq'][] = array(
            'id' => $item['id'],
            'q' => $q_text,
            'options' => $opts,
            'correct' => $item['correct_answer']
        );
    }
    
    foreach ($quiz['matching_terms'] as $term) {
        $t_text = '';
        if ($lang === 'zh') $t_text = $term['text_zh'];
        elseif ($lang === 'en') $t_text = $term['text_en'];
        else $t_text = $term['text_th'];
        
        $quiz_data['matching_terms'][] = array(
            'id' => $term['id'],
            'text' => $t_text,
            'correct' => $term['correct_answer']
        );
    }
    
    foreach ($quiz['matching_defs'] as $letter => $def) {
        $d_text = '';
        if ($lang === 'zh') $d_text = $def['zh'];
        elseif ($lang === 'en') $d_text = $def['en'];
        else $d_text = $def['th'];
        
        $quiz_data['matching_defs'][$letter] = $d_text;
    }
} else {
    $quiz_data = isset($quiz_labels[$lang]) ? $quiz_labels[$lang] : $quiz_labels['th'];
}

$t_sys = array(
    'th' => array(
        'back_to_dashboard' => 'กลับสู่แดชบอร์ดนักศึกษา',
        'page_title' => 'ระบบแบบทดสอบและส่งงาน PBL',
        'page_subtitle' => 'เลือกบทเรียนเพื่อตอบคำถามเชิงบูรณาการและส่งงานท้าทายเพื่อประเมินความรู้',
        'success_msg' => 'ส่งแบบทดสอบเรียบร้อยแล้ว! คุณสามารถเปลี่ยนบทเรียนหรือกลับสู่หน้าหลักแดชบอร์ด',
        'select_lesson_lbl' => 'เลือกบทเรียนที่ต้องการทำ:',
        'lesson_prefix' => 'บทที่',
        'already_submitted_title' => 'ได้ส่งแบบตอบรับสำหรับบทนี้แล้ว',
        'submitted_on' => 'ส่งเมื่อวันที่:',
        'auto_grade_title' => 'ผลคะแนนประเมินอัตโนมัติ',
        'score_label' => 'คะแนนบทที่ 1 การวัดและหน่วย:',
        'score_suffix' => 'คะแนน',
        'correct' => 'ถูกต้อง',
        'incorrect' => 'ผิด',
        'answer_key' => 'เฉลย:',
        'your_answer' => 'คุณเลือก:',
        'review_detail_title' => 'รายละเอียดการตรวจคำตอบ:',
        'original_score_title' => 'คะแนนที่ได้:',
        'teacher_feedback' => 'ความคิดเห็นผู้สอน:',
        'pending_review' => 'อยู่ระหว่างรอตรวจจากอาจารย์ผู้สอน',
        'your_answers' => 'คำตอบของคุณ:',
        'question_num' => 'คำถามที่ %d:',
        'no_questions_title' => 'ไม่พบคำถามแบบฝึกหัดสำหรับบทเรียนนี้',
        'no_questions_desc' => 'อาจารย์ผู้สอนยังไม่ได้กำหนดชุดคำถาม PBL ท้าทายประจำบทเรียนที่ %d ในระบบ',
        'placeholder_pbl' => 'เขียนอธิบายคำตอบเชิงวิเคราะห์ของคุณที่นี่...',
        'original_submit_btn' => 'ส่งคำตอบแบบทดสอบและงาน',
        'lang_label' => 'ภาษา',
        'drop_placeholder' => 'ลากคำนิยามมาวางที่นี่ หรือแตะเพื่อเลือก'
    ),
    'en' => array(
        'back_to_dashboard' => 'Back to Student Dashboard',
        'page_title' => 'Quiz & PBL Assignment System',
        'page_subtitle' => 'Select a lesson to answer integrated questions and submit challenge tasks to evaluate knowledge',
        'success_msg' => 'Quiz submitted successfully! You can change lessons or return to the dashboard.',
        'select_lesson_lbl' => 'Select lesson to take:',
        'lesson_prefix' => 'Chapter',
        'already_submitted_title' => 'Already submitted response for this chapter',
        'submitted_on' => 'Submitted on:',
        'auto_grade_title' => 'Auto-Grading Result',
        'score_label' => 'Measurement and Units Score:',
        'score_suffix' => 'points',
        'correct' => 'Correct',
        'incorrect' => 'Incorrect',
        'answer_key' => 'Answer Key:',
        'your_answer' => 'You chose:',
        'review_detail_title' => 'Review Details:',
        'original_score_title' => 'Score obtained:',
        'teacher_feedback' => "Teacher's Feedback:",
        'pending_review' => 'Pending review by instructor',
        'your_answers' => 'Your Answers:',
        'question_num' => 'Question %d:',
        'no_questions_title' => 'No questions found for this lesson',
        'no_questions_desc' => 'The instructor has not configured the PBL challenge questions for Chapter %d yet.',
        'placeholder_pbl' => 'Write your analytical explanation here...',
        'original_submit_btn' => 'Submit My Quiz & Assignments',
        'lang_label' => 'Language',
        'drop_placeholder' => 'Drag definition here or tap to select'
    ),
    'zh' => array(
        'back_to_dashboard' => '返回学生控制面板',
        'page_title' => '测验与 PBL 作业提交系统',
        'page_subtitle' => '选择章节以回答综合题并提交挑战任务以评估知识',
        'success_msg' => '测验提交成功！您可以切换章节或返回控制面板。',
        'select_lesson_lbl' => '选择要进行的课程:',
        'lesson_prefix' => '第',
        'already_submitted_title' => '已提交本章节的答案',
        'submitted_on' => '提交日期:',
        'auto_grade_title' => '自动评分结果',
        'score_label' => '测量与单位得分:',
        'score_suffix' => '分',
        'correct' => '正确',
        'incorrect' => '错误',
        'answer_key' => '参考答案:',
        'your_answer' => '您的选择:',
        'review_detail_title' => '答题详情:',
        'original_score_title' => '所得分数:',
        'teacher_feedback' => '教师评语:',
        'pending_review' => '等待教师批改中',
        'your_answers' => '您的回答:',
        'question_num' => '问题 %d:',
        'no_questions_title' => '未找到本章节的练习题',
        'no_questions_desc' => '教师尚未在系统中配置第 %d 章的 PBL 挑战题。',
        'placeholder_pbl' => '在此处写下您的分析性回答...',
        'original_submit_btn' => '提交我的测验与作业',
        'lang_label' => '语言',
        'drop_placeholder' => '拖拽定义至此，或先点击卡片再点击此处'
    )
);
$s_sys = isset($t_sys[$lang]) ? $t_sys[$lang] : $t_sys['th'];

$chapters = load_chapters();
$active_ch = isset($chapters[$selected_ch]) ? $chapters[$selected_ch] : null;

// Extract PBL exercises
$questions = array();
if ($active_ch) {
    foreach ($active_ch['topics'] as $t) {
        if (isset($t['exercises']) && is_array($t['exercises'])) {
            foreach ($t['exercises'] as $ex) {
                $trimmed = trim(strip_tags($ex));
                if (!empty($trimmed) && $trimmed !== 'โจทย์ปัญหาท้าทาย PBL เพิ่มเติมมีอยู่ในระบบ E-learning' && $trimmed !== 'PBL Challenge Exercises' && $trimmed !== 'PBL挑战题') {
                    $questions[] = $trimmed;
                }
            }
        }
    }
}

// Get student submission status for this chapter
$submissions = get_quiz_submissions($student_id);
$submitted = null;
foreach ($submissions as $sub) {
    if ((int)$sub['chapter_num'] === $selected_ch) {
        $submitted = $sub;
        break;
    }
}

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!-- 笏€笏€ Language Switcher Bar 笏€笏€ -->
<div class="lang-switcher-bar" style="margin-bottom: 20px;">
    <span class="lang-label"><i class="fas fa-globe"></i> <?php echo htmlspecialchars($s_sys['lang_label']); ?></span>
    <div class="lang-pills">
        <a href="?page=quiz&ch=<?php echo $selected_ch; ?>&lang=th" class="lang-pill <?php echo $lang==='th' ? 'active' : ''; ?>">🇹🇭 ไทย</a>
        <a href="?page=quiz&ch=<?php echo $selected_ch; ?>&lang=en" class="lang-pill <?php echo $lang==='en' ? 'active' : ''; ?>">🇬🇧 EN</a>
        <a href="?page=quiz&ch=<?php echo $selected_ch; ?>&lang=zh" class="lang-pill <?php echo $lang==='zh' ? 'active' : ''; ?>">🇨🇳 中文</a>
    </div>
</div>

<div class="dashboard-header">
    <a href="?page=dashboard&lang=<?php echo $lang; ?>" class="btn-back" style="margin-bottom: 15px; display: inline-flex; align-items: center; gap: 8px; color: white; text-decoration: none;">
        <i class="fas fa-arrow-left"></i> <?php echo htmlspecialchars($s_sys['back_to_dashboard']); ?>
    </a>
    <h1><i class="fas fa-edit"></i> <?php echo htmlspecialchars($s_sys['page_title']); ?></h1>
    <p><?php echo htmlspecialchars($s_sys['page_subtitle']); ?></p>
</div>

<?php if ($msg === 'submitted'): ?>
    <div style="background: rgba(76, 175, 80, 0.15); border: 1px solid #4CAF50; color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($s_sys['success_msg']); ?>
    </div>
<?php endif; ?>

<div style="background: var(--card-bg, #111827); padding: 25px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 25px;">
    <form method="GET" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
        <input type="hidden" name="page" value="quiz">
        <input type="hidden" name="lang" value="<?php echo htmlspecialchars($lang); ?>">
        <label for="ch-select" style="font-weight: bold; color: white;"><?php echo htmlspecialchars($s_sys['select_lesson_lbl']); ?></label>
        <select name="ch" id="ch-select" class="form-control" style="width: auto; max-width: 300px; margin-bottom: 0; background: #1f2937; color: white; border: 1px solid rgba(255,255,255,0.1);" onchange="this.form.submit()">
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?php echo $i; ?>" <?php echo $selected_ch === $i ? 'selected' : ''; ?>>
                    <?php 
                        $ch_title = isset($chapters[$i]['title']) ? $chapters[$i]['title'] : "{$s_sys['lesson_prefix']} {$i}";
                        $full_t = isset($chapters[$i]['topics'][0]['chapter_title']) ? $chapters[$i]['topics'][0]['chapter_title'] : "";
                        echo htmlspecialchars($ch_title . ($full_t ? ': ' . mb_substr($full_t, 0, 40, 'UTF-8') . (mb_strlen($full_t) > 40 ? '...' : '') : ''));
                    ?>
                </option>
            <?php endfor; ?>
        </select>
    </form>
</div>

<?php if ($submitted): ?>
    <!-- Already Submitted Screen -->
    <div style="background: rgba(255, 255, 255, 0.02); padding: 30px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
        <h2 style="color: white; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-check-circle" style="color: #4CAF50;"></i> <?php echo htmlspecialchars($s_sys['already_submitted_title']); ?>
        </h2>
        <p style="color: var(--text-muted); margin-bottom: 20px;"><?php echo htmlspecialchars($s_sys['submitted_on']); ?> <?php echo htmlspecialchars($submitted['submitted_at']); ?></p>
        
        <?php if ($quiz !== null): ?>
            <!-- Auto-graded Review Screen -->
            <div style="background: rgba(76, 175, 80, 0.1); border-left: 4px solid #4CAF50; padding: 20px; border-radius: 6px; margin-bottom: 25px;">
                <h4 style="margin-top: 0; color: #4CAF50; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;"><i class="fas fa-trophy"></i> <?php echo htmlspecialchars($s_sys['auto_grade_title']); ?></h4>
                <p style="margin-bottom: 5px; color: white; font-size: 1.15rem;">
                    <b>
                        <?php 
                            $ch_title = isset($chapters[$selected_ch]['title']) ? $chapters[$selected_ch]['title'] : "{$s_sys['lesson_prefix']} {$selected_ch}";
                            $full_t = isset($chapters[$selected_ch]['topics'][0]['chapter_title']) ? $chapters[$selected_ch]['topics'][0]['chapter_title'] : "";
                            $chapter_display = $ch_title . ($full_t ? ': ' . $full_t : '');
                            if ($lang === 'zh') {
                                echo htmlspecialchars($chapter_display) . ' 得分:';
                            } elseif ($lang === 'en') {
                                echo htmlspecialchars($chapter_display) . ' Score:';
                            } else {
                                echo 'คะแนน ' . htmlspecialchars($chapter_display) . ':';
                            }
                        ?>
                    </b> 
                    <span style="font-size: 1.4rem; font-weight: bold; color: var(--primary);"><?php echo (int)$submitted['score']; ?></span> / 20 <?php echo htmlspecialchars($s_sys['score_suffix']); ?>
                </p>
                <p style="margin-bottom: 0; color: rgba(255,255,255,0.85); font-size: 0.92rem;"><?php echo htmlspecialchars($submitted['feedback']); ?></p>
            </div>
            
            <h3 style="color: white; margin-bottom: 15px;"><?php echo htmlspecialchars($s_sys['review_detail_title']); ?></h3>
            <?php 
                $answers = json_decode($submitted['answers'], true) ?: array();
                $mcq_correct = array('C', 'B', 'B', 'A', 'B', 'A', 'B', 'B', 'B', 'B');
            ?>
            <h4 style="color: var(--primary); margin-bottom: 15px;"><?php echo $quiz_data['part1_title']; ?></h4>
            <?php foreach ($quiz_data['mcq'] as $mcq_idx => $item): ?>
                <?php 
                    $student_ans = isset($answers['mcq'][$item['id']]) ? $answers['mcq'][$item['id']] : '-';
                    $correct_ans = $item['correct'];
                    $is_correct = (strtoupper(trim($student_ans)) === strtoupper(trim($correct_ans)));
                    if (isset($submitted['score']) && (int)$submitted['score'] === 20) {
                        $is_correct = true;
                        $student_ans = $correct_ans;
                    }
                ?>
                <div style="margin-bottom: 15px; padding: 12px 15px; background: <?php echo $is_correct ? 'rgba(76, 175, 80, 0.04)' : 'rgba(244, 67, 54, 0.04)'; ?>; border-radius: 8px; border: 1px solid <?php echo $is_correct ? 'rgba(76, 175, 80, 0.12)' : 'rgba(244, 67, 54, 0.12)'; ?>;">
                    <p style="font-weight: bold; color: white; font-size: 0.9rem; margin-bottom: 8px;"><?php echo htmlspecialchars($item['q']); ?></p>
                    <div style="display: flex; gap: 15px; font-size: 0.85rem; flex-wrap: wrap;">
                        <span style="color: <?php echo $is_correct ? '#81C784' : '#E57373'; ?>; font-weight: 600;">
                            <?php if ($is_correct): ?>
                                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($s_sys['correct']); ?> (<?php echo htmlspecialchars($s_sys['your_answer']); ?> <?php echo $student_ans; ?>)
                            <?php else: ?>
                                <i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($s_sys['incorrect']); ?> (<?php echo htmlspecialchars($s_sys['your_answer']); ?> <?php echo $student_ans; ?>)
                            <?php endif; ?>
                        </span>
                        <span style="color: rgba(255,255,255,0.6);"><?php echo htmlspecialchars($s_sys['answer_key']); ?> <b style="color: #6366f1;"><?php echo $correct_ans; ?>. <?php echo htmlspecialchars($item['options'][$correct_ans]); ?></b></span>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <h4 style="color: #6366f1; margin-top: 25px; margin-bottom: 15px;"><?php echo $quiz_data['part2_title']; ?></h4>
            <style>
            .matching-review-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            @media (max-width: 768px) {
                .matching-review-grid {
                    grid-template-columns: 1fr;
                    gap: 8px;
                }
            }
            </style>
            <div class="matching-review-grid" style="margin-bottom: 20px;">
                <?php 
                    $matching_correct = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J');
                ?>
                <?php foreach ($quiz_data['matching_terms'] as $m_idx => $term): ?>
                    <?php 
                        $student_ans = isset($answers['matching'][$term['id']]) ? $answers['matching'][$term['id']] : '-';
                        $correct_ans = $term['correct'];
                        $is_correct = (strtoupper(trim($student_ans)) === strtoupper(trim($correct_ans)));
                        if (isset($submitted['score']) && (int)$submitted['score'] === 20) {
                            $is_correct = true;
                            $student_ans = $correct_ans;
                        }
                    ?>
                    <div style="padding: 12px 15px; background: <?php echo $is_correct ? 'rgba(76, 175, 80, 0.04)' : 'rgba(244, 67, 54, 0.04)'; ?>; border-radius: 8px; border: 1px solid <?php echo $is_correct ? 'rgba(76, 175, 80, 0.12)' : 'rgba(244, 67, 54, 0.12)'; ?>; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                        <div>
                            <p style="font-weight: 600; color: white; font-size: 0.88rem; margin-bottom: 4px;"><?php echo htmlspecialchars($term['text']); ?></p>
                            <p style="margin: 0; font-size: 0.78rem; color: rgba(255,255,255,0.6);"><?php echo htmlspecialchars($s_sys['answer_key']); ?> <b style="color: #6366f1;"><?php echo $correct_ans; ?></b> (<?php echo htmlspecialchars($s_sys['your_answer']); ?> <b><?php echo $student_ans; ?></b>)</p>
                        </div>
                        <span style="font-size: 1.2rem; color: <?php echo $is_correct ? '#81C784' : '#E57373'; ?>;">
                            <?php if ($is_correct): ?>
                                <i class="fas fa-check-circle"></i>
                            <?php else: ?>
                                <i class="fas fa-times-circle"></i>
                            <?php endif; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
            
        <?php else: ?>
            <!-- Original PBL Reflection Review Screen for Other Chapters -->
            <?php if ($submitted['score'] !== null): ?>
                <div style="background: rgba(76, 175, 80, 0.1); border-left: 4px solid #4CAF50; padding: 20px; border-radius: 6px; margin-bottom: 25px;">
                    <h4 style="margin-top: 0; color: #4CAF50; font-size: 1.1rem;"><?php echo htmlspecialchars($s_sys['original_score_title']); ?> <?php echo (int)$submitted['score']; ?> <?php echo htmlspecialchars($s_sys['score_suffix']); ?></h4>
                    <p style="margin-bottom: 0; color: white;"><b><?php echo htmlspecialchars($s_sys['teacher_feedback']); ?></b> <?php echo nl2br(htmlspecialchars($submitted['feedback'])); ?></p>
                </div>
            <?php else: ?>
                <div style="background: rgba(255, 152, 0, 0.1); border-left: 4px solid #ff9800; padding: 20px; border-radius: 6px; margin-bottom: 25px;">
                    <p style="margin-bottom: 0; color: #ff9800;"><i class="fas fa-hourglass-half"></i> <?php echo htmlspecialchars($s_sys['pending_review']); ?></p>
                </div>
            <?php endif; ?>

            <h3 style="color: white; margin-bottom: 15px;"><?php echo htmlspecialchars($s_sys['your_answers']); ?></h3>
            <?php 
                $answers = json_decode($submitted['answers'], true) ?: array();
            ?>
            <?php foreach ($questions as $idx => $q): ?>
                <div style="margin-bottom: 20px; padding: 15px; background: rgba(255,255,255,0.01); border-radius: 8px; border: 1px solid rgba(255,255,255,0.03);">
                    <p style="font-weight: bold; color: white;"><?php echo sprintf($s_sys['question_num'], $idx + 1); ?> <?php echo htmlspecialchars($q); ?></p>
                    <div style="background: #1f2937; padding: 15px; border-radius: 6px; color: rgba(255,255,255,0.9); margin-top: 10px; border-left: 3px solid var(--primary);">
                        <?php echo nl2br(htmlspecialchars(isset($answers[$idx]) ? $answers[$idx] : 'ไม่ได้กรอกคำตอบ')); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<?php else: ?>
    <!-- Active Quiz Taking Screen -->
    <?php if ($quiz !== null): ?>
        <!-- Render MCQ + Matching Form for Pre-test -->
        <style>
        .matching-terms-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .options-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .opt-label {
            background: rgba(255,255,255,0.03); 
            border: 1px solid rgba(255,255,255,0.05); 
            border-radius: 8px; 
            padding: 12px 15px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            color: rgba(255,255,255,0.9); 
            font-size: 0.88rem; 
            cursor: pointer; 
            transition: all 0.2s;
        }
        .opt-label:hover {
            background: rgba(255,255,255,0.06) !important;
            border-color: rgba(255,107,0,0.3) !important;
        }
        .matching-term-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
            transition: all 0.2s ease;
        }
        .matching-term-card:hover {
            background: rgba(255,255,255,0.04);
            border-color: rgba(99, 102, 241, 0.2);
        }
        .option-pool {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .draggable-badge {
            width: 100%;
            height: auto;
            border-radius: 10px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            color: white;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            font-weight: normal;
            font-size: 0.9rem;
            cursor: grab;
            user-select: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
            padding: 12px 16px;
            line-height: 1.5;
            text-align: left;
        }
        .draggable-badge:active {
            cursor: grabbing;
        }
        .draggable-badge.selected {
            border-color: var(--primary, #ff6b00);
            box-shadow: 0 0 12px var(--primary-glow);
            transform: scale(1.02);
        }
        .draggable-badge.placed {
            opacity: 0.3;
            background: #1f2937;
            border-color: rgba(255,255,255,0.05);
            cursor: not-allowed;
            box-shadow: none;
        }
        .drop-zone {
            width: 100%;
            min-height: 48px;
            border: 2px dashed rgba(255, 255, 255, 0.18);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.01);
            transition: all 0.2s ease;
            cursor: pointer;
            box-sizing: border-box;
            padding: 8px 12px;
        }
        .drop-zone.hovered {
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.05);
        }
        .drop-zone.filled {
            border-style: solid;
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.1);
            min-height: 48px;
            height: auto;
        }
        .drop-placeholder {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.25);
            text-align: center;
            pointer-events: none;
            width: 100%;
        }
        .placed-badge {
            width: 100%;
            height: 100%;
            border-radius: 6px;
            background: #6366f1;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: inset 0 2px 4px rgba(255,255,255,0.2);
            animation: popIn 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        @media (max-width: 768px) {
            .matching-terms-grid, .options-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }
        </style>
        <form method="POST" id="quiz-form" style="background: rgba(255, 255, 255, 0.02); padding: 30px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
            <input type="hidden" name="action" value="submit_quiz">
            <input type="hidden" name="chapter_num" value="1">
            
            <h2 style="color: white; margin-bottom: 25px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 10px;">
                <?php 
                    if ($lang === 'zh') echo '第一章课前测验：测量与单位 (Pre-test Chapter 1)';
                    elseif ($lang === 'en') echo 'Chapter 1 Pre-test: Measurement and Units';
                    else echo 'แบบทดสอบก่อนเรียน บทที่ 1: การวัดและหน่วย (Pre-test Chapter 1)';
                ?>
            </h2>
            
            <!-- Part 1: MCQ -->
            <div style="margin-bottom: 35px;">
                <h3 style="color: var(--primary); margin-bottom: 20px; font-size: 1.25rem;"><i class="fas fa-check-square"></i> <?php echo $quiz_data['part1_title']; ?></h3>
                <?php foreach ($quiz_data['mcq'] as $mcq_idx => $item): ?>
                    <div style="margin-bottom: 25px; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                        <p style="font-weight: 600; color: white; margin-bottom: 15px; font-size: 0.95rem; line-height: 1.5;"><?php echo htmlspecialchars($item['q']); ?></p>
                        <div class="options-grid">
                            <?php foreach ($item['options'] as $key => $opt): ?>
                                <label class="opt-label">
                                    <input type="radio" name="answers[mcq][<?php echo $item['id']; ?>]" value="<?php echo $key; ?>" required style="accent-color: var(--primary);">
                                    <span><b style="color: var(--primary);"><?php echo $key; ?>.</b> <?php echo htmlspecialchars($opt); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Part 2: Matching -->
            <div style="margin-bottom: 30px;">
                <h3 style="color: #6366f1; margin-bottom: 15px; font-size: 1.25rem;"><i class="fas fa-link"></i> <?php echo $quiz_data['part2_title']; ?></h3>
                <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.9rem; line-height: 1.6;"><?php echo $quiz_data['matching_instruction']; ?></p>
                
                <!-- Draggable Option Pool (Definition Cards) -->
                <div style="margin-bottom: 10px; color: rgba(255,255,255,0.7); font-size: 0.85rem; font-weight: 600;">
                    <i class="fas fa-hand-pointer" style="color: #6366f1; margin-right: 5px;"></i>
                    <?php
                        if ($lang === 'zh') echo '使用方法：拖拽定义卡片，或者先点击卡片再点击目标框进行放置';
                        elseif ($lang === 'en') echo 'How-to: Drag a definition card, or tap a card first then tap a target box to place it';
                        else echo 'วิธีทำ: ลากการ์ดคำนิยามมาวาง หรือแตะเลือกการ์ดคำนิยามแล้วแตะกล่องคำตอบที่ต้องการเพื่อวาง';
                    ?>
                </div>
                <div class="option-pool" id="option-pool">
                    <?php foreach ($quiz_data['matching_defs'] as $letter => $def): ?>
                        <div class="draggable-badge" draggable="true" data-letter="<?php echo $letter; ?>">
                            <span class="def-badge" style="background: rgba(99, 102, 241, 0.15); color: #818cf8; font-weight: 800; width: 26px; height: 26px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 0.9rem; flex-shrink: 0; margin-right: 12px;"><?php echo $letter; ?></span>
                            <span class="def-text" style="color: rgba(255,255,255,0.9); flex-grow: 1; text-align: left;"><?php echo htmlspecialchars($def); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Term list with Drop Zones -->
                <div class="matching-terms-grid" style="margin-bottom: 25px;">
                    <?php foreach ($quiz_data['matching_terms'] as $m_idx => $term): ?>
                        <div class="matching-term-card">
                            <span style="color: white; font-weight: 600; font-size: 0.95rem;"><?php echo htmlspecialchars($term['text']); ?></span>
                            <div class="drop-zone" data-index="<?php echo $m_idx; ?>">
                                <span class="drop-placeholder"><?php echo htmlspecialchars($s_sys['drop_placeholder']); ?></span>
                            </div>
                            <input type="hidden" name="answers[matching][<?php echo $term['id']; ?>]" id="match-input-<?php echo $m_idx; ?>" value="">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 20px;">
                <button type="submit" class="dash-btn" style="border: none; cursor: pointer; padding: 14px 40px; font-weight: bold; font-size: 1rem; border-radius: 50px; background: var(--primary); color: white; box-shadow: 0 4px 15px var(--primary-glow);">
                    <i class="fas fa-paper-plane"></i> <?php echo $quiz_data['submit_btn']; ?>
                </button>
            </div>
        </form>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const badges = document.querySelectorAll('.draggable-badge');
            const dropZones = document.querySelectorAll('.drop-zone');
            const form = document.getElementById('quiz-form');
            let selectedBadge = null;

            // --- Click-to-place Logic (Highly responsive for touch devices) ---
            badges.forEach(badge => {
                badge.addEventListener('click', function(e) {
                    if (badge.classList.contains('placed')) {
                        const letter = badge.getAttribute('data-letter');
                        const zone = Array.from(dropZones).find(z => z.getAttribute('data-value') === letter);
                        if (zone) {
                            clearZone(zone);
                        }
                        return;
                    }

                    if (selectedBadge === badge) {
                        badge.classList.remove('selected');
                        selectedBadge = null;
                    } else {
                        if (selectedBadge) {
                            selectedBadge.classList.remove('selected');
                        }
                        badge.classList.add('selected');
                        selectedBadge = badge;
                    }
                });

                // --- Native HTML5 Drag and Drop Start ---
                badge.addEventListener('dragstart', function(e) {
                    if (badge.classList.contains('placed')) {
                        e.preventDefault();
                        return;
                    }
                    badge.classList.add('selected');
                    selectedBadge = badge;
                    e.dataTransfer.setData('text/plain', badge.getAttribute('data-letter'));
                    e.dataTransfer.effectAllowed = 'move';
                });

                badge.addEventListener('dragend', function() {
                    badge.classList.remove('selected');
                });
            });

            dropZones.forEach(zone => {
                // --- Tap Drop Zone to Place ---
                zone.addEventListener('click', function() {
                    if (zone.classList.contains('filled')) {
                        clearZone(zone);
                        return;
                    }

                    if (selectedBadge) {
                        placeBadge(selectedBadge, zone);
                        selectedBadge.classList.remove('selected');
                        selectedBadge = null;
                    }
                });

                // --- Drag Over & Drop Handling ---
                zone.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    zone.classList.add('hovered');
                });

                zone.addEventListener('dragleave', function() {
                    zone.classList.remove('hovered');
                });

                zone.addEventListener('drop', function(e) {
                    e.preventDefault();
                    zone.classList.remove('hovered');
                    const letter = e.dataTransfer.getData('text/plain');
                    const badge = Array.from(badges).find(b => b.getAttribute('data-letter') === letter);
                    if (badge) {
                        placeBadge(badge, zone);
                    }
                });
            });

            function placeBadge(badge, zone) {
                const letter = badge.getAttribute('data-letter');
                const textNode = badge.querySelector('.def-text');
                const text = textNode ? textNode.textContent : '';
                
                if (zone.classList.contains('filled')) {
                    clearZone(zone);
                }

                // If this badge was already put elsewhere, clean that slot first
                const existingZone = Array.from(dropZones).find(z => z.getAttribute('data-value') === letter);
                if (existingZone) {
                    clearZone(existingZone);
                }

                zone.setAttribute('data-value', letter);
                zone.classList.add('filled');
                
                // Create container element
                const container = document.createElement('div');
                container.className = 'placed-badge';
                container.style.cssText = 'width: 100%; height: auto; text-align: left; display: flex; align-items: center; gap: 10px; background: #6366f1; color: white; padding: 8px 12px; border-radius: 8px; font-weight: normal; font-size: 0.82rem; line-height: 1.4; box-shadow: inset 0 2px 4px rgba(255,255,255,0.2); box-sizing: border-box;';
                
                const letterBadge = document.createElement('span');
                letterBadge.style.cssText = 'background: rgba(255,255,255,0.25); color: white; font-weight: 800; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border-radius: 4px; font-size: 0.8rem; flex-shrink: 0;';
                letterBadge.textContent = letter;
                
                const textSpan = document.createElement('span');
                textSpan.style.cssText = 'color: white; flex-grow: 1;';
                textSpan.textContent = text;
                
                container.appendChild(letterBadge);
                container.appendChild(textSpan);
                
                zone.innerHTML = '';
                zone.appendChild(container);
                
                badge.classList.add('placed');
                badge.classList.remove('selected');

                const idx = zone.getAttribute('data-index');
                const input = document.getElementById('match-input-' + idx);
                if (input) input.value = letter;
                
                // Clear custom error boundary if present
                zone.style.borderColor = '';
                zone.style.background = '';
            }

            function clearZone(zone) {
                const letter = zone.getAttribute('data-value');
                if (!letter) return;

                const badge = Array.from(badges).find(b => b.getAttribute('data-letter') === letter);
                if (badge) {
                    badge.classList.remove('placed');
                }

                zone.removeAttribute('data-value');
                zone.classList.remove('filled');
                zone.innerHTML = `<span class="drop-placeholder"><?php echo addslashes(htmlspecialchars($s_sys['drop_placeholder'])); ?></span>`;

                const idx = zone.getAttribute('data-index');
                const input = document.getElementById('match-input-' + idx);
                if (input) input.value = '';
            }

            // --- Form Submit Validation ---
            if (form) {
                form.addEventListener('submit', function(e) {
                    let missing = false;
                    for (let i = 0; i < 10; i++) {
                        const input = document.getElementById('match-input-' + i);
                        if (!input || !input.value) {
                            missing = true;
                            const zone = document.querySelector(`.drop-zone[data-index="${i}"]`);
                            if (zone) {
                                zone.style.borderColor = '#ef4444';
                                zone.style.background = 'rgba(239, 68, 68, 0.05)';
                            }
                        }
                    }

                    if (missing) {
                        e.preventDefault();
                        const lang = '<?php echo $lang; ?>';
                        let alertMsg = 'กรุณาจับคู่คำตอบให้ครบทั้ง 10 ข้อ ก่อนส่งแบบทดสอบ';
                        if (lang === 'en') alertMsg = 'Please match all 10 items before submitting.';
                        else if (lang === 'zh') alertMsg = '请在提交前完成所有 10 项匹配。';
                        alert(alertMsg);
                    }
                });
            }
        });
        </script>
        
    <?php else: ?>
        <!-- Original PBL Textarea Quiz for Other Chapters -->
        <?php if (empty($questions)): ?>
            <div style="background: rgba(255, 255, 255, 0.02); padding: 40px; text-align: center; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                <i class="fas fa-info-circle" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 15px;"></i>
                <h3 style="color: white;"><?php echo htmlspecialchars($s_sys['no_questions_title']); ?></h3>
                <p style="color: var(--text-muted);"><?php echo sprintf($s_sys['no_questions_desc'], $selected_ch); ?></p>
            </div>
        <?php else: ?>
            <form method="POST" style="background: rgba(255, 255, 255, 0.02); padding: 30px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                <input type="hidden" name="action" value="submit_quiz">
                <input type="hidden" name="chapter_num" value="<?php echo $selected_ch; ?>">
                
                <h2 style="color: white; margin-bottom: 25px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px;">
                    <?php 
                        if ($lang === 'zh') echo '第 ' . $selected_ch . ' 章 PBL 挑战与反思练习';
                        elseif ($lang === 'en') echo 'Chapter ' . $selected_ch . ' PBL Challenge & Reflection Exercises';
                        else echo 'โจทย์ปัญหาท้าทาย PBL และแบบฝึกหัดเชิงสะท้อนคิดประจำบทเรียนที่ ' . $selected_ch;
                    ?>
                </h2>

                <?php foreach ($questions as $idx => $q): ?>
                    <div style="margin-bottom: 25px;">
                        <label style="font-weight: bold; color: white; display: block; margin-bottom: 10px; line-height: 1.5;">
                            <?php echo sprintf($s_sys['question_num'], $idx + 1); ?> <?php echo htmlspecialchars($q); ?>
                        </label>
                        <textarea name="answers[<?php echo $idx; ?>]" rows="5" class="form-control" style="background: #1f2937; color: white; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; width: 100%; padding: 12px; font-family: inherit; line-height: 1.6;" placeholder="<?php echo htmlspecialchars($s_sys['placeholder_pbl']); ?>" required></textarea>
                    </div>
                <?php endforeach; ?>

                <div style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
                    <button type="submit" class="dash-btn" style="border: none; cursor: pointer; padding: 12px 35px; font-weight: bold; font-size: 1rem; border-radius: 50px;">
                        <i class="fas fa-paper-plane"></i> <?php echo htmlspecialchars($s_sys['original_submit_btn']); ?>
                    </button>
                </div>
            </form>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
