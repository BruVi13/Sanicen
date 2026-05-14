<?php
require_once __DIR__ . '/BaseModel.php';

class UsuarioModel extends BaseModel {
    protected string $table      = 'usuario';
    protected string $primaryKey = 'id_usuario';

    public function findByUsernameAndPassword(string $username, string $password): array|false {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM usuario WHERE username = ? AND password_hash = ?"
        );
        $stmt->execute([$username, $password]);
        return $stmt->fetch();
    }

    public function create(array $data): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuario (username, password_hash, nombre_completo) VALUES (?, ?, ?)"
        );
        $stmt->execute([$data['username'], $data['password_hash'], $data['nombre_completo']]);
    }

    public function update(array $data): void {
        $stmt = $this->pdo->prepare(
            "UPDATE usuario SET username=?, password_hash=?, nombre_completo=? WHERE id_usuario=?"
        );
        $stmt->execute([$data['username'], $data['password_hash'], $data['nombre_completo'], $data['id_usuario']]);
    }
}
