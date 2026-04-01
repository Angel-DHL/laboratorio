<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-clipboard-check"></i> Muestras y Análisis (GENERAL)</h5>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped table-bordered first">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Calificación</th>
                        <th>Material</th>
                        <th>Operario</th>
                        <th>Analista</th>
                        <th>Estatus Análisis</th>
                        <th>Comentarios</th>
                        <th>Fecha de Registro</th>
                        <th>Fecha de Análisis</th>
                        <?php
                        // Lista de elementos
                        $elementos = [
                            'H2O', 'Zn', 'Pb', 'Fe', 'Ins', 'CaO', 'S', 'Cd', 'Cl', 'Cu', 'Al', 
                            'Mg', 'Si', 'MgO', 'PPC', 'C', 'Cr', 'P', 'B', 'Mn', 'Nb', 'Ta', 
                            'Ti', 'V', 'CaF2', 'SiO2', 'CaC03', 'C_fijo', 'Mv', 'Cenizas', 
                            'Volátiles', 'CF', 'N', 'Al_ppm', 'Ni', 'Sn', 'Mo', 'B_ppm', 
                            'Pb_ppm', 'N_ppm', 'Fe2O3', 'NaO2', 'Al2O3', 'SO3', 'MnO', 'ZnO', 'Rendimiento'
                        ];

                        // Generar encabezados de columna para cada elemento
                        foreach ($elementos as $elemento) {
                            echo "<th>{$elemento}</th>";
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include '../include/sqlsrv.php';
                    include '../include/log-data.php';

                    // Consulta SQL para obtener los registros de muestras y sus análisis correspondientes
                    $sql = "SELECT 
                                OM.IdMuestra,
                                CM.Material,
                                ORA.IdElemento,
                                ORA.Valor,
                                CUO.username AS Operario,
                                CUA.username AS Analista,
                                CEA.EstatusAnalisis,
                                OM.FechaRegistro,
                                OM.FechaAnalisis,
                                CC.Calificacion,
                                ISNULL(OM.JustificacionRechazo, '') AS Comentarios
                            FROM 
                                OperMuestras OM
                            LEFT JOIN 
                                OperResultadoAnalisis ORA ON OM.IdMuestra = ORA.IdMuestra
                            LEFT JOIN 
                                CatUsuarios CUO ON OM.IdUsuarioAnal = CUO.IdUsuario
                            LEFT JOIN 
                                CatUsuarios CUA ON OM.IdUsuarioOper = CUA.IdUsuario
                            LEFT JOIN 
                                CatEstatusAnalisis CEA ON OM.IdEstatusAnalisis = CEA.IdEstatusAnalisis
                            LEFT JOIN 
                                CatMateriales CM ON OM.IdMaterial = CM.IdMaterial
                            LEFT JOIN CatCalificaciones CC ON OM.IdCalificacion = CC.IdCalificacion
                            WHERE OM.IdMaterial BETWEEN 0 AND 19 and IdUbicacionMuestra = $IdUbicacionUs
                            ORDER BY 
                                OM.FechaRegistro DESC";

                    $result = sqlsrv_query($con, $sql);
                    if ($result === false) {
                        die(print_r(sqlsrv_errors(), true));
                    }

                    // Array para almacenar los resultados pivotados
                    $muestras = [];

                    // Procesar resultados
                    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                        $idMuestra = $row['IdMuestra'];
                        if (!isset($muestras[$idMuestra])) {
                            $muestras[$idMuestra] = [
                                'Calificacion' => $row['Calificacion'],
                                'Material' => $row['Material'],
                                'Operario' => $row['Operario'],
                                'Analista' => $row['Analista'],
                                'EstatusAnalisis' => $row['EstatusAnalisis'],
                                'Comentarios' => $row['Comentarios'],
                                'FechaRegistro' => $row['FechaRegistro']->format('d-m-Y'),
                                'FechaAnalisis' => isset($row['FechaAnalisis']) ? $row['FechaAnalisis']->format('d-m-Y') : ''
                            ];
                        }
                        $muestras[$idMuestra][$elementos[$row['IdElemento'] - 1]] = $row['Valor'];
                    }

                    $index = 1;
                    foreach ($muestras as $muestra) {
                        echo "<tr>";
                        echo "<td>{$index}</td>";
                        echo "<td>{$muestra['Calificacion']}</td>";
                        echo "<td>{$muestra['Material']}</td>";
                        echo "<td>{$muestra['Operario']}</td>";
                        echo "<td>{$muestra['Analista']}</td>";
                        echo "<td>{$muestra['EstatusAnalisis']}</td>";
                        echo "<td>" . htmlspecialchars($muestra['Comentarios']) . "</td>";
                        echo "<td>{$muestra['FechaRegistro']}</td>";
                        echo "<td>{$muestra['FechaAnalisis']}</td>";
                        foreach ($elementos as $elemento) {
                            echo "<td>" . (isset($muestra[$elemento]) ? $muestra[$elemento] : '') . "</td>";
                        }
                        echo "</tr>";
                        $index++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
