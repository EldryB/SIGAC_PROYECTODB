<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title"><?= isset($comunicacion['id_comunicacion_externa']) && $comunicacion['id_comunicacion_externa'] ? 'Editar Comunicación Externa' : 'Nueva Comunicación Externa' ?></h1>
            <p class="card-subtitle">Complete los datos del oficio recibido o enviado</p>
        </div>
        <a href="comunicaciones_externas.php" class="btn btn-outline">&larr; Volver al Listado</a>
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

    <form method="POST" action="comunicaciones_externas.php?action=guardar" class="form-grid">
        <input type="hidden" name="id_comunicacion_externa" value="<?= htmlspecialchars($comunicacion['id_comunicacion_externa'] ?? '') ?>">

        <div class="form-row-2">
            <div class="form-group">
                <label for="nro_oficio" class="form-label">Número de Oficio *</label>
                <input type="text" id="nro_oficio" name="nro_oficio" required minlength="2" maxlength="50"
                       value="<?= htmlspecialchars($comunicacion['nro_oficio'] ?? '') ?>"
                       placeholder="Ej: CE-2026-0001" class="form-control" style="text-transform: uppercase;">
            </div>

            <div class="form-group">
                <label for="tipo_direccion" class="form-label">Dirección del Trámite *</label>
                <select id="tipo_direccion" name="tipo_direccion" class="form-control" required>
                    <?php $dirSel = $comunicacion['tipo_direccion'] ?? 'ENTRANTE'; ?>
                    <option value="ENTRANTE" <?= ($dirSel === 'ENTRANTE') ? 'selected' : '' ?>>Entrante (Recibida)</option>
                    <option value="SALIENTE" <?= ($dirSel === 'SALIENTE') ? 'selected' : '' ?>>Saliente (Enviada)</option>
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="id_institucion_externa" class="form-label">Institución Externa *</label>
                <select id="id_institucion_externa" name="id_institucion_externa" class="form-control" required>
                    <option value="">Seleccione institución...</option>
                    <?php
                    $extSel = (int)($comunicacion['id_institucion_externa'] ?? 0);
                    foreach ($institucionesExternas as $ie):
                    ?>
                        <option value="<?= (int)$ie['id_institucion'] ?>" <?= ($extSel === (int)$ie['id_institucion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ie['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_departamento_interno" class="form-label">Departamento Interno *</label>
                <select id="id_departamento_interno" name="id_departamento_interno" class="form-control" required>
                    <option value="">Seleccione departamento...</option>
                    <?php
                    $depSel = (int)($comunicacion['id_departamento_interno'] ?? 0);
                    foreach ($departamentosInternos as $di):
                    ?>
                        <option value="<?= (int)$di['id_institucion'] ?>" <?= ($depSel === (int)$di['id_institucion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($di['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="id_tipo_comunicacion" class="form-label">Tipo de Comunicación *</label>
                <select id="id_tipo_comunicacion" name="id_tipo_comunicacion" class="form-control" required>
                    <option value="">Seleccione tipo...</option>
                    <?php
                    $tipoSel = (int)($comunicacion['id_tipo_comunicacion'] ?? 0);
                    foreach ($tipos as $t):
                    ?>
                        <option value="<?= (int)$t['id_tipo_comunicacion'] ?>" <?= ($tipoSel === (int)$t['id_tipo_comunicacion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fecha_documento" class="form-label">Fecha del Documento *</label>
                <input type="date" id="fecha_documento" name="fecha_documento" required
                       value="<?= htmlspecialchars($comunicacion['fecha_documento'] ?? date('Y-m-d')) ?>"
                       class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="id_prioridad" class="form-label">Prioridad *</label>
                <select id="id_prioridad" name="id_prioridad" class="form-control" required>
                    <?php
                    $prioSel = (int)($comunicacion['id_prioridad'] ?? 2);
                    foreach ($prioridades as $p):
                    ?>
                        <option value="<?= (int)$p['id_prioridad'] ?>" <?= ($prioSel === (int)$p['id_prioridad']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_estado" class="form-label">Estado *</label>
                <select id="id_estado" name="id_estado" class="form-control" required>
                    <?php
                    $estSel = (int)($comunicacion['id_estado'] ?? 1);
                    foreach ($estados as $e):
                    ?>
                        <option value="<?= (int)$e['id_estado_externo'] ?>" <?= ($estSel === (int)$e['id_estado_externo']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label for="persona_contacto" class="form-label">Persona de Contacto</label>
                <input type="text" id="persona_contacto" name="persona_contacto" maxlength="150"
                       value="<?= htmlspecialchars($comunicacion['persona_contacto'] ?? '') ?>"
                       placeholder="Nombre del enlace o remitente" class="form-control">
            </div>

            <div class="form-group">
                <label for="telefono_contacto" class="form-label">Teléfono de Contacto</label>
                <input type="text" id="telefono_contacto" name="telefono_contacto" maxlength="50"
                       value="<?= htmlspecialchars($comunicacion['telefono_contacto'] ?? '') ?>"
                       placeholder="Opcional" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label for="asunto" class="form-label">Asunto *</label>
            <input type="text" id="asunto" name="asunto" required minlength="3" maxlength="255"
                   value="<?= htmlspecialchars($comunicacion['asunto'] ?? '') ?>"
                   placeholder="Asunto de la comunicación" class="form-control">
        </div>

        <div class="form-group">
            <label for="descripcion" class="form-label">Descripción *</label>
            <textarea id="descripcion" name="descripcion" rows="3" required class="form-control" placeholder="Detalle de la comunicación"><?= htmlspecialchars($comunicacion['descripcion'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Comunicación</button>
            <a href="comunicaciones_externas.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../layouts/historial.php'; ?>
