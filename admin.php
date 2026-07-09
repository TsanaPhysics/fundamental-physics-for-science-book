<?php
/**
 * Fundamental Physics & AI 2026 - Admin Dashboard
 */

require_once 'app/config.php';
require_once 'app/helpers.php';
require_once 'app/controllers/AdminController.php';

$controller = new AdminController();
$controller->handleRequest();

render_view('admin/index', ['controller' => $controller]);
