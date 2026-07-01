<?php
require_once __DIR__ . '/models/DashboardModel.php';

$colaboradores = DashboardModel::getColaboradoresConPerfiles();
$estadisticas = DashboardModel::getEstadisticas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard RRHH - iTECH</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card .number {
            font-size: 2.5em;
            font-weight: bold;
            color: #4CAF50;
        }
        .stat-card .label {
            color: #666;
            font-size: 0.9em;
            margin-top: 5px;
        }
        .stat-card .icon {
            font-size: 2em;
            margin-bottom: 10px;
            color: #4CAF50;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .table-container table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .table-container th {
            background: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .table-container td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }
        .table-container tr:hover {
            background-color: #f5f5f5;
        }
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #4CAF50;
            color: white;
        }
        .btn-primary:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        .btn-info:hover {
            background: #138496;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .search-box {
            display: flex;
            gap: 10px;
        }
        .search-box input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 250px;
        }
        .search-box button {
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-box button:hover {
            background: #45a049;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        .empty-state i {
            font-size: 4em;
            color: #ddd;
            margin-bottom: 20px;
        }
        .actions-cell {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        .firma-verde {
            color: #28a745;
        }
        .firma-roja {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <section class="hero-card">
            <p class="eyebrow">iTECH Contrataciones</p>
            <h1>Dashboard de Colaboradores</h1>
            <p class="hero-copy">Gestión completa de colaboradores y perfiles laborales</p>
        </section>

        <?php if (isset($_GET['saved'])): ?>
            <div class="alert-success">✅ Registro guardado correctamente.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert-error">❌ <?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <!-- Estadísticas -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="icon"><i class="fas fa-users"></i></div>
                <div class="number"><?= $estadisticas['total_colaboradores'] ?? 0 ?></div>
                <div class="label">Total Colaboradores</div>
            </div>
            <div class="stat-card" style="border-left: 4px solid #28a745;">
                <div class="icon"><i class="fas fa-user-check" style="color: #28a745;"></i></div>
                <div class="number" style="color: #28a745;"><?= $estadisticas['activos'] ?? 0 ?></div>
                <div class="label">Activos</div>
            </div>
            <div class="stat-card" style="border-left: 4px solid #dc3545;">
                <div class="icon"><i class="fas fa-user-slash" style="color: #dc3545;"></i></div>
                <div class="number" style="color: #dc3545;"><?= $estadisticas['inactivos'] ?? 0 ?></div>
                <div class="label">Inactivos</div>
            </div>
            <div class="stat-card" style="border-left: 4px solid #17a2b8;">
                <div class="icon"><i class="fas fa-briefcase" style="color: #17a2b8;"></i></div>
                <div class="number" style="color: #17a2b8;"><?= $estadisticas['total_ocupaciones'] ?? 0 ?></div>
                <div class="label">Ocupaciones</div>
            </div>
        </div>

        <!-- Acciones -->
        <div class="header-actions">
            <div>
                <a href="views/formulario.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Colaborador
                </a>
                <a href="export/export_excel.php" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Exportar a Excel
                </a>
            </div>
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Buscar por nombre, identidad o correo..." onkeyup="buscarColaborador()">
                <button onclick="buscarColaborador()"><i class="fas fa-search"></i></button>
            </div>
        </div>

        <!-- Tabla de colaboradores -->
        <div class="table-container">
            <table id="tablaColaboradores">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Identidad</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Correo</th>
                        <th>Celular</th>
                        <th>Ocupación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaBody">
                    <?php if (empty($colaboradores)): ?>
                        <tr>
                            <td colspan="11">
                                <div class="empty-state">
                                    <i class="fas fa-user-plus"></i>
                                    <p>No hay colaboradores registrados</p>
                                    <a href="views/formulario.php" class="btn btn-primary">Crear primer colaborador</a>
                                </div>
                            </td>
                        </tr>
                    <?php else: 
                        $contador = 0;
                        foreach ($colaboradores as $colaborador):
                            $contador++;
                            $activo = ($colaborador['empleado_activo'] ?? 0) == 1;
                    ?>
                        <tr>
                            <td><?= $contador ?></td>
                            <td><?= htmlspecialchars($colaborador['identidad'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($colaborador['nombre'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($colaborador['apellido'] ?? 'N/A') ?></td>
                            <td><?= $colaborador['edad'] ?? 'N/A' ?></td>
                            <td><?= htmlspecialchars($colaborador['sexo'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($colaborador['correo'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($colaborador['celular'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($colaborador['ocupacion'] ?? 'Sin asignar') ?></td>
                            <td>
                                <span class="badge <?= $activo ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $activo ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="controllers/DashboardController.php?action=ver&id=<?= $colaborador['codigo_empleado'] ?>" 
                                       class="btn btn-info btn-sm" title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="controllers/ColaboradorController.php?action=edit&id=<?= $colaborador['codigo_empleado'] ?>" 
                                       class="btn btn-primary btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($colaborador['firma_digital']): ?>
                                        <span class="firma-verde" title="Registro firmado digitalmente">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <footer class="form-footer">
            <p>© <?= date('Y') ?> iTECH Contrataciones. Todos los derechos reservados.</p>
        </footer>
    </main>

    <script>
        function buscarColaborador() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('tablaColaboradores');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                let found = false;
                const cells = row.getElementsByTagName('td');
                
                for (let j = 0; j < cells.length - 1; j++) {
                    const cell = cells[j];
                    if (cell) {
                        const textValue = cell.textContent || cell.innerText;
                        if (textValue.toLowerCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                row.style.display = found ? '' : 'none';
            }
        }

        // Buscar en tiempo real
        document.getElementById('searchInput').addEventListener('keyup', function(e) {
            buscarColaborador();
        });

        // Confirmar eliminación (si implementas)
        function confirmarEliminar(id) {
            if (confirm('¿Estás seguro de eliminar este colaborador?')) {
                window.location.href = '../controllers/ColaboradorController.php?action=delete&id=' + id;
            }
        }
    </script>
</body>
</html>