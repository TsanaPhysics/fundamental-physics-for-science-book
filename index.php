<?php
/**
 * Fundamental Physics 2026 - Master Ebook Interface
 * Comprehensive Teaching Document (เอกสารคำสอน)
 */

require_once 'app/config.php';
require_once 'app/helpers.php';

// Load all chapters using the central helper
$chapters = load_chapters();

render_view('home/index', ['chapters' => $chapters]);
