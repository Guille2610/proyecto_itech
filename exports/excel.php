<?php
require_once __DIR__ . '/../models/DashboardModel.php';

/**
 * Función para exportar datos a Excel (CSV con formato)
 * Usa la librería nativa de PHP sin dependencias externas
 */
function exportarExcel()
{
    // Obtener datos
    $colaboradores = DashboardModel::getColaboradoresConPerfiles();

    // Cabeceras para descargar como Excel
    header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
    header('Content-Disposition: attachment; filename=colaboradores_' . date('Y-m-d') . '.xls');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Crear contenido con formato HTML (Excel puede leer HTML)
    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" 
          xmlns:x="urn:schemas-microsoft-com:office:excel" 
          xmlns="http://www.w3.org/TR/REC-html40">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Colaboradores</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->';
    echo '<style>
            table { border-collapse: collapse; }
            th { background-color: #4CAF50; color: white; font-weight: bold; border: 1px solid #000; padding: 8px; }
            td { border: 1px solid #000; padding: 8px; }
            .activo { background-color: #d4edda; }
            .inactivo { background-color: #f8d7da; }
            .header-title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
          </style>';
    echo '</head>';
    echo '<body>';

    // Título del reporte
    echo '<div class="header-title">Reporte de Colaboradores - ' . date('d/m/Y H:i') . '</div>';
    echo '<br>';

    // Crear tabla
    echo '<table>';
    echo '<thead>';
    echo '<tr>';
    echo '<th>#</th>';
    echo '<th>Identidad</th>';
    echo '<th>Nombre</th>';
    echo '<th>Apellido</th>';
    echo '<th>Edad</th>';
    echo '<th>Sexo</th>';
    echo '<th>Estado Civil</th>';
    echo '<th>Nacionalidad</th>';
    echo '<th>Ruta</th>';
    echo '<th>Correo</th>';
    echo '<th>Celular</th>';
    echo '<th>Ocupación</th>';
    echo '<th>Tipo Empleado</th>';
    echo '<th>Salario</th>';
    echo '<th>Fecha Inicio</th>';
    echo '<th>Fecha Fin</th>';
    echo '<th>Estado</th>';
    echo '<th>Motivo Baja</th>';
    echo '<th>Fecha Registro</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    $contador = 0;
    $totalSalarios = 0;
    foreach ($colaboradores as $colaborador) {
        $contador++;
        $estado = ($colaborador['empleado_activo'] == 1) ? 'ACTIVO' : 'INACTIVO';
        $claseEstado = ($colaborador['empleado_activo'] == 1) ? 'activo' : 'inactivo';
        $totalSalarios += floatval($colaborador['salario'] ?? 0);

        echo '<tr class="' . $claseEstado . '">';
        echo '<td>' . $contador . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['identidad'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['nombre'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['apellido'] ?? '') . '</td>';
        echo '<td>' . ($colaborador['edad'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['sexo'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['estado_civil'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['nacionalidad'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['ruta'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['correo'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['celular'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['ocupacion'] ?? '') . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['tipo_empleado'] ?? '') . '</td>';
        echo '<td>' . number_format($colaborador['salario'] ?? 0, 2) . '</td>';
        echo '<td>' . ($colaborador['fecha_inicio'] ?? '') . '</td>';
        echo '<td>' . ($colaborador['fecha_fin'] ?? '') . '</td>';
        echo '<td>' . $estado . '</td>';
        echo '<td>' . htmlspecialchars($colaborador['motivo_baja'] ?? '') . '</td>';
        echo '<td>' . ($colaborador['fecha_registro'] ?? '') . '</td>';
        echo '</tr>';
    }

    // Totales
    echo '<tr style="background-color: #e9ecef; font-weight: bold;">';
    echo '<td colspan="12" style="text-align: right;">TOTALES:</td>';
    echo '<td>' . $contador . ' Colaboradores</td>';
    echo '<td>$' . number_format($totalSalarios, 2) . '</td>';
    echo '<td colspan="6"></td>';
    echo '</tr>';

    echo '</tbody>';
    echo '</table>';

    // Pie de página
    echo '<br>';
    echo '<div style="font-size: 12px; color: #666;">';
    echo 'Reporte generado el ' . date('d/m/Y H:i:s') . ' | Sistema RRHH iTECH';
    echo '</div>';

    echo '</body>';
    echo '</html>';
    exit;
}

// Ejecutar exportación
exportarExcel();