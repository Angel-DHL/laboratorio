<?php
include '../include/sqlsrv.php';
date_default_timezone_set('America/Mexico_City');

// Si solo quiere consultar
if (isset($_POST['fetchOnly'])) {
    echo json_encode([
        'status' => 'ok',
        'data' => obtenerUltimos($con)
    ]);
    exit;
}

// POST normal - ahora solo recibimos idMuestra
$idMuestra = $_POST['idMuestra'] ?? null;

if (!$idMuestra) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => 'Falta el ID de muestra']);
    exit;
}

// Primero obtenemos el material asociado a la muestra
$sqlGetMaterial = "SELECT TOP 1 IdMaterial FROM OperMuestras WHERE IdMuestra = ?";
$paramsGetMaterial = [$idMuestra];
$stmtGetMaterial = sqlsrv_query($con, $sqlGetMaterial, $paramsGetMaterial);

if (!$stmtGetMaterial || !sqlsrv_has_rows($stmtGetMaterial)) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'msg' => 'Muestra no encontrada']);
    exit;
}

$row = sqlsrv_fetch_array($stmtGetMaterial, SQLSRV_FETCH_ASSOC);
$idMaterial = $row['IdMaterial'];

// Actualizar la FechaRecibo
$sqlUpdate = "UPDATE OperMuestras SET FechaRecibo = GETDATE() WHERE IdMuestra = ?";
$paramsUpdate = [$idMuestra];
$stmtUpdate = sqlsrv_query($con, $sqlUpdate, $paramsUpdate);

if (!$stmtUpdate) {
    echo json_encode(['status' => 'error', 'msg' => 'Error al actualizar: ' . print_r(sqlsrv_errors(), true)]);
    exit;
}

// Devolver últimos escaneos
echo json_encode([
    'status' => 'ok',
    'msg' => 'Registro actualizado correctamente',
    'data' => obtenerUltimos($con)
]);

// Función para obtener últimos registros (modificada para mostrar más información)
// Función para obtener últimos registros (modificada para incluir IdMuestra)
function obtenerUltimos($con) {
    $sqlQuery = "        SELECT TOP 4 
            M.IdMuestra,
            M.IdMaterial,
            C.Material,
            M.FechaRegistro,
            M.FechaRecibo,
            DATEDIFF(MINUTE, M.FechaRegistro, M.FechaRecibo) AS Minutos
        FROM OperMuestras M
        LEFT JOIN CatMateriales C ON M.IdMaterial = C.IdMaterial
        WHERE M.FechaRecibo IS NOT NULL
        ORDER BY M.FechaRecibo DESC
    ";
    $stmt = sqlsrv_query($con, $sqlQuery);
    $registros = [];

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $registros[] = [
            'IdMuestra' => $row['IdMuestra'], // Nuevo campo añadido
            'Material' => $row['Material'],
            'FechaRegistro' => $row['FechaRegistro'] ? $row['FechaRegistro']->format('Y-m-d H:i') : '',
            'FechaRecibo' => $row['FechaRecibo'] ? $row['FechaRecibo']->format('Y-m-d H:i') : '',
            'Minutos' => $row['Minutos']
        ];
    }

    return $registros;
}