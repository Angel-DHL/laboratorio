<?php
include '../include/sqlsrv-debug.php';

// Verificar conexión
if ($con === false) {
    die("Error al conectar a la base de datos: " . print_r(sqlsrv_errors(), true));
}

// Consultas para obtener datos estadísticos con manejo de errores
$sql_totales = "SELECT 
    COUNT(*) as total_equipos,
    SUM(CASE WHEN BajaLogica = 0 THEN 1 ELSE 0 END) as activos,
    SUM(CASE WHEN BajaLogica = 1 THEN 1 ELSE 0 END) as inactivos
FROM OperCalibraciones";

$result_totales = sqlsrv_query($con, $sql_totales);
if ($result_totales === false) {
    die("Error en consulta de totales: " . print_r(sqlsrv_errors(), true));
}
$totales = sqlsrv_fetch_array($result_totales, SQLSRV_FETCH_ASSOC);

$sql_estados = "SELECT
    SUM(CASE 
        WHEN FechaUltimaMod IS NULL THEN 1 
        ELSE 0 
    END) AS pendientes,

    SUM(CASE 
        WHEN FechaUltimaMod IS NOT NULL 
             AND ISNUMERIC(PeriodoCalibracion) = 1 
             AND GETDATE() > DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod)
        THEN 1 
        ELSE 0 
    END) AS vencidos,

    SUM(CASE 
        WHEN FechaUltimaMod IS NOT NULL 
             AND ISNUMERIC(PeriodoCalibracion) = 1
             AND GETDATE() BETWEEN DATEADD(DAY, -7, DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod)) 
                               AND DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod)
        THEN 1 
        ELSE 0 
    END) AS por_vencer,

    SUM(CASE 
        WHEN FechaUltimaMod IS NOT NULL 
             AND ISNUMERIC(PeriodoCalibracion) = 1
             AND GETDATE() < DATEADD(DAY, -7, DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod))
        THEN 1 
        ELSE 0 
    END) AS calibrados
FROM OperCalibraciones
WHERE BajaLogica = 0;
";

$result_estados = sqlsrv_query($con, $sql_estados);
if ($result_estados === false) {
    die("Error en consulta de estados: " . print_r(sqlsrv_errors(), true));
}
$estados = sqlsrv_fetch_array($result_estados, SQLSRV_FETCH_ASSOC);

$sql_promedios = "SELECT 
    AVG(CAST(PeriodoCalibracion AS FLOAT)) as promedio_periodo,
    AVG(CAST(DATEDIFF(MONTH, FechaUltimaMod, GETDATE()) AS FLOAT)) as promedio_ultima_calibracion
FROM OperCalibraciones
WHERE BajaLogica = 0 AND FechaUltimaMod IS NOT NULL";

$result_promedios = sqlsrv_query($con, $sql_promedios);
if ($result_promedios === false) {
    die("Error en consulta de promedios: " . print_r(sqlsrv_errors(), true));
}
$promedios = sqlsrv_fetch_array($result_promedios, SQLSRV_FETCH_ASSOC);

$sql_proximos = "SELECT TOP 5 Equipo, Ubicacion, FechaUltimaMod, PeriodoCalibracion, 
    DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod) as FechaProximaCalibracion
FROM OperCalibraciones
WHERE BajaLogica = 0 AND FechaUltimaMod IS NOT NULL
ORDER BY DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod) ASC";

$result_proximos = sqlsrv_query($con, $sql_proximos);
if ($result_proximos === false) {
    die("Error en consulta de próximas calibraciones: " . print_r(sqlsrv_errors(), true));
}

$sql_equipos_por_area = "SELECT Ubicacion, COUNT(*) as cantidad
FROM OperCalibraciones
WHERE BajaLogica = 0
GROUP BY Ubicacion
ORDER BY cantidad DESC";

$result_equipos_area = sqlsrv_query($con, $sql_equipos_por_area);
if ($result_equipos_area === false) {
    die("Error en consulta de equipos por área: " . print_r(sqlsrv_errors(), true));
}

// Preparar datos para gráficos
$equipos_por_area_labels = [];
$equipos_por_area_data = [];

