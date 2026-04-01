<?php
// Incluir PHPMailer
require '../assets/vendor/PHPMailer/src/PHPMailer.php';
require '../assets/vendor/PHPMailer/src/SMTP.php';
require '../assets/vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
$config = require __DIR__ . '/../../config/labram.php';
// ==================================================================

// Incluir la conexión a la base de datos
include '../include/sqlsrv.php';
// El include a 'log-data.php' ya no es necesario y se ha eliminado.


// Recibir los datos del formulario
$IdEstatusAnalisis = '2';
$IdUsuario = $IdUsuario; // Asume que esta variable viene de una sesión
$IdTipoAnalisis = 1;
$NombreUsuario = $username; // Asume que esta variable viene de una sesión
$TipoMuestra = $_POST['TipoMuestra'] ?? '';
$Tecnico = $_POST['Tecnico'] ?? '';
$Horno = $_POST['HORNO'] ?? '';
$Turno = $_POST['Turno'] ?? '';
$Colada = $_POST['COLADA'] ?? '';
$Grado = $_POST['GRADO'] ?? '';
$CaO = floatval($_POST['CaO'] ?? 0);
$MgO = floatval($_POST['MgO'] ?? 0);
$SiO2 = floatval($_POST['SiO2'] ?? 0);
$Al2O3 = floatval($_POST['Al2O3'] ?? 0);
$MnO = floatval($_POST['MnO'] ?? 0);
$FeO = floatval($_POST['FeO'] ?? 0);
$S = floatval($_POST['S'] ?? 0);
$IB3_form = floatval($_POST['IB3'] ?? 0);
$IB4_form = floatval($_POST['IB4'] ?? 0);
$Total = floatval($_POST['TOTAL'] ?? 0);
$KgCalSiderurgica = floatval($_POST['KgCalSiderurgica'] ?? 0);
$KgCalDolomitica = floatval($_POST['KgCalDolomitica'] ?? 0);

// --- INICIA LA LÓGICA DE VALIDACIÓN DE REGLAS (SIN CAMBIOS) ---
$denominador = $SiO2 + $Al2O3;
if ($denominador > 0) {
    $IB3_calculado = $CaO / $denominador;
    $IB4_calculado = ($CaO + $MgO) / $denominador;
} else {
    $IB3_calculado = 0;
    $IB4_calculado = 0;
}

$resultadosValidacion = [];
$overallStatus = 'VERDE';

$statusFeO = ($FeO <= 32) ? 'VERDE' : 'ROJO';
if ($statusFeO === 'ROJO') $overallStatus = 'ROJO';
$resultadosValidacion['FeO'] = ['valor' => $FeO, 'status' => $statusFeO, 'limite' => '&le; 32.00'];

$statusS = ($S < 7) ? 'VERDE' : 'ROJO';
if ($statusS === 'ROJO') $overallStatus = 'ROJO';
$resultadosValidacion['S'] = ['valor' => $S, 'status' => $statusS, 'limite' => '&lt; 7.00'];

$statusIB3 = ($denominador > 0 && $IB3_calculado >= 1.3 && $IB3_calculado <= 1.8) ? 'VERDE' : 'ROJO';
if ($statusIB3 === 'ROJO') $overallStatus = 'ROJO';
$resultadosValidacion['IB3'] = ['valor' => $IB3_calculado, 'status' => $statusIB3, 'limite' => '1.30 - 1.80'];

$statusIB4 = ($denominador > 0 && $IB4_calculado >= 1.7 && $IB4_calculado <= 2.5) ? 'VERDE' : 'ROJO';
if ($statusIB4 === 'ROJO') $overallStatus = 'ROJO';
$resultadosValidacion['IB4'] = ['valor' => $IB4_calculado, 'status' => $statusIB4, 'limite' => '1.70 - 2.50'];

$statusTotal = ($Total <= 100) ? 'VERDE' : 'ROJO';
if ($statusTotal === 'ROJO') $overallStatus = 'ROJO';
$resultadosValidacion['Total'] = ['valor' => $Total, 'status' => $statusTotal, 'limite' => '&le; 100.00'];

function formatValueCell($valor, $status) {
    $bgColor = ($status === 'VERDE') ? '#d4edda' : '#f8d7da';
    $textColor = ($status === 'VERDE') ? '#155724' : '#721c24';
    return '<td style="background-color: ' . $bgColor . '; color: ' . $textColor . '; font-weight: bold; text-align: center;">' . htmlspecialchars(number_format($valor, 2)) . '</td>';
}
// --- TERMINA LA LÓGICA DE VALIDACIÓN ---

