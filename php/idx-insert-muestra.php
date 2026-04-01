<?php
include '../include/sqlsrv.php';
include '../include/log-data.php';

// Verificar conexión a la base de datos
if (!isset($con) || !$con) {
    die("Error: No se pudo establecer conexión con la base de datos.");
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Error: Acceso no permitido.");
}

/**
 * --------------------------------------------------------------------------
 * SECCIÓN DE FUNCIONES PARA OBTENER DATOS METEOROLÓGICOS
 * Lógica robusta que reemplaza el generador de números aleatorios.
 * --------------------------------------------------------------------------
 */

/**
 * API de Respaldo: wttr.in
 * Se ejecuta solo si la API principal falla.
 */
function getBackupWeatherData($latitude, $longitude) {
    $url = "https://wttr.in/{$latitude},{$longitude}?format=j1";
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, 'ChecadorApp/1.0');
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        if ($data && isset($data['current_condition'][0])) {
            $condition = $data['current_condition'][0];
            return [
                'temperatura' => (int)$condition['temp_C'] . '°C',
                'humedad' => (int)$condition['humidity'] . '%'
            ];
        }
    } catch (Exception $e) {
        error_log("Error en API de respaldo (wttr.in): " . $e->getMessage());
    }
    // Fallback final si ambas APIs fallan. Guarda '--' para integridad de datos.
    return ['temperatura' => '--', 'humedad' => '--'];
}

/**
 * API Principal: Open-Meteo
 * Intenta obtener el clima y, si falla, llama a la función de respaldo.
 */
function getWeatherData() {
    $latitude = 20.5212;  // Coordenadas fijas de DEACERO, Celaya
    $longitude = -100.9247;
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&current=temperature_2m,relative_humidity_2m&timezone=auto";
    
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Tiempo de espera de 5 segundos
        $response = curl_exec($ch);

        if (curl_errno($ch)) { throw new Exception(curl_error($ch)); }
        curl_close($ch);

        $data = json_decode($response, true);
        
        if ($data && isset($data['current'])) {
            return [
                'temperatura' => round($data['current']['temperature_2m']) . '°C',
                'humedad' => $data['current']['relative_humidity_2m'] . '%'
            ];
        } else {
            // Si la respuesta no es válida, activa el respaldo
            throw new Exception('Respuesta inválida de Open-Meteo');
        }
    } catch (Exception $e) {
        error_log("Error en API principal (Open-Meteo), intentando respaldo: " . $e->getMessage());
        return getBackupWeatherData($latitude, $longitude);
    }
}
// --- FIN DE LA SECCIÓN DE FUNCIONES DEL CLIMA ---


// Función para sanitizar entrada
function getPostValue($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : null;
}

// Obtener y validar datos obligatorios del formulario
$IdMaterial = getPostValue('IdMaterial');
$Proveedor = getPostValue('Proveedor');
$Tonelaje = getPostValue('Tonelaje');

if (empty($IdMaterial)) {
    die("Error: Faltan campos obligatorios (Material, Proveedor).");
}

// Obtener otros datos del formulario
$Remision = getPostValue('Remision');
$PlacaTractor = getPostValue('PlacaTractor');
$PlacaTolva = getPostValue('PlacaTolva');
$PlantaHumos = getPostValue('PlantaHumos');
$Solicitante = getPostValue('Solicitante');
$Area = getPostValue('Area');
$Identificacion = getPostValue('Identificacion');
$Analisis = getPostValue('Analisis');

// Validar datos de usuario de la sesión
if (!isset($IdUsuario) || !isset($IdUbicacionUs)) {
    die("Error: No se pudo verificar la sesión del usuario.");
}

// Obtener datos meteorológicos usando la nueva lógica robusta
$weather = getWeatherData();

// Configurar parámetros para la inserción en la base de datos
$IdEstatusAnalisis = 1; // Estado inicial

// Consulta SQL con OUTPUT INSERTED para obtener el ID directamente
$sql = "INSERT INTO [dbo].[OperMuestras] (
    IdMaterial, Proveedor, Tonelaje, Remision, PlacaTractor, PlacaTolva,
    PlantaHumos, Solicitante, Area, Identificacion, Analisis,
    IdUsuarioOper, IdEstatusAnalisis, IdUbicacionMuestra, Clima, Humedad
) OUTPUT INSERTED.IdMuestra 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$params = array(
    $IdMaterial, $Proveedor, $Tonelaje, $Remision, $PlacaTractor, $PlacaTolva,
    $PlantaHumos, $Solicitante, $Area, $Identificacion, $Analisis,
    $IdUsuario, $IdEstatusAnalisis, $IdUbicacionUs, 
    $weather['temperatura'], // Dato real o '--' si falla
    $weather['humedad']      // Dato real o '--' si falla
);

// Ejecutar consulta
$stmt = sqlsrv_query($con, $sql, $params);

if ($stmt === false) {
    // Es importante mostrar el error de SQL Server para depurar
    die("Error al registrar la muestra: <pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}

// Obtener el ID de la muestra insertada
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$row || !isset($row['IdMuestra'])) {
    die("Error: No se pudo obtener el ID de la muestra registrada.");
}
$IdMuestraInsertado = $row['IdMuestra'];

// Construir URL para el QR
$urlQR = "../php/qrg-muestra-reg.php?C0pH3Mu/DIi3V2/2dXvb/pg=".urlencode($IdMuestraInsertado)."&Dir0CvU3r=".urlencode($IdMaterial);

// Usar json_encode para pasar variables a JavaScript de forma segura
$js_IdMuestra = json_encode($IdMuestraInsertado);
$js_urlQR = json_encode($urlQR);

// Redirección con parámetro para imprimir
echo "<script>
    if (confirm('Muestra #' + $js_IdMuestra + ' registrada correctamente. ¿Desea generar e imprimir la etiqueta QR?')) {
        // Redirigir a la página de QR con parámetro de impresión
        window.location.href = $js_urlQR + '&imprimir=1';
    } else {
        window.location.href = '../pages/';
    }
</script>";
exit();
?>