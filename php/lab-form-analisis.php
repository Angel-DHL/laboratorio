<style>
.hidden {
  display: none;
}
</style>

<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-microscope"></i>&nbsp;Análisis de Muestras</h5>
  <div class="card-body">
    <form id="AltaUsForm" action="../php/lab-insert-analisis.php" method="POST">
      <div class="form-row">
        <input name="IdMuestra" type="hidden" class="form-control" value="<?php print($Muestra_Reg); ?>">
        <input name="IdMaterial" type="hidden" class="form-control" value="<?php print($Material_Act); ?>">

        <div class="form-group col-md-1" id="1">
          <label for="H2O" class="col-form-label">H2O</label>
          <input name="H2O" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="H2O">
        </div>
        <div class="form-group col-md-1" id="2">
          <label for="Zn" class="col-form-label">Zn</label>
          <input name="Zn" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Zn">
        </div>
        <div class="form-group col-md-1" id="3">
          <label for="Pb" class="col-form-label">Pb</label>
          <input name="Pb" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Pb">
        </div>
        <div class="form-group col-md-1" id="4">
          <label for="Fe" class="col-form-label">Fe</label>
          <input name="Fe" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Fe">
        </div>
        <div class="form-group col-md-1" id="5">
          <label for="Ins" class="col-form-label">Ins</label>
          <input name="Ins" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Ins">
        </div>
        <div class="form-group col-md-1" id="6">
          <label for="CaO" class="col-form-label">CaO</label>
          <input name="CaO" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="CaO">
        </div>
        <div class="form-group col-md-1" id="7">
          <label for="S" class="col-form-label">S</label>
          <input name="S" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="S">
        </div>
        <div class="form-group col-md-1" id="8">
          <label for="Cd" class="col-form-label">Cd</label>
          <input name="Cd" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Cd">
        </div>
        <div class="form-group col-md-1" id="9">
          <label for="Cl" class="col-form-label">Cl</label>
          <input name="Cl" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Cl">
        </div>
        <div class="form-group col-md-1" id="10">
          <label for="Cu" class="col-form-label">Cu</label>
          <input name="Cu" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Cu">
        </div>
        <div class="form-group col-md-1" id="11">
          <label for="Al" class="col-form-label">Al</label>
          <input name="Al" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Al">
        </div>
        <div class="form-group col-md-1" id="12">
          <label for="Mg" class="col-form-label">Mg</label>
          <input name="Mg" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Mg">
        </div>
        <div class="form-group col-md-1" id="13">
          <label for="Si" class="col-form-label">Si</label>
          <input name="Si" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Si">
        </div>
        <div class="form-group col-md-1" id="14">
          <label for="MgO" class="col-form-label">MgO</label>
          <input name="MgO" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="MgO">
        </div>
        <div class="form-group col-md-1" id="15">
          <label for="PPC" class="col-form-label">PPC</label>
          <input name="PPC" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="PPC">
        </div>
        <div class="form-group col-md-1" id="16">
          <label for="C" class="col-form-label">C</label>
          <input name="C" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="C">
        </div>
        <div class="form-group col-md-1" id="17">
          <label for="Cr" class="col-form-label">Cr</label>
          <input name="Cr" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Cr">
        </div>
        <div class="form-group col-md-1" id="18">
          <label for="P" class="col-form-label">P</label>
          <input name="P" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="P">
        </div>
        <div class="form-group col-md-1" id="19">
          <label for="B" class="col-form-label">B</label>
          <input name="B" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="B">
        </div>
        <div class="form-group col-md-1" id="20">
          <label for="Mn" class="col-form-label">Mn</label>
          <input name="Mn" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Mn">
        </div>
        <div class="form-group col-md-1" id="21">
          <label for="Nb" class="col-form-label">Nb</label>
          <input name="Nb" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Nb">
        </div>
        <div class="form-group col-md-1" id="22">
          <label for="Ta" class="col-form-label">Ta</label>
          <input name="Ta" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Ta">
        </div>
        <div class="form-group col-md-1" id="23">
          <label for="Ti" class="col-form-label">Ti</label>
          <input name="Ti" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Ti">
        </div>
        <div class="form-group col-md-1" id="24">
          <label for="V" class="col-form-label">V</label>
          <input name="V" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="V">
        </div>
        <div class="form-group col-md-1" id="25">
          <label for="CaF2" class="col-form-label">CaF2</label>
          <input name="CaF2" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="CaF2">
        </div>
        <div class="form-group col-md-1" id="26">
          <label for="SiO2" class="col-form-label">SiO2</label>
          <input name="SiO2" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="SiO2">
        </div>
        <div class="form-group col-md-1" id="27">
          <label for="CaC03" class="col-form-label">CaC03</label>
          <input name="CaC03" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="CaC03">
        </div>
        <div class="form-group col-md-1" id="28">
          <label for="C_fijo" class="col-form-label">C fijo</label>
          <input name="C_fijo" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="C fijo">
        </div>
        <div class="form-group col-md-1" id="29">
          <label for="Mv" class="col-form-label">Mv</label>
          <input name="Mv" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Mv">
        </div>
        <div class="form-group col-md-1" id="30">
          <label for="Cenizas" class="col-form-label">Cenizas</label>
          <input name="Cenizas" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Cenizas">
        </div>
        <div class="form-group col-md-1" id="31">
          <label for="Volátiles" class="col-form-label">Volátiles</label>
          <input name="Volátiles" type="number" min="0" max="100" step="0.001" class="form-control"
            placeholder="Volátiles">
        </div>
        <div class="form-group col-md-1" id="32">
          <label for="CF" class="col-form-label">CF</label>
          <input name="CF" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="CF">
        </div>
        <div class="form-group col-md-1" id="33">
          <label for="N" class="col-form-label">N</label>
          <input name="N" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="N">
        </div>
        <div class="form-group col-md-1" id="34">
          <label for="Al ppm" class="col-form-label">Al ppm</label>
          <input name="Al ppm" type="number" min="0" step="0.001" class="form-control" placeholder="Al ppm">
        </div>
        <div class="form-group col-md-1" id="35">
          <label for="Ni" class="col-form-label">Ni</label>
          <input name="Ni" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Ni">
        </div>
        <div class="form-group col-md-1" id="36">
          <label for="Sn" class="col-form-label">Sn</label>
          <input name="Sn" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Sn">
        </div>
        <div class="form-group col-md-1" id="37">
          <label for="Mo" class="col-form-label">Mo</label>
          <input name="Mo" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Mo">
        </div>
        <div class="form-group col-md-1" id="38">
          <label for="B ppm" class="col-form-label">B ppm</label>
          <input name="B ppm" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="B ppm">
        </div>
        <div class="form-group col-md-1" id="39">
          <label for="Pb ppm" class="col-form-label">Pb ppm</label>
          <input name="Pb ppm" type="number" min="0" step="0.001" class="form-control" placeholder="Pb ppm">
        </div>
        <div class="form-group col-md-1" id="40">
          <label for="N ppm" class="col-form-label">N ppm</label>
          <input name="N ppm" type="number" min="0" step="0.001" class="form-control" placeholder="N ppm">
        </div>
        <div class="form-group col-md-1" id="41">
          <label for="Fe2O3" class="col-form-label">Fe2O3</label>
          <input name="Fe2O3" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Fe2O3">
        </div>
        <div class="form-group col-md-1" id="42">
          <label for="NaO2" class="col-form-label">NaO2</label>
          <input name="NaO2" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="NaO2">
        </div>
        <div class="form-group col-md-1" id="43">
          <label for="ZnO" class="col-form-label">Al2O3</label>
          <input name="Al2O3" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Al2O3">
        </div>
        <div class="form-group col-md-1" id="44">
          <label for="SO3" class="col-form-label">SO3</label>
          <input name="SO3" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="SO3">
        </div>
        <div class="form-group col-md-1" id="45">
          <label for="MnO" class="col-form-label">MnO</label>
          <input name="MnO" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="MnO">
        </div>
        <div class="form-group col-md-1" id="46">
          <label for="ZnO" class="col-form-label">ZnO</label>
          <input name="ZnO" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="ZnO">
        </div>
        <div class="form-group col-md-1" id="47">
          <label for="Rendimiento" class="col-form-label">Rendimiento</label>
          <input name="Rendimiento" type="number" min="0" max="100" step="0.001" class="form-control"
            placeholder="Rendimiento">
        </div>
        <div class="form-group col-md-1" id="48">
          <label for="Humedad" class="col-form-label">Humedad</label>
          <input name="Humedad" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Humedad">
        </div>
        <div class="form-group col-md-1" id="49">
          <label for="Cs" class="col-form-label">Cs</label>
          <input name="Cs" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Cs">
        </div>
        <div class="form-group col-md-1" id="50">
          <label for="Ba" class="col-form-label">Ba</label>
          <input name="Ba" type="number" min="0" max="100" step="0.001" class="form-control" placeholder="Ba">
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

