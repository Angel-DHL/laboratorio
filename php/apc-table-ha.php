<?php
// ====================================================================================
// PASO 1: CONEXIÓN Y CONSULTA A LA BASE DE DATOS
// ====================================================================================

// Incluir el archivo de conexión a la base de datos
include '../include/sqlsrv.php';



// Consulta para obtener los registros de análisis de afino
$sql = "SELECT * FROM [dbo].[OperAnalisisHorno] WHERE IdTipoAnalisis = '2' and IdEstatusAnalisis != '5'  ORDER BY Fecha DESC";
$result = sqlsrv_query($con, $sql);

if ($result === false) {
    die("Error en la consulta SQL: " . print_r(sqlsrv_errors(), true));
}
?>

<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-vial"></i> Listado de Análisis de Afino</h5>
  <div class="card-body">
    <div class="table-responsive">
      <table id="analisisAfinoTable" class="table table-striped table-bordered" style="width:100%">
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
            <th>IB2</th>
            <th>IB3</th>
            <th>IB4</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)): ?>
          <?php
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
            <td><?= htmlspecialchars(number_format(floatval($row['FeO']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['S']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['IB2']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['IB3']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['IB4']), 2)) ?></td>
            <td><?= htmlspecialchars(number_format(floatval($row['TOTAL']), 2)) ?></td>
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
  // NOTA: Cambié el ID de la tabla a 'analisisAfinoTable' para evitar conflictos si ambas tablas están en la misma página.
  // Si solo hay una tabla por página, puedes dejarlo como 'analisisTable'.
  var table = $('#analisisAfinoTable').DataTable({
    dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
      "<'row'<'col-sm-12'B>>" +
      "<'row'<'col-sm-12'tr>>" +
      "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
    },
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
    scrollX: true,
    autoWidth: false,
    order: [
      // Ordenación inicial dinámica que se ajusta si la columna de acciones existe o no
      [<?php echo (isset($Administrator) && $Administrator == '1') ? '1' : '0'; ?>, 'desc']
    ]
  });

  table.on('draw', function() {
    setTimeout(function() {
      table.columns.adjust();
    }, 100);
  });
});
</script>