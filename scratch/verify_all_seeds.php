<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$_SERVER['HTTP_HOST'] = 'localhost';

define('BASE_PATH', dirname(__DIR__) . '/');
chdir(BASE_PATH);

require_once 'app/config.php';
require_once 'app/helpers.php';

try {
    echo "Connecting to DB and running seeders...\n";
    $db = get_db_connection();
    echo "Connection successful!\n\n";

    echo "=== DATABASE COUNTS PER CHAPTER ===\n";
    echo sprintf("%-10s | %-10s | %-15s | %-20s\n", "Chapter", "MCQ Count", "Matching Terms", "Matching Defs");
    echo str_repeat("-", 65) . "\n";

    for ($ch = 1; $ch <= 12; $ch++) {
        // Count MCQs
        $stmt = $db->prepare("SELECT COUNT(*) FROM fphy_questions WHERE chapter_num = ? AND question_type = 'mcq'");
        $stmt->execute([$ch]);
        $mcq_count = $stmt->fetchColumn();

        // Count Matching Terms
        $stmt = $db->prepare("SELECT COUNT(*) FROM fphy_questions WHERE chapter_num = ? AND question_type = 'matching'");
        $stmt->execute([$ch]);
        $match_terms = $stmt->fetchColumn();

        // Count Matching Defs
        $stmt = $db->prepare("SELECT COUNT(*) FROM fphy_matching_definitions WHERE chapter_num = ?");
        $stmt->execute([$ch]);
        $match_defs = $stmt->fetchColumn();

        echo sprintf("%-10d | %-10d | %-15d | %-20d\n", $ch, $mcq_count, $match_terms, $match_defs);
    }
    echo str_repeat("-", 65) . "\n";

    // Count totals
    $total_q = $db->query("SELECT COUNT(*) FROM fphy_questions")->fetchColumn();
    $total_d = $db->query("SELECT COUNT(*) FROM fphy_matching_definitions")->fetchColumn();
    echo "Total questions (fphy_questions): $total_q (Expected: 240)\n";
    echo "Total definitions (fphy_matching_definitions): $total_d (Expected: 120)\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
