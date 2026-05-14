<?php $pageTitle = 'Médicos'; require __DIR__ . '/../templates/header.php'; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-person-badge text-primary me-2"></i>
                    <?= $medico['id_medico'] ? 'Editar Médico' : 'Nuevo Médico' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_PATH ?>/admin/medicos" method="POST">
                    <input type="hidden" name="id_medico" value="<?= htmlspecialchars($medico['id_medico'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teléfono</label>
                        <input type="text" name="telefono" maxlength="20" class="form-control"
                               value="<?= htmlspecialchars($medico['telefono'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($medico['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Especialidad</label>
                        <select name="id_especialidad" class="form-select" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($especialidades as $e): ?>
                            <option value="<?= $e['id_especialidad'] ?>" <?= ($medico['id_especialidad'] ?? '') == $e['id_especialidad'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">CMP</label>
                        <input type="text" name="cmp" maxlength="10" class="form-control"
                               value="<?= htmlspecialchars($medico['cmp'] ?? '') ?>" required placeholder="CMP12345">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombres Completos</label>
                        <input type="text" name="nombres_completos" class="form-control"
                               value="<?= htmlspecialchars($medico['nombres_completos'] ?? '') ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i> Guardar</button>
                        <?php if ($medico['id_medico']): ?>
                        <a href="<?= BASE_PATH ?>/admin/medicos" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Listado de Médicos</h6>
                <span class="badge bg-primary"><?= count($lista) ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th class="px-4">CMP</th><th>Nombre</th><th>Especialidad</th><th>Contacto</th><th class="text-end px-4">Acciones</th></tr></thead>
                        <tbody>
                        <?php foreach ($lista as $item): ?>
                            <tr>
                                <td class="px-4 fw-semibold"><?= htmlspecialchars($item['cmp']) ?></td>
                                <td><?= htmlspecialchars($item['nombres_completos']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($item['nombre_especialidad'] ?? '-') ?></span></td>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($item['telefono'] ?? 'Sin Teléfono') ?></span>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($item['email'] ?? 'Sin Email') ?></span>
                                </td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_PATH ?>/admin/medicos/editar/<?= $item['id_medico'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= BASE_PATH ?>/admin/medicos/eliminar/<?= $item['id_medico'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($lista)): ?><tr><td colspan="4" class="text-center text-muted py-4">No hay registros</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
