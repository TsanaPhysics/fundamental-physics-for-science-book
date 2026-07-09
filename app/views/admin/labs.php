<?php
/**
 * View Partial: admin/labs
 * Student learning progress per chapter — view, reset, export
 */
$students    = $controller->students;
$major_names = $controller->major_names;
$prog_map    = get_all_students_progress();

// Per-student per-chapter data
$student_ch = [];
try {
    $db = get_db_connection();
    $stmt = $db->query("SELECT student_id, chapter_num FROM fphy_student_progress ORDER BY student_id, chapter_num");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    foreach ($rows as $r) {
        $student_ch[$r['student_id']][] = (int)$r['chapter_num'];
    }
} catch (Exception $e) {}

$chapter_names = ['การวัด','เวกเตอร์','จลนศาสตร์','พลศาสตร์','งาน/พลังงาน','การหมุน','ของไหล','ความร้อน','อุณหพลศาสตร์','คลื่น/เสียง','แสง','รังสี'];

// Summary stats
$total_s = count($students);
$fully_complete = 0;
foreach ($prog_map as $sid => $cnt) { if ($cnt >= 12) $fully_complete++; }
?>

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">ความก้าวหน้า (Labs)</div>
        <div class="page-subtitle">ติดตามและจัดการความก้าวหน้าการเรียนรายบทของนักศึกษา</div>
    </div>
    <div class="page-header-actions">
        <a href="?tab=labs&export=csv" class="btn-secondary" style="text-decoration:none;">
            <i class="fas fa-file-csv"></i> Export CSV
        </a>
    </div>
</div>

