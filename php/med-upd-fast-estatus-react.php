<?php
include '../include/sqlsrv.php'; // Asegúrate de que este archivo contenga la configuración y conexión a la base de datos

// Obtener parámetros GET
$IdMuestra = isset($_GET['C0pH3Mu/DIi3V2/2dXvb/pg']) ? $_GET['C0pH3Mu/DIi3V2/2dXvb/pg'] : '';

if ($IdMuestra) {
    // Consulta SQL de actualización
    $sql = "UPDATE [dbo].[OperMuestras] 
            SET IdEstatusAnalisis = '1' 
            WHERE IdMuestra = ? ";

    // Preparar los parámetros
    $params = array($IdMuestra);

    // Mostrar la consulta SQL para verificar
    echo "Consulta SQL: " . $sql . "<br>";
    echo "Parámetros: IdMuestra = $IdMuestra<br>";

    // Preparar y ejecutar la consulta
    $stmt = sqlsrv_query($con, $sql, $params);

    if ($stmt === false) {
        echo "Error al ejecutar la consulta.";
        die(print_r(sqlsrv_errors(), true));
    } else {
        // Redirigir a la página anterior
        echo "<script>
                alert('Muestra reactivada.');
                window.history.back();
              </script>";
    }

    // Liberar el statement
    sqlsrv_free_stmt($stmt);
} else {
    echo "Parámetros IdMuestra son requeridos.";
}

// Cerrar la conexión
sqlsrv_close($con);
?>
