<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-circle-plus"></i>&nbsp;Registro de Muestras CH & CQ</h5>
  <div class="card-body">
    <form id="AltaUsForm" action="../php/idx-insert-muestra.php" method="POST">
      <!-- SELECTOR DE ELEMENTO (CONDICIONA EL FORMULARIO Y LOS CAMPOS PARA CADA TIPO DE MUESTRA) -->
      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="IdMaterial" class="col-form-label">Seleccionar tipo de muestra</label>
          <select class="form-control" name="IdMaterial">
            <option selected disabled value="">Muestra:</option>
            <?php
                        include '../include/sqlsrv.php';
                        $query = sqlsrv_query($con, "SELECT IdMaterial, IdEstatus, Material FROM [dbo].[CatMateriales] WHERE IdEstatus = '1' and IdUbicacion = '5' ORDER BY IdMaterial ASC");
                        while ($valores = sqlsrv_fetch_array($query)) {
                            echo '<option value="' . $valores['IdMaterial'] . '">' . $valores['IdMaterial'] . ' - ' . $valores['Material'] . '</option>';
                        }
                        ?>
          </select>
        </div>
        <div class="form-group col-md-6" id="">
          <label for="Solicitante" class="col-form-label">Solicitante</label>
          <input name="Solicitante" type="text" class="form-control" placeholder="Ingresar Solicitante" required>
        </div>
        <div class="form-group col-md-6" id="">
          <label for="Area" class="col-form-label">Área</label>
          <input name="Area" type="text" class="form-control" placeholder="Ingresar Área" required>
        </div>
        <div class="form-group col-md-6" id="">
          <label for="Identificacion" class="col-form-label">Identificación</label>
          <input name="Identificacion" type="text" class="form-control" placeholder="Ingresar Identificación" required>
        </div>
        <div class="form-group col-md-6" id="">
          <label for="Analisis" class="col-form-label">Analisis</label>
          <input name="Analisis" type="text" class="form-control" placeholder="Ingresar Analisis" required>
        </div>
        <div class="form-group col-md-6" id="">
          <label for="Proveedor" class="col-form-label">Proveedor</label>
          <input name="Proveedor" type="text" class="form-control" placeholder="Ingresar Proveedor" required>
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