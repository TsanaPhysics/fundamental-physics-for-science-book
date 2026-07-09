<?php
session_start();

require_once 'app/config.php';
require_once 'app/helpers.php';
require_once 'app/controllers/PortalController.php';

$controller = new PortalController();
$controller->handleRequest();

render_view('portal/index', ['controller' => $controller]);
