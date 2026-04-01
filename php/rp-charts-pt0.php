<?php
include '../include/sqlsrv.php';

$sql = "WITH DatosFiltrados AS (
    SELECT 
        ORA.Valor,
        OM.FechaAnalisis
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
        AND ORA.Valor IS NOT NULL
),
TrimestreActual AS (
    SELECT 
        DATEPART(QUARTER, GETDATE()) AS Trimestre,
        YEAR(GETDATE()) AS Anio
),
PromediosAnuales AS (
    SELECT 
        CAST(YEAR(FechaAnalisis) AS VARCHAR(4)) AS Periodo,
        ROUND(AVG(Valor), 2) AS PromedioHumedad,
        0 AS Orden
    FROM DatosFiltrados
    WHERE YEAR(FechaAnalisis) IN (YEAR(GETDATE()), YEAR(GETDATE()) - 1)
    GROUP BY YEAR(FechaAnalisis)
),
PromediosTrimestresCerrados AS (
    SELECT 
        CAST(YEAR(FechaAnalisis) AS VARCHAR(4)) + ' - Trim ' + CAST(DATEPART(QUARTER, FechaAnalisis) AS VARCHAR(1)) AS Periodo,
        ROUND(AVG(Valor), 2) AS PromedioHumedad,
        1 AS Orden
    FROM DatosFiltrados, TrimestreActual TA
    WHERE 
        YEAR(FechaAnalisis) = TA.Anio
        AND DATEPART(QUARTER, FechaAnalisis) < TA.Trimestre
    GROUP BY YEAR(FechaAnalisis), DATEPART(QUARTER, FechaAnalisis)
),
PromedioTrimestreActual AS (
    SELECT 
        CAST(YEAR(FechaAnalisis) AS VARCHAR(4)) + ' - Trim ' + CAST(DATEPART(QUARTER, FechaAnalisis) AS VARCHAR(1)) + ' (Actual)' AS Periodo,
        ROUND(AVG(Valor), 2) AS PromedioHumedad,
        2 AS Orden
    FROM DatosFiltrados, TrimestreActual TA
    WHERE 
        YEAR(FechaAnalisis) = TA.Anio
        AND DATEPART(QUARTER, FechaAnalisis) = TA.Trimestre
    GROUP BY YEAR(FechaAnalisis), DATEPART(QUARTER, FechaAnalisis)
),
DesgloseMensualTrimestreActual AS (
    SELECT 
        CAST(YEAR(FechaAnalisis) AS VARCHAR(4)) + '-' + RIGHT('0' + CAST(MONTH(FechaAnalisis) AS VARCHAR(2)), 2) AS Periodo,
        ROUND(AVG(Valor), 2) AS PromedioHumedad,
        3 AS Orden
    FROM DatosFiltrados, TrimestreActual TA
    WHERE 
        YEAR(FechaAnalisis) = TA.Anio
        AND DATEPART(QUARTER, FechaAnalisis) = TA.Trimestre
    GROUP BY YEAR(FechaAnalisis), MONTH(FechaAnalisis)
)

SELECT Periodo, PromedioHumedad, Orden FROM PromediosAnuales
UNION ALL
SELECT Periodo, PromedioHumedad, Orden FROM PromediosTrimestresCerrados
UNION ALL
SELECT Periodo, PromedioHumedad, Orden FROM PromedioTrimestreActual
UNION ALL
SELECT Periodo, PromedioHumedad, Orden FROM DesgloseMensualTrimestreActual
ORDER BY Orden, Periodo;
";

$stmt = sqlsrv_query($con, $sql);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$data = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $data[] = [
        "anio" => $row["Periodo"],      // Eje X
        "promedio" => $row["PromedioHumedad"] // Eje Y
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
?>
