<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-circle-plus"></i>&nbsp;Registro de Muestras</h5>
  <div class="card-body">
    <form id="AltaUsForm" action="../php/idx-insert-muestra.php" method="POST">
      <!-- SELECTOR DE ELEMENTO (CONDICIONA EL FORMULARIO Y LOS CAMPOS PARA CADA TIPO DE MUESTRA) -->
      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="IdMaterial" class="col-form-label">Seleccionar Insumo</label>
          <select class="form-control" name="IdMaterial" id="IdMaterial">
            <option selected disabled value="">Insumos:</option>
            <?php
    include '../include/sqlsrv.php';
    $query = sqlsrv_query($con, "SELECT IdMaterial, IdEstatus, Material FROM [dbo].[CatMateriales] WHERE IdEstatus = '1' and IdUbicacion = '1' ORDER BY IdMaterial ASC");
    while ($valores = sqlsrv_fetch_array($query)) {
        echo '<option value="' . $valores['IdMaterial'] . '">' . $valores['IdMaterial'] . ' - ' . $valores['Material'] . '</option>';
    }
    ?>
          </select>

        </div>
        <div class="form-group col-md-6">
          <label for="Proveedor" class="col-form-label">Proveedor</label>
          <select class="form-control" name="Proveedor" id="Proveedor">
            <option selected disabled value="">Seleccione un proveedor:</option>
          </select>

        </div>

        <div class="form-group col-md-6" id="Insumos">
          <label for="Tonelaje" class="col-form-label">Tonelaje</label>
          <input name="Tonelaje" type="text" class="form-control" placeholder="Ingresar Tonelaje">
        </div>
        <div class="form-group col-md-6" id="Insumos">
          <label for="Remision" class="col-form-label">Remisión</label>
          <input name="Remision" type="text" class="form-control" placeholder="Ingresar Remisión">
        </div>
        <div class="form-group col-md-6" id="Zinc">
          <label for="PlacaTractor" class="col-form-label">Placa Tractor</label>
          <input name="PlacaTractor" type="text" class="form-control" placeholder="Ingresar Placa">
        </div>
        <div class="form-group col-md-6" id="Zinc">
          <label for="PlacaTolva" class="col-form-label">Placa Tolva</label>
          <input name="PlacaTolva" type="text" class="form-control" placeholder="Ingresar Placa">
        </div>
        <div class="form-group col-md-6" id="Zinc">
          <label for="PlantaHumos" class="col-form-label">Planta de Humos</label>
          <select class="form-control" name="PlantaHumos">
            <option selected disabled value="">Planta:</option>
            <?php
                        include '../include/sqlsrv.php';
                        $query = sqlsrv_query($con, "SELECT IdPlanta, IdEstatus, Planta FROM [dbo].[CatPlantas] WHERE IdEstatus = '1' ORDER BY IdPlanta ASC");
                        while ($valores = sqlsrv_fetch_array($query)) {
                            echo '<option value="' . $valores['Planta'] . '">' . $valores['Planta'] . '</option>';
                        }
                        ?>
          </select>
        </div>
        <div class="form-group col-md-6" id="CQCH">
          <label for="Solicitante" class="col-form-label">Solicitante</label>
          <input name="Solicitante" type="text" class="form-control" placeholder="Ingresar Solicitante">
        </div>
        <div class="form-group col-md-6" id="CQCH">
          <label for="Area" class="col-form-label">Área</label>
          <input name="Area" type="text" class="form-control" placeholder="Ingresar Área">
        </div>
        <div class="form-group col-md-6" id="CQCH">
          <label for="Identificacion" class="col-form-label">Identificación</label>
          <input name="Identificacion" type="text" class="form-control" placeholder="Ingresar Identificación">
        </div>
        <div class="form-group col-md-6" id="CQCH">
          <label for="Analisis" class="col-form-label">Analisis</label>
          <input name="Analisis" type="text" class="form-control" placeholder="Ingresar Analisis">
        </div>
      </div>
      <div class="form-group col-md-6">
        <label class="col-form-label">Registrar</label>
        <button type="submit" class="form-control" style="background-color: #28B463; color: white; cursor:pointer;"><i
            class="fa-solid fa-circle-check"></i>&nbsp;Guardar</button>
      </div>
    </form>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$('#IdMaterial').on('change', function() {
  var idMaterial = $(this).val();

  if (idMaterial !== '') {
    $.ajax({
      url: '../php/get-proveedores.php',
      method: 'POST',
      data: {
        IdMaterial: idMaterial
      },
      success: function(data) {
        $('#Proveedor').html(data);
      }
    });
  } else {
    $('#Proveedor').html('<option selected disabled value="">Seleccione un proveedor:</option>');
  }
});
</script>