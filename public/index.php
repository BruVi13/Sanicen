<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/MainController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

// ─── Detectar el subdirectorio base automáticamente ──────────────────────────
// SCRIPT_NAME = /sanicen_php/public/index.php  → BASE_PATH = /sanicen_php/public
$scriptDir  = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
define('BASE_PATH', $scriptDir);                           // ej. /sanicen_php/public
define('APP_URL',   'http://' . $_SERVER['HTTP_HOST'] . BASE_PATH);

// ─── Parsear la URL: eliminar el prefijo BASE_PATH ────────────────────────────
$fullRequest = strtok($_SERVER['REQUEST_URI'], '?');
$basePath    = BASE_PATH;
if ($basePath !== '' && strpos($fullRequest, $basePath) === 0) {
    $request = substr($fullRequest, strlen($basePath));
}
if (empty($request)) $request = '/';

// ─── Enrutador principal ──────────────────────────────────────────────────────
switch (true) {

    // --- RUTAS PÚBLICAS ---
    case $request === '/' || $request === '':
        header('Location: ' . BASE_PATH . '/login');
        exit;

    case $request === '/login':
        $ctrl = new MainController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->processLogin();
        } else {
            $ctrl->login();
        }
        break;

    case $request === '/logout':
        $ctrl = new MainController();
        $ctrl->logout();
        break;

    // --- DASHBOARD ---
    case $request === '/admin/dashboard':
        requireLogin();
        $ctrl = new MainController();
        $ctrl->dashboard();
        break;

    // --- ESPECIALIDADES ---
    case $request === '/admin/especialidades':
        requireLogin();
        $ctrl = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->guardarEspecialidad();
        } else {
            $ctrl->verEspecialidades();
        }
        break;

    case preg_match('#^/admin/especialidades/editar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->editarEspecialidad((int)$m[1]);
        break;

    case preg_match('#^/admin/especialidades/eliminar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->eliminarEspecialidad((int)$m[1]);
        break;

    // --- SERVICIOS ---
    case $request === '/admin/servicios':
        requireLogin();
        $ctrl = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->guardarServicio();
        } else {
            $ctrl->verServicios();
        }
        break;

    case preg_match('#^/admin/servicios/editar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->editarServicio((int)$m[1]);
        break;

    case preg_match('#^/admin/servicios/eliminar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->eliminarServicio((int)$m[1]);
        break;

    // --- USUARIOS ---
    case $request === '/admin/usuarios':
        requireLogin();
        $ctrl = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->guardarUsuario();
        } else {
            $ctrl->verUsuarios();
        }
        break;

    case preg_match('#^/admin/usuarios/editar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->editarUsuario((int)$m[1]);
        break;

    case preg_match('#^/admin/usuarios/eliminar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->eliminarUsuario((int)$m[1]);
        break;

    // --- PACIENTES ---
    case $request === '/admin/pacientes':
        requireLogin();
        $ctrl = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->guardarPaciente();
        } else {
            $ctrl->verPacientes();
        }
        break;

    case preg_match('#^/admin/pacientes/editar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->editarPaciente((int)$m[1]);
        break;

    case preg_match('#^/admin/pacientes/eliminar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->eliminarPaciente((int)$m[1]);
        break;

    // --- MÉDICOS ---
    case $request === '/admin/medicos':
        requireLogin();
        $ctrl = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->guardarMedico();
        } else {
            $ctrl->verMedicos();
        }
        break;

    case preg_match('#^/admin/medicos/editar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->editarMedico((int)$m[1]);
        break;

    case preg_match('#^/admin/medicos/eliminar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->eliminarMedico((int)$m[1]);
        break;

    // --- CITAS ---
    case $request === '/admin/citas':
        requireLogin();
        $ctrl = new AdminController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl->guardarCita();
        } else {
            $ctrl->verCitas();
        }
        break;

    case preg_match('#^/admin/citas/editar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->editarCita((int)$m[1]);
        break;

    case preg_match('#^/admin/citas/eliminar/(\d+)$#', $request, $m):
        requireLogin();
        (new AdminController())->eliminarCita((int)$m[1]);
        break;

    default:
        http_response_code(404);
        echo "<h1>404 - Página no encontrada</h1><p>Ruta: " . htmlspecialchars($request) . "</p>";
        break;
}

function requireLogin(): void {
    if (!isset($_SESSION['usuario'])) {
        header('Location: ' . BASE_PATH . '/login');
        exit;
    }
}
