<?php
session_start();

require_once 'app/config.php';
require_once 'app/helpers.php';
require_once 'app/controllers/DownloadController.php';

$controller = new DownloadController();
$controller->handleRequest();

render_view('portal/download', ['controller' => $controller]);