while ($row = sqlsrv_fetch_array($result_equipos_area, SQLSRV_FETCH_ASSOC)) {
    $equipos_por_area_labels[] = $row['Ubicacion'];
    $equipos_por_area_data[] = $row['cantidad'];
}
// Consulta de ubicaciones con conteo de equipos vencidos o por vencer
$sql_alerta_ubicaciones = "SELECT Ubicacion, COUNT(*) AS total_alertas
FROM OperCalibraciones
WHERE 
    BajaLogica = 0
    AND FechaUltimaMod IS NOT NULL
    AND ISNUMERIC(PeriodoCalibracion) = 1
    AND (
        GETDATE() > DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod)
        OR GETDATE() BETWEEN DATEADD(DAY, -7, DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod))
                        AND DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod)
    )
GROUP BY Ubicacion
ORDER BY Ubicacion;
";

$res_alerta_ubicaciones = sqlsrv_query($con, $sql_alerta_ubicaciones);
if ($res_alerta_ubicaciones === false) {
    die("Error en consulta de ubicaciones con alerta: " . print_r(sqlsrv_errors(), true));
}

$data_alerta_ubicaciones = [];
while ($fila_alerta = sqlsrv_fetch_array($res_alerta_ubicaciones, SQLSRV_FETCH_ASSOC)) {
    $data_alerta_ubicaciones[] = $fila_alerta;
}

$sql_estadistica_ubicaciones = "SELECT 
    Ubicacion,
    COUNT(*) AS total_equipos,

    -- Equipos vigentes (calibrados)
    SUM(
        CASE 
            WHEN FechaUltimaMod IS NOT NULL
                 AND ISNUMERIC(PeriodoCalibracion) = 1
                 AND GETDATE() < DATEADD(DAY, -7, DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod))
            THEN 1 ELSE 0
        END
    ) AS calibrados,

    -- Equipos pendientes (incluye en alerta + vencidos + sin fecha o sin periodo válido)
    SUM(
        CASE
            WHEN FechaUltimaMod IS NULL
                 OR ISNUMERIC(PeriodoCalibracion) = 0
                 OR GETDATE() >= DATEADD(DAY, -7, DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod))
            THEN 1 ELSE 0
        END
    ) AS en_alerta

FROM OperCalibraciones
WHERE BajaLogica = 0
GROUP BY Ubicacion
ORDER BY Ubicacion;

";

$res_estadistica_ubicaciones = sqlsrv_query($con, $sql_estadistica_ubicaciones);
if ($res_estadistica_ubicaciones === false) {
    die("Error en consulta de estadísticas por ubicación: " . print_r(sqlsrv_errors(), true));
}

$data_estadistica_ubicaciones = [];
while ($fila_est = sqlsrv_fetch_array($res_estadistica_ubicaciones, SQLSRV_FETCH_ASSOC)) {
    $data_estadistica_ubicaciones[] = $fila_est;
}

