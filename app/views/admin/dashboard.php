<?php
/**
 * View Partial: admin/dashboard
 * Premium Dashboard with Stats, Quick Access, Recent Activity, Chapter Progress
 */
$students    = $controller->students;
$major_names = $controller->major_names;

// ── Load data ──────────────────────────────────────────────────
$submissions     = get_quiz_submissions();
$all_assignments = get_all_assignment_submissions();
$prog_map        = get_all_students_progress();

$total_students   = count($students);
$total_quiz_subs  = count($submissions);
$total_assign_subs= count($all_assignments);

$pending_quiz   = 0;
$pending_assign = 0;
foreach ($submissions     as $s) { if ($s['score'] === null) $pending_quiz++;   }
foreach ($all_assignments as $a) { if ($a['score'] === null) $pending_assign++;  }

// Chapter completion count
$ch_counts = array_fill(1, 12, 0);
foreach ($prog_map as $sid => $completed) {
    // need per-chapter: use full table
}
try {
    $db = get_db_connection();
    $stmt = $db->query("SELECT chapter_num, COUNT(*) as cnt FROM fphy_student_progress GROUP BY chapter_num");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    foreach ($rows as $r) { $ch_counts[(int)$r['chapter_num']] = (int)$r['cnt']; }
} catch (Exception $e) {}

// Major distribution
$major_dist = ['microbiology'=>0,'environment'=>0,'homeeco'=>0,'other'=>0];
foreach ($students as $s) {
    $m = isset($s['major']) ? $s['major'] : 'other';
    if (!isset($major_dist[$m])) $major_dist[$m] = 0;
    $major_dist[$m]++;
}

// Average progress
$avg_pct = 0;
if ($total_students > 0) {
    $total_done = array_sum($prog_map);
    $avg_pct = round($total_done / ($total_students * 12) * 100);
}
?>

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">ภาพรวมระบบ</div>
        <div class="page-subtitle">
            <i class="fas fa-clock" style="color:var(--primary);"></i>
            อัพเดทล่าสุด: <?php echo date('d M Y H:i', time()); ?> น.
        </div>
    </div>
    <div class="page-header-actions">
        <a href="?tab=students" class="btn-secondary" style="text-decoration:none;">
            <i class="fas fa-user-plus"></i> เพิ่มนักศึกษา
        </a>
    </div>
</div>

<!-- ── Stat Cards ─────────────────────────────────────────── -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(255,107,0,0.12); color:var(--primary);">
            <i class="fas fa-users"></i>
        </div>
        <h3>นักศึกษาทั้งหมด</h3>
        <div class="value" style="color:var(--primary);"><?php echo $total_students; ?></div>
        <div class="stat-trend"><i class="fas fa-graduation-cap"></i> <?php echo $controller->getUniqueMajorsCount(); ?> สาขาวิชา</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(34,197,94,0.12); color:var(--success);">
            <i class="fas fa-chart-line"></i>
        </div>
        <h3>ความก้าวหน้าเฉลี่ย</h3>
        <div class="value" style="color:var(--success);"><?php echo $avg_pct; ?>%</div>
        <div class="stat-trend">
            <div class="progress-wrap" style="flex:1; margin-top:2px;">
                <div class="progress-bar success" style="width:<?php echo $avg_pct; ?>%;"></div>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(99,102,241,0.12); color:var(--accent);">
            <i class="fas fa-tasks"></i>
        </div>
        <h3>ส่งแบบทดสอบแล้ว</h3>
        <div class="value" style="color:var(--accent);"><?php echo $total_quiz_subs; ?></div>
        <div class="stat-trend" style="color:<?php echo $pending_quiz > 0 ? 'var(--warning)' : 'var(--text-muted)'; ?>;">
            <i class="fas fa-clock"></i>
            รอตรวจ <?php echo $pending_quiz; ?> รายการ
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon" style="background:rgba(245,158,11,0.12); color:var(--warning);">
            <i class="fas fa-file-alt"></i>
        </div>
        <h3>ส่งงาน / รายงาน</h3>
        <div class="value" style="color:var(--warning);"><?php echo $total_assign_subs; ?></div>
        <div class="stat-trend" style="color:<?php echo $pending_assign > 0 ? 'var(--warning)' : 'var(--text-muted)'; ?>;">
            <i class="fas fa-clock"></i>
            รอให้คะแนน <?php echo $pending_assign; ?> รายการ
        </div>
    </div>
