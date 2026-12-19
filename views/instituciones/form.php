<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title"><?= isset($institucion['id_institucion']) && $institucion['id_institucion'] ? 'Editar Institución' : 'Nueva Institución' ?></h1>
            <p class="card-subtitle">Complete los datos de la dependencia interna o ente externo</p>
        </div>
        <a href="instituciones.php" class="btn btn-outline">&larr; Volver al Listado</a>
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

    <form method="POST" action="instituciones.php?action=guardar" class="form-grid">
        <input type="hidden" name="id_institucion" value="<?= htmlspecialchars($institucion['id_institucion'] ?? '') ?>">

        <div class="form-row-2">
            <div class="form-group">
                <label for="codigo" class="form-label">Código Único *</label>
                <input type="text" id="codigo" name="codigo" required minlength="2" maxlength="30"
                       value="<?= htmlspecialchars($institucion['codigo'] ?? '') ?>"
                       placeholder="Ej: DEP-RRHH o EXT-SALUD" class="form-control" style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label for="tipo_institucion" class="form-label">Tipo *</label>
                <select id="tipo_institucion" name="tipo_institucion" class="form-control" required>
                    <?php $tipoSel = $institucion['tipo_institucion'] ?? 'INTERNO'; ?>
                    <option value="INTERNO" <?= ($tipoSel === 'INTERNO') ? 'selected' : '' ?>>Dependencia Interna (INTERNO)</option>
                    <option value="EXTERNO" <?= ($tipoSel === 'EXTERNO') ? 'selected' : '' ?>>Institución Externa (EXTERNO)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="nombre" class="form-label">Nombre de la Institución / Dependencia *</label>
            <input type="text" id="nombre" name="nombre" required minlength="3" maxlength="150"
                   value="<?= htmlspecialchars($institucion['nombre'] ?? '') ?>"
                   placeholder="Ej: Gerencia de Atención Social" class="form-control">
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="responsable_contacto" class="form-label">Responsable o Contacto</label>
                <input type="text" id="responsable_contacto" name="responsable_contacto" maxlength="150"
                       value="<?= htmlspecialchars($institucion['responsable_contacto'] ?? '') ?>"
                       placeholder="Opcional" class="form-control">
            </div>

            <div class="form-group">
                <label for="id_estado_institucion" class="form-label">Estado *</label>
                <select id="id_estado_institucion" name="id_estado_institucion" class="form-control" required>
                    <?php
                    $estSel = (int)($institucion['id_estado_institucion'] ?? 1);
                    foreach ($estados as $e):
                    ?>
                        <option value="<?= (int)$e['id_estado_institucion'] ?>" <?= ($estSel === (int)$e['id_estado_institucion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Institución</button>
            <a href="instituciones.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
