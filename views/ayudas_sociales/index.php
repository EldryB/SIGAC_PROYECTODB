<div class="card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Gestión de Ayudas Sociales</h1>
            <p class="card-subtitle">Registro y seguimiento de solicitudes de apoyo económico, médico y asistencial</p>
        </div>
        <a href="ayudas_sociales.php?action=crear" class="btn btn-primary">+ Nueva Ayuda</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="table-toolbar">
        <form method="GET" action="ayudas_sociales.php" class="search-form">
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Buscar por código, asunto o solicitante..." class="form-control">
            <button type="submit" class="btn btn-secondary">Buscar</button>
            <?php if (!empty($_GET['q'])): ?>
                <a href="ayudas_sociales.php" class="btn btn-outline">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Solicitante</th>
                    <th>Asunto y Tipo</th>
                    <th>Departamento</th>
                    <th>Prioridad</th>
                    <th>Montos (Bs / USD)</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ayudas)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No se encontraron ayudas sociales registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ayudas as $item): ?>
                        <tr>
                            <td><span class="badge badge-code"><?= htmlspecialchars($item['codigo_solicitud']) ?></span></td>
                            <td>
                                <strong><?= htmlspecialchars(trim($item['solicitante_nombres'] . ' ' . ($item['solicitante_apellidos'] ?? ''))) ?></strong>
                                <div class="text-date"><?= htmlspecialchars($item['cedula_rif']) ?></div>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($item['asunto']) ?></strong>
                                <div class="text-date"><?= htmlspecialchars($item['tipo_nombre']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($item['departamento_nombre']) ?></td>
                            <td>
                                <?php if ($item['prioridad_codigo'] === 'URGENTE'): ?>
                                    <span class="badge badge-delete"><?= htmlspecialchars($item['prioridad_nombre']) ?></span>
                                <?php elseif ($item['prioridad_codigo'] === 'ALTA'): ?>
                                    <span class="badge badge-update"><?= htmlspecialchars($item['prioridad_nombre']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><?= htmlspecialchars($item['prioridad_nombre']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div>Sol: <?= number_format((float)$item['monto_solicitado_bs'], 2) ?> Bs / $<?= number_format((float)$item['monto_solicitado_usd'], 2) ?></div>
                                <div class="text-date">Apr: <?= number_format((float)$item['monto_aprobado_bs'], 2) ?> Bs / $<?= number_format((float)$item['monto_aprobado_usd'], 2) ?></div>
                            </td>
                            <td>
                                <?php if (in_array($item['estado_codigo'], ['APROBADA', 'EJECUTADA', 'CERRADA'])): ?>
                                    <span class="badge badge-success"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php elseif ($item['estado_codigo'] === 'NO_APROBADA'): ?>
                                    <span class="badge badge-delete"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-module"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="text-date"><?= htmlspecialchars($item['fecha_solicitud']) ?></span></td>
                            <td class="text-right table-actions">
                                <a href="ayudas_sociales.php?action=editar&id=<?= (int)$item['id_ayuda'] ?>" class="btn btn-sm btn-outline">Editar</a>
                                <form method="POST" action="ayudas_sociales.php?action=eliminar" style="display:inline-block;" onsubmit="return confirm('¿Está seguro de eliminar esta solicitud de ayuda?');">
                                    <input type="hidden" name="id" value="<?= (int)$item['id_ayuda'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
