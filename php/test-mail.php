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

    // Destinatarios (sin cambios)
    $mail->setFrom('lab.gestweb@gmail.com', 'Sistema de verificación');
    $mail->addAddress('dnavarro@deacero.com'); // Cambia al correo al que quieres hacer prueba

    // Contenido (sin cambios)
    $mail->isHTML(true);
    $mail->Subject = 'Correo de prueba';
    $mail->Body = 'Este es un <b>correo de prueba</b> desde PHPMailer con Gmail SMTP.';

    $mail->send();
    echo '✅ Correo enviado correctamente.';
} catch (Exception $e) {
    echo '❌ Error al enviar el correo: ', $mail->ErrorInfo;
}
?>