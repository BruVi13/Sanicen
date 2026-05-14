<?php $pageTitle = 'Especialidades'; require __DIR__ . '/../templates/header.php'; ?>

<div class="row g-4">
    <!-- Formulario -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-award text-primary me-2"></i>
                    <?= $especialidad['id_especialidad'] ? 'Editar Especialidad' : 'Nueva Especialidad' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_PATH ?>/admin/especialidades" method="POST">
                    <input type="hidden" name="id_especialidad" value="<?= htmlspecialchars($especialidad['id_especialidad'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input type="text" name="nombre" class="form-control"
                               value="<?= htmlspecialchars($especialidad['nombre'] ?? '') ?>" required placeholder="Ej: Cardiología">
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-save me-1"></i> Guardar
                        </button>
                        <?php if ($especialidad['id_especialidad']): ?>
                        <a href="<?= BASE_PATH ?>/admin/especialidades" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Lista -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Listado de Especialidades</h6>
                <span class="badge bg-primary"><?= count($lista) ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">ID</th>
                                <th>Nombre</th>
                                <th class="text-end px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($lista as $item): ?>
                            <tr>
                                <td class="px-4 text-muted">#<?= $item['id_especialidad'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($item['nombre']) ?></td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_PATH ?>/admin/especialidades/editar/<?= $item['id_especialidad'] ?>"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_PATH ?>/admin/especialidades/eliminar/<?= $item['id_especialidad'] ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('¿Eliminar esta especialidad?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($lista)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">No hay registros</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