// Insertar en la base de datos
$sql = "INSERT INTO OperAnalisisHorno
        (Fecha, Tecnico, Horno, Turno, Colada, Grado, CaO, MgO, SiO2, Al2O3, MnO, FeO, S, 
        IB3, IB4, Total, KgCalSiderurgica, KgCalDolomitica, IdUsuario, TipoMuestra, NombreUsuario, IdTipoAnalisis, IdEstatusAnalisis)
        VALUES (getdate(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$params = array(
    $Tecnico, $Horno, $Turno, $Colada, $Grado, $CaO, $MgO, $SiO2, $Al2O3, $MnO, 
    $resultadosValidacion['FeO']['valor'], 
    $resultadosValidacion['S']['valor'], 
    $resultadosValidacion['IB3']['valor'], 
    $resultadosValidacion['IB4']['valor'], 
    $resultadosValidacion['Total']['valor'], 
    $KgCalSiderurgica, $KgCalDolomitica, $IdUsuario, $TipoMuestra, $NombreUsuario, $IdTipoAnalisis, $IdEstatusAnalisis
);
$stmt = sqlsrv_query($con, $sql, $params);

// Si la inserción fue exitosa, proceder a enviar el correo
if ($stmt !== false) {
    $fechaActual = new DateTime("now", new DateTimeZone('America/Mexico_City'));
    $fechaFormateada = $fechaActual->format('d/m/Y H:i:s A');
    $subject = ($overallStatus == 'ROJO' ? '🚨 ALERTA: ' : '') . "Análisis de Escoria: " . htmlspecialchars($Colada);
    
    // --- PLANTILLA DE CORREO (CONTENIDO COMPLETO Y SIN CAMBIOS) ---
    $message = '
    <!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Análisis de Escoria</title><style>
        body { font-family: "Segoe UI", sans-serif; line-height: 1.6; color: #333; background-color: #f5f5f5; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border: 1px solid #ddd; }
        .email-header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
        .email-header h1 { margin: 0; font-size: 24px; }
        .email-body { padding: 25px; }
        .section { margin-bottom: 25px; }
        .section-title { color: #2c3e50; border-bottom: 2px solid #eaeaea; padding-bottom: 8px; margin-bottom: 15px; font-size: 18px; font-weight: 600; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; }
        .info-item { margin-bottom: 8px; }
        .info-label { font-weight: bold; color: #555; }
        .results-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .results-table th { background-color: #f2f2f2; color: #333; padding: 12px; text-align: left; border-bottom: 2px solid #ddd; }
        .results-table td { padding: 12px; border-bottom: 1px solid #eaeaea; vertical-align: middle; }
        .limit-col { text-align: center; font-style: italic; color: #6c757d; }
        .email-footer { background: #f5f5f5; padding: 15px; text-align: center; font-size: 12px; color: #777; }
        .status-badge { display: inline-block; padding: 6px 12px; border-radius: 15px; font-weight: bold; font-size: 14px; }
        .status-pass { background-color: #d4edda; color: #155724; }
        .status-fail { background-color: #f8d7da; color: #721c24; }
    </style></head><body><div class="email-container">
        <div class="email-header"><h1>Reporte de Análisis de Escoria</h1></div>
        <div class="email-body">
            <div class="section">
                <h2 class="section-title">Información General</h2>
                <div class="info-grid">
                    <div class="info-item"><span class="info-label">Colada:</span> ' . htmlspecialchars($Colada) . '</div>
                    <div class="info-item"><span class="info-label">Grado:</span> ' . htmlspecialchars($Grado) . '</div>
                    <div class="info-item"><span class="info-label">Horno:</span> ' . htmlspecialchars($Horno) . '</div>
                    <div class="info-item"><span class="info-label">Turno:</span> ' . htmlspecialchars($Turno) . '</div>
                    <div class="info-item"><span class="info-label">Técnico:</span> ' . htmlspecialchars($Tecnico) . '</div>
                    <div class="info-item"><span class="info-label">Tipo de Muestra:</span> ' . htmlspecialchars($TipoMuestra) . '</div>
                    <div class="info-item"><span class="info-label">Analísta:</span> ' . htmlspecialchars($NombreUsuario) . '</div>
                    <div class="info-item"><span class="info-label">Fecha y Hora:</span> ' . $fechaFormateada . '</div>
                </div>
            </div>
            <div class="section">
                <h2 class="section-title">Resultados del Análisis</h2>
                <table class="results-table">
                    <thead><tr><th>Elemento</th><th class="limit-col">Límite / Rango</th><th style="text-align: center;">Valor</th></tr></thead>
                    <tbody>
                        <tr><td>CaO</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($CaO, 2)) . '</td></tr>
                        <tr><td>MgO</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($MgO, 2)) . '</td></tr>
                        <tr><td>SiO2</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($SiO2, 2)) . '</td></tr>
                        <tr><td>Al2O3</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($Al2O3, 2)) . '</td></tr>
                        <tr><td>MnO</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($MnO, 2)) . '</td></tr>
                        <tr><td>%FeO</td><td class="limit-col">' . $resultadosValidacion['FeO']['limite'] . '</td>' . formatValueCell($resultadosValidacion['FeO']['valor'], $resultadosValidacion['FeO']['status']) . '</tr>
                        <tr><td>%S</td><td class="limit-col">' . $resultadosValidacion['S']['limite'] . '</td>' . formatValueCell($resultadosValidacion['S']['valor'], $resultadosValidacion['S']['status']) . '</tr>
                        <tr><td>IB3</td><td class="limit-col">' . $resultadosValidacion['IB3']['limite'] . '</td>' . formatValueCell($resultadosValidacion['IB3']['valor'], $resultadosValidacion['IB3']['status']) . '</tr>
                        <tr><td>IB4</td><td class="limit-col">' . $resultadosValidacion['IB4']['limite'] . '</td>' . formatValueCell($resultadosValidacion['IB4']['valor'], $resultadosValidacion['IB4']['status']) . '</tr>
                        <tr><td>TOTAL</td><td class="limit-col">' . $resultadosValidacion['Total']['limite'] . '</td>' . formatValueCell($resultadosValidacion['Total']['valor'], $resultadosValidacion['Total']['status']) . '</td></tr>
                        <tr><td>Kg Cal Siderúrgica</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($KgCalSiderurgica, 2)) . '</td></tr>
                        <tr><td>Kg Cal Dolomítica</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($KgCalDolomitica, 2)) . '</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="email-footer">
            <p>Este es un mensaje automático, por favor no responda directamente a este correo.</p>
            <p>&copy; ' . date('Y') . ' ADM Calidad Central | Designed by TI Operaciones Acería Celaya.</p>
        </div>
    </div></body></html>';
    
    // Configuración y envío con PHPMailer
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

        // --- INICIO DE MODIFICACIÓN DE DESTINATARIOS ---
        
        // 1. Correo principal nuevo (maflores@deacero.com)
        
        // 2. Correo TO existente (dnavarro@deacero.com)
        $mail->addAddress('BSERRATO@deacero.com', 'BRENDA BERENICE SERRATO CORPUS');
        $mail->addAddress('aguel@deacero.com', 'ANDREA GUEL FRAIRE');
        $mail->addAddress('dnavarro@deacero.com', 'DANIEL ELISEO NAVARRO VAZQUEZ');
        $mail->addAddress('afuentes@deacero.com', 'AGUSTIN FUENTES CANTU'); 

        // 3. Definir la lista de nuevos CC para añadir (ya limpiada de duplicados)
        $new_cc_emails = [
            'afuentes@deacero.com','abelmares@deacero.com', 'aguel@deacero.com', 'BSERRATO@deacero.com', 'crincon@deacero.com', 
            'demartinez@deacero.com', 'EAGONZALEZ@deacero.com', 'ehandrade@deacero.com', 'EZAMORA@Deacero.com', 
            'garamirezl@deacero.com', 'jfalcantar@deacero.com', 'jhmireles@deacero.com', 'jocervantes@deacero.com', 
            'papulido@deacero.com', 'pbcedillo@deacero.com', 'phsalazar@deacero.com', 'pmontoya@deacero.com', 
            'ROARREDONDO@Deacero.com', 'rorozco@Deacero.com', 'techaram@deacero.com', 'TECHFRAM@deacero.com', 
            'tecnicoshf@deacero.com', 'VMARTINEZ@deacero.com'
        ];
        
        // 4. Agregar los correos CC existentes
        $existing_cc_emails = [
            'aguel@deacero.com', 
            'BSERRATO@deacero.com'
        ];

        // Se usa un array para rastrear los correos ya agregados y evitar duplicados
        $added_emails = [
            'dnavarro@deacero.com'
        ];
        
        // Agregar los CC existentes si no están en la lista TO
        foreach ($existing_cc_emails as $cc) {
            $email_clean = strtolower(trim($cc));
            if (!in_array($email_clean, $added_emails)) {
                 $mail->addCC($cc); // PHPMailer puede inferir el nombre si no se da
                 $added_emails[] = $email_clean;
            }
        }

        // Agregar los nuevos CC si no están ya en la lista (TO o CC existente)
        foreach ($new_cc_emails as $cc) {
            $email_clean = strtolower(trim($cc));
            if (!in_array($email_clean, $added_emails)) {
                 $mail->addCC($cc);
                 $added_emails[] = $email_clean;
            }
        }
        
        // --- FIN DE MODIFICACIÓN DE DESTINATARIOS ---

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->send();
        echo "<script>alert('✅ Análisis registrado y correo enviado correctamente.'); window.location.href = document.referrer;</script>";
    } catch (Exception $e) {
        echo "<script>alert('✅ Análisis registrado, pero hubo un error al enviar el correo: " . addslashes($mail->ErrorInfo) . "'); window.location.href = document.referrer;</script>";
    }
} else {
    die(print_r(sqlsrv_errors(), true));
}
?>