<?php
require_once __DIR__ . '/config/auth.php';
requerirAutenticacion();

$error = $_GET['err'] ?? null;
require __DIR__ . '/views/layouts/header.php';
?>

<div class="dashboard-container">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="welcome-hero">
        <div class="welcome-hero-content">
            <span class="welcome-pill">Panel Principal</span>
            <h1 class="welcome-title">Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombres'] . ' ' . $_SESSION['usuario']['apellidos']) ?></h1>
            <p class="welcome-desc">
                Sistema Integral de Gestión (SIGAC). Desde aquí puede acceder a los módulos asignados según su rol en el sistema.
            </p>
        </div>
        <div class="welcome-hero-meta">
            <div class="meta-item">
                <span class="meta-label">Correo</span>
                <span class="meta-value"><?= htmlspecialchars($_SESSION['usuario']['correo'] ?? 'Sin correo') ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Rol Asignado</span>
                <span class="meta-value"><?= htmlspecialchars($_SESSION['usuario']['rol'] ?? 'Sin rol') ?></span>
            </div>
        </div>
    </div>

    <div class="modules-section">
        <div class="section-header">
            <h2 class="section-title">Módulos Disponibles</h2>
            <p class="section-subtitle">Opciones habilitadas para su rol de <?= htmlspecialchars($_SESSION['usuario']['rol'] ?? 'usuario') ?></p>
        </div>

        <div class="modules-grid">
            <?php if (tienePermiso('tipos_ayuda')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-blue">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </div>
                        <span class="badge badge-success">Operativo</span>
                    </div>
                    <h3 class="module-title">Tipos de Ayuda</h3>
                    <p class="module-description">
                        Administración y mantenimiento del catálogo de tipos de ayudas sociales, económicas y asistenciales otorgadas a la comunidad.
                    </p>
                    <div class="module-footer">
                        <a href="tipos_ayuda.php" class="btn btn-primary btn-block">
                            <span>Gestionar Tipos de Ayuda</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (tienePermiso('solicitantes')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-blue">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <span class="badge badge-success">Operativo</span>
                    </div>
                    <h3 class="module-title">Solicitantes</h3>
                    <p class="module-description">
                        Registro y gestión de personas naturales, jurídicas y organizaciones sociales junto con sus datos de contacto.
                    </p>
                    <div class="module-footer">
                        <a href="solicitantes.php" class="btn btn-primary btn-block">
                            <span>Gestionar Solicitantes</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (tienePermiso('ayudas_sociales')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-blue">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </div>
                        <span class="badge badge-success">Operativo</span>
                    </div>
                    <h3 class="module-title">Ayudas Sociales</h3>
                    <p class="module-description">
                        Registro y seguimiento de solicitudes de apoyo económico, médico y asistencial vinculadas a solicitantes y departamentos.
                    </p>
                    <div class="module-footer">
                        <a href="ayudas_sociales.php" class="btn btn-primary btn-block">
                            <span>Gestionar Ayudas</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (tienePermiso('comunicaciones_internas')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-blue">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                                <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                            </svg>
                        </div>
                        <span class="badge badge-success">Operativo</span>
                    </div>
                    <h3 class="module-title">Comunicaciones Internas</h3>
                    <p class="module-description">
                        Gestión de memorandos, circulares y oficios emitidos entre dependencias internas de la organización.
                    </p>
                    <div class="module-footer">
                        <a href="comunicaciones_internas.php" class="btn btn-primary btn-block">
                            <span>Gestionar Com. Internas</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (tienePermiso('comunicaciones_externas')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-blue">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </div>
                        <span class="badge badge-success">Operativo</span>
                    </div>
                    <h3 class="module-title">Comunicaciones Externas</h3>
                    <p class="module-description">
                        Control de correspondencia entrante y saliente entre los departamentos internos y entes u organismos externos.
                    </p>
                    <div class="module-footer">
                        <a href="comunicaciones_externas.php" class="btn btn-primary btn-block">
                            <span>Gestionar Com. Externas</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (tienePermiso('instituciones')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-blue">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                                <line x1="9" y1="6" x2="9" y2="6"></line>
                                <line x1="15" y1="6" x2="15" y2="6"></line>
                                <line x1="9" y1="10" x2="9" y2="10"></line>
                                <line x1="15" y1="10" x2="15" y2="10"></line>
                                <path d="M9 22v-4h6v4"></path>
                            </svg>
                        </div>
                        <span class="badge badge-success">Administración</span>
                    </div>
                    <h3 class="module-title">Instituciones</h3>
                    <p class="module-description">
                        Registro y mantenimiento de dependencias internas y entes externos utilizados en solicitudes y comunicaciones.
                    </p>
                    <div class="module-footer">
                        <a href="instituciones.php" class="btn btn-primary btn-block">
                            <span>Gestionar Instituciones</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (tienePermiso('usuarios')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-blue">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <span class="badge badge-success">Administración</span>
                    </div>
                    <h3 class="module-title">Usuarios</h3>
                    <p class="module-description">
                        Administración completa de usuarios del sistema, roles asignados, estados y cambio de contraseñas.
                    </p>
                    <div class="module-footer">
                        <a href="usuarios.php" class="btn btn-primary btn-block">
                            <span>Gestionar Usuarios</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (tienePermiso('logs')): ?>
                <div class="module-card">
                    <div class="module-card-top">
                        <div class="module-icon-box bg-slate">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </div>
                        <span class="badge badge-info">Auditoría</span>
                    </div>
                    <h3 class="module-title">Registro de Auditoría</h3>
                    <p class="module-description">
                        Supervisión y control detallado de eventos en base de datos (INSERT, UPDATE, DELETE), usuarios ejecutores, direcciones IP y datos previos.
                    </p>
                    <div class="module-footer">
                        <a href="logs.php" class="btn btn-secondary btn-block">
                            <span>Consultar Auditoría</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
