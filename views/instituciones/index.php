<div class="card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Instituciones y Dependencias</h1>
            <p class="card-subtitle">Administración de departamentos internos y entes externos vinculados al sistema</p>
        </div>
        <a href="instituciones.php?action=crear" class="btn btn-primary">+ Nueva Institución</a>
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
        <form method="GET" action="instituciones.php" class="search-form">
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Buscar por código, nombre o responsable..." class="form-control">
            <button type="submit" class="btn btn-secondary">Buscar</button>
            <?php if (!empty($_GET['q'])): ?>
                <a href="instituciones.php" class="btn btn-outline">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Responsable / Contacto</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($instituciones)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No se encontraron instituciones registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($instituciones as $item): ?>
                        <tr>
                            <td><span class="badge badge-code"><?= htmlspecialchars($item['codigo']) ?></span></td>
                            <td><strong><?= htmlspecialchars($item['nombre']) ?></strong></td>
                            <td>
                                <?php if ($item['tipo_institucion'] === 'INTERNO'): ?>
                                    <span class="badge badge-module">INTERNO</span>
                                <?php else: ?>
                                    <span class="badge badge-update">EXTERNO</span>
                                <?php endif; ?>
                            </td>
                            <td><?= !empty($item['responsable_contacto']) ? htmlspecialchars($item['responsable_contacto']) : '<span class="text-muted">&mdash;</span>' ?></td>
                            <td>
                                <?php if ($item['estado_codigo'] === 'ACTIVA'): ?>
                                    <span class="badge badge-success"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-delete"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right table-actions">
                                <a href="instituciones.php?action=editar&id=<?= (int)$item['id_institucion'] ?>" class="btn btn-sm btn-outline">Editar</a>
                                <form method="POST" action="instituciones.php?action=eliminar" style="display:inline-block;" onsubmit="return confirm('¿Está seguro de eliminar esta institución?');">
                                    <input type="hidden" name="id" value="<?= (int)$item['id_institucion'] ?>">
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
