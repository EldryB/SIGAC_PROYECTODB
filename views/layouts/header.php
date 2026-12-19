<?php
require_once __DIR__ . '/../../config/auth.php';
$paginaActual = basename($_SERVER['PHP_SELF']);
$usuarioSesion = $_SESSION['usuario'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGAC - Sistema de Gestión</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <span class="brand-badge">SIGAC</span>
                <span class="brand-title">Sistema de Gestión</span>
            </a>

            <nav class="nav-menu">
                <a href="index.php" class="nav-link <?= ($paginaActual === 'index.php') ? 'active' : '' ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Inicio</span>
                </a>
                <?php if (tienePermiso('tipos_ayuda')): ?>
                    <a href="tipos_ayuda.php" class="nav-link <?= ($paginaActual === 'tipos_ayuda.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <span>Tipos de Ayuda</span>
                    </a>
                <?php endif; ?>
                <?php if (tienePermiso('solicitantes')): ?>
                    <a href="solicitantes.php" class="nav-link <?= ($paginaActual === 'solicitantes.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Solicitantes</span>
                    </a>
                <?php endif; ?>
                <?php if (tienePermiso('ayudas_sociales')): ?>
                    <a href="ayudas_sociales.php" class="nav-link <?= ($paginaActual === 'ayudas_sociales.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                        <span>Ayudas Sociales</span>
                    </a>
                <?php endif; ?>
                <?php if (tienePermiso('comunicaciones_internas')): ?>
                    <a href="comunicaciones_internas.php" class="nav-link <?= ($paginaActual === 'comunicaciones_internas.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                            <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                        </svg>
                        <span>Com. Internas</span>
                    </a>
                <?php endif; ?>
                <?php if (tienePermiso('comunicaciones_externas')): ?>
                    <a href="comunicaciones_externas.php" class="nav-link <?= ($paginaActual === 'comunicaciones_externas.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        <span>Com. Externas</span>
                    </a>
                <?php endif; ?>
                <?php if (tienePermiso('instituciones')): ?>
                    <a href="instituciones.php" class="nav-link <?= ($paginaActual === 'instituciones.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                            <line x1="9" y1="6" x2="9" y2="6"></line>
                            <line x1="15" y1="6" x2="15" y2="6"></line>
                            <line x1="9" y1="10" x2="9" y2="10"></line>
                            <line x1="15" y1="10" x2="15" y2="10"></line>
                            <path d="M9 22v-4h6v4"></path>
                        </svg>
                        <span>Instituciones</span>
                    </a>
                <?php endif; ?>
                <?php if (tienePermiso('usuarios')): ?>
                    <a href="usuarios.php" class="nav-link <?= ($paginaActual === 'usuarios.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>Usuarios</span>
                    </a>
                <?php endif; ?>
                <?php if (tienePermiso('logs')): ?>
                    <a href="logs.php" class="nav-link <?= ($paginaActual === 'logs.php') ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <span>Auditoría / Logs</span>
                    </a>
                <?php endif; ?>
            </nav>

            <div class="nav-user-area">
                <?php if ($usuarioSesion): ?>
                    <div class="user-badge">
                        <span class="user-avatar">
                            <?= strtoupper(substr($usuarioSesion['nombres'] ?? 'U', 0, 1)) ?>
                        </span>
                        <div class="user-info">
                            <span class="user-name"><?= htmlspecialchars($usuarioSesion['nombres'] . ' ' . $usuarioSesion['apellidos']) ?></span>
                            <span class="user-role"><?= htmlspecialchars($usuarioSesion['rol'] ?? 'Usuario') ?></span>
                        </div>
                    </div>
                    <a href="logout.php" class="btn-logout" title="Cerrar Sesión">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Salir</span>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary btn-sm">Iniciar Sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="main-content">
