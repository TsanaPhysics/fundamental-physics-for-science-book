<?php
/**
 * View Partial: portal/dashboard  (Trilingual: th / en / zh)
 * Variables: $controller, $student_name, $student_id, $major
 */

$lang = get_current_lang();

// ── Language Strings ──────────────────────────────────────────────
$t = [
    'th' => [
        'lang_label'    => 'ภาษา',
        'welcome'       => 'ยินดีต้อนรับ,',
        'progress_label'=> 'ความก้าวหน้าการเรียนรู้',
        'lessons'       => 'บทเรียน',
        'major_names'   => [
            'microbiology' => 'จุลชีววิทยา',
            'environment'  => 'วิทยาศาสตร์สิ่งแวดล้อม',
            'homeeco'      => 'คหกรรมศาสตร์',
            'other'        => 'สาขาวิชาอื่นๆ',
        ],
        'card1_title'   => 'แบบทดสอบประจำบท',
        'card1_desc'    => 'ทำแบบทดสอบก่อนเรียน (Pre-test) เพื่อวัดพื้นฐาน และหลังเรียน (Post-test) เพื่อประเมินความเข้าใจในแต่ละบทเรียน',
        'card1_btn'     => 'เข้าสู่ระบบสอบ',
        'card2_title'   => 'ส่งงานและรายงาน',
        'card2_desc'    => 'พื้นที่สำหรับอัปโหลดส่งรายงานการทดลอง, แบบฝึกหัด, และโปรเจกต์ PBL ประจำรายวิชาตามกำหนดเวลา',
        'card2_btn'     => 'ส่งงาน',
        'card2_soon'    => 'ระบบอัปโหลดงานกำลังอยู่ในระหว่างการพัฒนา (Coming Soon)',
        'card3_title'   => 'ปฏิบัติการจำลอง',
        'card3_desc'    => 'เข้าใช้งานห้องปฏิบัติการฟิสิกส์เสมือนจริง (Virtual AR Lab) ทำการทดลองด้วยตนเองบนเบราว์เซอร์',
        'card3_btn'     => 'เข้าสู่ AR Lab',
        'card4_title'   => 'ศูนย์ดาวน์โหลด',
        'card4_desc'    => 'ดาวน์โหลดเอกสารคำสอนฉบับสมบูรณ์ (PDF), เอกสารประกอบการบรรยาย, และคู่มือปฏิบัติการ',
        'card4_btn'     => 'ดาวน์โหลดตำราเรียน',
    ],
    'en' => [
        'lang_label'    => 'Language',
        'welcome'       => 'Welcome,',
        'progress_label'=> 'Learning Progress',
        'lessons'       => 'chapters',
        'major_names'   => [
            'microbiology' => 'Microbiology',
            'environment'  => 'Environmental Science',
            'homeeco'      => 'Home Economics',
            'other'        => 'Other Programs',
        ],
        'card1_title'   => 'Chapter Quizzes',
        'card1_desc'    => 'Take Pre-tests to assess your baseline knowledge and Post-tests to measure understanding after each chapter.',
        'card1_btn'     => 'Go to Quiz',
        'card2_title'   => 'Submit Assignments',
        'card2_desc'    => 'Upload lab reports, exercise sheets, and PBL projects for your course within the scheduled deadline.',
        'card2_btn'     => 'Submit Work',
        'card2_soon'    => 'Upload system is under development (Coming Soon)',
        'card3_title'   => 'Virtual Labs',
        'card3_desc'    => 'Access the Virtual AR Physics Laboratory and run experiments directly in your browser.',
        'card3_btn'     => 'Open AR Lab',
        'card4_title'   => 'Download Center',
        'card4_desc'    => 'Download the full course textbook (PDF), lecture slides, and lab manuals.',
        'card4_btn'     => 'Download Textbook',
    ],
    'zh' => [
        'lang_label'    => '语言',
        'welcome'       => '欢迎,',
        'progress_label'=> '学习进度',
        'lessons'       => '章节',
        'major_names'   => [
            'microbiology' => '微生物学',
            'environment'  => '环境科学',
            'homeeco'      => '家政学',
            'other'        => '其他专业',
        ],
        'card1_title'   => '章节测验',
        'card1_desc'    => '通过课前测验（Pre-test）评估基础知识，通过课后测验（Post-test）检验每章的学习成果。',
        'card1_btn'     => '进入测验系统',
        'card2_title'   => '提交作业',
        'card2_desc'    => '上传实验报告、练习题和 PBL 项目，请在截止日期前提交。',
        'card2_btn'     => '提交作业',
        'card2_soon'    => '上传系统正在开发中 (Coming Soon)',
        'card3_title'   => '虚拟实验室',
        'card3_desc'    => '进入物理 AR 虚拟实验室，直接在浏览器中进行实验操作。',
        'card3_btn'     => '进入 AR 实验室',
        'card4_title'   => '下载中心',
        'card4_desc'    => '下载完整教材 (PDF)、讲义及实验手册。',
        'card4_btn'     => '下载教材',
    ],
];
$s = $t[$lang];

