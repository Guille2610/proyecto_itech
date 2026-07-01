<?php
require_once __DIR__ . '/../config/Database.php';

class PerfilLaboral
{
    public static function save(array $data): bool
    {
        // Determinar cargo_activo basado en empleado_activo y fecha_fin
        $cargoActivo = ($data['empleado_activo'] == 1 && empty($data['fecha_fin'])) ? 1 : 0;
        
        // Si tiene fecha_fin, forzar empleado_activo = 0
        $empleadoActivo = $data['empleado_activo'];
        if (!empty($data['fecha_fin'])) {
            $empleadoActivo = 0;
            $cargoActivo = 0;
        }

        $sql = "INSERT INTO perfiles_laborales
            (codigo_empleado, ocupacion_id, tipo_empleado_id, salario, fecha_inicio, fecha_fin, cargo_activo, empleado_activo, motivo_terminacion_id, motivo_baja, firma_digital)
            VALUES
            (:codigo_empleado, :ocupacion_id, :tipo_empleado_id, :salario, :fecha_inicio, :fecha_fin, :cargo_activo, :empleado_activo, :motivo_terminacion_id, :motivo_baja, :firma_digital)";

        return Database::execute($sql, [
            'codigo_empleado' => $data['codigo_empleado'],
            'ocupacion_id' => $data['ocupacion_id'],
            'tipo_empleado_id' => $data['tipo_empleado_id'],
            'salario' => $data['salario'],
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => !empty($data['fecha_fin']) ? $data['fecha_fin'] : null,
            'cargo_activo' => $cargoActivo,
            'empleado_activo' => $empleadoActivo,
            'motivo_terminacion_id' => !empty($data['motivo_terminacion_id']) ? $data['motivo_terminacion_id'] : null,
            'motivo_baja' => !empty($data['motivo']) ? $data['motivo'] : null,
            'firma_digital' => $data['firma_digital'] ?? null,
        ]);
    }
}