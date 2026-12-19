<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title"><?= isset($ayuda['id_ayuda']) && $ayuda['id_ayuda'] ? 'Editar Ayuda Social' : 'Nueva Ayuda Social' ?></h1>
            <p class="card-subtitle">Complete los datos de la solicitud de ayuda social</p>
        </div>
        <a href="ayudas_sociales.php" class="btn btn-outline">&larr; Volver al Listado</a>
    </div>

    <?php if (empty($solicitantes)): ?>
        <div class="alert alert-danger">
            No existen solicitantes activos registrados. Primero debe crear al menos un solicitante para poder registrar una ayuda social.
        </div>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errores as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="ayudas_sociales.php?action=guardar" class="form-grid">
        <input type="hidden" name="id_ayuda" value="<?= htmlspecialchars($ayuda['id_ayuda'] ?? '') ?>">

        <div class="form-row-2">
            <div class="form-group">
                <label for="codigo_solicitud" class="form-label">Código de Solicitud *</label>
                <input type="text" id="codigo_solicitud" name="codigo_solicitud" required minlength="2" maxlength="50"
                       value="<?= htmlspecialchars($ayuda['codigo_solicitud'] ?? '') ?>"
                       placeholder="Ej: AYU-2026-0001" class="form-control" style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label for="fecha_solicitud" class="form-label">Fecha de Solicitud *</label>
                <input type="date" id="fecha_solicitud" name="fecha_solicitud" required
                       value="<?= htmlspecialchars($ayuda['fecha_solicitud'] ?? date('Y-m-d')) ?>"
                       class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label for="id_solicitante" class="form-label">Solicitante *</label>
            <select id="id_solicitante" name="id_solicitante" class="form-control" required>
                <option value="">Seleccione un solicitante...</option>
                <?php
                $solSeleccionado = (int)($ayuda['id_solicitante'] ?? 0);
                foreach ($solicitantes as $s):
                ?>
                    <option value="<?= (int)$s['id_solicitante'] ?>" <?= ($solSeleccionado === (int)$s['id_solicitante']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['cedula_rif'] . ' - ' . trim($s['nombres'] . ' ' . ($s['apellidos'] ?? ''))) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="id_tipo_comunicacion" class="form-label">Tipo de Ayuda *</label>
                <select id="id_tipo_comunicacion" name="id_tipo_comunicacion" class="form-control" required>
                    <option value="">Seleccione un tipo...</option>
                    <?php
                    $tipoSeleccionado = (int)($ayuda['id_tipo_comunicacion'] ?? 0);
                    foreach ($tipos as $t):
                    ?>
                        <option value="<?= (int)$t['id_tipo_comunicacion'] ?>" <?= ($tipoSeleccionado === (int)$t['id_tipo_comunicacion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_departamento_ejecutor" class="form-label">Departamento Ejecutor *</label>
                <select id="id_departamento_ejecutor" name="id_departamento_ejecutor" class="form-control" required>
                    <option value="">Seleccione un departamento...</option>
                    <?php
                    $depSeleccionado = (int)($ayuda['id_departamento_ejecutor'] ?? 0);
                    foreach ($departamentos as $d):
                    ?>
                        <option value="<?= (int)$d['id_institucion'] ?>" <?= ($depSeleccionado === (int)$d['id_institucion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="id_prioridad" class="form-label">Prioridad *</label>
                <select id="id_prioridad" name="id_prioridad" class="form-control" required>
                    <?php
                    $prioSeleccionada = (int)($ayuda['id_prioridad'] ?? 2);
                    foreach ($prioridades as $p):
                    ?>
                        <option value="<?= (int)$p['id_prioridad'] ?>" <?= ($prioSeleccionada === (int)$p['id_prioridad']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_estado" class="form-label">Estado *</label>
                <select id="id_estado" name="id_estado" class="form-control" required>
                    <?php
                    $estSeleccionado = (int)($ayuda['id_estado'] ?? 1);
                    foreach ($estados as $e):
                    ?>
                        <option value="<?= (int)$e['id_estado_ayuda'] ?>" <?= ($estSeleccionado === (int)$e['id_estado_ayuda']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="asunto" class="form-label">Asunto *</label>
            <input type="text" id="asunto" name="asunto" required minlength="3" maxlength="255"
                   value="<?= htmlspecialchars($ayuda['asunto'] ?? '') ?>"
                   placeholder="Resumen breve de la solicitud" class="form-control">
        </div>

        <div class="form-group">
            <label for="descripcion" class="form-label">Descripción Detallada *</label>
            <textarea id="descripcion" name="descripcion" rows="3" required class="form-control" placeholder="Detalle de la solicitud y motivo de la ayuda"><?= htmlspecialchars($ayuda['descripcion'] ?? '') ?></textarea>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="monto_solicitado_bs" class="form-label">Monto Solicitado (Bs.)</label>
                <input type="number" id="monto_solicitado_bs" name="monto_solicitado_bs" step="0.01" min="0"
                       value="<?= htmlspecialchars($ayuda['monto_solicitado_bs'] ?? '0.00') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="monto_solicitado_usd" class="form-label">Monto Solicitado (USD)</label>
                <input type="number" id="monto_solicitado_usd" name="monto_solicitado_usd" step="0.01" min="0"
                       value="<?= htmlspecialchars($ayuda['monto_solicitado_usd'] ?? '0.00') ?>" class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="monto_aprobado_bs" class="form-label">Monto Aprobado (Bs.)</label>
                <input type="number" id="monto_aprobado_bs" name="monto_aprobado_bs" step="0.01" min="0"
                       value="<?= htmlspecialchars($ayuda['monto_aprobado_bs'] ?? '0.00') ?>" class="form-control">
            </div>

            <div class="form-group">
                <label for="monto_aprobado_usd" class="form-label">Monto Aprobado (USD)</label>
                <input type="number" id="monto_aprobado_usd" name="monto_aprobado_usd" step="0.01" min="0"
                       value="<?= htmlspecialchars($ayuda['monto_aprobado_usd'] ?? '0.00') ?>" class="form-control">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" <?= empty($solicitantes) ? 'disabled' : '' ?>>Guardar Ayuda Social</button>
            <a href="ayudas_sociales.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../layouts/historial.php'; ?>
