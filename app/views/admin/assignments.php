<?php
/**
 * View Partial: admin/assignments
 * Admin Assignments & Reports Management Panel
 */

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$topics = get_assignment_topics();
$submissions = get_all_assignment_submissions();
$major_names = $controller->major_names;
?>
<div class="header-bar">
    <h1>จัดการส่งงานและรายงาน</h1>
</div>

<?php if ($msg === 'topic_added'): ?>
    <div style="background: rgba(76, 175, 80, 0.15); border: 1px solid #4CAF50; color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> เพิ่มหัวข้อการส่งงานเรียบร้อยแล้ว
    </div>
<?php elseif ($msg === 'topic_deleted'): ?>
    <div style="background: rgba(244, 67, 54, 0.15); border: 1px solid #f44336; color: #f44336; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-trash-alt"></i> ลบหัวข้อส่งงานและไฟล์ที่เกี่ยวข้องทั้งหมดเรียบร้อยแล้ว
    </div>
<?php elseif ($msg === 'graded'): ?>
    <div style="background: rgba(76, 175, 80, 0.15); border: 1px solid #4CAF50; color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> บันทึกผลการตรวจรายงานและให้คะแนนเรียบร้อยแล้ว
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr; gap: 30px; margin-bottom: 30px;">
    
    <!-- Add Topic Form -->
    <div style="background: var(--card-bg, #111827); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 12px;">
        <h2 style="color: white; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px; display: flex; align-items: center; gap: 10px; font-family: 'Prompt', sans-serif;">
            <i class="fas fa-plus-circle" style="color: var(--primary);"></i> เพิ่มหัวข้อการส่งงาน / ใบงาน
        </h2>
        
        <form method="POST" class="add-form" style="display: grid; grid-template-columns: 1fr; gap: 15px; background: transparent; padding: 0; border: none; max-width: 100%;">
            <input type="hidden" name="action" value="add_assignment_topic">
            
            <div>
                <label style="color: var(--text-muted); display: block; margin-bottom: 5px;">หัวข้อส่งงาน / กิจกรรม</label>
                <input type="text" name="title" class="form-control" placeholder="เช่น รายงานการทดลองที่ 1: การวัดและเลขนัยสำคัญ หรือ โปรเจกต์ PBL บทที่ 2" required style="width: 100%;">
            </div>
            
            <div>
                <label style="color: var(--text-muted); display: block; margin-bottom: 5px;">คำอธิบาย / เกณฑ์เพิ่มเติม</label>
                <textarea name="description" class="form-control" placeholder="ระบุรายละเอียดเพิ่มเติม หรือคำแนะนำการจัดรูปแบบรายงาน..." style="width: 100%; height: 80px; resize: vertical; font-family: 'Sarabun', sans-serif;"></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <div>
                    <label style="color: var(--text-muted); display: block; margin-bottom: 5px;">กำหนดส่ง (Due Date)</label>
                    <input type="datetime-local" name="due_date" class="form-control" style="width: 100%;">
                </div>
                <div>
                    <button type="submit" class="btn-primary" style="height: 45px; width: 100%; font-family: 'Prompt', sans-serif; display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 0;">
                        <i class="fas fa-save"></i> บันทึกและเปิดให้ส่งงาน
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Active Topics Table -->
    <div style="background: var(--card-bg, #111827); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 12px;">
        <h2 style="color: white; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px; display: flex; align-items: center; gap: 10px; font-family: 'Prompt', sans-serif;">
            <i class="fas fa-list-alt" style="color: var(--primary);"></i> หัวข้อส่งงานที่มีอยู่ในระบบ
        </h2>
        
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 30%;">หัวข้อส่งงาน</th>
                        <th style="width: 40%;">คำอธิบาย</th>
                        <th style="width: 20%;">กำหนดส่ง</th>
                        <th style="width: 10%; text-align: center;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topics)): ?>
                        <tr><td colspan="4" style="text-align: center; color: rgba(255,255,255,0.4); padding: 30px 0;">ยังไม่มีหัวข้อส่งงานเปิดในขณะนี้</td></tr>
                    <?php else: ?>
                        <?php foreach ($topics as $t): ?>
                            <tr>
                                <td><strong style="color: #fff;"><?php echo htmlspecialchars($t['title']); ?></strong></td>
                                <td><span style="font-size: 0.9rem; color: rgba(255,255,255,0.7);"><?php echo nl2br(htmlspecialchars($t['description'])); ?></span></td>
                                <td style="font-size: 0.9rem;">
                                    <?php 
                                        if ($t['due_date']) {
                                            echo date('d/m/Y H:i', strtotime($t['due_date']));
                                        } else {
                                            echo '<span style="color: rgba(255,255,255,0.35);">ไม่มีกำหนดส่ง</span>';
                                        }
                                    ?>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <button type="button" class="btn-primary" style="padding: 6px 12px; background: #3b82f6; border-color: #3b82f6; margin-right: 5px;" onclick="toggleTopicEdit(<?php echo $t['id']; ?>)">
                                        <i class="fas fa-pencil-alt"></i>
                                    </button>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('คำเตือน: การลบหัวข้อส่งงานจะลบไฟล์ที่นักศึกษาส่งและบันทึกคะแนนในหัวข้อนี้ทั้งหมด! ยืนยันการลบ?');">
                                        <input type="hidden" name="action" value="delete_assignment_topic">
                                        <input type="hidden" name="topic_id" value="<?php echo $t['id']; ?>">
                                        <button type="submit" class="btn-danger" style="padding: 6px 12px;"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                            
                            <!-- Expandable inline edit form -->
                            <tr id="topic-edit-row-<?php echo $t['id']; ?>" style="display: none; background: rgba(255, 255, 255, 0.015);">
                                <td colspan="4" style="padding: 0;">
                                    <div style="padding: 20px; border-top: 1px dashed rgba(255,255,255,0.05); border-bottom: 1px dashed rgba(255,255,255,0.05);">
                                        <form method="POST" style="display: grid; grid-template-columns: 1fr; gap: 15px; background: transparent; padding: 0; border: none; max-width: 100%;">
                                            <input type="hidden" name="action" value="edit_assignment_topic">
                                            <input type="hidden" name="topic_id" value="<?php echo $t['id']; ?>">
                                            
                                            <div>
                                                <label style="color: var(--text-muted); display: block; margin-bottom: 5px;">แก้ไขหัวข้องาน</label>
                                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($t['title']); ?>" required style="width: 100%;">
                                            </div>
                                            
                                            <div>
                                                <label style="color: var(--text-muted); display: block; margin-bottom: 5px;">แก้ไขคำอธิบาย</label>
                                                <textarea name="description" class="form-control" style="width: 100%; height: 60px; resize: vertical;"><?php echo htmlspecialchars($t['description']); ?></textarea>
                                            </div>
                                            
                                            <div style="display: flex; gap: 15px; align-items: flex-end;">
                                                <div style="flex: 1;">
                                                    <label style="color: var(--text-muted); display: block; margin-bottom: 5px;">แก้ไขกำหนดส่ง (Due Date)</label>
                                                    <input type="datetime-local" name="due_date" class="form-control" value="<?php echo $t['due_date'] ? date('Y-m-d\TH:i', strtotime($t['due_date'])) : ''; ?>" style="width: 100%;">
                                                </div>
                                                <div>
                                                    <button type="submit" class="btn-primary" style="height: 45px; background: #10b981; border-color: #10b981; font-family: 'Prompt', sans-serif;">
                                                        <i class="fas fa-save"></i> บันทึกการแก้ไข
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Student Submissions Table -->
    <div style="background: var(--card-bg, #111827); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 12px;">
        <h2 style="color: white; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 10px; display: flex; align-items: center; gap: 10px; font-family: 'Prompt', sans-serif;">
            <i class="fas fa-user-graduate" style="color: var(--primary);"></i> รายงานและผลงานที่นักศึกษาส่งมา
        </h2>
        
        <div class="data-table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 25%;">ข้อมูลนักศึกษา / สาขาวิชา</th>
                        <th style="width: 25%;">หัวข้อส่งงาน</th>
                        <th style="width: 15%;">ส่งเมื่อ</th>
                        <th style="width: 15%;">ไฟล์รายงาน</th>
                        <th style="width: 10%;">คะแนน</th>
                        <th style="width: 10%; text-align: center;">ตรวจงาน</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($submissions)): ?>
                        <tr><td colspan="6" style="text-align: center; color: rgba(255,255,255,0.4); padding: 30px 0;">ยังไม่มีนักศึกษาส่งรายงานเข้ามาในขณะนี้</td></tr>
                    <?php else: ?>
                        <?php foreach ($submissions as $sub): ?>
                            <tr>
                                <td>
                                    <div><strong style="color: #fff;"><?php echo htmlspecialchars($sub['student_name']); ?></strong></div>
                                    <div style="font-size: 0.8rem; color: rgba(255,255,255,0.55); margin-top: 3px;">
                                        รหัส: <?php echo htmlspecialchars($sub['student_id']); ?> 
                                        <span class="badge <?php echo htmlspecialchars($sub['major']); ?>" style="margin-left: 5px;">
                                            <?php echo htmlspecialchars(isset($major_names[$sub['major']]) ? $major_names[$sub['major']] : $sub['major']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td><strong><?php echo htmlspecialchars($sub['topic_title']); ?></strong></td>
                                <td style="font-size: 0.9rem;"><?php echo date('d/m/Y H:i', strtotime($sub['submitted_at'])); ?></td>
                                <td>
                                    <a href="<?php echo htmlspecialchars($sub['file_path']); ?>" target="_blank" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; text-decoration: none; border-radius: 8px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s ease;">
                                        <i class="fas fa-file-pdf"></i> เปิดดู PDF
                                    </a>
                                </td>
                                <td>
                                    <?php if ($sub['score'] !== null): ?>
                                        <span style="color: #10b981; font-weight: 700;"><?php echo htmlspecialchars($sub['score']); ?> คะแนน</span>
                                    <?php else: ?>
                                        <span style="color: #f59e0b; font-weight: 700;"><i class="fas fa-hourglass-half"></i> ยังไม่ตรวจ</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-primary" style="padding: 6px 12px; font-size: 0.85rem; background: #3b82f6; border-color: #3b82f6; margin-bottom: 0;" onclick="toggleGradeForm(<?php echo $sub['id']; ?>)">
                                        <i class="fas fa-pencil-alt"></i> ตรวจงาน
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Expandable inline grading form -->
                            <tr id="grade-row-<?php echo $sub['id']; ?>" style="background: rgba(255, 255, 255, 0.015);">
                                <td colspan="6" style="padding: 0;">
                                    <div id="grade-form-<?php echo $sub['id']; ?>" style="display: none; padding: 20px; border-top: 1px dashed rgba(255,255,255,0.05); border-bottom: 1px dashed rgba(255,255,255,0.05);">
                                        <form method="POST" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; background: transparent; border: none; padding: 0;">
                                            <input type="hidden" name="action" value="grade_assignment">
                                            <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                                            
                                            <div style="width: 120px;">
                                                <label style="color: var(--text-muted); display: block; margin-bottom: 5px; font-size: 0.85rem;">ระบุคะแนน</label>
                                                <input type="number" name="score" class="form-control" value="<?php echo $sub['score'] !== null ? $sub['score'] : ''; ?>" min="0" required style="width: 100%;">
                                            </div>
                                            
                                            <div style="flex: 1; min-width: 250px;">
                                                <label style="color: var(--text-muted); display: block; margin-bottom: 5px; font-size: 0.85rem;">คำวิจารณ์ / คำติชมเพิ่มเติม</label>
                                                <input type="text" name="feedback" class="form-control" value="<?php echo htmlspecialchars($sub['feedback']); ?>" placeholder="เช่น รายงานมีรายละเอียดที่ชัดเจนดีมาก หรือ ควรปรับปรุงส่วนแสดงผลการทดลอง" style="width: 100%;">
                                            </div>
                                            
                                            <div>
                                                <button type="submit" class="btn-primary" style="height: 45px; background: #10b981; border-color: #10b981; font-family: 'Prompt', sans-serif; margin-bottom: 0;">
                                                    <i class="fas fa-check-circle"></i> บันทึกผล
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function toggleGradeForm(id) {
    const form = document.getElementById('grade-form-' + id);
    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}

function toggleTopicEdit(id) {
    const row = document.getElementById('topic-edit-row-' + id);
    if (row.style.display === 'none' || row.style.display === '') {
        row.style.display = 'table-row';
    } else {
        row.style.display = 'none';
    }
}
</script>
