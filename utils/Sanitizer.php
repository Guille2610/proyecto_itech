<?php
/**
 * Ítem 22: Sanitización de Datos (clase con métodos estáticos).
 * Ítem 23: Nombres y apellidos en formato "Título" (Mayúscula inicial).
 */
class Sanitizer
{
    // Limpia espacios y etiquetas HTML/JS peligrosas
    public static function clean(string $value): string
    {
        $value = trim($value);
        $value = strip_tags($value);
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        return $value;
    }

    // Convierte "juan carlos PEREZ" -> "Juan Carlos Perez" (Data Cleaning / Title Case)
    public static function toTitleCase(string $value): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        return mb_convert_case($value, MB_CASE_TITLE, 'UTF-8');
    }

    public static function cleanEmail(string $value): string
    {
        return filter_var(trim($value), FILTER_SANITIZE_EMAIL);
    }

    public static function cleanPhone(string $value): string
    {
        return preg_replace('/[^0-9+\-\s]/', '', trim($value));
    }

    public static function cleanInt(string $value): int
    {
        return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }

    public static function cleanPositiveInt($value): int
    {
        return max(0, (int) filter_var((string) $value, FILTER_SANITIZE_NUMBER_INT));
    }

    /**
     * Sanitiza todo el arreglo del formulario y aplica Data Cleaning
     * (nombre/apellido en formato título) antes de guardar.
     */
    public static function sanitizeColaborador(array $data): array
    {
        return [
            'identidad'     => self::clean($data['identidad'] ?? ''),
            'nombre'        => self::toTitleCase(self::clean($data['nombre'] ?? '')),
            'apellido'      => self::toTitleCase(self::clean($data['apellido'] ?? '')),
            'edad'          => self::cleanInt($data['edad'] ?? '0'),
            'tipo_sangre_id'=> self::cleanPositiveInt($data['tipo_sangre_id'] ?? ($data['tipo_sangre'] ?? 0)),
            'sexo_id'       => self::cleanPositiveInt($data['sexo_id'] ?? 0),
            'estado_civil_id' => self::cleanPositiveInt($data['estado_civil_id'] ?? 0),
            'nacionalidad'  => self::toTitleCase(self::clean($data['nacionalidad'] ?? '')),
            'ruta_id'       => self::cleanPositiveInt($data['ruta_id'] ?? 0),
            'correo'        => self::cleanEmail($data['correo'] ?? ''),
            'celular'       => self::cleanPhone($data['celular'] ?? ''),
            'ocupacion_id'  => self::cleanPositiveInt($data['ocupacion_id'] ?? 0),
            'salario'       => (float) preg_replace('/[^0-9.]/', '', (string) ($data['salario'] ?? '0')),
            'fecha_inicio'  => self::clean($data['fecha_inicio'] ?? ''),
            'fecha_fin'     => self::clean($data['fecha_fin'] ?? ''),
            'tipo_empleado_id' => self::cleanPositiveInt($data['tipo_empleado_id'] ?? 0),
            'motivo_terminacion_id' => isset($data['motivo_terminacion_id']) ? (int) $data['motivo_terminacion_id'] : null,
            'empleado_activo' => isset($data['empleado_activo']) ? (int) $data['empleado_activo'] : 1,
            'motivo'        => self::clean($data['motivo'] ?? ''),
            'codigo_empleado' => self::clean($data['codigo_empleado'] ?? ''),
        ];
    }

    public static function sanitizeInscriptor(array $data): array
    {
        return self::sanitizeColaborador($data);
    }
}
