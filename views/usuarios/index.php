<div class="card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Gestión de Usuarios</h1>
            <p class="card-subtitle">Administración de usuarios, roles asignados, contraseñas y altas/bajas del sistema</p>
        </div>
        <a href="usuarios.php?action=crear" class="btn btn-primary">+ Nuevo Usuario</a>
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
        <form method="GET" action="usuarios.php" class="search-form">
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Buscar por nombre, correo, cédula o rol..." class="form-control">
            <button type="submit" class="btn btn-secondary">Buscar</button>
            <?php if (!empty($_GET['q'])): ?>
                <a href="usuarios.php" class="btn btn-outline">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Correo Electrónico</th>
                    <th>Cédula</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($usuarios)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No se encontraron usuarios.</td>
                    </tr>
                <?php else: ?>
                    <?php $idActual = (int)($_SESSION['usuario']['id_usuario'] ?? 0); ?>
                    <?php foreach ($usuarios as $item): ?>
                        <tr>
                            <td><?= (int)$item['id_usuario'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars(trim($item['nombres'] . ' ' . $item['apellidos'])) ?></strong>
                                <?php if ((int)$item['id_usuario'] === $idActual): ?>
                                    <span class="badge badge-info">Tú</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['correo'] ?? 'Sin correo') ?></td>
                            <td><span class="badge badge-code"><?= htmlspecialchars($item['cedula']) ?></span></td>
                            <td><span class="badge badge-module"><?= htmlspecialchars($item['rol_nombre']) ?></span></td>
                            <td>
                                <?php if ($item['estado_codigo'] === 'ACTIVO'): ?>
                                    <span class="badge badge-success"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php else: ?>
                                    <span class="badge badge-delete"><?= htmlspecialchars($item['estado_nombre']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-right table-actions">
                                <a href="usuarios.php?action=editar&id=<?= (int)$item['id_usuario'] ?>" class="btn btn-sm btn-outline">Editar</a>
                                <a href="usuarios.php?action=cambiar_password&id=<?= (int)$item['id_usuario'] ?>" class="btn btn-sm btn-secondary">Clave</a>
                                <?php if ((int)$item['id_usuario'] !== $idActual): ?>
                                    <form method="POST" action="usuarios.php?action=eliminar" style="display:inline-block;" onsubmit="return confirm('¿Está seguro de eliminar este usuario?');">
                                        <input type="hidden" name="id" value="<?= (int)$item['id_usuario'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
