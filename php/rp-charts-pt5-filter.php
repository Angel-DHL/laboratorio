<?php
include '../include/sqlsrv.php';

// Obtener la fecha del parámetro GET, o usar la fecha actual si no se proporciona
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

// Convertir a formato inicio y fin del día
$fechaInicio = $fecha . " 00:00:00";
$fechaFin = $fecha . " 23:59:59";

$sql = "SELECT 
    OM.Proveedor AS Proveedor,
    ROUND(AVG(COALESCE(ORA.Valor, 0)), 2) AS PromedioHumedad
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
    AND OM.FechaAnalisis BETWEEN ? AND ?
GROUP BY 
    OM.Proveedor
ORDER BY 
    PromedioHumedad DESC";

$params = [$fechaInicio, $fechaFin];
$stmt = sqlsrv_query($con, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$data = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $data[] = [
        "anio" => $row["Proveedor"],
        "promedio" => $row["PromedioHumedad"]
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
