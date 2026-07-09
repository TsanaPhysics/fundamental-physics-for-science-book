-- ============================================================
--  FPHY 2569 — Database Setup Script
--  Database : chewa  (https://rbu-ubuntu.rbru.ac.th/phpMyAdmin)
--  ตาราง prefix: fphy_  (ป้องกันชนกับ project อื่น)
--  วิธีใช้   : phpMyAdmin → เลือก chewa → Import → เลือกไฟล์นี้
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── ลบตารางเก่า (ถ้ามี) ก่อนสร้างใหม่ ────────────────────────
-- ⚠️ ต้องลบตารางลูก (child) ก่อน ตารางพ่อ (parent = fphy_students)
DROP TABLE IF EXISTS `fphy_assignment_submissions`;  -- ลูกของ fphy_students + fphy_assignment_topics
DROP TABLE IF EXISTS `fphy_quiz_submissions`;
DROP TABLE IF EXISTS `fphy_matching_definitions`;
DROP TABLE IF EXISTS `fphy_questions`;
DROP TABLE IF EXISTS `fphy_student_progress`;         -- ลูกของ fphy_students
DROP TABLE IF EXISTS `fphy_assignment_topics`;        -- พ่อของ fphy_assignment_submissions
DROP TABLE IF EXISTS `fphy_admin_config`;             -- ไม่มี FK
DROP TABLE IF EXISTS `fphy_students`;                 -- ตารางหลัก (ต้องลบสุดท้าย)

-- ============================================================
-- Table 1: fphy_students
-- ============================================================
CREATE TABLE `fphy_students` (
  `id`              VARCHAR(30)  NOT NULL,
  `name`            VARCHAR(200) NOT NULL,
  `email`           VARCHAR(200)          DEFAULT NULL,
  `major`           VARCHAR(50)  NOT NULL DEFAULT 'other',
  `access_code`     VARCHAR(10)           DEFAULT NULL,
  `code_expires_at` DATETIME              DEFAULT NULL,
  `created_at`      DATETIME     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - ข้อมูลนักศึกษา';

-- ============================================================
-- Table 2: fphy_admin_config
-- ============================================================
CREATE TABLE `fphy_admin_config` (
  `cfg_key`   VARCHAR(100) NOT NULL,
  `cfg_value` TEXT         NOT NULL,
  PRIMARY KEY (`cfg_key`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - ค่าตั้งค่าระบบ';

-- รหัสผ่าน Admin เริ่มต้น = 'physics' (bcrypt)
INSERT INTO `fphy_admin_config` (`cfg_key`, `cfg_value`)
VALUES (
  'admin_password',
  '$2y$10$TKh8H1.PfatudRhHNWZpuuP45bFzVgWbRFjb0GBdp.P9sY06Cjqmq'
)
ON DUPLICATE KEY UPDATE `cfg_value` = VALUES(`cfg_value`);

-- ============================================================
-- Table 3: fphy_student_progress
-- ============================================================
CREATE TABLE `fphy_student_progress` (
  `student_id`   VARCHAR(30) NOT NULL,
  `chapter_num`  TINYINT     NOT NULL,
  `completed_at` DATETIME    NOT NULL,
  PRIMARY KEY (`student_id`, `chapter_num`),
  CONSTRAINT `fk_fphy_progress_student`
    FOREIGN KEY (`student_id`)
    REFERENCES `fphy_students` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - ความก้าวหน้าการเรียน';

-- ============================================================
-- Table 4.1: fphy_questions
-- ============================================================
CREATE TABLE `fphy_questions` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `chapter_num`      TINYINT NOT NULL,
  `question_type`    VARCHAR(20) NOT NULL DEFAULT 'mcq',
  `correct_answer`   VARCHAR(10) NOT NULL,
  `question_text_th` TEXT,
  `question_text_en` TEXT,
  `question_text_zh` TEXT,
  `options_th`       TEXT,
  `options_en`       TEXT,
  `options_zh`       TEXT,
  `created_at`       DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - คลังข้อสอบ (3 ภาษา)';

-- ============================================================
-- Table 4.2: fphy_matching_definitions
-- ============================================================
CREATE TABLE `fphy_matching_definitions` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `chapter_num` TINYINT NOT NULL,
  `letter_key`  VARCHAR(5) NOT NULL,
  `def_text_th` TEXT,
  `def_text_en` TEXT,
  `def_text_zh` TEXT,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - คำตอบแบบจับคู่ (3 ภาษา)';

-- ============================================================
-- Table 4.3: fphy_quiz_submissions
-- ============================================================
CREATE TABLE `fphy_quiz_submissions` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `student_id`   VARCHAR(30) NOT NULL,
  `chapter_num`  TINYINT NOT NULL,
  `answers`      TEXT NOT NULL,
  `score`        INT DEFAULT NULL,
  `feedback`     TEXT DEFAULT NULL,
  `submitted_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_fphy_quiz_sub_student` 
    FOREIGN KEY (`student_id`) REFERENCES `fphy_students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - การส่งแบบทดสอบ';

-- ============================================================
-- Table 5: fphy_assignment_topics
-- ============================================================
CREATE TABLE `fphy_assignment_topics` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(255) NOT NULL,
  `description` TEXT                  DEFAULT NULL,
  `due_date`    DATETIME              DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - หัวข้อส่งงาน';

-- ============================================================
-- Table 6: fphy_assignment_submissions
-- ============================================================
CREATE TABLE `fphy_assignment_submissions` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `topic_id`     INT          NOT NULL,
  `student_id`   VARCHAR(30)  NOT NULL,
  `file_path`    VARCHAR(255) NOT NULL,
  `submitted_at` DATETIME     NOT NULL,
  `score`        INT                  DEFAULT NULL,
  `feedback`     TEXT                 DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_fphy_sub_topic`
    FOREIGN KEY (`topic_id`)
    REFERENCES `fphy_assignment_topics` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_fphy_sub_student`
    FOREIGN KEY (`student_id`)
    REFERENCES `fphy_students` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='FPHY 2569 - การส่งงานของนักศึกษา';

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- ✅ สร้าง 6 ตารางเสร็จสิ้น:
--    fphy_students              - ข้อมูลนักศึกษา
--    fphy_admin_config          - ค่าตั้งค่าระบบ (admin pass = 'physics')
--    fphy_student_progress      - ความก้าวหน้าบทเรียน
--    fphy_questions             - คลังข้อสอบ (3 ภาษา)
--    fphy_matching_definitions  - คำตอบแบบจับคู่ (3 ภาษา)
--    fphy_quiz_submissions      - การส่งแบบทดสอบ
--    fphy_assignment_topics     - หัวข้อส่งงาน
--    fphy_assignment_submissions - การส่งงานของนักศึกษา
-- ============================================================
