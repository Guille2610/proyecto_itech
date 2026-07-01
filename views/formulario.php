<?php
require_once __DIR__ . '/../models/Catalogos.php';

session_start();



// Verificar si estamos en modo edición
$editMode = isset($_SESSION['edit_mode']) && $_SESSION['edit_mode'] === true;
$editData = $_SESSION['edit_data'] ?? null;

if ($editMode && $editData) {
    // Usar datos de edición para llenar el formulario
    $old = $editData;
    // Limpiar sesión después de cargar
    unset($_SESSION['edit_data']);
    unset($_SESSION['edit_mode']);
} else {
    // Modo normal - usar POST o datos guardados
    $old = $_POST ?? [];
}


// Verificar conexión
try {
    $test = Database::select("SELECT 1 as test");
    if (empty($test)) {
        echo "<!-- Error: No se pudo consultar la base de datos -->";
    }
} catch (Exception $e) {
    echo "<!-- Error de conexión: " . $e->getMessage() . " -->";
    die("Error de base de datos: " . $e->getMessage());
}


$years = range(date('Y'), date('Y') - 80);
$estadoCiviles = Catalogos::getEstadoCivil();
$motivosTerminacion = Catalogos::getMotivosTerminacion();
$ocupaciones = Catalogos::getOcupaciones();
$rutas = Catalogos::getRutas();
$sexos = Catalogos::getSexo();
$tiposSangre = Catalogos::getTipoSangre();
$tipoEmpleados = Catalogos::getTipoEmpleado();
$old = $_POST;
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulario RRHH iTECH</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <main class="page-shell">
        <section class="hero-card">
            <p class="eyebrow">iTECH Contrataciones</p>
            <h1>Formulario de Colaborador y Perfil Laboral</h1>
            <p class="hero-copy">Registro de datos personales, contacto y perfil laboral con controles básicos de
                validación visual y campos obligatorios.</p>
        </section>

        <div style="margin-bottom: 20px;">
            <a href="../index.php" class="btn btn-info">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>

        <?php if (isset($_GET['saved'])): ?>
            <div class="alert-success">Registro guardado correctamente.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <form class="rrhh-form" action="../controllers/ColaboradorController.php" method="post" autocomplete="on">
            <section class="form-section">
                <h2>I. Datos del colaborador</h2>
                <div class="grid-2">
                    <div class="field">
                        <label for="identidad">Identidad / Documento de identificación</label>
                        <input type="text" id="identidad" name="identidad" maxlength="20" required
                            placeholder="Ej. 8-123-4567">
                    </div>
                    <div class="field">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" maxlength="80" required
                            placeholder="Nombres del colaborador">
                    </div>
                    <div class="field">
                        <label for="apellido">Apellido</label>
                        <input type="text" id="apellido" name="apellido" maxlength="80" required
                            placeholder="Apellidos del colaborador">
                    </div>
                    <div class="field">
                        <label for="edad">Edad</label>
                        <input type="number" id="edad" name="edad" min="1" max="120" required>
                    </div>
                    <div class="field">
                        <label for="tipo_sangre">Tipo de sangre</label>
                        <select id="tipo_sangre" name="tipo_sangre_id" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($tiposSangre as $tipoSangre): ?>
                                <option value="<?= $tipoSangre['id'] ?>"><?= htmlspecialchars($tipoSangre['Nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="sexo">Sexo</label>
                        <select id="sexo" name="sexo_id" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($sexos as $sexo): ?>
                                <option value="<?= $sexo['id'] ?>"><?= htmlspecialchars($sexo['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="estado_civil">Estado civil</label>
                        <select id="estado_civil" name="estado_civil_id" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($estadoCiviles as $estadoCivil): ?>
                                <option value="<?= $estadoCivil['id'] ?>"><?= htmlspecialchars($estadoCivil['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="nacionalidad">Nacionalidad</label>
                        <select id="nacionalidad" name="nacionalidad" required>
                            <option value="">Seleccione</option>
                            <option>Panameña</option>
                            <option>Colombiana</option>
                            <option>Costarricense</option>
                            <option>Venezolana</option>
                            <option>Otra</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="ruta">Ruta del colaborador</label>
                        <select id="ruta" name="ruta_id" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($rutas as $ruta): ?>
                                <option value="<?= $ruta['id'] ?>"><?= htmlspecialchars($ruta['Nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h2>Información de Contacto</h2>
                <p class="section-note">Establecer las restricciones necesarias a nivel de base de datos.</p>
                <div class="grid-2">
                    <div class="field">
                        <label for="correo">Correo</label>
                        <input type="email" id="correo" name="correo" maxlength="120" required
                            placeholder="usuario@dominio.com">
                    </div>
                    <div class="field">
                        <label for="celular">Celular</label>
                        <input type="tel" id="celular" name="celular" maxlength="20" required
                            placeholder="Ej. 6000-0000">
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h2>II. Formulario de perfiles laborales</h2>
                <p class="section-note">Toma datos de ocupación, planilla, salario, cargo activo y fechas del cargo.</p>
                <div class="grid-2">
                    <div class="field">
                        <label for="puesto">Puesto / Ocupación</label>
                        <select id="puesto" name="ocupacion_id" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($ocupaciones as $ocupacion): ?>
                                <option value="<?= $ocupacion['C_OCUP'] ?>"><?= htmlspecialchars($ocupacion['OCUPACION']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="salario">Salario</label>
                        <input type="number" id="salario" name="salario" min="0" step="0.01" required
                            placeholder="0.00">
                    </div>
                    <div class="field">
                        <label for="fecha_inicio">Fecha inicio</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" required>
                    </div>
                    <div class="field">
                        <label for="fecha_fin">Fecha fin</label>
                        <input type="date" id="fecha_fin" name="fecha_fin">
                    </div>
                    <div class="field">
                        <label for="tipo_empleado">Tipo de empleado / planilla</label>
                        <select id="tipo_empleado" name="tipo_empleado_id" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($tipoEmpleados as $tipoEmpleado): ?>
                                <option value="<?= $tipoEmpleado['id'] ?>"><?= htmlspecialchars($tipoEmpleado['Nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="motivo_terminacion">Motivo de terminación</label>
                        <select id="motivo_terminacion" name="motivo_terminacion_id">
                            <option value="">Seleccione</option>
                            <?php foreach ($motivosTerminacion as $motivo): ?>
                                <option value="<?= $motivo['C_TERMINACION'] ?>"><?= htmlspecialchars($motivo['MOTIVO']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="empleado_activo">Empleado activo</label>
                        <select id="empleado_activo" name="empleado_activo" required>
                            <option value="1" selected>1 - Cargo actual</option>
                            <option value="0">0 - Históricos</option>
                        </select>
                    </div>
                    <div class="field full-width">
                        <label for="motivo">Motivo de baja</label>
                        <input type="text" id="motivo" name="motivo" maxlength="150"
                            placeholder="Se habilita cuando exista una baja">
                    </div>
                </div>
            </section>

            <div class="form-actions">
                <button type="submit" class="primary-button">Guardar registro</button>
            </div>

            <footer class="form-footer">
                <p>© <?php echo date('Y'); ?> iTECH Contrataciones. Todos los derechos reservados.</p>

            </footer>
        </form>
    </main>
</body>

</html>