<?php
// Incluir la librería PHPMailer para el envío de correos
require '../assets/vendor/PHPMailer/src/PHPMailer.php';
require '../assets/vendor/PHPMailer/src/SMTP.php';
require '../assets/vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
$config = require __DIR__ . '/../../config/labram.php';
// ==================================================================

// Incluir la conexión a la base de datos y datos de sesión/usuario
include '../include/sqlsrv.php';
include '../include/log-data.php';


// --- 1. RECIBIR DATOS Y CALCULAR TURNO ---
// Humedad
$Dia                         = intval($_POST['Dia'] ?? 0);
$HoraMuestreo                = $_POST['HoraMuestreo'] ?? '00:00';
$Silo1_CalSiderurgica        = !empty($_POST['Silo1_CalSiderurgica']) ? floatval($_POST['Silo1_CalSiderurgica']) : null;
$Silo2_CalSiderurgica        = !empty($_POST['Silo2_CalSiderurgica']) ? floatval($_POST['Silo2_CalSiderurgica']) : null;
$Silo3_CalDolomitica         = !empty($_POST['Silo3_CalDolomitica']) ? floatval($_POST['Silo3_CalDolomitica']) : null;
$Silo4_CalDolomitica         = !empty($_POST['Silo4_CalDolomitica']) ? floatval($_POST['Silo4_CalDolomitica']) : null;
$Silo11_CalSiderurgica       = !empty($_POST['Silo11_CalSiderurgica']) ? floatval($_POST['Silo11_CalSiderurgica']) : null;
$Silo6_CarbonRecarburante    = !empty($_POST['Silo6_CarbonRecarburante']) ? floatval($_POST['Silo6_CarbonRecarburante']) : null;
$Silo5_FluoritaMetalurgica   = !empty($_POST['Silo5_FluoritaMetalurgica']) ? floatval($_POST['Silo5_FluoritaMetalurgica']) : null;
$Silo15_FluoritaMetalurgica  = !empty($_POST['Silo15_FluoritaMetalurgica']) ? floatval($_POST['Silo15_FluoritaMetalurgica']) : null;

// PXC
$PXC_Silo1_CalSiderurgica   = !empty($_POST['PXC_Silo1_CalSiderurgica']) ? floatval($_POST['PXC_Silo1_CalSiderurgica']) : null;
$PXC_Silo2_CalSiderurgica   = !empty($_POST['PXC_Silo2_CalSiderurgica']) ? floatval($_POST['PXC_Silo2_CalSiderurgica']) : null;
$PXC_Silo3_CalDolomitica    = !empty($_POST['PXC_Silo3_CalDolomitica']) ? floatval($_POST['PXC_Silo3_CalDolomitica']) : null;
$PXC_Silo4_CalDolomitica    = !empty($_POST['PXC_Silo4_CalDolomitica']) ? floatval($_POST['PXC_Silo4_CalDolomitica']) : null;
$PXC_Silo11_CalSiderurgica  = !empty($_POST['PXC_Silo11_CalSiderurgica']) ? floatval($_POST['PXC_Silo11_CalSiderurgica']) : null;
$UsuarioRegistra            = $username; 
$estatus                    = '2';

// Lógica para determinar el turno automáticamente
$turno = '';
if ($HoraMuestreo >= '08:00' && $HoraMuestreo < '20:00') {
    $turno = 'T-2';
} else {
    $turno = 'T-1';
}

// --- 2. ACTUALIZAR INSERT EN LA BASE DE DATOS ---
$sql = "INSERT INTO OperHumedadCales (
            Dia, HoraMuestreo, Turno, Silo1_CalSiderurgica, Silo2_CalSiderurgica, Silo3_CalDolomitica, Silo4_CalDolomitica, 
            Silo11_CalSiderurgica, Silo6_CarbonRecarburante, Silo5_FluoritaMetalurgica, Silo15_FluoritaMetalurgica, 
            UsuarioRegistra, PXC_Silo1_CalSiderurgica, PXC_Silo2_CalSiderurgica, PXC_Silo3_CalDolomitica, 
            PXC_Silo4_CalDolomitica, PXC_Silo11_CalSiderurgica, IdEstatusAnalisis
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$params = array(
    $Dia, $HoraMuestreo, $turno, $Silo1_CalSiderurgica, $Silo2_CalSiderurgica, $Silo3_CalDolomitica, $Silo4_CalDolomitica, 
    $Silo11_CalSiderurgica, $Silo6_CarbonRecarburante, $Silo5_FluoritaMetalurgica, $Silo15_FluoritaMetalurgica, 
    $UsuarioRegistra, $PXC_Silo1_CalSiderurgica, $PXC_Silo2_CalSiderurgica, $PXC_Silo3_CalDolomitica, 
    $PXC_Silo4_CalDolomitica, $PXC_Silo11_CalSiderurgica, $estatus
);

