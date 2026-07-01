<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../validators/Validator.php';
require_once __DIR__ . '/../utils/Sanitizer.php';
require_once __DIR__ . '/../models/Colaborador.php';
require_once __DIR__ . '/../models/PerfilLaboral.php';
require_once __DIR__ . '/../utils/IntegritySigner.php';

// Verificar que sea una petición POST o GET con acción
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar el formulario de guardado
    procesarGuardado();
} elseif (isset($_GET['action'])) {
    // Procesar acciones GET
    $action = $_GET['action'];
    
    switch ($action) {
        case 'change_status':
            cambiarEstado();
            break;
        case 'delete':
            eliminarColaborador();
            break;
        case 'edit':
            obtenerColaboradorParaEditar();
            break;
        default:
            header('Location: ../index.php?error=Acción no válida');
            exit;
    }
} else {
    // Si no hay acción definida, redirigir al dashboard
    header('Location: ../index.php');
    exit;
}

/**
 * Procesar el guardado de un nuevo colaborador o actualización
 */
function procesarGuardado()
{
    // Sanitizar datos
    $data = Sanitizer::sanitizeColaborador($_POST);
    
    // Validar datos
    $errors = Validator::validateColaborador($data);
    
    if (!empty($errors)) {
        // Guardar datos en sesión para mantenerlos
        session_start();
        $_SESSION['form_data'] = $_POST;
        $_SESSION['form_errors'] = $errors;
        
        $errorMsg = implode(' | ', $errors);
        header('Location: ../views/formulario.php?error=' . urlencode($errorMsg));
        exit;
    }
    
    $conn = Database::getConnection();
    
    try {
        $conn->beginTransaction();
        
        // Verificar si es edición o nuevo registro
        $esEdicion = isset($_POST['codigo_empleado']) && !empty($_POST['codigo_empleado']);
        
        if ($esEdicion) {
            // Actualizar colaborador existente
            $codigoEmpleado = (int) $_POST['codigo_empleado'];
            actualizarColaborador($data, $codigoEmpleado);
            
            // Actualizar perfil laboral
            actualizarPerfilLaboral($data, $codigoEmpleado);
            
            $mensaje = 'Registro actualizado correctamente.';
            $redirect = 'ver';
        } else {
            // Guardar nuevo colaborador
            $codigoEmpleado = Colaborador::save($data);
            
            // Crear firma digital
            list($hash, $signature) = IntegritySigner::sign($data);
            $firmaDigital = $signature;
            
            $data['codigo_empleado'] = $codigoEmpleado;
            $data['firma_digital'] = $firmaDigital;
            
            // Guardar perfil laboral
            $saved = PerfilLaboral::save($data);
            
            if (!$saved) {
                throw new Exception("Error al guardar el perfil laboral");
            }
            
            $mensaje = 'Registro guardado correctamente.';
            $redirect = 'saved';
        }
        
        $conn->commit();
        
        // Limpiar datos de sesión si existen
        session_start();
        unset($_SESSION['form_data']);
        unset($_SESSION['form_errors']);
        session_write_close();
        
        // Redirigir según el caso
        if ($redirect === 'ver') {
            header('Location: ../views/ver.php?id=' . $codigoEmpleado . '&updated=1');
        } else {
            header('Location: ../views/ver.php?id=' . $codigoEmpleado . '&saved=1');
        }
        exit;
        
    } catch (Throwable $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        
        // Guardar datos en sesión para mantenerlos
        session_start();
        $_SESSION['form_data'] = $_POST;
        $_SESSION['form_errors'] = [$e->getMessage()];
        session_write_close();
        
        header('Location: ../views/formulario.php?error=' . urlencode($e->getMessage()));
        exit;
    }
}

/**
 * Actualizar un colaborador existente
 */
function actualizarColaborador(array $data, int $codigoEmpleado): void
{
    $sql = "UPDATE colaboradores SET 
                identidad = :identidad,
                nombre = :nombre,
                apellido = :apellido,
                edad = :edad,
                tipo_sangre_id = :tipo_sangre_id,
                sexo_id = :sexo_id,
                estado_civil_id = :estado_civil_id,
                nacionalidad = :nacionalidad,
                ruta_id = :ruta_id,
                correo = :correo,
                celular = :celular
            WHERE codigo_empleado = :codigo_empleado";
    
    Database::execute($sql, [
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
        'codigo_empleado' => $codigoEmpleado
    ]);
}

/**
 * Actualizar el perfil laboral de un colaborador
 */
