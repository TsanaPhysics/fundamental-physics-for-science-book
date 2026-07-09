<?php
/**
 * Diagnostic Tool for FPHY 2569
 * Open this file in browser to check server configuration
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<div style='font-family: sans-serif; padding: 30px; max-width: 600px; margin: 50px auto; background: #fafafa; border: 1px solid #ddd; border-radius: 8px;'>";
echo "<h2 style='margin-top: 0; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; color: #1e3a8a;'>FPHY 2569 System Diagnostics</h2>";

echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";

$pdo_loaded = class_exists('PDO');
echo "<p><strong>PDO Extension:</strong> " . ($pdo_loaded ? "<span style='color:green;'>Enabled</span>" : "<span style='color:red;'>Disabled</span>") . "</p>";

if ($pdo_loaded) {
    $drivers = PDO::getAvailableDrivers();
    $sqlite_loaded = in_array('sqlite', $drivers);
    echo "<p><strong>PDO SQLite Driver:</strong> " . ($sqlite_loaded ? "<span style='color:green;'>Enabled</span>" : "<span style='color:red;'>Disabled (Missing pdo_sqlite)</span>") . "</p>";
    echo "<p><strong>Available Drivers:</strong> " . implode(', ', $drivers) . "</p>";
} else {
    echo "<p><strong>PDO SQLite Driver:</strong> <span style='color:red;'>Disabled</span></p>";
}

$dir = __DIR__ . '/src/data';
$dir_exists = is_dir($dir);
echo "<p><strong>Data Directory Exists:</strong> " . ($dir_exists ? "<span style='color:green;'>Yes</span>" : "<span style='color:red;'>No (Please create src/data/)</span>") . "</p>";

if ($dir_exists) {
    $dir_write = is_writable($dir);
    echo "<p><strong>Data Directory Writable:</strong> " . ($dir_write ? "<span style='color:green;'>Yes</span>" : "<span style='color:red;'>No (Permission Denied, CHMOD needed)</span>") . "</p>";
}

echo "<hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>";
echo "<p style='font-size: 0.9rem; color: #666;'>Please run this file on your server to verify requirements.</p>";
echo "</div>";
