<?php
/**
 * View Partial: portal/assignments
 * Variables: $controller, $student_name, $student_id, $major, $lang
 */

$lang = isset($lang) ? $lang : get_current_lang();
$student_id = $controller->student_id;

$labels = [
    'th' => [
        'back' => 'กลับสู่แดชบอร์ดนักศึกษา',
        'title' => 'ระบบส่งงานและรายงาน',
        'subtitle' => 'พื้นที่สำหรับอัปโหลดรายงานผลการทดลอง ใบงาน และโครงงาน (ไฟล์ PDF เท่านั้น)',
        'upload_title' => 'อัปโหลดส่งงาน',
        'select_topic' => 'เลือกหัวข้อหรือรายงานที่ต้องการส่ง:',
        'choose_file' => 'เลือกไฟล์รายงาน PDF (ขนาดไม่เกิน 15MB):',
        'btn_submit' => 'ส่งงาน / รายงาน',
        'history_title' => 'รายการส่งงานและรายงาน',
        'col_topic' => 'หัวข้อส่งงาน / รายละเอียด',
        'col_status' => 'สถานะ',
        'col_date' => 'ส่งเมื่อ',
        'col_score' => 'คะแนนที่ได้',
        'col_feedback' => 'ข้อเสนอแนะจากอาจารย์',
        'status_pending' => 'ยังไม่ได้ส่ง',
        'status_submitted' => 'ส่งแล้ว',
        'btn_view_file' => 'เปิดดูไฟล์ PDF ที่ส่ง',
        'pending_grade' => 'รอตรวจ',
        'success_upload' => 'อัปโหลดและส่งรายงาน PDF สำเร็จเรียบร้อยแล้ว!',
        'no_topics' => 'ไม่มีหัวข้อส่งงานในระบบในขณะนี้',
        'deadline' => 'กำหนดส่ง:',
        'no_deadline' => 'ไม่มีกำหนดส่ง',
    ],
    'en' => [
        'back' => 'Back to Student Dashboard',
        'title' => 'Assignment & Report Submission',
        'subtitle' => 'Upload lab reports, worksheets, and project progress (PDF format only)',
        'upload_title' => 'Upload Submission',
        'select_topic' => 'Select assignment topic:',
        'choose_file' => 'Select PDF file to upload (Max 15MB):',
        'btn_submit' => 'Submit Assignment',
        'history_title' => 'Submission & Feedback History',
        'col_topic' => 'Topic / Description',
        'col_status' => 'Status',
        'col_date' => 'Submitted At',
        'col_score' => 'Score',
        'col_feedback' => 'Instructor Feedback',
        'status_pending' => 'Not Submitted',
        'status_submitted' => 'Submitted',
        'btn_view_file' => 'Open Submitted PDF',
        'pending_grade' => 'Pending Review',
        'success_upload' => 'PDF report uploaded and submitted successfully!',
        'no_topics' => 'No assignment topics available at this time',
        'deadline' => 'Deadline:',
        'no_deadline' => 'No deadline',
    ]
];
$s_lang = isset($labels[$lang]) ? $labels[$lang] : $labels['th'];

