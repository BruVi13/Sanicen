<?php
require_once __DIR__ . '/../models/EspecialidadModel.php';
require_once __DIR__ . '/../models/ServicioClinicoModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/PacienteModel.php';
require_once __DIR__ . '/../models/MedicoModel.php';
require_once __DIR__ . '/../models/CitaModel.php';

class AdminController {

    private EspecialidadModel    $especialidadModel;
    private ServicioClinicoModel $servicioModel;
    private UsuarioModel         $usuarioModel;
    private PacienteModel        $pacienteModel;
    private MedicoModel          $medicoModel;
    private CitaModel            $citaModel;

    public function __construct() {
        $pdo = getConnection();
        $this->especialidadModel = new EspecialidadModel($pdo);
        $this->servicioModel     = new ServicioClinicoModel($pdo);
        $this->usuarioModel      = new UsuarioModel($pdo);
        $this->pacienteModel     = new PacienteModel($pdo);
        $this->medicoModel       = new MedicoModel($pdo);
        $this->citaModel         = new CitaModel($pdo);
    }

    // ===================== ESPECIALIDADES =====================

    public function verEspecialidades(array $editando = []): void {
        $lista        = $this->especialidadModel->findAll();
        $especialidad = $editando ?: ['id_especialidad' => '', 'nombre' => ''];
        require __DIR__ . '/../views/admin/especialidades.php';
    }

    public function guardarEspecialidad(): void {
        $data = [
            'id_especialidad' => (int)($_POST['id_especialidad'] ?? 0),
            'nombre'          => trim($_POST['nombre'] ?? ''),
        ];
        if ($data['id_especialidad']) {
            $this->especialidadModel->update($data);
        } else {
            $this->especialidadModel->create($data);
        }
        header('Location: ' . BASE_PATH . '/admin/especialidades');
        exit;
    }

    public function editarEspecialidad(int $id): void {
        $especialidad = $this->especialidadModel->findById($id);
        $lista        = $this->especialidadModel->findAll();
        require __DIR__ . '/../views/admin/especialidades.php';
    }

    public function eliminarEspecialidad(int $id): void {
        $this->especialidadModel->delete($id);
        header('Location: ' . BASE_PATH . '/admin/especialidades');
        exit;
    }

    // ===================== SERVICIOS =====================

    public function verServicios(): void {
        $lista   = $this->servicioModel->findAll();
        $servicio = ['id_servicio' => '', 'nombre_servicio' => '', 'precio_base' => ''];
        require __DIR__ . '/../views/admin/servicios.php';
    }

    public function guardarServicio(): void {
        $data = [
            'id_servicio'     => (int)($_POST['id_servicio'] ?? 0),
            'nombre_servicio' => trim($_POST['nombre_servicio'] ?? ''),
            'precio_base'     => (float)($_POST['precio_base'] ?? 0),
        ];
        if ($data['id_servicio']) {
            $this->servicioModel->update($data);
        } else {
            $this->servicioModel->create($data);
        }
        header('Location: ' . BASE_PATH . '/admin/servicios');
        exit;
    }

    public function editarServicio(int $id): void {
        $servicio = $this->servicioModel->findById($id);
        $lista    = $this->servicioModel->findAll();
        require __DIR__ . '/../views/admin/servicios.php';
    }

    public function eliminarServicio(int $id): void {
        $this->servicioModel->delete($id);
        header('Location: ' . BASE_PATH . '/admin/servicios');
        exit;
    }

    // ===================== USUARIOS =====================

    public function verUsuarios(): void {
        $lista   = $this->usuarioModel->findAll();
        $usuario = ['id_usuario' => '', 'username' => '', 'password_hash' => '', 'nombre_completo' => ''];
        require __DIR__ . '/../views/admin/usuarios.php';
    }

    public function guardarUsuario(): void {
        $data = [
            'id_usuario'      => (int)($_POST['id_usuario'] ?? 0),
            'username'        => trim($_POST['username'] ?? ''),
            'password_hash'   => trim($_POST['password_hash'] ?? ''),
            'nombre_completo' => trim($_POST['nombre_completo'] ?? ''),
        ];
        if ($data['id_usuario']) {
            $this->usuarioModel->update($data);
        } else {
            $this->usuarioModel->create($data);
        }
        header('Location: ' . BASE_PATH . '/admin/usuarios');
        exit;
    }

    public function editarUsuario(int $id): void {
        $usuario = $this->usuarioModel->findById($id);
        $lista   = $this->usuarioModel->findAll();
        require __DIR__ . '/../views/admin/usuarios.php';
    }

    public function eliminarUsuario(int $id): void {
        $this->usuarioModel->delete($id);
        header('Location: ' . BASE_PATH . '/admin/usuarios');
        exit;
    }

    // ===================== PACIENTES =====================

