<?php
// mto-insert-calibraciones.php
include '../include/sqlsrv.php';

// Obtener los datos del formulario
$equipo = $_POST['Equipo'];
$usuario = $_POST['Usuario'];
$correo = $_POST['Correo']; // Este se usará para enviar el correo
$CorreoCC = $_POST['CorreoCC']; // Este se usará para enviar el correo
$ubicacion = $_POST['Ubicacion'];
$clave = $_POST['Id']; // este es el campo 'Clave' en la base de datos
$marca = $_POST['Marca'];
$modelo = $_POST['Modelo'];
$nserie = $_POST['Nserie'];
$alcance = $_POST['Alcance'];
$servicioTipo = isset($_POST['ServicioTipo']) ? $_POST['ServicioTipo'] : 'Interno';
$infCalibracion = $_POST['InfCalibracion'];
$infCalibracionExt = isset($_POST['InfCalibracionExt']) ? $_POST['InfCalibracionExt'] : '';
$periodoCalibracion = $_POST['PeriodoCalibracion'];
$BajaLogica = 0;

// Preparar la consulta SQL
$sql = "INSERT INTO OperCalibraciones (
    Equipo, Usuario, CorreoUsuario, CorreoCC, Ubicacion, Clave,
    Marca, Modelo, Nserie, Alcance, ServicioTipo, InfCalibracion, InfCalibracionExt, PeriodoCalibracion, BajaLogica
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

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
    &$servicioTipo,
    &$infCalibracion,
    &$infCalibracionExt,
    &$periodoCalibracion,
    &$BajaLogica
]);

if (sqlsrv_execute($stmt)) {
    // Incluir el envío de correo (las variables ya están disponibles)
    include 'mto-mails-calibraciones.php';

    echo "<script>
            alert('verificación registrada y correo enviado correctamente.');
            window.history.back();
          </script>";
    exit();
} else {
    // Mostrar errores si la ejecución falla
    die(print_r(sqlsrv_errors(), true));
}
?>
