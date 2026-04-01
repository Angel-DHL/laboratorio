<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-clipboard-check"></i> Muestras y Análisis (ALL)</h5>
    <div class="card-body">
        <div class="table-responsive">
            <label for="IdMaterial" class="col-form-label">Seleccionar Insumo</label>
            <select class="form-control" name="IdMaterial" id="IdMaterial">
                <option selected disabled value="">Insumos:</option>
                <?php
                include '../include/sqlsrv.php';
                $query = sqlsrv_query($con, "SELECT IdMaterial, IdEstatus, Material FROM [dbo].[CatMateriales]  WHERE IdEstatus = '1' and IdMaterial !='23'  and IdMaterial BETWEEN 21 AND 24 and IdUbicacion = '5'  ORDER BY IdMaterial ASC");
                while ($valores = sqlsrv_fetch_array($query)) {
                    echo '<option value="' . $valores['IdMaterial'] . '">' . $valores['IdMaterial'] . ' - ' . $valores['Material'] . '</option>';
                }
                ?>
            </select>
            <input type="hidden" name="IdUbicacionMuestra" id="IdUbicacionMuestra" value="<?php print($IdUbicacionUs) ?>">
            <!--<label id="selectedValueLabel" class="col-form-label mt-2">Valor seleccionado: Ninguno</label>-->
            </br>
            <table id="example" class="table table-striped table-bordered second" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Material</th>
                        <th>Operario</th>
                        <th>Analista</th>
                        <th>Ubicacion</th>
                        <th>Estatus Análisis</th>
                        <th>Fecha de Registro</th>
                        <th>Fecha de Análisis</th>
                        <!-- Encabezados de columnas generados dinámicamente -->
                    </tr>
                </thead>
                <tbody id="table-body">
                    <!-- Contenido de la tabla generado dinámicamente por AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.hide {
    display: none;
}
</style>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function(){
    $('#IdMaterial').change(function(){
        var idMaterial = $(this).val();
        var idUbicacionMuestra = $('#IdUbicacionMuestra').val(); // Obtener el valor del input
        console.log('IdMaterial seleccionado:', idMaterial); // Mensaje de depuración
        if (idMaterial) {
            $('#selectedValueLabel').text('Valor seleccionado: ' + idMaterial);
            $.ajax({
                url: '../php/con-filtro-materiales.php',
                method: 'POST',
                data: { IdMaterial: idMaterial, IdUbicacionMuestra: idUbicacionMuestra }, // Incluir el valor del input en los datos enviados
                success: function(response) {
                    console.log('Respuesta del servidor:', response); // Mensaje de depuración
                    var newTable = $('<table>').html(response);
                    $('#example thead').html(newTable.find('thead').html());
                    $('#table-body').html(newTable.find('tbody').html());
                },
                error: function(xhr, status, error) {
                    console.error('Error en la solicitud AJAX:', status, error);
                    console.log(xhr.responseText);
                }
            });
        } else {
            $('#selectedValueLabel').text('Valor seleccionado: Ninguno');
            $('#table-body').html('');
        }
    });
});
</script>
