<?php
/**
 * View Partial: portal/auth_forms  (Trilingual: th / en / zh)
 * Variables: $error_msg (string), $lang (string)
 */
if (!isset($lang)) $lang = get_current_lang();

$active_tab  = 'login';
$post_action = isset($_POST['action']) ? $_POST['action'] : '';
if ($post_action === 'register' && !empty($error_msg)) $active_tab = 'register';

$t = [
    'th' => [
        'title'         => 'ยินดีต้อนรับสู่ FPHY',
        'subtitle'      => 'ระบบนักศึกษาสำหรับห้องเรียนฟิสิกส์เพื่อชีวิต',
        'tab_login'     => 'เข้าสู่ระบบ',
        'tab_register'  => 'ลงทะเบียนเรียน',
        'lbl_id'        => 'รหัสนักศึกษา',
        'ph_id'         => 'เช่น 691234567',
        'btn_login'     => 'เข้าสู่ระบบห้องเรียน',
        'no_account'    => 'ยังไม่เคยลงทะเบียน?',
        'click_register'=> 'คลิกที่นี่เพื่อลงทะเบียน',
        'lbl_email'     => 'Email (สำหรับส่งรหัสดาวน์โหลด)',
        'ph_email'      => 'example@rbru.ac.th',
        'lbl_name'      => 'ชื่อ-นามสกุล (ภาษาไทย)',
        'ph_name'       => 'เช่น สมชาย ใจดี',
        'lbl_major'     => 'สาขาวิชาที่กำลังศึกษา',
        'major_micro'   => 'จุลชีววิทยา (Microbiology)',
        'major_env'     => 'วิทยาศาสตร์สิ่งแวดล้อม (Environmental Science)',
        'major_home'    => 'คหกรรมศาสตร์ (Home Economics)',
        'major_other'   => 'สาขาวิชาอื่นๆ (Others)',
        'btn_register'  => 'ลงทะเบียนเรียน',
        'have_account'  => 'มีบัญชีแล้ว?',
        'click_login'   => 'คลิกที่นี่เพื่อเข้าสู่ระบบ',
        'toast_ok'      => '<i class="fas fa-check-circle"></i> ลงทะเบียนเรียบร้อยแล้ว ยินดีต้อนรับสู่ระบบ!',
        'lang_label'    => 'ภาษา',
    ],
    'en' => [
        'title'         => 'Welcome to FPHY',
        'subtitle'      => 'Student portal for Physics for Life classroom',
        'tab_login'     => 'Sign In',
        'tab_register'  => 'Register',
        'lbl_id'        => 'Student ID',
        'ph_id'         => 'e.g. 691234567',
        'btn_login'     => 'Sign In to Classroom',
        'no_account'    => 'No account yet?',
        'click_register'=> 'Click here to register',
        'lbl_email'     => 'Email (for download code)',
        'ph_email'      => 'example@rbru.ac.th',
        'lbl_name'      => 'Full Name',
        'ph_name'       => 'e.g. Somchai Jaidee',
        'lbl_major'     => 'Your Major / Program',
        'major_micro'   => 'Microbiology',
        'major_env'     => 'Environmental Science',
        'major_home'    => 'Home Economics',
        'major_other'   => 'Other Programs',
        'btn_register'  => 'Register',
        'have_account'  => 'Already have an account?',
        'click_login'   => 'Click here to sign in',
        'toast_ok'      => '<i class="fas fa-check-circle"></i> Registration successful. Welcome!',
        'lang_label'    => 'Language',
    ],
    'zh' => [
        'title'         => '欢迎来到 FPHY',
        'subtitle'      => '物理学生学习系统',
        'tab_login'     => '登录',
        'tab_register'  => '注册',
        'lbl_id'        => '学号',
        'ph_id'         => '例如：691234567',
        'btn_login'     => '登录课堂',
        'no_account'    => '还没有账户？',
        'click_register'=> '点击这里注册',
        'lbl_email'     => '电子邮件（用于下载码）',
        'ph_email'      => 'example@rbru.ac.th',
        'lbl_name'      => '姓名',
        'ph_name'       => '例如：张三',
        'lbl_major'     => '所学专业',
        'major_micro'   => '微生物学',
        'major_env'     => '环境科学',
        'major_home'    => '家政学',
        'major_other'   => '其他专业',
        'btn_register'  => '注册',
        'have_account'  => '已有账户？',
        'click_login'   => '点击这里登录',
        'toast_ok'      => '<i class="fas fa-check-circle"></i> 注册成功，欢迎！',
        'lang_label'    => '语言',
    ],
];
$s = $t[$lang];
?>

