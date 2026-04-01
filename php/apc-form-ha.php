<?php
// Incluimos la conexión a la base de datos al principio del archivo.
// Asegúrate de que la ruta a tu archivo sea la correcta.
include '../include/sqlsrv.php';
?>


<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-flask"></i>&nbsp;Registro Análisis de Afino</h5>
  <div class="card-body">
    <form id="FormAnalisisHorno" action="../php/apc-insert-ha.php" method="POST">

      <div class="row mb-3">
        <div class="form-group col-md-3">
          <label for="tecnicoSelect" class="col-form-label">Técnico</label>
          <?php
            // Consulta de técnicos (Optimizada para traer solo el nombre)
            $sql_tecnicos = "SELECT NomTecnico, Apc FROM [dbo].[CatTecnicosHornos] WHERE Apc = '2' ORDER BY NomTecnico ";
            $result_tecnicos = sqlsrv_query($con, $sql_tecnicos);
          ?>
          <select id="tecnicoSelect" class="form-control" name="Tecnico" required>
            <option value="" disabled selected>Selecciona un técnico</option>
            <?php
              if ($result_tecnicos) {
                  while ($row_tecnico = sqlsrv_fetch_array($result_tecnicos, SQLSRV_FETCH_ASSOC)) {
                      // CORRECCIÓN: Usamos el nombre del técnico ('Tecnico') como valor a enviar
                      echo '<option value="' . htmlspecialchars($row_tecnico['NomTecnico']) . '">' . htmlspecialchars($row_tecnico['NomTecnico']) . '</option>';
                  }
              }
            ?>
          </select>
        </div>

        <div class="form-group col-md-1">
          <label class="col-form-label">Horno</label>
          <select class="form-control" name="HORNO" required>
            <option disabled selected value="">Elige...</option>
            <option value="HF1">HF1</option>
            <option value="HF2">HF2</option>
          </select>
        </div>

        <div class="form-group col-md-1">
          <label class="col-form-label">Tipo</label>
          <select class="form-control" name="TipoMuestra" required>
            <option disabled selected value="">Elige...</option>
            <option value="Ácida">Ácida</option>
            <option value="Básica">Básica</option>
          </select>
        </div>

        <div class="form-group col-md-1">
          <label class="col-form-label">Turno</label>
          <select class="form-control" name="Turno" required>
            <option disabled selected value="">Elige...</option>
            <option value="T-1">T-1</option>
            <option value="T-2">T-2</option>
          </select>
        </div>

        <div class="form-group col-md-2">
          <label class="col-form-label">Colada</label>
          <input type="text" class="form-control" name="COLADA" required>
        </div>

        <div class="form-group col-md-4">
          <label for="gradoInput" class="col-form-label">Grado</label>
          <input type="text" id="gradoInput" name="GRADO" class="form-control" placeholder="Escribe para buscar..."
            list="gradoList" required>

          <datalist id="gradoList">
            <?php
              // MEJORA: Se ordena por el nombre del grado (alfabéticamente)
              $sql_grados = "SELECT GRADO FROM [dbo].[CatGrados] ORDER BY GRADO ASC";
              $result_grados = sqlsrv_query($con, $sql_grados);

              if ($result_grados) {
                  while ($row_grado = sqlsrv_fetch_array($result_grados, SQLSRV_FETCH_ASSOC)) {
                      // Se usa el nombre del grado como valor, lo cual es correcto para tu necesidad.
                      echo '<option value="' . htmlspecialchars($row_grado['GRADO']) . '">';
                  }
              }
            ?>
          </datalist>
        </div>

      </div>

      <div class="row mb-3">
        <div class="form-group col-md-1"><label class="col-form-label">%CaO</label><input type="number" step="0.0001"
            class="form-control" name="CaO" id="CaO" required></div>
        <div class="form-group col-md-1"><label class="col-form-label">%MgO</label><input type="number" step="0.0001"
            class="form-control" name="MgO" id="MgO" required></div>
        <div class="form-group col-md-1"><label class="col-form-label">%SiO₂</label><input type="number" step="0.0001"
            class="form-control" name="SiO2" id="SiO2" required></div>
        <div class="form-group col-md-1"><label class="col-form-label">%Al₂O₃</label><input type="number" step="0.0001"
            class="form-control" name="Al2O3" id="Al2O3" required></div>
        <div class="form-group col-md-1"><label class="col-form-label">%MnO</label><input type="number" step="0.0001"
            class="form-control" name="MnO" id="MnO" required></div>
        <div class="form-group col-md-1"><label class="col-form-label">%FeO</label><input type="number" step="0.0001"
            class="form-control" name="FeO" id="FeO" required></div>
        <div class="form-group col-md-1"><label class="col-form-label">%S</label><input type="number" step="0.0001"
            class="form-control" name="S" id="S" required></div>

        <div class="form-group col-md-1"><label class="col-form-label">IB2</label><input type="number" step="0.0001"
            class="form-control bg-light" name="IB2" id="IB2" readonly></div>
        <div class="form-group col-md-1"><label class="col-form-label">IB3</label><input type="number" step="0.0001"
            class="form-control bg-light" name="IB3" id="IB3" readonly></div>
        <div class="form-group col-md-1"><label class="col-form-label">IB4</label><input type="number" step="0.0001"
            class="form-control bg-light" name="IB4" id="IB4" readonly></div>
        <div class="form-group col-md-2"><label class="col-form-label">Total</label><input type="number" step="0.0001"
            class="form-control bg-light" name="TOTAL" id="TOTAL" readonly></div>
      </div>

      <div class="row">
        <div class="form-group col-md-6">
          <button type="submit" class="btn btn-success w-100">
            <i class="fa-solid fa-circle-check"></i>&nbsp;Guardar Análisis
          </button>
        </div>
      </div>

    </form>
  </div>
