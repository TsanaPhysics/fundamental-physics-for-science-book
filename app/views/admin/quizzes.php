<?php
/**
 * View Partial: admin/quizzes
 * Admin Quizzes Grading Panel
 */

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$sub_id = isset($_GET['grade_id']) ? (int)$_GET['grade_id'] : 0;
$submissions = get_quiz_submissions();
$active_sub = null;

if ($sub_id > 0) {
    foreach ($submissions as $sub) {
        if ((int)$sub['id'] === $sub_id) {
            $active_sub = $sub;
            break;
        }
    }
}

$major_names = $controller->major_names;
$chapters = load_chapters();
?>
<div class="header-bar" style="display: flex; justify-content: space-between; align-items: center;">
    <h1 style="margin: 0;">จัดการและตรวจข้อสอบ PBL</h1>
    <a href="admin_export_csv.php" target="_blank" class="btn-primary" style="background: #10b981; border: none; text-decoration: none;">
        <i class="fas fa-file-excel"></i> ดาวน์โหลดคะแนน (CSV)
    </a>
</div>

<?php if ($msg === 'graded'): ?>
    <div style="background: rgba(76, 175, 80, 0.15); border: 1px solid #4CAF50; color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> บันทึกผลการตรวจและให้คะแนนเรียบร้อย!
    </div>
<?php endif; ?>

