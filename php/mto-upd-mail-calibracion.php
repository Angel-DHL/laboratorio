<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Incluir las clases de PHPMailer
require '../assets/vendor/phpmailer/src/Exception.php';
require '../assets/vendor/phpmailer/src/PHPMailer.php';
require '../assets/vendor/phpmailer/src/SMTP.php';

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
$config_paths = [
    __DIR__ . '/../../config/labcel.php',
    __DIR__ . '/../config/labcel.php',
    __DIR__ . '/config/labcel.php',
    'C:/config/labcel.php',
    'C:/Users/adhernandez-ext/Documents/config/labcel.php'
];

$config = null;
foreach ($config_paths as $path) {
    if (file_exists($path)) {
        $config = require $path;
        break;
    }
}

if (!$config) {
    throw new Exception("No se encontró el archivo de configuración 'labcel.php' para las credenciales SMTP de correo.");
}
// ==================================================================

// Crear cuerpo del mensaje con diseño moderno para actualización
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
            background: #e67e22;  /* Color naranja para diferenciar actualizaciones */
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
            border-left: 4px solid #e67e22;  /* Borde naranja */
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
        .update-info {
            background-color: #fff8e1;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Actualización de verificación</h1>
        </div>
        
        <div class="email-body">
            <div class="update-info">
                ⚠️ Este registro ha sido actualizado el '.date("d/m/Y").'
            </div>
            
            <div class="info-card">
                <p><span class="info-label">ID Registro:</span> <span class="info-value highlight">'.$IdRegistro.'</span></p>
                <p><span class="info-label">Equipo:</span> <span class="info-value">'.$equipo.'</span></p>
                <p><span class="info-label">Usuario:</span> <span class="info-value">'.$usuario.'</span></p>
                <p><span class="info-label">Correo:</span> <span class="info-value">'.$correo.'</span></p>
            </div>
            
            <div class="info-card">
                <p><span class="info-label">Ubicación:</span> <span class="info-value">'.$ubicacion.'</span></p>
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
            <p>ADM Calidad Central - Designed by TI Operaciones Acería Celaya - Actualización registrada el '.date("d/m/Y").'</p>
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
    $mail->Subject = '🔄 Actualización de Verificaciones - '.$equipo.' (ID: '.$IdRegistro.')';
    $mail->Body = $mensaje;

    $mail->send();
    
    // Mensaje de éxito (opcional)
    echo "<script>
            alert('Verificaciones actualizada correctamente y notificación enviada.');
            window.history.back();
          </script>";
    
} catch (Exception $e) {
    echo "<script>
            alert('Error al enviar correo: {$mail->ErrorInfo}');
            window.history.back();
          </script>";
}
?>