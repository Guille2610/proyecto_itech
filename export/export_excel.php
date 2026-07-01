<?php
/**
 * Ítem 19: Permitir exportar los datos en Excel.
 * Genera un archivo .xls (HTML table) legible nativamente por Excel,
 * sin necesitar librerías externas como PhpSpreadsheet.
 */
require_once __DIR__ . '/../models/Inscriptor.php';

$registros = Inscriptor::getReport();

header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="reporte_inscritos_' . date('Y-m-d') . '.xls"');
echo "\xEF\xBB\xBF"; // BOM para acentos correctos
?>
<table border="1">
    <tr>
        <th>ID</th><th>Identidad</th><th>Nombre</th><th>Apellido</th><th>Edad</th>
        <th>Sexo</th><th>País</th><th>Nacionalidad</th><th>Correo</th><th>Celular</th>
        <th>Temas de Interés</th><th>Observaciones</th><th>Fecha de Registro</th>
    </tr>
    <?php foreach ($registros as $r): ?>
    <tr>
        <td><?= $r['id_inscriptor'] ?></td>
        <td><?= htmlspecialchars($r['identidad']) ?></td>
        <td><?= htmlspecialchars($r['nombre']) ?></td>
        <td><?= htmlspecialchars($r['apellido']) ?></td>
        <td><?= $r['edad'] ?></td>
        <td><?= $r['sexo'] ?></td>
        <td><?= htmlspecialchars($r['pais']) ?></td>
        <td><?= htmlspecialchars($r['nacionalidad']) ?></td>
        <td><?= htmlspecialchars($r['correo']) ?></td>
        <td><?= htmlspecialchars($r['celular']) ?></td>
        <td><?= htmlspecialchars($r['temas'] ?? '') ?></td>
        <td><?= htmlspecialchars($r['observaciones'] ?? '') ?></td>
        <td><?= $r['fecha_registro'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
