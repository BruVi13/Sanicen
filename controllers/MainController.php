<?php
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/PacienteModel.php';
require_once __DIR__ . '/../models/MedicoModel.php';
require_once __DIR__ . '/../models/CitaModel.php';

class MainController {

    private UsuarioModel $usuarioModel;
    private PacienteModel $pacienteModel;
    private MedicoModel $medicoModel;
    private CitaModel $citaModel;

    public function __construct() {
        $pdo = getConnection();
        $this->usuarioModel  = new UsuarioModel($pdo);
        $this->pacienteModel = new PacienteModel($pdo);
        $this->medicoModel   = new MedicoModel($pdo);
        $this->citaModel     = new CitaModel($pdo);
    }

    public function login(): void {
        $error = null;
        require __DIR__ . '/../views/login.php';
    }

    public function processLogin(): void {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $usuario = $this->usuarioModel->findByUsernameAndPassword($username, $password);

        if ($usuario) {
            $_SESSION['usuario'] = $usuario;
            header('Location: ' . BASE_PATH . '/admin/dashboard');
            exit;
        }

        $error = 'Credenciales incorrectas';
        require __DIR__ . '/../views/login.php';
    }

    public function logout(): void {
        session_destroy();
        header('Location: ' . BASE_PATH . '/login');
        exit;
    }

    public function dashboard(): void {
        $totalPacientes    = $this->pacienteModel->count();
        $totalMedicos      = $this->medicoModel->count();
        $totalCitas        = $this->citaModel->count();
        $citasPendientes   = $this->citaModel->countByEstado('PENDIENTE');

        $data = compact('totalPacientes', 'totalMedicos', 'totalCitas', 'citasPendientes');
        require __DIR__ . '/../views/admin/dashboard.php';
    }
}
