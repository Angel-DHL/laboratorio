<?php 

include '../include/sqlsrv.php';

$idMaterial = isset($_GET['C0pH3Mu/DIi3V2/2dXvb/DIi3V2pg']) ? $_GET['C0pH3Mu/DIi3V2/2dXvb/DIi3V2pg'] : '';

if (empty($idMaterial)) {
    die("No se proporcionó el idMaterial.");
}

// Consulta SQL para actualizar el IdEstatus
$sql = "UPDATE CatMateriales
        SET IdEstatus = CASE
                            WHEN IdEstatus = 1 THEN 2
                            WHEN IdEstatus = 2 THEN 1
                            ELSE IdEstatus
                        END
        WHERE IdMaterial = ? AND IdEstatus IN (1, 2)";

// Preparar la consulta
$params = array(&$idMaterial);
$stmt = sqlsrv_prepare($con, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Ejecutar la consulta
if (sqlsrv_execute($stmt) === false) {
    die(print_r(sqlsrv_errors(), true));
} else {
    // Redirigir a la página anterior después de la actualización
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// Cerrar la declaración y la conexión
sqlsrv_free_stmt($stmt);
sqlsrv_close($con);