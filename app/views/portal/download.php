<?php
/**
 * View: portal/download
 * Textbook download page layout
 * Variables: $controller (DownloadController)
 */
$error = $controller->error;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <?php include_partial('head', [
        'title' => 'ดาวน์โหลดเอกสารคำสอน | ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์',
        'extra_css' => 'portal.css'
    ]); ?>
</head>
<body>

    <div class="download-card">
        <div class="pdf-icon-wrap">
            <i class="fas fa-file-pdf"></i>
        </div>

        <div class="card-tag"><i class="fas fa-lock"></i> &nbsp;สำหรับนักศึกษาที่ลงทะเบียน</div>

        <h1 class="card-title">ดาวน์โหลดเอกสารคำสอน</h1>
        <p class="card-subtitle">
            ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์<br>
            <span style="color: #64748b;">ผศ.ดร.ชีวะ ทัศนา &nbsp;|&nbsp; คณะวิทยาศาสตร์และเทคโนโลยี</span>
        </p>

        <div class="meta-row">
            <div class="meta-item">
                <i class="fas fa-file-pdf"></i>
                <span>PDF &nbsp;~85 MB</span>
            </div>
            <div class="meta-item">
                <i class="fas fa-layer-group"></i>
                <span>12 บท &nbsp;|&nbsp; ครบ A4</span>
            </div>
            <div class="meta-item">
                <i class="fas fa-calendar-alt"></i>
                <span>ปีการศึกษา 2569</span>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-msg">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="download-form">
            <div class="form-group">
                <label for="student_code">
                    <i class="fas fa-key"></i>รหัสสำหรับนักศึกษา (Student Access Code)
                </label>
                <input
                    type="text"
                    id="student_code"
                    name="student_code"
                    class="form-input"
                    placeholder="กรอกรหัสที่ได้รับจากอาจารย์ผู้สอน"
                    maxlength="20"
                    autocomplete="off"
                    required
                >
            </div>

            <button type="submit" class="btn-download" id="submit-btn">
                <i class="fas fa-download"></i>
                <span>ดาวน์โหลดเอกสาร PDF</span>
            </button>
        </form>

        <div class="warning-note">
            <i class="fas fa-shield-alt"></i>
            <strong>ข้อกำหนดการใช้งาน:</strong> เอกสารฉบับนี้ได้รับการคุ้มครองตามกฎหมายลิขสิทธิ์
            ห้ามทำซ้ำ ดัดแปลง หรือเผยแพร่โดยไม่ได้รับอนุญาต
            สำหรับนักศึกษาที่ลงทะเบียนเรียนรายวิชาเท่านั้น
            &nbsp;© 2569 ผศ.ดร.ชีวะ ทัศนา
        </div>
    </div>

    <a href="index.php" class="back-link">
        <i class="fas fa-arrow-left"></i> กลับหน้าหลัก
    </a>

    <script>
        document.getElementById('download-form').addEventListener('submit', function() {
            const btn = document.getElementById('submit-btn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>กำลังตรวจสอบ...</span>';
            btn.style.opacity = '0.8';
            btn.style.cursor = 'not-allowed';
        });

        document.getElementById('student_code').addEventListener('input', function() {
            const pos = this.selectionStart;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(pos, pos);
        });
    </script>
    <?php include_once BASE_PATH . 'includes/mobile_nav.php'; ?>

</body>
</html>
