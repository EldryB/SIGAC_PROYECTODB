<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title"><?= isset($comunicacion['id_comunicacion_interna']) && $comunicacion['id_comunicacion_interna'] ? 'Editar Comunicación Interna' : 'Nueva Comunicación Interna' ?></h1>
            <p class="card-subtitle">Complete los datos del oficio o memorando interno</p>
        </div>
        <a href="comunicaciones_internas.php" class="btn btn-outline">&larr; Volver al Listado</a>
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

    <form method="POST" action="comunicaciones_internas.php?action=guardar" class="form-grid">
        <input type="hidden" name="id_comunicacion_interna" value="<?= htmlspecialchars($comunicacion['id_comunicacion_interna'] ?? '') ?>">

        <div class="form-row-2">
            <div class="form-group">
                <label for="nro_oficio" class="form-label">Número de Oficio *</label>
                <input type="text" id="nro_oficio" name="nro_oficio" required minlength="2" maxlength="50"
                       value="<?= htmlspecialchars($comunicacion['nro_oficio'] ?? '') ?>"
                       placeholder="Ej: CI-2026-0001" class="form-control" style="text-transform: uppercase;">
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
                <label for="id_emisor" class="form-label">Dependencia Emisora *</label>
                <select id="id_emisor" name="id_emisor" class="form-control" required>
                    <option value="">Seleccione emisor...</option>
                    <?php
                    $emisorSel = (int)($comunicacion['id_emisor'] ?? 0);
                    foreach ($dependencias as $d):
                    ?>
                        <option value="<?= (int)$d['id_institucion'] ?>" <?= ($emisorSel === (int)$d['id_institucion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_receptor" class="form-label">Dependencia Receptora *</label>
                <select id="id_receptor" name="id_receptor" class="form-control" required>
                    <option value="">Seleccione receptor...</option>
                    <?php
                    $receptorSel = (int)($comunicacion['id_receptor'] ?? 0);
                    foreach ($dependencias as $d):
                    ?>
                        <option value="<?= (int)$d['id_institucion'] ?>" <?= ($receptorSel === (int)$d['id_institucion']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nombre']) ?>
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
        </div>

        <div class="form-group">
            <label for="id_estado" class="form-label">Estado *</label>
            <select id="id_estado" name="id_estado" class="form-control" required>
                <?php
                $estSel = (int)($comunicacion['id_estado'] ?? 1);
                foreach ($estados as $e):
                ?>
                    <option value="<?= (int)$e['id_estado_interno'] ?>" <?= ($estSel === (int)$e['id_estado_interno']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="asunto" class="form-label">Asunto *</label>
            <input type="text" id="asunto" name="asunto" required minlength="3" maxlength="255"
                   value="<?= htmlspecialchars($comunicacion['asunto'] ?? '') ?>"
                   placeholder="Asunto de la comunicación" class="form-control">
        </div>

        <div class="form-group">
            <label for="descripcion" class="form-label">Descripción *</label>
            <textarea id="descripcion" name="descripcion" rows="3" required class="form-control" placeholder="Contenido o detalle de la comunicación"><?= htmlspecialchars($comunicacion['descripcion'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Comunicación</button>
            <a href="comunicaciones_internas.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../layouts/historial.php'; ?>
