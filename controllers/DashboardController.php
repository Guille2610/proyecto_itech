<?php
require_once __DIR__ . '/../models/DashboardModel.php';
require_once __DIR__ . '/../config/Database.php';

class DashboardController
{
    public function index()
    {
        $colaboradores = DashboardModel::getColaboradoresConPerfiles();
        $estadisticas = DashboardModel::getEstadisticas();

        require_once __DIR__ . '/../index.php';
    }

    public function buscar()
    {
        $termino = $_GET['q'] ?? '';
        $colaboradores = DashboardModel::buscarColaboradores($termino);
        
        header('Content-Type: application/json');
        echo json_encode($colaboradores);
        exit;
    }

    public function ver($codigoEmpleado)
    {
        $colaborador = DashboardModel::getColaboradorById($codigoEmpleado);
        
        if (!$colaborador) {
            header('Location: ../index.php?error=Colaborador no encontrado');
            exit;
        }

        require_once __DIR__ . '/../views/ver.php';
    }
}

// Router simple
if (isset($_GET['action'])) {
    $controller = new DashboardController();
    
    switch ($_GET['action']) {
        case 'buscar':
            $controller->buscar();
            break;
        case 'ver':
            $controller->ver($_GET['id'] ?? 0);
            break;
        default:
            $controller->index();
            break;
    }
} else {
    $controller = new DashboardController();
    $controller->index();
}