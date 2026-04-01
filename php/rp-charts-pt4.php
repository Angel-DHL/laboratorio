<?php
include '../include/sqlsrv.php';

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
    AND OM.FechaAnalisis >= DATEADD(WEEK, DATEDIFF(WEEK, 0, GETDATE()), 0)  -- inicio del día actual
    AND OM.FechaAnalisis <  DATEADD(WEEK, DATEDIFF(WEEK, 0, GETDATE()) + 1, 0) -- inicio del día siguiente
GROUP BY 
    OM.Proveedor
ORDER BY 
    PromedioHumedad DESC;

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
        "anio" => $row["Proveedor"],
        "promedio" => $row["PromedioHumedad"]
    ];
}

header('Content-Type: application/json');
echo json_encode($data);
