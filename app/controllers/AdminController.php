<?php
/**
 * AdminController - Handles administration tasks, student database CRUD, and authorization
 */
class AdminController {
    public $is_admin      = false;
    public $tab           = 'dashboard';
    public $students      = array();
    public $login_error   = null;
    public $pwd_error     = null;
    public $download_code = '';
    public $toast         = null; // ['type'=>'success|error', 'msg'=>'...']

    private $major_colors = array(
        'microbiology' => '#4CAF50',
        'environment'  => '#2196F3',
        'homeeco'      => '#9C27B0',
        'other'        => '#FF9800'
    );
    public $major_names = array(
        'microbiology' => 'จุลชีววิทยา',
        'environment'  => 'วิทยาศาสตร์สิ่งแวดล้อม',
        'homeeco'      => 'คหกรรมศาสตร์',
        'other'        => 'อื่นๆ'
    );

    public function handleRequest() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // ── Flash Toast from session ──────────────────────────
        if (isset($_SESSION['admin_toast'])) {
            $this->toast = $_SESSION['admin_toast'];
            unset($_SESSION['admin_toast']);
        }

        // 1. Handle Logout
        if (isset($_GET['action']) && $_GET['action'] === 'logout') {
            session_destroy();
            redirect('admin.php');
        }

        // 2. Handle Login POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
            $pass = isset($_POST['password']) ? $_POST['password'] : '';
            $hash = get_admin_password_hash();
            if (password_verify($pass, $hash)) {
                $_SESSION['admin_logged_in'] = true;
                redirect('admin.php');
            } else {
                $this->login_error = "รหัสผ่านไม่ถูกต้อง";
            }
        }

        $this->is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

        // 3. Load students database
        $this->students = get_students();

        // 4. Load download code
        $this->download_code = get_download_code();

        // 5. Handle Authenticated Post Actions
        if ($this->is_admin && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = isset($_POST['action']) ? $_POST['action'] : '';

            if ($action === 'add_student') {
                $new_id    = htmlspecialchars(trim($_POST['student_id']));
                $new_name  = htmlspecialchars(trim($_POST['student_name']));
                $new_major = htmlspecialchars($_POST['major']);
                $new_email = htmlspecialchars(trim(isset($_POST['student_email']) ? $_POST['student_email'] : ''));

                $db = get_db_connection();
                $stmt = $db->prepare("SELECT id FROM fphy_students WHERE id = ?");
                $stmt->execute([$new_id]);
                
                if (!$stmt->fetch()) {
                    $stmt = $db->prepare("INSERT INTO fphy_students (id, name, email, major, created_at) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$new_id, $new_name, $new_email ?: null, $new_major, date('Y-m-d H:i:s')]);
                    $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'เพิ่มข้อมูลนักศึกษาสำเร็จ!'];
                } else {
                    $_SESSION['admin_toast'] = ['type' => 'error', 'msg' => 'รหัสนักศึกษานี้มีอยู่แล้ว'];
                }
                redirect('admin.php?tab=students');

            } elseif ($action === 'edit_student') {
                $edit_id   = isset($_POST['student_id'])    ? htmlspecialchars(trim($_POST['student_id']))    : '';
                $edit_name = isset($_POST['student_name'])  ? htmlspecialchars(trim($_POST['student_name']))  : '';
                $edit_maj  = isset($_POST['major'])         ? htmlspecialchars($_POST['major'])               : 'other';
                $edit_email= isset($_POST['student_email']) ? htmlspecialchars(trim($_POST['student_email'])) : '';
                if ($edit_id && $edit_name) {
                    update_student($edit_id, $edit_name, $edit_maj, $edit_email);
                    $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'แก้ไขข้อมูลนักศึกษาสำเร็จ!'];
                }
                redirect('admin.php?tab=students');

            } elseif ($action === 'delete_student') {
                $del_id = isset($_POST['student_id']) ? $_POST['student_id'] : '';
                $db = get_db_connection();
                $stmt = $db->prepare("DELETE FROM fphy_students WHERE id = ?");
                $stmt->execute([$del_id]);
                $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'ลบข้อมูลนักศึกษาสำเร็จ'];
                redirect('admin.php?tab=students');

            } elseif ($action === 'reset_progress') {
                $reset_id = isset($_POST['student_id']) ? htmlspecialchars(trim($_POST['student_id'])) : '';
                if ($reset_id) {
                    reset_student_progress($reset_id);
                    $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => "รีเซ็ตความก้าวหน้าของ $reset_id สำเร็จ"];
                }
                redirect('admin.php?tab=labs');

            } elseif ($action === 'change_admin_password') {
                $old_pass     = isset($_POST['old_password'])     ? $_POST['old_password']     : '';
                $new_pass     = isset($_POST['new_password'])     ? $_POST['new_password']     : '';
                $confirm_pass = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
                $hash = get_admin_password_hash();
                if (password_verify($old_pass, $hash)) {
                    if ($new_pass === $confirm_pass) {
                        if (strlen($new_pass) >= 6) {
                            update_admin_password($new_pass);
                            $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'เปลี่ยนรหัสผ่านสำเร็จ!'];
                            redirect('admin.php?tab=settings');
                        } else {
                            $this->pwd_error = "รหัสผ่านใหม่ต้องมีความยาวอย่างน้อย 6 ตัวอักษร";
                        }
                    } else {
                        $this->pwd_error = "รหัสผ่านใหม่และการยืนยันไม่ตรงกัน";
                    }
                } else {
                    $this->pwd_error = "รหัสผ่านเดิมไม่ถูกต้อง";
                }

            } elseif ($action === 'update_download_code') {
                $new_code = isset($_POST['download_code']) ? strtoupper(trim($_POST['download_code'])) : '';
                if (strlen($new_code) >= 4) {
                    update_download_code($new_code);
                    $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => "อัพเดทรหัสดาวน์โหลดเป็น \"$new_code\" สำเร็จ!"];
                } else {
                    $_SESSION['admin_toast'] = ['type' => 'error', 'msg' => 'รหัสดาวน์โหลดต้องมีอย่างน้อย 4 ตัวอักษร'];
                }
                redirect('admin.php?tab=settings');

            } elseif ($action === 'grade_submission') {
                $sub_id   = (int)(isset($_POST['submission_id']) ? $_POST['submission_id'] : 0);
                $score    = (int)(isset($_POST['score'])         ? $_POST['score']         : 0);
                $feedback = htmlspecialchars(isset($_POST['feedback']) ? $_POST['feedback'] : '');
                grade_quiz($sub_id, $score, $feedback);
                $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'บันทึกผลการตรวจสำเร็จ!'];
                redirect('admin.php?tab=quizzes');

            } elseif ($action === 'add_assignment_topic') {
                $title       = htmlspecialchars(trim($_POST['title']));
                $description = htmlspecialchars(trim($_POST['description']));
                $due_date    = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
                if (!empty($title)) {
                    add_assignment_topic($title, $description, $due_date);
                    $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'เพิ่มหัวข้องานสำเร็จ!'];
                }
                redirect('admin.php?tab=assignments');

            } elseif ($action === 'edit_assignment_topic') {
                $topic_id    = (int)$_POST['topic_id'];
                $title       = htmlspecialchars(trim($_POST['title']));
                $description = htmlspecialchars(trim($_POST['description']));
                $due_date    = !empty($_POST['due_date']) ? $_POST['due_date'] : null;
                if (!empty($title) && $topic_id > 0) {
                    update_assignment_topic($topic_id, $title, $description, $due_date);
                    $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'อัปเดตหัวข้องานสำเร็จ!'];
                }
                redirect('admin.php?tab=assignments');

            } elseif ($action === 'delete_assignment_topic') {
                $topic_id = (int)$_POST['topic_id'];
                delete_assignment_topic($topic_id);
                $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'ลบหัวข้องานสำเร็จ'];
                redirect('admin.php?tab=assignments');

            } elseif ($action === 'grade_assignment') {
                $submission_id = (int)$_POST['submission_id'];
                $score         = (int)$_POST['score'];
                $feedback      = htmlspecialchars(trim($_POST['feedback']));
                grade_assignment($submission_id, $score, $feedback);
                $_SESSION['admin_toast'] = ['type' => 'success', 'msg' => 'ให้คะแนนงานสำเร็จ!'];
                redirect('admin.php?tab=assignments');
            }
        }

        // 6. Select tab
        $this->tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
    }

    public function getUniqueMajorsCount() {
        return count(array_unique(array_column($this->students, 'major')));
    }
}
