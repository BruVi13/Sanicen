-- Corregir nombres de especialidades con caracteres especiales
SET NAMES utf8mb4;
UPDATE especialidad SET nombre='Cardiología'     WHERE id_especialidad=4;
UPDATE especialidad SET nombre='Ginecología'     WHERE id_especialidad=3;
UPDATE especialidad SET nombre='Pediatría'       WHERE id_especialidad=2;
UPDATE especialidad SET nombre='Odontología'     WHERE id_especialidad=5;
UPDATE especialidad SET nombre='Medicina General' WHERE id_especialidad=1;
