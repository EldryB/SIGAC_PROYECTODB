<?php
require_once __DIR__ . '/../models/AuditoriaLog.php';

class LogController {
    public function index() {
        $accion = isset($_GET['accion']) && !empty($_GET['accion']) ? strtoupper(trim($_GET['accion'])) : null;
        $logs = AuditoriaLog::obtenerTodos($accion, 150);

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/logs/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
