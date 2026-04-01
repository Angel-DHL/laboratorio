<?php
// ====================================================================================
// PASO 1: CONEXIÓN Y CONSULTA A LA BASE DE DATOS
// ====================================================================================

// Incluir el archivo de conexión a la base de datos
include '../include/sqlsrv.php';

// NOTA IMPORTANTE:
// Asegúrate de que la variable $Administrator se inicializa correctamente antes de este punto.
// Generalmente, esto se hace al inicio de la página o en un archivo de configuración global,
// obteniendo el valor desde la sesión del usuario. Por ejemplo:
//
// session_start();
// $Administrator = $_SESSION['administrator_level'] ?? '0';
//

// Consulta para obtener todos los registros de la tabla de análisis
$sql = "SELECT * FROM [dbo].[OperAnalisisHorno] WHERE IdTipoAnalisis = '1' and IdEstatusAnalisis != '5'  ORDER BY Fecha DESC";
$result = sqlsrv_query($con, $sql);

// Manejo de errores en la consulta
if ($result === false) {
    die("Error en la consulta SQL: " . print_r(sqlsrv_errors(), true));
}
?>

<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-vial"></i> Listado de Análisis de Escorias Fusión</h5>
  <div class="card-body">
    <div class="table-responsive">
      <table id="analisisTable" class="table table-striped table-bordered" style="width:100%">
        <thead>
          <tr>
            <?php if (isset($Administrator) && $Administrator == '1'): ?>
            <th>Acciones</th>
            <?php endif; ?>
            <th>ID</th>
            <th>Fecha</th>
            <th>Técnico</th>
            <th>Ánalista</th>
            <th>Horno</th>
            <th>Turno</th>
            <th>Colada</th>
            <th>Grado</th>
            <th>Tipo</th>
            <th>CaO</th>
            <th>MgO</th>
            <th>SiO2</th>
            <th>Al2O3</th>
            <th>MnO</th>
            <th>FeO</th>
            <th>S</th>
            <th>IB3</th>
            <th>IB4</th>
            <th>Total</th>
            <th>Kg Cal Sid.</th>
            <th>Kg Cal Dol.</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)): ?>
          <?php
                        // --- Lógica de negocio para validación y formato de datos ---
                        $FeO = floatval($row['FeO'] ?? 0);
                        $S = floatval($row['S'] ?? 0);
                        $IB3 = floatval($row['IB3'] ?? 0);
                        $IB4 = floatval($row['IB4'] ?? 0);
                        $Total = floatval($row['TOTAL'] ?? 0);
                        
                        // Asignación de clases CSS según las reglas
                        $claseFeO = ($FeO <= 32) ? 'text-success' : 'text-danger';
                        $claseS = ($S < 7) ? 'text-success' : 'text-danger';
                        $claseIB3 = ($IB3 >= 1.3 && $IB3 <= 1.8) ? 'text-success' : 'text-danger';
                        $claseIB4 = ($IB4 >= 1.7 && $IB4 <= 2.5) ? 'text-success' : 'text-danger';
                        $claseTotal = ($Total <= 100) ? 'text-success' : 'text-danger';

                        // Formateo de la fecha para mejor legibilidad
                        $fechaFormateada = 'N/A';
                        if (isset($row['Fecha']) && $row['Fecha'] instanceof DateTime) {
                            $fechaFormateada = $row['Fecha']->format('d/m/Y H:i:s');
                        }
                        ?>
          <tr>
            <?php if (isset($Administrator) && $Administrator == '1'): ?>
            <td class='acciones-cell'>
              <a href='../php/mod-upd-apc-estatus-bl.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?= $row['IdRegistro'] ?>'
                class='icono-accion icono-borrar' title='Borrar'>
                <i class='fa-solid fa-trash-can'></i>
              </a>
            </td>
            <?php endif; ?>

            <td><?= $row['IdRegistro'] ?></td>
            <td><?= $fechaFormateada ?></td>
            <td><?= htmlspecialchars($row['Tecnico']) ?></td>
            <td><?= htmlspecialchars($row['NombreUsuario']) ?></td>
            <td><?= htmlspecialchars($row['HORNO']) ?></td>
            <td><?= htmlspecialchars($row['Turno']) ?></td>
            <td><?= htmlspecialchars($row['COLADA']) ?></td>
            <td><?= htmlspecialchars($row['GRADO']) ?></td>
            <td><?= htmlspecialchars($row['TipoMuestra']) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['CaO']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['MgO']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['SiO2']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['Al2O3']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['MnO']), 2)) ?></td>
            <td class="<?= $claseFeO ?> fw-bold"><?= htmlspecialchars(number_format($FeO, 2)) ?></td>
            <td class="<?= $claseS ?> fw-bold"><?= htmlspecialchars(number_format($S, 2)) ?></td>
            <td class="<?= $claseIB3 ?> fw-bold"><?= htmlspecialchars(number_format($IB3, 2)) ?></td>
            <td class="<?= $claseIB4 ?> fw-bold"><?= htmlspecialchars(number_format($IB4, 2)) ?></td>
            <td class="<?= $claseTotal ?> fw-bold"><?= htmlspecialchars(number_format($Total, 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['KgCalSiderurgica']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['KgCalDolomitica']), 2)) ?></td>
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
  // Inicialización de la tabla
  var table = $('#analisisTable').DataTable({
    // Estructura de los controles (botones, paginación, etc.)
    dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
      "<'row'<'col-sm-12'B>>" +
      "<'row'<'col-sm-12'tr>>" +
      "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
    // Configuración del idioma a español
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
    },
    // Definición de los botones de exportación
    buttons: [{
        extend: 'copy',
        text: '<i class="fas fa-copy"></i> Copiar',
        className: 'btn btn-secondary'
      },
      {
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
    // Habilitar scroll horizontal para tablas anchas
    scrollX: true,
    autoWidth: false,
    // Ordenación inicial dinámica
    order: [
      // Si el admin está activo, la columna ID es la segunda (índice 1).
      // Si no, es la primera (índice 0).
      [<?php echo (isset($Administrator) && $Administrator == '1') ? '1' : '0'; ?>, 'desc']
    ]
  });

  // Reajustar las columnas después de cada redibujado para alinear correctamente
  table.on('draw', function() {
    setTimeout(function() {
      table.columns.adjust();
    }, 100);
  });
});
</script>