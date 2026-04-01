<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-envelopes-bulk"></i>&nbsp;Notificaciones de correo</h5>
  <div class="card-body">
    <form id="AltaUsForm" action="../php/adm-insert-mail.php" method="POST">

      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="IdUbicacion" class="col-form-label">Usuario</label>
          <select class="form-control" name="IdUbicacion">
            <option disabled value="">Selecciona un usuario:</option>
            <?php
                        include '../include/sqlsrv.php';
                        $query = sqlsrv_query($con, "SELECT IdUsuario,username, email, CUB.Ubicacion from CatUsuarios CU 
INNER JOIN CatUbicaciones CUB ON CU.IdUbicacion = CUB.IdUbicacion
ORDER BY CU.IdUsuario ASC");
                        while ($valores = sqlsrv_fetch_array($query)) {
                            echo '<option value="' . $valores['IdUsuario'] . '">'. $valores['Ubicacion'] .' - ' . $valores['username'] . '</option>';
                        }
                        ?>
          </select required>
        </div>
        <div class="form-group col-md-6">
          <label for="IdTipoUsuario" class="col-form-label">Modulo</label>
          <select class="form-control" name="IdTipoUsuario">
            <option disabled value="">Seleciona un modulo:</option>
            <?php
                        $query = sqlsrv_query($con, "SELECT * from CatModulosADM");
                        while ($valores = sqlsrv_fetch_array($query)) {
                            echo '<option value="' . $valores['IdModulo'] . '">' . $valores['Modulo'] . '</option>';
                        }
                        ?>
          </select required>
        </div>
      </div>


      <div class="form-row">
        <div class="form-group col-md-6">
          <label for="IdUbicacion" class="col-form-label">Ubicación</label>
          <select class="form-control" name="IdUbicacion">
            <option disabled value="">Ubicación Fisica:</option>
            <?php
                        include '../include/sqlsrv.php';
                        $query = sqlsrv_query($con, "SELECT IdUbicacion,IdEstatus,Ubicacion FROM [dbo].[CatUbicaciones] where IdEstatus = '1' order by Ubicacion asc");
                        while ($valores = sqlsrv_fetch_array($query)) {
                            echo '<option value="' . $valores['IdUbicacion'] . '">' . $valores['Ubicacion'] . '</option>';
                        }
                        ?>
          </select required>
        </div>
      </div>
  </div>
  <div class="form-group col-md-6">
    <label class="col-form-label">Registrar</label>
    <button type="submit" class="form-control" style="background-color: #28B463; color: white; cursor:pointer;"
      type="button"><i class="fa-solid fa-circle-check"></i>&nbsp;Guardar</button>
  </div>
</div>
</form>
</div>