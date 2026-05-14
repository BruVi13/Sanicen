<?php $pageTitle = 'Citas Médicas'; require __DIR__ . '/../templates/header.php'; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-calendar2-check text-primary me-2"></i>
                    <?= $cita['id_cita'] ? 'Editar Cita' : 'Nueva Cita' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_PATH ?>/admin/citas" method="POST">
                    <input type="hidden" name="id_cita" value="<?= htmlspecialchars($cita['id_cita'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Paciente</label>
                        <select name="id_paciente" class="form-select" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($pacientes as $p): ?>
                            <option value="<?= $p['id_paciente'] ?>" <?= ($cita['id_paciente'] ?? '') == $p['id_paciente'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Médico</label>
                        <select name="id_medico" class="form-select" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($medicos as $m): ?>
                            <option value="<?= $m['id_medico'] ?>" <?= ($cita['id_medico'] ?? '') == $m['id_medico'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['nombres_completos']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Servicio</label>
                        <select name="id_servicio" class="form-select" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($servicios as $s): ?>
                            <option value="<?= $s['id_servicio'] ?>" <?= ($cita['id_servicio'] ?? '') == $s['id_servicio'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['nombre_servicio']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Fecha</label>
                        <input type="date" name="fecha_programada" class="form-control"
                               value="<?= htmlspecialchars($cita['fecha_programada'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Hora</label>
                        <input type="time" name="hora_programada" class="form-control"
                               value="<?= htmlspecialchars($cita['hora_programada'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Estado</label>
                        <select name="estado_cita" class="form-select" required>
                            <?php foreach (['PENDIENTE','CONFIRMADA','COMPLETADA','CANCELADA'] as $estado): ?>
                            <option value="<?= $estado ?>" <?= ($cita['estado_cita'] ?? 'PENDIENTE') === $estado ? 'selected' : '' ?>>
                                <?= $estado ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i> Guardar</button>
                        <?php if ($cita['id_cita']): ?>
                        <a href="<?= BASE_PATH ?>/admin/citas" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Listado de Citas</h6>
                <span class="badge bg-primary"><?= count($lista) ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th class="px-4">Paciente</th><th>Médico</th><th>Fecha / Hora</th><th>Estado</th><th class="text-end px-4">Acciones</th></tr></thead>
                        <tbody>
                        <?php foreach ($lista as $item): ?>
                            <?php
                            $estadoColors = [
                                'PENDIENTE'  => 'warning text-dark',
                                'CONFIRMADA' => 'info text-dark',
                                'COMPLETADA' => 'success',
                                'CANCELADA'  => 'danger',
                            ];
                            $color = $estadoColors[$item['estado_cita']] ?? 'secondary';
                            ?>
                            <tr>
                                <td class="px-4 fw-semibold"><?= htmlspecialchars($item['paciente_nombres'] . ' ' . $item['paciente_apellidos']) ?></td>
                                <td><?= htmlspecialchars($item['medico_nombre']) ?></td>
                                <td>
                                    <div><?= htmlspecialchars($item['fecha_programada']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars(substr($item['hora_programada'], 0, 5)) ?></small>
                                </td>
                                <td><span class="badge bg-<?= $color ?>"><?= $item['estado_cita'] ?></span></td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_PATH ?>/admin/citas/editar/<?= $item['id_cita'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= BASE_PATH ?>/admin/citas/eliminar/<?= $item['id_cita'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($lista)): ?><tr><td colspan="5" class="text-center text-muted py-4">No hay registros</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
