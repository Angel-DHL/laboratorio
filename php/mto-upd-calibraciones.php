<?php 

include '../include/sqlsrv.php';

$IdRegistro = isset($_GET['C0pH3Mu/DIi3V2/2dXvb/pg']) ? $_GET['C0pH3Mu/DIi3V2/2dXvb/pg'] : '';

$sql = "SELECT * FROM OperCalibraciones where IdRegistro = '$IdRegistro'";

$result = sqlsrv_query($con, $sql);
while ($row = sqlsrv_fetch_array($result)) {

$Equipo = $row['Equipo'];
$Usuario = $row['Usuario'];
$Correo = $row['CorreoUsuario'];
$CorreoCC = $row['CorreoCC'];
$Ubicacion = $row['Ubicacion'];
$Clave = $row['Clave'];
$Marca = $row['Marca'];
$Modelo = $row['Modelo'];
$Nserie = $row['Nserie'];
$Alcance = $row['Alcance'];
$InfCalibracion = $row['InfCalibracion'];
$InfCalibracionExt = isset($row['InfCalibracionExt']) ? $row['InfCalibracionExt'] : '';
$ServicioTipo = isset($row['ServicioTipo']) ? $row['ServicioTipo'] : '';
$PeriodoCalibracion = $row['PeriodoCalibracion'];
$IdRegistro = $row['IdRegistro'];
$pdt = $row['IdRegistro'];
$FechaUltimaMod = $row['FechaUltimaMod'];
$BajaLogica = $row['BajaLogica'];
};

?>

<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-circle-plus"></i>&nbsp;Registro de Verificaciones</h5>
    <div class="card-body">
        <form action="../php/mto-insert-upd-calibraciones.php" method="POST">
            <!-- SELECTOR DE ELEMENTO (CONDICIONA EL FORMULARIO Y LOS CAMPOS PARA CADA TIPO DE MUESTRA) -->
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="Equipo" class="col-form-label">Equipo</label>
                    <input name="IdRegistro" type="hidden" class="form-control" placeholder="Ingresar Equipo" value="<?php print($IdRegistro); ?>">
                    <input name="Equipo" type="text" class="form-control" placeholder="Ingresar Equipo" value="<?php print($Equipo); ?>">
                </div>
                <div class="form-group col-md-6" >
                    <label for="Usuario" class="col-form-label">Usuario</label>
                    <input name="Usuario" type="text" class="form-control" placeholder="Ingresar Usuario" value="<?php print($Usuario); ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="Correo" class="col-form-label">Correo</label>
                    <input name="Correo" type="mail" class="form-control" placeholder="Ingresar Correo" value="<?php print($Correo); ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="CorrreoCC" class="col-form-label">Correo Copia</label>
                    <input name="CorrreoCC" type="mail" class="form-control" placeholder="Ingresar Correo CC" value="<?php print($CorreoCC); ?>">
                </div>                   
                <div class="form-group col-md-6" >
                    <label for="Ubicacion" class="col-form-label">Ubicación</label>
                    <input name="Ubicacion" type="text" class="form-control" placeholder="Ingresar Ubicación" value="<?php print($Ubicacion); ?>">
                </div>      
                <div class="form-group col-md-6">
                    <label for="Id" class="col-form-label">Id</label>
                    <input name="Id" type="text" class="form-control" placeholder="Ingresar Id" value="<?php print($Clave); ?>">
                </div>
                <div class="form-group col-md-6" >
                    <label for="Marca" class="col-form-label">Marca</label>
                    <input name="Marca" type="text" class="form-control" placeholder="Ingresar Marca" value="<?php print($Marca); ?>">
                </div>      
                <div class="form-group col-md-6">
                    <label for="Modelo" class="col-form-label">Modelo</label>
                    <input name="Modelo" type="text" class="form-control" placeholder="Ingresar Modelo" value="<?php print($Modelo); ?>">
                </div>
                <div class="form-group col-md-6" >
                    <label for="Nserie" class="col-form-label">Numero de serie</label>
                    <input name="Nserie" type="text" class="form-control" placeholder="Ingresar Numero de serie" value="<?php print($Nserie); ?>">
                </div>   
                <div class="form-group col-md-6">
                    <label for="Alcance" class="col-form-label">Alcance</label>
                    <input name="Alcance" type="text" class="form-control" placeholder="Ingresar Alcance" value="<?php print($Alcance); ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="ServicioTipo" class="col-form-label">Servicio Ext/Int</label>
                    <select name="ServicioTipo" class="form-control">
                        <option value="">-- Seleccionar --</option>
                        <option value="Interno" <?php echo ($ServicioTipo === 'Interno') ? 'selected' : ''; ?>>Interno</option>
                        <option value="Externo" <?php echo ($ServicioTipo === 'Externo') ? 'selected' : ''; ?>>Externo</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="InfCalibracion" class="col-form-label">Informe de Verificación</label>
                    <input name="InfCalibracion" type="url" class="form-control" id="InfCalibracion" placeholder="https://miempresa.sharepoint.com/..." pattern="https?://.+" title="Ingresa una URL válida (debe comenzar con http:// o https://)" value="<?php echo htmlspecialchars($InfCalibracion ?? ''); ?>" >
                </div>
                <div class="form-group col-md-6">
                    <label for="InfCalibracionExt" class="col-form-label">Informe de Calibración</label>
                    <input name="InfCalibracionExt" type="url" class="form-control" id="InfCalibracionExt" placeholder="https://miempresa.sharepoint.com/..." pattern="https?://.+" title="Ingresa una URL válida (debe comenzar con http:// o https://)" value="<?php echo htmlspecialchars($InfCalibracionExt ?? ''); ?>" >
                </div>
                <div class="form-group col-md-6">
                    <label for="PeriodoCalibracion" class="col-form-label">Periodo de Calibracion (Meses)</label>
                    <input name="PeriodoCalibracion" type="number" class="form-control" placeholder="Ingresar Periodo de Calibracion (Meses)" value="<?php print($PeriodoCalibracion); ?>">
                </div>
<div class="form-group col-md-6">
    <label for="FechaUltimaMod" class="col-form-label">Fecha de calibracion</label>
    <input name="FechaUltimaMod" type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" placeholder="Ingresar Periodo de Calibracion (Meses)">
</div>                                                                            
<div class="form-group col-md-3">
    <label class="custom-control custom-checkbox">
        <!-- Valor por defecto si NO se marca -->
        <input type="hidden" name="BajaLogica" value="0">
        <!-- Checkbox que sobrescribe a 1 si se marca -->
        <input type="checkbox" name="BajaLogica" class="custom-control-input" value="1" <?php echo ($BajaLogica == 1) ? 'checked' : ''; ?>>
        <span class="custom-control-label">Baja Lógica</span>
    </label>
</div>
    

            <div class="form-group col-md-12">
                <label class="col-form-label">Actualizar</label>
                <button type="submit" class="form-control" style="background-color: #28B463; color: white; cursor:pointer;"><i class="fa-solid fa-circle-check"></i>&nbsp;Guardar</button>
            </div>
        </form>
    </div>
</div>
</div>