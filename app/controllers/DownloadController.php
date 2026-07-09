<?php
/**
 * Controller: DownloadController
 * Handles textbook download verification logic for FPHY 2569
 */

class DownloadController {
    public $error = '';
    public $success = false;
    public $REGISTERED_CODES = [
        'FPHY2569'  => 'นักศึกษาทั่วไป (รหัสกลุ่มรายวิชา)',
        'MICRO01'   => 'กลุ่มจุลชีววิทยา',
        'ENV01'     => 'กลุ่มวิทยาศาสตร์สิ่งแวดล้อม',
        'HOME01'    => 'กลุ่มคหกรรมศาสตร์',
        'STUDENT'   => 'นักศึกษาทั่วไป',
    ];

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_code = strtoupper(trim(isset($_POST['student_code']) ? $_POST['student_code'] : ''));
            $students = get_students();
            $found = null;

            // 1. Check static group codes
            if (isset($this->REGISTERED_CODES[$student_code])) {
                $found = [
                    'id' => $student_code,
                    'name' => $this->REGISTERED_CODES[$student_code],
                    'code_expires_at' => date('Y-m-d H:i:s', strtotime('+10 years'))
                ];
            } else {
                // 2. Check active session student matching access code
                $session_student_id = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : '';
                if ($session_student_id) {
                    foreach ($students as $s) {
                        if ($s['id'] === $session_student_id && strtoupper($s['access_code']) === $student_code) {
                            $found = $s;
                            break;
                        }
                    }
                }

                // 3. Fallback: Search all students matching access code
                if (!$found) {
                    foreach ($students as $s) {
                        if (strtoupper($s['access_code']) === $student_code) {
                            $found = $s;
                            break;
                        }
                    }
                }
            }

            if (!$found) {
                $this->error = 'รหัสเข้าถึงไม่ถูกต้อง หรือหมดอายุแล้ว';
            } else {
                // Check expiration
                $now = new DateTime();
                $exp = DateTime::createFromFormat('Y-m-d H:i:s', $found['code_expires_at']);
                if ($now > $exp) {
                    $this->error = 'รหัสเข้าถึงหมดอายุแล้ว';
                } else {
                    // Serve PDF
                    $pdf_path = BASE_PATH . 'exports/pdf/physics_textbook_complete.pdf';
                    if (!file_exists($pdf_path)) {
                        $pdf_path = BASE_PATH . 'physics_textbook_final.pdf';
                    }

                    if (!file_exists($pdf_path)) {
                        $this->error = 'ขณะนี้ไฟล์เอกสารยังไม่พร้อม กรุณาติดต่ออาจารย์ผู้สอน';
                    } else {
                        // Log successful download
                        error_log("[Download Gate] Download by student: " . $found['id'] . " ({$found['name']}) IP: " . $_SERVER['REMOTE_ADDR']);
                        header('Content-Type: application/pdf');
                        header('Content-Disposition: attachment; filename="Physics_Fundamental_AI_2026.pdf"');
                        header('Content-Length: ' . filesize($pdf_path));
                        header('Cache-Control: no-cache, must-revalidate');
                        header('Pragma: no-cache');
                        readfile($pdf_path);
                        exit;
                    }
                }
            }
        }
    }
}
