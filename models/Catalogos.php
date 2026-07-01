<?php
require_once __DIR__ . '/../config/Database.php';

class Catalogos
{
    public static function getEstadoCivil(): array
    {
        return Database::select("SELECT id, nombre FROM cat_estadocivil ORDER BY id");
    }

    public static function getMotivosTerminacion(): array
    {
        return Database::select("SELECT C_TERMINACION, MOTIVO FROM cat_motivos_terminacion ORDER BY C_TERMINACION");
    }

    public static function getOcupaciones(bool $soloActivas = true): array
    {
        $sql = "SELECT C_OCUP, OCUPACION, Activo FROM cat_ocupaciones";
        if ($soloActivas) {
            $sql .= " WHERE Activo = 1";
        }
        $sql .= " ORDER BY OCUPACION";

        return Database::select($sql);
    }

    public static function getRutas(): array
    {
        return Database::select("SELECT id, Nombre FROM cat_rutas ORDER BY Nombre");
    }

    public static function getSexo(): array
    {
        return Database::select("SELECT id, nombre FROM cat_sexo ORDER BY id");
    }

    public static function getTipoSangre(): array
    {
        return Database::select("SELECT id, Nombre FROM cat_tiposangre ORDER BY id");
    }

    public static function getTipoEmpleado(bool $soloActivos = true): array
    {
        $sql = "SELECT id, Nombre, Activo, Abreviatura FROM cat_tipoempleado";
        if ($soloActivos) {
            $sql .= " WHERE Activo = 1";
        }
        $sql .= " ORDER BY Nombre";

        return Database::select($sql);
    }
}