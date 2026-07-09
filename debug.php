<?php
/**
 * FPHY 2569 — Full Debug Diagnostic
 * Upload to server and open this to see the EXACT error from index.php
 * DELETE THIS FILE AFTER DEBUGGING IS COMPLETE!
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<pre style='font-family:monospace; background:#111; color:#0f0; padding:20px; margin:0; min-height:100vh;'>";
echo "=== FPHY 2569 Debug Diagnostic ===\n\n";

// 1. PHP Version check
echo "PHP Version: " . PHP_VERSION . "\n";
echo "PHP Version ID: " . PHP_VERSION_ID . "\n\n";

// 2. PDO Drivers
if (class_exists('PDO')) {
    echo "PDO Drivers: " . implode(', ', PDO::getAvailableDrivers()) . "\n\n";
} else {
    echo "PDO: NOT LOADED\n\n";
}

// 3. Try loading config
echo "--- Loading app/config.php ---\n";
try {
    require_once __DIR__ . '/app/config.php';
    echo "OK: config.php loaded\n";
    echo "BASE_PATH = " . BASE_PATH . "\n\n";
} catch (Exception $e) {
    echo "ERROR in config.php: " . $e->getMessage() . "\n\n";
}

// 4. Try loading helpers (without actually calling get_db_connection)
echo "--- Loading app/helpers.php ---\n";
try {
    require_once __DIR__ . '/app/helpers.php';
    echo "OK: helpers.php loaded (functions defined)\n\n";
} catch (Exception $e) {
    echo "ERROR in helpers.php: " . $e->getMessage() . "\n\n";
}

// 5. Check src/data directory structure
echo "--- Data Directory Check ---\n";
$data_dir = __DIR__ . '/src/data';
echo "src/data exists: " . (is_dir($data_dir) ? 'YES' : 'NO') . "\n";
echo "src/data writable: " . (is_writable($data_dir) ? 'YES' : 'NO') . "\n";
echo "src/data/th exists: " . (is_dir($data_dir . '/th') ? 'YES' : 'NO') . "\n";
echo "src/data/en exists: " . (is_dir($data_dir . '/en') ? 'YES' : 'NO') . "\n";
echo "src/data/zh exists: " . (is_dir($data_dir . '/zh') ? 'YES' : 'NO') . "\n\n";

// 6. Try loading a chapter file
echo "--- Chapter Data Check ---\n";
$ch1_th = $data_dir . '/th/chapter_01_topics.php';
$ch1_main = $data_dir . '/chapter_01_topics.php';
echo "chapter_01 (th/): " . (file_exists($ch1_th) ? 'EXISTS' : 'MISSING') . "\n";
echo "chapter_01 (root/): " . (file_exists($ch1_main) ? 'EXISTS' : 'MISSING') . "\n\n";

// 7. Try calling load_chapters()
echo "--- Calling load_chapters() ---\n";
try {
    $chapters = load_chapters();
    echo "OK: load_chapters() returned " . count($chapters) . " chapters\n\n";
} catch (Exception $e) {
    echo "ERROR in load_chapters(): " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n\n";
}

// 8. Try loading home/index view
echo "--- Loading home/index view ---\n";
$view_file = BASE_PATH . 'app/views/home/index.php';
echo "View file path: $view_file\n";
echo "View file exists: " . (file_exists($view_file) ? 'YES' : 'NO') . "\n\n";

// 9. Check partials
echo "--- Partial files check ---\n";
$partials = array('head', 'home_navbar', 'home/hero', 'home/filters', 'home/integration', 'home/notebooklm', 'home/chapters', 'home_footer', 'home_scripts');
foreach ($partials as $p) {
    $path = BASE_PATH . 'app/views/partials/' . $p . '.php';
    if (!file_exists($path)) {
        $path = BASE_PATH . 'app/views/' . $p . '.php';
    }
    echo "$p: " . (file_exists($path) ? 'OK' : 'MISSING (' . $path . ')') . "\n";
}
echo "\n";

// 10. Session test
echo "--- Session test ---\n";
if (!session_id()) {
    session_start();
}
echo "Session ID: " . session_id() . "\n";
echo "Session save path writable: " . (is_writable(session_save_path()) ? 'YES' : 'NO') . "\n";

echo "\n=== DONE — Delete this file when finished debugging ===\n";
echo "</pre>";
?>
