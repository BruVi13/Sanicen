<?php $pageTitle = 'Pacientes'; require __DIR__ . '/../templates/header.php'; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-people text-primary me-2"></i>
                    <?= $paciente['id_paciente'] ? 'Editar Paciente' : 'Nuevo Paciente' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_PATH ?>/admin/pacientes" method="POST">
                    <input type="hidden" name="id_paciente" value="<?= htmlspecialchars($paciente['id_paciente'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Teléfono</label>
                        <input type="text" name="telefono" maxlength="20" class="form-control"
                               value="<?= htmlspecialchars($paciente['telefono'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($paciente['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">DNI</label>
                        <input type="text" name="dni" maxlength="8" class="form-control"
                               value="<?= htmlspecialchars($paciente['dni'] ?? '') ?>" required placeholder="12345678">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombres</label>
                        <input type="text" name="nombres" class="form-control"
                               value="<?= htmlspecialchars($paciente['nombres'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Apellidos</label>
                        <input type="text" name="apellidos" class="form-control"
                               value="<?= htmlspecialchars($paciente['apellidos'] ?? '') ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i> Guardar</button>
                        <?php if ($paciente['id_paciente']): ?>
                        <a href="<?= BASE_PATH ?>/admin/pacientes" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Listado de Pacientes</h6>
                <span class="badge bg-primary"><?= count($lista) ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th class="px-4">DNI</th><th>Nombre Completo</th><th>Contacto</th><th class="text-end px-4">Acciones</th></tr></thead>
                        <tbody>
                        <?php foreach ($lista as $item): ?>
                            <tr>
                                <td class="px-4 fw-semibold"><?= htmlspecialchars($item['dni']) ?></td>
                                <td><?= htmlspecialchars($item['nombres'] . ' ' . $item['apellidos']) ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($item['telefono'] ?? 'Sin Teléfono') ?></span>
                                    <span class="badge bg-light text-dark border"><?= htmlspecialchars($item['email'] ?? 'Sin Email') ?></span>
                                </td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_PATH ?>/admin/pacientes/editar/<?= $item['id_paciente'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= BASE_PATH ?>/admin/pacientes/eliminar/<?= $item['id_paciente'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')"><i class="bi bi-trash"></i></a>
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