</div>

<script>
function calcularIndices() {
  // 1. Obtenemos los valores de los campos de entrada.
  // parseFloat convierte el texto a número. Si está vacío, usamos 0.
  let CaO = parseFloat(document.getElementById("CaO").value) || 0;
  let MgO = parseFloat(document.getElementById("MgO").value) || 0;
  let SiO2 = parseFloat(document.getElementById("SiO2").value) || 0;
  let Al2O3 = parseFloat(document.getElementById("Al2O3").value) || 0;
  let MnO = parseFloat(document.getElementById("MnO").value) || 0;
  let FeO = parseFloat(document.getElementById("FeO").value) || 0;
  let S = parseFloat(document.getElementById("S").value) || 0;

  // 2. Realizamos los cálculos según las fórmulas de la imagen.
  // Se añade una comprobación para no dividir entre cero.

  // Fórmula IB2 = CaO / SiO2
  let IB2 = SiO2 > 0 ? (CaO / SiO2) : 0;

  // Fórmula IB3 = CaO / (SiO2 + Al2O3)
  let IB3 = (SiO2 + Al2O3) > 0 ? (CaO / (SiO2 + Al2O3)) : 0;

  // Fórmula IB4 = (CaO + MgO) / (SiO2 + Al2O3)
  let IB4 = (SiO2 + Al2O3) > 0 ? ((CaO + MgO) / (SiO2 + Al2O3)) : 0;

  // El total sigue siendo la suma de los componentes.
  let Total = CaO + MgO + SiO2 + Al2O3 + MnO + FeO + S;

  // 3. Asignamos los resultados a los campos 'readonly'.
  // .toFixed(2) formatea el número para que solo tenga 2 decimales.
  document.getElementById("IB2").value = IB2.toFixed(2); // <-- Campo añadido
  document.getElementById("IB3").value = IB3.toFixed(2);
  document.getElementById("IB4").value = IB4.toFixed(2);
  document.getElementById("TOTAL").value = Total.toFixed(2);
}

// 4. Agregamos un "oyente" a cada campo de entrada.
// Cuando el usuario escriba en cualquiera de ellos, la función 'calcularIndices' se ejecutará.
document.querySelectorAll("#CaO, #MgO, #SiO2, #Al2O3, #MnO, #FeO, #S")
  .forEach(el => el.addEventListener("input", calcularIndices));
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
  $('#gradoSelect').select2({
    theme: 'bootstrap-5',
    placeholder: 'Busca o selecciona un grado',
    allowClear: true
  });
});
</script>