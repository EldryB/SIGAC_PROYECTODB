<div class="card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Gestión de Solicitantes</h1>
            <p class="card-subtitle">Registro y administración de personas naturales, jurídicas y organizaciones</p>
        </div>
        <a href="solicitantes.php?action=crear" class="btn btn-primary">+ Nuevo Solicitante</a>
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
        <form method="GET" action="solicitantes.php" class="search-form">
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Buscar por cédula, RIF o nombre..." class="form-control">
            <button type="submit" class="btn btn-secondary">Buscar</button>
            <?php if (!empty($_GET['q'])): ?>
                <a href="solicitantes.php" class="btn btn-outline">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cédula / RIF</th>
                    <th>Nombre / Razón Social</th>
                    <th>Tipo</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($solicitantes)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No se encontraron solicitantes registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($solicitantes as $item): ?>
                        <tr>
                            <td><?= (int)$item['id_solicitante'] ?></td>
                            <td><span class="badge badge-code"><?= htmlspecialchars($item['cedula_rif']) ?></span></td>
                            <td>
                                <strong><?= htmlspecialchars(trim($item['nombres'] . ' ' . ($item['apellidos'] ?? ''))) ?></strong>
                                <?php if (!empty($item['persona_contacto'])): ?>
                                    <div class="text-date">Contacto: <?= htmlspecialchars($item['persona_contacto']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-module"><?= htmlspecialchars($item['tipo_nombre']) ?></span></td>
                            <td><?= !empty($item['telefono']) ? htmlspecialchars($item['telefono']) : '<span class="text-muted">&mdash;</span>' ?></td>
                            <td><?= !empty($item['correo']) ? htmlspecialchars($item['correo']) : '<span class="text-muted">&mdash;</span>' ?></td>
                            <td>
                                <?php if ($item['estado_codigo'] === 'ACTIVO'): ?>
                                    <span class="badge badge-success"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php elseif ($item['estado_codigo'] === 'OBSERVADO'): ?>
                                    <span class="badge badge-update"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right table-actions">
                                <a href="solicitantes.php?action=editar&id=<?= (int)$item['id_solicitante'] ?>" class="btn btn-sm btn-outline">Editar</a>
                                <form method="POST" action="solicitantes.php?action=eliminar" style="display:inline-block;" onsubmit="return confirm('¿Está seguro de eliminar este solicitante?');">
                                    <input type="hidden" name="id" value="<?= (int)$item['id_solicitante'] ?>">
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
