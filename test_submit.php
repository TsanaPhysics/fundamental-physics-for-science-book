<?php
require 'app/config.php';
require 'app/helpers.php';
$db = get_db_connection();
$db->exec("DELETE FROM fphy_assignment_submissions");
$db->exec("DELETE FROM fphy_students");
$db->exec("DELETE FROM fphy_assignment_topics");

// Create topic
add_assignment_topic("Test Topic", "Test Desc");
$topic_id = $db->lastInsertId();

// Register and submit A
$db->exec("INSERT INTO fphy_students (id, name, major, created_at) VALUES ('A', 'Student A', 'other', NOW())");
submit_assignment('A', $topic_id, 'fileA.pdf');

// Register and submit B
$db->exec("INSERT INTO fphy_students (id, name, major, created_at) VALUES ('B', 'Student B', 'other', NOW())");
submit_assignment('B', $topic_id, 'fileB.pdf');

$stmt = $db->query('SELECT * FROM fphy_assignment_submissions');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
