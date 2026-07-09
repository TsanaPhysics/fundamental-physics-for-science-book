<?php
require 'app/config.php';
require 'app/helpers.php';
$db = get_db_connection();
$stmt = $db->query('SHOW CREATE TABLE fphy_assignment_submissions');
echo "SCHEMA:\n";
print_r($stmt->fetch());
echo "\nDATA:\n";
$stmt = $db->query('SELECT * FROM fphy_assignment_submissions');
print_r($stmt->fetchAll());
