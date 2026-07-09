<?php
/**
 * View Partial: admin/students
 * Student management with Add, Edit (modal), Delete, Search, Progress
 */
$students    = $controller->students;
$major_names = $controller->major_names;
$prog_map    = get_all_students_progress();
?>

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">ฐานข้อมูลนักศึกษา</div>
        <div class="page-subtitle">จัดการข้อมูลนักศึกษา <?php echo count($students); ?> คน</div>
    </div>
    <div class="page-header-actions">
        <button class="btn-primary" style="width:auto; padding:10px 20px;" onclick="document.getElementById('addStudentForm').scrollIntoView({behavior:'smooth'});">
            <i class="fas fa-plus"></i> เพิ่มนักศึกษา
        </button>
    </div>
</div>

<!-- Add Student Form -->
<div id="addStudentForm" class="card" style="margin-bottom:22px;">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-user-plus"></i> เพิ่มข้อมูลนักศึกษาใหม่</div>
    </div>
    <form method="POST">
        <input type="hidden" name="action" value="add_student">
        <div style="display:flex; gap:14px; flex-wrap:wrap; align-items:flex-end;">
            <div style="flex:1; min-width:130px;">
                <div class="field-group">
                    <label>รหัสนักศึกษา *</label>
                    <input type="text" name="student_id" class="form-control" required placeholder="เช่น 6411010001" style="margin-bottom:0;">
                </div>
            </div>
            <div style="flex:2; min-width:160px;">
                <div class="field-group">
                    <label>ชื่อ-นามสกุล *</label>
                    <input type="text" name="student_name" class="form-control" required placeholder="ชื่อเต็มภาษาไทย" style="margin-bottom:0;">
                </div>
            </div>
            <div style="flex:1.5; min-width:130px;">
                <div class="field-group">
                    <label>อีเมล</label>
                    <input type="email" name="student_email" class="form-control" placeholder="example@rbru.ac.th" style="margin-bottom:0;">
                </div>
            </div>
            <div style="flex:1; min-width:140px;">
                <div class="field-group">
                    <label>สาขาวิชา *</label>
                    <select name="major" class="form-control" style="margin-bottom:0;" required>
                        <option value="microbiology">จุลชีววิทยา</option>
                        <option value="environment">วิทยาศาสตร์สิ่งแวดล้อม</option>
                        <option value="homeeco">คหกรรมศาสตร์</option>
                        <option value="other">อื่นๆ</option>
                    </select>
                </div>
            </div>
            <div style="padding-bottom:0; flex-shrink:0;">
                <button type="submit" class="btn-primary" style="width:auto; height:44px; padding:0 22px;">
                    <i class="fas fa-plus"></i> เพิ่ม
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Students Table -->
<div class="data-table-wrapper">
    <div class="table-toolbar">
        <div style="font-size:0.9rem; font-weight:600; color:white;">
            รายชื่อนักศึกษา
            <span style="font-size:0.8rem; color:var(--text-muted); font-weight:400; margin-left:8px;">(<?php echo count($students); ?> คน)</span>
        </div>
        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <input type="text" id="searchStudents" class="search-input" placeholder="ค้นหาชื่อหรือรหัส..." oninput="filterStudents(this.value)">
            <select id="filterMajor" class="form-control" style="margin-bottom:0; width:auto; padding:8px 12px; font-size:0.88rem;" onchange="filterStudents(document.getElementById('searchStudents').value)">
                <option value="">ทุกสาขา</option>
                <?php foreach ($major_names as $key => $name): ?>
                <option value="<?php echo h($key); ?>"><?php echo h($name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <table class="data-table" id="studentsTable">
        <thead>
            <tr>
                <th>#</th>
                <th>รหัสนักศึกษา</th>
                <th>ชื่อ-นามสกุล</th>
                <th>สาขาวิชา</th>
                <th>ความก้าวหน้า</th>
                <th>วันที่บันทึก</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody id="studentsBody">
            <?php if (empty($students)): ?>
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <i class="fas fa-user-graduate"></i>
                        <h3>ยังไม่มีข้อมูลนักศึกษา</h3>
                        <p>เพิ่มนักศึกษาด้วยฟอร์มด้านบน</p>
                    </div>
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($students as $idx => $s):
                $completed = isset($prog_map[$s['id']]) ? $prog_map[$s['id']] : 0;
                $pct = round(($completed / 12) * 100);
                $major_key = isset($s['major']) ? $s['major'] : 'other';
            ?>
            <tr data-name="<?php echo strtolower(h($s['name'])); ?>"
                data-id="<?php echo strtolower(h($s['id'])); ?>"
                data-major="<?php echo h($major_key); ?>">
                <td style="color:var(--text-muted); font-size:0.8rem;"><?php echo $idx+1; ?></td>
                <td>
                    <code style="background:rgba(255,107,0,0.1); color:var(--primary); padding:3px 8px; border-radius:5px; font-size:0.85rem;">
                        <?php echo h($s['id']); ?>
                    </code>
                </td>
                <td>
                    <div style="font-weight:600; color:white;"><?php echo h($s['name']); ?></div>
                    <?php if (!empty($s['email'])): ?>
                    <div style="font-size:0.76rem; color:var(--text-muted); margin-top:2px;"><?php echo h($s['email']); ?></div>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge <?php echo h($major_key); ?>">
                        <?php echo h(isset($major_names[$major_key]) ? $major_names[$major_key] : 'อื่นๆ'); ?>
                    </span>
                </td>
                <td>
                    <div class="progress-inline">
                        <div class="progress-wrap" style="width:80px;">
                            <div class="progress-bar" style="width:<?php echo $pct; ?>%;"></div>
                        </div>
                        <span class="progress-label"><?php echo $completed; ?>/12</span>
                        <span style="font-size:0.75rem; color:<?php echo $pct>=100?'var(--success)':($pct>=50?'var(--warning)':'var(--text-muted)'); ?>;">
                            (<?php echo $pct; ?>%)
                        </span>
                    </div>
                </td>
                <td style="font-size:0.82rem; color:var(--text-muted);">
                    <?php echo isset($s['created_at']) ? h(date('d/m/Y', strtotime($s['created_at']))) : '-'; ?>
                </td>
                <td>
                    <div class="table-actions">
                        <!-- Edit Button -->
                        <button class="btn-success" onclick="openEdit(
                            '<?php echo h($s['id']); ?>',
                            '<?php echo addslashes(h($s['name'])); ?>',
                            '<?php echo h($major_key); ?>',
                            '<?php echo isset($s['email']) ? h($s['email']) : ''; ?>'
                        )" title="แก้ไข">
                            <i class="fas fa-edit"></i> แก้ไข
                        </button>
                        <!-- Delete Button -->
                        <form method="POST" style="display:inline;" onsubmit="return confirm('ยืนยันการลบข้อมูลของ <?php echo addslashes(h($s['name'])); ?>?');">
                            <input type="hidden" name="action"     value="delete_student">
                            <input type="hidden" name="student_id" value="<?php echo h($s['id']); ?>">
                            <button type="submit" class="btn-danger" title="ลบ">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ── Edit Student Modal ──────────────────────────────────── -->