$stmt = sqlsrv_query($con, $sql, $params);

// --- 3. LÓGICA DE ENVÍO DE CORREO ---
if ($stmt !== false) {

    function obtenerEstiloCelda($valor, $tipo) {
        if ($valor === null) { return 'style="background-color: #f0f0f0; color: #a0a0a0; text-align: center;"'; }
        $colorVerde = '#90EE90'; $colorAmarillo = '#FFFF99'; $colorRojo = '#F08080';
        $bgColor = 'white'; $color = 'black';
        switch ($tipo) {
            case 'fusion':
            case 'afino':
            case 'fluorita':
            case 'silo6':
                if ($valor <= 1) { $bgColor = $colorVerde; }
                elseif ($valor > 1 && $valor <= 1.09) { $bgColor = $colorAmarillo; }
                elseif ($valor > 1.09) { $bgColor = $colorRojo; }
                break;
                
            case 'pxc':
                if ($valor <= 3.49) { $bgColor = $colorVerde; }
                elseif ($valor > 3.49 && $valor <= 4.0) { $bgColor = $colorAmarillo; }
                elseif ($valor > 4.0) { $bgColor = $colorRojo; }
                break;
        }
        return "style=\"background-color: {$bgColor}; color: {$color}; text-align: center; font-weight: bold;\"";
    }

    $fechaActual = new DateTime("now", new DateTimeZone('America/Mexico_City'));
    $fechaFormateada = $fechaActual->format('d/m/Y H:i:s A');
    $subject = "Reporte de Humedad y PXC - " . $fechaActual->format('d/m/Y');
    
    // Plantilla del mensaje HTML (del primer código)
    $message = '
    <!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Reporte de Humedad y PXC</title><style>
        body { font-family: "Segoe UI", sans-serif; color: #333; margin: 0; padding: 0; } .email-container { max-width: 800px; margin: 20px auto; background: #ffffff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #ddd; } .email-header { background: #004a99; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; } .email-header h1 { margin: 0; } .email-body { padding: 25px; } .section { margin-bottom: 25px; } .section-title { color: #004a99; border-bottom: 2px solid #eaeaea; padding-bottom: 8px; margin-bottom: 15px; font-size: 18px; font-weight: 600; } .info-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; } .info-label { font-weight: bold; color: #555; } .results-table { width: 100%; border-collapse: collapse; margin-top: 15px; } .results-table th, .results-table td { padding: 10px; border: 1px solid #ddd; text-align: left; font-size: 12px; } .results-table th { background-color: #f2f2f2; } .group-header td { background-color: #E0E0E0; font-weight: bold; text-align: center !important; } .email-footer { background: #f5f5f5; padding: 15px; text-align: center; font-size: 12px; color: #777; border-radius: 0 0 8px 8px;}
    </style></head><body><div class="email-container">
        <div class="email-header"><h1>Reporte de Humedad y PXC</h1></div>
        <div class="email-body">
            <div class="section"><h2 class="section-title">Información General</h2><div class="info-grid"><div><span class="info-label">Día M.:</span> ' . htmlspecialchars($Dia) . '</div><div><span class="info-label">Hora M.:</span> ' . htmlspecialchars($HoraMuestreo) . '</div><div><span class="info-label">Turno:</span> ' . htmlspecialchars($turno) . '</div><div><span class="info-label">Registrado por:</span> ' . htmlspecialchars($UsuarioRegistra) . '</div><div><span class="info-label">Fecha Registro:</span> ' . $fechaFormateada . '</div></div></div>
            <table role="presentation" style="width:100%; border:0; border-spacing:0;"><tr>
                <td style="width:50%; padding-right:10px; vertical-align:top;">
                    <div class="section"><h2 class="section-title">Resultados de Humedad (%)</h2>
                        <table class="results-table">
                            <thead><tr><th>Silo</th><th style="text-align: center;">Valor</th></tr></thead><tbody>
                                <tr class="group-header"><td colspan="2">SILOS HORNOS DE FUSIÓN</td></tr>
                                <tr><td>Humedad Silo 1 (Cal siderúrgica)</td><td ' . obtenerEstiloCelda($Silo1_CalSiderurgica, "fusion") . '>' . ($Silo1_CalSiderurgica !== null ? number_format($Silo1_CalSiderurgica, 2) : 'N/A') . '</td></tr>
                                <tr><td>Humedad Silo 2 (Cal siderúrgica)</td><td ' . obtenerEstiloCelda($Silo2_CalSiderurgica, "fusion") . '>' . ($Silo2_CalSiderurgica !== null ? number_format($Silo2_CalSiderurgica, 2) : 'N/A') . '</td></tr>
                                <tr><td>Humedad Silo 3 (Cal dolomitica)</td><td ' . obtenerEstiloCelda($Silo3_CalDolomitica, "fusion") . '>' . ($Silo3_CalDolomitica !== null ? number_format($Silo3_CalDolomitica, 2) : 'N/A') . '</td></tr>
                                <tr><td>Humedad Silo 4 (Cal dolomitica)</td><td ' . obtenerEstiloCelda($Silo4_CalDolomitica, "fusion") . '>' . ($Silo4_CalDolomitica !== null ? number_format($Silo4_CalDolomitica, 2) : 'N/A') . '</td></tr>
                                <tr class="group-header"><td colspan="2">SILOS HORNO DE AFINO</td></tr>
                                <tr><td>Humedad Silo 11 (Cal siderúrgica)</td><td ' . obtenerEstiloCelda($Silo11_CalSiderurgica, "afino") . '>' . ($Silo11_CalSiderurgica !== null ? number_format($Silo11_CalSiderurgica, 2) : 'N/A') . '</td></tr>
                                <tr><td>Humedad Silo 6 (Carbón recarburante)</td><td ' . obtenerEstiloCelda($Silo6_CarbonRecarburante, "silo6") . '>' . ($Silo6_CarbonRecarburante !== null ? number_format($Silo6_CarbonRecarburante, 2) : 'N/A') . '</td></tr>
                                <tr class="group-header"><td colspan="2">OTROS SILOS</td></tr>
                                <tr><td>Humedad Silo 5 (Fluorita)</td><td ' . obtenerEstiloCelda($Silo5_FluoritaMetalurgica, "fluorita") . '>' . ($Silo5_FluoritaMetalurgica !== null ? number_format($Silo5_FluoritaMetalurgica, 2) : 'N/A') . '</td></tr>
                                <tr><td>Humedad Silo 15 (Fluorita)</td><td ' . obtenerEstiloCelda($Silo15_FluoritaMetalurgica, "fluorita") . '>' . ($Silo15_FluoritaMetalurgica !== null ? number_format($Silo15_FluoritaMetalurgica, 2) : 'N/A') . '</td></tr>
                            </tbody></table></div></td>
                <td style="width:50%; padding-left:10px; vertical-align:top;">
                    <div class="section"><h2 class="section-title">Pérdidas por Calcinación (%)</h2>
                        <table class="results-table">
                            <thead><tr><th>Silo</th><th style="text-align: center;">Valor</th></tr></thead><tbody>
                                <tr class="group-header"><td colspan="2">SILOS HORNOS DE FUSIÓN</td></tr>
                                <tr><td>PXC Silo 1 (Cal siderúrgica)</td><td ' . obtenerEstiloCelda($PXC_Silo1_CalSiderurgica, "pxc") . '>' . ($PXC_Silo1_CalSiderurgica !== null ? number_format($PXC_Silo1_CalSiderurgica, 2) : 'N/A') . '</td></tr>
                                <tr><td>PXC Silo 2 (Cal siderúrgica)</td><td ' . obtenerEstiloCelda($PXC_Silo2_CalSiderurgica, "pxc") . '>' . ($PXC_Silo2_CalSiderurgica !== null ? number_format($PXC_Silo2_CalSiderurgica, 2) : 'N/A') . '</td></tr>
                                <tr><td>PXC Silo 3 (Cal dolomitica)</td><td ' . obtenerEstiloCelda($PXC_Silo3_CalDolomitica, "pxc") . '>' . ($PXC_Silo3_CalDolomitica !== null ? number_format($PXC_Silo3_CalDolomitica, 2) : 'N/A') . '</td></tr>
                                <tr><td>PXC Silo 4 (Cal dolomitica)</td><td ' . obtenerEstiloCelda($PXC_Silo4_CalDolomitica, "pxc") . '>' . ($PXC_Silo4_CalDolomitica !== null ? number_format($PXC_Silo4_CalDolomitica, 2) : 'N/A') . '</td></tr>
                                <tr class="group-header"><td colspan="2">SILOS HORNO DE AFINO</td></tr>
                                <tr><td>PXC Silo 11 (Cal siderúrgica)</td><td ' . obtenerEstiloCelda($PXC_Silo11_CalSiderurgica, "pxc") . '>' . ($PXC_Silo11_CalSiderurgica !== null ? number_format($PXC_Silo11_CalSiderurgica, 2) : 'N/A') . '</td></tr>
                            </tbody></table></div></td>
            </tr></table></div>
        <div class="email-footer"><p>Este es un mensaje automático. Ubicación: Ramos Arizpe, Coahuila, México.</p></div>
    </div></body></html>';
    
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
        
        $mail->setFrom('dea.admlaboratorio@gmail.com', 'Sistema de Laboratorio | Ramos Arizpe');

        // --- GESTIÓN DE DESTINATARIOS (Estructura optimizada con correos originales) ---
        
        // 1. Destinatarios principales (TO)
        $mail->addAddress('dnavarro@deacero.com', 'Daniel Eliseo Navarro Vazquez');

        // 2. Destinatarios en Copia (CC) con nombres definidos
        // Array para controlar duplicados
        $added_emails = ['dnavarro@deacero.com'];
        
        // Agregar CCs específicos con nombre
        $explicit_ccs = [
            'aguel@deacero.com' => 'ANDREA GUEL FRAIRE',
            'BSERRATO@deacero.com' => 'BRENDA BERENICE SERRATO CORPUS'
        ];

        foreach ($explicit_ccs as $email => $name) {
             $email_clean = strtolower(trim($email));
             if (!in_array($email_clean, $added_emails)) {
                 $mail->addCC($email, $name);
                 $added_emails[] = $email_clean;
             }
        }

        // 3. Lista completa de CCs adicionales (del código original de Humedad)
        $new_cc_emails = [
            'MONINSRAM@deacero.com', 'MITAMEZ@deacero.com', 'rgutierrez@deacero.com',
            'EAGONZALEZ@deacero.com', 'pmpramos@deacero.com', 'tecnicospmp@deacero.com',
            'TECHFRAM@deacero.com', 'phsalazar@deacero.com', 'rorozco@Deacero.com',
            'ehandrade@deacero.com', 'crincon@deacero.com', 'VMARTINEZ@deacero.com',
            'ROARREDONDO@Deacero.com', 'EZAMORA@Deacero.com', 'jfalcantar@deacero.com',
            'papulido@deacero.com', 'demartinez@deacero.com', 'LABQDEAFINO@deacero.com',
            'jcastillom@deacero.com', 'abelmares@deacero.com', 'vramirez@deacero.com',
            'umoreno@deacero.com', 'mcarranza@deacero.com', 'TECMCCRAM@deacero.com',
            'AUDSGDCACERAM@deacero.com', 'jhmireles@deacero.com', 'pmontoya@deacero.com',
            'garamirezl@deacero.com', 'afuentes@deacero.com',
        ];

        // Agregar la lista de CCs evitando duplicados
        foreach ($new_cc_emails as $cc) {
            $email_clean = strtolower(trim($cc));
            if (!in_array($email_clean, $added_emails)) {
                 $mail->addCC($cc);
                 $added_emails[] = $email_clean;
            }
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->send();
        
        echo "<script>alert('✅ Registro guardado y correo enviado correctamente.'); window.location.href = document.referrer;</script>";

    } catch (Exception $e) {
        echo "<script>alert('✅ Registro guardado, pero hubo un error al enviar el correo: " . addslashes($mail->ErrorInfo) . "'); window.location.href = document.referrer;</script>";
    }

} else {
    echo "Error al registrar los datos: <br>";
    die(print_r(sqlsrv_errors(), true));
}
?>