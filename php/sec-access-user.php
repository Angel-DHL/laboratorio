<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-user-lock"></i>&nbsp;Permisos del Usuario</h5>
  <div class="card-body">
    <form id="AltaUsForm" action="../php/sec-upd-access-user.php?Cv=<?php $CVV = $_GET['Dir0CvU3r'];
            print ($CVV); ?>" method="POST">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th colspan="1" class="text-center fs-5 fw-bolder" style="background-color: #ff8369;">
              <i class="fa-solid fa-sliders"></i> Administración

            </th>
            <th colspan="5" class="text-center fs-5 fw-bolder" style="background-color: #ffffc1;">
              <i class="fa-solid fa-gears"></i> Operación
            </th>
            <th colspan="5" class="text-center fs-5 fw-bolder" style="background-color: #d5ffc1;">
              <i class="fa-solid fa-eye"></i> Consultas
            </th>
          </tr>
          <tr>
            <th>Administrador</th>
            <th>EOD</th>
            <th>Metrología</th>
            <th>Análisis</th>
            <th>Muestreo Insumos</th>
            <th>Muestreo CQ & CH</th>
            <th>Insumos</th>
            <th>Polvo Zn</th>
            <th>Chatarra</th>
            <th>CQ</th>
          </tr>
        </thead>
        <tbody>
          <tr>

            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isAdmin); ?> name="PermAdm" id="PermAdm">
                <span><label for="PermAdm"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isEads); ?> name="Permeod" id="Permeod">
                <span><label for="Permeod"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isMetro); ?> name="Permmet" id="Permmet">
                <span><label for="Permmet"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isAnalisis); ?> name="PermAnalisis" id="PermAnalisis">
                <span><label for="PermAnalisis"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isMuestreo); ?> name="PermMuestreo" id="PermMuestreo">
                <span><label for="PermMuestreo"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isCqOxidos); ?> name="PermCqOxidos" id="PermCqOxidos">
                <span><label for="PermCqOxidos"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isInsumos); ?> name="PermInsumos" id="PermInsumos">
                <span><label for="PermInsumos"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isPolvoZn); ?> name="PermPolvoZn" id="PermPolvoZn">
                <span><label for="PermPolvoZn"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isChatarra); ?> name="PermChatarra" id="PermChatarra">
                <span><label for="PermChatarra"></label></span>
              </div>
            </td>
            <td>
              <div class="switch-button switch-button-success">
                <input type="checkbox" <?php echo isChecked($isCqElementos); ?> name="PermCqElementos"
                  id="PermCqElementos">
                <span><label for="PermCqElementos"></label></span>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="form-group">
        <label class="col-form-label">Guardar Permisos</label>
        <button type="submit" class="form-control" style="background-color: #28B463; color: white; cursor:pointer;">
          <i class="fa-solid fa-circle-check"></i>&nbsp;Guardar
        </button>
      </div>
    </form>
    <center>
      <h5 style="color:#ff8a73;">Al asignar permisos de administrador, usted tendrá la responsabilidad de la integridad
        de la información del sistema.</h5>
    </center>
  </div>
</div>