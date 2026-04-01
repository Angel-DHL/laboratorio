<div class="card" >
    <h5 class="card-header"><i class="fa-solid fa-compass-drafting"></i> Listado de calibraciones | Bajas Logicas</h5>
    <div class="card-body">
        <div class="table-responsive" style="min-height: 600px;">
            <table class="table table-striped table-bordered first">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Equipo</th>
                        <th>Usuario</th>
                        <th>Ubicación</th>
                        <th>ID</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Num Serie</th>
                        <th>Alcance</th>
                        <th>SharePoint</th>
                        <th>Periodo verificación</th>
                        <th>Fecha de verificación</th>
                        <th>Estatus</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include '../include/sqlsrv.php';
                    include '../include/log-data.php';

                    $sql = "SELECT * FROM [dbo].[OperCalibraciones] where BajaLogica = '1' order by IdRegistro asc";

                    $result = sqlsrv_query($con, $sql);
                    while ($row = sqlsrv_fetch_array($result)) {
                        ?>
                        <tr>
                         
                            <td><?php echo $row['IdRegistro'] ?></td>
                            <td><?php echo $row['Equipo'] ?></td>
                            <td><?php echo $row['Usuario'] ?></td>
                            <td><?php echo $row['Ubicacion'] ?></td>
                            <td><?php echo $row['Clave'] ?></td>
                            <td><?php echo $row['Marca'] ?></td>
                            <td><?php echo $row['Modelo'] ?></td>
                            <td><?php echo $row['Nserie'] ?></td>
                            <td><?php echo $row['Alcance'] ?></td>
                            <td><a href="<?php echo $row['InfCalibracion']; ?>" target="_blank"><i class="fa-solid fa-paperclip"></i> Ver archivo</a></td>
                            <td><?php echo $row['PeriodoCalibracion'] ?> Meses</td>
                            <td>
                                <?php 
                                // Manejo seguro de la fecha como varchar
                                if (isset($row['FechaUltimaMod'])) {
                                    if ($row['FechaUltimaMod'] instanceof DateTime) {
                                        echo $row['FechaUltimaMod']->format('d/m/Y');
                                    } else {
                                        // Si es string, intentamos formatear
                                        $fecha = date_create($row['FechaUltimaMod']);
                                        echo $fecha ? $fecha->format('d/m/y H:i a') : $row['FechaUltimaMod'];
                                    }
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                // Obtener la fecha actual
                                $fechaHoy = new DateTime();

                                // Verificar si existe y es válida la fecha de verificación
                                if (isset($row['FechaUltimaMod']) && !empty($row['FechaUltimaMod'])) {
                                    try {
                                        $fechaCalibracion = $row['FechaUltimaMod'] instanceof DateTime 
                                            ? clone $row['FechaUltimaMod'] 
                                            : new DateTime($row['FechaUltimaMod']);
                                        
                                        // Sumar el período de verificación (en meses)
                                        $periodo = is_numeric($row['PeriodoCalibracion']) ? (int)$row['PeriodoCalibracion'] : 0;
                                        $fechaVencimiento = clone $fechaCalibracion;
                                        $fechaVencimiento->modify("+$periodo months");

                                        // Calcular la fecha de advertencia (1 semana antes)
                                        $fechaAdvertencia = clone $fechaVencimiento;
                                        $fechaAdvertencia->modify("-7 days");

                                        // Comparar y asignar color
                                        if ($fechaHoy > $fechaVencimiento) {
                                            // Rojo - vencido
                                            echo '<span class="badge badge-danger"><i class="fa-solid fa-triangle-exclamation"></i> Vencido</span>';
                                        } elseif ($fechaHoy >= $fechaAdvertencia && $fechaHoy <= $fechaVencimiento) {
                                            // Amarillo - por vencer
                                            echo '<span class="badge badge-warning"><i class="fa-solid fa-bell"></i> Por vencer</span>';
                                        } else {
                                            // Verde - en regla
                                            echo '<span class="badge badge-success"><i class="fa-regular fa-circle-check"></i> Vigente</span>';
                                        }
                                    } catch (Exception $e) {
                                        // En caso de error en el formato de fecha
                                        echo '<span class="badge badge-secondary"><i class="fa-solid fa-question"></i> Fecha inválida</span>';
                                    }
                                } else {
                                    // Si no hay fecha de verificación
                                    echo '<span class="badge badge-secondary"><i class="fa-solid fa-question"></i> Sin fecha</span>';
                                }
                                ?>
                            <td>
                                    <a
                                        href="../pages/mto-upd-calibraciones.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?php echo $row['IdRegistro']; ?>">
                                        <button type="button" class="btn btn-outline-danger"><i class="fa-regular fa-pen-to-square"></i></button>
                                    </a>      
<?php
// Obtener la fecha actual
$fechaHoy = new DateTime();

// Verificar si existe y es válida la fecha de verificación
if (isset($row['FechaUltimaMod']) && !empty($row['FechaUltimaMod'])) {
    try {
        $fechaCalibracion = $row['FechaUltimaMod'] instanceof DateTime 
            ? clone $row['FechaUltimaMod'] 
            : new DateTime($row['FechaUltimaMod']);
        
        // Sumar el período de verificación (en meses)
        $periodo = is_numeric($row['PeriodoCalibracion']) ? (int)$row['PeriodoCalibracion'] : 0;
        $fechaVencimiento = clone $fechaCalibracion;
        $fechaVencimiento->modify("+$periodo months");

        // Calcular la fecha de advertencia (1 semana antes)
        $fechaAdvertencia = clone $fechaVencimiento;
        $fechaAdvertencia->modify("-7 days");
// Mostrar botón si está vencido o por vencer
if ($fechaHoy > $fechaVencimiento || ($fechaHoy >= $fechaAdvertencia && $fechaHoy <= $fechaVencimiento)) {
    echo '
    <a href="../php/mto-mails-calibraciones-alerta.php?C0pH3Mu/DIi3V2/2dXvb/pg=' . urlencode($row['IdRegistro']) . '">
        <button type="button" class="btn btn-outline-success">
            <i class="fa-regular fa-envelope"></i>
        </button>
    </a>';
}


    } catch (Exception $e) {
        // Error en el formato de fecha, no mostramos nada
    }
}
// Si no hay fecha válida, no se muestra botón
?>

                                                                                                
                            </td>                                 
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>