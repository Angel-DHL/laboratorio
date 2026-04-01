<?php
include '../include/sqlsrv.php';

try {
    // Crear tabla temporal
    $setupQuery = "CREATE TABLE #TempResults (
        IdMuestra INT,
        IdMaterial INT,
        Material NVARCHAR(100),
        Elementos_Cumplen INT,
        Porcentaje_Cumplimiento DECIMAL(5,2),
        FechaAnalisis DATE,
        Dia INT,
        Mes INT,
        Anio INT,
        Proveedor NVARCHAR(100))";
    
    $stmt = sqlsrv_query($con, $setupQuery);
    if ($stmt === false) throw new Exception("Error al crear tabla temporal");

    // Insertar datos del SP
    $insertQuery = "INSERT INTO #TempResults EXEC sp_ReporteCumplimientoMaterialesDetalle";
    $stmt = sqlsrv_query($con, $insertQuery);
    if ($stmt === false) throw new Exception("Error al ejecutar SP");

    // Consulta principal
    $query = "SELECT 
            Anio,
            AVG(Porcentaje_Cumplimiento) AS Promedio_Cumplimiento,
            COUNT(*) AS Muestras
        FROM #TempResults
        GROUP BY Anio
        ORDER BY Anio";
    
    $stmt = sqlsrv_query($con, $query);
    if ($stmt === false) throw new Exception("Error en consulta principal");

    $data = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $row['Promedio_Cumplimiento'] = round(floatval($row['Promedio_Cumplimiento']), 2);
        $data[] = $row;
    }

    // Limpieza
    $cleanup = "DROP TABLE #TempResults";
    sqlsrv_query($con, $cleanup);

    // Respuesta
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'data' => $data,
        'meta' => ['umbral_cumplimiento' => 95]
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'errors' => sqlsrv_errors()
    ]);
}
?>