$pct = round(($controller->completed_count / 12) * 100, 1);
$major_display = isset($s['major_names'][$major]) ? $s['major_names'][$major] : (isset($s['major_names']['other']) ? $s['major_names']['other'] : $major);
?>

<!-- ── Language Switcher ───────────────────────────────────────────── -->
<div class="lang-switcher-bar">
    <span class="lang-label"><i class="fas fa-globe"></i> <?php echo $s['lang_label']; ?></span>
    <div class="lang-pills">
        <a href="?page=dashboard&lang=th" class="lang-pill <?php echo $lang==='th' ? 'active' : ''; ?>">🇹🇭 ไทย</a>
        <a href="?page=dashboard&lang=en" class="lang-pill <?php echo $lang==='en' ? 'active' : ''; ?>">🇬🇧 EN</a>
        <a href="?page=dashboard&lang=zh" class="lang-pill <?php echo $lang==='zh' ? 'active' : ''; ?>">🇨🇳 中文</a>
    </div>
</div>

<!-- ── Dashboard Header ───────────────────────────────────────────── -->
<div class="dashboard-header">
    <div class="student-profile">
        <div class="profile-avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="profile-info">
            <h1><?php echo $s['welcome']; ?> <?php echo htmlspecialchars($student_name); ?></h1>
            <p>
                <i class="fas fa-id-badge"></i> <?php echo htmlspecialchars($student_id); ?>
                <span class="major-badge"><?php echo $major_display; ?></span>
            </p>
            <div class="profile-progress" style="margin-top: 15px; width: 100%; max-width: 380px;">
                <div style="display:flex; justify-content:space-between; font-size:0.85rem; color:rgba(255,255,255,0.7); margin-bottom:5px;">
                    <span><?php echo $s['progress_label']; ?></span>
                    <span><?php echo $controller->completed_count; ?>/12 <?php echo $s['lessons']; ?> (<?php echo $pct; ?>%)</span>
                </div>
                <div style="background:rgba(255,255,255,0.1); border-radius:10px; height:10px; overflow:hidden;">
                    <div style="background:<?php echo $controller->theme_color; ?>; height:100%; width:<?php echo $pct; ?>%; transition:width 0.5s ease;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Dashboard Cards ────────────────────────────────────────────── -->
<div class="dashboard-grid">

    <!-- Card 1: Quizzes -->
    <div class="dash-card card-test">
        <div class="dash-icon"><i class="fas fa-tasks"></i></div>
        <h3><?php echo $s['card1_title']; ?></h3>
        <p><?php echo $s['card1_desc']; ?></p>
        <form action="portal.php" method="GET" style="display:flex; flex-direction:column; gap:12px; margin-top:15px;">
            <input type="hidden" name="page" value="quiz">
            <input type="hidden" name="lang" value="<?php echo $lang; ?>">
            <select name="ch" class="form-control" style="background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2);">
                <?php for($i=1; $i<=12; $i++): ?>
                    <option value="<?php echo $i; ?>"><?php echo $s['lessons']; ?> <?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
            <div style="display:flex; gap:10px;">
                <button type="submit" name="type" value="pre-test" class="dash-btn" style="flex:1; border:none; cursor:pointer;">
                    <i class="fas fa-edit"></i> Pre-test
                </button>
                <button type="submit" name="type" value="post-test" class="dash-btn" style="flex:1; border:none; cursor:pointer;">
                    <i class="fas fa-check"></i> Post-test
                </button>
            </div>
        </form>
    </div>

    <!-- Card 2: Assignments -->
    <div class="dash-card card-assign">
        <div class="dash-icon"><i class="fas fa-file-upload"></i></div>
        <h3><?php echo $s['card2_title']; ?></h3>
        <p><?php echo $s['card2_desc']; ?></p>
        <a href="?page=assignments&lang=<?php echo $lang; ?>" class="dash-btn">
            <i class="fas fa-cloud-upload-alt"></i> <?php echo $s['card2_btn']; ?>
        </a>
    </div>

    <!-- Card 3: Virtual Labs -->
    <div class="dash-card card-lab">
        <div class="dash-icon"><i class="fas fa-flask"></i></div>
        <h3><?php echo $s['card3_title']; ?></h3>
        <p><?php echo $s['card3_desc']; ?></p>
        <a href="../AR_Physics/index.php?filter=<?php echo $major; ?>" target="_blank" class="dash-btn">
            <i class="fas fa-vr-cardboard"></i> <?php echo $s['card3_btn']; ?>
        </a>
    </div>

    <!-- Card 4: Downloads -->
    <div class="dash-card card-dl">
        <div class="dash-icon"><i class="fas fa-file-pdf"></i></div>
        <h3><?php echo $s['card4_title']; ?></h3>
        <p><?php echo $s['card4_desc']; ?></p>
        <a href="download.php?lang=<?php echo $lang; ?>" class="dash-btn">
            <i class="fas fa-download"></i> <?php echo $s['card4_btn']; ?>
        </a>
    </div>