function actualizarPerfilLaboral(array $data, int $codigoEmpleado): void
{
    // Verificar si existe un perfil laboral para este colaborador
    $sqlCheck = "SELECT id FROM perfiles_laborales WHERE codigo_empleado = :codigo_empleado LIMIT 1";
    $result = Database::select($sqlCheck, [':codigo_empleado' => $codigoEmpleado]);
    
    if (empty($result)) {
        // Crear nuevo perfil laboral
        $data['codigo_empleado'] = $codigoEmpleado;
        PerfilLaboral::save($data);
    } else {
        // Actualizar perfil laboral existente
        $sql = "UPDATE perfiles_laborales SET 
                    ocupacion_id = :ocupacion_id,
                    tipo_empleado_id = :tipo_empleado_id,
                    salario = :salario,
                    fecha_inicio = :fecha_inicio,
                    fecha_fin = :fecha_fin,
                    empleado_activo = :empleado_activo,
                    cargo_activo = :cargo_activo,
                    motivo_terminacion_id = :motivo_terminacion_id,
                    motivo_baja = :motivo_baja
                WHERE codigo_empleado = :codigo_empleado";
        
        // Determinar cargo_activo
        $cargoActivo = ($data['empleado_activo'] == 1 && empty($data['fecha_fin'])) ? 1 : 0;
        $empleadoActivo = $data['empleado_activo'];
        
        if (!empty($data['fecha_fin'])) {
            $empleadoActivo = 0;
            $cargoActivo = 0;
        }
        
        Database::execute($sql, [
            'ocupacion_id' => $data['ocupacion_id'],
            'tipo_empleado_id' => $data['tipo_empleado_id'],
            'salario' => $data['salario'],
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin' => !empty($data['fecha_fin']) ? $data['fecha_fin'] : null,
            'empleado_activo' => $empleadoActivo,
            'cargo_activo' => $cargoActivo,
            'motivo_terminacion_id' => !empty($data['motivo_terminacion_id']) ? $data['motivo_terminacion_id'] : null,
            'motivo_baja' => !empty($data['motivo']) ? $data['motivo'] : null,
            'codigo_empleado' => $codigoEmpleado
        ]);
    }
}

/**
 * Cambiar el estado de un colaborador (Activo/Inactivo)
 */
function cambiarEstado(): void
{
    if (!isset($_GET['id']) || !isset($_GET['estado'])) {
        header('Location: ../index.php?error=Parámetros inválidos');
        exit;
    }
    
    $id = (int) $_GET['id'];
    $estado = (int) $_GET['estado'];
    
    // Validar estado (0 o 1)
    if (!in_array($estado, [0, 1])) {
        header('Location: ../index.php?error=Estado inválido');
        exit;
    }
    
    $conn = Database::getConnection();
    
    try {
        $conn->beginTransaction();
        
        // Actualizar estado en perfiles_laborales
        $sql = "UPDATE perfiles_laborales 
                SET empleado_activo = :estado, 
                    cargo_activo = :estado,
                    fecha_fin = CASE 
                        WHEN :estado = 0 THEN CURDATE() 
                        ELSE NULL 
                    END
                WHERE codigo_empleado = :id";
        
        Database::execute($sql, [
            ':estado' => $estado,
            ':id' => $id
        ]);
        
        // Si se inactiva, agregar motivo de baja automático
        if ($estado == 0) {
            $sqlBaja = "UPDATE perfiles_laborales 
                        SET motivo_baja = CONCAT('Baja administrativa - ', CURDATE()) 
                        WHERE codigo_empleado = :id 
                        AND motivo_baja IS NULL";
            Database::execute($sqlBaja, [':id' => $id]);
        }
        
        $conn->commit();
        
        header('Location: ../views/ver.php?id=' . $id . '&status_changed=1');
        exit;
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        header('Location: ../views/ver.php?id=' . $id . '&error=' . urlencode($e->getMessage()));
        exit;
    }
}

/**
 * Eliminar un colaborador (soft delete o hard delete)
 */
