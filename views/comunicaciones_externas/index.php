<div class="card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Comunicaciones Externas</h1>
            <p class="card-subtitle">Correspondencia recibida y enviada hacia entes u organismos externos</p>
        </div>
        <a href="comunicaciones_externas.php?action=crear" class="btn btn-primary">+ Nueva Comunicación</a>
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
        <form method="GET" action="comunicaciones_externas.php" class="search-form">
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Buscar por oficio, asunto o institución..." class="form-control">
            <button type="submit" class="btn btn-secondary">Buscar</button>
            <?php if (!empty($_GET['q'])): ?>
                <a href="comunicaciones_externas.php" class="btn btn-outline">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nro. Oficio</th>
                    <th>Dirección</th>
                    <th>Asunto y Tipo</th>
                    <th>Institución Externa</th>
                    <th>Dep. Interno</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($comunicaciones)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No se encontraron comunicaciones externas registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($comunicaciones as $item): ?>
                        <tr>
                            <td><span class="badge badge-code"><?= htmlspecialchars($item['nro_oficio']) ?></span></td>
                            <td>
                                <?php if ($item['tipo_direccion'] === 'ENTRANTE'): ?>
                                    <span class="badge badge-insert">ENTRANTE</span>
                                <?php else: ?>
                                    <span class="badge badge-update">SALIENTE</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($item['asunto']) ?></strong>
                                <div class="text-date"><?= htmlspecialchars($item['tipo_nombre']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($item['institucion_externa_nombre']) ?></td>
                            <td><?= htmlspecialchars($item['departamento_interno_nombre']) ?></td>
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
                                <?php if (in_array($item['estado_codigo'], ['ENVIADA', 'ARCHIVADA'])): ?>
                                    <span class="badge badge-success"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-module"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="text-date"><?= htmlspecialchars($item['fecha_documento']) ?></span></td>
                            <td class="text-right table-actions">
                                <a href="comunicaciones_externas.php?action=editar&id=<?= (int)$item['id_comunicacion_externa'] ?>" class="btn btn-sm btn-outline">Editar</a>
                                <form method="POST" action="comunicaciones_externas.php?action=eliminar" style="display:inline-block;" onsubmit="return confirm('¿Está seguro de eliminar esta comunicación externa?');">
                                    <input type="hidden" name="id" value="<?= (int)$item['id_comunicacion_externa'] ?>">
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
