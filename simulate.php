<?php
require 'app/config.php';
require 'app/helpers.php';

$db = get_db_connection();

// 1. Get the latest topic
$stmt = $db->query("SELECT id FROM fphy_assignment_topics ORDER BY id DESC LIMIT 1");
$topic = $stmt->fetch();

if (!$topic) {
    // Create a dummy topic if none exists
    add_assignment_topic("แบบจำลองทดสอบระบบ 20 คน", "เพื่อใช้ทดสอบการแสดงผลรายงาน");
    $topic_id = $db->lastInsertId();
} else {
    $topic_id = $topic['id'];
}

echo "Using Topic ID: " . $topic_id . "\n";

// 2. Generate 20 students and simulate file uploads
$majors = ['microbiology', 'environment', 'homeeco', 'other'];

for ($i = 1; $i <= 20; $i++) {
    $student_id = "691000" . str_pad($i, 3, "0", STR_PAD_LEFT);
    $student_name = "นักศึกษาจำลอง คนที่ " . $i;
    $major = $majors[array_rand($majors)];
    
    // Insert student if not exists
    $stmt = $db->prepare("SELECT id FROM fphy_students WHERE id = ?");
    $stmt->execute([$student_id]);
    if (!$stmt->fetch()) {
        $stmt = $db->prepare("INSERT INTO fphy_students (id, name, major, created_at) VALUES (?, ?, ?, ?)");
        $stmt->execute([$student_id, $student_name, $major, date('Y-m-d H:i:s')]);
    }
    
    // Generate dummy PDF file
    $filename = $student_id . '_' . $topic_id . '_' . time() . '_' . $i . '.pdf';
    $relative_path = 'uploads/assignments/' . $filename;
    $absolute_path = BASE_PATH . $relative_path;
    
    // Create uploads/assignments directory if not exists
    if (!is_dir(BASE_PATH . 'uploads/assignments')) {
        mkdir(BASE_PATH . 'uploads/assignments', 0777, true);
    }
    
    // Write a dummy PDF content (just text pretending to be PDF so file_exists passes)
    file_put_contents($absolute_path, "%PDF-1.4\n% Dummy PDF for testing student " . $i);
    
    // Submit assignment
    submit_assignment($student_id, $topic_id, $relative_path);
    
    echo "Simulated submission for: $student_name ($student_id)\n";
}

echo "Simulation completed successfully!";