// ========== NUEVO: Consulta para Listado de Equipos Activos en Dashboard ==========
$sql_equipos_dash = "SELECT * FROM [dbo].[OperCalibraciones] where BajaLogica = '0' order by IdRegistro asc";
$result_equipos_dash = sqlsrv_query($con, $sql_equipos_dash);
if ($result_equipos_dash === false) {
    die("Error en consulta de equipos activos: " . print_r(sqlsrv_errors(), true));
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard de Verificaciones</title>
  <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
  <link href="../assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/libs/css/style.css">
  <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
  <link rel="stylesheet" href="../assets/vendor/charts/chartist-bundle/chartist.css">
  <link rel="stylesheet" href="../assets/vendor/charts/morris-bundle/morris.css">
  <link rel="stylesheet" href="../assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendor/charts/c3charts/c3.css">
  <link rel="stylesheet" href="../assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/dataTables.bootstrap4.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/buttons.bootstrap4.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/select.bootstrap4.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/fixedHeader.bootstrap4.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
  .card-counter {
    box-shadow: 2px 2px 10px #DADADA;
    margin: 5px;
    padding: 20px 10px;
    background-color: #fff;
    height: 100%;
    border-radius: 5px;
    transition: .3s linear all;
  }

  .card-counter:hover {
    box-shadow: 4px 4px 20px #DADADA;
    transition: .3s linear all;
  }

  .card-counter.primary {
    background-color: #007bff;
    color: #FFF;
  }

  .card-counter.success {
    background-color: #28a745;
    color: #FFF;
  }

  .card-counter.warning {
    background-color: #ffc107;
    color: #FFF;
  }

  .card-counter.danger {
    background-color: #dc3545;
    color: #FFF;
  }

  .card-counter.info {
    background-color: #17a2b8;
    color: #FFF;
  }

  .card-counter i {
    font-size: 5em;
    opacity: 0.3;
  }

  .card-counter .count-numbers {
    font-size: 32px;
    display: block;
  }

  .card-counter .count-name {
    font-style: italic;
    text-transform: capitalize;
    opacity: 0.8;
    display: block;
    font-size: 18px;
  }

  .table-responsive {
    max-height: 400px;
    overflow-y: auto;
  }

  /* ========== PROGRESS BAR ========== */
  .progress-bar-container {
    position: relative;
    background: #e9ecef;
    border-radius: 8px;
    height: 24px;
  }

  .progress-bar-fill {
    height: 100%;
    border-radius: 8px;
    transition: width 0.4s ease;
  }

  .progress-bar-text {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
  }

  /* ========== UNIFIED DATATABLES STYLES (PREVENTS MISALIGNMENT) ========== */
  table.dataTable,
  .dataTables_scrollHeadInner table.dataTable {
    width: 100% !important;
    margin-top: 15px !important;
    border-collapse: collapse !important;
  }

  /* Target both original headers and cloned visible headers */
  table.dataTable thead th,
  .dataTables_scrollHeadInner table.dataTable thead th,
  .dataTables_scrollHeadInner table thead th {
    color: white !important;
    background-color: #2c3e50 !important;
    font-weight: bold !important;
    text-align: center !important;
    padding: 12px 10px !important;
    border: 1px solid #2c3e50 !important;
    white-space: nowrap !important;
    font-size: 0.85rem !important;
    vertical-align: middle !important;
  }

  /* Target table data cells */
  table.dataTable tbody td {
    padding: 10px 8px !important;
    border: 1px solid #ddd !important;
    vertical-align: middle !important;
    font-size: 0.85rem !important;
  }

  table.dataTable tr:nth-child(even) {
    background-color: #f8f9fa !important;
  }

  table.dataTable tr:hover {
    background-color: #e9ecef !important;
  }

  /* ========== SELECTED LOCATION FILTER EFFECT ========== */
  #proximasVerifTableDash tbody tr {
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
  }
  
  #proximasVerifTableDash tbody tr:hover {
    background-color: rgba(52, 152, 219, 0.08) !important;
  }
  
  #proximasVerifTableDash tbody tr.selected-location {
    background-color: #ebf5fb !important;
    border-left: 4px solid #3498db !important;
  }
  
  #proximasVerifTableDash tbody tr.selected-location td {
    font-weight: bold !important;
    color: #2c3e50 !important;
  }

  .badge {
    display: inline-block;
    padding: 0.35em 0.65em;
    font-size: 0.75em;
    font-weight: 700;
    line-height: 1;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    vertical-align: baseline;
    border-radius: 0.25rem;
  }

  .badge-success {
    background-color: #28a745;
  }

  .badge-warning {
    background-color: #ffc107;
    color: #212529;
  }

  .badge-danger {
    background-color: #dc3545;
  }

  .badge-secondary {
    background-color: #6c757d;
  }

  .badge-info {
    background-color: #17a2b8;
  }

  .nowrap {
    white-space: nowrap;
  }
  </style>
</head>

