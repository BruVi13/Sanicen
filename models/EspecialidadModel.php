<?php
require_once __DIR__ . '/BaseModel.php';

class EspecialidadModel extends BaseModel {
    protected string $table      = 'especialidad';
    protected string $primaryKey = 'id_especialidad';

    public function create(array $data): void {
        $stmt = $this->pdo->prepare("INSERT INTO especialidad (nombre) VALUES (?)");
        $stmt->execute([$data['nombre']]);
    }

    public function update(array $data): void {
        $stmt = $this->pdo->prepare("UPDATE especialidad SET nombre=? WHERE id_especialidad=?");
        $stmt->execute([$data['nombre'], $data['id_especialidad']]);
    }
}
