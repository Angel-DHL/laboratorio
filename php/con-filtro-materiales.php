<?php 
include '../include/sqlsrv.php';

if (isset($_POST['IdMaterial'])) {
    $idMaterial = $_POST['IdMaterial'];
    $IdUbicacionMuestra = $_POST['IdUbicacionMuestra'];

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
                OM.Identificacion,
                OM.Remision,
                OM.PlacaTolva,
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
            LEFT JOIN
                CatCalificaciones CC ON OM.IdCalificacion = CC.IdCalificacion
            WHERE OM.IdMaterial = ? and OM.IdUbicacionMuestra = ?
            ORDER BY 
                OM.FechaRegistro DESC";

    $params = array($idMaterial,$IdUbicacionMuestra);
    $result = sqlsrv_query($con, $sql, $params);
    if ($result === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $elementos = ['H2O', 'Zn', 'Pb', 'Fe', 'Ins', 'CaO', 'S', 'Cd', 'Cl', 'Cu', 'Al', 'Mg', 'Si', 'MgO', 'PPC', 'C', 'Cr', 'P', 'B', 'Mn', 'Nb', 'Ta', 'Ti', 'V', 'CaF2', 'SiO2', 'CaC03', 'C_fijo', 'Mv', 'Cenizas', 'Volátiles', 'CF', 'N', 'Al_ppm', 'Ni', 'Sn', 'Mo', 'B_ppm', 'Pb_ppm', 'N_ppm', 'Fe2O3', 'NaO2', 'Al2O3', 'SO3', 'MnO', 'ZnO', 'Rendimiento'];

    $muestras = [];
    $elementos_con_valores = array_fill_keys($elementos, false);

    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        $idMuestra = $row['IdMuestra'];
        if (!isset($muestras[$idMuestra])) {
            $muestras[$idMuestra] = [
                'Calificacion' => $row['Calificacion'],
                'Material' => $row['Material'],
                'Operario' => $row['Operario'],
                'Analista' => $row['Analista'],
                'Identificacion' => $row['Identificacion'],
                'Remision' => $row['Remision'],
                'PlacaTolva' => $row['PlacaTolva'],
                'EstatusAnalisis' => $row['EstatusAnalisis'],
                'Comentarios' => $row['Comentarios'],
                'FechaRegistro' => $row['FechaRegistro']->format('d-m-Y'),
                'FechaAnalisis' => isset($row['FechaAnalisis']) ? $row['FechaAnalisis']->format('d-m-Y') : ''
            ];
        }

        $elemento = $elementos[$row['IdElemento'] - 1];
        $valor = $row['Valor'];

        if ($valor !== null && $valor !== '') {
            $elementos_con_valores[$elemento] = true;
        }

        $muestras[$idMuestra][$elemento] = $valor;
    }

    // Generar encabezados de columna solo con las columnas que tienen valores
    $columnasVisibles = array_filter($elementos, function($elemento) use ($elementos_con_valores) {
        return $elementos_con_valores[$elemento];
    });

    echo "<thead><tr>";
    echo "<th>#</th>";
    echo "<th>Calificación</th>";
    echo "<th>Material</th>";
    echo "<th>Usuario</th>";
    echo "<th>Analista</th>";
    echo "<th>Identificacion / Remisón </th>";
    echo "<th>Estatus Análisis</th>";
    echo "<th>Comentarios</th>";
    echo "<th>Fecha de Registro</th>";
    echo "<th>Fecha de Análisis</th>";
    foreach ($columnasVisibles as $columna) {
        echo "<th>{$columna}</th>";
    }
    echo "</tr></thead><tbody>";

    $index = 1;
    foreach ($muestras as $muestra) {
        echo "<tr>";
        echo "<td>{$index}</td>";
        echo "<td>{$muestra['Calificacion']}</td>";
        echo "<td>{$muestra['Material']}</td>";
        echo "<td>{$muestra['Operario']}</td>";
        echo "<td>{$muestra['Analista']}</td>";
        echo "<td>{$muestra['Identificacion']}  {$muestra['Remision']} {$muestra['PlacaTolva']}</td>";
        echo "<td>{$muestra['EstatusAnalisis']}</td>";
        echo "<td>" . htmlspecialchars($muestra['Comentarios']) . "</td>";
        echo "<td>{$muestra['FechaRegistro']}</td>";
        echo "<td>{$muestra['FechaAnalisis']}</td>";
        foreach ($columnasVisibles as $columna) {
            echo "<td>" . (isset($muestra[$columna]) ? $muestra[$columna] : '') . "</td>";
        }
        echo "</tr>";
        $index++;
    }
    echo "</tbody>";
}
?>
