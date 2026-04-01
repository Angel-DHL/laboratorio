<?php
// =================================================================================
// 1. INCLUIR LIBRERÍAS Y DEPENDENCIAS
// =================================================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluir las clases de PHPMailer
require '../assets/vendor/phpmailer/src/Exception.php';
require '../assets/vendor/phpmailer/src/PHPMailer.php';
require '../assets/vendor/phpmailer/src/SMTP.php';

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
$config = require __DIR__ . '/../../config/labcel.php';
// ==================================================================

// Incluir la conexión a la base de datos
include '../include/sqlsrv.php';

// ID recibido por GET
$id = isset($_GET['C0pH3Mu/DIi3V2/2dXvb/pg']) ? $_GET['C0pH3Mu/DIi3V2/2dXvb/pg'] : null;

if (!$id) {
    die("ID de verificación no proporcionado.");
}

// Obtener datos de la verificación
$sql = "SELECT * FROM [dbo].[OperCalibraciones] WHERE IdRegistro = ?";
$params = [$id];
$stmt = sqlsrv_query($con, $sql, $params);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$row) {
    die("No se encontraron datos para el ID proporcionado.");
}

// Variables (sin cambios)
$equipo = $row['Equipo'];
$usuario = $row['Usuario'];
$correo = $row['CorreoUsuario'];
$ubicacion = $row['Ubicacion'];
$clave = $row['Clave'];
$marca = $row['Marca'];
$modelo = $row['Modelo'];
$nserie = $row['Nserie'];
$periodoCalibracion = $row['PeriodoCalibracion'];
$CorreoCC = $row['CorreoCC']; // puedes modificar esto según lo necesites

// Crear cuerpo del mensaje (sin cambios)
$mensaje = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: "Segoe UI", sans-serif; background-color: #f7f9fc; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .email-header { background: #c0392b; color: white; padding: 20px; text-align: center; }
        .email-header h1 { margin: 0; font-size: 22px; }
        .email-body { padding: 25px; }
        .info-card { background: #f8f9fa; border-left: 4px solid #c0392b; padding: 15px; margin-bottom: 15px; border-radius: 4px; }
        .info-label { font-weight: bold; display: inline-block; width: 150px; }
        .info-value { color: #333; }
        .email-footer { text-align: center; padding: 10px; font-size: 12px; color: #7f8c8d; background: #ecf0f1; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>⚠️ Alerta de Vencimiento de verificación</h1>
        </div>
        <div class="email-body">
            <p>Estimado(a) <strong>' . $usuario . '</strong>,</p>
            <p>El siguiente equipo <strong>requiere verificación</strong> lo antes posible:</p>
            <div class="info-card">
            <p><span class="info-label">Clave:</span><span class="info-value">' . $clave . '</span></p>
                <p><span class="info-label">Equipo:</span><span class="info-value">' . $equipo . '</span></p>
                <p><span class="info-label">Ubicación:</span><span class="info-value">' . $ubicacion . '</span></p>
                <p><span class="info-label">Marca:</span><span class="info-value">' . $marca . '</span></p>
                <p><span class="info-label">Modelo:</span><span class="info-value">' . $modelo . '</span></p>
                <p><span class="info-label">N° Serie:</span><span class="info-value">' . $nserie . '</span></p>
                <p><span class="info-label">Periodo:</span><span class="info-value">' . $periodoCalibracion . ' meses</span></p>
            </div>
            <p>Por favor, llevar el equipo al área de calidad para su atención.</p>
        </div>
        <div class="email-footer">
            <p>ADM Calidad Central - Sistema de Control de Verificaciones | Designed by TI Operaciones Acería Celaya. </p>
        </div>
    </div>
</body>
</html>';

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

    // Remitente y destinatario
    $mail->setFrom('lab.gestweb@gmail.com', 'ADM Calidad Central - Verificaciones');
    $mail->addAddress($correo);

    // Solo agregar CC si está definido y no está vacío
    if (!empty($CorreoCC)) {
        $mail->addCC($CorreoCC);
    }

    $mail->isHTML(true);
    $mail->Subject = '⚠️ verificación pendiente - ' . $equipo;
    $mail->Body = $mensaje;

    $mail->send();
    echo "<script>alert('Correo enviado correctamente a $correo');window.history.back();</script>";

} catch (Exception $e) {
    echo "Error al enviar correo: {$mail->ErrorInfo}";
}
?>