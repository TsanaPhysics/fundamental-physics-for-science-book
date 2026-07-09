<?php
/**
 * Fundamental Physics & AI 2026 - Dynamic Book Reader
 */

require_once 'app/config.php';
require_once 'app/helpers.php';
require_once 'app/controllers/ReadController.php';

$controller = new ReadController();
$controller->handleRequest();

render_view('read/index', ['controller' => $controller]);
