<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/app/helpers.php';

try {
    $db = get_db_connection();
    
    $topics = $db->query("SELECT * FROM fphy_assignment_topics")->fetchAll(PDO::FETCH_ASSOC);
    $subs = $db->query("SELECT * FROM fphy_assignment_submissions")->fetchAll(PDO::FETCH_ASSOC);
    $students_count = $db->query("SELECT COUNT(*) FROM fphy_students")->fetchColumn();
    
    echo json_encode([
        'topics' => $topics,
        'submissions' => $subs,
        'students_count' => $students_count
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
