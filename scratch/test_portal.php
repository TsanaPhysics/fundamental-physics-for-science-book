<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$_SERVER['HTTP_HOST'] = 'localhost';

define('BASE_PATH', '/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/');
chdir(BASE_PATH);

require_once 'app/config.php';
require_once 'app/helpers.php';
require_once 'app/controllers/PortalController.php';

if (!session_id()) {
    session_start();
}

$controller = new PortalController();
// Fake authentication so $this->student_id is populated
$controller->is_logged_in = true;
$controller->student_id = '691234567';

// Clear previous session key to test initialization
unset($_SESSION['quiz_ch_2']);

echo "=== INITIALIZING QUIZ FOR CHAPTER 2 ===\n";
$quiz = $controller->getOrInitQuiz(2);

if ($quiz) {
    echo "SUCCESS!\n";
    echo "MCQ count: " . count($quiz['mcq']) . " (Expected: 10)\n";
    echo "Matching terms count: " . count($quiz['matching_terms']) . " (Expected: 10)\n";
    echo "Matching definitions count: " . count($quiz['matching_defs']) . " (Expected: 10)\n\n";

    echo "Sample MCQ 1:\n";
    $first_mcq = $quiz['mcq'][0];
    echo "Q: " . $first_mcq['q_th'] . "\n";
    echo "Correct Answer Key: " . $first_mcq['correct_answer'] . "\n";
    echo "Options:\n";
    foreach ($first_mcq['options']['th'] as $key => $opt) {
        echo "  $key: $opt\n";
    }
    echo "\n";

    echo "Sample Matching Term 1:\n";
    $first_term = $quiz['matching_terms'][0];
    echo "Term: " . $first_term['text_th'] . "\n";
    echo "Correct Definition Key: " . $first_term['correct_answer'] . "\n";
    echo "Definition Text (TH): " . $quiz['matching_defs'][$first_term['correct_answer']]['th'] . "\n";

} else {
    echo "FAILED to initialize quiz for chapter 2.\n";
}
