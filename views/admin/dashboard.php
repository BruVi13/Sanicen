<?php $pageTitle = 'Dashboard'; require __DIR__ . '/../templates/header.php'; ?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-3 p-3" style="background:#dbeafe;">
                    <i class="bi bi-people-fill text-primary fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pacientes</div>
                    <div class="fs-2 fw-bold"><?= $totalPacientes ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-3 p-3" style="background:#dcfce7;">
                    <i class="bi bi-person-badge-fill fs-3" style="color:#16a34a;"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Médicos</div>
                    <div class="fs-2 fw-bold"><?= $totalMedicos ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-3 p-3" style="background:#fef9c3;">
                    <i class="bi bi-calendar2-check-fill fs-3" style="color:#ca8a04;"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Citas</div>
                    <div class="fs-2 fw-bold"><?= $totalCitas ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-3 p-3" style="background:#fee2e2;">
                    <i class="bi bi-clock-fill fs-3" style="color:#dc2626;"></i>
                </div>
                <div>
                    <div class="text-muted small">Citas Pendientes</div>
                    <div class="fs-2 fw-bold"><?= $citasPendientes ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-1"><i class="bi bi-shield-plus text-primary me-2"></i>Sanicen SGI</h5>
        <p class="text-muted">Sistema de Gestión de Información Médica. Usa el menú lateral para navegar.</p>
    </div>
</div>

<?php require __DIR__ . '/../templates/footer.php'; ?>
