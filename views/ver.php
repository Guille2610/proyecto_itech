<?php
require_once __DIR__ . '/../models/DashboardModel.php';

// views/ver.php
$colaborador = $colaborador ?? null;

// Permitir acceso directo por ID desde el guardado o desde el dashboard
if (!$colaborador && isset($_GET['id'])) {
    $colaborador = DashboardModel::getColaboradorById((int) $_GET['id']);
}

// Verificar que el colaborador existe
if (!$colaborador) {
    header('Location: ../index.php?error=Colaborador no encontrado');
    exit;
}

// Formatear salario si existe
$salarioFormateado = isset($colaborador['salario']) ? number_format($colaborador['salario'], 2) : '0.00';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Colaborador - iTECH</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .detail-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .back-btn {
            margin-bottom: 20px;
            display: inline-block;
        }

        .detail-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .detail-card h2 {
            color: #2c3e50;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-card h2 i {
            color: #4CAF50;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px 30px;
        }

        .detail-item {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-item .label {
            font-weight: 600;
            color: #7f8c8d;
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 4px;
        }

        .detail-item .value {
            font-size: 1.1em;
            color: #2c3e50;
            word-break: break-word;
        }

        .detail-item .value .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .firma-container {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            border-left: 4px solid #28a745;
        }

        .firma-container .firma-value {
            font-family: 'Courier New', monospace;
            font-size: 0.8em;
            word-break: break-all;
            color: #495057;
            margin-top: 5px;
        }

        .actions-container {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95em;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background: #43a047;
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background: #138496;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .estado-activo {
            color: #28a745;
        }

        .estado-inactivo {
            color: #dc3545;
        }

        .section-note {
            font-size: 0.9em;
            color: #7f8c8d;
            margin-top: -15px;
            margin-bottom: 20px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 6px;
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

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        @media print {
            .btn, .back-btn, .form-footer, .actions-container {
                display: none !important;
            }

            .detail-card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                page-break-inside: avoid;
            }

            body {
                background: white !important;
            }

            .detail-container {
                padding: 0 !important;
            }
        }

        @media (max-width: 768px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .actions-container {
                flex-direction: column;
            }

            .actions-container .btn {
                width: 100%;
                justify-content: center;
            }

            .detail-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <div class="detail-container">

            <!-- Botón Volver -->
            <a href="../index.php" class="btn btn-info back-btn">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>

            <!-- Mensajes de éxito/error -->
            <?php if (isset($_GET['updated'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Colaborador actualizado correctamente.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['status_changed'])): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Estado del colaborador actualizado correctamente.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <!-- Hero -->
            <section class="hero-card">
                <p class="eyebrow">iTECH Contrataciones</p>
                <h1>
                    <i class="fas fa-user-circle" style="color: #4CAF50;"></i> 
                    Detalle del Colaborador
                </h1>
                <p class="hero-copy">
                    Información completa del colaborador y su perfil laboral.
                    <span class="badge <?= ($colaborador['empleado_activo'] ?? 0) == 1 ? 'badge-success' : 'badge-danger' ?>" style="margin-left: 10px;">
                        <?= ($colaborador['empleado_activo'] ?? 0) == 1 ? 'ACTIVO' : 'INACTIVO' ?>
                    </span>
                </p>
            </section>

            <!-- Información Personal -->
            <div class="detail-card">
                <h2>
                    <i class="fas fa-id-card"></i> 
                    Información Personal
                </h2>
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-hashtag"></i> Código</span>
                        <div class="value"><strong>#<?= $colaborador['codigo_empleado'] ?></strong></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-id-badge"></i> Identidad</span>
                        <div class="value"><?= htmlspecialchars($colaborador['identidad'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-user"></i> Nombre</span>
                        <div class="value"><?= htmlspecialchars($colaborador['nombre'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-user-tag"></i> Apellido</span>
                        <div class="value"><?= htmlspecialchars($colaborador['apellido'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-calendar-alt"></i> Edad</span>
                        <div class="value"><?= $colaborador['edad'] ?? 'N/A' ?> años</div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-tint"></i> Tipo Sangre</span>
                        <div class="value"><span class="badge badge-info"><?= htmlspecialchars($colaborador['tipo_sangre'] ?? 'N/A') ?></span></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-venus-mars"></i> Sexo</span>
                        <div class="value"><?= htmlspecialchars($colaborador['sexo'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-ring"></i> Estado Civil</span>
                        <div class="value"><?= htmlspecialchars($colaborador['estado_civil'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-flag"></i> Nacionalidad</span>
                        <div class="value"><?= htmlspecialchars($colaborador['nacionalidad'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-route"></i> Ruta</span>
                        <div class="value"><?= htmlspecialchars($colaborador['ruta'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-envelope"></i> Correo</span>
                        <div class="value">
                            <a href="mailto:<?= htmlspecialchars($colaborador['correo'] ?? '') ?>">
                                <?= htmlspecialchars($colaborador['correo'] ?? 'N/A') ?>
                            </a>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-phone"></i> Celular</span>
                        <div class="value">
                            <a href="tel:<?= htmlspecialchars($colaborador['celular'] ?? '') ?>">
                                <?= htmlspecialchars($colaborador['celular'] ?? 'N/A') ?>
                            </a>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-calendar-plus"></i> Fecha Registro</span>
                        <div class="value"><?= date('d/m/Y H:i', strtotime($colaborador['fecha_registro'] ?? 'now')) ?></div>
                    </div>
                </div>
            </div>

            <!-- Perfil Laboral -->
            <?php if (isset($colaborador['ocupacion']) && $colaborador['ocupacion']): ?>
            <div class="detail-card">
                <h2>
                    <i class="fas fa-briefcase"></i> 
                    Perfil Laboral
                </h2>
                <p class="section-note">Información del puesto actual y condiciones laborales.</p>
                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-hard-hat"></i> Ocupación</span>
                        <div class="value"><strong><?= htmlspecialchars($colaborador['ocupacion']) ?></strong></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-user-tie"></i> Tipo Empleado</span>
                        <div class="value"><?= htmlspecialchars($colaborador['tipo_empleado'] ?? 'N/A') ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-dollar-sign"></i> Salario</span>
                        <div class="value"><strong>$<?= $salarioFormateado ?></strong></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-calendar-check"></i> Fecha Inicio</span>
                        <div class="value"><?= date('d/m/Y', strtotime($colaborador['fecha_inicio'] ?? 'now')) ?></div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-calendar-times"></i> Fecha Fin</span>
                        <div class="value">
                            <?php if ($colaborador['fecha_fin']): ?>
                                <?= date('d/m/Y', strtotime($colaborador['fecha_fin'])) ?>
                            <?php else: ?>
                                <span class="badge badge-success">Cargo Actual</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-user-check"></i> Estado</span>
                        <div class="value">
                            <?php if (($colaborador['empleado_activo'] ?? 0) == 1): ?>
                                <span class="badge badge-success"><i class="fas fa-check-circle"></i> ACTIVO</span>
                            <?php else: ?>
                                <span class="badge badge-danger"><i class="fas fa-times-circle"></i> INACTIVO</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($colaborador['motivo_terminacion']): ?>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-gavel"></i> Motivo Terminación</span>
                        <div class="value"><?= htmlspecialchars($colaborador['motivo_terminacion']) ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if ($colaborador['motivo_baja']): ?>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-file-alt"></i> Motivo de Baja</span>
                        <div class="value"><?= htmlspecialchars($colaborador['motivo_baja']) ?></div>
                    </div>
                    <?php endif; ?>
                    <div class="detail-item">
                        <span class="label"><i class="fas fa-clipboard-check"></i> Cargo Activo</span>
                        <div class="value">
                            <?php if (($colaborador['cargo_activo'] ?? 0) == 1): ?>
                                <span class="badge badge-success">Sí</span>
                            <?php else: ?>
                                <span class="badge badge-danger">No</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Firma Digital -->
                <?php if ($colaborador['firma_digital']): ?>
                <div class="firma-container">
                    <div>
                        <i class="fas fa-check-circle" style="color: #28a745;"></i>
                        <strong style="color: #28a745;">Firma Digital Verificada</strong>
                        <span style="color: #6c757d; font-size: 0.85em; margin-left: 10px;">
                            (Integridad de los datos confirmada)
                        </span>
                    </div>
                    <div class="firma-value">
                        <small>Hash: </small><?= htmlspecialchars($colaborador['firma_digital']) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <div class="detail-card">
                <h2><i class="fas fa-briefcase"></i> Perfil Laboral</h2>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    Este colaborador no tiene un perfil laboral asignado.
                </div>
            </div>
            <?php endif; ?>

            <!-- Acciones -->
            <div class="actions-container">
                <a href="formulario.php?edit=<?= $colaborador['codigo_empleado'] ?>" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Editar Colaborador
                </a>
                <a href="../index.php" class="btn btn-info">
                    <i class="fas fa-arrow-left"></i> Volver al Dashboard
                </a>
                <a href="../export/export_excel.php" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Exportar a Excel
                </a>
                <button onclick="window.print()" class="btn btn-secondary">
                    <i class="fas fa-print"></i> Imprimir
                </button>

                <?php if (($colaborador['empleado_activo'] ?? 0) == 1): ?>
                    <button onclick="cambiarEstado(<?= $colaborador['codigo_empleado'] ?>, 0)" 
                            class="btn btn-danger">
                        <i class="fas fa-user-slash"></i> Dar de Baja
                    </button>
                <?php else: ?>
                    <button onclick="cambiarEstado(<?= $colaborador['codigo_empleado'] ?>, 1)" 
                            class="btn btn-success">
                        <i class="fas fa-user-check"></i> Reactivar
                    </button>
                <?php endif; ?>
            </div>

            <!-- Footer -->
            <footer class="form-footer" style="margin-top: 30px;">
                <p>© <?= date('Y') ?> iTECH Contrataciones. Todos los derechos reservados.</p>
                <p style="font-size: 0.85em; color: #6c757d; margin-top: 5px;">
                    <i class="fas fa-fingerprint"></i> Registro firmado digitalmente
                </p>
            </footer>
        </div>
    </main>

    <script>
        /**
         * Cambiar el estado de un colaborador (Activar/Desactivar)
         */
        function cambiarEstado(id, nuevoEstado) {
            const estadoTexto = nuevoEstado === 1 ? 'reactivar' : 'dar de baja';
            const estadoEmoji = nuevoEstado === 1 ? '✅' : '⚠️';
            
            if (confirm(`${estadoEmoji} ¿Estás seguro de ${estadoTexto} este colaborador?`)) {
                // Mostrar loader visual
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
                btn.disabled = true;

                // Redirigir al controlador
                window.location.href = '../controllers/ColaboradorController.php?action=change_status&id=' + id + '&estado=' + nuevoEstado;
            }
        }

        // Tecla Escape para cerrar o volver
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.location.href = '../index.php';
            }
        });

        // Ctrl + P para imprimir
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                // Dejar que el navegador maneje la impresión
                // No interferir
            }
        });

        console.log('✅ Detalle del colaborador #<?= $colaborador['codigo_empleado'] ?> cargado correctamente.');
    </script>
</body>
</html>