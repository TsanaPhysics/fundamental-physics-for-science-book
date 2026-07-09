<?php
/**
 * Controller: PortalController
 * Handles login, registration, and logout logic for FPHY 2569 Student Portal
 */

class PortalController {
    public $error_msg = '';
    public $is_logged_in = false;
    public $student_name = '';
    public $student_id = '';
    public $major = '';
    public $theme_color = '#FF6B00';
    public $completed_count = 0;

    private $major_colors = [
        'microbiology' => '#4CAF50',
        'environment'  => '#2196F3',
        'homeeco'      => '#9C27B0',
        'other'        => '#FF9800'
    ];

    public function handleRequest() {
        // Handle Logout
        if (isset($_GET['action']) && $_GET['action'] === 'logout') {
            session_destroy();
            redirect('portal.php');
        }

        // Handle POST Authentication Requests
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = isset($_POST['action']) ? $_POST['action'] : '';
            $student_id = htmlspecialchars(trim(isset($_POST['student_id']) ? $_POST['student_id'] : ''));
            $students = get_students();

            if ($action === 'login') {
                $db = get_db_connection();
                $stmt = $db->prepare("SELECT * FROM fphy_students WHERE id = ?");
                $stmt->execute([$student_id]);
                $found = $stmt->fetch();
                
                if ($found) {
                    $_SESSION['student_id']   = $found['id'];
                    $_SESSION['student_name'] = $found['name'];
                    $_SESSION['major']        = $found['major'];
                    redirect('portal.php');
                } else {
                    $this->error_msg = "ไม่พบรหัสนักศึกษานี้ในระบบ โปรดลงทะเบียนเรียนก่อน";
                }
            } 
            elseif ($action === 'register') {
                $student_name = htmlspecialchars(trim(isset($_POST['student_name']) ? $_POST['student_name'] : ''));
                $email = filter_var(isset($_POST['email']) ? $_POST['email'] : '', FILTER_VALIDATE_EMAIL);
                $major = htmlspecialchars(trim(isset($_POST['major']) ? $_POST['major'] : 'other'));
                $db = get_db_connection();
                $stmt = $db->prepare("SELECT id FROM fphy_students WHERE id = ?");
                $stmt->execute([$student_id]);
                $exists = $stmt->fetch();
                
                if ($exists) {
                    $this->error_msg = "รหัสนักศึกษานี้ลงทะเบียนเรียบร้อยแล้ว กรุณาเข้าสู่ระบบ";
                } else {
                    $access_code = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
                    $expires_at = date('Y-m-d H:i:s', strtotime('+2 days'));
                    
                    $stmt = $db->prepare("INSERT INTO fphy_students (id, name, email, major, access_code, code_expires_at, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$student_id, $student_name, $email ?: null, $major, $access_code, $expires_at, date('Y-m-d H:i:s')]);
                    
                    // Email Notification Logic
                    $_mailer_available = file_exists(BASE_PATH . 'vendor/autoload.php');
                    if ($email && $_mailer_available && FEATURE_EMAIL_NOTIFY) {
                        try {
                            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                            $mail->isSMTP();
                            $mail->Host       = MAIL_HOST;
                            $mail->SMTPAuth   = true;
                            $mail->Username   = MAIL_FROM;
                            $mail->Password   = MAIL_PASS;
                            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                            $mail->Port       = MAIL_PORT;
                            $mail->CharSet    = 'UTF-8';
                            $mail->setFrom($mail->Username, 'FPHY 2569');
                            $mail->addAddress($email, $student_name);
                            $mail->Subject = 'รหัสเข้าถึงตำราเรียนของคุณ | FPHY 2569';
                            $mail->Body    = "สวัสดี {$student_name},\n\nรหัสเข้าถึงตำราเรียนของคุณคือ: {$access_code}\nรหัสนี้ใช้ได้ถึง: {$expires_at}\n\nขอให้สนุกกับการเรียน!\n— ผศ.ดร.ชีวะ ทัศนา";
                            $mail->send();
                        } catch (Exception $e) {
                            error_log('[FPHY Portal] Email send failed: ' . $e->getMessage());
                        }
                    }

                    $_SESSION['student_id']   = $student_id;
                    $_SESSION['student_name'] = $student_name;
                    $_SESSION['major']        = $major;
                    redirect('portal.php?msg=registered');
                }
            }
        }

        // Set state variables
        $this->is_logged_in = isset($_SESSION['student_id']) && !empty($_SESSION['student_id']);
        $this->student_name = isset($_SESSION['student_name']) ? $_SESSION['student_name'] : '';
        $this->student_id   = isset($_SESSION['student_id'])   ? $_SESSION['student_id']   : '';
        $this->major        = isset($_SESSION['major'])        ? $_SESSION['major']        : '';
        $this->theme_color  = $this->is_logged_in ? (isset($this->major_colors[$this->major]) ? $this->major_colors[$this->major] : '#FF6B00') : '#FF6B00';
        if ($this->is_logged_in) {
            $this->completed_count = count(get_student_progress($this->student_id));
            
            // Initialize quiz session if user is visiting the quiz page
            if (isset($_GET['page']) && $_GET['page'] === 'quiz') {
                $ch_num = (int)(isset($_GET['ch']) ? $_GET['ch'] : 1);
                if ($ch_num >= 1 && $ch_num <= 12) {
                    $this->getOrInitQuiz($ch_num);
                }
            }
            
            // Handle quiz submission POST
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_quiz') {
                $ch_num = (int)(isset($_POST['chapter_num']) ? $_POST['chapter_num'] : 0);
                $answers = isset($_POST['answers']) ? $_POST['answers'] : array();
                
                $score = null;
                $feedback = null;
                
                $session_key = 'quiz_ch_' . $ch_num;
                $quiz = isset($_SESSION[$session_key]) ? $_SESSION[$session_key] : $this->getOrInitQuiz($ch_num);
                
                if ($quiz) {
                    $mcq_score = 0;
                    $matching_score = 0;
                    
                    $sub_mcq = isset($answers['mcq']) ? $answers['mcq'] : array();
                    $sub_matching = isset($answers['matching']) ? $answers['matching'] : array();
                    
                    // Grade MCQ
                    foreach ($quiz['mcq'] as $q) {
                        $q_id = $q['id'];
                        $ans = isset($sub_mcq[$q_id]) ? strtoupper(trim($sub_mcq[$q_id])) : '';
                        if ($ans === strtoupper(trim($q['correct_answer']))) {
                            $mcq_score++;
                        }
                    }
                    
                    // Grade Matching
                    foreach ($quiz['matching_terms'] as $t) {
                        $t_id = $t['id'];
                        $ans = isset($sub_matching[$t_id]) ? strtoupper(trim($sub_matching[$t_id])) : '';
                        if ($ans === strtoupper(trim($t['correct_answer']))) {
                            $matching_score++;
                        }
                    }
                    
                    $score = $mcq_score + $matching_score;
                    $feedback = sprintf(
                        "ตรวจคำตอบอัตโนมัติ: แบบเลือกตอบ 4 ตัวเลือก ได้ %d/10 คะแนน, แบบจับคู่ ได้ %d/10 คะแนน. คะแนนรวมทั้งหมด %d/20 คะแนน.",
                        $mcq_score,
                        $matching_score,
                        $score
                    );
                }
                
                submit_quiz($this->student_id, $ch_num, $answers, $score, $feedback);
                redirect('portal.php?page=quiz&ch=' . $ch_num . '&msg=submitted');
            }

            // Handle assignment submission POST
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_assignment') {
                $topic_id = (int)(isset($_POST['topic_id']) ? $_POST['topic_id'] : 0);
                
                if ($topic_id > 0 && isset($_FILES['assignment_file'])) {
                    $file = $_FILES['assignment_file'];
                    
                    if ($file['error'] !== UPLOAD_ERR_OK) {
                        $this->error_msg = "เกิดข้อผิดพลาดในการอัปโหลดไฟล์ (รหัส: " . $file['error'] . ")";
                    } else {
                        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                        $mime_type = mime_content_type($file['tmp_name']);
                        
                        if ($file_ext !== 'pdf' || $mime_type !== 'application/pdf') {
                            $this->error_msg = "รองรับเฉพาะไฟล์ PDF (.pdf) เท่านั้น";
                        } elseif ($file['size'] > 15 * 1024 * 1024) { // 15MB limit
                            $this->error_msg = "ไฟล์ต้องมีขนาดไม่เกิน 15MB";
                        } else {
                            $upload_dir = BASE_PATH . 'uploads/assignments/';
                            if (!file_exists($upload_dir)) {
                                mkdir($upload_dir, 0755, true);
                            }
                            
                            $clean_student_id = preg_replace('/[^a-zA-Z0-9_\-]/', '', $this->student_id);
                            $filename = $clean_student_id . '_' . $topic_id . '_' . time() . '.pdf';
                            $relative_path = 'uploads/assignments/' . $filename;
                            $destination = BASE_PATH . $relative_path;
                            
                            if (move_uploaded_file($file['tmp_name'], $destination)) {
                                if (submit_assignment($this->student_id, $topic_id, $relative_path)) {
                                    redirect('portal.php?page=assignments&msg=submitted');
                                } else {
                                    $this->error_msg = "เกิดข้อผิดพลาดในการบันทึกข้อมูลลงฐานข้อมูล";
                                }
                            } else {
                                $this->error_msg = "ไม่สามารถบันทึกไฟล์ลงบนเซิร์ฟเวอร์ได้";
                            }
                        }
                    }
                } else {
                    $this->error_msg = "กรุณาเลือกไฟล์ PDF และระบุหัวข้อส่งงาน";
                }
            }
        }
    }

    /**
     * Loads the quiz from database, shuffles questions and options, and saves to session.
     * Keeps shuffling locked for the active session.
     */
    public function getOrInitQuiz($ch_num) {
        $session_key = 'quiz_ch_' . $ch_num;
        if (isset($_SESSION[$session_key]) && !empty($_SESSION[$session_key])) {
            return $_SESSION[$session_key];
        }

        try {
            $db = get_db_connection();
        } catch (Exception $e) {
            error_log('[FPHY Portal] getOrInitQuiz db connection error: ' . $e->getMessage());
            return null;
        }

        // Fetch MCQs
        $stmt = $db->prepare("SELECT * FROM fphy_questions WHERE chapter_num = ? AND question_type = 'mcq'");
        $stmt->execute(array($ch_num));
        $mcqs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Matching Terms
        $stmt = $db->prepare("SELECT * FROM fphy_questions WHERE chapter_num = ? AND question_type = 'matching'");
        $stmt->execute(array($ch_num));
        $matching_terms = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch Matching Definitions
        $stmt = $db->prepare("SELECT * FROM fphy_matching_definitions WHERE chapter_num = ?");
        $stmt->execute(array($ch_num));
        $matching_defs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // If no questions found in the database, return null to fall back to the text reflections
        if (empty($mcqs) && empty($matching_terms)) {
            return null;
        }

        // 1. Shuffle and map MCQ Options (Language-consistent)
        $shuffled_mcqs = array();
        foreach ($mcqs as $q) {
            $opts_th = json_decode($q['options_th'], true) ?: array();
            $opts_en = json_decode($q['options_en'], true) ?: array();
            $opts_zh = json_decode($q['options_zh'], true) ?: array();

            // Find correct option text
            $orig_correct = $q['correct_answer'];
            $correct_txt_th = isset($opts_th[$orig_correct]) ? $opts_th[$orig_correct] : '';
            $correct_txt_en = isset($opts_en[$orig_correct]) ? $opts_en[$orig_correct] : '';
            $correct_txt_zh = isset($opts_zh[$orig_correct]) ? $opts_zh[$orig_correct] : '';

            // Pair options to shuffle consistently across translations
            $pairs = array();
            foreach (array('A', 'B', 'C', 'D') as $k) {
                if (isset($opts_th[$k])) {
                    $pairs[] = array(
                        'th' => $opts_th[$k],
                        'en' => isset($opts_en[$k]) ? $opts_en[$k] : '',
                        'zh' => isset($opts_zh[$k]) ? $opts_zh[$k] : ''
                    );
                }
            }

            // Shuffle pairs deterministically
            deterministic_shuffle($pairs, $this->student_id . '_' . $ch_num . '_mcq_opts_' . $q['id']);

            // Reconstruct shuffled options and find new correct letter key
            $new_opts_th = array();
            $new_opts_en = array();
            $new_opts_zh = array();
            $new_correct = '';

            foreach ($pairs as $index => $p) {
                $key = chr(65 + $index); // A, B, C, D
                $new_opts_th[$key] = $p['th'];
                $new_opts_en[$key] = $p['en'];
                $new_opts_zh[$key] = $p['zh'];
                if ($p['th'] === $correct_txt_th) {
                    $new_correct = $key;
                }
            }

            $shuffled_mcqs[] = array(
                'id' => (int)$q['id'],
                'q_th' => $q['question_text_th'],
                'q_en' => $q['question_text_en'],
                'q_zh' => $q['question_text_zh'],
                'correct_answer' => $new_correct,
                'options' => array(
                    'th' => $new_opts_th,
                    'en' => $new_opts_en,
                    'zh' => $new_opts_zh
                )
            );
        }

        // Shuffle MCQ questions order deterministically
        deterministic_shuffle($shuffled_mcqs, $this->student_id . '_' . $ch_num . '_mcq_order');

        // 2. Shuffle and map Matching Definitions deterministically
        $shuffled_defs = $matching_defs;
        deterministic_shuffle($shuffled_defs, $this->student_id . '_' . $ch_num . '_match_defs');

        $new_defs = array();
        $letter_mapping = array(); // Maps original letter -> new letter (A-J)
        foreach ($shuffled_defs as $index => $def) {
            $new_letter = chr(65 + $index); // A through J
            $letter_mapping[$def['letter_key']] = $new_letter;
            $new_defs[$new_letter] = array(
                'th' => $def['def_text_th'],
                'en' => $def['def_text_en'],
                'zh' => $def['def_text_zh']
            );
        }

        // 3. Shuffle and map Matching Terms deterministically
        $shuffled_terms = array();
        foreach ($matching_terms as $t) {
            $orig_correct = $t['correct_answer'];
            $new_correct = isset($letter_mapping[$orig_correct]) ? $letter_mapping[$orig_correct] : '';

            $shuffled_terms[] = array(
                'id' => (int)$t['id'],
                'text_th' => $t['question_text_th'],
                'text_en' => $t['question_text_en'],
                'text_zh' => $t['question_text_zh'],
                'correct_answer' => $new_correct
            );
        }
        deterministic_shuffle($shuffled_terms, $this->student_id . '_' . $ch_num . '_match_terms');

        $quiz_session = array(
            'mcq' => $shuffled_mcqs,
            'matching_terms' => $shuffled_terms,
            'matching_defs' => $new_defs
        );

        $_SESSION[$session_key] = $quiz_session;
        return $quiz_session;
    }
}

