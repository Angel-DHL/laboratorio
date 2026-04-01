<?php
// Asegúrate de tener la conexión activa en $con
include '../include/sqlsrv.php';

// Obtener los datos del formulario
$equipo = $_POST['Equipo'];
$usuario = $_POST['Usuario'];
$correo = $_POST['Correo'];
$CorreoCC = $_POST['CorrreoCC'];
$ubicacion = $_POST['Ubicacion'];
$clave = $_POST['Id']; // Este es un campo normal, no identificador
$marca = $_POST['Marca'];
$modelo = $_POST['Modelo'];
$nserie = $_POST['Nserie'];
$alcance = $_POST['Alcance'];
$infCalibracion = $_POST['InfCalibracion'];
$periodoCalibracion = $_POST['PeriodoCalibracion'];
$IdRegistro = $_POST['IdRegistro']; // Este es el ID real, clave primaria
$BajaLogica = $_POST['BajaLogica'];
// Obtener la fecha y hora actual del servidor
$fechaUltimaMod = $_POST['FechaUltimaMod'];

// Preparar la consulta SQL para actualizar
$sql = "UPDATE OperCalibraciones SET 
    Equipo = ?, 
    Usuario = ?, 
    CorreoUsuario = ?, 
    CorreoCC = ?,
    Ubicacion = ?, 
    Clave = ?, 
    Marca = ?, 
    Modelo = ?, 
    Nserie = ?, 
    Alcance = ?, 
    InfCalibracion = ?, 
    PeriodoCalibracion = ?, 
    FechaUltimaMod = ?,
    BajaLogica = ?
WHERE IdRegistro = ?";

// Preparar el statement
$stmt = sqlsrv_prepare($con, $sql, [
    &$equipo,
    &$usuario,
    &$correo,
    &$CorreoCC,
    &$ubicacion,
    &$clave,
    &$marca,
    &$modelo,
    &$nserie,
    &$alcance,
    &$infCalibracion,
    &$periodoCalibracion,
    &$fechaUltimaMod,
    &$BajaLogica,
    &$IdRegistro
]);

// Verificar errores
if (sqlsrv_execute($stmt)) {
    // Incluir el envío de correo (las variables ya están disponibles)
    include 'mto-upd-mail-calibracion.php';

} else {
    if (sqlsrv_execute($stmt)) {
        echo "<script>
                alert('verificación actualizada correctamente.');
                window.history.back();
              </script>";
        exit();
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
}
?>
