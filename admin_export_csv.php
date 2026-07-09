<?php
/**
 * Admin Export CSV - Download student grades and submission info
 */
session_start();

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/helpers.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php");
    exit;
}

// Generate CSV File
$filename = "student_grades_fphy2569_" . date('Ymd_His') . ".csv";

// Prevent caching
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Expires: 0");

$output = fopen("php://output", "w");

// Output UTF-8 BOM for Excel compatibility
fputs($output, "\xEF\xBB\xBF");

// Define CSV headers
fputcsv($output, [
    'รหัสนักศึกษา (Student ID)',
    'ชื่อ-นามสกุล (Name)',
    'สาขาวิชา (Major)',
    'บทที่ (Chapter)',
    'คะแนนที่ได้ (Score)',
    'เวลาที่ส่ง (Submitted At)'
]);

try {
    $db = get_db_connection();
    
    // Fetch data from fphy_quiz_submissions and fphy_students
    $stmt = $db->query("
        SELECT 
            s.id AS student_id, 
            s.name AS student_name, 
            s.major, 
            q.chapter_num, 
            q.score, 
            q.submitted_at 
        FROM fphy_quiz_submissions q
        JOIN fphy_students s ON q.student_id = s.id
        ORDER BY q.chapter_num ASC, s.id ASC
    ");
    
    $major_names = [
        'microbiology' => 'จุลชีววิทยา',
        'environment'  => 'วิทยาศาสตร์สิ่งแวดล้อม',
        'homeeco'      => 'คหกรรมศาสตร์',
        'other'        => 'อื่นๆ'
    ];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $major_display = isset($major_names[$row['major']]) ? $major_names[$row['major']] : $row['major'];
        
        fputcsv($output, [
            $row['student_id'],
            $row['student_name'],
            $major_display,
            "บทที่ " . $row['chapter_num'],
            $row['score'] !== null ? $row['score'] : 'ยังไม่ตรวจ',
            date('d/m/Y H:i', strtotime($row['submitted_at']))
        ]);
    }
} catch (Exception $e) {
    fputcsv($output, ['Error generating report: ' . $e->getMessage()]);
}

fclose($output);
exit;