</div>

<!-- ── Quick Access ──────────────────────────────────────────── -->
<div style="margin-bottom: 10px; font-size:0.78rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; font-weight:600;">เครื่องมือด่วน</div>
<div class="quick-cards" style="margin-bottom:30px;">
    <a href="?tab=students" class="quick-card" style="text-decoration:none;">
        <div class="qc-icon" style="background:rgba(255,107,0,0.12); color:var(--primary);">
            <i class="fas fa-users"></i>
        </div>
        <div class="qc-label">จัดการนักศึกษา</div>
    </a>
    <a href="?tab=quizzes" class="quick-card" style="text-decoration:none;">
        <div class="qc-icon" style="background:rgba(99,102,241,0.12); color:var(--accent);">
            <i class="fas fa-tasks"></i>
        </div>
        <div class="qc-label">ตรวจแบบทดสอบ</div>
        <?php if ($pending_quiz > 0): ?>
            <span class="badge warning"><?php echo $pending_quiz; ?> รอตรวจ</span>
        <?php endif; ?>
    </a>
    <a href="?tab=assignments" class="quick-card" style="text-decoration:none;">
        <div class="qc-icon" style="background:rgba(245,158,11,0.12); color:var(--warning);">
            <i class="fas fa-file-upload"></i>
        </div>
        <div class="qc-label">ให้คะแนนงาน</div>
        <?php if ($pending_assign > 0): ?>
            <span class="badge warning"><?php echo $pending_assign; ?> รอให้คะแนน</span>
        <?php endif; ?>
    </a>
    <a href="?tab=labs" class="quick-card" style="text-decoration:none;">
        <div class="qc-icon" style="background:rgba(34,197,94,0.12); color:var(--success);">
            <i class="fas fa-flask"></i>
        </div>
        <div class="qc-label">ความก้าวหน้า</div>
    </a>
    <a href="?tab=settings" class="quick-card" style="text-decoration:none;">
        <div class="qc-icon" style="background:rgba(100,116,139,0.12); color:var(--text-secondary);">
            <i class="fas fa-cog"></i>
        </div>
        <div class="qc-label">ตั้งค่าระบบ</div>
    </a>
</div>

