<?php
/**
 * View Partial: home/hero
 */
?>
<header class="hero">
    <div class="hero-info">
        <h1 data-i18n="hero_title">ฟิสิกส์พื้นฐาน<br>และปัญญาประดิษฐ์</h1>
        <p data-i18n="hero_desc">เอกสารคำสอนอิเล็กทรอนิกส์รูปแบบอัจฉริยะ (Smart Academic Document) ผสานรวมนวัตกรรมสื่อสามมิติเสมือนจริง WebXR และระบบ AI เพื่อความเข้าใจชีวฟิสิกส์ จุลชีววิทยา สิ่งแวดล้อม และคหกรรมศาสตร์</p>
        
        <div class="hero-metrics">
            <div class="metric-card">
                <span class="num">12</span>
                <span class="lbl" data-i18n="metric_ch_lbl">บทเรียนทั้งหมด</span>
            </div>
            <div class="metric-card">
                <span class="num">60+</span>
                <span class="lbl" data-i18n="metric_topic_lbl">หัวข้อการบรรยาย</span>
            </div>
            <div class="metric-card">
                <span class="num">20+</span>
                <span class="lbl" data-i18n="metric_lab_lbl">ห้องแล็บ WebXR</span>
            </div>
        </div>

        <div class="hero-buttons">
            <a href="portal.php" class="btn-portal btn-hero-primary">
                <i class="fas fa-user-graduate"></i> <span data-i18n="btn_portal_hero">เข้าสู่ระบบ / ลงทะเบียนเรียน</span>
            </a>
            <a href="read.php?ch=1" class="btn-ar-action">
                <i class="fas fa-book-open"></i> <span data-i18n="btn_start_lesson">เริ่มต้นเข้าสู่บทเรียน</span>
            </a>
            <a href="../AR_Physics/index.php" target="_blank" class="btn-card-secondary btn-hero-secondary">
                <i class="fas fa-cube"></i> <span data-i18n="btn_ar_virtual">เข้าสู่ห้องแล็บเสมือนจริง (AR Lab)</span>
            </a>
            <a href="download.php" class="btn-download-hero" id="btn-download-pdf">
                <i class="fas fa-file-pdf"></i>
                <span data-i18n="btn_download">ดาวน์โหลด PDF</span>
                <span class="download-badge" data-i18n="lbl_registered">นักศึกษาที่ลงทะเบียน</span>
            </a>
        </div>
    </div>
    
    <div class="hero-cover-container">
        <div class="book-cover-wrap">
            <img src="assets/images/cover.png" alt="ฟิสิกส์พื้นฐานและปัญญาประดิษฐ์ หนังสือปกจริง">
        </div>
    </div>
</header>
