<?php
include '../include/sqlsrv-debug.php';

// Obtener lista de equipos con fechas y periodos
$sqlEquipos = "SELECT IdRegistro, Clave, Equipo, CorreoUsuario, CorreoCC, Usuario, FechaUltimaMod, PeriodoCalibracion 
               FROM OperCalibraciones";
$stmtEquipos = sqlsrv_query($con, $sqlEquipos);

// Fecha actual
$fechaHoy = new DateTime();
?>
<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-calendar-plus"></i>&nbsp;Registro de cita para verificaciones</h5>
  <div class="card-body">
    <form action="../php/mto-insert-cita-calibracion.php" method="POST" id="formCita">
      <div class="form-row">

        <!-- CAMPO EQUIPO COMO SELECT SOLO PENDIENTES O VENCIDOS -->
        <div class="form-group col-md-6">
          <label for="IdEquipo" class="col-form-label">Equipo</label>
          <select name="IdEquipo" id="IdEquipo" class="form-control" required>
            <option value="">Seleccione un equipo</option>
            <?php while ($row = sqlsrv_fetch_array($stmtEquipos, SQLSRV_FETCH_ASSOC)) {

                // Validar que FechaUltimaMod exista
                if (!isset($row['FechaUltimaMod']) || empty($row['FechaUltimaMod'])) continue;

                try {
                    $fechaCalibracion = $row['FechaUltimaMod'] instanceof DateTime 
                        ? clone $row['FechaUltimaMod'] 
                        : new DateTime($row['FechaUltimaMod']);

                    $periodo = is_numeric($row['PeriodoCalibracion']) ? (int)$row['PeriodoCalibracion'] : 0;
                    $fechaVencimiento = clone $fechaCalibracion;
                    $fechaVencimiento->modify("+$periodo months");

                    $fechaAdvertencia = clone $fechaVencimiento;
                    $fechaAdvertencia->modify("-7 days");

                    // Solo mostrar si está pendiente o vencido
                    if ($fechaHoy >= $fechaAdvertencia) {
                        $estado = ($fechaHoy > $fechaVencimiento) ? "⚠️" : "⏰";
                        ?>
            <option value="<?php echo $row['IdRegistro']; ?>" data-correo="<?php echo $row['CorreoUsuario']; ?>"
              data-correocc="<?php echo $row['CorreoCC']; ?>" data-usuario="<?php echo $row['Usuario']; ?>">
              <?php echo $row['Clave'] . " - " . $row['Equipo'] . " [$estado]"; ?>
            </option>
            <?php
                    }
                } catch (Exception $e) {
                    continue;
                }
            } ?>
          </select>
        </div>

        <!-- USUARIO (READONLY) -->
        <div class="form-group col-md-6">
          <label for="Usuario" class="col-form-label">Usuario</label>
          <input name="Usuario" id="Usuario" type="text" class="form-control" readonly required>
        </div>

        <!-- CORREO (READONLY) -->
        <div class="form-group col-md-6">
          <label for="Correo" class="col-form-label">Correo</label>
          <input name="Correo" id="Correo" type="email" class="form-control" readonly required>
        </div>

        <!-- CORREO CC (READONLY) -->
        <div class="form-group col-md-6">
          <label for="CorreoCC" class="col-form-label">Correo Copia</label>
          <input name="CorreoCC" id="CorreoCC" type="email" class="form-control" readonly>
        </div>

        <!-- FECHA -->
        <div class="form-group col-md-6">
          <label for="FechaCita" class="col-form-label">Fecha de Cita</label>
          <input name="FechaCita" type="date" class="form-control" required>
        </div>

        <!-- HORA -->
        <div class="form-group col-md-6">
          <label for="HoraCita" class="col-form-label">Hora de Cita</label>
          <input name="HoraCita" type="time" class="form-control" required>
        </div>

        <!-- COMENTARIOS -->
        <div class="form-group col-md-12">
          <label for="Comentarios" class="col-form-label">Comentarios</label>
          <textarea name="Comentarios" class="form-control" placeholder="Información adicional" rows="3"></textarea>
        </div>

        <div class="form-group col-md-12">
          <label class="col-form-label">Registrar</label>
          <button type="submit" class="form-control" style="background-color: #28B463; color: white; cursor:pointer;">
            <i class="fa-solid fa-circle-check"></i>&nbsp;Guardar Cita
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

<!-- Script para autocompletar usuario y correos -->
<script>
document.getElementById("IdEquipo").addEventListener("change", function() {
  let correo = this.options[this.selectedIndex].getAttribute("data-correo");
  let correocc = this.options[this.selectedIndex].getAttribute("data-correocc");
  let usuario = this.options[this.selectedIndex].getAttribute("data-usuario");

  document.getElementById("Usuario").value = usuario || "";
  document.getElementById("Correo").value = correo || "";
  document.getElementById("CorreoCC").value = correocc || "lalfaro@deacero.com";
});
</script>