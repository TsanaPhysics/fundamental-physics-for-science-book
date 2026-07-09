<?php
// admin_api_quiz.php - Backend API for Admin Quiz Management
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/helpers.php';

// Only admins can access this API
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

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
            $chapter_num = isset($_GET['chapter_num']) ? (int)$_GET['chapter_num'] : 0;
            $q_type = isset($_GET['question_type']) ? $_GET['question_type'] : 'mcq';
            
            if (!$chapter_num) {
                sendResponse(false, 'Chapter number is required');
            }
            
            $stmt = $db->prepare("SELECT * FROM fphy_questions WHERE chapter_num = ? AND question_type = ? ORDER BY id ASC");
            $stmt->execute([$chapter_num, $q_type]);
            $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            sendResponse(true, 'Questions fetched', $questions);
            break;

        case 'save_question':
            $data = json_decode(file_get_contents('php://input'), true);
            if (!$data) $data = $_POST;

            $id = isset($data['id']) ? (int)$data['id'] : 0;
            $chapter_num = isset($data['chapter_num']) ? (int)$data['chapter_num'] : 0;
            $q_type = isset($data['question_type']) ? $data['question_type'] : 'mcq';
            $correct_answer = isset($data['correct_answer']) ? $data['correct_answer'] : '';
            $q_th = isset($data['question_text_th']) ? $data['question_text_th'] : '';
            $q_en = isset($data['question_text_en']) ? $data['question_text_en'] : '';
            $q_zh = isset($data['question_text_zh']) ? $data['question_text_zh'] : '';
            $opt_th = isset($data['options_th']) ? $data['options_th'] : '{}';
            $opt_en = isset($data['options_en']) ? $data['options_en'] : '{}';
            $opt_zh = isset($data['options_zh']) ? $data['options_zh'] : '{}';

            if (!$chapter_num || !$q_th) {
                sendResponse(false, 'Missing required fields');
            }

            if ($id > 0) {
                // Update
                $stmt = $db->prepare("UPDATE fphy_questions SET chapter_num=?, question_type=?, correct_answer=?, question_text_th=?, question_text_en=?, question_text_zh=?, options_th=?, options_en=?, options_zh=? WHERE id=?");
                $stmt->execute([$chapter_num, $q_type, $correct_answer, $q_th, $q_en, $q_zh, $opt_th, $opt_en, $opt_zh, $id]);
                sendResponse(true, 'Question updated successfully');
            } else {
                // Insert
                $stmt = $db->prepare("INSERT INTO fphy_questions (chapter_num, question_type, correct_answer, question_text_th, question_text_en, question_text_zh, options_th, options_en, options_zh) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$chapter_num, $q_type, $correct_answer, $q_th, $q_en, $q_zh, $opt_th, $opt_en, $opt_zh]);
                sendResponse(true, 'Question added successfully', ['id' => $db->lastInsertId()]);
            }
            break;

        case 'delete_question':
            $data = json_decode(file_get_contents('php://input'), true);
            if (!$data) $data = $_POST;
            $id = isset($data['id']) ? (int)$data['id'] : 0;
            if (!$id) sendResponse(false, 'Missing question ID');
            
            $stmt = $db->prepare("DELETE FROM fphy_questions WHERE id = ?");
            $stmt->execute([$id]);
            sendResponse(true, 'Question deleted successfully');
            break;

        case 'import_questions':
            $data = json_decode(file_get_contents('php://input'), true);
            if (!$data) sendResponse(false, 'Invalid JSON payload');
            
            $chapter_num = isset($data['chapter_num']) ? (int)$data['chapter_num'] : 0;
            $q_type = isset($data['question_type']) ? $data['question_type'] : 'mcq';
            $questions = isset($data['questions']) && is_array($data['questions']) ? $data['questions'] : [];
            
            if (!$chapter_num || empty($questions)) {
                sendResponse(false, 'Missing chapter number or empty questions array');
            }
            
            $db->beginTransaction();
            try {
                $stmt = $db->prepare("INSERT INTO fphy_questions (chapter_num, question_type, correct_answer, question_text_th, options_th) VALUES (?, ?, ?, ?, ?)");
                
                $imported_count = 0;
                foreach ($questions as $q) {
                    $q_th = isset($q['question_text_th']) ? trim($q['question_text_th']) : '';
                    if (empty($q_th)) continue;
                    
                    $correct = isset($q['correct_answer']) ? trim(strtoupper($q['correct_answer'])) : '';
                    $opts = isset($q['options_th']) ? json_encode($q['options_th'], JSON_UNESCAPED_UNICODE) : '{}';
                    
                    $stmt->execute([$chapter_num, $q_type, $correct, $q_th, $opts]);
                    $imported_count++;
                }
                
                $db->commit();
                sendResponse(true, 'Questions imported successfully', ['imported_count' => $imported_count]);
            } catch (Exception $ex) {
                $db->rollBack();
                sendResponse(false, 'Failed to import: ' . $ex->getMessage());
            }
            break;

        default:
            sendResponse(false, 'Unknown action');
    }
} catch (Exception $e) {
    sendResponse(false, 'Database error: ' . $e->getMessage());
}
