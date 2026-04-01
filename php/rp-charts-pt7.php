<?php
include '../include/sqlsrv.php';

try {
    // Crear tabla temporal
    $setupQuery = "CREATE TABLE #tmpCumplimiento (
        IdMuestra INT,
        IdMaterial INT,
        Material VARCHAR(100),
        Elementos_Cumplen INT,
        Porcentaje_Cumplimiento DECIMAL(10,2),
        FechaAnalisis DATE,
        Dia INT,
        Mes INT,
        Anio INT,
        Proveedor VARCHAR(100)
    )";
    
    $stmt = sqlsrv_query($con, $setupQuery);
    if ($stmt === false) throw new Exception("Error al crear tabla temporal");

    // Insertar datos del SP
    $insertQuery = "INSERT INTO #tmpCumplimiento EXEC [dbo].[sp_ReporteCumplimientoMaterialesDetalle]";
    $stmt = sqlsrv_query($con, $insertQuery);
    if ($stmt === false) throw new Exception("Error al ejecutar SP");

    // Consulta principal con filtro para excluir NULLs
    $query = "SELECT
                Proveedor,
                CAST(ROUND(AVG(Porcentaje_Cumplimiento), 0) AS INT) AS PorcentajeCumplimiento
              FROM #tmpCumplimiento
              WHERE Anio = YEAR(GETDATE())
              AND Proveedor IS NOT NULL  -- Excluye registros con NULL
              GROUP BY Proveedor
              ORDER BY PorcentajeCumplimiento DESC";

    $stmt = sqlsrv_query($con, $query);
    if ($stmt === false) throw new Exception("Error en consulta principal");

    $data = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $data[] = $row;
    }

    // Limpieza
    $cleanup = "DROP TABLE #tmpCumplimiento";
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