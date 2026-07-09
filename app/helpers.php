<?php
/**
 * FPHY 2569 — Shared Helper Functions (Backward Compatible)
 * ฟังก์ชันที่ใช้ร่วมกันทุกหน้า - รองรับ PHP ทุกเวอร์ชัน (PHP 5.4+)
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/quiz_seeds.php';

// ─── Get Current Language (with cookie persistence) ──────────────
function get_current_lang() {
    if (isset($_GET['lang']) && in_array($_GET['lang'], array('th', 'en', 'zh'))) {
        $lang = $_GET['lang'];
        // Persist for 30 days across all portal pages
        if (!headers_sent()) {
            setcookie('physicai_lang', $lang, time() + 86400 * 30, '/');
        }
        return $lang;
    }
    if (isset($_COOKIE['physicai_lang']) && in_array($_COOKIE['physicai_lang'], array('th', 'en', 'zh'))) {
        return $_COOKIE['physicai_lang'];
    }
    return 'th'; // default
}

// ─── Custom Seed-based Deterministic Shuffle ──────────────────────
function deterministic_shuffle(&$array, $seed_string) {
    $seed = crc32($seed_string);
    $m = 2147483647;
    $a = 1103515245;
    $c = 12345;
    
    $n = count($array);
    for ($i = $n - 1; $i > 0; $i--) {
        $seed = ($a * $seed + $c) % $m;
        $j = abs($seed) % ($i + 1);
        $temp = $array[$i];
        $array[$i] = $array[$j];
        $array[$j] = $temp;
    }
}

// ─── Load all 12 chapter data ─────────────────────────────────────
function load_chapters() {
    $lang = get_current_lang();
    $chapters = array();
    
    $titles_map = array(
        'th' => 'บทที่',
        'en' => 'Chapter',
        'zh' => '第'
    );
    $title_prefix = isset($titles_map[$lang]) ? $titles_map[$lang] : 'บทที่';
    $title_suffix = ($lang === 'zh') ? ' 章' : '';
    
    for ($i = 1; $i <= CHAPTER_COUNT; $i++) {
        // 1. Try to load from localized folder first
        $file = BASE_PATH . sprintf('src/data/%s/chapter_%02d_topics.php', $lang, $i);
        
        // 2. Fallback to main folder (Thai) if not found
        if (!file_exists($file)) {
            $file = BASE_PATH . sprintf('src/data/th/chapter_%02d_topics.php', $i);
            if (!file_exists($file)) {
                $file = BASE_PATH . sprintf('src/data/chapter_%02d_topics.php', $i);
            }
        }
        
        if (file_exists($file)) {
            include $file;
            $var = sprintf('chapter_%02d_topics', $i);
            if (isset($$var)) {
                $title_label = ($lang === 'zh') ? "{$title_prefix} {$i} {$title_suffix}" : "{$title_prefix} {$i}";
                $chapters[$i] = array(
                    'num'    => $i,
                    'title'  => $title_label,
                    'topics' => $$var,
                    'image'  => sprintf('assets/images/ch%02d.png', $i),
                );
            }
        }
    }
    return $chapters;
}

// ─── MySQL Database Connection & Auto-Init ───────────────────────
function get_db_connection() {
    static $db = null;
    if ($db !== null) return $db;

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    try {
        $db = new PDO($dsn, DB_USER, DB_PASS, array(
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ));

        // Table creation has been moved to app/setup_db.php for optimization.

    } catch (PDOException $e) {
        $msg = htmlspecialchars($e->getMessage());
        die("
        <div style='padding:30px; background:#fee2e2; color:#991b1b; border:1px solid #fecaca;
                    border-radius:12px; font-family:sans-serif; max-width:640px; margin:60px auto; line-height:1.7;'>
            <h3 style='margin-top:0; color:#b91c1c;'>⛔ ไม่สามารถเชื่อมต่อฐานข้อมูล MySQL</h3>
            <p>ข้อผิดพลาด: <code style='background:#fef2f2; padding:2px 6px; border-radius:4px;'>$msg</code></p>
            <p><strong>วิธีแก้ไข:</strong></p>
            <ul>
                <li>ตรวจสอบว่า database <code><strong>" . DB_NAME . "</strong></code> มีอยู่ใน phpMyAdmin</li>
                <li>Import <code>fphy2569_setup.sql</code> เข้า database ก่อน</li>
                <li>ตรวจสอบ DB_HOST / DB_USER / DB_PASS ใน <code>app/config.php</code></li>
            </ul>
        </div>");
    }
    return $db;
}

// ─── Load student list ────────────────────────────────────────────
function get_students() {
    try {
        $db = get_db_connection();
        $stmt = $db->query("SELECT * FROM fphy_students ORDER BY id ASC");
        return $stmt->fetchAll() ?: array();
    } catch (Exception $e) {
        error_log('[FPHY DB] get_students: ' . $e->getMessage());
        return array();
    }
}

function save_students($students) {
    try {
        $db = get_db_connection();
        $db->beginTransaction();
        $db->exec("DELETE FROM fphy_students");
        $stmt = $db->prepare("INSERT INTO fphy_students
            (id, name, email, major, access_code, code_expires_at, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($students as $s) {
            $stmt->execute(array(
                $s['id'], $s['name'],
                isset($s['email'])           ? $s['email']           : null,
                isset($s['major'])           ? $s['major']           : 'other',
                isset($s['access_code'])     ? $s['access_code']     : null,
                isset($s['code_expires_at']) ? $s['code_expires_at'] : null,
                isset($s['created_at'])      ? $s['created_at']      : date('Y-m-d H:i:s'),
            ));
        }
        $db->commit();
    } catch (Exception $e) {
        if (isset($db) && $db->inTransaction()) $db->rollBack();
        error_log('[FPHY DB] save_students: ' . $e->getMessage());
    }
}

function update_student($id, $name, $major, $email = '') {
    try {
        $db   = get_db_connection();
        $stmt = $db->prepare("UPDATE fphy_students SET name = ?, major = ?, email = ? WHERE id = ?");
        return $stmt->execute(array($name, $major, $email ?: null, $id));
    } catch (Exception $e) {
        error_log('[FPHY DB] update_student: ' . $e->getMessage());
        return false;
    }
}

function reset_student_progress($student_id) {
    try {
        $db   = get_db_connection();
        $stmt = $db->prepare("DELETE FROM fphy_student_progress WHERE student_id = ?");
        return $stmt->execute(array($student_id));
    } catch (Exception $e) {
        error_log('[FPHY DB] reset_student_progress: ' . $e->getMessage());
        return false;
    }
}

function get_download_code() {
    try {
        $db   = get_db_connection();
        $stmt = $db->prepare("SELECT cfg_value FROM fphy_admin_config WHERE cfg_key = 'download_code'");
        $stmt->execute();
        $val = $stmt->fetchColumn();
        return $val ?: (defined('DOWNLOAD_CODE') ? DOWNLOAD_CODE : '2569FPHY');
    } catch (Exception $e) {
        return defined('DOWNLOAD_CODE') ? DOWNLOAD_CODE : '2569FPHY';
    }
}

function update_download_code($new_code) {
    try {
        $db   = get_db_connection();
        $stmt = $db->prepare("REPLACE INTO fphy_admin_config (cfg_key, cfg_value) VALUES ('download_code', ?)");
        return $stmt->execute(array($new_code));
    } catch (Exception $e) {
        error_log('[FPHY DB] update_download_code: ' . $e->getMessage());
        return false;
    }
}

// ─── Admin Config Helpers ──────────────────────────────────────────
function get_admin_password_hash() {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT cfg_value FROM fphy_admin_config WHERE `cfg_key` = 'admin_password'");
        $stmt->execute();
        $res = $stmt->fetchColumn();
        return $res ?: password_hash('physics', PASSWORD_BCRYPT);
    } catch (Exception $e) {
        error_log('[FPHY DB] get_admin_password_hash: ' . $e->getMessage());
        return password_hash('physics', PASSWORD_BCRYPT);
    }
}

function update_admin_password($new_password) {
    try {
        $db   = get_db_connection();
        $hash = password_hash($new_password, PASSWORD_BCRYPT);
        // MySQL: REPLACE INTO = INSERT … ON DUPLICATE KEY REPLACE
        $stmt = $db->prepare("REPLACE INTO fphy_admin_config (`cfg_key`, cfg_value) VALUES ('admin_password', ?)");
        return $stmt->execute(array($hash));
    } catch (Exception $e) {
        error_log('[FPHY DB] update_admin_password: ' . $e->getMessage());
        return false;
    }
}

// ─── Student Learning Progress Helpers ─────────────────────────────
function mark_chapter_progress($student_id, $chapter_num) {
    try {
        $db = get_db_connection();
        // INSERT IGNORE = skip if already exists (MySQL equivalent of SQLite's INSERT OR IGNORE)
        $stmt = $db->prepare("INSERT IGNORE INTO fphy_student_progress
            (student_id, chapter_num, completed_at) VALUES (?, ?, ?)");
        return $stmt->execute(array($student_id, (int)$chapter_num, date('Y-m-d H:i:s')));
    } catch (Exception $e) {
        error_log('[FPHY DB] mark_chapter_progress: ' . $e->getMessage());
        return false;
    }
}

function unmark_chapter_progress($student_id, $chapter_num) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("DELETE FROM fphy_student_progress
            WHERE student_id = ? AND chapter_num = ?");
        return $stmt->execute(array($student_id, (int)$chapter_num));
    } catch (Exception $e) {
        error_log('[FPHY DB] unmark_chapter_progress: ' . $e->getMessage());
        return false;
    }
}

function get_student_progress($student_id) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT chapter_num FROM fphy_student_progress WHERE student_id = ?");
        $stmt->execute(array($student_id));
        return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: array();
    } catch (Exception $e) {
        return array();
    }
}

function get_all_students_progress() {
    try {
        $db = get_db_connection();
        $stmt = $db->query("SELECT student_id, COUNT(chapter_num) AS cnt
                            FROM fphy_student_progress GROUP BY student_id");
        // Return associative [student_id => count]
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: array();
        $result = array();
        foreach ($rows as $row) { $result[$row['student_id']] = (int)$row['cnt']; }
        return $result;
    } catch (Exception $e) {
        return array();
    }
}

// ─── Quiz Submission Helpers ───────────────────────────────────────
function submit_quiz($student_id, $chapter_num, $answers, $score = null, $feedback = null) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("INSERT INTO fphy_quiz_submissions
            (student_id, chapter_num, answers, score, feedback, submitted_at) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute(array(
            $student_id,
            (int)$chapter_num,
            json_encode($answers, JSON_UNESCAPED_UNICODE),
            $score,
            $feedback,
            date('Y-m-d H:i:s'),
        ));
    } catch (Exception $e) {
        error_log('[FPHY DB] submit_quiz: ' . $e->getMessage());
        return false;
    }
}

function get_quiz_submissions($student_id = null) {
    try {
        $db = get_db_connection();
        if ($student_id) {
            $stmt = $db->prepare("SELECT * FROM fphy_quiz_submissions
                WHERE student_id = ? ORDER BY submitted_at DESC");
            $stmt->execute(array($student_id));
        } else {
            $stmt = $db->query("SELECT q.*, s.name AS student_name, s.major
                FROM fphy_quiz_submissions q
                JOIN fphy_students s ON q.student_id = s.id
                ORDER BY q.submitted_at DESC");
        }
        return $stmt->fetchAll() ?: array();
    } catch (Exception $e) {
        return array();
    }
}

function grade_quiz($submission_id, $score, $feedback) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("UPDATE fphy_quiz_submissions SET score = ?, feedback = ? WHERE id = ?");
        return $stmt->execute(array((int)$score, $feedback, (int)$submission_id));
    } catch (Exception $e) {
        error_log('[FPHY DB] grade_quiz: ' . $e->getMessage());
        return false;
    }
}


// ─── Assignment (PDF) Submission Helpers ───────────────────────────
function add_assignment_topic($title, $description = null, $due_date = null) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("INSERT INTO fphy_assignment_topics (title, description, due_date, created_at) VALUES (?, ?, ?, ?)");
        return $stmt->execute(array($title, $description, $due_date ?: null, date('Y-m-d H:i:s')));
    } catch (Exception $e) {
        error_log('[FPHY DB] add_assignment_topic: ' . $e->getMessage());
        return false;
    }
}

function update_assignment_topic($topic_id, $title, $description = null, $due_date = null) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("UPDATE fphy_assignment_topics SET title = ?, description = ?, due_date = ? WHERE id = ?");
        return $stmt->execute(array($title, $description, $due_date ?: null, (int)$topic_id));
    } catch (Exception $e) {
        error_log('[FPHY DB] update_assignment_topic: ' . $e->getMessage());
        return false;
    }
}


function get_assignment_topics() {
    try {
        $db = get_db_connection();
        $stmt = $db->query("SELECT * FROM fphy_assignment_topics ORDER BY created_at DESC");
        return $stmt->fetchAll() ?: array();
    } catch (Exception $e) {
        error_log('[FPHY DB] get_assignment_topics: ' . $e->getMessage());
        return array();
    }
}

function delete_assignment_topic($topic_id) {
    try {
        $db = get_db_connection();
        // First delete submission files associated with this topic to avoid orphaned files on server
        $stmt = $db->prepare("SELECT file_path FROM fphy_assignment_submissions WHERE topic_id = ?");
        $stmt->execute(array((int)$topic_id));
        $submissions = $stmt->fetchAll();
        foreach ($submissions as $sub) {
            $full_path = BASE_PATH . $sub['file_path'];
            if (file_exists($full_path)) {
                @unlink($full_path);
            }
        }

        $stmt = $db->prepare("DELETE FROM fphy_assignment_topics WHERE id = ?");
        return $stmt->execute(array((int)$topic_id));
    } catch (Exception $e) {
        error_log('[FPHY DB] delete_assignment_topic: ' . $e->getMessage());
        return false;
    }
}

function get_assignment_topics_with_student_submission($student_id) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("
            SELECT t.*, 
                   s.id AS submission_id, s.file_path, s.submitted_at, s.score, s.feedback
            FROM fphy_assignment_topics t
            LEFT JOIN fphy_assignment_submissions s 
                ON t.id = s.topic_id AND s.student_id = ?
            ORDER BY t.created_at DESC
        ");
        $stmt->execute(array($student_id));
        return $stmt->fetchAll() ?: array();
    } catch (Exception $e) {
        error_log('[FPHY DB] get_assignment_topics_with_student_submission: ' . $e->getMessage());
        return array();
    }
}

function submit_assignment($student_id, $topic_id, $file_path) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("SELECT id, file_path FROM fphy_assignment_submissions WHERE student_id = ? AND topic_id = ?");
        $stmt->execute(array($student_id, (int)$topic_id));
        $existing = $stmt->fetch();

        if ($existing) {
            $old_file = BASE_PATH . $existing['file_path'];
            if (file_exists($old_file)) {
                @unlink($old_file);
            }
            $stmt = $db->prepare("
                UPDATE fphy_assignment_submissions 
                SET file_path = ?, submitted_at = ?, score = NULL, feedback = NULL 
                WHERE id = ?
            ");
            return $stmt->execute(array($file_path, date('Y-m-d H:i:s'), (int)$existing['id']));
        } else {
            $stmt = $db->prepare("
                INSERT INTO fphy_assignment_submissions (topic_id, student_id, file_path, submitted_at) 
                VALUES (?, ?, ?, ?)
            ");
            return $stmt->execute(array((int)$topic_id, $student_id, $file_path, date('Y-m-d H:i:s')));
        }
    } catch (Exception $e) {
        error_log('[FPHY DB] submit_assignment: ' . $e->getMessage());
        return false;
    }
}

function get_all_assignment_submissions() {
    try {
        $db = get_db_connection();
        $stmt = $db->query("
            SELECT s.*, st.name AS student_name, st.major, t.title AS topic_title
            FROM fphy_assignment_submissions s
            JOIN fphy_students st ON s.student_id = st.id
            JOIN fphy_assignment_topics t ON s.topic_id = t.id
            ORDER BY s.submitted_at DESC
        ");
        return $stmt->fetchAll() ?: array();
    } catch (Exception $e) {
        error_log('[FPHY DB] get_all_assignment_submissions: ' . $e->getMessage());
        return array();
    }
}

function grade_assignment($submission_id, $score, $feedback) {
    try {
        $db = get_db_connection();
        $stmt = $db->prepare("UPDATE fphy_assignment_submissions SET score = ?, feedback = ? WHERE id = ?");
        return $stmt->execute(array((int)$score, $feedback, (int)$submission_id));
    } catch (Exception $e) {
        error_log('[FPHY DB] grade_assignment: ' . $e->getMessage());
        return false;
    }
}


// ─── Chapter AR category mapping ─────────────────────────────────
function get_ar_category($ch) {
    $map = array(
        1 => 'measurement', 2 => 'vectors',    3 => 'mechanics',
        4 => 'dynamics',    5 => 'energy',     6 => 'rotation',
        7 => 'fluids',      8 => 'thermal',    9 => 'thermo',
        10 => 'waves',      11 => 'light',     12 => 'radiation',
    );
    return isset($map[$ch]) ? $map[$ch] : 'all';
}

// ─── Safe HTML output ─────────────────────────────────────────────
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ─── Redirect helper ─────────────────────────────────────────────
function redirect($url) {
    header("Location: $url");
    exit;
}

// ─── Chapter title lookup ─────────────────────────────────────────
function chapter_title($num) {
    $titles = array(
        1  => 'การวัดและหน่วย',
        2  => 'เวกเตอร์และปริมาณสเกลาร์',
        3  => 'จลนศาสตร์',
        4  => 'พลศาสตร์',
        5  => 'งานและพลังงาน',
        6  => 'การหมุน',
        7  => 'ของไหล',
        8  => 'ความร้อนและอุณหภูมิ',
        9  => 'อุณหพลศาสตร์',
        10 => 'คลื่นและเสียง',
        11 => 'แสงและทัศนศาสตร์',
        12 => 'กัมมันตภาพรังสี',
    );
    return isset($titles[$num]) ? $titles[$num] : "บทที่ $num";
}

// ─── Include Partial Helper ───────────────────────────────────────
function include_partial($name, $data = array()) {
    extract($data);
    $file = BASE_PATH . 'app/views/partials/' . $name . '.php';
    if (!file_exists($file)) {
        $file = BASE_PATH . 'app/views/' . $name . '.php';
    }
    if (file_exists($file)) {
        include $file;
    } else {
        trigger_error("Partial not found: $name (checked path: $file)", E_USER_WARNING);
    }
}

function render_view($name, $data = array()) {
    include_partial($name, $data);
}


function seed_chapter_1_quiz($db) {
    // Check if seeded
    $chk = $db->query("SELECT COUNT(*) FROM fphy_questions WHERE chapter_num = 1");
    if ($chk->fetchColumn() > 0) return;

    $mcq = [
        [
            'correct' => 'C',
            'q_th' => '1. หน่วยพื้นฐานของอุณหภูมิในระบบหน่วยสากล (SI) คืออะไร?',
            'q_en' => '1. What is the fundamental unit of temperature in the International System of Units (SI)?',
            'q_zh' => '1. 国际单位制（SI）中热力学温度的基本单位是什么？',
            'opts_th' => ['A' => 'เซลเซียส (°C)', 'B' => 'ฟาเรนไฮต์ (°F)', 'C' => 'เคลวิน (K)', 'D' => 'แรนคิน (°R)'],
            'opts_en' => ['A' => 'Celsius (°C)', 'B' => 'Fahrenheit (°F)', 'C' => 'Kelvin (K)', 'D' => 'Rankine (°R)'],
            'opts_zh' => ['A' => '摄氏度 (°C)', 'B' => '华氏度 (°F)', 'C' => '开尔文 (K)', 'D' => '兰氏度 (°R)']
        ],
        [
            'correct' => 'B',
            'q_th' => '2. ปริมาณข้อใดต่อไปนี้จัดเป็น "ปริมาณฐาน" ในทางฟิสิกส์?',
            'q_en' => '2. Which of the following is classified as a "Base Quantity" in physics?',
            'q_zh' => '2. 下列哪项在物理学中被归类为“基本物理量”？',
            'opts_th' => ['A' => 'ความเร็ว (Velocity)', 'B' => 'มวล (Mass)', 'C' => 'แรง (Force)', 'D' => 'ความหนาแน่น (Density)'],
            'opts_en' => ['A' => 'Velocity', 'B' => 'Mass', 'C' => 'Force', 'D' => 'Density'],
            'opts_zh' => ['A' => '速度 (Velocity)', 'B' => '质量 (Mass)', 'C' => '力 (Force)', 'D' => '密度 (Density)']
        ],
        [
            'correct' => 'B',
            'q_th' => '3. การวิเคราะห์ด้วยวิธีเจลอิเล็กโตรโฟเรซิส (Gel Electrophoresis) อาศัยปริมาณทางฟิสิกส์ใดในการขับเคลื่อนโมเลกุลสาร?',
            'q_en' => '3. Gel electrophoresis separates biomolecules using which physical quantity to drive molecular movement?',
            'q_zh' => '3. 凝胶电泳（Gel Electrophoresis）是利用哪种物理量来驱动分子运动实现分离 of 带有电荷的生物大分子的？',
            'opts_th' => ['A' => 'สนามแม่เหล็ก (Magnetic Field)', 'B' => 'สนามไฟฟ้า (Electric Field)', 'C' => 'สนามโน้มถ่วง (Gravitational Field)', 'D' => 'ความดัน (Pressure)'],
            'opts_en' => ['A' => 'Magnetic Field', 'B' => 'Electric Field', 'C' => 'Gravitational Field', 'D' => 'Pressure'],
            'opts_zh' => ['A' => '磁场 (Magnetic Field)', 'B' => '电场 (Electric Field)', 'C' => '重力场 (Gravitational Field)', 'D' => '压力 (Pressure)']
        ],
        [
            'correct' => 'A',
            'q_th' => '4. กฎของสโตกส์ (Stokes\' Law) ที่อธิบายแรงต้านอนุภาคทรงกลมในของไหล มีความเกี่ยวข้องโดยตรงกับห้องปฏิบัติการในกระบวนการใด?',
            'q_en' => '4. Stokes\' Law, which describes drag force on spherical particles in fluid, is applied in which lab technique?',
            'q_zh' => '4. 描述流体中球形颗粒受阻力的斯托克斯定律（Stokes\' Law）直接应用在哪项实验室技术中？',
            'opts_th' => ['A' => 'การปั่นเหวี่ยงเซลล์ (Centrifugation)', 'B' => 'การฆ่าเชื้อด้วยรังสี (Radiation Sterilization)', 'C' => 'การวัดมวลสารด้วยเครื่องมือวัดไอโซโทป', 'D' => 'การเพิ่มจำนวน DNA ด้วยเทคนิค PCR'],
            'opts_en' => ['A' => 'Centrifugation', 'B' => 'Radiation Sterilization', 'C' => 'Isotopic Mass Spectrometry', 'D' => 'PCR Amplification'],
            'opts_zh' => ['A' => '细胞离心技术 (Centrifugation)', 'B' => '辐射灭菌技术 (Radiation Sterilization)', 'C' => '同位素量谱测定', 'D' => 'PCR 扩增技术']
        ],
        [
            'correct' => 'B',
            'q_th' => '5. ในระบบการเก็บและจัดเก็บข้อมูลดิจิทัลของห้องปฏิบัติการ หน่วยของข้อมูลที่เล็กที่สุดคืออะไร?',
            'q_en' => '5. In laboratory digital data storage systems, what is the smallest unit of information?',
            'q_zh' => '5. 在实验室数字数据存储系统中，最小的信息单位是什么？',
            'opts_th' => ['A' => 'ไบต์ (Byte)', 'B' => 'บิต (Bit)', 'C' => 'กิโลไบต์ (Kilobyte)', 'D' => 'เมกะไบต์ (Megabyte)'],
            'opts_en' => ['A' => 'Byte', 'B' => 'Bit', 'C' => 'Kilobyte', 'D' => 'Megabyte'],
            'opts_zh' => ['A' => '字节 (Byte)', 'B' => '比特 (Bit)', 'C' => '千字节 (KB)', 'D' => '兆字节 (MB)']
        ],
        [
            'correct' => 'A',
            'q_th' => '6. ปริมาณอนุพัทธ์ในข้อใดที่บอกสัดส่วนมวลเซลล์ของจุลินทรีย์ต่อหนึ่งหน่วยปริมาตรอาหารเลี้ยงเชื้อ?',
            'q_en' => '6. Which derived quantity represents the ratio of microbial cell mass to the volume of liquid media?',
            'q_zh' => '6. 哪项导出量代表微生物细胞质量与培养基液体体积的比值？',
            'opts_th' => ['A' => 'ความหนาแน่นของเซลล์ (Cell Density)', 'B' => 'อัตราการเจริญเติบโตจำเพาะ (Specific Growth Rate)', 'C' => 'ความหนืดของสาร (Viscosity)', 'D' => 'อัตราการไหลเชิงมวล (Mass Flow Rate)'],
            'opts_en' => ['A' => 'Cell Density', 'B' => 'Specific Growth Rate', 'C' => 'Viscosity', 'D' => 'Mass Flow Rate'],
            'opts_zh' => ['A' => '细胞密度 (Cell Density)', 'B' => '比生长速率 (Specific Growth Rate)', 'C' => '粘度 (Viscosity)', 'D' => '质量流量 (Mass Flow Rate)']
        ],
        [
            'correct' => 'B',
            'q_th' => '7. คำอุปสรรคหรือคำนำหน้าหน่วย (Prefix) ในระบบ SI ข้อใดมีค่าเท่ากับ $10^{-6}$?',
            'q_en' => '7. Which SI prefix represents a factor of $10^{-6}$?',
            'q_zh' => '7. 哪个国际单位制（SI）前缀代表 $10^{-6}$？',
            'opts_th' => ['A' => 'มิลลิ (milli - m)', 'B' => 'ไมโคร (micro - μ)', 'C' => 'นาโน (nano - n)', 'D' => 'พิโก (pico - p)'],
            'opts_en' => ['A' => 'milli (m)', 'B' => 'micro (μ)', 'C' => 'nano (n)', 'D' => 'pico (p)'],
            'opts_zh' => ['A' => '毫 (milli - m)', 'B' => '微 (micro - μ)', 'C' => '纳 (nano - n)', 'D' => '皮 (pico - p)']
        ],
        [
            'correct' => 'B',
            'q_th' => '8. หากเซ็นเซอร์ดิจิทัลรายงานอุณหภูมิในถังเพาะเลี้ยงคงที่ที่ $37.0 \\text{ °C}$ อุณหภูมินี้มีค่าเท่าใดในหน่วยเคลวิน (Kelvin)?',
            'q_en' => '8. If a sensor reports a bioreactor temperature of $37.0 \\text{ °C}$, what is this value in Kelvin (K)?',
            'q_zh' => '8. 如果数字传感器读取培养罐温度为 $37.0 \\text{ °C}$，该数值折合为开氏度（K）是多少？',
            'opts_th' => ['A' => '273.15 K', 'B' => '310.15 K', 'C' => '37.0 K', 'D' => '100.0 K'],
            'opts_en' => ['A' => '273.15 K', 'B' => '310.15 K', 'C' => '37.0 K', 'D' => '100.0 K'],
            'opts_zh' => ['A' => '273.15 K', 'B' => '310.15 K', 'C' => '37.0 K', 'D' => '100.0 K']
        ],
        [
            'correct' => 'B',
            'q_th' => '9. ศาสตร์แขนงใดที่มุ่งเน้นการนำหลักการและเครื่องมือทางฟิสิกส์มาไขโครงสร้างชีวภาพระดับโมเลกุล?',
            'q_en' => '9. Which field applies physical tools and principles to unravel molecular biological structures?',
            'q_zh' => '9. 哪个物理学分支侧重于应用物理工具与原理来分析生物大分子结构？',
            'opts_th' => ['A' => 'อุณหพลศาสตร์ (Thermodynamics)', 'B' => 'ชีวฟิสิกส์ (Biophysics)', 'C' => 'กลศาสตร์ควอนตัม (Quantum Mechanics)', 'D' => 'พลศาสตร์ของไหล (Fluid Dynamics)'],
            'opts_en' => ['A' => 'Thermodynamics', 'B' => 'Biophysics', 'C' => 'Quantum Mechanics', 'D' => 'Fluid Dynamics'],
            'opts_zh' => ['A' => '热力学 (Thermodynamics)', 'B' => '生物物理学 (Biophysics)', 'C' => '量子力学 (Quantum Mechanics)', 'D' => '流体力学 (Fluid Dynamics)']
        ],
        [
            'correct' => 'B',
            'q_th' => '10. ความแม่นยำ (Accuracy) ในการวัดทางฟิสิกส์ของห้องปฏิบัติการหมายถึงอะไร?',
            'q_en' => '10. In laboratory physical measurements, "Accuracy" refers to:',
            'q_zh' => '10. 物理测量中的准确度（Accuracy）是指：',
            'opts_th' => ['A' => 'ความใกล้เคียงกันของข้อมูลดิบแต่ละครั้งที่วัดได้', 'B' => 'ความใกล้เคียงของค่าเฉลี่ยที่วัดได้กับค่าจริงอ้างอิง', 'C' => 'ขีดจำกัดความละเอียดของอุปกรณ์วัดสัญญาณ', 'D' => 'ความเร็วของการรับส่งข้อมูลแบบไร้สายของเซ็นเซอร์'],
            'opts_en' => ['A' => 'The precision and closeness between repeated raw data values', 'B' => 'The closeness of the measured average to the true reference value', 'C' => 'The minimum resolution limit of the sensing apparatus', 'D' => 'The transmission speed of wireless sensor data streams'],
            'opts_zh' => ['A' => '重复测量同一物理量时各单次测量值之间的接近程度', 'B' => '测量平均值与真实参考值之间的接近程度', 'C' => '测量仪器的最高分辨率界限', 'D' => '传感器无线数据传输的速度']
        ]
    ];

    $matching_terms = [
        ['correct' => 'A', 'th' => '1. Kelvin (K)', 'en' => '1. Kelvin (K)', 'zh' => '1. 开尔文 (K)'],
        ['correct' => 'B', 'th' => '2. Stokes\' Law', 'en' => '2. Stokes\' Law', 'zh' => '2. 斯托克斯定律'],
        ['correct' => 'C', 'th' => '3. Bit', 'en' => '3. Bit', 'zh' => '3. 比特 (Bit)'],
        ['correct' => 'D', 'th' => '4. Biophysics', 'en' => '4. Biophysics', 'zh' => '4. 生物物理学'],
        ['correct' => 'E', 'th' => '5. Electric Field', 'en' => '5. Electric Field', 'zh' => '5. 电场'],
        ['correct' => 'F', 'th' => '6. Cell Density', 'en' => '6. Cell Density', 'zh' => '6. 细胞密度'],
        ['correct' => 'G', 'th' => '7. Micro (μ)', 'en' => '7. Micro (μ)', 'zh' => '7. 微 (μ)'],
        ['correct' => 'H', 'th' => '8. Accuracy', 'en' => '8. Accuracy', 'zh' => '8. 准确度'],
        ['correct' => 'I', 'th' => '9. Reproducibility', 'en' => '9. Reproducibility', 'zh' => '9. 可重复性'],
        ['correct' => 'J', 'th' => '10. Mass Flow Rate', 'en' => '10. Mass Flow Rate', 'zh' => '10. 质量流量']
    ];

    $matching_defs = [
        'A' => ['th' => 'หน่วยวัดอุณหภูมิในระบบ SI', 'en' => 'SI base unit for thermodynamic temperature', 'zh' => '国际单位制（SI）中的热力学温度基本单位'],
        'B' => ['th' => 'ควบคุมการตกตะกอนและแรงต้านในการปั่นแยกเซลล์', 'en' => 'Governs drag force and sedimentation in cell centrifugation', 'zh' => '决定细胞离心沉降中的沉降速度 with 介质阻力'],
        'C' => ['th' => 'หน่วยข้อมูลดิจิทัลที่เล็กที่สุด', 'en' => 'The most basic unit of digital data storage', 'zh' => '数字数据存储与处理的最小计量单位'],
        'D' => ['th' => 'การประยุกต์ใช้ฟิสิกส์เพื่ออธิบายโครงสร้างสิ่งมีชีวิต', 'en' => 'Using physical principles to analyze living organisms', 'zh' => '运用物理学的概念与技术手段研究生命系统'],
        'E' => ['th' => 'แรงขับเคลื่อนหลักในการแยกขนาด DNA ด้วยไฟฟ้า', 'en' => 'The driving force behind DNA gel electrophoresis separation', 'zh' => '凝胶电泳中驱动带电生物分子定向迁移的作用力'],
        'F' => ['th' => 'มวลของจุลินทรีย์ต่อหน่วยปริมาตรอาหารเลี้ยงเชื้อ', 'en' => 'Microbial mass divided by culture volume', 'zh' => '单位体积培养物中含有的微生物质量'],
        'G' => ['th' => 'คำนำหน้าหน่วยแทนสิบยกกำลังลบหก (10⁻⁶)', 'en' => 'Metric prefix indicating ten to the power of minus six (10⁻⁶)', 'zh' => '表示十的负六次方（10⁻⁶）的数量级前缀'],
        'H' => ['th' => 'ความใกล้เคียงของค่าที่วัดได้กับค่าจริงอ้างอิง', 'en' => 'How close a measurement is to the accepted true value', 'zh' => '单次或多次测量平均值偏离真值的程度'],
        'I' => ['th' => 'ความสอดคล้องกันของผลลัพธ์ที่ได้จากการทดลองซ้ำอิสระ', 'en' => 'Degree of agreement among independent experimental trials', 'zh' => '不同实验人员在独立条件下得出结果的一致性'],
        'J' => ['th' => 'ปริมาณมวลที่เคลื่อนที่ผ่านพื้นหน้าตัดต่อหน่วยเวลา', 'en' => 'Mass passing through a given boundary per unit time', 'zh' => '单位时间内通过流道某截面的介质质量']
    ];

    $db->beginTransaction();
    try {
        // Seed MCQs
        $stmt = $db->prepare("INSERT INTO fphy_questions 
            (chapter_num, question_type, correct_answer, question_text_th, question_text_en, question_text_zh, options_th, options_en, options_zh) 
            VALUES (1, 'mcq', ?, ?, ?, ?, ?, ?, ?)");
        foreach ($mcq as $q) {
            $stmt->execute([
                $q['correct'],
                $q['q_th'],
                $q['q_en'],
                $q['q_zh'],
                json_encode($q['opts_th'], JSON_UNESCAPED_UNICODE),
                json_encode($q['opts_en'], JSON_UNESCAPED_UNICODE),
                json_encode($q['opts_zh'], JSON_UNESCAPED_UNICODE)
            ]);
        }

        // Seed Matching terms
        $stmt_m = $db->prepare("INSERT INTO fphy_questions 
            (chapter_num, question_type, correct_answer, question_text_th, question_text_en, question_text_zh) 
            VALUES (1, 'matching', ?, ?, ?, ?)");
        foreach ($matching_terms as $t) {
            $stmt_m->execute([
                $t['correct'],
                $t['th'],
                $t['en'],
                $t['zh']
            ]);
        }

        // Seed Matching definitions
        $stmt_d = $db->prepare("INSERT INTO fphy_matching_definitions 
            (chapter_num, letter_key, def_text_th, def_text_en, def_text_zh) 
            VALUES (1, ?, ?, ?, ?)");
        foreach ($matching_defs as $letter => $d) {
            $stmt_d->execute([
                $letter,
                $d['th'],
                $d['en'],
                $d['zh']
            ]);
        }
        $db->commit();
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
}
