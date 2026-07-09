<?php
/**
 * Partial: home_footer
 */
?>
<footer class="site-footer">
    <div class="footer-main">

        <!-- Column 1: Brand & Contact -->
        <div class="footer-brand">
            <a href="index.php" class="footer-logo">
                <i class="fas fa-atom"></i>
                <span>FPHY <span style="color:var(--primary)">2569</span></span>
            </a>

            <div class="footer-status-pill">
                <span class="status-dot"></span>
                Online &amp; Syncing
            </div>

            <p>ศูนย์กลางการเรียนรู้ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์ สำหรับนักศึกษาสาขาจุลชีววิทยา วิทยาศาสตร์สิ่งแวดล้อม คหกรรมศาสตร์ และสาขาอื่นๆ ที่สนใจ</p>

            <!-- Social Icons -->
            <div class="footer-social">
                <a href="https://scicenter.rbru.ac.th/" target="_blank" class="social-icon" title="Science Center RBRU">
                    <i class="fas fa-globe"></i>
                </a>
                <a href="tel:0937422654" class="social-icon" title="โทรศัพท์">
                    <i class="fas fa-phone"></i>
                </a>
                <a href="mailto:cheewa@rbru.ac.th" class="social-icon" title="อีเมล">
                    <i class="fas fa-envelope"></i>
                </a>
                <a href="../AR_Physics/index.php" target="_blank" class="social-icon" title="Virtual AR Lab">
                    <i class="fas fa-vr-cardboard"></i>
                </a>
            </div>

            <!-- Contact Info -->
            <div style="margin-top: 22px;">
                <div class="footer-contact-row">
                    <i class="fas fa-user-tie"></i>
                    <span>ผศ.ดร.ชีวะ ทัศนา</span>
                </div>
                <div class="footer-contact-row">
                    <i class="fas fa-phone"></i>
                    <a href="tel:0937422654">093-742-2654</a>
                </div>
                <div class="footer-contact-row">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:cheewa@rbru.ac.th">cheewa@rbru.ac.th</a>
                </div>
            </div>
        </div>

        <!-- Column 2: Navigation -->
        <div class="footer-col">
            <h4>เมนูการใช้งาน</h4>
            <ul>
                <li><a href="index.php"><i class="fas fa-chevron-right"></i>หน้าแรก (Home)</a></li>
                <li><a href="read.php?ch=1"><i class="fas fa-chevron-right"></i>เริ่มต้นอ่านบทเรียน</a></li>
                <li><a href="download.php"><i class="fas fa-chevron-right"></i>ดาวน์โหลด PDF</a></li>
                <li><a href="../AR_Physics/index.php" target="_blank"><i class="fas fa-chevron-right"></i>Virtual AR Lab</a></li>
                <li><a href="index.php#integration-desk"><i class="fas fa-chevron-right"></i>โต๊ะบูรณาการข้ามสาขา</a></li>
                <li><a href="read.php?ch=1" ><i class="fas fa-chevron-right"></i>บทที่ 1 — การวัดและหน่วย</a></li>
                <li><a href="read.php?ch=9"><i class="fas fa-chevron-right"></i>บทที่ 9 — อุณหพลศาสตร์</a></li>
                <li><a href="read.php?ch=12"><i class="fas fa-chevron-right"></i>บทที่ 12 — ฟิสิกส์สมัยใหม่</a></li>
            </ul>
        </div>

        <!-- Column 3: Disciplines -->
        <div class="footer-col">
            <h4>สาขาวิชาที่เกี่ยวข้อง</h4>
            <ul>
                <li><a href="index.php"><i class="fas fa-microscope" style="color:#4CAF50"></i>จุลชีววิทยา</a></li>
                <li><a href="index.php"><i class="fas fa-leaf" style="color:#2196F3"></i>วิทยาศาสตร์สิ่งแวดล้อม</a></li>
                <li><a href="index.php"><i class="fas fa-utensils" style="color:#9C27B0"></i>คหกรรมศาสตร์</a></li>
                <li><a href="index.php"><i class="fas fa-dna"></i>ชีวเคมีและเทคนิคการแพทย์</a></li>
                <li><a href="index.php"><i class="fas fa-seedling"></i>เกษตรศาสตร์และวิทยาศาสตร์</a></li>
            </ul>

            <h4 style="margin-top: 24px;">เอกสารดาวน์โหลด</h4>
            <ul>
                <li>
                    <a href="download.php">
                        <i class="fas fa-file-pdf" style="color: #e53935;"></i>
                        เอกสารคำสอน (PDF, 85 MB)
                    </a>
                </li>
            </ul>
        </div>

        <!-- Column 4: Location Map -->
        <div class="footer-col">
            <h4>📍 สถานที่ตั้ง</h4>
            <div class="footer-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.0!2d102.1024!3d12.6785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3102b3e1b1111111%3A0x0!2z4Lih4Li54LiZ4Lij4LmM4Lib4Li14LiiIOC4oOC4seC4meC4rOC4o-C4seC4geC4q-C4oQ!5e0!3m2!1sth!2sth!4v1234567890"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="ที่ตั้งมหาวิทยาลัยราชภัฏรำไพพรรณี"
                ></iframe>
                <div class="footer-map-label">
                    <i class="fas fa-map-marker-alt"></i>
                    มหาวิทยาลัยราชภัฏรำไพพรรณี จ.จันทบุรี
                </div>
            </div>

            <div style="margin-top: 16px;">
                <div class="footer-contact-row">
                    <i class="fas fa-building"></i>
                    <span>คณะวิทยาศาสตร์และเทคโนโลยี</span>
                </div>
                <div class="footer-contact-row">
                    <i class="fas fa-map-pin"></i>
                    <span>เลขที่ 41 ม.5 ต.ท่าช้าง อ.เมือง จ.จันทบุรี 22000</span>
                </div>
                <div class="footer-contact-row">
                    <i class="fas fa-globe"></i>
                    <a href="https://www.rbru.ac.th" target="_blank">www.rbru.ac.th</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Divider -->
    <hr class="footer-divider">

    <!-- Bottom Copyright Bar -->
    <div class="footer-bottom">
        <div class="footer-bottom-left">
            &copy; 2569 เอกสารคำสอนอิเล็กทรอนิกส์ (Smart Academic Document) —
            <a href="https://www.rbru.ac.th" target="_blank">มหาวิทยาลัยราชภัฏรำไพพรรณี</a>
            &nbsp;|&nbsp; จัดทำโดย <strong style="color: var(--primary);">ผศ.ดร.ชีวะ ทัศนา</strong>
            &nbsp;|&nbsp; All Rights Reserved. ✨
        </div>
        <div class="footer-bottom-right">
            <a href="index.php">Home</a>
            <span>·</span>
            <a href="read.php?ch=1">Chapters</a>
            <span>·</span>
            <a href="download.php">Download</a>
            <span>·</span>
            <a href="../AR_Physics/index.php" target="_blank">AR Lab</a>
            <span>·</span>
            <a href="admin.php" title="ระบบหลังบ้าน (Admin)" style="color: var(--text-muted);"><i class="fas fa-cog"></i> Admin</a>
        </div>
    </div>
</footer>
