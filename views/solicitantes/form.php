<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title"><?= isset($solicitante['id_solicitante']) && $solicitante['id_solicitante'] ? 'Editar Solicitante' : 'Nuevo Solicitante' ?></h1>
            <p class="card-subtitle">Complete los datos personales y de contacto del solicitante</p>
        </div>
        <a href="solicitantes.php" class="btn btn-outline">&larr; Volver al Listado</a>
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

    <form method="POST" action="solicitantes.php?action=guardar" class="form-grid">
        <input type="hidden" name="id_solicitante" value="<?= htmlspecialchars($solicitante['id_solicitante'] ?? '') ?>">

        <div class="form-group">
            <label for="cedula_rif" class="form-label">Cédula / RIF *</label>
            <input type="text" id="cedula_rif" name="cedula_rif" required minlength="5" maxlength="30"
                   value="<?= htmlspecialchars($solicitante['cedula_rif'] ?? '') ?>"
                   placeholder="Ej: V-18500123 o J-30123456-7" class="form-control" style="text-transform: uppercase;">
        </div>

        <div class="form-group">
            <label for="id_tipo_solicitante" class="form-label">Tipo de Solicitante *</label>
            <select id="id_tipo_solicitante" name="id_tipo_solicitante" class="form-control" required>
                <?php
                $tipoSeleccionado = (int)($solicitante['id_tipo_solicitante'] ?? 1);
                foreach ($tipos as $t):
                ?>
                    <option value="<?= (int)$t['id_tipo_solicitante'] ?>" <?= ($tipoSeleccionado === (int)$t['id_tipo_solicitante']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nombres" class="form-label">Nombres / Razón Social *</label>
            <input type="text" id="nombres" name="nombres" required minlength="2" maxlength="100"
                   value="<?= htmlspecialchars($solicitante['nombres'] ?? '') ?>"
                   placeholder="Ej: María Fernanda o Asociación Civil..." class="form-control">
        </div>

        <div class="form-group">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" maxlength="100"
                   value="<?= htmlspecialchars($solicitante['apellidos'] ?? '') ?>"
                   placeholder="Opcional para personas jurídicas" class="form-control">
        </div>

        <div class="form-group">
            <label for="persona_contacto" class="form-label">Persona de Contacto</label>
            <input type="text" id="persona_contacto" name="persona_contacto" maxlength="150"
                   value="<?= htmlspecialchars($solicitante['persona_contacto'] ?? '') ?>"
                   placeholder="Opcional si representa a una organización" class="form-control">
        </div>

        <div class="form-group">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento"
                   value="<?= htmlspecialchars($solicitante['fecha_nacimiento'] ?? '') ?>"
                   class="form-control">
        </div>

        <div class="form-group">
            <label for="telefono" class="form-label">Teléfono Principal</label>
            <input type="text" id="telefono" name="telefono" maxlength="20"
                   value="<?= htmlspecialchars($solicitante['telefono'] ?? '') ?>"
                   placeholder="Ej: 04141234567" class="form-control">
            <small class="form-hint">Solo dígitos (7 a 20 caracteres, puede iniciar con +)</small>
        </div>

        <div class="form-group">
            <label for="correo" class="form-label">Correo Electrónico</label>
            <input type="email" id="correo" name="correo" maxlength="150"
                   value="<?= htmlspecialchars($solicitante['correo'] ?? '') ?>"
                   placeholder="Ej: solicitante@correo.com" class="form-control">
        </div>

        <div class="form-group">
            <label for="direccion" class="form-label">Dirección de Habitación / Sede</label>
            <textarea id="direccion" name="direccion" rows="2" class="form-control" placeholder="Mínimo 5 caracteres"><?= htmlspecialchars($solicitante['direccion'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="id_estado_solicitante" class="form-label">Estado *</label>
            <select id="id_estado_solicitante" name="id_estado_solicitante" class="form-control" required>
                <?php
                $estadoSeleccionado = (int)($solicitante['id_estado_solicitante'] ?? 1);
                foreach ($estados as $e):
                ?>
                    <option value="<?= (int)$e['id_estado_solicitante'] ?>" <?= ($estadoSeleccionado === (int)$e['id_estado_solicitante']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Solicitante</button>
            <a href="solicitantes.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
