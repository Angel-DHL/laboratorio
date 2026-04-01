<?php
// ====================================================================================
// PASO 1: CONEXIÓN Y LÓGICA PHP
// ====================================================================================

include '../include/sqlsrv.php';

// NOTA IMPORTANTE:
// Asegúrate de que la variable $Administrator se inicializa correctamente.
// Ejemplo: $Administrator = $_SESSION['administrator_level'] ?? '0';

// Función para el formato condicional de las celdas
function obtenerEstiloCelda($valor, $tipo) {
    if ($valor === null || $valor === '') { return 'style="background-color: #f0f0f0; color: #a0a0a0; text-align: center;"'; }
    $colorVerde = '#90EE90'; $colorAmarillo = '#FFFF99'; $colorRojo = '#F08080';
    $bgColor = 'transparent';
    
    switch ($tipo) {
        case 'fusion':
        case 'afino':
        case 'fluorita':
        case 'silo6':
            if ($valor <= 1) { $bgColor = $colorVerde; }
            elseif ($valor > 1 && $valor <= 1.09) { $bgColor = $colorAmarillo; }
            elseif ($valor > 1.09) { $bgColor = $colorRojo; }
            break;
        case 'pxc':
            if ($valor <= 3.49) { $bgColor = $colorVerde; } 
            elseif ($valor >= 3.5 && $valor <= 4) { $bgColor = $colorAmarillo; }
            elseif ($valor >= 4.01) { $bgColor = $colorRojo; }
            break;
    }
    return "style=\"background-color: {$bgColor}; text-align: center;\"";
}

// Consulta a la base de datos
$sql = "SELECT * FROM [dbo].[OperHumedadCales] WHERE IdEstatusAnalisis != '5' ORDER BY ID DESC";
$result = sqlsrv_query($con, $sql);

if ($result === false) {
    die("Error en la consulta SQL: " . print_r(sqlsrv_errors(), true));
}
?>

