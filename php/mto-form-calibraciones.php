<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-circle-plus"></i>&nbsp;Registro de Verificaciones</h5>
  <div class="card-body">
    <form action="../php/mto-insert-calibraciones.php" method="POST">
      <!-- SELECTOR DE ELEMENTO (CONDICIONA EL FORMULARIO Y LOS CAMPOS PARA CADA TIPO DE MUESTRA) -->
      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="Equipo" class="col-form-label">Equipo</label>
          <input name="Equipo" type="text" class="form-control" placeholder="Ingresar Equipo" required>
        </div>
        <div class="form-group col-md-6">
          <label for="Usuario" class="col-form-label">Usuario</label>
          <input name="Usuario" type="text" class="form-control" placeholder="Ingresar Usuario">
        </div>
        <div class="form-group col-md-6">
          <label for="Correo" class="col-form-label">Correo</label>
          <input name="Correo" type="mail" class="form-control" placeholder="Ingresar Correo">
        </div>
        <div class="form-group col-md-6">
          <label for="CorreoCC" class="col-form-label">Correo Copia</label>
          <input name="CorreoCC" type="mail" class="form-control" placeholder="Ingresar Correo CC">
        </div>
        <div class="form-group col-md-6">
          <label for="Ubicacion" class="col-form-label">Ubicación</label>
          <input name="Ubicacion" type="text" class="form-control" placeholder="Ingresar Ubicación">
        </div>
        <div class="form-group col-md-6">
          <label for="Id" class="col-form-label">Id</label>
          <input name="Id" type="text" class="form-control" placeholder="Ingresar Id">
        </div>
        <div class="form-group col-md-6">
          <label for="Marca" class="col-form-label">Marca</label>
          <input name="Marca" type="text" class="form-control" placeholder="Ingresar Marca">
        </div>
        <div class="form-group col-md-6">
          <label for="Modelo" class="col-form-label">Modelo</label>
          <input name="Modelo" type="text" class="form-control" placeholder="Ingresar Modelo">
        </div>
        <div class="form-group col-md-6">
          <label for="Nserie" class="col-form-label">Numero de serie</label>
          <input name="Nserie" type="text" class="form-control" placeholder="Ingresar Numero de serie">
        </div>
        <div class="form-group col-md-6">
          <label for="Alcance" class="col-form-label">Alcance</label>
          <input name="Alcance" type="text" class="form-control" placeholder="Ingresar Alcance">
        </div>
        <div class="form-group col-md-6">
          <label for="ServicioTipo" class="col-form-label">Servicio Ext/Int</label>
          <select name="ServicioTipo" class="form-control">
            <option value="Interno">Interno</option>
            <option value="Externo">Externo</option>
          </select>
        </div>
        <div class="form-group col-md-6">
          <label for="InfCalibracion" class="col-form-label">Informe de Verificación</label>
          <input name="InfCalibracion" type="url" class="form-control" placeholder="https://ejemplo.sharepoint.com/..."
            pattern="https?://.+" title="Debe ser una URL válida (ej: https://...)">
        </div>
        <div class="form-group col-md-6">
          <label for="InfCalibracionExt" class="col-form-label">Informe de Calibración</label>
          <input name="InfCalibracionExt" type="url" class="form-control" placeholder="https://ejemplo.sharepoint.com/..."
            pattern="https?://.+" title="Debe ser una URL válida (ej: https://...)">
        </div>
        <div class="form-group col-md-6">
          <label for="PeriodoCalibracion" class="col-form-label">Periodo de Calibracion (Meses)</label>
          <input name="PeriodoCalibracion" type="number" class="form-control"
            placeholder="Ingresar Periodo de Calibracion (Meses)">
        </div>

        <div class="form-group col-md-12">
          <label class="col-form-label">Registrar</label>
          <button type="submit" class="form-control" style="background-color: #28B463; color: white; cursor:pointer;"><i
              class="fa-solid fa-circle-check"></i>&nbsp;Guardar</button>
        </div>
    </form>
  </div>
</div>
</div>