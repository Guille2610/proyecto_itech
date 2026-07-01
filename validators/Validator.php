<?php
/**
 * Ítem 21: Validación de datos del lado de PHP.
 * Clase con métodos estáticos.
 */
class Validator
{
    public static function isRequired($value): bool
    {
        return isset($value) && trim((string)$value) !== '';
    }

    public static function isEmail(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isNumeric($value): bool
    {
        return is_numeric($value);
    }

    public static function isInRange(int $value, int $min, int $max): bool
    {
        return $value >= $min && $value <= $max;
    }

    public static function isPhone(string $value): bool
    {
        // Acepta formatos tipo 6000-0000, +507 6000-0000, etc.
        return (bool) preg_match('/^[0-9+\-\s]{7,20}$/', $value);
    }

    public static function isIdentidad(string $value): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9\-]{5,30}$/', $value);
    }

    public static function isValidSexo(string $value): bool
    {
        return in_array($value, ['M', 'F'], true);
    }

    public static function isPositiveInt($value): bool
    {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }

    public static function isDate(string $value): bool
    {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value;
    }

    public static function isDateOnOrAfter(string $value, string $minimum): bool
    {
        if (!self::isDate($value) || !self::isDate($minimum)) {
            return false;
        }

        return strtotime($value) >= strtotime($minimum);
    }

    /**
     * Valida todo el arreglo de datos del formulario.
     * Devuelve un arreglo de errores (vacío si todo está bien).
     */
    public static function validateColaborador(array $data): array
    {
        $errors = [];

        if (!self::isRequired($data['identidad'] ?? null) || !self::isIdentidad($data['identidad']))
            $errors['identidad'] = 'Identidad inválida.';

        if (!self::isRequired($data['nombre'] ?? null))
            $errors['nombre'] = 'El nombre es obligatorio.';

        if (!self::isRequired($data['apellido'] ?? null))
            $errors['apellido'] = 'El apellido es obligatorio.';

        if (!self::isRequired($data['edad'] ?? null) || !self::isNumeric($data['edad']) || !self::isInRange((int) $data['edad'], 18, 100))
            $errors['edad'] = 'Edad inválida. Debe estar entre 18 y 100.';

        if (!self::isPositiveInt($data['tipo_sangre_id'] ?? null))
            $errors['tipo_sangre_id'] = 'Seleccione un tipo de sangre.';

        if (!self::isPositiveInt($data['sexo_id'] ?? null))
            $errors['sexo_id'] = 'Seleccione un sexo válido.';

        if (!self::isPositiveInt($data['estado_civil_id'] ?? null))
            $errors['estado_civil_id'] = 'Seleccione el estado civil.';

        if (!self::isRequired($data['nacionalidad'] ?? null))
            $errors['nacionalidad'] = 'La nacionalidad es obligatoria.';

        if (!self::isPositiveInt($data['ruta_id'] ?? null))
            $errors['ruta_id'] = 'Seleccione la ruta.';

        if (!self::isRequired($data['correo'] ?? null) || !self::isEmail($data['correo']))
            $errors['correo'] = 'Correo inválido.';

        if (!self::isRequired($data['celular'] ?? null) || !self::isPhone($data['celular']))
            $errors['celular'] = 'Celular inválido.';

        if (!self::isPositiveInt($data['ocupacion_id'] ?? null))
            $errors['ocupacion_id'] = 'Seleccione la ocupación.';

        if (!self::isRequired($data['salario'] ?? null) || !is_numeric($data['salario']) || (float) $data['salario'] <= 0)
            $errors['salario'] = 'El salario debe ser mayor que cero.';

        if (!self::isRequired($data['fecha_inicio'] ?? null) || !self::isDate($data['fecha_inicio']))
            $errors['fecha_inicio'] = 'La fecha de inicio es obligatoria.';

        if (self::isRequired($data['fecha_fin'] ?? null) && !self::isDate($data['fecha_fin']))
            $errors['fecha_fin'] = 'La fecha de fin no es válida.';

        if (!self::isPositiveInt($data['tipo_empleado_id'] ?? null))
            $errors['tipo_empleado_id'] = 'Seleccione el tipo de empleado.';

        if (!isset($data['empleado_activo']) || !in_array((int) $data['empleado_activo'], [0, 1], true))
            $errors['empleado_activo'] = 'Estado de empleado inválido.';

        if (((int) ($data['empleado_activo'] ?? 1)) === 0 && !self::isPositiveInt($data['motivo_terminacion_id'] ?? null))
            $errors['motivo_terminacion_id'] = 'Seleccione un motivo de terminación.';

        return $errors;
    }

    public static function validateInscriptor(array $data): array
    {
        return self::validateColaborador($data);
    }
}
