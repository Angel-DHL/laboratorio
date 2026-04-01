<?php
require '../assets/vendor/PHPMailer/src/PHPMailer.php';
require '../assets/vendor/PHPMailer/src/SMTP.php';
require '../assets/vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ================== CARGA SEGURA DE CONFIGURACIÓN ==================
$config = require __DIR__ . '/../../config/labcel.php';
// ==================================================================

if (isset($_POST['IdMuestra'])) {
    $IdMuestra = $_POST['IdMuestra'];
    
    // Database connection to get analysis results and user email
    include '../include/sqlsrv-debug.php';
    
    // Get sample information
    $sqlSample = "SELECT om.IdMuestra, om.IdMaterial, om.IdCalificacion, u.email, 
                  om.FechaRegistro, om.FechaAnalisis, om.Humedad, om.Clima,
                  m.Material as MaterialNombre, om.Proveedor
                  FROM dbo.[OperMuestras] om
                  JOIN dbo.[CatUsuarios] u ON om.IdUsuarioOper = u.IdUsuario
                  JOIN dbo.[CatMateriales] m ON om.IdMaterial = m.IdMaterial
                  WHERE om.IdMuestra = ?";
    $params = array($IdMuestra);
    $stmtSample = sqlsrv_query($con, $sqlSample, $params);
    
    if ($stmtSample === false || !sqlsrv_has_rows($stmtSample)) {
        die('Error al obtener información de la muestra: ' . print_r(sqlsrv_errors(), true));
    }
    
    $sampleInfo = sqlsrv_fetch_array($stmtSample, SQLSRV_FETCH_ASSOC);
    
    // Format dates
    $fechaRegistro = $sampleInfo['FechaRegistro'] ? $sampleInfo['FechaRegistro']->format('d/m/Y H:i') : 'N/A';
    $fechaAnalisis = $sampleInfo['FechaAnalisis'] ? $sampleInfo['FechaAnalisis']->format('d/m/Y H:i') : 'N/A';
    
    // Get analysis results
    $sqlResults = "SELECT e.Nombre, ra.Valor
                   FROM dbo.[OperResultadoAnalisis] ra
                   JOIN dbo.[CatElementos] e ON ra.IdElemento = e.IdElemento
                   WHERE ra.IdMuestra = ?
                   ORDER BY e.Nombre";
    $stmtResults = sqlsrv_query($con, $sqlResults, array($IdMuestra));
    
    if ($stmtResults === false) {
        die('Error al obtener resultados del análisis: ' . print_r(sqlsrv_errors(), true));
    }
    
    $results = [];
    while ($row = sqlsrv_fetch_array($stmtResults, SQLSRV_FETCH_ASSOC)) {
        $results[] = $row;
    }
    
    // Create email content with modern design
    $subject = "Resultados de Análisis - Muestra " . $sampleInfo['IdMuestra'];
    
    // --- PLANTILLA DE CORREO (CONTENIDO COMPLETO Y SIN CAMBIOS) ---
    $message = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resultados de Análisis</title>
        <style>
            body {
                font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                background-color: #f5f5f5;
                margin: 0;
                padding: 0;
            }
            .email-container {
                max-width: 600px;
                margin: 0 auto;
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
            }
            .email-body {
                padding: 20px;
            }
            .section {
                margin-bottom: 20px;
            }
            .section-title {
                color: #2c3e50;
                border-bottom: 2px solid #eaeaea;
                padding-bottom: 8px;
                margin-bottom: 15px;
                font-size: 18px;
            }
            .info-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                margin-bottom: 15px;
            }
            .info-item {
                margin-bottom: 8px;
            }
            .info-label {
                font-weight: bold;
                color: #555;
            }
            .results-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }
            .results-table th {
                background-color: #2c3e50;
                color: white;
                padding: 10px;
                text-align: left;
            }
            .results-table td {
                padding: 10px;
                border-bottom: 1px solid #eaeaea;
            }
            .results-table tr:nth-child(even) {
                background-color: #f9f9f9;
            }
            .status-badge {
                display: inline-block;
                padding: 4px 8px;
                border-radius: 4px;
                font-weight: bold;
                font-size: 14px;
            }
            .status-pass {
                background-color: #d4edda;
                color: #155724;
            }
            .status-fail {
                background-color: #f8d7da;
                color: #721c24;
            }
            .email-footer {
                background: #f5f5f5;
                padding: 15px;
                text-align: center;
                font-size: 12px;
                color: #777;
            }
            @media screen and (max-width: 480px) {
                .info-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                <h1>Resultados de Análisis de Laboratorio</h1>
            </div>
            
            <div class="email-body">
                <div class="section">
                    <h2 class="section-title">Información de la Muestra</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">ID de Muestra:</span>
                            <span>#' . htmlspecialchars($sampleInfo['IdMuestra']) . '</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Material:</span>
                            <span>' . htmlspecialchars($sampleInfo['MaterialNombre']) . '</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Proveedor:</span>
                            <span>' . htmlspecialchars($sampleInfo['Proveedor']) . '</span>
                        </div>                        
                        <div class="info-item">
                            <span class="info-label">Fecha de Registro:</span>
                            <span>' . htmlspecialchars($fechaRegistro) . '</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Fecha de Análisis:</span>
                            <span>' . htmlspecialchars($fechaAnalisis) . '</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Condiciones Ambientales de Humedad:</span>
                            <span>' . htmlspecialchars($sampleInfo['Humedad'] ?? 'N/A') . '</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Condiciones Climáticas:</span>
                            <span>' . htmlspecialchars($sampleInfo['Clima'] ?? 'N/A') . '</span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Estado del Análisis:</span>
                        <span class="status-badge ' . ($sampleInfo['IdCalificacion'] == 1 ? 'status-pass' : 'status-fail') . '">
                            ' . ($sampleInfo['IdCalificacion'] == 1 ? 'Cumple con especificaciones' : 'No cumple con especificaciones') . '
                        </span>
                    </div>
                </div>
                
                <div class="section">
                    <h2 class="section-title">Resultados del Análisis</h2>
                    <table class="results-table">
                        <thead>
                            <tr>
                                <th>Elemento</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>';
    
    foreach ($results as $result) {
        $message .= '
                            <tr>
                                <td>' . htmlspecialchars($result['Nombre']) . '</td>
                                <td>' . htmlspecialchars($result['Valor']) . '</td>
                            </tr>';
    }
    
    $message .= '
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="email-footer">
                <p>Este es un mensaje automático, por favor no responda directamente a este correo.</p>
                <p>&copy; ' . date('Y') . ' ADM Calidad Central | Designed by TI Operaciones Acería Celaya.</p>
            </div>
        </div>
    </body>
    </html>';
    
    // Send email using PHPMailer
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
        
        // Recipients
        $mail->setFrom('dea.admlaboratorio@gmail.com', 'ADM Calidad Central | Celaya Gto.');
        $mail->addAddress($sampleInfo['email']);
        // Agregar copias a otros 2 correos (CC)
        $mail->addCC('lcostilla@deacero.com', 'JEFE DE LABORATORIO');
        $mail->addCC('jcerriteno@deacero.com', 'JAVIER CERRITENO SALGADO');
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message);
        
        $mail->send();
        
        // Show success message
        echo "<script>
                alert('Los resultados han sido enviados por correo electrónico.');
                window.location.href = '../pages/';
              </script>";
    } catch (Exception $e) {
        echo "<script>
                alert('Error al enviar el correo: {$mail->ErrorInfo}');
                window.location.href = '../pages/';
              </script>";
    }
    
    // Close database connection
    sqlsrv_free_stmt($stmtSample);
    sqlsrv_free_stmt($stmtResults);
    sqlsrv_close($con);
} else {
    echo "<script>
            alert('No se recibió el ID de muestra.');
            window.location.href = '../pages/';
          </script>";
}
?>