<body style="background-color:white;">
  <div class="container-fluid mt-4">
    <h1 class="text-center mb-4"><i class="fas fa-tachometer-alt"></i> Dashboard de Verificaciones</h1>

    <!-- Sección de KPI -->
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="card-counter primary">
          <i class="fas fa-tools"></i>
          <span class="count-numbers"><?= $totales['activos'] ?></span>
          <span class="count-name">Equipos Activos</span>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card-counter success">
          <i class="fas fa-check-circle"></i>
          <span class="count-numbers"><?= $estados['calibrados'] ?></span>
          <span class="count-name">Verificados</span>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card-counter warning">
          <i class="fas fa-clock"></i>
          <span class="count-numbers"><?= $estados['pendientes'] ?></span>
          <span class="count-name">Pendientes</span>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card-counter danger">
          <i class="fas fa-exclamation-triangle"></i>
          <span class="count-numbers"><?= $estados['vencidos'] ?></span>
          <span class="count-name">Vencidos</span>
        </div>
      </div>
    </div>

    <!-- Gráficos y tablas -->
    <div class="row">
      <!-- Gráfico de estado de calibraciones -->
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <div class="card-header">
            <h5><i class="fas fa-chart-pie"></i> Estado de Verificaciones</h5>
          </div>
          <div class="card-body" height="100">
            <canvas id="estadoCalibracionesChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Gráfico de equipos por área -->
      <div class="col-md-8 mb-4">
        <div class="card h-100">
          <div class="card-header">
            <h5><i class="fas fa-chart-bar"></i> Equipos por Área</h5>
          </div>
          <div class="card-body">
            <canvas id="equiposPorAreaChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Próximas calibraciones -->
      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header">
            <h5><i class="fas fa-calendar-alt"></i> Próximas Verificaciones</h5>
          </div>
          <div class="card-body table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Equipo</th>
                  <th>Ubicación</th>
                  <th>Última Verificación</th>
                  <th>Próxima Verificación</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = sqlsrv_fetch_array($result_proximos, SQLSRV_FETCH_ASSOC)): ?>
                <tr>
                  <td><?= $row['Equipo'] ?></td>
                  <td><?= $row['Ubicacion'] ?></td>
                  <td><?= $row['FechaUltimaMod']->format('d/m/Y') ?></td>
                  <td><?= $row['FechaProximaCalibracion']->format('d/m/Y') ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Estadísticas -->
      <div class="col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-header">
            <h5><i class="fas fa-chart-line"></i> Estadísticas</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="card bg-light mb-3">
                  <div class="card-body text-center">
                    <h6 class="card-title">Periodo Promedio</h6>
                    <p class="card-text display-6"><?= round($promedios['promedio_periodo'], 1) ?> meses</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card bg-light mb-3">
                  <div class="card-body text-center">
                    <h6 class="card-title">Última Verificación</h6>
                    <p class="card-text display-6"><?= round($promedios['promedio_ultima_calibracion'], 1) ?> meses</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="alert alert-info mt-3">
              <i class="fas fa-info-circle"></i>
              <strong>Equipos inactivos:</strong> <?= $totales['inactivos'] ?>
              (<?= round($totales['inactivos'] / $totales['total_equipos'] * 100, 1) ?>%)
            </div>
            <div class="alert alert-warning">
              <i class="fas fa-exclamation-triangle"></i>
              <strong>Equipos vencidos:</strong> <?= $estados['vencidos'] ?>
              (<?= round($estados['vencidos'] / $totales['activos'] * 100, 1) ?>% de activos)
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- NUEVO: Estatus de Verificaciones por Ubicación -->
    <div class="row mt-4">
      <div class="col-md-12 mb-4">
        <div class="card">
          <h5 class="card-header"><i class="fas fa-calendar-alt"></i> Estatus de Verificaciones por Ubicación</h5>
          <div class="card-body" style="padding: 15px;">
            <div style="overflow-x: auto;">
              <table id="proximasVerifTableDash" class="display nowrap" style="width:100%">
                <thead>
                  <tr>
                    <th>Ubicación</th>
                    <th>Total Equipos</th>
                    <th>% Verificados</th>
                    <th>% En Alerta</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($data_estadistica_ubicaciones as $ubic): 
                    $total = $ubic['total_equipos'];
                    $calibrados = $ubic['calibrados'];
                    $en_alerta = $ubic['en_alerta'];
                    $porcentaje_calibrados = $total > 0 ? round(($calibrados / $total) * 100, 1) : 0;
                    $porcentaje_alerta = $total > 0 ? round(($en_alerta / $total) * 100, 1) : 0;
                  ?>
                  <tr>
                    <td><?= htmlspecialchars($ubic['Ubicacion']) ?></td>
                    <td class="text-center"><?= $total ?></td>

                    <!-- Porcentaje Calibrados -->
                    <td>
                      <div class="progress-bar-container">
                        <div class="progress-bar-fill" style="width: <?= $porcentaje_calibrados ?>%; background-color: #28a745;"></div>
                        <div class="progress-bar-text" style="color: <?= $porcentaje_calibrados > 50 ? '#fff' : '#000' ?>;">
                          <?= $porcentaje_calibrados ?>%
                        </div>
                      </div>
                    </td>

                    <!-- Porcentaje En Alerta -->
                    <td>
                      <div class="progress-bar-container">
                        <div class="progress-bar-fill" style="width: <?= $porcentaje_alerta ?>%; background-color: #dc3545;"></div>
                        <div class="progress-bar-text" style="color: <?= $porcentaje_alerta > 50 ? '#fff' : '#000' ?>;">
                          <?= $porcentaje_alerta ?>%
                        </div>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- NUEVO: Listado de Verificaciones | Equipos activos (Sin columna Opciones) -->
    <div class="row mt-4">
      <div class="col-md-12 mb-4">
        <div class="card">
          <h5 class="card-header"><i class="fa-solid fa-compass-drafting"></i> Listado de Verificaciones | Equipos activos</h5>
          <div class="card-body">
            <div class="table-responsive">
              <table id="calibracionesTableDash" class="display nowrap" style="width:100%">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Equipo</th>
                    <th>Usuario</th>
                    <th>Ubicación</th>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Num Serie</th>
                    <th>Alcance</th>
                    <th>Servicio Ext/Int</th>
                    <th>Informe de Verificación</th>
                    <th>Informe de Calibración</th>
                    <th>Periodo verificación</th>
                    <th>Fecha de verificación</th>
                    <th>Estatus</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = sqlsrv_fetch_array($result_equipos_dash, SQLSRV_FETCH_ASSOC)): ?>
                  <?php
                    // Manejo de fechas y estados
                    $fechaHoy = new DateTime();
                    $estadoBadge = '';
                    $estadoText = '';
                    
                    if (isset($row['FechaUltimaMod']) && !empty($row['FechaUltimaMod'])) {
                        try {
                            $fechaCalibracion = $row['FechaUltimaMod'] instanceof DateTime 
                                ? clone $row['FechaUltimaMod'] 
                                : new DateTime($row['FechaUltimaMod']);
                            
                            $periodo = is_numeric($row['PeriodoCalibracion']) ? (int)$row['PeriodoCalibracion'] : 0;
                            $fechaVencimiento = clone $fechaCalibracion;
                            $fechaVencimiento->modify("+$periodo months");
                            
                            $fechaAdvertencia = clone $fechaVencimiento;
                            $fechaAdvertencia->modify("-7 days");
                            
                            if ($fechaHoy > $fechaVencimiento) {
                                $estadoBadge = 'badge-danger';
                                $estadoText = '<i class="fa-solid fa-triangle-exclamation"></i> Vencido';
                            } elseif ($fechaHoy >= $fechaAdvertencia && $fechaHoy <= $fechaVencimiento) {
                                $estadoBadge = 'badge-warning';
                                $estadoText = '<i class="fa-solid fa-bell"></i> Por vencer';
                            } else {
                                $estadoBadge = 'badge-success';
                                $estadoText = '<i class="fa-regular fa-circle-check"></i> Vigente';
                            }
                        } catch (Exception $e) {
                            $estadoBadge = 'badge-secondary';
                            $estadoText = '<i class="fa-solid fa-question"></i> Fecha inválida';
                        }
                    } else {
                        $estadoBadge = 'badge-secondary';
                        $estadoText = '<i class="fa-solid fa-question"></i> Sin fecha';
                    }
                    
                    // Formatear fecha
                    $fechaFormateada = '';
                    if (isset($row['FechaUltimaMod'])) {
                        if ($row['FechaUltimaMod'] instanceof DateTime) {
                            $fechaFormateada = $row['FechaUltimaMod']->format('d/m/Y');
                        } else {
                            $fecha = date_create($row['FechaUltimaMod']);
                            $fechaFormateada = $fecha ? $fecha->format('d/m/y H:i a') : $row['FechaUltimaMod'];
                        }
                    } else {
                        $fechaFormateada = 'N/A';
                    }

                    // Servicio Ext/Int
                    $servicioTipo = isset($row['ServicioTipo']) ? $row['ServicioTipo'] : '';
                    $servicioBadge = '';
                    if ($servicioTipo === 'Externo') {
                        $servicioBadge = '<span class="badge badge-info">Externo</span>';
                    } elseif ($servicioTipo === 'Interno') {
                        $servicioBadge = '<span class="badge badge-secondary">Interno</span>';
                    } else {
                        $servicioBadge = '<span class="badge badge-secondary">Interno</span>';
                    }

                    // Informe de Calibración
                    $infCalibracionExt = isset($row['InfCalibracionExt']) ? $row['InfCalibracionExt'] : '';
                  ?>
                  <tr>
                    <td><?= $row['IdRegistro'] ?></td>
                    <td><?= htmlspecialchars($row['Equipo']) ?></td>
                    <td><?= htmlspecialchars($row['Usuario']) ?></td>
                    <td><?= htmlspecialchars($row['Ubicacion']) ?></td>
                    <td><?= htmlspecialchars($row['Clave']) ?></td>
                    <td><?= htmlspecialchars($row['Marca']) ?></td>
                    <td><?= htmlspecialchars($row['Modelo']) ?></td>
                    <td><?= htmlspecialchars($row['Nserie']) ?></td>
                    <td><?= htmlspecialchars($row['Alcance']) ?></td>
                    <td class="text-center"><?= $servicioBadge ?></td>
                    <td>
                      <?php if(!empty($row['InfCalibracion'])): ?>
                      <a href="<?= htmlspecialchars($row['InfCalibracion']) ?>" target="_blank">
                        <i class="fa-solid fa-paperclip"></i> Ver archivo
                      </a>
                      <?php else: ?>
                      <span class="text-muted">N/A</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if(!empty($infCalibracionExt)): ?>
                      <a href="<?= htmlspecialchars($infCalibracionExt) ?>" target="_blank">
                        <i class="fa-solid fa-paperclip"></i> Ver archivo
                      </a>
                      <?php else: ?>
                      <span class="text-muted">N/A</span>
                      <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['PeriodoCalibracion']) ?> Meses</td>
                    <td><?= $fechaFormateada ?></td>
                    <td><span class="badge <?= $estadoBadge ?>"><?= $estadoText ?></span></td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sección de Próximas Verificaciones movida a la pestaña de Equipos Activos -->

    <script>
    // Gráfico de estado de calibraciones
    const estadoCtx = document.getElementById('estadoCalibracionesChart').getContext('2d');
    const estadoChart = new Chart(estadoCtx, {
      type: 'doughnut',
      data: {
        labels: ['Calibrados', 'Pendientes', 'Vencidos'],
        datasets: [{
          data: [
            <?= $estados['calibrados'] ?>,
            <?= $estados['pendientes'] ?>,
            <?= $estados['vencidos'] ?>
          ],
          backgroundColor: [
            '#28a745',
            '#ffc107',
            '#dc3545'
          ],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                const value = context.raw;
                const percentage = Math.round((value / total) * 100);
                return `${context.label}: ${value} (${percentage}%)`;
              }
            }
          }
        }
      }
    });

    // Gráfico de equipos por área
    const areaCtx = document.getElementById('equiposPorAreaChart').getContext('2d');
    const areaChart = new Chart(areaCtx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($equipos_por_area_labels) ?>,
        datasets: [{
          label: 'Equipos por Área',
          data: <?= json_encode($equipos_por_area_data) ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.7)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1
            }
          }
        },
        plugins: {
          legend: {
            display: false
          }
        }
      }
    });
    </script>
