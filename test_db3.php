<?php
require_once __DIR__ . '/app/helpers.php';
$db = get_db_connection();
$stmt = $db->query("DESCRIBE fphy_quiz_submissions");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