</div>

<!-- ── Student Analytics ───────────────────────────────────────────── -->
<?php
// Fetch student's highest score per chapter
$my_scores = array_fill(1, 12, 0);
try {
    $db = get_db_connection();
    $stmt = $db->prepare("
        SELECT chapter_num, MAX(score) as max_score 
        FROM fphy_quiz_submissions 
        WHERE student_id = ? AND score IS NOT NULL 
        GROUP BY chapter_num
    ");
    $stmt->execute([$student_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    foreach ($rows as $r) {
        $my_scores[(int)$r['chapter_num']] = round(((float)$r['max_score'] / 10) * 100, 1); 
    }
} catch (Exception $e) {}
?>
<div style="margin-top: 30px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.05); padding: 25px; border-radius: 12px;">
    <h3 style="color: white; margin-top: 0; margin-bottom: 5px;">
        <i class="fas fa-chart-pie" style="color: <?php echo $controller->theme_color; ?>;"></i> 
        <?php echo $lang === 'th' ? 'การวิเคราะห์จุดแข็ง-จุดอ่อน (Skill Radar)' : 'Skill Radar Analysis'; ?>
    </h3>
    <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 20px;">
        <?php echo $lang === 'th' ? 'กราฟแสดงคะแนนสูงสุดในแต่ละบทเรียนของคุณ เพื่อประเมินความเข้าใจในแต่ละหัวข้อฟิสิกส์' : 'A chart displaying your highest score per chapter to evaluate your understanding of each physics topic.'; ?>
    </p>
    
    <div style="width: 100%; max-width: 500px; margin: 0 auto; height: 350px;">
        <canvas id="studentRadarChart"></canvas>
    </div>
    
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var ctx = document.getElementById('studentRadarChart').getContext('2d');
        var dataScores = <?php echo json_encode(array_values($my_scores)); ?>;
        var labels = [
            'บท 1: การวัด', 'บท 2: เวกเตอร์', 'บท 3: จลนศาสตร์', 'บท 4: พลศาสตร์', 
            'บท 5: พลังงาน', 'บท 6: การหมุน', 'บท 7: ของไหล', 'บท 8: ความร้อน', 
            'บท 9: อุณหพลศาสตร์', 'บท 10: คลื่นและเสียง', 'บท 11: แสง', 'บท 12: รังสี'
        ];
        
        new Chart(ctx, {
            type: 'radar',
            data: {
                labels: labels,
                datasets: [{
                    label: '<?php echo $lang === 'th' ? 'คะแนนสูงสุด (%)' : 'Highest Score (%)'; ?>',
                    data: dataScores,
                    backgroundColor: '<?php echo str_replace("rgb", "rgba", (isset($controller->theme_color) ? $controller->theme_color : "rgba(99, 102, 241)")); ?>' + ', 0.2)',
                    borderColor: '<?php echo isset($controller->theme_color) ? $controller->theme_color : "#6366f1"; ?>',
                    pointBackgroundColor: '<?php echo isset($controller->theme_color) ? $controller->theme_color : "#6366f1"; ?>',
                    borderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        angleLines: { color: 'rgba(255,255,255,0.1)' },
                        grid: { color: 'rgba(255,255,255,0.1)' },
                        pointLabels: { color: 'rgba(255,255,255,0.7)', font: { size: 11 } },
                        ticks: {
                            display: false,
                            min: 0,
                            max: 100,
                            stepSize: 20
                        }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
    </script>
</div>
