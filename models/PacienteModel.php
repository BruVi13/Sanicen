<?php
require_once __DIR__ . '/BaseModel.php';

class PacienteModel extends BaseModel {
    protected string $table      = 'paciente';
    protected string $primaryKey = 'id_paciente';

    public function findAll(): array {
        return $this->pdo->query("SELECT * FROM paciente")->fetchAll();
    }

    public function create(array $data): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO paciente (dni, nombres, apellidos, telefono, email) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$data['dni'], $data['nombres'], $data['apellidos'], $data['telefono'], $data['email']]);
    }

    public function update(array $data): void {
        $stmt = $this->pdo->prepare(
            "UPDATE paciente SET dni=?, nombres=?, apellidos=?, telefono=?, email=? WHERE id_paciente=?"
        );
        $stmt->execute([$data['dni'], $data['nombres'], $data['apellidos'], $data['telefono'], $data['email'], $data['id_paciente']]);
    }
}
