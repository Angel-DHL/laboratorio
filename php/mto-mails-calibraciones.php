<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluir las clases de PHPMailer
require '../assets/vendor/phpmailer/src/Exception.php';
require '../assets/vendor/phpmailer/src/PHPMailer.php';
require '../assets/vendor/phpmailer/src/SMTP.php';

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
$config = require __DIR__ . '/../../config/labcel.php';
// ==================================================================

// Crear cuerpo del mensaje con diseño moderno
$mensaje = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        body {
            font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f7f9fc;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 500;
        }
        .email-body {
            padding: 25px;
        }
        .info-card {
            background: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 0 4px 4px 0;
        }
        .info-label {
            font-weight: 600;
            color: #2c3e50;
            display: inline-block;
            width: 150px;
        }
        .info-value {
            color: #555;
        }
        .email-footer {
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #7f8c8d;
            background: #ecf0f1;
        }
        .highlight {
            color: #e74c3c;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Registro de verificación</h1>
        </div>
        
        <div class="email-body">
            <div class="info-card">
                <p><span class="info-label">Equipo:</span> <span class="info-value">'.$equipo.'</span></p>
                <p><span class="info-label">Usuario:</span> <span class="info-value">'.$usuario.'</span></p>
                <p><span class="info-label">Correo:</span> <span class="info-value">'.$correo.'</span></p>
            </div>
            
            <div class="info-card">
                <p><span class="info-label">Ubicación:</span> <span class="info-value">'.$ubicacion.'</span></p>
                <p><span class="info-label">Marca:</span> <span class="info-value">'.$marca.'</span></p>
                <p><span class="info-label">Modelo:</span> <span class="info-value">'.$modelo.'</span></p>
                <p><span class="info-label">N° Serie:</span> <span class="info-value">'.$nserie.'</span></p>
            </div>
            
            <div class="info-card">
                <p><span class="info-label">Periodo de verificación:</span> <span class="info-value highlight">'.$periodoCalibracion.' meses</span></p>
                <p><span class="info-label">Fecha de Registro:</span> <span class="info-value">'.date("d/m/Y H:i").'</span></p>
            </div>
        </div>
        
        <div class="email-footer">
            <p>ADM Calidad Central - Designed by TI Operaciones Acería Celaya</p>
        </div>
    </div>
</body>
</html>
';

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
    
    // Configuración de codificación UTF-8
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';

    // Remitente y destinatario
    $mail->setFrom('lab.gestweb@gmail.com', 'ADM Calidad Central - Verificaciones');
    $mail->addAddress($correo);

    // Solo agregar CC si está definido y no está vacío
    if (!empty($CorreoCC)) {
        $mail->addCC($CorreoCC);
    }

    // Contenido
    $mail->isHTML(true);
    $mail->Subject = '✅ verificación registrada - '.$equipo;
    $mail->Body = $mensaje;

    $mail->send();
} catch (Exception $e) {
    // Manejar el error silenciosamente o registrarlo en un log en lugar de mostrarlo al usuario.
    // echo "Error al enviar correo: {$mail->ErrorInfo}";
    error_log("Error al enviar correo de registro de verificación: " . $mail->ErrorInfo);
}
?>