<!-- ── Main Grid ─────────────────────────────────────────────── -->
<div class="grid-2" style="gap:22px; margin-bottom:22px;">

    <!-- Chapter Progress -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-chart-bar"></i> ภาพรวมคะแนนสอบรายบท</div>
            <span style="font-size:0.78rem; color:var(--text-muted);">คะแนนเฉลี่ยการทำแบบทดสอบ (ร้อยละ)</span>
        </div>
        <div class="chapter-chart" style="padding: 15px;">
            <?php
            // Fetch average score per chapter
            $ch_averages = array_fill(1, 12, 0);
            try {
                $db = get_db_connection();
                $stmt = $db->query("
                    SELECT chapter_num, AVG((score / 10) * 100) as avg_score 
                    FROM fphy_quiz_submissions 
                    WHERE score IS NOT NULL 
                    GROUP BY chapter_num
                ");
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
                foreach ($rows as $r) { 
                    $ch_averages[(int)$r['chapter_num']] = round((float)$r['avg_score'], 1); 
                }
            } catch (Exception $e) {}
            ?>
            <canvas id="chapterChart" height="250"></canvas>
            <script>
            document.addEventListener("DOMContentLoaded", function() {
                var ctx = document.getElementById('chapterChart').getContext('2d');
                var dataAverages = <?php echo json_encode(array_values($ch_averages)); ?>;
                var labels = ['บท 1', 'บท 2', 'บท 3', 'บท 4', 'บท 5', 'บท 6', 'บท 7', 'บท 8', 'บท 9', 'บท 10', 'บท 11', 'บท 12'];
                
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'คะแนนเฉลี่ย (%)',
                            data: dataAverages,
                            backgroundColor: 'rgba(99, 102, 241, 0.7)',
                            borderColor: 'rgba(99, 102, 241, 1)',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) { return context.parsed.y + '%'; }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { color: 'rgba(255, 255, 255, 0.5)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: 'rgba(255, 255, 255, 0.5)' }
                            }
                        }
                    }
                });
            });
            </script>
        </div>
    </div>

    <!-- Right column: Major Distribution + Recent Students -->
    <div style="display:flex; flex-direction:column; gap:18px;">
        <!-- Major Distribution -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-chart-pie"></i> สัดส่วนตามสาขา</div>
            </div>
            <?php if ($total_students > 0): ?>
            <div style="display:flex; flex-direction:column; gap:10px;">
                <?php
                $colors = ['microbiology'=>'#22c55e','environment'=>'#3b82f6','homeeco'=>'#a855f7','other'=>'#f59e0b'];
                foreach ($major_dist as $key => $count):
                    if ($count === 0) continue;
                    $pct = round($count / $total_students * 100);
                    $color = isset($colors[$key]) ? $colors[$key] : '#64748b';
                    $label = isset($major_names[$key]) ? $major_names[$key] : $key;
                ?>
                <div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                        <span style="font-size:0.83rem; color:var(--text-secondary);"><?php echo h($label); ?></span>
                        <span style="font-size:0.83rem; color:white; font-weight:600;"><?php echo $count; ?> คน (<?php echo $pct; ?>%)</span>
                    </div>
                    <div class="progress-wrap">
                        <div class="progress-bar" style="width:<?php echo $pct; ?>%; background:<?php echo $color; ?>;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="empty-state" style="padding:30px 0;">
                <i class="fas fa-users"></i>
                <p>ยังไม่มีข้อมูลนักศึกษา</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-history"></i> กิจกรรมล่าสุด</div>
            </div>
            <div class="activity-list">
                <?php
                $activities = [];
                // Recent students (last 3)
                $sorted_students = $students;
                usort($sorted_students, function($a,$b){ return strcmp(isset($b['created_at'])?$b['created_at']:'', isset($a['created_at'])?$a['created_at']:''); });
                foreach (array_slice($sorted_students, 0, 2) as $s):
                    $activities[] = ['type'=>'student','name'=>h($s['name']),'detail'=>'ลงทะเบียนเข้าระบบ','time'=>isset($s['created_at'])?h(date('d/m H:i', strtotime($s['created_at']))):''];
                endforeach;
                // Recent quiz submissions (last 3)
                foreach (array_slice($submissions, 0, 2) as $sub):
                    $activities[] = ['type'=>'quiz','name'=>h($sub['student_name']),'detail'=>'ส่งแบบทดสอบบทที่ '.(int)$sub['chapter_num'],'time'=>h(date('d/m H:i', strtotime($sub['submitted_at'])))];
                endforeach;
                if (empty($activities)):
                ?>
                <div class="empty-state" style="padding:20px 0;">
                    <i class="fas fa-inbox"></i>
                    <p>ยังไม่มีกิจกรรม</p>
                </div>
                <?php else: ?>
                <?php foreach ($activities as $act): ?>
                <div class="activity-item">
                    <div class="activity-dot <?php echo h($act['type']); ?>">
                        <i class="fas <?php echo $act['type']==='student' ? 'fa-user' : 'fa-tasks'; ?>"></i>
                    </div>
                    <div class="activity-text">
                        <strong><?php echo $act['name']; ?></strong>
                        <span><?php echo $act['detail']; ?><?php echo $act['time'] ? ' · '.$act['time'] : ''; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
