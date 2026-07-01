<?php
require_once __DIR__ . '/../models/Inscriptor.php';
require_once __DIR__ . '/../utils/IntegritySigner.php';

$registros = Inscriptor::getReport();
$anioActual = date('Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inscriptores - iTECH</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="top">
        <h1>Reporte de Inscriptores</h1>
        <p>Validación y Auditoría de Integridad de Datos</p>
    </header>

    <div class="container" style="max-width:1100px;">
        <a href="formulario.php" class="btn" style="text-decoration:none;display:inline-block;">&larr; Volver al formulario</a>
        <a href="../export/export_excel.php" class="btn" style="text-decoration:none;display:inline-block;">📊 Exportar a Excel</a>

        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th><th>Identidad</th><th>Nombre</th><th>Apellido</th>
                    <th>Edad</th><th>Sexo</th><th>País</th><th>Correo</th>
                    <th>Celular</th><th>Temas de Interés</th><th>Fecha</th><th>Integridad</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $r):
                    $integro = IntegritySigner::verify($r, $r['hash_integridad'], $r['firma_digital']);
                ?>
                <tr>
                    <td><?= $r['id_inscriptor'] ?></td>
                    <td><?= htmlspecialchars($r['identidad']) ?></td>
                    <td><?= htmlspecialchars($r['nombre']) ?></td>
                    <td><?= htmlspecialchars($r['apellido']) ?></td>
                    <td><?= $r['edad'] ?></td>
                    <td><?= $r['sexo'] ?></td>
                    <td><?= htmlspecialchars($r['pais']) ?></td>
                    <td><?= htmlspecialchars($r['correo']) ?></td>
                    <td><?= htmlspecialchars($r['celular']) ?></td>
                    <td><?= htmlspecialchars($r['temas'] ?? '') ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($r['fecha_registro'])) ?></td>
                    <td>
                        <?php if ($integro): ?>
                            <span class="badge badge-ok">● Válido</span>
                        <?php else: ?>
                            <span class="badge badge-bad">● Corrupto</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($registros)): ?>
                    <tr><td colspan="12" style="text-align:center;">No hay registros aún.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <footer class="site-footer">
        &copy; <?= $anioActual ?> iTECH. All rights reserved.
    </footer>
</body>
</html>
