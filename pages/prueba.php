<?php
// Verificar si el parámetro existe en la URL
if (isset($_GET['C0pH3Mu/DIi3V2/2dXvb/DIi3V2pg'])) {
    $clavepersonal = $_GET['C0pH3Mu/DIi3V2/2dXvb/DIi3V2pg'];

    // Incluir archivo de conexión
    include '../include/sqlsrv.php';

    // Verificar la conexión
    if (!$con) {
        die("Error en la conexión: " . print_r(sqlsrv_errors(), true));
    }

    // Consulta para obtener los datos más recientes y no nulos
    $sql = "SELECT 
            (SELECT TOP 1 PESO FROM OperConsultasInternos WHERE NSS = ? AND PESO IS NOT NULL ORDER BY Fecha DESC) AS PESO,
            (SELECT TOP 1 TALLA FROM OperConsultasInternos WHERE NSS = ? AND TALLA IS NOT NULL ORDER BY Fecha DESC) AS TALLA,
            (SELECT TOP 1 IMC FROM OperConsultasInternos WHERE NSS = ? AND IMC IS NOT NULL ORDER BY Fecha DESC) AS IMC,
            (SELECT TOP 1 CLASIFICACI_N FROM OperConsultasInternos WHERE NSS = ? AND CLASIFICACI_N IS NOT NULL ORDER BY Fecha DESC) AS CLASIFICACION,
            (SELECT TOP 1 fc FROM OperConsultasInternos WHERE NSS = ? AND fc IS NOT NULL ORDER BY Fecha DESC) AS fc,
            (SELECT TOP 1 fr FROM OperConsultasInternos WHERE NSS = ? AND fr IS NOT NULL ORDER BY Fecha DESC) AS fr,
            (SELECT TOP 1 ta FROM OperConsultasInternos WHERE NSS = ? AND ta IS NOT NULL ORDER BY Fecha DESC) AS ta,
            (SELECT TOP 1 SO2 FROM OperConsultasInternos WHERE NSS = ? AND SO2 IS NOT NULL ORDER BY Fecha DESC) AS SO2,
            (SELECT TOP 1 TEMPERATURA FROM OperConsultasInternos WHERE NSS = ? AND TEMPERATURA IS NOT NULL ORDER BY Fecha DESC) AS TEMPERATURA,
            (SELECT TOP 1 ANTECEDENTES_HEREDOFAMILIARES FROM OperConsultasInternos WHERE NSS = ? AND ANTECEDENTES_HEREDOFAMILIARES IS NOT NULL ORDER BY Fecha DESC) AS ANTECEDENTES_HEREDOFAMILIARES,
            (SELECT TOP 1 ANTECEDENTES_PATOLOGICOS FROM OperConsultasInternos WHERE NSS = ? AND ANTECEDENTES_PATOLOGICOS IS NOT NULL ORDER BY Fecha DESC) AS ANTECEDENTES_PATOLOGICOS,
            (SELECT TOP 1 ANT_PERS_NO_PATOLOGICOS FROM OperConsultasInternos WHERE NSS = ? AND ANT_PERS_NO_PATOLOGICOS IS NOT NULL ORDER BY Fecha DESC) AS ANT_PERS_NO_PATOLOGICOS,
            (SELECT TOP 1 ANT_GINE_OBSTETRICOS FROM OperConsultasInternos WHERE NSS = ? AND ANT_GINE_OBSTETRICOS IS NOT NULL ORDER BY Fecha DESC) AS ANT_GINE_OBSTETRICOS,
            (SELECT TOP 1 ANT_PERS_PATOLOGICOS FROM OperConsultasInternos WHERE NSS = ? AND ANT_PERS_PATOLOGICOS IS NOT NULL ORDER BY Fecha DESC) AS ANT_PERS_PATOLOGICOS
    ";

    $params = array_fill(0, 14, $clavepersonal); // Crear un array con 14 copias del mismo parámetro
    $result = sqlsrv_query($con, $sql, $params);

    // Inicializar variables
    $peso = $talla = $fc = $fr = $ta = $so2 = $temperatura = '';
    $ANTECEDENTES_HEREDOFAMILIARES = $ANTECEDENTES_PATOLOGICOS = $ANT_PERS_NO_PATOLOGICOS = $ANT_GINE_OBSTETRICOS = $ANT_PERS_PATOLOGICOS = '';

    // Verificar si se obtuvo un resultado
    if ($result) {
        if ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            $peso = $row['PESO'];
            $talla = $row['TALLA'];
            $fc = $row['fc'];
            $fr = $row['fr'];
            $ta = $row['ta'];
            $so2 = $row['SO2'];
            $temperatura = $row['TEMPERATURA'];
            $ANTECEDENTES_HEREDOFAMILIARES = $row['ANTECEDENTES_HEREDOFAMILIARES'];
            $ANTECEDENTES_PATOLOGICOS = $row['ANTECEDENTES_PATOLOGICOS'];
            $ANT_PERS_NO_PATOLOGICOS = $row['ANT_PERS_NO_PATOLOGICOS'];
            $ANT_GINE_OBSTETRICOS = $row['ANT_GINE_OBSTETRICOS'];
            $ANT_PERS_PATOLOGICOS = $row['ANT_PERS_PATOLOGICOS'];
        }
    } else {
        die("Error en la consulta: " . print_r(sqlsrv_errors(), true));
    }

    // Cerrar la conexión
    sqlsrv_close($con);
} else {
    die("Parámetro 'C0pH3Mu/DIi3V2/2dXvb/DIi3V2pg' no encontrado en la URL.");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <script>
        window.onload = function () {
            // Obtener el input de fecha
            var fechaInput = document.getElementById("dates");

            // Obtener la fecha actual
            var hoy = new Date();
            var dia = ("0" + hoy.getDate()).slice(-2);
            var mes = ("0" + (hoy.getMonth() + 1)).slice(-2);
            var anio = hoy.getFullYear();

            // Establecer el valor del input con la fecha actual en formato YYYY-MM-DD
            fechaInput.value = anio + "-" + mes + "-" + dia;

            // Hacer que el campo no se pueda editar
            fechaInput.readOnly = true;
        }
    </script>
</head>

<body>
    <div class="row">
        <!-- ============================================================== -->
        <!-- basic table -->
        <!-- ============================================================== -->
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="card">
                <h5 class="card-header"><i class="fa-solid fa-hospital-user"></i> Registrar Atención</h5>
                <div class="card-body">
                    <div class="table-responsive" style="height:500px;">
                        <form id="AltaUsForm" action="../php/enf-insert-atencion.php" method="POST">
                            <input type="hidden" name="NSS" value="<?php print ($clavepersonal); ?>">

                            <input class="form-control" type="hidden" name="ANTECEDENTES_HEREDOFAMILIARES" value="<?php print ($ANTECEDENTES_HEREDOFAMILIARES); ?>">
                            <input class="form-control" type="hidden" name="ANTECEDENTES_PATOLOGICOS" value="<?php print ($ANTECEDENTES_PATOLOGICOS); ?>">
                            <input class="form-control" type="hidden" name="ANT_PERS_NO_PATOLOGICOS" value="<?php print ($ANT_PERS_NO_PATOLOGICOS); ?>">
                            <input class="form-control" type="hidden" name="ANT_GINE_OBSTETRICOS" value="<?php print ($ANT_GINE_OBSTETRICOS); ?>">
                            <input class="form-control" type="hidden" name="ANT_PERS_PATOLOGICOS" value="<?php print ($ANT_PERS_PATOLOGICOS); ?>">

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="PESO" class="col-form-label">Peso</label>
                                    <input name="PESO" type="text" class="form-control" placeholder="Peso"
                                        value="<?php echo htmlspecialchars($peso); ?>" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="TALLA" class="col-form-label">Talla</label>
                                    <input name="TALLA" type="text" class="form-control" placeholder="Talla"
                                        value="<?php echo htmlspecialchars($talla); ?>" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="fc" class="col-form-label">Fc</label>
                                    <input name="fc" type="text" class="form-control" placeholder="Fc"
                                        value="<?php // echo htmlspecialchars($fc); ?>" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="fr" class="col-form-label">Fr</label>
                                    <input name="fr" type="text" class="form-control" placeholder="Fr"
                                        value="<?php // echo htmlspecialchars($fr); ?>" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="ta" class="col-form-label">Ta</label>
                                    <input name="ta" type="text" class="form-control" placeholder="Ta"
                                        value="<?php // echo htmlspecialchars($ta); ?>" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="SO2" class="col-form-label">So2</label>
                                    <input name="SO2" type="text" class="form-control" placeholder="So2"
                                        value="<?php // echo htmlspecialchars($so2); ?>" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="TEMPERATURA" class="col-form-label">Temp</label>
                                    <input name="TEMPERATURA" type="text" class="form-control" placeholder="Temp"
                                        value="<?php // echo htmlspecialchars($temperatura); ?>" required>
                                </div>
                            </div>

                            <h5 class="card-header"></h5>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="IdGrupo" class="col-form-label">Aparatos & Sistemas</label>
                                    <select class="form-control" name="IdGrupo" id="IdGrupo" required>
                                        <option selected disabled value="">Selecciona una opción:</option>
                                        <?php

                                        include ('../include/sqlsrv2.php');

                                        $query = sqlsrv_query($con, "SELECT * FROM dbo.CatGrupos_2 where Grupo !='Otros' order by Grupo ASC");
                                        while ($valores = sqlsrv_fetch_array($query)) {
                                            echo '<option  value="' . $valores['IdGrupo'] . '">' . $valores['Grupo'] . '</option>';
                                        }
                                        ?>
                                    </select required>

                                </div>
                                <div class="form-group col-md-6">
                                    <label for="DIAGNOSTICOLARGO" class="col-form-label">Diagnostico</label>
                                    <select class="form-control" name="IdDiagnostico" id="IdDiagnostico" required>
                                    <option selected disabled value="" ><label style="color: red;">Selecciona primero un Aparatos o Sistema</label></option>        
                                </select required>
                                </div>
                            </div>
                   

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="PADECIMIENTO_ACTUAL" class="col-form-label">Padecimiento</label>
                                    <textarea name="PADECIMIENTO_ACTUAL" type="text" class="form-control"
                                        placeholder="Ingresa el Padecimiento"
                                        value="<?php // echo htmlspecialchars($temperatura); ?>" required></textarea>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="DIAGNOSTICOLARGO" class="col-form-label">Diagnostico enfermeria</label>
                                    <textarea name="DIAGNOSTICOLARGO" type="text" class="form-control"
                                        placeholder="Ingresa el Diagnostico"
                                        value="<?php // echo htmlspecialchars($temperatura); ?>" required></textarea>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="TRATAMIENTO" class="col-form-label">Intervención</label>
                                    <textarea name="TRATAMIENTO" type="text" class="form-control"
                                        placeholder="Ingresa el Intervención"
                                        value="<?php // echo htmlspecialchars($temperatura); ?>" required></textarea>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="NOTAS" class="col-form-label">Observaciónes</label>
                                    <textarea name="NOTAS" type="text" class="form-control"
                                        placeholder="Ingresa Observación"
                                        value="<?php // echo htmlspecialchars($temperatura); ?>" required></textarea>
                                </div>
                            </div>


                            

                            <div class="form-group col-md-6">
                                <label class="col-form-label">Registrar</label>
                                <button type="submit" class="form-control"
                                    style="background-color: #28B463; color: white; cursor:pointer;"><i
                                        class="fa-solid fa-circle-check"></i>&nbsp;Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- end basic table -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- striped table -->
        <!-- ============================================================== -->
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-header pills-regular">
                                        <ul class="nav nav-pills card-header-pills" id="myTab2" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="card-pills-1" data-toggle="tab" href="#card-pill-1" role="tab" aria-controls="card-1" aria-selected="true">Card Tab 1</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="card-pills-2" data-toggle="tab" href="#card-pill-2" role="tab" aria-controls="card-2" aria-selected="false">Card Tab 2</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="card-pills-3" data-toggle="tab" href="#card-pill-3" role="tab" aria-controls="card-3" aria-selected="false">Card Tab 3</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="card-body">
                                        <div class="tab-content" id="myTabContent2">
                                            <div class="tab-pane fade show active" id="card-pill-1" role="tabpanel" aria-labelledby="card-tab-1">
                                                <p>Curabitur scelerisque leo at lectus mollis, ac dictum lectus fermentum. Donec vitae tellus sapien. Etiam odio erat, egestas sit amet risus eu, interdum sodales metus. </p>
                                                <p>
                                                    Phasellus vulputate dui quam, a pretium lorem vestibulum nec. Cras risus nisi, sollicitudin eget dui eu, porta tincidunt sem. Donec consectetur, leo vel tincidunt imperdiet, nibh nisl consectetur orci, ut porttitor purus dui vitae nibh. Donec ut rhoncus elit, eget aliquam enim. </p>
                                            </div>
                                            <div class="tab-pane fade" id="card-pill-2" role="tabpanel" aria-labelledby="card-tab-2">
                                                <p>Etiam libero metus, dapibus vel sollicitudin vel, cursus sit amet urna. Nam imperdiet sem et purus varius aliquam. </p>
                                                <p>
                                                    Proin pulvinar diam tempor auctor egestas. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec consectetur, leo vel tincidunt imperdiet, nibh nisl consectetur orci, ut porttitor purus dui vitae nibh. Donec ut rhoncus elit, eget aliquam enim. </p>
                                            </div>
                                            <div class="tab-pane fade" id="card-pill-3" role="tabpanel" aria-labelledby="card-tab-3">
                                                <p>Donec vitae tellus sapietiam odio erat, egestas sit amet risus euabitur scelerisque leo at lectus mollis, ac dictum lectus fermentum. interdum sodales metus. </p>
                                                <p>
                                                    Cras risus nisi, sollicitudin eget dui eu porta tincidunt sem. Donec consectetur, leo vel tincidunt imperdiet, nibh nisl consectetur orci, ut porttitor purus dui vitae nibh. Donec ut rhoncus elit, eget aliquam enim. </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    </div>
</body>

</html>