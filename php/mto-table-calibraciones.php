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

  #calibracionesTable {
    width: 100% !important;
    margin-top: 20px;
    border-collapse: collapse;
  }

  #calibracionesTable th {
    color: white;
    font-weight: bold;
    text-align: center;
    padding: 12px;
    border: 1px solid #2c3e50;
  }

  #calibracionesTable td {
    padding: 10px;
    border: 1px solid #ddd;
    vertical-align: middle;
  }

  #calibracionesTable tr:nth-child(even) {
    background-color: #f8f9fa;
  }

  #calibracionesTable tr:hover {
    background-color: #e9ecef;
  }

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

  .nowrap {
    white-space: nowrap;
  }
  </style>
</head>

<body>

  <?php
  include '../include/sqlsrv.php';
  include '../include/log-data.php';

  $sql = "SELECT * FROM [dbo].[OperCalibraciones] where BajaLogica = '0' order by IdRegistro asc";
  $result = sqlsrv_query($con, $sql);
  ?>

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
              <th>SharePoint</th>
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
              <td>
                <?php if(!empty($row['InfCalibracion'])): ?>
                <a href="<?= htmlspecialchars($row['InfCalibracion']) ?>" target="_blank">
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
    $('#calibracionesTable').DataTable({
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
          exportOptions: {
            columns: ':visible'
          }
        },
        {
          extend: 'excel',
          text: '<i class="fas fa-file-excel"></i> Excel',
          title: 'Listado de Verificaciones',
          exportOptions: {
            columns: ':visible'
          }
        },
        {
          extend: 'pdf',
          text: '<i class="fas fa-file-pdf"></i> PDF',
          orientation: 'landscape',
          pageSize: 'A4',
          title: 'Listado de Verificaciones',
          exportOptions: {
            columns: ':visible'
          },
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
          exportOptions: {
            columns: ':visible'
          },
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
      responsive: true,
      scrollX: true,
      autoWidth: false,
      columnDefs: [{
          width: '3%',
          targets: 0
        }, // #
        {
          width: '10%',
          targets: 1
        }, // Equipo
        {
          width: '8%',
          targets: 2
        }, // Usuario
        {
          width: '8%',
          targets: 3
        }, // Ubicación
        {
          width: '5%',
          targets: 4
        }, // ID
        {
          width: '8%',
          targets: 5
        }, // Marca
        {
          width: '8%',
          targets: 6
        }, // Modelo
        {
          width: '8%',
          targets: 7
        }, // Num Serie
        {
          width: '8%',
          targets: 8
        }, // Alcance
        {
          width: '8%',
          targets: 9
        }, // SharePoint
        {
          width: '5%',
          targets: 10
        }, // Periodo verificación
        {
          width: '8%',
          targets: 11
        }, // Fecha verificación
        {
          width: '8%',
          targets: 12
        }, // Estatus
        {
          width: '5%',
          targets: 13
        } // Opciones
      ]
    });
  });
  </script>

</body>

</html>