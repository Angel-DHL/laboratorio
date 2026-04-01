<?php
// notificacion-calibraciones.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluir dependencias
require '../assets/vendor/phpmailer/src/Exception.php';
require '../assets/vendor/phpmailer/src/PHPMailer.php';
require '../assets/vendor/phpmailer/src/SMTP.php';
require '../include/sqlsrv-debug.php';

// Establecer conexión (esto debería estar en tu sqlsrv-debug.php)
$con = conectarBD();

// Encabezado HTML
echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones de verificación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .badge { font-size: 0.9em; }
        h2 { color: #333; margin-bottom: 20px; }
        .card { margin-bottom: 20px; }
        .table-responsive { overflow-x: auto; }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center mb-4"><i class="fas fa-bell"></i> Notificaciones de verificación</h2>';

try {
    // 1. Verificar que la conexión exista
    if (!$con) {
        throw new Exception("Error de conexión a la base de datos");
    }
    
    // Mostrar fecha actual
    $fechaHoy = new DateTime();
    echo '<div class="alert alert-info"><strong>Fecha actual:</strong> '.$fechaHoy->format('d/m/Y H:i:s').'</div>';

    // 2. Verificar si ya se ejecutó hoy - CORRECCIÓN PRINCIPAL
    $hoy = date('Y-m-d');
    $sqlVerificacion = "SELECT COUNT(*) as count FROM NotificacionesEnviadas WHERE FechaNotificacion = ?";
    $stmtVerificacion = sqlsrv_query($con, $sqlVerificacion, array($hoy));
    
    if ($stmtVerificacion === false) {
        throw new Exception("Error al verificar notificaciones: ".print_r(sqlsrv_errors(), true));
    }
    
    $count = 0;
    if (sqlsrv_fetch($stmtVerificacion)) {
        $count = sqlsrv_get_field($stmtVerificacion, 0);
    }
    
    if ($count > 0) {
        echo '<div class="alert alert-warning">Notificaciones ya enviadas hoy</div>';
    }
    
    sqlsrv_free_stmt($stmtVerificacion);

    // 3. Obtener equipos que necesitan notificación
    $equiposPorVencer = [];
    $equiposVencidos = [];
    
    $sqlEquipos = "SELECT * FROM OperCalibraciones";
    $stmtEquipos = sqlsrv_query($con, $sqlEquipos);
    
    if ($stmtEquipos === false) {
        throw new Exception("Error al consultar equipos: ".print_r(sqlsrv_errors(), true));
    }
    
    while ($row = sqlsrv_fetch_array($stmtEquipos, SQLSRV_FETCH_ASSOC)) {
        // Fecha fija para pruebas
        $fechaPrueba = '2025-01-26 23:28:21.000';
        $fechaCalibracion =  new DateTime();
        
        $periodo = is_numeric($row['PeriodoCalibracion']) ? (int)$row['PeriodoCalibracion'] : 0;
        
        $fechaVencimiento = clone $fechaCalibracion;
        $fechaVencimiento->modify("+$periodo months");
        
        $fechaAdvertencia = clone $fechaVencimiento;
        $fechaAdvertencia->modify("-7 days");
        
        if ($fechaHoy > $fechaVencimiento) {
            $equiposVencidos[] = $row;
        } elseif ($fechaHoy >= $fechaAdvertencia && $fechaHoy <= $fechaVencimiento) {
            $equiposPorVencer[] = $row;
        }
    }
    sqlsrv_free_stmt($stmtEquipos);
    // Mostrar resumen
    echo '<div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-exclamation-triangle"></i> Equipos Vencidos</h5>
                    <p class="card-text display-4">'.count($equiposVencidos).'</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-bell"></i> Equipos por Vencer</h5>
                    <p class="card-text display-4">'.count($equiposPorVencer).'</p>
                </div>
            </div>
        </div>
    </div>';

    // Mostrar tabla detallada de equipos vencidos
    if (!empty($equiposVencidos)) {
        echo '<div class="card border-danger mb-4">
            <div class="card-header bg-danger text-white">
                <h4><i class="fas fa-exclamation-triangle"></i> Equipos con verificación Vencida</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Equipo</th>
                                <th>ID</th>
                                <th>Marca/Modelo</th>
                                <th>N° Serie</th>
                                <th>Última verificación</th>
                                <th>Vencimiento</th>
                                <th>Días Vencido</th>
                                <th>Ubicación</th>
                            </tr>
                        </thead>
                        <tbody>';
        
        $contador = 1;
        foreach ($equiposVencidos as $equipo) {
            $fechaCalibracion = new DateTime('2025-08-26 23:28:21.000'); // Fecha de prueba
            $periodo = is_numeric($equipo['PeriodoCalibracion']) ? (int)$equipo['PeriodoCalibracion'] : 0;
            $fechaVencimiento = clone $fechaCalibracion;
            $fechaVencimiento->modify("+$periodo months");
            $diasVencido = $fechaHoy->diff($fechaVencimiento)->days;
            
            echo '<tr>
                <td>'.$contador.'</td>
                <td>'.htmlspecialchars($equipo['Equipo'] ?? '').'</td>
                <td>'.htmlspecialchars($equipo['Clave'] ?? '').'</td>
                <td>'.htmlspecialchars($equipo['Marca'] ?? '').' / '.htmlspecialchars($equipo['Modelo'] ?? '').'</td>
                <td>'.htmlspecialchars($equipo['Nserie'] ?? '').'</td>
                <td>'.$fechaCalibracion->format('d/m/Y').'</td>
                <td>'.$fechaVencimiento->format('d/m/Y').'</td>
                <td><span class="badge bg-danger">'.$diasVencido.' días</span></td>
                <td>'.htmlspecialchars($equipo['Ubicacion'] ?? '').'</td>
            </tr>';
            $contador++;
        }
        
        echo '</tbody>
                    </table>
                </div>
            </div>
        </div>';
    } else {
        echo '<div class="alert alert-info">No hay equipos con verificación vencida</div>';
    }

    // Mostrar tabla detallada de equipos por vencer
    if (!empty($equiposPorVencer)) {
        echo '<div class="card border-warning mb-4">
            <div class="card-header bg-warning text-dark">
                <h4><i class="fas fa-bell"></i> Equipos por Vencer (Próximos 7 días)</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Equipo</th>
                                <th>ID</th>
                                <th>Marca/Modelo</th>
                                <th>N° Serie</th>
                                <th>Última verificación</th>
                                <th>Vencimiento</th>
                                <th>Días Restantes</th>
                                <th>Ubicación</th>
                            </tr>
                        </thead>
                        <tbody>';
        
        $contador = 1;
        foreach ($equiposPorVencer as $equipo) {
            $fechaCalibracion = new DateTime('2025-12-26 23:28:21.000'); // Fecha de prueba
            $periodo = is_numeric($equipo['PeriodoCalibracion']) ? (int)$equipo['PeriodoCalibracion'] : 0;
            $fechaVencimiento = clone $fechaCalibracion;
            $fechaVencimiento->modify("+$periodo months");
            $diasRestantes = $fechaHoy->diff($fechaVencimiento)->days;
            
            echo '<tr>
                <td>'.$contador.'</td>
                <td>'.htmlspecialchars($equipo['Equipo'] ?? '').'</td>
                <td>'.htmlspecialchars($equipo['Clave'] ?? '').'</td>
                <td>'.htmlspecialchars($equipo['Marca'] ?? '').' / '.htmlspecialchars($equipo['Modelo'] ?? '').'</td>
                <td>'.htmlspecialchars($equipo['Nserie'] ?? '').'</td>
                <td>'.$fechaCalibracion->format('d/m/Y').'</td>
                <td>'.$fechaVencimiento->format('d/m/Y').'</td>
                <td><span class="badge bg-warning text-dark">'.$diasRestantes.' días</span></td>
                <td>'.htmlspecialchars($equipo['Ubicacion'] ?? '').'</td>
            </tr>';
            $contador++;
        }
        
        echo '</tbody>
                    </table>
                </div>
            </div>
        </div>';
    } else {
        echo '<div class="alert alert-info">No hay equipos por vencer en los próximos 7 días</div>';
    }

    // Mostrar simulación de envío de correo
    if (!empty($equiposVencidos) || !empty($equiposPorVencer)) {
        echo '<div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h4><i class="fas fa-paper-plane"></i> Simulación de Envío de Notificación</h4>
            </div>
            <div class="card-body">
                <p>En producción, se enviaría un correo con esta información a:</p>
                <ul>
                    <li>responsable@empresa.com</li>
                    <li>memoayala81@gmail.com (CC)</li>
                </ul>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Total equipos vencidos:</strong> <span class="badge bg-danger">'.count($equiposVencidos).'</span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total equipos por vencer:</strong> <span class="badge bg-warning text-dark">'.count($equiposPorVencer).'</span></p>
                    </div>
                </div>
            </div>
        </div>';
    }
} catch (Exception $e) {
    echo '<div class="alert alert-danger"><strong>Error:</strong> '.$e->getMessage().'</div>';
}

// Cerrar conexión si existe
if (isset($con)) {
    sqlsrv_close($con);
}

// Footer HTML
echo '
    <footer class="mt-5 mb-3 text-muted text-center">
        <hr>
        <p>Sistema de Calibraciones - '.date('Y').'</p>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';

// Limpiar buffer
ob_end_flush();
?>