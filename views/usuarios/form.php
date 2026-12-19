<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title"><?= isset($usuario['id_usuario']) && $usuario['id_usuario'] ? 'Editar Usuario' : 'Nuevo Usuario' ?></h1>
            <p class="card-subtitle">Complete los datos personales, correo de acceso y rol asignado</p>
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

    <form method="POST" action="usuarios.php?action=guardar" class="form-grid" autocomplete="off">
        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuario['id_usuario'] ?? '') ?>">

        <div class="form-row-2">
            <div class="form-group">
                <label for="cedula" class="form-label">Cédula *</label>
                <input type="text" id="cedula" name="cedula" required minlength="5" maxlength="20"
                       value="<?= htmlspecialchars($usuario['cedula'] ?? '') ?>"
                       placeholder="Ej: V-19000123" class="form-control" style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label for="correo" class="form-label">Correo Electrónico *</label>
                <input type="email" id="correo" name="correo" required maxlength="150"
                       value="<?= htmlspecialchars($usuario['correo'] ?? '') ?>"
                       placeholder="usuario@sigac.com" class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="nombres" class="form-label">Nombres *</label>
                <input type="text" id="nombres" name="nombres" required minlength="2" maxlength="100"
                       value="<?= htmlspecialchars($usuario['nombres'] ?? '') ?>"
                       placeholder="Nombres" class="form-control">
            </div>

            <div class="form-group">
                <label for="apellidos" class="form-label">Apellidos *</label>
                <input type="text" id="apellidos" name="apellidos" required minlength="2" maxlength="100"
                       value="<?= htmlspecialchars($usuario['apellidos'] ?? '') ?>"
                       placeholder="Apellidos" class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="id_rol" class="form-label">Rol *</label>
                <select id="id_rol" name="id_rol" class="form-control" required>
                    <?php
                    $rolSel = (int)($usuario['id_rol'] ?? 3);
                    foreach ($roles as $r):
                    ?>
                        <option value="<?= (int)$r['id_rol'] ?>" <?= ($rolSel === (int)$r['id_rol']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_estado_usuario" class="form-label">Estado *</label>
                <select id="id_estado_usuario" name="id_estado_usuario" class="form-control" required>
                    <?php
                    $estSel = (int)($usuario['id_estado_usuario'] ?? 1);
                    foreach ($estados as $e):
                    ?>
                        <option value="<?= (int)$e['id_estado_usuario'] ?>" <?= ($estSel === (int)$e['id_estado_usuario']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <?php if (empty($usuario['id_usuario'])): ?>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="password" class="form-label">Contraseña *</label>
                    <input type="password" id="password" name="password" required minlength="6" class="form-control" placeholder="Mínimo 6 caracteres">
                </div>

                <div class="form-group">
                    <label for="password_confirm" class="form-label">Confirmar Contraseña *</label>
                    <input type="password" id="password_confirm" name="password_confirm" required minlength="6" class="form-control" placeholder="Repita la contraseña">
                </div>
            </div>
        <?php endif; ?>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Usuario</button>
            <a href="usuarios.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
