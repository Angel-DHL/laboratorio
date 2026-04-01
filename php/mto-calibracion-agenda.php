<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Citas de Verificaciones</title>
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
    background-color: #34495e;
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

  #example {
    width: 100% !important;
    margin-top: 20px;
    border-collapse: collapse;
  }

  #example th {
    background-color: #34495e;
    color: white;
    font-weight: bold;
    text-align: center;
    padding: 12px;
    border: 1px solid #2c3e50;
  }

  #example td {
    padding: 10px;
    border: 1px solid #ddd;
    vertical-align: middle;
  }

  #example tr:nth-child(even) {
    background-color: #f8f9fa;
  }

  #example tr:hover {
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

  .badge-info {
    background-color: #17a2b8;
  }
  </style>
</head>

<body>

  <?php
include '../include/sqlsrv.php';
session_start();

// Manejar la actualización si se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idCita'], $_POST['nuevoEstado'])) {
    $idCita = $_POST['idCita'];
    $nuevoEstado = $_POST['nuevoEstado'];

    // Actualizar el estado en la tabla
    $sqlUpd = "UPDATE OperCalibracionesCitas SET Estado = ? WHERE IdCita = ?";
    sqlsrv_query($con, $sqlUpd, [$nuevoEstado, $idCita]);

    // Mensaje opcional
    echo "<script>alert('Estado actualizado a $nuevoEstado');</script>";
}

// Consultar las citas
$sql = "SELECT IdCita, Equipo, FechaCita, HoraCita, Comentarios, FechaRegistro, Estado, Clave
        FROM OperCalibracionesCitas
        ORDER BY FechaRegistro DESC";
$stmt = sqlsrv_query($con, $sql);