function eliminarColaborador(): void
{
    if (!isset($_GET['id'])) {
        header('Location: ../index.php?error=ID no proporcionado');
        exit;
    }
    
    $id = (int) $_GET['id'];
    $confirm = isset($_GET['confirm']) && $_GET['confirm'] === 'true';
    
    if (!$confirm) {
        header('Location: ../views/ver.php?id=' . $id . '&error=Confirmación requerida para eliminar');
        exit;
    }
    
    $conn = Database::getConnection();
    
    try {
        $conn->beginTransaction();
        
        // Verificar que existe el colaborador
        $sqlCheck = "SELECT codigo_empleado FROM colaboradores WHERE codigo_empleado = :id";
        $result = Database::select($sqlCheck, [':id' => $id]);
        
        if (empty($result)) {
            throw new Exception("Colaborador no encontrado");
        }
        
        // Opción 1: Eliminación física (hard delete)
        // Primero eliminar perfiles laborales (por la FK)
        Database::execute("DELETE FROM perfiles_laborales WHERE codigo_empleado = :id", [':id' => $id]);
        
        // Luego eliminar colaborador
        Database::execute("DELETE FROM colaboradores WHERE codigo_empleado = :id", [':id' => $id]);
        
        // Opción 2: Eliminación lógica (soft delete) - Descomentar si prefieres esta opción
        /*
        Database::execute("UPDATE colaboradores SET activo = 0 WHERE codigo_empleado = :id", [':id' => $id]);
        Database::execute("UPDATE perfiles_laborales SET empleado_activo = 0, cargo_activo = 0 WHERE codigo_empleado = :id", [':id' => $id]);
        */
        
        $conn->commit();
        
        header('Location: ../index.php?deleted=1');
        exit;
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        header('Location: ../views/ver.php?id=' . $id . '&error=' . urlencode($e->getMessage()));
        exit;
    }
}

/**
 * Obtener datos de un colaborador para editar
 */
function obtenerColaboradorParaEditar(): void
{
    if (!isset($_GET['id'])) {
        header('Location: ../index.php?error=ID no proporcionado');
        exit;
    }
    
    $id = (int) $_GET['id'];
    
    // Obtener datos del colaborador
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
            WHERE c.codigo_empleado = :id";
    
    $result = Database::select($sql, [':id' => $id]);
    
    if (empty($result)) {
        header('Location: ../index.php?error=Colaborador no encontrado');
        exit;
    }
    
    $colaborador = $result[0];
    
    // Guardar en sesión para que el formulario lo cargue
    session_start();
    $_SESSION['edit_data'] = $colaborador;
    $_SESSION['edit_mode'] = true;
    session_write_close();
    
    header('Location: ../views/formulario.php?edit=1&id=' . $id);
    exit;
}

/**
 * Función para obtener un colaborador por ID (utilizada por otros controladores)
 */
function obtenerColaboradorPorId(int $id): ?array
{
    $sql = "SELECT * FROM colaboradores WHERE codigo_empleado = :id";
    $result = Database::select($sql, [':id' => $id]);
    return $result[0] ?? null;
}

/**
 * Función para obtener el perfil laboral de un colaborador
 */
function obtenerPerfilLaboralPorId(int $id): ?array
{
    $sql = "SELECT * FROM perfiles_laborales WHERE codigo_empleado = :id ORDER BY id DESC LIMIT 1";
    $result = Database::select($sql, [':id' => $id]);
    return $result[0] ?? null;
}

/**
 * Verificar si un colaborador existe
 */
function colaboradorExiste(int $id): bool
{
    $sql = "SELECT codigo_empleado FROM colaboradores WHERE codigo_empleado = :id";
    $result = Database::select($sql, [':id' => $id]);
    return !empty($result);
}

/**
 * Obtener el número total de colaboradores
 */
function totalColaboradores(): int
{
    $sql = "SELECT COUNT(*) as total FROM colaboradores";
    $result = Database::select($sql);
    return (int) ($result[0]['total'] ?? 0);
}

/**
 * Obtener colaboradores con filtros
 */
function obtenerColaboradoresFiltrados(array $filtros = []): array
{
    $sql = "SELECT 
                c.codigo_empleado,
                c.identidad,
                c.nombre,
                c.apellido,
                c.edad,
                c.correo,
                c.celular,
                s.nombre AS sexo,
                p.empleado_activo,
                o.OCUPACION AS ocupacion
            FROM colaboradores c
            LEFT JOIN cat_sexo s ON c.sexo_id = s.id
            LEFT JOIN perfiles_laborales p ON c.codigo_empleado = p.codigo_empleado
            LEFT JOIN cat_ocupaciones o ON p.ocupacion_id = o.C_OCUP
            WHERE 1=1";
    
    $params = [];
    
    // Aplicar filtros
    if (!empty($filtros['sexo_id'])) {
        $sql .= " AND c.sexo_id = :sexo_id";
        $params[':sexo_id'] = $filtros['sexo_id'];
    }
    
    if (!empty($filtros['estado'])) {
        $sql .= " AND p.empleado_activo = :estado";
        $params[':estado'] = $filtros['estado'];
    }
    
    if (!empty($filtros['busqueda'])) {
        $sql .= " AND (c.nombre LIKE :busqueda OR c.apellido LIKE :busqueda OR c.identidad LIKE :busqueda)";
        $params[':busqueda'] = '%' . $filtros['busqueda'] . '%';
    }
    
    $sql .= " ORDER BY c.codigo_empleado DESC";
    
    return Database::select($sql, $params);
}
?>