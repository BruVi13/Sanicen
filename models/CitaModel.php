<?php
require_once __DIR__ . '/BaseModel.php';

class CitaModel extends BaseModel {
    protected string $table      = 'cita';
    protected string $primaryKey = 'id_cita';

    public function findAllWithDetails(): array {
        return $this->pdo->query(
            "SELECT c.*, 
                    p.nombres AS paciente_nombres, p.apellidos AS paciente_apellidos,
                    m.nombres_completos AS medico_nombre,
                    s.nombre_servicio
             FROM cita c
             JOIN paciente p ON c.id_paciente = p.id_paciente
             JOIN medico m   ON c.id_medico   = m.id_medico
             JOIN servicio_clinico s ON c.id_servicio = s.id_servicio"
        )->fetchAll();
    }

    public function countByEstado(string $estado): int {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM cita WHERE estado_cita = ?");
        $stmt->execute([$estado]);
        return (int)$stmt->fetchColumn();
    }

    public function create(array $data): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO cita (id_paciente, id_medico, id_servicio, fecha_programada, hora_programada, estado_cita)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['id_paciente'], $data['id_medico'], $data['id_servicio'],
            $data['fecha_programada'], $data['hora_programada'], $data['estado_cita']
        ]);
    }

    public function update(array $data): void {
        $stmt = $this->pdo->prepare(
            "UPDATE cita SET id_paciente=?, id_medico=?, id_servicio=?,
             fecha_programada=?, hora_programada=?, estado_cita=? WHERE id_cita=?"
        );
        $stmt->execute([
            $data['id_paciente'], $data['id_medico'], $data['id_servicio'],
            $data['fecha_programada'], $data['hora_programada'], $data['estado_cita'],
            $data['id_cita']
        ]);
    }
}