$citas = [];
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $citas[] = $row;
}
?>

  <div class="card">
    <h5 class="card-header"><i class="fa-solid fa-calendar-check"></i> Mis Citas de Verificaciones</h5>
    <div class="card-body">
      <div class="table-responsive">
        <table id="example" class="display nowrap" style="width:100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Clave</th>
              <th>Equipo</th>
              <th>Fecha de Cita</th>
              <th>Hora de Cita</th>
              <th>Comentarios</th>
              <th>Estado</th>
              <th>Fecha de Solicitud</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php if(count($citas) > 0): ?>
            <?php foreach($citas as $cita): ?>
            <?php
                        // Buscar IdRegistro en OperCalibraciones según la Clave
                        $idRegistro = null;
                        if(!empty($cita['Clave'])){
                            $sqlCal = "SELECT IdRegistro FROM OperCalibraciones WHERE Clave = ?";
                            $stmtCal = sqlsrv_query($con, $sqlCal, [$cita['Clave']]);
                            if($stmtCal){
                                $rowCal = sqlsrv_fetch_array($stmtCal, SQLSRV_FETCH_ASSOC);
                                if($rowCal) $idRegistro = $rowCal['IdRegistro'];
                            }
                        }
                        
                        // Determinar clase CSS para el estado
                        $estadoClass = '';
                        switch($cita['Estado']) {
                            case 'Atendido':
                                $estadoClass = 'badge-success';
                                break;
                            case 'Sin Asistencia':
                                $estadoClass = 'badge-danger';
                                break;
                            case 'Cancelado':
                                $estadoClass = 'badge-warning';
                                break;
                            case 'En Espera':
                                $estadoClass = 'badge-info';
                                break;
                            default:
                                $estadoClass = 'badge-secondary';
                        }
                    ?>
            <tr>
              <td><?= $cita['IdCita'] ?></td>
              <td><?= htmlspecialchars($cita['Clave']) ?></td>
              <td><?= htmlspecialchars($cita['Equipo']) ?></td>
              <td>
                <?= $cita['FechaCita'] instanceof DateTime ? $cita['FechaCita']->format('d-m-Y') : $cita['FechaCita'] ?>
              </td>
              <td><?= $cita['HoraCita'] instanceof DateTime ? $cita['HoraCita']->format('H:i A') : $cita['HoraCita'] ?>
              </td>
              <td><?= htmlspecialchars($cita['Comentarios']) ?></td>
              <td><span class="badge <?= $estadoClass ?>"><?= htmlspecialchars($cita['Estado']) ?></span></td>
              <td>
                <?= $cita['FechaRegistro'] instanceof DateTime ? $cita['FechaRegistro']->format('d-m-Y H:i a') : $cita['FechaRegistro'] ?>
              </td>
              <td>
                <?php if($idRegistro): ?>
                <div class="d-flex align-items-center">
                  <!-- Botón de edición/redirección -->
                  <a href="../pages/mto-upd-calibraciones.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?= $idRegistro ?>" class="me-2">
                    <button type="button" class="btn btn-outline-danger btn-sm">
                      <i class="fa-regular fa-pen-to-square"></i>
                    </button>
                  </a>
                  <!-- Select interactivo para actualizar estado -->
                  <form method="POST" style="display:inline;">
                    <input type="hidden" name="idCita" value="<?= $cita['IdCita'] ?>">
                    <select name="nuevoEstado" class="form-control" onchange="this.form.submit()">
                      <option value="Atendido" <?= $cita['Estado'] === 'Atendido' ? 'selected' : '' ?>>Atendido</option>
                      <option value="Sin Asistencia" <?= $cita['Estado'] === 'Sin Asistencia' ? 'selected' : '' ?>>Sin
                        Asistencia</option>
                      <option value="Cancelado" <?= $cita['Estado'] === 'Cancelado' ? 'selected' : '' ?>>Cancelado
                      </option>
                      <option value="En Espera" <?= $cita['Estado'] === 'En Espera' ? 'selected' : '' ?>>En Espera
                      </option>
                      <option value="Pendiente" <?= $cita['Estado'] === 'Pendiente' ? 'selected' : '' ?>>Pendiente
                      </option>
                    </select>
                  </form>
                </div>
                <?php else: ?>
                <span class="text-muted">Sin registro</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
              <td colspan="9" class="text-center">No tienes citas registradas.</td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
  // Variable global para la instancia de DataTable
  var dataTableInstance = null;

  $(document).ready(function() {
    initializeDataTable();
  });

  function initializeDataTable() {
    // Destruir la instancia existente si hay una
    if (dataTableInstance !== null) {
      dataTableInstance.destroy();
      $('#example').empty(); // Limpiar la tabla
    }

    // Inicializar DataTable con configuración completa
    dataTableInstance = $('#example').DataTable({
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
          title: 'Citas de Verificaciones',
          exportOptions: {
            columns: ':visible'
          }
        },
        {
          extend: 'excel',
          text: '<i class="fas fa-file-excel"></i> Excel',
          title: 'Citas de Verificaciones',
          exportOptions: {
            columns: ':visible'
          }
        },
        {
          extend: 'pdf',
          text: '<i class="fas fa-file-pdf"></i> PDF',
          orientation: 'landscape',
          pageSize: 'A4',
          title: 'Citas de Verificaciones',
          exportOptions: {
            columns: ':visible'
          },
          customize: function(doc) {
            doc.defaultStyle.fontSize = 8;
            doc.styles.tableHeader.fontSize = 9;
          }
        },
        {
          extend: 'print',
          text: '<i class="fas fa-print"></i> Imprimir',
          orientation: 'landscape',
          title: 'Citas de Verificaciones',
          exportOptions: {
            columns: ':visible'
          },
          customize: function(win) {
            $(win.document.body).css('font-size', '10pt');
            $(win.document.body).find('table')
              .addClass('compact')
              .css('font-size', 'inherit');
          }
        }
      ],
      columnDefs: [{
          width: '5%',
          targets: 0
        }, // #
        {
          width: '10%',
          targets: 1
        }, // Clave
        {
          width: '15%',
          targets: 2
        }, // Equipo
        {
          width: '10%',
          targets: 3
        }, // Fecha Cita
        {
          width: '8%',
          targets: 4
        }, // Hora Cita
        {
          width: '20%',
          targets: 5
        }, // Comentarios
        {
          width: '10%',
          targets: 6
        }, // Estado
        {
          width: '12%',
          targets: 7
        }, // Fecha Solicitud
        {
          width: '10%',
          targets: 8
        } // Acción
      ],
      pageLength: 10,
      lengthMenu: [5, 10, 25, 50, 100],
      responsive: true,
      autoWidth: false,
      initComplete: function() {
        console.log('DataTable inicializado correctamente');
      }
    });

    // Añadir los botones al contenedor
    dataTableInstance.buttons().container()
      .appendTo('#example_wrapper .col-md-6:eq(0)');
  }
  </script>

</body>

</html>