<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanicen SGI - Medical Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --dark-bg: #0f172a;
            --sidebar-width: 280px;
        }
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; overflow-x: hidden; }
        .sidebar {
            min-height: 100vh; width: var(--sidebar-width); position: fixed;
            background: var(--dark-bg); z-index: 1000; box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            color: #94a3b8; padding: 0.8rem 1.5rem; margin: 0.2rem 1rem;
            border-radius: 12px; display: flex; align-items: center; gap: 12px;
            font-weight: 500; transition: all 0.2s ease; text-decoration: none;
        }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .sidebar .nav-link.active { background: var(--primary-color); color: #fff; box-shadow: 0 4px 12px rgba(13,110,253,0.3); }
        .sidebar-header { padding: 2rem 1.5rem; text-align: center; }
        .brand-logo {
            font-size: 1.5rem; font-weight: 700; color: #fff; text-decoration: none;
            letter-spacing: 1px; display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .main-content { margin-left: var(--sidebar-width); padding: 2rem; min-height: 100vh; }
        .topbar {
            background: white; padding: 1rem 1.5rem; border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card { border: none; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card-header { background: white; border-bottom: 1px solid #e2e8f0; border-radius: 16px 16px 0 0 !important; padding: 1.2rem 1.5rem; }
        .btn { border-radius: 10px; font-weight: 600; }
        .table th { background: #f1f5f9; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge { border-radius: 8px; font-weight: 500; }
        .form-control, .form-select { border-radius: 10px; border: 2px solid #e2e8f0; transition: all 0.2s; }
        .form-control:focus, .form-select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(13,110,253,0.1); }
        .sidebar-divider { border-color: rgba(255,255,255,0.1); margin: 0.5rem 1.5rem; }
        .sidebar-label { color: #475569; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; padding: 0.5rem 1.5rem; margin-top: 0.5rem; }
    </style>
</head>
<body>

<?php $currentPath = $_SERVER['REQUEST_URI']; ?>
<div class="sidebar">
    <div class="sidebar-header">
        <a class="brand-logo" href="<?= BASE_PATH ?>/admin/dashboard">
            <i class="bi bi-shield-plus"></i> SANICEN
        </a>
        <p class="text-muted mt-1" style="font-size:0.8rem; margin-bottom:0;">Sistema de Gestión Médica</p>
    </div>
    <hr class="sidebar-divider">

    <nav>
        <a href="<?= BASE_PATH ?>/admin/dashboard" class="nav-link <?= str_contains($currentPath, 'dashboard') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <div class="sidebar-label">Gestión Clínica</div>
        <a href="<?= BASE_PATH ?>/admin/especialidades" class="nav-link <?= str_contains($currentPath, 'especialidades') ? 'active' : '' ?>">
            <i class="bi bi-award"></i> Especialidades
        </a>
        <a href="<?= BASE_PATH ?>/admin/servicios" class="nav-link <?= str_contains($currentPath, 'servicios') ? 'active' : '' ?>">
            <i class="bi bi-clipboard2-pulse"></i> Servicios
        </a>
        <a href="<?= BASE_PATH ?>/admin/medicos" class="nav-link <?= str_contains($currentPath, 'medicos') ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i> Médicos
        </a>

        <div class="sidebar-label">Atención al Paciente</div>
        <a href="<?= BASE_PATH ?>/admin/pacientes" class="nav-link <?= str_contains($currentPath, 'pacientes') ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Pacientes
        </a>
        <a href="<?= BASE_PATH ?>/admin/citas" class="nav-link <?= str_contains($currentPath, 'citas') ? 'active' : '' ?>">
            <i class="bi bi-calendar2-check"></i> Citas
        </a>

        <div class="sidebar-label">Administración</div>
        <a href="<?= BASE_PATH ?>/admin/usuarios" class="nav-link <?= str_contains($currentPath, 'usuarios') ? 'active' : '' ?>">
            <i class="bi bi-shield-lock"></i> Usuarios
        </a>
    </nav>

    <div style="position: absolute; bottom: 1.5rem; left: 0; right: 0; padding: 0 1.5rem;">
        <a href="<?= BASE_PATH ?>/logout" class="nav-link" style="color:#ef4444;">
            <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
        </a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div>
            <h5 class="mb-0 fw-bold"><?= $pageTitle ?? 'Panel' ?></h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">
                <i class="bi bi-person-circle me-1"></i>
                <?= htmlspecialchars($_SESSION['usuario']['username'] ?? 'Admin') ?>
                <span class="badge bg-primary ms-1">Admin</span>
            </span>
        </div>
    </div>
