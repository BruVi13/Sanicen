<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sanicen SGI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;
        }
        .login-card {
            background: rgba(255,255,255,0.97); border-radius: 24px; padding: 3rem;
            width: 100%; max-width: 450px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        .brand-logo { font-size: 3rem; color: #0d6efd; margin-bottom: 1rem; }
        .form-control { border-radius: 12px; padding: 0.8rem 1.2rem; background-color: #f1f5f9; border: 2px solid transparent; transition: all 0.2s; }
        .form-control:focus { background-color: #fff; border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13,110,253,0.1); }
        .btn-primary { border-radius: 12px; padding: 0.8rem; font-weight: 700; background: linear-gradient(135deg,#0d6efd 0%,#0a58ca 100%); border: none; margin-top: 1rem; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <i class="bi bi-shield-plus brand-logo"></i>
        <h2 class="fw-bold text-dark">Bienvenido a Sanicen</h2>
        <p class="text-muted">Sistema de Gestión de Información Médica</p>
    </div>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" style="border-radius:12px;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <form action="<?= BASE_PATH ?>/login" method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold">Usuario</label>
            <input type="text" name="username" class="form-control" placeholder="Ingrese su usuario" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Contraseña</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary shadow">
                Iniciar Sesión <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </div>
    </form>
    <div class="text-center mt-4">
        <small class="text-muted">© 2026 Sanicen SGI. Todos los derechos reservados.</small>
    </div>
</div>
</body>
</html>
