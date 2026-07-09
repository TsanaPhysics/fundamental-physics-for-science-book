<?php
/**
 * FPHY 2569 — Database Setup Script
 * Use this script to create the necessary tables and seed initial data.
 */

require_once __DIR__ . '/helpers.php';

try {
    $db = get_db_connection();

    // ── Auto-create fphy_ tables ────
    $db->exec("CREATE TABLE IF NOT EXISTS fphy_students (
        id              VARCHAR(30)  NOT NULL,
        name            VARCHAR(200) NOT NULL,
        email           VARCHAR(200) DEFAULT NULL,
        major           VARCHAR(50)  NOT NULL DEFAULT 'other',
        access_code     VARCHAR(10)  DEFAULT NULL,
        code_expires_at DATETIME     DEFAULT NULL,
        created_at      DATETIME     NOT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS fphy_admin_config (
        cfg_key   VARCHAR(100) NOT NULL,
        cfg_value TEXT         NOT NULL,
        PRIMARY KEY (cfg_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS fphy_student_progress (
        student_id   VARCHAR(30) NOT NULL,
        chapter_num  TINYINT     NOT NULL,
        completed_at DATETIME    NOT NULL,
        PRIMARY KEY (student_id, chapter_num),
        CONSTRAINT fk_fphy_prog FOREIGN KEY (student_id)
            REFERENCES fphy_students(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS fphy_questions (
        id               INT AUTO_INCREMENT PRIMARY KEY,
        chapter_num      TINYINT NOT NULL,
        question_type    VARCHAR(20) NOT NULL DEFAULT 'mcq',
        correct_answer   VARCHAR(10) NOT NULL,
        question_text_th TEXT,
        question_text_en TEXT,
        question_text_zh TEXT,
        options_th       TEXT,
        options_en       TEXT,
        options_zh       TEXT,
        created_at       DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS fphy_quiz_submissions (
        id           INT AUTO_INCREMENT PRIMARY KEY,
        student_id   VARCHAR(30) NOT NULL,
        chapter_num  TINYINT NOT NULL,
        answers      TEXT NOT NULL,
        score        INT DEFAULT NULL,
        feedback     TEXT DEFAULT NULL,
        submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_fphy_quiz_sub_student 
            FOREIGN KEY (student_id) REFERENCES fphy_students (id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS fphy_matching_definitions (
        id              INT AUTO_INCREMENT,
        chapter_num     TINYINT NOT NULL,
        letter_key      CHAR(1) NOT NULL,
        def_text_th     TEXT NOT NULL,
        def_text_en     TEXT NOT NULL,
        def_text_zh     TEXT NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY uq_ch_letter (chapter_num, letter_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS fphy_assignment_topics (
        id          INT AUTO_INCREMENT,
        title       VARCHAR(255) NOT NULL,
        description TEXT DEFAULT NULL,
        due_date    DATETIME DEFAULT NULL,
        created_at  DATETIME NOT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS fphy_assignment_submissions (
        id           INT AUTO_INCREMENT,
        topic_id     INT NOT NULL,
        student_id   VARCHAR(30) NOT NULL,
        file_path    VARCHAR(255) NOT NULL,
        submitted_at DATETIME NOT NULL,
        score        INT DEFAULT NULL,
        feedback     TEXT DEFAULT NULL,
        PRIMARY KEY (id),
        CONSTRAINT fk_fphy_sub_topic FOREIGN KEY (topic_id)
            REFERENCES fphy_assignment_topics(id) ON DELETE CASCADE,
        CONSTRAINT fk_fphy_sub_student FOREIGN KEY (student_id)
            REFERENCES fphy_students(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Auto-seed Chapter 1 Quiz Data
    seed_chapter_1_quiz($db);
    seed_chapter_2_quiz($db);
    seed_chapter_3_quiz($db);
    seed_chapter_4_quiz($db);
    seed_chapter_5_quiz($db);
    seed_chapter_6_quiz($db);
    seed_chapter_7_quiz($db);
    seed_chapter_8_quiz($db);
    seed_chapter_9_quiz($db);
    seed_chapter_10_quiz($db);
    seed_chapter_11_quiz($db);
    seed_chapter_12_quiz($db);

    // ── ตั้งรหัสผ่าน Admin ถ้ายังไม่มี ───────────────────────
    $chk = $db->prepare("SELECT COUNT(*) FROM fphy_admin_config WHERE cfg_key = 'admin_password'");
    $chk->execute();
    if ($chk->fetchColumn() == 0) {
        $stmt = $db->prepare("INSERT INTO fphy_admin_config (cfg_key, cfg_value) VALUES ('admin_password', ?)");
        $stmt->execute(array(password_hash('physics', PASSWORD_BCRYPT)));
    }

    echo "Database setup completed successfully.";

} catch (PDOException $e) {
    echo "Database setup failed: " . $e->getMessage();
}
