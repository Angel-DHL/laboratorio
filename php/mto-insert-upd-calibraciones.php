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
$infCalibracionExt = isset($_POST['InfCalibracionExt']) ? $_POST['InfCalibracionExt'] : '';
$servicioTipo = isset($_POST['ServicioTipo']) ? $_POST['ServicioTipo'] : '';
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
    InfCalibracionExt = ?,
    ServicioTipo = ?,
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
    &$infCalibracionExt,
    &$servicioTipo,
    &$periodoCalibracion,
    &$fechaUltimaMod,
    &$BajaLogica,
    &$IdRegistro
]);

// Verificar errores de ejecución en la base de datos
if (sqlsrv_execute($stmt)) {
    try {
        // Intentar incluir y enviar la notificación de correo
        if (file_exists('mto-upd-mail-calibracion.php')) {
            include 'mto-upd-mail-calibracion.php';
        } else {
            throw new Exception("El archivo de notificación de correo 'mto-upd-mail-calibracion.php' no existe.");
        }
    } catch (Throwable $e) {
        // Si el envío de correo falla por cualquier motivo (SMTP, configuración, etc.),
        // el registro ya se guardó con éxito en la base de datos. Informamos al usuario y regresamos de forma segura.
        echo "<script>
                alert('Verificación actualizada correctamente (Nota: No se pudo enviar el correo de notificación).');
                window.history.back();
              </script>";
        exit();
    }
} else {
    // Si la actualización falla en la BD, imprimimos los errores de SQL Server
    die(print_r(sqlsrv_errors(), true));
}
?>
