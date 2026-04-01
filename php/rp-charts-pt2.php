<?php
include '../include/sqlsrv.php';

$sql = "SELECT 
    YEAR(OM.FechaAnalisis) AS Anio,
    MONTH(OM.FechaAnalisis) AS Mes,
    ROUND(AVG(COALESCE(ORA.Valor, 0)), 2) AS PromedioMensualHumedad
FROM 
    OperResultadoAnalisis ORA
INNER JOIN 
    OperMuestras OM ON ORA.IdMuestra = OM.IdMuestra
INNER JOIN 
    CatElementos CE ON ORA.IdElemento = CE.IdElemento
WHERE 
    OM.IdEstatusAnalisis = '2'
    AND OM.IdMaterial IN (2, 3)
    AND CE.Nombre = 'H2O'
GROUP BY 
    YEAR(OM.FechaAnalisis), MONTH(OM.FechaAnalisis)
ORDER BY 
    Anio, Mes;

";

$stmt = sqlsrv_query($con, $sql);

if ($stmt === false) {
    // Manejo de error en la consulta
    die(print_r(sqlsrv_errors(), true));
}

$data = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    // Formatear Mes para que siempre tenga dos dígitos (ej. 01, 02, ... 12)
    $mes_formateado = str_pad($row["Mes"], 2, "0", STR_PAD_LEFT);
    // Crear string Anio-Mes para mostrar en la gráfica
    $anioMes = $row["Anio"] . "-" . $mes_formateado;

    $data[] = [
        "anio" => $anioMes,
        "promedio" => round($row["PromedioMensualHumedad"], 2)
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
