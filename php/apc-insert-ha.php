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
$IdUsuario          = $IdUsuario; // Asume que esta variable viene de una sesión
$IdTipoAnalisis     = 2;
$NombreUsuario      = $username; // Asume que esta variable viene de una sesión
$TipoMuestra        = $_POST['TipoMuestra'] ?? '';
$Tecnico            = $_POST['Tecnico'] ?? '';
$Horno              = $_POST['HORNO'] ?? '';
$Turno              = $_POST['Turno'] ?? '';
$Colada             = $_POST['COLADA'] ?? '';
$Grado              = $_POST['GRADO'] ?? '';
$CaO                = floatval($_POST['CaO'] ?? 0);
$MgO                = floatval($_POST['MgO'] ?? 0);
$SiO2               = floatval($_POST['SiO2'] ?? 0);
$Al2O3              = floatval($_POST['Al2O3'] ?? 0);
$MnO                = floatval($_POST['MnO'] ?? 0);
$FeO                = floatval($_POST['FeO'] ?? 0);
$S                  = floatval($_POST['S'] ?? 0);
$Total              = floatval($_POST['TOTAL'] ?? 0);
$KgCalSiderurgica   = floatval($_POST['KgCalSiderurgica'] ?? 0);
$KgCalDolomitica    = floatval($_POST['KgCalDolomitica'] ?? 0);

// Se calculan los 3 índices en el servidor para mayor seguridad
$denominador_ib3_ib4 = $SiO2 + $Al2O3;
$denominador_ib2 = $SiO2;

$IB2_calculado = ($denominador_ib2 > 0) ? ($CaO / $denominador_ib2) : 0;
$IB3_calculado = ($denominador_ib3_ib4 > 0) ? ($CaO / $denominador_ib3_ib4) : 0;
$IB4_calculado = ($denominador_ib3_ib4 > 0) ? (($CaO + $MgO) / $denominador_ib3_ib4) : 0;

// Insertar en la base de datos
$sql = "INSERT INTO OperAnalisisHorno
        (Fecha, Tecnico, Horno, Turno, Colada, Grado, CaO, MgO, SiO2, Al2O3, MnO, FeO, S, 
        IB2, IB3, IB4, Total, KgCalSiderurgica, KgCalDolomitica, IdUsuario, TipoMuestra, NombreUsuario, IdTipoAnalisis, IdEstatusAnalisis)
        VALUES (getdate(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$params = array(
    $Tecnico, $Horno, $Turno, $Colada, $Grado, $CaO, $MgO, $SiO2, $Al2O3, $MnO, 
    $FeO, 
    $S, 
    $IB2_calculado,
    $IB3_calculado, 
    $IB4_calculado, 
    $Total, 
    $KgCalSiderurgica, $KgCalDolomitica, $IdUsuario, $TipoMuestra, $NombreUsuario, $IdTipoAnalisis, $IdTipoAnalisis
);
$stmt = sqlsrv_query($con, $sql, $params);

// Si la inserción fue exitosa, proceder a enviar el correo
if ($stmt !== false) {
    $fechaActual = new DateTime("now", new DateTimeZone('America/Mexico_City'));
    $fechaFormateada = $fechaActual->format('d/m/Y H:i:s A');
    
    $subject = "Análisis de Afino: " . htmlspecialchars($Colada);
    
    // --- PLANTILLA DE CORREO (CONTENIDO COMPLETO Y SIN CAMBIOS) ---
    $message = '
    <!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Análisis de Afino</title><style>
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
    </style></head><body><div class="email-container">
        <div class="email-header"><h1>Reporte de Análisis de Afino</h1></div>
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
                        <tr><td>%FeO</td><td class="limit-col">&le; 1</td><td style="text-align: center;">' . htmlspecialchars(number_format($FeO, 2)) . '</td></tr>
                        <tr><td>%S</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($S, 2)) . '</td></tr>
                        <tr><td>IB2</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($IB2_calculado, 2)) . '</td></tr>
                        <tr><td>IB3</td><td class="limit-col">--</td><td style="text-align: center;">' . htmlspecialchars(number_format($IB3_calculado, 2)) . '</td></tr>
                        <tr><td>IB4</td><td class="limit-col">1.60 - 2.40</td><td style="text-align: center;">' . htmlspecialchars(number_format($IB4_calculado, 2)) . '</td></tr>
                        <tr><td>TOTAL</td><td class="limit-col">&le; 100.00</td><td style="text-align: center;">' . htmlspecialchars(number_format($Total, 2)) . '</td></tr>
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
        $mail->addAddress('dnavarro@deacero.com', 'DAVID NAVARRO');
        
        // --- INICIO DE LÓGICA PARA AÑADIR/EVITAR DUPLICADOS EN CC ---
        
        // Correo TO existente
        $added_emails = [strtolower(trim('dnavarro@deacero.com'))]; 
        
        // 1. Correos CC existentes (los añadimos directamente y los rastreamos)
        $existing_cc_emails = [
            ['aguel@deacero.com', 'ANDREA GUEL FRAIRE'], 
            ['BSERRATO@deacero.com', 'BRENDA BERENICE SERRATO CORPUS'],
            ['afuentes@deacero.com', 'AGUSTIN FUENTES CANTU']
        ];
        
        // 2. Lista de nuevos correos a añadir en CC (ya consolidada y sin los que eran solo duplicados internos)
        $new_cc_emails = [
'demartinez@deacero.com','EAGONZALEZ@deacero.com','EZAMORA@Deacero.com','garamirezl@deacero.com','abelmares@deacero.com',
        'jfalcantar@deacero.com','jocervantes@deacero.com','papulido@deacero.com','pbcedillo@deacero.com','pmontoya@deacero.com', 'demartinez@deacero.com','aguel@deacero.com',
        'ROARREDONDO@Deacero.com','techaram@deacero.com','pmontoya@deacero.com','jhmireles@deacero.com','VMARTINEZ@deacero.com', 
        ];
        
        // Agregamos los CC existentes (manteniendo los nombres)
        foreach ($existing_cc_emails as $cc_info) {
            $mail->addCC($cc_info[0], $cc_info[1]);
            $added_emails[] = strtolower(trim($cc_info[0]));
        }

        // Agregamos los nuevos CC si NO están ya en la lista de control
        foreach ($new_cc_emails as $cc) {
            $email_clean = strtolower(trim($cc));
            // Verificamos si ya está en la lista (TO o CC existente)
            if (!in_array($email_clean, $added_emails)) {
                $mail->addCC($cc); // PHPMailer puede inferir el nombre
                $added_emails[] = $email_clean;
            }
        }
        
        // --- FIN DE LÓGICA PARA AÑADIR/EVITAR DUPLICADOS EN CC ---
        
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