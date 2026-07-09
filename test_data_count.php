<?php
require_once __DIR__ . '/app/helpers.php';
$db = get_db_connection();
try {
    $stmt1 = $db->query("SELECT COUNT(*) FROM fphy_quiz_submissions");
    echo "Legacy Table (fphy_quiz_submissions) count: " . $stmt1->fetchColumn() . "\n";
} catch(Exception $e) { echo "Legacy Table missing\n"; }

try {
    $stmt2 = $db->query("SELECT COUNT(*) FROM fphy_attempts");
    echo "New Table (fphy_attempts) count: " . $stmt2->fetchColumn() . "\n";
} catch(Exception $e) { echo "New Table missing\n"; }