<?php if ($active_sub): ?>
    <!-- Grading Form Screen -->
    <div style="margin-bottom: 20px;">
        <a href="?tab=quizzes" class="btn-primary" style="display:inline-flex; align-items:center; gap:8px; text-decoration:none; background:#4b5563; border-color:#4b5563;">
            <i class="fas fa-arrow-left"></i> ย้อนกลับไปรายการทั้งหมด
        </a>
    </div>

    <div style="display:grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: start; flex-wrap: wrap;">
        <!-- Left: Student Answers -->
        <div style="background: var(--card-bg, #111827); border:1px solid rgba(255,255,255,0.05); padding: 30px; border-radius: 12px;">
            <h2 style="color:white; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px;">
                คำตอบของนักศึกษา: <?php echo htmlspecialchars($active_sub['student_name']); ?> (<?php echo htmlspecialchars($active_sub['student_id']); ?>)
            </h2>
            <p style="color:var(--text-muted); margin-bottom: 20px;">บทที่ <?php echo $active_sub['chapter_num']; ?> | สาขา: <?php echo isset($major_names[$active_sub['major']]) ? $major_names[$active_sub['major']] : $active_sub['major']; ?></p>
            
            <?php 
                $answers = json_decode($active_sub['answers'], true) ?: [];
                $is_auto_graded = isset($answers['mcq']) || isset($answers['matching']);
                
                if ($is_auto_graded) {
                    // Fetch auto-graded questions from database
                    try {
                        $db = get_db_connection();
                        $stmt = $db->prepare("SELECT * FROM fphy_questions WHERE chapter_num = ?");
                        $stmt->execute([$active_sub['chapter_num']]);
                        $db_questions = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

                        $mcq_questions = [];
                        $matching_questions = [];
                        foreach ($db_questions as $q) {
                            if ($q['question_type'] === 'mcq') {
                                $mcq_questions[$q['id']] = $q;
                            } elseif ($q['question_type'] === 'matching') {
                                $matching_questions[$q['id']] = $q;
                            }
                        }

                        $stmt_defs = $db->prepare("SELECT * FROM fphy_matching_definitions WHERE chapter_num = ?");
                        $stmt_defs->execute([$active_sub['chapter_num']]);
                        $db_defs = $stmt_defs->fetchAll(PDO::FETCH_ASSOC) ?: [];
                        $matching_defs = [];
                        foreach ($db_defs as $d) {
                            $matching_defs[$d['letter_key']] = $d;
                        }
                    } catch (Exception $e) {
                        error_log('[FPHY Admin] Error loading quiz questions: ' . $e->getMessage());
                    }
                } else {
                    // Get chapter exercises (subjective)
                    $questions = [];
                    $ch_data = isset($chapters[$active_sub['chapter_num']]) ? $chapters[$active_sub['chapter_num']] : null;
                    if ($ch_data) {
                        foreach ($ch_data['topics'] as $t) {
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
                }
            ?>
            
            <?php if ($is_auto_graded): ?>
                <h4 style="color: var(--primary); margin-bottom: 15px;">ส่วนที่ 1: แบบเลือกตอบ 4 ตัวเลือก</h4>
                <?php foreach ($mcq_questions as $q_id => $item): ?>
                    <?php 
                        $student_ans = isset($answers['mcq'][$q_id]) ? $answers['mcq'][$q_id] : '-';
                        $correct_ans = $item['correct_answer'];
                        $is_correct = (strtoupper(trim($student_ans)) === strtoupper(trim($correct_ans)));
                        $opts = json_decode($item['options_th'], true) ?: [];
                    ?>
                    <div style="margin-bottom: 15px; padding: 12px 15px; background: <?php echo $is_correct ? 'rgba(76, 175, 80, 0.04)' : 'rgba(244, 67, 54, 0.04)'; ?>; border-radius: 8px; border: 1px solid <?php echo $is_correct ? 'rgba(76, 175, 80, 0.12)' : 'rgba(244, 67, 54, 0.12)'; ?>;">
                        <p style="font-weight: bold; color: white; font-size: 0.95rem; margin-bottom: 8px;"><?php echo htmlspecialchars($item['question_text_th']); ?></p>
                        <div style="display: flex; gap: 15px; font-size: 0.85rem; flex-wrap: wrap;">
                            <span style="color: <?php echo $is_correct ? '#81C784' : '#E57373'; ?>; font-weight: 600;">
                                <?php if ($is_correct): ?>
                                    <i class="fas fa-check-circle"></i> ถูกต้อง (ตอบ <?php echo $student_ans; ?>)
                                <?php else: ?>
                                    <i class="fas fa-times-circle"></i> ผิด (ตอบ <?php echo $student_ans; ?>)
                                <?php endif; ?>
                            </span>
                            <span style="color: rgba(255,255,255,0.65);">เฉลย: <b style="color: #6366f1;"><?php echo $correct_ans; ?>. <?php echo htmlspecialchars(isset($opts[$correct_ans]) ? $opts[$correct_ans] : ''); ?></b></span>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <h4 style="color: #6366f1; margin-top: 25px; margin-bottom: 15px;">ส่วนที่ 2: แบบจับคู่ความสัมพันธ์</h4>
                <div style="display: grid; grid-template-columns: 1fr; gap: 12px; margin-bottom: 20px;">
                    <?php foreach ($matching_questions as $q_id => $term): ?>
                        <?php 
                            $student_ans = isset($answers['matching'][$q_id]) ? $answers['matching'][$q_id] : '-';
                            $correct_ans = $term['correct_answer'];
                            $is_correct = (strtoupper(trim($student_ans)) === strtoupper(trim($correct_ans)));
                            $def_text = isset($matching_defs[$correct_ans]) ? $matching_defs[$correct_ans]['def_text_th'] : '';
                        ?>
                        <div style="padding: 12px 15px; background: <?php echo $is_correct ? 'rgba(76, 175, 80, 0.04)' : 'rgba(244, 67, 54, 0.04)'; ?>; border-radius: 8px; border: 1px solid <?php echo $is_correct ? 'rgba(76, 175, 80, 0.12)' : 'rgba(244, 67, 54, 0.12)'; ?>; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                            <div>
                                <p style="font-weight: 600; color: white; font-size: 0.88rem; margin-bottom: 4px;"><?php echo htmlspecialchars($term['question_text_th']); ?></p>
                                <p style="margin: 0; font-size: 0.78rem; color: rgba(255,255,255,0.6);">
                                    เฉลย: <b style="color: #6366f1;"><?php echo $correct_ans; ?></b> 
                                    (นักศึกษาจับคู่: <b><?php echo $student_ans; ?></b>)
                                </p>
                                <p style="margin: 4px 0 0 0; font-size: 0.75rem; color: rgba(255,255,255,0.45); font-style: italic;"><?php echo htmlspecialchars($def_text); ?></p>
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
                <?php foreach ($questions as $idx => $q): ?>
                    <div style="margin-bottom: 25px; padding: 20px; background: rgba(255,255,255,0.01); border-radius: 8px; border: 1px solid rgba(255,255,255,0.03);">
                        <p style="font-weight: bold; color: white; line-height:1.5;">คำถามที่ <?php echo $idx + 1; ?>: <?php echo htmlspecialchars($q); ?></p>
                        <div style="background: #1f2937; padding: 15px; border-radius: 6px; color: rgba(255,255,255,0.9); margin-top: 12px; border-left: 4px solid var(--primary); line-height: 1.6;">
                            <?php echo nl2br(htmlspecialchars(isset($answers[$idx]) ? $answers[$idx] : 'ไม่ได้กรอกคำตอบ')); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Right: Grading Panel -->
        <div style="background: var(--card-bg, #111827); border:1px solid rgba(255,255,255,0.05); padding: 30px; border-radius: 12px;">
            <h3 style="color:white; margin-bottom: 20px;">ให้คะแนนและข้อเสนอแนะ</h3>
            <form method="POST">
                <input type="hidden" name="action" value="grade_submission">
                <input type="hidden" name="submission_id" value="<?php echo $active_sub['id']; ?>">
                
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold; color:white;">คะแนน (เต็ม <?php echo $is_auto_graded ? 20 : 10; ?>)</label>
                    <input type="number" name="score" class="form-control" style="background:#1f2937; color:white; border:1px solid rgba(255,255,255,0.1); width:100%;" min="0" max="<?php echo $is_auto_graded ? 20 : 10; ?>" value="<?php echo $active_sub['score'] !== null ? (int)$active_sub['score'] : ''; ?>" required>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:bold; color:white;">คำแนะนำ / ความคิดเห็นเพิ่มเติม</label>
                    <textarea name="feedback" rows="6" class="form-control" style="background:#1f2937; color:white; border:1px solid rgba(255,255,255,0.1); width:100%; padding:10px; font-family:inherit; line-height:1.5;" required placeholder="เขียนชื่นชมหรือจุดที่ผู้เรียนควรพัฒนาเพิ่มเติม..."><?php echo htmlspecialchars(isset($active_sub['feedback']) ? $active_sub['feedback'] : ''); ?></textarea>
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-weight:bold;"><i class="fas fa-check"></i> บันทึกการตรวจ</button>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- Submissions Table List -->
    <div class="data-table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>นักศึกษา</th>
                    <th>สาขาวิชา</th>
                    <th>บทเรียน</th>
                    <th>วันที่ส่ง</th>
                    <th>สถานะตรวจ</th>
                    <th>คะแนน</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($submissions)): ?>
                    <tr><td colspan="7" style="text-align:center;">ยังไม่มีนักศึกษาส่งแบบทดสอบ</td></tr>
                <?php else: ?>
                    <?php foreach ($submissions as $sub): ?>
                    <tr>
                        <td>
                            <div style="font-weight: bold; color:white;"><?php echo h($sub['student_name']); ?></div>
                            <span style="font-size: 0.8rem; color:var(--text-muted);"><?php echo h($sub['student_id']); ?></span>
                        </td>
                        <td><span class="badge <?php echo h($sub['major']); ?>">><?php echo h(isset($major_names[$sub['major']]) ? $major_names[$sub['major']] : $sub['major']); ?></span></td>
                        <td>บทที่ <?php echo (int)$sub['chapter_num']; ?></td>
                        <td><?php echo h(date('d/m/Y H:i', strtotime($sub['submitted_at']))); ?></td>
                        <td>
                            <?php if ($sub['score'] !== null): ?>
                                <span style="color: #4CAF50; font-weight:bold;"><i class="fas fa-check-circle"></i> ตรวจแล้ว</span>
                            <?php else: ?>
                                <span style="color: #ff9800; font-weight:bold;"><i class="fas fa-clock"></i> รอตรวจ</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                                $sub_answers = json_decode($sub['answers'], true) ?: [];
                                $sub_is_auto = isset($sub_answers['mcq']) || isset($sub_answers['matching']);
                                $max_score = $sub_is_auto ? 20 : 10;
                                echo $sub['score'] !== null ? '<span style="font-size:1.1rem; font-weight:bold; color:var(--primary);">' . (int)$sub['score'] . '</span>/' . $max_score : '-'; 
                            ?>
                        </td>
                        <td>
                            <a href="?tab=quizzes&grade_id=<?php echo $sub['id']; ?>" class="btn-primary" style="padding: 6px 12px; font-size:0.8rem; text-decoration:none; display:inline-flex; align-items:center; gap:5px;">
                                <i class="fas fa-edit"></i> ตรวจให้คะแนน
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
