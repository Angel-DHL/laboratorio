<?php
// lab-mail-results.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Configurar rutas absolutas para los includes
$rootDir = dirname(__DIR__);
require $rootDir . '/assets/vendor/phpmailer/src/PHPMailer.php';
require $rootDir . '/assets/vendor/phpmailer/src/SMTP.php';
require $rootDir . '/assets/vendor/phpmailer/src/Exception.php';
require $rootDir . '/include/sqlsrv.php';

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
// 1. Se carga el archivo de configuración usando la ruta raíz del proyecto.
//    Esto mantiene tus credenciales seguras y fuera del código.
$config = require $rootDir . '/config/labcel.php';
// ==================================================================

// Log para depuración
error_log("Script lab-mail-results.php iniciado");

$IdMuestra = $_GET['id'] ?? $argv[1] ?? null;
error_log("IdMuestra recibido: " . ($IdMuestra ?? 'NULL'));

if (!$IdMuestra) {
    error_log("Error: IdMuestra no proporcionado.");
    exit(1);
}

// Verificar conexión
if (!isset($con) || !$con) {
    error_log("Error: No hay conexión a la base de datos disponible.");
    exit(1);
}

// Consulta SQL (sin cambios)
$sql = "SELECT m.IdMuestra, m.IdMaterial, m.IdCalificacion, m.FechaAnalisis,
        u.username AS NombreUsuario, u.email,
        mat.Material
FROM OperMuestras m
JOIN CatUsuarios u ON m.IdUsuario = u.IdUsuario
JOIN CatMateriales mat ON m.IdMaterial = mat.IdMaterial
WHERE m.IdMuestra = ?";

$params = [$IdMuestra];
$stmt = sqlsrv_query($con, $sql, $params);

if (!$stmt) {
    error_log("Error en consulta SQL: " . print_r(sqlsrv_errors(), true));
    exit(1);
}

if (!($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
    error_log("No se encontró la muestra con IdMuestra: $IdMuestra");
    exit(1);
}

// Configurar datos del correo (sin cambios)
$correoDestino = $row['email'];
$nombreUsuario = $row['NombreUsuario'] ?? 'Usuario';
$material = $row['Material'];
$calificacion = $row['IdCalificacion'];
$fechaAnalisis = $row['FechaAnalisis'] ? $row['FechaAnalisis']->format('d-m-Y H:i A') : 'N/A';

$txtCalificacion = match ($calificacion) {
    1 => 'Cumple',
    2 => 'No Cumple',
    default => 'Sin calificación'
};

// Configurar PHPMailer
$mail = new PHPMailer(true);
try {
    // ============== CONFIGURACIÓN DEL SERVIDOR CON VARIABLES SEGURAS ==============
    $mail->isSMTP();
    $mail->Host       = $config['smtp']['host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['smtp']['user'];
    $mail->Password   = $config['smtp']['pass'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $config['smtp']['port'];
    $mail->CharSet    = 'UTF-8';
    // =========================================================================

    // Configuración para desarrollo (opcional)
    // Descomenta las siguientes líneas si necesitas depurar el envío de correos
    // $mail->SMTPDebug = 2; // Nivel de depuración
    // $mail->Debugoutput = function($str, $level) {
    //     error_log("SMTP debug level $level: $str");
    // };

    // Configurar correo
    $mail->setFrom('dea.admlaboratorio@gmail.com', 'Laboratorio Central');
    $mail->addAddress($correoDestino, $nombreUsuario);
    $mail->addCC('lcostilla@deacero.com', 'JEFE DE LABORATORIO');
    $mail->isHTML(true);
    $mail->Subject = "Resultado de análisis - Muestra #$IdMuestra";
    
    // --- CUERPO DEL CORREO (CONTENIDO COMPLETO Y SIN CAMBIOS) ---
    $mail->Body = "<!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; }
            ul { list-style-type: none; padding: 0; }
            li { margin-bottom: 10px; }
            strong { color: #0066cc; }
        </style>
    </head>
    <body>
        <p>Estimado(a) <strong>$nombreUsuario</strong>,</p>
        <p>Se ha registrado el resultado del análisis de la muestra:</p>
        <ul>
            <li><strong>ID Muestra:</strong> $IdMuestra</li>
            <li><strong>Material:</strong> $material</li>
            <li><strong>Calificación:</strong> $txtCalificacion</li>
            <li><strong>Fecha de análisis:</strong> $fechaAnalisis</li>
        </ul>
        <p>Puede consultar los resultados completos en el sistema.</p>
        <p>Saludos,<br><em>Laboratorio Central</em></p>
    </body>
    </html>";

    // Enviar correo
    if ($mail->send()) {
        error_log("Correo enviado exitosamente a $correoDestino");
        
        // Actualizar base de datos
        $update = "UPDATE OperMuestras SET CorreoEnviado = 1 WHERE IdMuestra = ?";
        $stmtUpdate = sqlsrv_prepare($con, $update, [$IdMuestra]);
        if (!$stmtUpdate || !sqlsrv_execute($stmtUpdate)) {
            error_log("Error al actualizar estado de envío: " . print_r(sqlsrv_errors(), true));
        }
    } else {
        error_log("Error al enviar correo: " . $mail->ErrorInfo);
    }
} catch (Exception $e) {
    error_log("Excepción al enviar correo: " . $e->getMessage());
}
?>