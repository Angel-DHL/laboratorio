<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Listado de Calibraciones</title>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
  <style>
  /* ========== CARD STYLES ========== */
  .card {
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
  }

  .card-header {
    color: white;
    padding: 15px 20px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
    font-size: 1.2rem;
    font-weight: bold;
  }

  .card-header i {
    margin-right: 10px;
  }

  .card-body {
    padding: 20px;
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
  #proximasVerifTable tbody tr {
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
  }
  
  #proximasVerifTable tbody tr:hover {
    background-color: rgba(52, 152, 219, 0.08) !important; /* sutil tono azul al pasar el mouse */
  }
  
  #proximasVerifTable tbody tr.selected-location {
    background-color: #ebf5fb !important; /* fondo azul claro premium */
    border-left: 4px solid #3498db !important; /* indicador visual lateral */
  }
  
  #proximasVerifTable tbody tr.selected-location td {
    font-weight: bold !important;
    color: #2c3e50 !important;
  }

  /* ========== PRÓXIMAS VERIFICACIONES TABLE ========== */
  #proximasVerifTable {
    width: 100% !important;
    border-collapse: collapse;
  }

  /* ========== BUTTON STYLES ========== */
  .btn-filter {
    background-color: #28B463;
    color: white;
    cursor: pointer;
    padding: 5px 15px;
    border: none;
    border-radius: 4px;
  }

  .btn-filter:hover {
    background-color: #239B56;
  }

  .dt-buttons {
    margin-bottom: 15px;
  }

  .dt-buttons .dt-button {
    background-color: #3498db;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 5px 15px;
    margin-right: 5px;
    cursor: pointer;
  }

  .dt-buttons .dt-button:hover {
    background-color: #2980b9;
  }

  .dataTables_wrapper .dataTables_info {
    padding-top: 15px !important;
  }

  .btn-outline-danger {
    border-color: #e74c3c;
    color: #e74c3c;
  }

  .btn-outline-danger:hover {
    background-color: #e74c3c;
    color: white;
  }

  .btn-outline-success {
    border-color: #28a745;
    color: #28a745;
  }

  .btn-outline-success:hover {
    background-color: #28a745;
    color: white;
  }

  .form-control {
    padding: 5px 10px;
    border-radius: 4px;
    border: 1px solid #ddd;
    width: 150px;
  }

  .text-muted {
    color: #6c757d !important;
  }

  .text-center {
    text-align: center !important;
  }

  .table-responsive {
    overflow-x: auto;
    min-height: 600px;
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
  </style>
</head>

<body>

  <?php
  include '../include/sqlsrv.php';
  include '../include/log-data.php';

  // ========== CONSULTA: Equipos Activos ==========
  $sql = "SELECT * FROM [dbo].[OperCalibraciones] where BajaLogica = '0' order by IdRegistro asc";
  $result = sqlsrv_query($con, $sql);

  // ========== CONSULTA: Estadísticas por Ubicación (Próximas Verificaciones) ==========
  $sql_estadistica_ubicaciones = "SELECT 
    Ubicacion,
    COUNT(*) AS total_equipos,
    SUM(
        CASE 
            WHEN FechaUltimaMod IS NOT NULL
                 AND ISNUMERIC(PeriodoCalibracion) = 1
                 AND GETDATE() < DATEADD(DAY, -7, DATEADD(MONTH, CAST(PeriodoCalibracion AS INT), FechaUltimaMod))
            THEN 1 ELSE 0
        END
    ) AS calibrados,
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
  ORDER BY Ubicacion";

  $res_estadistica_ubicaciones = sqlsrv_query($con, $sql_estadistica_ubicaciones);
  $data_estadistica_ubicaciones = [];
  if ($res_estadistica_ubicaciones !== false) {
      while ($fila_est = sqlsrv_fetch_array($res_estadistica_ubicaciones, SQLSRV_FETCH_ASSOC)) {
          $data_estadistica_ubicaciones[] = $fila_est;
      }
  }
  ?>

  <!-- ========== SECCIÓN: Próximas Verificaciones (movida desde Dashboard) ========== -->
  <div class="card" style="margin-bottom: 25px;">
    <h5 class="card-header"><i class="fas fa-calendar-alt"></i> Próximas Verificaciones</h5>
    <div class="card-body" style="padding: 15px;">
      <div style="overflow-x: auto;">
        <table id="proximasVerifTable" class="display nowrap" style="width:100%">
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

  <!-- ========== SECCIÓN: Listado de Equipos Activos ========== -->
  <div class="card">
    <h5 class="card-header"><i class="fa-solid fa-compass-drafting"></i> Listado de Verificaciones | Equipos activos</h5>
    <div class="card-body">
      <div class="table-responsive">
        <table id="calibracionesTable" class="display nowrap" style="width:100%">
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
              <th>Opciones</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = sqlsrv_fetch_array($result)): ?>
            <?php
              // Manejo de fechas y estados
              $fechaHoy = new DateTime();
              $estadoBadge = '';
              $estadoText = '';
              $mostrarBotonCorreo = false;
              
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
                          $mostrarBotonCorreo = true;
                      } elseif ($fechaHoy >= $fechaAdvertencia && $fechaHoy <= $fechaVencimiento) {
                          $estadoBadge = 'badge-warning';
                          $estadoText = '<i class="fa-solid fa-bell"></i> Por vencer';
                          $mostrarBotonCorreo = true;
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

              // Informe de Calibración (nuevo campo)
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
              <td class="nowrap">
                <a href="../pages/mto-upd-calibraciones.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?= $row['IdRegistro'] ?>">
                  <button type="button" class="btn btn-outline-danger btn-sm">
                    <i class="fa-regular fa-pen-to-square"></i>
                  </button>
                </a>
                <?php if($mostrarBotonCorreo): ?>
                <a href="../php/mto-mails-calibraciones-alerta.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?= $row['IdRegistro'] ?>">
                  <button type="button" class="btn btn-outline-success btn-sm">
                    <i class="fa-regular fa-envelope"></i>
                  </button>
                </a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
  $(document).ready(function() {
    // ========== DataTable: Próximas Verificaciones ==========
    var tableProximas = $('#proximasVerifTable').DataTable({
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

    // ========== DataTable: Equipos Activos ==========
    var tableCalib = $('#calibracionesTable').DataTable({
      dom: '<"top"Bfl>rt<"bottom"ip>',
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
      buttons: [{
          extend: 'copy',
          text: '<i class="fas fa-copy"></i> Copiar',
          title: 'Listado de Verificaciones',
          exportOptions: { columns: ':visible' }
        },
        {
          extend: 'excel',
          text: '<i class="fas fa-file-excel"></i> Excel',
          title: 'Listado de Verificaciones',
          exportOptions: { columns: ':visible' }
        },
        {
          extend: 'pdf',
          text: '<i class="fas fa-file-pdf"></i> PDF',
          orientation: 'landscape',
          pageSize: 'A4',
          title: 'Listado de Verificaciones',
          exportOptions: { columns: ':visible' },
          customize: function(doc) {
            doc.defaultStyle.fontSize = 7;
            doc.styles.tableHeader.fontSize = 8;
          }
        },
        {
          extend: 'print',
          text: '<i class="fas fa-print"></i> Imprimir',
          orientation: 'landscape',
          title: 'Listado de Verificaciones',
          exportOptions: { columns: ':visible' },
          customize: function(win) {
            $(win.document.body).css('font-size', '8pt');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          }
        }
      ],
      pageLength: 10,
      lengthMenu: [5, 10, 25, 50, 100],
      scrollX: true,
      autoWidth: false,
      columnDefs: [
        { width: '30px',  targets: 0 },  // #
        { width: '120px', targets: 1 },  // Equipo
        { width: '100px', targets: 2 },  // Usuario
        { width: '110px', targets: 3 },  // Ubicación
        { width: '80px',  targets: 4 },  // ID
        { width: '80px',  targets: 5 },  // Marca
        { width: '80px',  targets: 6 },  // Modelo
        { width: '80px',  targets: 7 },  // Num Serie
        { width: '70px',  targets: 8 },  // Alcance
        { width: '90px',  targets: 9 },  // Servicio Ext/Int
        { width: '110px', targets: 10 }, // Informe de Verificación
        { width: '110px', targets: 11 }, // Informe de Calibración
        { width: '80px',  targets: 12 }, // Periodo verificación
        { width: '90px',  targets: 13 }, // Fecha verificación
        { width: '80px',  targets: 14 }, // Estatus
        { width: '70px',  targets: 15 }  // Opciones
      ],
      initComplete: function() {
        var api = this.api();
        // Forzar recalculo de anchos para alinear encabezados
        setTimeout(function() {
          api.columns.adjust().draw();
        }, 200);
      }
    });

    // ========== EVENTO: Filtrado interactivo por ubicación ==========
    $('#proximasVerifTable tbody').on('click', 'tr', function() {
      var rowData = tableProximas.row(this).data();
      if (!rowData) return;
      
      // La primera celda (índice 0) tiene el texto de la ubicación.
      // Extraemos el texto limpio de forma segura (sin etiquetas HTML)
      var tempDiv = document.createElement('div');
      tempDiv.innerHTML = rowData[0];
      var locationName = (tempDiv.textContent || tempDiv.innerText || "").trim();
      
      if ($(this).hasClass('selected-location')) {
        // Si ya estaba seleccionado, deseleccionar y limpiar filtro en la tabla de abajo
        $(this).removeClass('selected-location');
        tableCalib.column(3).search('').draw();
      } else {
        // Deseleccionar cualquier otra fila anterior
        $('#proximasVerifTable tbody tr').removeClass('selected-location');
        // Seleccionar la fila actual
        $(this).addClass('selected-location');
        // Filtrar la columna de Ubicación (índice 3) con coincidencia exacta
        var escapedLocation = locationName.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
        tableCalib.column(3).search('^' + escapedLocation + '$', true, false).draw();
      }
    });

    // ========== DUAL TAB SWITCH CORRECTION (VANILLA + JQUERY) ==========
    // Escuchar cambios de pestañas usando jQuery
    $(document).on('shown.bs.tab', 'a[data-toggle="tab"]', function(e) {
      setTimeout(function() {
        if ($.fn.dataTable) {
          $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        }
      }, 100);
    });

    // Detector alternativo en Vanilla JS puro (por si jQuery se sobrescribe al cargar el layout)
    document.querySelectorAll('a[data-toggle="tab"]').forEach(function(tabLink) {
      tabLink.addEventListener('click', function() {
        setTimeout(function() {
          if (window.jQuery && jQuery.fn.dataTable) {
            jQuery.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
          }
        }, 200);
      });
    });

    // Ajustar cuando se redimensione la ventana
    window.addEventListener('resize', function() {
      if (window.jQuery && jQuery.fn.dataTable) {
        jQuery.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
      }
    });
  });
  </script>

</body>

</html>