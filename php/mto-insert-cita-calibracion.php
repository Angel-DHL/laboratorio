<?php
// =================================================================================
// 1. INCLUIR LIBRERÍAS Y DEPENDENCIAS
// =================================================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluir las clases de PHPMailer
include '../include/sqlsrv.php';
require '../assets/vendor/phpmailer/src/Exception.php';
require '../assets/vendor/phpmailer/src/PHPMailer.php';
require '../assets/vendor/phpmailer/src/SMTP.php';

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
$config = require __DIR__ . '/../../config/labcel.php';
// ==================================================================

// Recibir datos del formulario
$IdEquipo     = $_POST['IdEquipo'];
$Usuario      = $_POST['Usuario'];
$Correo       = $_POST['Correo'];
$CorreoCCForm = $_POST['CorreoCC']; // correo copia desde el formulario
$FechaCita    = $_POST['FechaCita'];
$HoraCita     = $_POST['HoraCita'];
$Comentarios  = $_POST['Comentarios'];

// Copia fija
$CorreoCCFijo = 'lalfaro@deacero.com';

// Obtener datos del equipo
$sqlEquipo = "SELECT Clave, Equipo, Marca, Modelo, Nserie, Alcance, InfCalibracion, PeriodoCalibracion FROM OperCalibraciones WHERE IdRegistro = ?";
$paramsEquipo = [$IdEquipo];
$stmtEquipo = sqlsrv_query($con, $sqlEquipo, $paramsEquipo);
$rowEquipo = sqlsrv_fetch_array($stmtEquipo, SQLSRV_FETCH_ASSOC);

$clave              = $rowEquipo['Clave'];
$equipo             = $rowEquipo['Equipo'];
$marca              = $rowEquipo['Marca'];
$modelo             = $rowEquipo['Modelo'];
$nserie             = $rowEquipo['Nserie'];
$alcance            = $rowEquipo['Alcance'];
$infCalibracion     = $rowEquipo['InfCalibracion'];
$periodoCalibracion = $rowEquipo['PeriodoCalibracion'];

// Insertar la cita
$sqlInsert = "INSERT INTO OperCalibracionesCitas 
(Equipo, Usuario, CorreoUsuario, FechaCita, HoraCita, Comentarios, Clave, FechaRegistro)
VALUES (?, ?, ?, ?, ?, ?, ?, GETDATE())";

// Preparar los parámetros
$paramsInsert = [
    $equipo,                    // Equipo: nombre o clave
    $Usuario,                   // Usuario desde el formulario
    $CorreoCCForm ?: $Correo,   // Correo del formulario o el principal si el CC está vacío
    $FechaCita,
    $HoraCita,
    $Comentarios,
    $clave
];
$stmtInsert = sqlsrv_query($con, $sqlInsert, $paramsInsert);