<div class="modal-overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title"><i class="fas fa-user-edit" style="color:var(--success); margin-right:8px;"></i> แก้ไขข้อมูลนักศึกษา</span>
            <button class="modal-close" onclick="closeModal('editModal')">✕</button>
        </div>
        <form method="POST">
            <div class="modal-body">
                <input type="hidden" name="action"     value="edit_student">
                <input type="hidden" name="student_id" id="edit_id">

                <div class="field-group">
                    <label>รหัสนักศึกษา</label>
                    <input type="text" id="edit_id_display" class="form-control" disabled
                           style="background:rgba(0,0,0,0.4); color:var(--text-muted); cursor:not-allowed;">
                </div>
                <div class="field-group">
                    <label>ชื่อ-นามสกุล *</label>
                    <input type="text" name="student_name" id="edit_name" class="form-control" required>
                </div>
                <div class="field-group">
                    <label>อีเมล</label>
                    <input type="email" name="student_email" id="edit_email" class="form-control" placeholder="example@rbru.ac.th">
                </div>
                <div class="field-group" style="margin-bottom:0;">
                    <label>สาขาวิชา *</label>
                    <select name="major" id="edit_major" class="form-control" style="margin-bottom:0;" required>
                        <option value="microbiology">จุลชีววิทยา</option>
                        <option value="environment">วิทยาศาสตร์สิ่งแวดล้อม</option>
                        <option value="homeeco">คหกรรมศาสตร์</option>
                        <option value="other">อื่นๆ</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal('editModal')">ยกเลิก</button>
                <button type="submit" class="btn-primary" style="width:auto; padding:10px 24px;">
                    <i class="fas fa-save"></i> บันทึกการแก้ไข
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEdit(id, name, major, email) {
    document.getElementById('edit_id').value          = id;
    document.getElementById('edit_id_display').value  = id;
    document.getElementById('edit_name').value         = name;
    document.getElementById('edit_email').value        = email;
    document.getElementById('edit_major').value        = major;
    document.getElementById('editModal').classList.add('open');
}
function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}
// Close on overlay click
document.getElementById('editModal').addEventListener('click', function(e){
    if (e.target === this) closeModal('editModal');
});

// Search + Filter
function filterStudents(query) {
    const major = document.getElementById('filterMajor').value.toLowerCase();
    const q = query.toLowerCase();
    document.querySelectorAll('#studentsBody tr').forEach(function(row){
        const name  = (row.dataset.name  || '');
        const sid   = (row.dataset.id    || '');
        const rmaj  = (row.dataset.major || '');
        const matchQ = !q || name.includes(q) || sid.includes(q);
        const matchM = !major || rmaj === major;
        row.style.display = (matchQ && matchM) ? '' : 'none';
    });
}
</script>