    public function verPacientes(): void {
        $lista    = $this->pacienteModel->findAll();
        $paciente = ['id_paciente' => '', 'dni' => '', 'nombres' => '', 'apellidos' => '', 'telefono' => '', 'email' => ''];
        require __DIR__ . '/../views/admin/pacientes.php';
    }

    public function guardarPaciente(): void {
        $data = [
            'id_paciente' => (int)($_POST['id_paciente'] ?? 0),
            'dni'         => trim($_POST['dni'] ?? ''),
            'nombres'     => trim($_POST['nombres'] ?? ''),
            'apellidos'   => trim($_POST['apellidos'] ?? ''),
            'telefono'    => trim($_POST['telefono'] ?? ''),
            'email'       => trim($_POST['email'] ?? ''),
        ];
        if ($data['id_paciente']) {
            $this->pacienteModel->update($data);
        } else {
            $this->pacienteModel->create($data);
        }
        header('Location: ' . BASE_PATH . '/admin/pacientes');
        exit;
    }

    public function editarPaciente(int $id): void {
        $paciente = $this->pacienteModel->findById($id);
        $lista    = $this->pacienteModel->findAll();
        require __DIR__ . '/../views/admin/pacientes.php';
    }

    public function eliminarPaciente(int $id): void {
        $this->pacienteModel->delete($id);
        header('Location: ' . BASE_PATH . '/admin/pacientes');
        exit;
    }

    // ===================== MÉDICOS =====================

    public function verMedicos(): void {
        $lista        = $this->medicoModel->findAllWithDetails();
        $medico       = ['id_medico' => '', 'id_especialidad' => '', 'cmp' => '', 'nombres_completos' => '', 'telefono' => '', 'email' => ''];
        $especialidades = $this->especialidadModel->findAll();
        require __DIR__ . '/../views/admin/medicos.php';
    }

    public function guardarMedico(): void {
        $data = [
            'id_medico'         => (int)($_POST['id_medico'] ?? 0),
            'id_especialidad'   => (int)($_POST['id_especialidad'] ?? 0),
            'cmp'               => trim($_POST['cmp'] ?? ''),
            'nombres_completos' => trim($_POST['nombres_completos'] ?? ''),
            'telefono'          => trim($_POST['telefono'] ?? ''),
            'email'             => trim($_POST['email'] ?? ''),
        ];
        if ($data['id_medico']) {
            $this->medicoModel->update($data);
        } else {
            $this->medicoModel->create($data);
        }
        header('Location: ' . BASE_PATH . '/admin/medicos');
        exit;
    }

    public function editarMedico(int $id): void {
        $medico         = $this->medicoModel->findById($id);
        $lista          = $this->medicoModel->findAllWithDetails();
        $especialidades = $this->especialidadModel->findAll();
        require __DIR__ . '/../views/admin/medicos.php';
    }

    public function eliminarMedico(int $id): void {
        $this->medicoModel->delete($id);
        header('Location: ' . BASE_PATH . '/admin/medicos');
        exit;
    }

    // ===================== CITAS =====================

    public function verCitas(): void {
        $lista    = $this->citaModel->findAllWithDetails();
        $cita     = ['id_cita' => '', 'id_paciente' => '', 'id_medico' => '', 'id_servicio' => '',
                     'fecha_programada' => '', 'hora_programada' => '', 'estado_cita' => 'PENDIENTE'];
        $pacientes = $this->pacienteModel->findAll();
        $medicos   = $this->medicoModel->findAll();
        $servicios = $this->servicioModel->findAll();
        require __DIR__ . '/../views/admin/citas.php';
    }

    public function guardarCita(): void {
        $data = [
            'id_cita'          => (int)($_POST['id_cita'] ?? 0),
            'id_paciente'      => (int)($_POST['id_paciente'] ?? 0),
            'id_medico'        => (int)($_POST['id_medico'] ?? 0),
            'id_servicio'      => (int)($_POST['id_servicio'] ?? 0),
            'fecha_programada' => trim($_POST['fecha_programada'] ?? ''),
            'hora_programada'  => trim($_POST['hora_programada'] ?? ''),
            'estado_cita'      => trim($_POST['estado_cita'] ?? 'PENDIENTE'),
        ];
        if ($data['id_cita']) {
            $this->citaModel->update($data);
        } else {
            $this->citaModel->create($data);
        }
        header('Location: ' . BASE_PATH . '/admin/citas');
        exit;
    }

    public function editarCita(int $id): void {
        $cita      = $this->citaModel->findById($id);
        $lista     = $this->citaModel->findAllWithDetails();
        $pacientes = $this->pacienteModel->findAll();
        $medicos   = $this->medicoModel->findAll();
        $servicios = $this->servicioModel->findAll();
        require __DIR__ . '/../views/admin/citas.php';
    }

    public function eliminarCita(int $id): void {
        $this->citaModel->delete($id);
        header('Location: ' . BASE_PATH . '/admin/citas');
        exit;
    }
}
