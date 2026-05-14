<?php
require_once __DIR__ . '/BaseModel.php';

class MedicoModel extends BaseModel {
    protected string $table      = 'medico';
    protected string $primaryKey = 'id_medico';

    public function findAllWithDetails(): array {
        return $this->pdo->query(
            "SELECT m.*, e.nombre AS nombre_especialidad
             FROM medico m
             JOIN especialidad e ON m.id_especialidad = e.id_especialidad"
        )->fetchAll();
    }

    public function create(array $data): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO medico (id_especialidad, cmp, nombres_completos, telefono, email) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$data['id_especialidad'], $data['cmp'], $data['nombres_completos'], $data['telefono'], $data['email']]);
    }

    public function update(array $data): void {
        $stmt = $this->pdo->prepare(
            "UPDATE medico SET id_especialidad=?, cmp=?, nombres_completos=?, telefono=?, email=? WHERE id_medico=?"
        );
        $stmt->execute([$data['id_especialidad'], $data['cmp'], $data['nombres_completos'], $data['telefono'], $data['email'], $data['id_medico']]);
    }
}