<script>
function ocultarElementosPorMaterial(materialAct) {
  // Mapeo de materiales a elementos visibles
  const elementosPorMaterial = {
    '1': [11, 4, 12, 2, 13],
    '2': [1,6,14,26,43,41,45,46,27,25,44],
    '3': [1,6,14,26,43,41,45,46,27,25,44],
    '4': [13, 16],
    '5': [17, 16, 13, 18, 7],
    '6': [19, 16, 11, 13, 18, 7, 1],
    '7': [19, 16, 11, 13, 18, 7, 1],
    '8': [20, 16],
    '9': [21, 11, 13, 16, 7, 22, 4, 1],
    '10': [13, 11],
    '11': [13, 11],
    '12': [23, 11, 13, 18],
    '13': [24, 11, 13, 16, 7, 18, 1],
    '14': [25, 26, 27, 1],
    '15': [48, 29, 28, 7, 30],
    '16': [28, 29, 7, 30, 1],
    '17': [32, 48, 30, 40, 7, 29],
    '18': [32, 29, 7, 30, 1],
    '19': [20, 13],
    '20': [2, 3, 4, 5, 6, 7, 8, 9, 10, 16, 49, 50],
    '21': [2, 3, 4, 7, 8, 10, 12, 13, 16, 17, 18, 20, 23, 24, 36, 37, 38, 39, 40],
    '22': [41, 42, 43, 6, 43, 44, 14, 45, 16, 7, 46],
    '23': [10, 17, 35, 36, 37, 39, 34, 18, 20, 47],
    '24': [16]
  };

  // Verificar si el material existe en el mapeo
  if (!elementosPorMaterial.hasOwnProperty(materialAct)) {
    console.warn(`Material ${materialAct} no definido en el mapeo de elementos`);
    return;
  }

  // Ocultar todos los elementos primero (Actualizado a 50)
  for (let i = 1; i <= 50; i++) {
    const element = document.getElementById(i.toString());
    if (element) element.classList.add('hidden');
  }

  // Mostrar elementos correspondientes al material
  const elementosAMostrar = elementosPorMaterial[materialAct];
  elementosAMostrar.forEach(id => {
    const element = document.getElementById(id.toString());
    if (element) element.classList.remove('hidden');
  });
}

// Ejecutar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
  const materialAct = '<?php print($Material_Act); ?>';
  if (materialAct) {
    ocultarElementosPorMaterial(materialAct);
  } else {
    console.error('No se recibió el material activo');
  }
});
</script>