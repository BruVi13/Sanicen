<?php $pageTitle = 'Servicios Clínicos'; require __DIR__ . '/../templates/header.php'; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-clipboard2-pulse text-primary me-2"></i>
                    <?= $servicio['id_servicio'] ? 'Editar Servicio' : 'Nuevo Servicio' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_PATH ?>/admin/servicios" method="POST">
                    <input type="hidden" name="id_servicio" value="<?= htmlspecialchars($servicio['id_servicio'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre del Servicio</label>
                        <input type="text" name="nombre_servicio" class="form-control"
                               value="<?= htmlspecialchars($servicio['nombre_servicio'] ?? '') ?>" required placeholder="Ej: Consulta General">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Precio Base (S/.)</label>
                        <input type="number" step="0.01" min="0" name="precio_base" class="form-control"
                               value="<?= htmlspecialchars($servicio['precio_base'] ?? '') ?>" required placeholder="50.00">
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i> Guardar</button>
                        <?php if ($servicio['id_servicio']): ?>
                        <a href="<?= BASE_PATH ?>/admin/servicios" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Listado de Servicios</h6>
                <span class="badge bg-primary"><?= count($lista) ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">ID</th>
                                <th>Servicio</th>
                                <th>Precio Base</th>
                                <th class="text-end px-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($lista as $item): ?>
                            <tr>
                                <td class="px-4 text-muted">#<?= $item['id_servicio'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($item['nombre_servicio']) ?></td>
                                <td><span class="badge bg-success">S/. <?= number_format($item['precio_base'], 2) ?></span></td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_PATH ?>/admin/servicios/editar/<?= $item['id_servicio'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= BASE_PATH ?>/admin/servicios/eliminar/<?= $item['id_servicio'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')"><i class="bi bi-trash"></i></a>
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
