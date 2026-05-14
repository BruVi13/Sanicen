<?php $pageTitle = 'Usuarios'; require __DIR__ . '/../templates/header.php'; ?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-shield-lock text-primary me-2"></i>
                    <?= $usuario['id_usuario'] ? 'Editar Usuario' : 'Nuevo Usuario' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASE_PATH ?>/admin/usuarios" method="POST">
                    <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuario['id_usuario'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control"
                               value="<?= htmlspecialchars($usuario['username'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <input type="text" name="password_hash" class="form-control"
                               value="<?= htmlspecialchars($usuario['password_hash'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre Completo</label>
                        <input type="text" name="nombre_completo" class="form-control"
                               value="<?= htmlspecialchars($usuario['nombre_completo'] ?? '') ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary w-100"><i class="bi bi-save me-1"></i> Guardar</button>
                        <?php if ($usuario['id_usuario']): ?>
                        <a href="<?= BASE_PATH ?>/admin/usuarios" class="btn btn-secondary">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Listado de Usuarios</h6>
                <span class="badge bg-primary"><?= count($lista) ?> registros</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th class="px-4">ID</th><th>Username</th><th>Nombre Completo</th><th class="text-end px-4">Acciones</th></tr></thead>
                        <tbody>
                        <?php foreach ($lista as $item): ?>
                            <tr>
                                <td class="px-4 text-muted">#<?= $item['id_usuario'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($item['username']) ?></td>
                                <td><?= htmlspecialchars($item['nombre_completo']) ?></td>
                                <td class="text-end px-4">
                                    <a href="<?= BASE_PATH ?>/admin/usuarios/editar/<?= $item['id_usuario'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                    <a href="<?= BASE_PATH ?>/admin/usuarios/eliminar/<?= $item['id_usuario'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar?')"><i class="bi bi-trash"></i></a>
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
