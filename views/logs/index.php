<div class="card">
    <div class="card-header">
        <div>
            <h1 class="card-title">Bitácora de Auditoría del Sistema</h1>
            <p class="card-subtitle">Registro cronológico de operaciones DML (Inserciones, Modificaciones y Bajas)</p>
        </div>
        <div class="filter-actions">
            <a href="logs.php" class="btn btn-sm <?= empty($_GET['accion']) ? 'btn-primary' : 'btn-outline' ?>">Todos</a>
            <a href="logs.php?accion=INSERT" class="btn btn-sm <?= (($_GET['accion'] ?? '') === 'INSERT') ? 'btn-primary' : 'btn-outline' ?>">Insert</a>
            <a href="logs.php?accion=UPDATE" class="btn btn-sm <?= (($_GET['accion'] ?? '') === 'UPDATE') ? 'btn-primary' : 'btn-outline' ?>">Update</a>
            <a href="logs.php?accion=DELETE" class="btn btn-sm <?= (($_GET['accion'] ?? '') === 'DELETE') ? 'btn-primary' : 'btn-outline' ?>">Delete</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-logs">
            <thead>
                <tr>
                    <th># ID</th>
                    <th>Correo</th>
                    <th>Tabla</th>
                    <th>Reg. ID</th>
                    <th>Acción</th>
                    <th>Datos Anteriores</th>
                    <th>Datos Nuevos</th>
                    <th>IP Origen</th>
                    <th>Fecha y Hora</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No hay eventos de auditoría registrados.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td>#<?= (int)$log['id_log'] ?></td>
                            <td><strong><?= htmlspecialchars($log['correo'] ?? 'Sistema') ?></strong></td>
                            <td><span class="badge badge-table"><?= htmlspecialchars($log['tabla_afectada']) ?></span></td>
                            <td><strong><?= (int)$log['id_registro'] ?></strong></td>
                            <td>
                                <?php if ($log['accion'] === 'INSERT'): ?>
                                    <span class="badge badge-insert">INSERT</span>
                                <?php elseif ($log['accion'] === 'UPDATE'): ?>
                                    <span class="badge badge-update">UPDATE</span>
                                <?php elseif ($log['accion'] === 'DELETE'): ?>
                                    <span class="badge badge-delete">DELETE</span>
                                <?php else: ?>
                                    <span class="badge"><?= htmlspecialchars($log['accion']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($log['valores_anteriores'])): ?>
                                    <pre class="json-preview"><?= htmlspecialchars(json_encode(json_decode($log['valores_anteriores']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
                                <?php else: ?>
                                    <span class="text-muted">&mdash;</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($log['valores_nuevos'])): ?>
                                    <pre class="json-preview"><?= htmlspecialchars(json_encode(json_decode($log['valores_nuevos']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
                                <?php else: ?>
                                    <span class="text-muted">&mdash;</span>
                                <?php endif; ?>
                            </td>
                            <td><code class="ip-code"><?= htmlspecialchars($log['ip_origen']) ?></code></td>
                            <td><span class="text-date"><?= htmlspecialchars($log['fecha_hora']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
