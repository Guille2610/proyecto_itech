<?php
require_once __DIR__ . '/../config/Database.php';

class Colaborador
{
    public static function save(array $data): int
    {
        $sql = "INSERT INTO colaboradores
            (identidad, nombre, apellido, edad, tipo_sangre_id, sexo_id, estado_civil_id, nacionalidad, ruta_id, correo, celular)
            VALUES
            (:identidad, :nombre, :apellido, :edad, :tipo_sangre_id, :sexo_id, :estado_civil_id, :nacionalidad, :ruta_id, :correo, :celular)";

        $result = Database::execute($sql, [
            'identidad' => $data['identidad'],
            'nombre' => $data['nombre'],
            'apellido' => $data['apellido'],
            'edad' => $data['edad'],
            'tipo_sangre_id' => $data['tipo_sangre_id'],
            'sexo_id' => $data['sexo_id'],
            'estado_civil_id' => $data['estado_civil_id'],
            'nacionalidad' => $data['nacionalidad'],
            'ruta_id' => $data['ruta_id'],
            'correo' => $data['correo'],
            'celular' => $data['celular'],
        ]);

        if (!$result) {
            throw new Exception("Error al guardar el colaborador");
        }

        return (int) Database::lastInsertId();
    }
}