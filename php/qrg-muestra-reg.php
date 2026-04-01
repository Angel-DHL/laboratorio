<?php
require '../assets/vendor/phpqrcode/qrlib.php';
include '../include/sqlsrv-debug.php'; // Conexión SQL Server

// Obtener valores GET
$IdMuestra   = $_GET['C0pH3Mu/DIi3V2/2dXvb/pg'] ?? '';
$IdMaterial  = $_GET['Dir0CvU3r'] ?? '';
$imprimir    = $_GET['imprimir'] ?? 0;

// Validar datos requeridos
if (empty($IdMuestra) || empty($IdMaterial)) {
    die("Datos insuficientes para generar el QR.");
}

// Obtener nombre del material
$nombreMaterial = "Material no encontrado"; // Valor por defecto

$sql = "SELECT * FROM CatMateriales WHERE IdMaterial = ?";
$params = [$IdMaterial];
$stmt = sqlsrv_query($con, $sql, $params);

if ($stmt && ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))) {
    $nombreMaterial = $row['Material'];
}

sqlsrv_free_stmt($stmt);

// Construir URL para el QR
$urlQR = urlencode($IdMuestra);

// Crear QR temporal
$filename = tempnam(sys_get_temp_dir(), 'qr_') . ".png";
QRcode::png($urlQR, $filename, QR_ECLEVEL_L, 3, 1);

// Preparar otros datos
date_default_timezone_set('America/Mexico_City');
$fechaActual = date('d/m/y g:i A');
$codigoMuestra = "MUE-" . str_pad($IdMuestra, 6, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Etiqueta Muestra #<?= $codigoMuestra ?></title>
    <style>
        @page {
            size: 62mm 30mm;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            width: 62mm;
            height: 30mm;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .etiqueta {
            width: 58mm;  /* Reducido para margen */
            height: 28mm; /* Reducido para margen */
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 1mm;
            box-sizing: border-box;
        }
        .qr-container {
            display: flex;
            align-items: center;
            gap: 2mm;
            width: 100%;
        }
        .qr-code {
            width: 20mm;  /* Reducido ligeramente */
            height: 20mm; /* Reducido ligeramente */
            flex-shrink: 0;
        }
        .datos {
            font-size: 7.5pt; /* Ajuste fino */
            text-align: left;
            flex-grow: 1;
            line-height: 1.2;
        }
        .datos div {
            margin: 0.5mm 0;
        }
        .footer {
            font-size: 6.5pt;
            text-align: center;
            margin-top: 1mm;
            width: 100%;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .etiqueta {
                margin: 0 auto; /* Centrado en impresión */
            }
        }
    </style>
</head>
<body>
    <div class="etiqueta">
        <div class="qr-container">
            <img class="qr-code" src="data:image/png;base64,<?= base64_encode(file_get_contents($filename)) ?>" alt="QR">
            <div class="datos">
                <div><strong>Muestra:</strong> <?= $codigoMuestra ?></div>
                <div><strong>Material:</strong> <?= $nombreMaterial ?></div>
                <div><strong>Registro:</strong> <?= $fechaActual ?></div>
                <div class="footer"><strong>ADM Lab | </strong><?= $_SERVER['HTTP_HOST'] ?></div>
            </div>
        </div>
    </div>

    <script>
        if (<?= $imprimir ?>) {
            window.addEventListener('afterprint', function () {
                setTimeout(() => window.location.href = '../pages/', 300);
            });
            setTimeout(() => window.print(), 200);
        }
    </script>
</body>
</html>
<?php unlink($filename); ?>
