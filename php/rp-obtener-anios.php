<?php
header('Content-Type: application/json');
include '../include/sqlsrv.php';

$query = "SELECT DISTINCT YEAR(FechaAnalisis) AS Anio FROM sp_ReporteCumplimientoMateriales ORDER BY Anio DESC";
$stmt = sqlsrv_query($con, $query);

$anios = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $anios[] = $row['Anio'];
}

echo json_encode($anios);