<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-table-list"></i> Listado de Humedad y PXC en Cales</h5>
  <div class="card-body">
    <div class="table-responsive">
      <table id="humedadTable" class="table table-striped table-bordered" style="width:100%">
        <thead class="text-center">
          <tr>
            <?php if (isset($Administrator) && $Administrator == '1'): ?>
            <th rowspan="3" style="vertical-align: middle;">Acciones</th>
            <?php endif; ?>
            <th rowspan="3" style="vertical-align: middle;">ID</th>
            <th rowspan="3" style="vertical-align: middle;">Fecha</th>
            <th rowspan="3" style="vertical-align: middle;">Usuario</th>
            <th rowspan="3" style="vertical-align: middle;">Día</th>
            <th rowspan="3" style="vertical-align: middle;">Hora</th>
            <th rowspan="3" style="vertical-align: middle;">Turno</th>
            <th colspan="8" style="background-color: #E0E0E0;">SILOS HORNOS DE FUSIÓN</th>
            <th colspan="3" style="background-color: #D6EAF8;">SILOS HORNO DE AFINO</th>
            <th colspan="1" style="background-color: #E0E0E0;">Silo 5<br><small>(Fluorita)</small></th>
            <th colspan="1" style="background-color: #E0E0E0;">Silo 15<br><small>(Fluorita)</small></th>
          </tr>
          <tr>
            <th colspan="2">Silo 1<br><small>(Cal siderúrgica)</small></th>
            <th colspan="2">Silo 2<br><small>(Cal siderúrgica)</small></th>
            <th colspan="2">Silo 3<br><small>(Cal dolomitica)</small></th>
            <th colspan="2">Silo 4<br><small>(Cal dolomitica)</small></th>
            <th colspan="2">Silo 11<br><small>(Cal siderúrgica)</small></th>
            <th colspan="1">Silo 6<br><small>(Carbón recarburante)</small></th>
            <th rowspan="2" style="vertical-align: middle;">% Hum</th>
            <th rowspan="2" style="vertical-align: middle;">% Hum</th>
          </tr>
          <tr>
            <th>% Hum</th>
            <th>% PXC</th>
            <th>% Hum</th>
            <th>% PXC</th>
            <th>% Hum</th>
            <th>% PXC</th>
            <th>% Hum</th>
            <th>% PXC</th>
            <th>% Hum</th>
            <th>% PXC</th>
            <th>% Hum</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)): ?>
          <tr>
            <?php if (isset($Administrator) && $Administrator == '1'): ?>
            <td class='acciones-cell' style="text-align: center; vertical-align: middle;">
              <a href='../php/mod-upd-cal-estatus-bl.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?= $row['ID'] ?>'
                class='icono-accion icono-borrar' title='Borrar'>
                <i class='fa-solid fa-trash-can'></i>
              </a>
            </td>
            <?php endif; ?>

            <td><?= $row['ID'] ?></td>
            <td><?= ($row['FechaRegistro']) ? $row['FechaRegistro']->format('d/m/Y H:i:s') : 'N/A' ?></td>
            <td><?= htmlspecialchars($row['UsuarioRegistra']) ?></td>
            <td><?= htmlspecialchars($row['Dia']) ?></td>
            <td><?= ($row['HoraMuestreo']) ? $row['HoraMuestreo']->format('H:i') : 'N/A' ?></td>
            <td><?= htmlspecialchars($row['Turno']) ?></td>
            <td <?= obtenerEstiloCelda($row['Silo1_CalSiderurgica'], 'fusion') ?>>
              <?= ($row['Silo1_CalSiderurgica'] !== null) ? number_format($row['Silo1_CalSiderurgica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['PXC_Silo1_CalSiderurgica'], 'pxc') ?>>
              <?= ($row['PXC_Silo1_CalSiderurgica'] !== null) ? number_format($row['PXC_Silo1_CalSiderurgica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['Silo2_CalSiderurgica'], 'fusion') ?>>
              <?= ($row['Silo2_CalSiderurgica'] !== null) ? number_format($row['Silo2_CalSiderurgica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['PXC_Silo2_CalSiderurgica'], 'pxc') ?>>
              <?= ($row['PXC_Silo2_CalSiderurgica'] !== null) ? number_format($row['PXC_Silo2_CalSiderurgica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['Silo3_CalDolomitica'], 'fusion') ?>>
              <?= ($row['Silo3_CalDolomitica'] !== null) ? number_format($row['Silo3_CalDolomitica'], 2) : 'N/A' ?></td>
            <td <?= obtenerEstiloCelda($row['PXC_Silo3_CalDolomitica'], 'pxc') ?>>
              <?= ($row['PXC_Silo3_CalDolomitica'] !== null) ? number_format($row['PXC_Silo3_CalDolomitica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['Silo4_CalDolomitica'], 'fusion') ?>>
              <?= ($row['Silo4_CalDolomitica'] !== null) ? number_format($row['Silo4_CalDolomitica'], 2) : 'N/A' ?></td>
            <td <?= obtenerEstiloCelda($row['PXC_Silo4_CalDolomitica'], 'pxc') ?>>
              <?= ($row['PXC_Silo4_CalDolomitica'] !== null) ? number_format($row['PXC_Silo4_CalDolomitica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['Silo11_CalSiderurgica'], 'afino') ?>>
              <?= ($row['Silo11_CalSiderurgica'] !== null) ? number_format($row['Silo11_CalSiderurgica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['PXC_Silo11_CalSiderurgica'], 'pxc') ?>>
              <?= ($row['PXC_Silo11_CalSiderurgica'] !== null) ? number_format($row['PXC_Silo11_CalSiderurgica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['Silo6_CarbonRecarburante'], 'silo6') ?>>
              <?= ($row['Silo6_CarbonRecarburante'] !== null) ? number_format($row['Silo6_CarbonRecarburante'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['Silo5_FluoritaMetalurgica'], 'fluorita') ?>>
              <?= ($row['Silo5_FluoritaMetalurgica'] !== null) ? number_format($row['Silo5_FluoritaMetalurgica'], 2) : 'N/A' ?>
            </td>
            <td <?= obtenerEstiloCelda($row['Silo15_FluoritaMetalurgica'], 'fluorita') ?>>
              <?= ($row['Silo15_FluoritaMetalurgica'] !== null) ? number_format($row['Silo15_FluoritaMetalurgica'], 2) : 'N/A' ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
  var table = $('#humedadTable').DataTable({
    dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
      "<'row'<'col-sm-12'B>>" +
      "<'row'<'col-sm-12'tr>>" +
      "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
    },
    buttons: [{
        extend: 'excel',
        text: '<i class="fas fa-file-excel"></i> Excel',
        className: 'btn btn-success'
      },
      {
        extend: 'pdf',
        text: '<i class="fas fa-file-pdf"></i> PDF',
        className: 'btn btn-danger',
        orientation: 'landscape'
      },
      {
        extend: 'print',
        text: '<i class="fas fa-print"></i> Imprimir',
        className: 'btn btn-info'
      }
    ],
    scrollX: true,
    autoWidth: false,
    order: [
      [<?php echo (isset($Administrator) && $Administrator == '1') ? '1' : '0'; ?>, 'desc']
    ]
  });

  table.on('draw', function() {
    setTimeout(function() {
      table.columns.adjust();
    }, 100);
  });

  $(window).on('resize', function() {
    table.columns.adjust();
  });
});
</script>