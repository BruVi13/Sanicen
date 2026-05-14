<?php
require_once __DIR__ . '/BaseModel.php';

class ServicioClinicoModel extends BaseModel {
    protected string $table      = 'servicio_clinico';
    protected string $primaryKey = 'id_servicio';

    public function create(array $data): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO servicio_clinico (nombre_servicio, precio_base) VALUES (?, ?)"
        );
        $stmt->execute([$data['nombre_servicio'], $data['precio_base']]);
    }

    public function update(array $data): void {
        $stmt = $this->pdo->prepare(
            "UPDATE servicio_clinico SET nombre_servicio=?, precio_base=? WHERE id_servicio=?"
        );
        $stmt->execute([$data['nombre_servicio'], $data['precio_base'], $data['id_servicio']]);
    }
}