</body>

<!-- Optional JavaScript -->
<!-- jQuery 3.3.1 -->
<script src="../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
<!-- Bootstrap Bundle JS -->
<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
<!-- Slimscroll JS -->
<script src="../assets/vendor/slimscroll/jquery.slimscroll.js"></script>
<!-- Main JS -->
<script src="../assets/libs/js/main-js.js"></script>
<!-- Chartist JS -->
<script src="../assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
<!-- Sparkline JS -->
<script src="../assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
<!-- Morris JS -->
<script src="../assets/vendor/charts/morris-bundle/raphael.min.js"></script>
<script src="assets/vendor/charts/morris-bundle/morris.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<!-- C3 Charts JS -->
<script src="../assets/vendor/charts/c3charts/c3.min.js"></script>
<script src="../assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
<script src="../assets/vendor/charts/c3charts/C3chartjs.js"></script>
<script></script>
<script src="../include/form-muestra.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/datatables/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="../assets/vendor/datatables/js/buttons.bootstrap4.min.js"></script>
<script src="../assets/vendor/datatables/js/data-table.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.0.4/js/dataTables.rowGroup.min.js"></script>
<script src="https://cdn.datatables.net/select/1.2.7/js/dataTables.select.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.1.5/js/dataTables.fixedHeader.min.js"></script>

  <script>
    // Inicializar DataTables para el Dashboard
    $(document).ready(function() {
      if ($.fn.DataTable) {
        // 1. Tabla de Estatus por Ubicación
        var tableProximasDash = $('#proximasVerifTableDash').DataTable({
          language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            search: "Buscar:",
            lengthMenu: "Mostrar _MENU_ registros",
            info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
            infoEmpty: "Mostrando 0 a 0 de 0 registros",
            paginate: {
              first: "Primero",
              last: "Último",
              next: "Siguiente",
              previous: "Anterior"
            }
          },
          pageLength: 10,
          lengthMenu: [5, 10, 25, 50],
          ordering: true,
          responsive: true
        });

        // 2. Tabla Detallada de Equipos Activos en el Dashboard (Replicada sin Opciones)
        var tableCalibDash = $('#calibracionesTableDash').DataTable({
          dom: '<"top"fl>rt<"bottom"ip>',
          language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            search: "Buscar:",
            lengthMenu: "Mostrar _MENU_ registros",
            info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
            infoEmpty: "Mostrando 0 a 0 de 0 registros",
            infoFiltered: "(filtrado de _MAX_ registros totales)",
            paginate: {
              first: "Primero",
              last: "Último",
              next: "Siguiente",
              previous: "Anterior"
            }
          },
          lengthChange: true,
          pageLength: 25,
          lengthMenu: [10, 25, 50, 100],
          scrollX: true,
          autoWidth: false,
          columnDefs: [
            { width: '30px',  targets: 0 },
            { width: '120px', targets: 1 },
            { width: '100px', targets: 2 },
            { width: '110px', targets: 3 },
            { width: '80px',  targets: 4 },
            { width: '80px',  targets: 5 },
            { width: '80px',  targets: 6 },
            { width: '80px',  targets: 7 },
            { width: '70px',  targets: 8 },
            { width: '90px',  targets: 9 },
            { width: '110px', targets: 10 },
            { width: '110px', targets: 11 },
            { width: '80px',  targets: 12 },
            { width: '90px',  targets: 13 },
            { width: '80px',  targets: 14 }
          ],
          initComplete: function() {
            var api = this.api();
            setTimeout(function() {
              api.columns.adjust().draw();
            }, 200);
          }
        });

        // 3. Filtrado interactivo por ubicación
        $('#proximasVerifTableDash tbody').on('click', 'tr', function() {
          var locationName = $(this).find('td').first().text().trim();
          if (!locationName) return;
          
          if ($(this).hasClass('selected-location')) {
            $(this).removeClass('selected-location');
            tableCalibDash.column(3).search('').draw();
          } else {
            $('#proximasVerifTableDash tbody tr').removeClass('selected-location');
            $(this).addClass('selected-location');
            var escapedLocation = locationName.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
            tableCalibDash.column(3).search('^' + escapedLocation + '$', true, false).draw();
          }
        });
      }
    });

    // Ajustar columnas de DataTables al cambiar el tamaño de ventana
    window.addEventListener('resize', function() {
      if (window.jQuery && jQuery.fn.dataTable) {
        jQuery.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
      }
    });
  </script>
</html>
