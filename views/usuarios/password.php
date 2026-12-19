<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Cambiar Contraseña</h1>
            <p class="card-subtitle">
                Usuario: <strong><?= htmlspecialchars(trim($usuario['nombres'] . ' ' . $usuario['apellidos'])) ?></strong>
                (<?= htmlspecialchars($usuario['correo'] ?? '') ?>) &mdash; Rol: <?= htmlspecialchars($usuario['rol_nombre']) ?>
            </p>
        </div>
        <a href="usuarios.php" class="btn btn-outline">&larr; Volver al Listado</a>
    </div>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errores as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="usuarios.php?action=guardar_password" class="form-grid" autocomplete="off">
        <input type="hidden" name="id_usuario" value="<?= (int)$usuario['id_usuario'] ?>">

        <div class="form-group">
            <label for="password" class="form-label">Nueva Contraseña *</label>
            <input type="password" id="password" name="password" required minlength="6" class="form-control" placeholder="Mínimo 6 caracteres">
        </div>

        <div class="form-group">
            <label for="password_confirm" class="form-label">Confirmar Nueva Contraseña *</label>
            <input type="password" id="password_confirm" name="password_confirm" required minlength="6" class="form-control" placeholder="Repita la contraseña">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Actualizar Contraseña</button>
            <a href="usuarios.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
