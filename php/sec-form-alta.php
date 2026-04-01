<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-user-plus"></i>&nbsp;Alta de Usuarios</h5>
    <div class="card-body">
        <form id="AltaUsForm" action="../php/sec-insert-users.php" method="POST">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="Nombre" class="col-form-label">Nombre</label>
                    <input name="username" type="text" class="form-control" placeholder="Ingresar nombre completo" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="Correo" class="col-form-label">Correo</label>
                    <input name="email" type="email" class="form-control" placeholder="Ingresar correo de planta" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="password" class="col-form-label">Contraseña</label>
                    <input name="password" type="password" class="form-control" placeholder="Ingresar Contraseña" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="cpassword" class="col-form-label">Confirmar Contraseña</label>
                    <input name="cpassword" type="password" class="form-control" placeholder="Confirmar Contraseña" required>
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
                <div class="form-group col-md-6">
                    <label for="IdTipoUsuario" class="col-form-label">Tipo de Usuario</label>
                    <select class="form-control" name="IdTipoUsuario">
                        <option disabled value="">Tipo de Usuario:</option>
                        <?php
                        $query = sqlsrv_query($con, "SELECT IdTipoUsuario,IdEstatus,TipoUsuario FROM [dbo].[CatTipoUsuarios] where IdEstatus = '1' order by TipoUsuario asc");
                        while ($valores = sqlsrv_fetch_array($query)) {
                            echo '<option value="' . $valores['IdTipoUsuario'] . '">' . $valores['TipoUsuario'] . '</option>';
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