<?php
require_once __DIR__ . '/config/auth.php';
requerirPermiso('logs');

require_once __DIR__ . '/controllers/LogController.php';

$controller = new LogController();
$controller->index();
