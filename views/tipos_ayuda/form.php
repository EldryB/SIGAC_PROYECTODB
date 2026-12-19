<div class="card form-card">
    <div class="card-header">
        <div>
            <h1 class="card-title"><?= isset($tipo['id_tipo_comunicacion']) && $tipo['id_tipo_comunicacion'] ? 'Editar Tipo de Trámite' : 'Nuevo Tipo de Trámite' ?></h1>
            <p class="card-subtitle">Complete los campos requeridos para el catálogo</p>
        </div>
        <a href="tipos_ayuda.php" class="btn btn-outline">&larr; Volver al Listado</a>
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

    <form method="POST" action="tipos_ayuda.php?action=guardar" class="form-grid">
        <input type="hidden" name="id_tipo_comunicacion" value="<?= htmlspecialchars($tipo['id_tipo_comunicacion'] ?? '') ?>">

        <div class="form-group">
            <label for="codigo" class="form-label">Código Único *</label>
            <input type="text" id="codigo" name="codigo" required maxlength="20" 
                   value="<?= htmlspecialchars($tipo['codigo'] ?? '') ?>" 
                   placeholder="Ej: AYU_MEDIC" class="form-control" style="text-transform: uppercase;">
            <small class="form-hint">Máximo 20 caracteres alfanuméricos</small>
        </div>

        <div class="form-group">
            <label for="nombre" class="form-label">Nombre del Trámite *</label>
            <input type="text" id="nombre" name="nombre" required maxlength="100" 
                   value="<?= htmlspecialchars($tipo['nombre'] ?? '') ?>" 
                   placeholder="Ej: Donación de Medicamentos de Alto Costo" class="form-control">
        </div>

        <div class="form-group">
            <label for="modulo_aplicable" class="form-label">Módulo Aplicable *</label>
            <select id="modulo_aplicable" name="modulo_aplicable" class="form-control" required>
                <?php 
                $modulos = [
                    'AYUDAS' => 'Ayudas Sociales',
                    'INTERNO' => 'Comunicaciones Internas',
                    'EXTERNO' => 'Comunicaciones Externas',
                    'AMBOS' => 'Comunicaciones Internas y Externas',
                    'TODOS' => 'Todos los Módulos'
                ];
                $seleccionado = $tipo['modulo_aplicable'] ?? 'AYUDAS';
                foreach ($modulos as $valor => $etiqueta): 
                ?>
                    <option value="<?= $valor ?>" <?= ($seleccionado === $valor) ? 'selected' : '' ?>>
                        <?= $etiqueta ?> (<?= $valor ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group form-check-group">
            <label class="checkbox-label">
                <input type="checkbox" name="activo" value="1" <?= (!isset($tipo['activo']) || $tipo['activo']) ? 'checked' : '' ?>>
                <span>Registro Habilitado / Activo</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar Datos</button>
            <a href="tipos_ayuda.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