if ($stmtInsert === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Obtener ID de registro recién insertado
$IdRegistroQuery = sqlsrv_query($con, "SELECT IDENT_CURRENT('OperCalibracionesCitas') AS IdRegistro");
$IdRegistroRow = sqlsrv_fetch_array($IdRegistroQuery, SQLSRV_FETCH_ASSOC);
$IdRegistro = $IdRegistroRow['IdRegistro'];

// Construir cuerpo del correo con estilos modernos (CONTENIDO COMPLETO Y SIN CAMBIOS)
$mensaje = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: "Segoe UI", Roboto, Arial, sans-serif; line-height:1.6; color:#333; background:#f7f9fc; margin:0; padding:0; }
    .email-container { max-width:600px; margin:20px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
    .email-header { background:#e67e22; color:white; padding:20px; text-align:center; }
    .email-header h1 { margin:0; font-size:24px; font-weight:500; }
    .email-body { padding:25px; }
    .info-card { background:#f8f9fa; border-left:4px solid #e64922ff; padding:15px; margin-bottom:15px; border-radius:0 4px 4px 0; }
    .info-label { font-weight:600; color:#2c3e50; display:inline-block; width:150px; }
    .info-value { color:#555; }
    .email-footer { text-align:center; padding:15px; font-size:12px; color:#7f8c8d; background:#ecf0f1; }
    .highlight { color:#e74c3c; font-weight:600; }
    .update-info { background-color:#fff8e1; padding:10px; border-radius:4px; margin-bottom:15px; text-align:center; font-weight:500; }
</style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        <h1>Cita para Verificacion</h1>
    </div>
    <div class="email-body">
        <div class="update-info">
            📅 La cita ha sido registrada el '.date("d/m/Y").'
        </div>
        <div class="info-card">
        <p><span class="info-label">Fecha Cita:</span> <span class="info-value">'.$FechaCita.' '.$HoraCita.'</span></p>
        <p><span class="info-label">Comentarios:</span> <span class="info-value">'.$Comentarios.'</span></p>
            <p><span class="info-label">Equipo:</span> <span class="info-value">'.$equipo.'</span></p>
            <p><span class="info-label">Usuario:</span> <span class="info-value">'.$Usuario.'</span></p>
            <p><span class="info-label">Correo:</span> <span class="info-value">'.$Correo.'</span></p>
            <p><span class="info-label">Correo CC:</span> <span class="info-value">'.$CorreoCCForm.'</span></p>
        </div>
        <div class="info-card">
            <p><span class="info-label">Clave:</span> <span class="info-value">'.$clave.'</span></p>
            <p><span class="info-label">Marca:</span> <span class="info-value">'.$marca.'</span></p>
            <p><span class="info-label">Modelo:</span> <span class="info-value">'.$modelo.'</span></p>
        </div>
        <div class="info-card">
            <p><span class="info-label">N° Serie:</span> <span class="info-value">'.$nserie.'</span></p>
            <p><span class="info-label">Alcance:</span> <span class="info-value">'.$alcance.'</span></p>
            <p><span class="info-label">Inf. verificación:</span> <span class="info-value">'.$infCalibracion.'</span></p>
            <p><span class="info-label">Periodo:</span> <span class="info-value highlight">'.$periodoCalibracion.' meses</span></p>

        </div>
    </div>
    <div class="email-footer">
        <p>ADM Calidad Central - Designed by TI Operaciones Acería Celaya - Registro del '.date("d/m/Y").'</p>
    </div>
</div>
</body>
</html>';

// Enviar correo
$mail = new PHPMailer(true);
try {
    // ============== CONFIGURACIÓN DEL SERVIDOR CON VARIABLES SEGURAS ==============
    $mail->isSMTP();
    $mail->Host       = $config['smtp']['host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['smtp']['user'];
    $mail->Password   = $config['smtp']['pass'];
    $mail->SMTPSecure = 'tls'; // O $config['smtp']['secure'] si lo agregas a tu archivo
    $mail->Port       = $config['smtp']['port'];
    // =========================================================================

    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    $mail->setFrom('lab.gestweb@gmail.com', 'ADM Calidad Central - Verificaciones');
    $mail->addAddress($Correo);

    // CC dinámico desde formulario si existe
    if (!empty($CorreoCCForm)) {
        $mail->addCC($CorreoCCForm);
    }
    // CC fijo
    $mail->addCC($CorreoCCFijo);

    $mail->isHTML(true);
    $mail->Subject = '📅 Confirmación de Cita - '.$equipo.' (ID: '.$IdRegistro.')';
    $mail->Body    = $mensaje;

    $mail->send();

    echo "<script>
        alert('Cita registrada correctamente y correo enviado con copia a {$CorreoCCFijo}.');
        window.history.back();
    </script>";

} catch (Exception $e) {
    echo "<script>
        alert('Cita registrada pero error al enviar correo: {$mail->ErrorInfo}');
        window.history.back();
    </script>";
}
?>