<?php
// Handle CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv'):
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=fphy_progress_' . date('Ymd') . '.csv');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
    $header = ['รหัสนักศึกษา','ชื่อ-นามสกุล','สาขา','บทที่สำเร็จ','% ความก้าวหน้า'];
    for ($i = 1; $i <= 12; $i++) $header[] = 'บท'.$i;
    fputcsv($out, $header);
    foreach ($students as $s) {
        $done = isset($prog_map[$s['id']]) ? $prog_map[$s['id']] : 0;
        $pct  = round($done / 12 * 100);
        $row  = [$s['id'], $s['name'], isset($major_names[$s['major']])?$major_names[$s['major']]:$s['major'], $done, $pct.'%'];
        $chs  = isset($student_ch[$s['id']]) ? $student_ch[$s['id']] : [];
        for ($i = 1; $i <= 12; $i++) $row[] = in_array($i, $chs) ? '✓' : '';
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
endif;
?>

<!-- Summary Cards -->
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(255,107,0,0.12); color:var(--primary);">
            <i class="fas fa-users"></i>
        </div>
        <h3>นักศึกษาทั้งหมด</h3>
        <div class="value" style="color:var(--primary);"><?php echo $total_s; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(34,197,94,0.12); color:var(--success);">
            <i class="fas fa-check-double"></i>
        </div>
        <h3>เรียนครบทุกบท</h3>
        <div class="value" style="color:var(--success);"><?php echo $fully_complete; ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(99,102,241,0.12); color:var(--accent);">
            <i class="fas fa-book-open"></i>
        </div>
        <h3>บทที่เรียนทั้งหมด</h3>
        <div class="value" style="color:var(--accent);"><?php echo array_sum($prog_map); ?></div>
    </div>
</div>

<?php if (empty($students)): ?>
<div class="card">
    <div class="empty-state">
        <i class="fas fa-flask"></i>
        <h3>ยังไม่มีข้อมูลนักศึกษา</h3>
        <p>เพิ่มนักศึกษาในเมนู <a href="?tab=students" style="color:var(--primary);">ฐานข้อมูลนักศึกษา</a> ก่อน</p>
    </div>
</div>
<?php else: ?>

<!-- Progress Grid Table -->
<div class="data-table-wrapper">
    <div class="table-toolbar">
        <div class="card-title"><i class="fas fa-table"></i> ความก้าวหน้ารายบทของนักศึกษา</div>
        <input type="text" class="search-input" placeholder="ค้นหานักศึกษา..."
               oninput="filterLabs(this.value)">
    </div>
    <div style="overflow-x:auto;">
        <table class="data-table" style="min-width:900px;">
            <thead>
                <tr>
                    <th style="position:sticky; left:0; background:#0d1117; z-index:2;">นักศึกษา</th>
                    <th>สาขา</th>
                    <th>ความก้าวหน้า</th>
                    <?php for ($i=1; $i<=12; $i++): ?>
                    <th style="text-align:center; font-size:0.72rem; padding:10px 8px;" title="<?php echo $chapter_names[$i-1]; ?>">
                        บท<?php echo $i; ?>
                    </th>
                    <?php endfor; ?>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody id="labsBody">
                <?php foreach ($students as $s):
                    $sid   = $s['id'];
                    $done  = isset($prog_map[$sid]) ? $prog_map[$sid] : 0;
                    $pct   = round($done / 12 * 100);
                    $chs   = isset($student_ch[$sid]) ? $student_ch[$sid] : [];
                    $major_key = isset($s['major']) ? $s['major'] : 'other';
                ?>
                <tr data-search="<?php echo strtolower(h($s['name']).' '.h($sid)); ?>">
                    <td style="position:sticky; left:0; background:var(--bg-dark); z-index:1;">
                        <div style="font-weight:600; color:white; font-size:0.88rem;"><?php echo h($s['name']); ?></div>
                        <div style="font-size:0.74rem; color:var(--text-muted);"><?php echo h($sid); ?></div>
                    </td>
                    <td><span class="badge <?php echo h($major_key); ?>"><?php echo h(isset($major_names[$major_key])?$major_names[$major_key]:'อื่นๆ'); ?></span></td>
                    <td>
                        <div class="progress-inline">
                            <div class="progress-wrap" style="width:70px;">
                                <div class="progress-bar <?php echo $pct>=100?'success':''; ?>" style="width:<?php echo $pct; ?>%;"></div>
                            </div>
                            <span class="progress-label"><?php echo $done; ?>/12</span>
                        </div>
                    </td>
                    <?php for ($i=1; $i<=12; $i++): ?>
                    <td style="text-align:center; padding:10px 6px;">
                        <?php if (in_array($i, $chs)): ?>
                            <span style="color:var(--success); font-size:0.9rem;" title="บทที่ <?php echo $i; ?> สำเร็จ">✓</span>
                        <?php else: ?>
                            <span style="color:rgba(255,255,255,0.1); font-size:0.8rem;">·</span>
                        <?php endif; ?>
                    </td>
                    <?php endfor; ?>
                    <td>
                        <?php if ($done > 0): ?>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('รีเซ็ตความก้าวหน้าของ <?php echo addslashes(h($s['name'])); ?> ทั้งหมด?\nข้อมูลจะหายและไม่สามารถกู้คืนได้');">
                            <input type="hidden" name="action"     value="reset_progress">
                            <input type="hidden" name="student_id" value="<?php echo h($sid); ?>">
                            <button type="submit" class="btn-warning" title="รีเซ็ตความก้าวหน้า">
                                <i class="fas fa-redo-alt"></i> รีเซ็ต
                            </button>
                        </form>
                        <?php else: ?>
                        <span style="font-size:0.78rem; color:var(--text-muted);">ยังไม่เริ่ม</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Chapter Name Legend -->
<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-info-circle"></i> ชื่อบทเรียน 12 บท</div>
    </div>
    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px,1fr)); gap:8px;">
        <?php foreach ($chapter_names as $i => $name): ?>
        <div style="display:flex; align-items:center; gap:8px; font-size:0.83rem; color:var(--text-secondary);">
            <span style="color:var(--primary); font-weight:700; width:30px; flex-shrink:0;">บท<?php echo $i+1; ?></span>
            <?php echo h($name); ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
function filterLabs(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#labsBody tr').forEach(function(row){
        const s = row.dataset.search || '';
        row.style.display = !q || s.includes(q) ? '' : 'none';
    });
}
</script>
