<?php
include '../include/sqlsrv-debug.php';

header('Content-Type: application/json');

try {
    if (!isset($_POST['idUbicacion'])) {
        throw new Exception('No se recibió el parámetro idUbicacion');
    }

    $idUbicacion = (int)$_POST['idUbicacion'];
    if ($idUbicacion <= 0) {
        throw new Exception('ID de ubicación no válido');
    }

    // Consulta corregida usando IdUbicacion en lugar de UbicacionF
    $query = "SELECT IdCuadrilla, Cuadrilla 
              FROM EODCuadrillas 
              WHERE IdUbicacion = ? 
              ORDER BY Cuadrilla";
    
    $params = array($idUbicacion);
    $result = sqlsrv_query($con, $query, $params);
    
    if ($result === false) {
        throw new Exception('Error en la consulta: ' . print_r(sqlsrv_errors(), true));
    }

    $cuadrillas = array();
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        $cuadrillas[] = $row;
    }

    echo json_encode($cuadrillas);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array('error' => $e->getMessage()));
}
?>