<div class="auth-card">
    <div class="auth-header">
        <i class="fas fa-atom auth-icon"></i>
        <h2><?php echo $s['title']; ?></h2>
        <p><?php echo $s['subtitle']; ?></p>
    </div>

    <!-- Language Switcher (inside card) -->
    <div class="lang-switcher-bar" style="justify-content:center; margin-bottom:16px;">
        <span class="lang-label"><i class="fas fa-globe"></i> <?php echo $s['lang_label']; ?></span>
        <div class="lang-pills">
            <a href="?lang=th" class="lang-pill <?php echo $lang==='th' ? 'active' : ''; ?>">🇹🇭 ไทย</a>
            <a href="?lang=en" class="lang-pill <?php echo $lang==='en' ? 'active' : ''; ?>">🇬🇧 EN</a>
            <a href="?lang=zh" class="lang-pill <?php echo $lang==='zh' ? 'active' : ''; ?>">🇨🇳 中文</a>
        </div>
    </div>

    <?php if (!empty($error_msg)): ?>
    <div class="alert-msg alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo htmlspecialchars($error_msg); ?>
    </div>
    <?php endif; ?>

    <!-- Tab Switcher -->
    <div class="tab-switcher">
        <button class="tab-btn <?php echo ($active_tab=='login')?'active':''; ?>" onclick="switchTab('login')" id="tab-login">
            <i class="fas fa-sign-in-alt"></i> <?php echo $s['tab_login']; ?>
        </button>
        <button class="tab-btn <?php echo ($active_tab=='register')?'active':''; ?>" onclick="switchTab('register')" id="tab-register">
            <i class="fas fa-user-plus"></i> <?php echo $s['tab_register']; ?>
        </button>
    </div>

    <!-- TAB 1: Login -->
    <div id="pane-login" class="tab-pane <?php echo ($active_tab=='login')?'active':''; ?>">
        <form method="POST" action="portal.php?lang=<?php echo $lang; ?>">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> <?php echo $s['lbl_id']; ?></label>
                <input type="text" name="student_id" class="form-control"
                       placeholder="<?php echo $s['ph_id']; ?>" required
                       value="<?php echo htmlspecialchars(isset($_POST['student_id']) ? $_POST['student_id'] : ''); ?>">
            </div>
            <button type="submit" class="btn-submit">
                <i class="fas fa-sign-in-alt"></i> <?php echo $s['btn_login']; ?>
            </button>
        </form>
        <p class="divider-text"><?php echo $s['no_account']; ?> <a onclick="switchTab('register')"><?php echo $s['click_register']; ?></a></p>
    </div>

    <!-- TAB 2: Register -->
    <div id="pane-register" class="tab-pane <?php echo ($active_tab=='register')?'active':''; ?>">
        <form method="POST" action="portal.php?lang=<?php echo $lang; ?>">
            <input type="hidden" name="action" value="register">
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> <?php echo $s['lbl_id']; ?></label>
                <input type="text" name="student_id" class="form-control"
                       placeholder="<?php echo $s['ph_id']; ?>" required
                       value="<?php echo htmlspecialchars(isset($_POST['student_id']) ? $_POST['student_id'] : ''); ?>">
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> <?php echo $s['lbl_email']; ?></label>
                <input type="email" name="email" class="form-control"
                       placeholder="<?php echo $s['ph_email']; ?>" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-user"></i> <?php echo $s['lbl_name']; ?></label>
                <input type="text" name="student_name" class="form-control"
                       placeholder="<?php echo $s['ph_name']; ?>" required
                       value="<?php echo htmlspecialchars(isset($_POST['student_name']) ? $_POST['student_name'] : ''); ?>">
            </div>
            <div class="form-group">
                <label><i class="fas fa-university"></i> <?php echo $s['lbl_major']; ?></label>
                <select name="major" class="form-control" required>
                    <option value="microbiology"><?php echo $s['major_micro']; ?></option>
                    <option value="environment"><?php echo $s['major_env']; ?></option>
                    <option value="homeeco"><?php echo $s['major_home']; ?></option>
                    <option value="other"><?php echo $s['major_other']; ?></option>
                </select>
            </div>
            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> <?php echo $s['btn_register']; ?>
            </button>
        </form>
        <p class="divider-text"><?php echo $s['have_account']; ?> <a onclick="switchTab('login')"><?php echo $s['click_login']; ?></a></p>
    </div>
</div>

<script>
function switchTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    document.querySelectorAll('.tab-pane').forEach(pane => {
        pane.classList.remove('active');
        pane.style.opacity = '0';
    });
    const pane = document.getElementById('pane-' + tab);
    pane.classList.add('active');
    setTimeout(() => { pane.style.opacity = '1'; pane.style.transition = 'opacity 0.3s ease'; }, 10);
}

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'registered'): ?>
window.onload = function() {
    const toast = document.createElement('div');
    toast.innerHTML = '<?php echo addslashes($s['toast_ok']); ?>';
    toast.style.cssText = 'position:fixed;top:100px;left:50%;transform:translateX(-50%);background:rgba(76,175,80,0.95);color:white;padding:14px 24px;border-radius:12px;font-family:Prompt,sans-serif;font-size:0.95rem;z-index:9999;display:flex;align-items:center;gap:10px;box-shadow:0 5px 20px rgba(0,0,0,0.4);';
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.transition = 'opacity 0.5s'; toast.style.opacity = '0'; setTimeout(() => toast.remove(), 500); }, 3000);
};
<?php endif; ?>
</script>
