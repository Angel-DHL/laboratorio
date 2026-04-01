<?php
/**
 * Rechaza una muestra con justificación, guarda en BD y envía correo al usuario remitente (IdUsuarioOper).
 */
require_once __DIR__ . '/../assets/vendor/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../assets/vendor/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../assets/vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include '../include/sqlsrv.php';

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/index.php');
    exit;
}

$IdMuestra = isset($_POST['IdMuestra']) ? trim($_POST['IdMuestra']) : '';
$JustificacionRechazo = isset($_POST['JustificacionRechazo']) ? trim($_POST['JustificacionRechazo']) : '';

if (empty($IdMuestra)) {
    echo "<script>alert('Falta el ID de la muestra.'); window.history.back();</script>";
    exit;
}

// Obtener datos de la muestra y del usuario remitente (operador que registró la muestra) para el correo
$sqlInfo = "SELECT OPM.IdMuestra, OPM.IdMaterial, OPM.Solicitante, OPM.FechaRegistro,
            CTM.Material, CTU.IdUsuario, CTU.username, CTU.email
            FROM [dbo].[OperMuestras] OPM WITH (NOLOCK)
            INNER JOIN [dbo].[CatMateriales] CTM WITH (NOLOCK) ON OPM.IdMaterial = CTM.IdMaterial
            INNER JOIN [dbo].[CatUsuarios] CTU WITH (NOLOCK) ON OPM.IdUsuarioOper = CTU.IdUsuario
            WHERE OPM.IdMuestra = ? AND OPM.IdEstatusAnalisis = '1'";

$params = array($IdMuestra);
$stmtInfo = sqlsrv_query($con, $sqlInfo, $params);

if ($stmtInfo === false || !sqlsrv_has_rows($stmtInfo)) {
    echo "<script>alert('Muestra no encontrada o ya no está en lista de espera.'); window.history.back();</script>";
    exit;
}

$rowInfo = sqlsrv_fetch_array($stmtInfo, SQLSRV_FETCH_ASSOC);
sqlsrv_free_stmt($stmtInfo);

// Actualizar muestra: rechazada (IdEstatusAnalisis = 4) y justificación
$sqlUpdate = "UPDATE [dbo].[OperMuestras]
              SET IdEstatusAnalisis = '4',
                  JustificacionRechazo = ?,
                  FechaRechazo = GETDATE()
              WHERE IdMuestra = ?";

$paramsUpdate = array($JustificacionRechazo ?: null, $IdMuestra);
$stmtUpdate = sqlsrv_query($con, $sqlUpdate, $paramsUpdate);

if ($stmtUpdate === false) {
    echo "<script>alert('Error al actualizar la muestra.'); window.history.back();</script>";
    exit;
}
sqlsrv_free_stmt($stmtUpdate);

// Enviar correo al usuario remitente si tiene email
$emailEnviado = false;
$emailDestino = isset($rowInfo['email']) ? trim($rowInfo['email']) : '';

if (!empty($emailDestino) && filter_var($emailDestino, FILTER_VALIDATE_EMAIL)) {
    $configPath = __DIR__ . '/../../config/labcel.php';
    if (file_exists($configPath)) {
        $config = require $configPath;
        $fechaReg = $rowInfo['FechaRegistro'] ? $rowInfo['FechaRegistro']->format('d/m/Y H:i') : 'N/A';

        $asunto = 'Muestra #' . $IdMuestra . ' rechazada - ADM Calidad Central';
        $mensajeHtml = '
        <!DOCTYPE html>
        <html lang="es">
        <head><meta charset="UTF-8"><title>Muestra rechazada</title></head>
        <body style="font-family: Segoe UI, Arial, sans-serif; line-height: 1.6; color: #333;">
        <div style="max-width:600px; margin:0 auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <div style="background:#c9302c; color:#fff; padding:16px; text-align:center;">
            <h2 style="margin:0;">Muestra rechazada</h2>
        </div>
        <div style="padding:20px;">
            <p>Se ha rechazado la siguiente muestra registrada por usted:</p>
            <table style="width:100%; border-collapse:collapse;">
            <tr><td style="padding:6px 0; border-bottom:1px solid #eee;"><strong>ID Muestra:</strong></td><td style="padding:6px 0; border-bottom:1px solid #eee;">#' . htmlspecialchars($IdMuestra) . '</td></tr>
            <tr><td style="padding:6px 0; border-bottom:1px solid #eee;"><strong>Material:</strong></td><td style="padding:6px 0; border-bottom:1px solid #eee;">' . htmlspecialchars($rowInfo['Material']) . '</td></tr>
            <tr><td style="padding:6px 0; border-bottom:1px solid #eee;"><strong>Fecha registro:</strong></td><td style="padding:6px 0; border-bottom:1px solid #eee;">' . htmlspecialchars($fechaReg) . '</td></tr>
            <tr><td style="padding:6px 0;"><strong>Justificación:</strong></td><td style="padding:6px 0;">' . nl2br(htmlspecialchars($JustificacionRechazo ?: 'No indicada')) . '</td></tr>
            </table>
            <p style="margin-top:20px; color:#666; font-size:13px;">Para más información contacte al área de Calidad Central.</p>
        </div>
        <div style="background:#f5f5f5; padding:12px; text-align:center; font-size:12px; color:#777;">
            Mensaje automático. ADM Calidad Central | DEACERO Acería Celaya.
        </div>
        </div>
        </body>
        </html>';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $config['smtp']['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $config['smtp']['user'];
            $mail->Password   = $config['smtp']['pass'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $config['smtp']['port'];
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('dea.admlaboratorio@gmail.com', 'ADM Calidad Central | Celaya Gto.');
            $mail->addAddress($emailDestino, $rowInfo['username']);
            $mail->addCC('lcostilla@deacero.com', 'JEFE DE LABORATORIO');

            $mail->isHTML(true);
            $mail->Subject = $asunto;
            $mail->Body    = $mensajeHtml;
            $mail->AltBody = strip_tags($mensajeHtml);

            $mail->send();
            $emailEnviado = true;
        } catch (Exception $e) {
            // No bloquear: la muestra ya se rechazó; solo no se envió el correo
            $emailEnviado = false;
        }
    }
}

sqlsrv_close($con);

$msg = $emailEnviado
    ? 'Muestra rechazada. Se ha enviado un correo al usuario remitente.'
    : 'Muestra rechazada.' . (empty($emailDestino) ? ' (No hay correo del remitente para notificar.)' : ' (No se pudo enviar el correo de notificación.)');
echo "<script>alert('" . addslashes($msg) . "'); window.location.href='../pages/index.php';</script>";
exit;
