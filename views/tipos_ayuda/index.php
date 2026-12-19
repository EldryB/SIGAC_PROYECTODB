<div class="card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Gestión de Tipos de Ayuda y Solicitud</h1>
            <p class="card-subtitle">Administración de tipos de trámites disponibles en el sistema</p>
        </div>
        <a href="tipos_ayuda.php?action=crear" class="btn btn-primary">+ Nuevo Tipo</a>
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
        <form method="GET" action="tipos_ayuda.php" class="search-form">
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Buscar por código o nombre..." class="form-control">
            <button type="submit" class="btn btn-secondary">Buscar</button>
            <?php if (!empty($_GET['q'])): ?>
                <a href="tipos_ayuda.php" class="btn btn-outline">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Módulo</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tipos)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No se encontraron registros.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tipos as $item): ?>
                        <tr>
                            <td><?= (int)$item['id_tipo_comunicacion'] ?></td>
                            <td><span class="badge badge-code"><?= htmlspecialchars($item['codigo']) ?></span></td>
                            <td><strong><?= htmlspecialchars($item['nombre']) ?></strong></td>
                            <td><span class="badge badge-module"><?= htmlspecialchars($item['modulo_aplicable']) ?></span></td>
                            <td>
                                <?php if ($item['activo']): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right table-actions">
                                <a href="tipos_ayuda.php?action=editar&id=<?= (int)$item['id_tipo_comunicacion'] ?>" class="btn btn-sm btn-outline">Editar</a>
                                <form method="POST" action="tipos_ayuda.php?action=eliminar" style="display:inline-block;" onsubmit="return confirm('¿Está seguro de eliminar este registro?');">
                                    <input type="hidden" name="id" value="<?= (int)$item['id_tipo_comunicacion'] ?>">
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
