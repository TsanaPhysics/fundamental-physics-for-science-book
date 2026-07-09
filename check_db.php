<?php
/**
 * FPHY 2569 — Database Diagnostic Tool
 * อัปโหลดไฟล์นี้ขึ้นเซิร์ฟเวอร์จริงผ่าน FileZilla แล้วเปิดผ่านเบราว์เซอร์เพื่อตรวจสอบปัญหาข้อมูลไม่แสดง
 * URL: https://chewa.rbru.ac.th/fundaphysics/check_db.php
 * หลังจากทดสอบเสร็จแล้วให้ลบไฟล์นี้ออกทันทีเพื่อความปลอดภัย
 */
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/helpers.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>FPHY Database Diagnostic Tool</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0f172a; color: #cbd5e1; padding: 20px; line-height: 1.6; }
        h1 { color: #f97316; border-bottom: 2px solid #334155; padding-bottom: 10px; }
        h2 { color: #38bdf8; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #1e293b; border: 1px solid #334155; }
        th, td { padding: 12px; border: 1px solid #334155; text-align: left; }
        th { background: #0f172a; color: #f8fafc; }
        tr:nth-child(even) { background: #1e293b; }
        tr:hover { background: #334155; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; }
        .badge-success { background: #16a34a; color: white; }
        .badge-danger { background: #dc2626; color: white; }
        .badge-warning { background: #d97706; color: white; }
        .code-box { background: #0f172a; border: 1px solid #334155; padding: 15px; border-radius: 6px; font-family: monospace; white-space: pre-wrap; color: #34d399; }
    </style>
</head>
<body>
    <h1>🔬 FPHY 2569 — ตัวตรวจสอบสถานะฐานข้อมูล (Database Diagnostic Tool)</h1>
    <p>ไฟล์นี้ใช้เพื่อวิเคราะห์สาเหตุที่รายงานการส่งงานไม่แสดงบนหน้า Admin บนเซิร์ฟเวอร์จริง</p>

    <?php
    try {
        $db = get_db_connection();
        
        // 1. ตรวจสอบตารางหัวข้อส่งงาน
        echo "<h2>1. หัวข้อส่งงานที่มีอยู่ในตาราง (fphy_assignment_topics)</h2>";
        $stmt = $db->query("SELECT * FROM fphy_assignment_topics");
        $topics = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($topics)) {
            echo "<p class='badge badge-danger'>ไม่พบหัวข้อส่งงานใดๆ ในฐานข้อมูล</p>";
        } else {
            echo "<table>";
            echo "<tr><th>Topic ID</th><th>ชื่อหัวข้องาน (Title)</th><th>คำอธิบาย</th><th>กำหนดส่ง (Due Date)</th></tr>";
            foreach ($topics as $t) {
                echo "<tr>";
                echo "<td><strong>{$t['id']}</strong></td>";
                echo "<td>" . htmlspecialchars($t['title']) . "</td>";
                echo "<td>" . htmlspecialchars($t['description']) . "</td>";
                echo "<td>" . ($t['due_date'] ? htmlspecialchars($t['due_date']) : 'ไม่มี') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        // 2. ตรวจสอบตารางการส่งงานของนักศึกษา
        echo "<h2>2. ประวัติการส่งงานในตาราง (fphy_assignment_submissions)</h2>";
        $stmt = $db->query("SELECT * FROM fphy_assignment_submissions");
        $subs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($subs)) {
            echo "<p class='badge badge-danger'>ไม่พบข้อมูลการส่งงานใดๆ ในตาราง fphy_assignment_submissions</p>";
        } else {
            echo "<table>";
            echo "<tr><th>Submission ID</th><th>Topic ID</th><th>Student ID</th><th>ชื่อไฟล์ (File Path)</th><th>เวลาที่ส่ง</th></tr>";
            foreach ($subs as $s) {
                echo "<tr>";
                echo "<td>{$s['id']}</td>";
                echo "<td><strong>{$s['topic_id']}</strong></td>";
                echo "<td><strong>" . htmlspecialchars($s['student_id']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($s['file_path']) . "</td>";
                echo "<td>{$s['submitted_at']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        // 3. ตรวจสอบรายชื่อนักศึกษาในตาราง
        echo "<h2>3. ตรวจสอบรายชื่อนักศึกษาในตาราง (fphy_students)</h2>";
        $stmt = $db->query("SELECT COUNT(*) FROM fphy_students");
        $student_count = $stmt->fetchColumn();
        echo "<p>จำนวนนักศึกษาในตาราง fphy_students ปัจจุบัน: <strong>{$student_count} คน</strong></p>";

        // 4. ค้นหาจุดตัดที่ทำให้ไม่แสดงผล (Orphaned Data Analysis)
        echo "<h2>4. ผลการวิเคราะห์หาจุดผิดปกติ (Diagnostic Analysis)</h2>";
        
        $orphaned_topic = [];
        $orphaned_student = [];
        
        if (!empty($subs)) {
            // ดึง ID หัวข้อและนักศึกษาที่มีอยู่จริงเพื่อเปรียบเทียบ
            $valid_topic_ids = array_column($topics, 'id');
            
            $stmt = $db->query("SELECT id FROM fphy_students");
            $valid_student_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

            foreach ($subs as $s) {
                if (!in_array($s['topic_id'], $valid_topic_ids)) {
                    $orphaned_topic[] = $s;
                }
                if (!in_array($s['student_id'], $valid_student_ids)) {
                    $orphaned_student[] = $s;
                }
            }
        }

        if (empty($subs)) {
            echo "<div style='background: #3b0712; border: 1px solid #7f1d1d; padding: 15px; border-radius: 6px; color: #fca5a5;'>";
            echo "<strong>พบความผิดปกติ:</strong> ตารางการส่งงาน fphy_assignment_submissions ในฐานข้อมูลบนเซิร์ฟเวอร์ว่างเปล่า ไม่มีข้อมูลนักส่งรายงานใดๆ บันทึกอยู่เลย";
            echo "</div>";
        } elseif (!empty($orphaned_topic)) {
            echo "<div style='background: #3b0712; border: 1px solid #7f1d1d; padding: 15px; border-radius: 6px; color: #fca5a5; margin-bottom: 15px;'>";
            echo "<strong>พบข้อผิดพลาด:</strong> มีการส่งงานจำนวน " . count($orphaned_topic) . " รายการที่เชื่อมโยงกับ <strong>Topic ID ที่ไม่มีอยู่จริง</strong> ในระบบ (เช่น รหัสหัวข้อในไฟล์ที่อัปโหลดคือ 1 แต่ปัจจุบันไม่มีหัวข้อ ID 1 อยู่ในตาราง fphy_assignment_topics)<br><br>";
            echo "กรณีนี้มักเกิดจากการที่อาจารย์เผลอกด <strong>'ลบหัวข้อส่งงาน'</strong> เดิม แล้วสร้างหัวข้อส่งงานใหม่ขึ้นมา ทำให้หัวข้อใหม่ได้รับ ID ใหม่ (Auto Increment) ในขณะที่ประวัติส่งงานเดิมของนักศึกษายังชี้ไปที่ ID เก่า (หรือสูญหายเนื่องจากเงื่อนไข CASCADE)";
            echo "</div>";
        }

        if (!empty($orphaned_student)) {
            echo "<div style='background: #3b0712; border: 1px solid #7f1d1d; padding: 15px; border-radius: 6px; color: #fca5a5;'>";
            echo "<strong>พบข้อผิดพลาด:</strong> มีการส่งงานจำนวน " . count($orphaned_student) . " รายการที่เชื่อมโยงกับ <strong>รหัสนักศึกษาที่ไม่มีอยู่จริง</strong> ในตาราง fphy_students<br><br>";
            echo "สาเหตุนี้เกิดจากการที่อาจารย์ทำการแก้ไข/อัปเดตรายชื่อนักศึกษา หรือนำเข้ารายชื่อใหม่ ทำให้รหัสนักศึกษาเดิมถูกเปลี่ยนแปลง หรือระบบความสัมพันธ์ Cascade ลบข้อมูลประวัติการส่งงานทิ้งไป";
            echo "</div>";
        }

        if (empty($orphaned_topic) && empty($orphaned_student) && !empty($subs)) {
            echo "<div style='background: #022c22; border: 1px solid #064e3b; padding: 15px; border-radius: 6px; color: #a7f3d0;'>";
            echo "<strong>สถานะปกติ:</strong> ข้อมูลความเชื่อมโยงในฐานข้อมูลถูกต้องทั้งหมด หากหน้า Admin ยังคงไม่แสดงผล โปรดตรวจสอบการตั้งค่า DSN หรือโฮสต์ของเซิร์ฟเวอร์จริง";
            echo "</div>";
        }

    } catch (Exception $e) {
        echo "<p class='badge badge-danger'>เกิดข้อผิดพลาดในการตรวจสอบ: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
    ?>

    <p style="margin-top: 40px; color: #94a3b8; font-size: 0.9em;">
        *คำเตือนเพื่อความปลอดภัย: หลังจากตรวจสอบผลสำเร็จ กรุณาลบไฟล์ <code>check_db.php</code> นี้ออกจากไดเรกทอรีบนโฮสต์จริงผ่านโปรแกรม FileZilla ทันที
    </p>
</body>
</html>
