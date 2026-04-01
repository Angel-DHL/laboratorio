<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-flask-vial"></i>&nbsp;Registro de Humedad y Calcinación</h5>
  <div class="card-body">
    <form id="RegistroHumedadForm" action="../php/cal-insert-registro.php" method="POST">

      <h6 class="card-title text-primary">Análisis de Humedad 110°C</h6>
      <div class="form-row">
        <div class="form-group col-md-6"><label for="Dia" class="col-form-label">Día</label><input name="Dia" id="Dia"
            type="number" class="form-control" placeholder="Ej: 16" required></div>
        <div class="form-group col-md-6"><label for="HoraMuestreo" class="col-form-label">Hora de Muestreo</label><input
            name="HoraMuestreo" id="HoraMuestreo" type="time" class="form-control" required></div>
        <div class="form-group col-md-6"><label for="Silo1_CalSiderurgica" class="col-form-label">Humedad Silo
            1 (Cal siderúrgica)</label><input name="Silo1_CalSiderurgica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="Silo2_CalSiderurgica" class="col-form-label">Humedad Silo
            2 (Cal siderúrgica)</label><input name="Silo2_CalSiderurgica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="Silo3_CalDolomitica" class="col-form-label">Humedad Silo
            3 (Cal dolomitica)</label><input name="Silo3_CalDolomitica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="Silo4_CalDolomitica" class="col-form-label">Humedad Silo
            4 (Cal dolomitica)</label><input name="Silo4_CalDolomitica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="Silo11_CalSiderurgica" class="col-form-label">Humedad Silo
            11 (Cal siderurgica)</label><input name="Silo11_CalSiderurgica" type="number" step="0.0001"
            class="form-control" placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="Silo6_CarbonRecarburante" class="col-form-label">Humedad Silo
            6 (Carbon recarburante)</label><input name="Silo6_CarbonRecarburante" type="number" step="0.0001"
            class="form-control" placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="Silo5_FluoritaMetalurgica" class="col-form-label">Humedad Silo
            5 (Fluorita)</label><input name="Silo5_FluoritaMetalurgica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="Silo15_FluoritaMetalurgica" class="col-form-label">Humedad Silo
            15 (Fluorita)</label><input name="Silo15_FluoritaMetalurgica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
      </div>

      <hr>

      <h6 class="card-title text-primary">Pérdidas por Calcinación 950°C</h6>
      <div class="form-row">
        <div class="form-group col-md-6"><label for="PXC_Silo1_CalSiderurgica" class="col-form-label">% PXC Silo
            1</label><input name="PXC_Silo1_CalSiderurgica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="PXC_Silo2_CalSiderurgica" class="col-form-label">% PXC Silo
            2</label><input name="PXC_Silo2_CalSiderurgica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="PXC_Silo3_CalDolomitica" class="col-form-label">% PXC Silo
            3</label><input name="PXC_Silo3_CalDolomitica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="PXC_Silo4_CalDolomitica" class="col-form-label">% PXC Silo
            4</label><input name="PXC_Silo4_CalDolomitica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
        <div class="form-group col-md-6"><label for="PXC_Silo11_CalSiderurgica" class="col-form-label">% PXC Silo
            11</label><input name="PXC_Silo11_CalSiderurgica" type="number" step="0.0001" class="form-control"
            placeholder="Ingrese valor" required></div>
      </div>

      <hr>

      <div class="form-row">

        <div class="form-group col-md-6"><label class="col-form-label">Registrar Muestra</label><button type="submit"
            class="form-control" style="background-color: #28B463; color: white; cursor:pointer;"><i
              class="fa-solid fa-circle-check"></i>&nbsp;Guardar Registro</button></div>
      </div>
    </form>
  </div>
</div>