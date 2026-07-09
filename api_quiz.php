<?php
// api_quiz.php - Backend API for Quizzes in Fundamental Physics Handout
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/helpers.php';

// Disable error display for JSON output but log them
ini_set('display_errors', 0);
error_reporting(E_ALL);

function sendResponse($success, $message = '', $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

$db = get_db_connection();
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

try {
    switch ($action) {
        case 'get_questions':
            // Fetch questions for a chapter (without correct answer for security)
            $chapter_num = isset($_GET['chapter_num']) ? (int)$_GET['chapter_num'] : 0;
            if (!$chapter_num) {
                sendResponse(false, 'Chapter number is required');
            }
            $stmt = $db->prepare("SELECT id, chapter_num, question_type, question_text_th, question_text_en, question_text_zh, options_th, options_en, options_zh FROM fphy_questions WHERE chapter_num = ?");
            $stmt->execute([$chapter_num]);
            $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch matching definitions if any
            $stmt_def = $db->prepare("SELECT id, letter_key, def_text_th, def_text_en, def_text_zh FROM fphy_matching_definitions WHERE chapter_num = ?");
            $stmt_def->execute([$chapter_num]);
            $matching_defs = $stmt_def->fetchAll(PDO::FETCH_ASSOC);

            sendResponse(true, 'Questions fetched', [
                'questions' => $questions,
                'matching_defs' => $matching_defs
            ]);
            break;

        case 'submit_attempt':
            // Submit an attempt and calculate score
            $data = json_decode(file_get_contents('php://input'), true);
            if (!$data) {
                $data = $_POST;
            }

            $student_id = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : (isset($data['student_id']) ? $data['student_id'] : null);
            $chapter_num = isset($data['chapter_num']) ? $data['chapter_num'] : 0;
            $answers = isset($data['answers']) ? $data['answers'] : []; // JSON format: {"mcq": {"id":"val"}, "matching": {"id":"val"}}

            if (!$student_id || !$chapter_num || empty($answers)) {
                sendResponse(false, 'Missing required data (student_id, chapter_num, or answers)');
            }

            $score = 0;
            $total_questions = 0;
            
            // Calculate MCQ Score
            if (isset($answers['mcq']) && is_array($answers['mcq'])) {
                foreach ($answers['mcq'] as $q_id => $selected_opt) {
                    $stmt = $db->prepare("SELECT correct_answer FROM fphy_questions WHERE id = ? AND question_type = 'mcq'");
                    $stmt->execute([$q_id]);
                    $q_data = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($q_data && strtoupper(trim($q_data['correct_answer'])) === strtoupper(trim($selected_opt))) {
                        $score++;
                    }
                    $total_questions++;
                }
            }

            // Calculate Matching Score
            if (isset($answers['matching']) && is_array($answers['matching'])) {
                foreach ($answers['matching'] as $q_id => $selected_opt) {
                    $stmt = $db->prepare("SELECT correct_answer FROM fphy_questions WHERE id = ? AND question_type = 'matching'");
                    $stmt->execute([$q_id]);
                    $q_data = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($q_data && strtoupper(trim($q_data['correct_answer'])) === strtoupper(trim($selected_opt))) {
                        $score++;
                    }
                    $total_questions++;
                }
            }

            $answers_json = json_encode($answers, JSON_UNESCAPED_UNICODE);

            // Insert attempt
            $stmt = $db->prepare("INSERT INTO fphy_quiz_submissions (student_id, chapter_num, answers, score) VALUES (?, ?, ?, ?)");
            $stmt->execute([$student_id, $chapter_num, $answers_json, $score]);
            $submission_id = $db->lastInsertId();

            // Mark as completed in student progress
            require_once __DIR__ . '/app/helpers.php';
            mark_chapter_progress($student_id, $chapter_num);

            sendResponse(true, 'Attempt submitted successfully', [
                'submission_id' => $submission_id,
                'score' => $score,
                'total_questions' => $total_questions
            ]);
            break;

        case 'get_results':
            // Get student attempts
            $student_id = isset($_SESSION['student_id']) ? $_SESSION['student_id'] : (isset($_GET['student_id']) ? $_GET['student_id'] : null);
            if (!$student_id) {
                sendResponse(false, 'Student ID is required');
            }
            
            $stmt = $db->prepare("
                SELECT id, chapter_num, score, submitted_at, feedback 
                FROM fphy_quiz_submissions 
                WHERE student_id = ? 
                ORDER BY submitted_at DESC
            ");
            $stmt->execute([$student_id]);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendResponse(true, 'Results fetched', $results);
            break;

        default:
            sendResponse(false, 'Invalid action');
            break;
    }
} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    sendResponse(false, 'API Error: ' . $e->getMessage());
}
