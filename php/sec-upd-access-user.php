<?php
include '../include/sqlsrv.php';
$Cv = $_GET['Cv'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los valores de los checkboxes del formulario
    $newAdminValue = isset($_POST['PermAdm']) ? 1 : 0;
    $newAnalisisValue = isset($_POST['PermAnalisis']) ? 1 : 0;
    $newMuestreoValue = isset($_POST['PermMuestreo']) ? 1 : 0;
    $newInsumosValue = isset($_POST['PermInsumos']) ? 1 : 0;
    $newPolvoZnValue = isset($_POST['PermPolvoZn']) ? 1 : 0;
    $newChatarraValue = isset($_POST['PermChatarra']) ? 1 : 0;
    $newCqElementosValue = isset($_POST['PermCqElementos']) ? 1 : 0;
    $newCqOxidosValue = isset($_POST['PermCqOxidos']) ? 1 : 0;
    $newMetrologValue = isset($_POST['Permmet']) ? 1 : 0;
    $neweodValue = isset($_POST['Permeod']) ? 1 : 0;

    // Id del usuario
    $idUsuario = $Cv;
    $idEstatus = 1;

    // Obtener la fecha y hora actual en la zona de Guadalajara/Monterrey
    $fechaActualizacion = new DateTime('now', new DateTimeZone('America/Mexico_City'));
    $fechaFormateada = $fechaActualizacion->format('Y-m-d H:i:s');

    // Actualizar los valores en la base de datos
    $updateQuery = "UPDATE CATPERMISOS SET 
                    Administrador = ?, 
                    Analisis = ?, 
                    Muestreo = ?, 
                    Insumos = ?, 
                    PolvoZn = ?, 
                    Chatarra = ?, 
                    CqElementos = ?, 
                    CqOxidos = ?, 
                    Metrologia = ?,
                    Eads = ?,
                    FechaActualizacion = ?
                    WHERE IdUsuario = ? AND IdEstatus = ?";

    $params = array(
        $newAdminValue, $newAnalisisValue, $newMuestreoValue, $newInsumosValue, 
        $newPolvoZnValue, $newChatarraValue, $newCqElementosValue, $newCqOxidosValue, $newMetrologValue, $neweodValue,
        $fechaFormateada, $idUsuario, $idEstatus
    );

    $stmt = sqlsrv_query($con, $updateQuery, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Redireccionar a la página anterior con un refresh
    echo '<script>window.history.go(-1); location.reload();</script>';
    exit;
}