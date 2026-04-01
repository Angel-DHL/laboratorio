<!DOCTYPE html>
<html lang="es">

<head>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

  <style>
  .hide {
    display: none;
  }
  </style>
</head>

<body>

  <div class="card">
    <h5 class="card-header"><i class="fa-solid fa-clipboard-check"></i> Muestras y Análisis</h5>
    <div class="card-body">
      <div class="table-responsive">
        <label for="IdMaterial" class="col-form-label">Seleccionar Insumo</label>
        <select class="form-control" name="IdMaterial" id="IdMaterial">
          <option disabled value="">Material:</option>
          <?php
                include '../include/sqlsrv.php'; 
                $query = sqlsrv_query($con, "SELECT IdMaterial, Material FROM [dbo].[CatMateriales] WHERE IdEstatus = '1' AND IdUbicacion = '1' ORDER BY Material ASC");
                while ($valores = sqlsrv_fetch_array($query)) {
                    // El 'selected' ahora se manejará con JavaScript para mayor control
                    echo '<option value="' . $valores['IdMaterial'] . '">' . $valores['IdMaterial'] . ' - ' . $valores['Material'] . '</option>';
                }
                ?>
        </select>
        <input type="hidden" name="IdUbicacionMuestra" id="IdUbicacionMuestra"
          value="<?php /* print($IdUbicacionUs) */ ?>">
        </br>
        <table id="example" class="table table-striped table-bordered" style="width:100%">
          <thead>
            <tr>
              <th>Cargando datos...</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

  <script>
  // Función para inicializar DataTables (la misma de antes)
  function inicializarDataTable() {
    $('#example').DataTable({
      dom: 'Bfrtip',
      buttons: [{
        extend: 'excelHtml5',
        title: 'Reporte de Muestras y Analisis',
        text: '<i class="fa-solid fa-file-excel"></i> Exportar a Excel'
      }]
    });
  }

  // ===================================================================
  // NUEVA FUNCIÓN REUTILIZABLE PARA CARGAR DATOS
  // ===================================================================
  function cargarDatosMaterial(idMaterial) {
    if (!idMaterial) return; // Si no hay ID, no hace nada

    $.ajax({
      url: '../php/con-filtro-materiales-all.php',
      method: 'POST',
      data: {
        IdMaterial: idMaterial
      },
      beforeSend: function() {
        // Opcional: Muestra un mensaje de carga mientras se obtienen los datos
        // Destruye la tabla si existe para mostrar el mensaje de carga correctamente
        if ($.fn.DataTable.isDataTable('#example')) {
          $('#example').DataTable().destroy();
        }
        $('#example').html('<thead><tr><th>Cargando datos, por favor espere...</th></tr></thead><tbody></tbody>');
      },
      success: function(response) {
        // La lógica de destruir e inicializar se mantiene igual
        if ($.fn.DataTable.isDataTable('#example')) {
          $('#example').DataTable().destroy();
        }
        $('#example').empty().html(response);
        inicializarDataTable();
      },
      error: function(xhr, status, error) {
        console.error('Error en la solicitud AJAX:', status, error);
        $('#example').html('<thead><tr><th>Error al cargar los datos. Revise la consola.</th></tr></thead>');
      }
    });
  }

  $(document).ready(function() {
    // ===================================================================
    // CAMBIOS PRINCIPALES AQUÍ
    // ===================================================================

    // 1. Define el ID del material que quieres cargar por defecto
    var idMaterialPorDefecto = 20;

    // 2. Establece ese valor en el select para que sea visible al usuario
    $('#IdMaterial').val(idMaterialPorDefecto);

    // 3. Llama a la función para cargar los datos de ese material al abrir la página
    cargarDatosMaterial(idMaterialPorDefecto);

    // ===================================================================

    // 4. El evento 'change' ahora es más simple, solo llama a la función
    $('#IdMaterial').change(function() {
      var idMaterialSeleccionado = $(this).val();
      cargarDatosMaterial(idMaterialSeleccionado);
    });
  });
  </script>

</body>

</html>