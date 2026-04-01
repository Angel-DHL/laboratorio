<?php
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Insumos_All.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Agregar BOM para que Excel reconozca correctamente los caracteres especiales (tildes, ñ)
echo "\xEF\xBB\xBF";

include '../include/sqlsrv.php';

$elementos = [
    'H2O', 'Zn', 'Pb', 'Fe', 'Ins', 'CaO', 'S', 'Cd', 'Cl', 'Cu', 'Al', 
    'Mg', 'Si', 'MgO', 'PPC', 'C', 'Cr', 'P', 'B', 'Mn', 'Nb', 'Ta', 
    'Ti', 'V', 'CaF2', 'SiO2', 'CaC03', 'C_fijo', 'Mv', 'Cenizas', 
    'Volátiles', 'CF', 'N', 'Al_ppm', 'Ni', 'Sn', 'Mo', 'B_ppm', 
    'Pb_ppm', 'N_ppm', 'Fe2O3', 'NaO2', 'Al2O3', 'SO3', 'MnO', 'ZnO', 'Rendimiento'
];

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
        LEFT JOIN 
            CatCalificaciones CC ON OM.IdCalificacion = CC.IdCalificacion
        WHERE OM.IdMaterial BETWEEN 0 AND 19
        ORDER BY 
            OM.FechaRegistro DESC";

$result = sqlsrv_query($con, $sql);
if ($result === false) {
    die(print_r(sqlsrv_errors(), true));
}

$muestras = [];
while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    $idMuestra = $row['IdMuestra'];
    if (!isset($muestras[$idMuestra])) {
        $muestras[$idMuestra] = [
            'IdMuestra' => $row['IdMuestra'],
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
    // Mapeo seguro del valor si el IdElemento está en rango
    if ($row['IdElemento'] > 0 && $row['IdElemento'] <= count($elementos)) {
        $muestras[$idMuestra][$elementos[$row['IdElemento'] - 1]] = $row['Valor'];
    }
}

echo '<table border="1">';
echo '<thead><tr>';
echo '<th>#</th>';
echo '<th>Calificación</th>';
echo '<th>Material</th>';
echo '<th>Operario</th>';
echo '<th>Analista</th>';
echo '<th>Estatus Análisis</th>';
echo '<th>Comentarios</th>';
echo '<th>Fecha de Registro</th>';
echo '<th>Fecha de Análisis</th>';
foreach ($elementos as $elemento) {
    echo "<th>{$elemento}</th>";
}
echo '</tr></thead>';
echo '<tbody>';

foreach ($muestras as $muestra) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($muestra['IdMuestra']) . '</td>';
    echo '<td>' . htmlspecialchars($muestra['Calificacion'] ?? '') . '</td>';
    echo '<td>' . htmlspecialchars($muestra['Material'] ?? '') . '</td>';
    echo '<td>' . htmlspecialchars($muestra['Operario'] ?? '') . '</td>';
    echo '<td>' . htmlspecialchars($muestra['Analista'] ?? '') . '</td>';
    echo '<td>' . htmlspecialchars($muestra['EstatusAnalisis'] ?? '') . '</td>';
    echo '<td>' . htmlspecialchars($muestra['Comentarios'] ?? '') . '</td>';
    echo '<td>' . htmlspecialchars($muestra['FechaRegistro'] ?? '') . '</td>';
    echo '<td>' . htmlspecialchars($muestra['FechaAnalisis'] ?? '') . '</td>';
    foreach ($elementos as $elemento) {
        $val = isset($muestra[$elemento]) ? $muestra[$elemento] : '';
        echo '<td>' . htmlspecialchars($val) . '</td>';
    }
    echo '</tr>';
}
echo '</tbody></table>';
?>
