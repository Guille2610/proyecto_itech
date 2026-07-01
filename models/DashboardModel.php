<?php
require_once __DIR__ . '/../config/Database.php';

class DashboardModel
{
    /**
     * Obtener todos los colaboradores con sus perfiles laborales
     */
    public static function getColaboradoresConPerfiles(): array
    {
        $sql = "SELECT 
                    c.codigo_empleado,
                    c.identidad,
                    c.nombre,
                    c.apellido,
                    CONCAT(c.nombre, ' ', c.apellido) AS nombre_completo,
                    c.edad,
                    ts.Nombre AS tipo_sangre,
                    s.nombre AS sexo,
                    ec.nombre AS estado_civil,
                    c.nacionalidad,
                    r.Nombre AS ruta,
                    c.correo,
                    c.celular,
                    c.fecha_registro,
                    p.id AS perfil_id,
                    o.OCUPACION AS ocupacion,
                    te.Nombre AS tipo_empleado,
                    p.salario,
                    p.fecha_inicio,
                    p.fecha_fin,
                    p.cargo_activo,
                    p.empleado_activo,
                    mt.MOTIVO AS motivo_terminacion,
                    p.motivo_baja,
                    p.firma_digital
                FROM colaboradores c
                LEFT JOIN cat_tiposangre ts ON c.tipo_sangre_id = ts.id
                LEFT JOIN cat_sexo s ON c.sexo_id = s.id
                LEFT JOIN cat_estadocivil ec ON c.estado_civil_id = ec.id
                LEFT JOIN cat_rutas r ON c.ruta_id = r.id
                LEFT JOIN perfiles_laborales p ON c.codigo_empleado = p.codigo_empleado
                LEFT JOIN cat_ocupaciones o ON p.ocupacion_id = o.C_OCUP
                LEFT JOIN cat_tipoempleado te ON p.tipo_empleado_id = te.id
                LEFT JOIN cat_motivos_terminacion mt ON p.motivo_terminacion_id = mt.C_TERMINACION
                ORDER BY c.codigo_empleado DESC";

        return Database::select($sql);
    }

    /**
     * Obtener estadísticas para el dashboard
     */
    public static function getEstadisticas(): array
    {
        $stats = [];

        // Total colaboradores
        $result = Database::select("SELECT COUNT(*) as total FROM colaboradores");
        $stats['total_colaboradores'] = $result[0]['total'] ?? 0;

        // Colaboradores activos (empleado_activo = 1)
        $result = Database::select("SELECT COUNT(DISTINCT c.codigo_empleado) as total 
                                    FROM colaboradores c 
                                    INNER JOIN perfiles_laborales p ON c.codigo_empleado = p.codigo_empleado 
                                    WHERE p.empleado_activo = 1");
        $stats['activos'] = $result[0]['total'] ?? 0;

        // Colaboradores inactivos
        $result = Database::select("SELECT COUNT(DISTINCT c.codigo_empleado) as total 
                                    FROM colaboradores c 
                                    INNER JOIN perfiles_laborales p ON c.codigo_empleado = p.codigo_empleado 
                                    WHERE p.empleado_activo = 0");
        $stats['inactivos'] = $result[0]['total'] ?? 0;

        // Total ocupaciones únicas
        $result = Database::select("SELECT COUNT(DISTINCT ocupacion_id) as total FROM perfiles_laborales");
        $stats['total_ocupaciones'] = $result[0]['total'] ?? 0;

        // Distribución por sexo
        $result = Database::select("SELECT s.nombre, COUNT(*) as total 
                                    FROM colaboradores c 
                                    JOIN cat_sexo s ON c.sexo_id = s.id 
                                    GROUP BY s.nombre");
        $stats['distribucion_sexo'] = $result;

        return $stats;
    }

    /**
     * Buscar colaboradores por término
     */
    public static function buscarColaboradores(string $termino): array
    {
        $sql = "SELECT 
                    c.codigo_empleado,
                    c.identidad,
                    c.nombre,
                    c.apellido,
                    CONCAT(c.nombre, ' ', c.apellido) AS nombre_completo,
                    c.correo,
                    c.celular,
                    p.empleado_activo,
                    o.OCUPACION AS ocupacion
                FROM colaboradores c
                LEFT JOIN perfiles_laborales p ON c.codigo_empleado = p.codigo_empleado
                LEFT JOIN cat_ocupaciones o ON p.ocupacion_id = o.C_OCUP
                WHERE c.nombre LIKE :termino 
                   OR c.apellido LIKE :termino 
                   OR c.identidad LIKE :termino 
                   OR c.correo LIKE :termino
                ORDER BY c.codigo_empleado DESC";

        $params = [':termino' => '%' . $termino . '%'];
        return Database::select($sql, $params);
    }

    /**
     * Obtener un colaborador específico con sus perfiles
     */
    public static function getColaboradorById(int $codigoEmpleado): ?array
    {
        $sql = "SELECT 
                    c.*,
                    ts.Nombre AS tipo_sangre,
                    s.nombre AS sexo,
                    ec.nombre AS estado_civil,
                    r.Nombre AS ruta,
                    p.*,
                    o.OCUPACION AS ocupacion,
                    te.Nombre AS tipo_empleado,
                    mt.MOTIVO AS motivo_terminacion
                FROM colaboradores c
                LEFT JOIN cat_tiposangre ts ON c.tipo_sangre_id = ts.id
                LEFT JOIN cat_sexo s ON c.sexo_id = s.id
                LEFT JOIN cat_estadocivil ec ON c.estado_civil_id = ec.id
                LEFT JOIN cat_rutas r ON c.ruta_id = r.id
                LEFT JOIN perfiles_laborales p ON c.codigo_empleado = p.codigo_empleado
                LEFT JOIN cat_ocupaciones o ON p.ocupacion_id = o.C_OCUP
                LEFT JOIN cat_tipoempleado te ON p.tipo_empleado_id = te.id
                LEFT JOIN cat_motivos_terminacion mt ON p.motivo_terminacion_id = mt.C_TERMINACION
                WHERE c.codigo_empleado = :codigo_empleado";

        $result = Database::select($sql, [':codigo_empleado' => $codigoEmpleado]);
        return $result[0] ?? null;
    }
}