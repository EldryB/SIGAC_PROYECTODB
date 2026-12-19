<?php if (!empty($historial)): ?>
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Historial de Estados</h2>
                <p class="card-subtitle">Seguimiento cronológico de los cambios de estado registrados</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Estado</th>
                        <th>Observación</th>
                        <th>Responsable</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historial as $h): ?>
                        <tr>
                            <td><span class="text-date"><?= htmlspecialchars($h['fecha_registro']) ?></span></td>
                            <td><span class="badge badge-module"><?= htmlspecialchars($h['estado_nombre']) ?></span></td>
                            <td><?= htmlspecialchars($h['observacion']) ?></td>
                            <td><?= htmlspecialchars($h['usuario_correo'] ?? 'Sistema') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