// Load topics with student submissions
$topics = get_assignment_topics_with_student_submission($student_id);
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<style>
    .assignments-container {
        display: grid;
        grid-template-columns: 1fr;
        gap: 30px;
        margin-top: 20px;
    }
    @media (min-width: 992px) {
        .assignments-container {
            grid-template-columns: 1fr 2fr;
        }
    }
    .assignment-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 16px;
        padding: 25px;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    .assignment-card h2 {
        font-size: 1.3rem;
        margin-bottom: 20px;
        color: #fff;
        font-family: 'Prompt', sans-serif;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        padding-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .upload-dropzone {
        border: 2px dashed rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        background: rgba(0, 0, 0, 0.2);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .upload-dropzone:hover {
        border-color: var(--primary);
        background: rgba(255, 107, 0, 0.02);
    }
    .upload-dropzone i {
        font-size: 2.5rem;
        color: rgba(255, 255, 255, 0.4);
        margin-bottom: 15px;
    }
    .upload-dropzone input[type="file"] {
        display: none;
    }
    .file-selected-info {
        margin-top: 10px;
        font-size: 0.9rem;
        color: var(--primary);
        font-weight: 500;
        word-break: break-all;
    }
    .btn-submit-assignment {
        width: 100%;
        padding: 13px;
        background: var(--primary);
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 1.05rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: 'Prompt', sans-serif;
        margin-top: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-submit-assignment:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px var(--primary-glow);
    }
    .assignment-list-item {
        background: rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        transition: all 0.2s ease;
    }
    .assignment-list-item:hover {
        border-color: rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.01);
    }
    .item-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }
    .item-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #fff;
        font-family: 'Prompt', sans-serif;
    }
    .item-desc {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 12px;
    }
    .item-meta {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.45);
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .badge-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
    }
    .badge-status.pending {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    .badge-status.submitted {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .btn-view-pdf {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        margin-top: 10px;
        transition: all 0.2s ease;
    }
    .btn-view-pdf:hover {
        color: #fff;
    }
    .grade-box {
        margin-top: 15px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 8px;
        padding: 12px 15px;
        border-left: 3px solid var(--primary);
    }
    .grade-header {
        font-weight: 600;
        font-size: 0.9rem;
        color: #fff;
        margin-bottom: 5px;
        display: flex;
        justify-content: space-between;
    }
    .grade-feedback {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.8);
    }
</style>

<!-- Language Switcher Bar -->
<div class="lang-switcher-bar" style="margin-bottom: 20px;">
    <span class="lang-label"><i class="fas fa-globe"></i> <?php echo htmlspecialchars($lang === 'th' ? 'ภาษา' : 'Language'); ?></span>
    <div class="lang-pills">
        <a href="?page=assignments&lang=th" class="lang-pill <?php echo $lang==='th' ? 'active' : ''; ?>">🇹🇭 ไทย</a>
        <a href="?page=assignments&lang=en" class="lang-pill <?php echo $lang==='en' ? 'active' : ''; ?>">🇬🇧 EN</a>
    </div>
</div>

<div class="dashboard-header" style="margin-bottom: 30px;">
    <a href="?page=dashboard&lang=<?php echo $lang; ?>" class="btn-back" style="margin-bottom: 15px; display: inline-flex; align-items: center; gap: 8px; color: white; text-decoration: none;">
        <i class="fas fa-arrow-left"></i> <?php echo htmlspecialchars($s_lang['back']); ?>
    </a>
    <h1><i class="fas fa-file-upload"></i> <?php echo htmlspecialchars($s_lang['title']); ?></h1>
    <p><?php echo htmlspecialchars($s_lang['subtitle']); ?></p>
</div>

<?php if ($msg === 'submitted'): ?>
    <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid #10b981; color: #10b981; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($s_lang['success_upload']); ?>
    </div>
<?php endif; ?>

<?php if (!empty($controller->error_msg)): ?>
    <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #ef4444; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($controller->error_msg); ?>
    </div>
<?php endif; ?>

<?php if (empty($topics)): ?>
    <div style="text-align: center; padding: 80px 20px; background: rgba(255, 255, 255, 0.02); border-radius: 16px; border: 1px solid rgba(255,255,255,0.06); color: rgba(255,255,255,0.5);">
        <i class="fas fa-folder-open" style="font-size: 3.5rem; margin-bottom: 15px; color: rgba(255,255,255,0.25);"></i>
        <h3><?php echo htmlspecialchars($s_lang['no_topics']); ?></h3>
    </div>
<?php else: ?>
    <div class="assignments-container">
        
        <!-- Left Side: Upload Form -->
        <div class="assignment-card">
            <h2><i class="fas fa-cloud-upload-alt"></i> <?php echo htmlspecialchars($s_lang['upload_title']); ?></h2>
            <form method="POST" action="portal.php?page=assignments&lang=<?php echo $lang; ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" value="submit_assignment">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="topic_id"><i class="fas fa-tasks"></i> <?php echo htmlspecialchars($s_lang['select_topic']); ?></label>
                    <select name="topic_id" id="topic_id" class="form-control" style="background: rgba(0,0,0,0.3); color: white; border: 1px solid rgba(255,255,255,0.15);" required>
                        <option value=""><?php echo $lang === 'th' ? '-- กรุณาเลือกหัวข้อ --' : '-- Please select topic --'; ?></option>
                        <?php foreach ($topics as $t): ?>
                            <option value="<?php echo $t['id']; ?>">
                                <?php echo htmlspecialchars($t['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 25px;">
                    <label><i class="fas fa-file-pdf"></i> <?php echo htmlspecialchars($s_lang['choose_file']); ?></label>
                    <div class="upload-dropzone" onclick="document.getElementById('assignment_file').click()">
                        <i class="fas fa-file-pdf"></i>
                        <div style="font-weight: 500; margin-bottom: 5px; color: #fff;">
                            <?php echo $lang === 'th' ? 'คลิกเพื่อเลือกไฟล์ PDF' : 'Click to select PDF file'; ?>
                        </div>
                        <div style="font-size: 0.8rem; color: rgba(255,255,255,0.4);">
                            <?php echo $lang === 'th' ? 'รองรับเฉพาะรูปแบบไฟล์ .pdf เท่านั้น' : 'Only .pdf format is supported'; ?>
                        </div>
                        <input type="file" name="assignment_file" id="assignment_file" accept=".pdf" required onchange="handleFileSelected(this)">
                        <div id="file-info" class="file-selected-info" style="display: none;"></div>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit-assignment">
                    <i class="fas fa-paper-plane"></i> <?php echo htmlspecialchars($s_lang['btn_submit']); ?>
                </button>
            </form>
        </div>
        
        <!-- Right Side: Submission History -->
        <div class="assignment-card">
            <h2><i class="fas fa-history"></i> <?php echo htmlspecialchars($s_lang['history_title']); ?></h2>
            <div style="max-height: 600px; overflow-y: auto; padding-right: 5px;">
                <?php foreach ($topics as $t): ?>
                    <div class="assignment-list-item">
                        <div class="item-header">
                            <span class="item-title"><?php echo htmlspecialchars($t['title']); ?></span>
                            <?php if ($t['submission_id']): ?>
                                <span class="badge-status submitted">
                                    <i class="fas fa-check"></i> <?php echo htmlspecialchars($s_lang['status_submitted']); ?>
                                </span>
                            <?php else: ?>
                                <span class="badge-status pending">
                                    <i class="fas fa-clock"></i> <?php echo htmlspecialchars($s_lang['status_pending']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (!empty($t['description'])): ?>
                            <div class="item-desc"><?php echo nl2br(htmlspecialchars($t['description'])); ?></div>
                        <?php endif; ?>
                        
                        <div class="item-meta">
                            <span>
                                <i class="fas fa-calendar-alt"></i> 
                                <?php echo htmlspecialchars($s_lang['deadline']); ?> 
                                <?php 
                                    if ($t['due_date']) {
                                        echo date('d/m/Y H:i', strtotime($t['due_date']));
                                    } else {
                                        echo htmlspecialchars($s_lang['no_deadline']);
                                    }
                                ?>
                            </span>
                            <?php if ($t['submission_id']): ?>
                                <span>
                                    <i class="fas fa-clock"></i> 
                                    <?php echo htmlspecialchars($s_lang['col_date']); ?>: 
                                    <?php echo date('d/m/Y H:i', strtotime($t['submitted_at'])); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($t['submission_id']): ?>
                            <a href="<?php echo htmlspecialchars($t['file_path']); ?>" target="_blank" class="btn-view-pdf">
                                <i class="fas fa-external-link-alt"></i> <?php echo htmlspecialchars($s_lang['btn_view_file']); ?>
                            </a>
                            
                            <!-- Grade Section -->
                            <div class="grade-box" style="border-left-color: <?php echo $t['score'] !== null ? '#10b981' : '#f59e0b'; ?>;">
                                <div class="grade-header">
                                    <span><i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($s_lang['col_score']); ?></span>
                                    <span>
                                        <strong>
                                            <?php 
                                                if ($t['score'] !== null) {
                                                    echo htmlspecialchars($t['score']) . ' ' . ($lang === 'th' ? 'คะแนน' : 'points');
                                                } else {
                                                    echo htmlspecialchars($s_lang['pending_grade']);
                                                }
                                            ?>
                                        </strong>
                                    </span>
                                </div>
                                <?php if (!empty($t['feedback'])): ?>
                                    <div class="grade-feedback">
                                        <i class="fas fa-comment-dots"></i> <strong><?php echo htmlspecialchars($s_lang['col_feedback']); ?>:</strong> <?php echo htmlspecialchars($t['feedback']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
    </div>
<?php endif; ?>

<script>
function handleFileSelected(input) {
    const fileInfoDiv = document.getElementById('file-info');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        fileInfoDiv.style.display = 'block';
        fileInfoDiv.innerHTML = '<i class="fas fa-file-pdf"></i> ' + file.name + ' (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB)';
    } else {
        fileInfoDiv.style.display = 'none';
        fileInfoDiv.innerHTML = '';
    }
}
</script>
