<?php
/**
 * --------------------------------------------------------------------------
 * SECCIÓN 1: LÓGICA DEL SERVIDOR (PHP)
 * --------------------------------------------------------------------------
 */

// --- CONFIGURACIÓN INICIAL ---
include '../include/sqlsrv.php';
date_default_timezone_set('America/Mexico_City');


// --- DEFINICIÓN DE FUNCIONES PARA EL CLIMA ---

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
            $description = $condition['weatherDesc'][0]['value'] ?? 'Desconocido';
            $icon = 'cloud-sun';
            if (stripos($description, 'rain') !== false || stripos($description, 'llovizna') !== false) $icon = 'cloud-rain';
            if (stripos($description, 'sun') !== false || stripos($description, 'despejado') !== false) $icon = 'sun';
            if (stripos($description, 'cloud') !== false || stripos($description, 'nublado') !== false) $icon = 'cloud';
            if (stripos($description, 'storm') !== false || stripos($description, 'tormenta') !== false) $icon = 'bolt';
            if (stripos($description, 'snow') !== false || stripos($description, 'nieve') !== false) $icon = 'snowflake';
            if (stripos($description, 'fog') !== false || stripos($description, 'niebla') !== false) $icon = 'smog';
            return ['temp' => (int)$condition['temp_C'], 'humidity' => (int)$condition['humidity'], 'description' => $description, 'icon' => $icon, 'real_data' => true, 'location' => 'Ubicación Actual (Respaldo)'];
        }
    } catch (Exception $e) {
        error_log("Error en API de respaldo (wttr.in): " . $e->getMessage());
    }
    return ['temp' => '--', 'humidity' => '--', 'description' => 'No se pudo cargar el clima', 'icon' => 'exclamation-triangle', 'real_data' => false, 'location' => 'Error de conexión'];
}

/**
 * API Principal: Open-Meteo
 * Acepta coordenadas y devuelve los datos del clima. Si falla, llama al respaldo.
 */
function getWeatherData($latitude, $longitude) {
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&current=temperature_2m,relative_humidity_2m,weather_code&timezone=auto";
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        if (curl_errno($ch)) { throw new Exception(curl_error($ch)); }
        curl_close($ch);
        $data = json_decode($response, true);
        if ($data && isset($data['current'])) {
            $weatherDescriptions = [ 0 => 'Despejado', 1 => 'Mayormente despejado', 2 => 'Parcialmente nublado', 3 => 'Nublado', 45 => 'Niebla', 48 => 'Niebla helada', 51 => 'Llovizna ligera', 53 => 'Llovizna moderada', 55 => 'Llovizna densa', 56 => 'Llovizna helada ligera', 57 => 'Llovizna helada densa', 61 => 'Lluvia ligera', 63 => 'Lluvia moderada', 65 => 'Lluvia fuerte', 66 => 'Lluvia helada ligera', 67 => 'Lluvia helada fuerte', 71 => 'Nieve ligera', 73 => 'Nieve moderada', 75 => 'Nieve fuerte', 77 => 'Granos de nieve', 80 => 'Chubascos ligeros', 81 => 'Chubascos moderados', 82 => 'Chubascos violentos', 85 => 'Nevadas ligeras', 86 => 'Nevadas fuertes', 95 => 'Tormenta eléctrica', 96 => 'Tormenta con granizo ligero', 99 => 'Tormenta con granizo fuerte' ];
            $weatherIcons = [ 0 => 'sun', 1 => 'cloud-sun', 2 => 'cloud-sun', 3 => 'cloud', 45 => 'smog', 48 => 'smog', 51 => 'cloud-rain', 53 => 'cloud-rain', 55 => 'cloud-rain', 56 => 'snowflake', 57 => 'snowflake', 61 => 'cloud-rain', 63 => 'cloud-rain', 65 => 'cloud-showers-heavy', 66 => 'snowflake', 67 => 'snowflake', 71 => 'snowflake', 73 => 'snowflake', 75 => 'snowflake', 77 => 'snowflake', 80 => 'cloud-showers-heavy', 81 => 'cloud-showers-heavy', 82 => 'cloud-showers-heavy', 85 => 'snowflake', 86 => 'snowflake', 95 => 'bolt', 96 => 'bolt', 99 => 'bolt' ];
            $weatherCode = $data['current']['weather_code'];
            $location = ($latitude == 20.5212) ? 'DEACERO, Celaya' : 'Ubicación Actual';
            return ['temp' => round($data['current']['temperature_2m']), 'humidity' => $data['current']['relative_humidity_2m'], 'description' => $weatherDescriptions[$weatherCode] ?? 'Desconocido', 'icon' => $weatherIcons[$weatherCode] ?? 'question', 'real_data' => true, 'location' => $location];
        } else {
            throw new Exception('Respuesta inválida de Open-Meteo');
        }
    } catch (Exception $e) {
        error_log("Error en API principal (Open-Meteo): " . $e->getMessage());
        return getBackupWeatherData($latitude, $longitude);
    }
}

// --- MANEJADOR DE PETICIONES (ROUTER) ---
if (isset($_GET['action']) && $_GET['action'] === 'get_weather') {
    header('Content-Type: application/json');
    $lat = isset($_GET['lat']) ? (float)$_GET['lat'] : 20.5212; // Default a Celaya
    $lon = isset($_GET['lon']) ? (float)$_GET['lon'] : -100.9247; // Default a Celaya
    $weatherData = getWeatherData($lat, $lon);
    echo json_encode($weatherData);
    exit; // Termina el script aquí para no renderizar el HTML.
}

// --- LÓGICA DE CARGA DE PÁGINA NORMAL ---
$default_lat = 20.5212;
$default_lon = -100.9247;
$weather = getWeatherData($default_lat, $default_lon);

?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reloj Checador de Muestras | ADM Calidad Central</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link rel="stylesheet" type="text/css" href="../assets/libs/css/checador.css">
</head>

<body>
  <div class="container">
    <header>
      <h1>Checador de Muestras</h1>
      <p class="subtitle">Sistema de seguimiento de muestras</p>
    </header>

    <div class="dashboard-row">
      <div class="info-card">
        <div class="card-title">
          <i class="fas fa-info-circle"></i>
          <span>Información del Sistema</span>
        </div>
        <div class="datetime">
          <i class="fas fa-clock"></i>
          <span id="currentDateTime"></span>
        </div>
        <div class="weather-info">
          <i id="weather-icon" class="fas fa-<?php echo htmlspecialchars($weather['icon']); ?> weather-icon"></i>
          <div class="weather-data">
            <div id="weather-temp" class="weather-temp">
              <?php if ($weather['temp'] !== '--'): ?>
              <?php echo htmlspecialchars($weather['temp']); ?>°C,
              <?php echo htmlspecialchars($weather['humidity']); ?>% humedad
              <?php endif; ?>
            </div>
            <div id="weather-desc" class="weather-desc"><?php echo htmlspecialchars($weather['description']); ?> -
              <?php echo htmlspecialchars($weather['location']); ?></div>
          </div>
        </div>
      </div>

      <div class="scanner-card">
        <div class="card-title">
          <i class="fas fa-qrcode"></i>
          <span>Escáner de Muestras</span>
        </div>
        <input type="text" id="escaneo" class="hidden-scanner" autofocus autocomplete="off">
        <div id="status" class="status-waiting">
          <i class="fas fa-qrcode"></i>
          <span>Escáner activo - Listo para leer códigos</span>
        </div>
      </div>
    </div>

    <section class="recent-scans">
      <h2>
        <i class="fas fa-history"></i>
        <span>Registros recientes</span>
      </h2>
      <table id="tablaUltimos">
        <thead>
          <tr>
            <th>ID</th>
            <th>Material</th>
            <th>Fecha Registro</th>
            <th>Fecha Recibo</th>
            <th>Tiempo Transcurrido</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </section>

    <footer>
      <p>Gestweb | ADM Calidad Central &copy; <?php echo date('Y'); ?></p>
      <p>Designed by TI Operaciones Acería Celaya</p>
    </footer>
  </div>

  <script src="../include/checador.js"></script>

  <script>
  document.addEventListener('DOMContentLoaded', () => {

    function updateWeatherUI(data) {
      document.getElementById('weather-icon').className = `fas fa-${data.icon} weather-icon`;
      if (data.temp !== '--') {
        document.getElementById('weather-temp').textContent = `${data.temp}°C, ${data.humidity}% humedad`;
      } else {
        document.getElementById('weather-temp').textContent = '';
      }
      document.getElementById('weather-desc').textContent = `${data.description} - ${data.location}`;
    }

    function handleLocationSuccess(position) {
      const lat = position.coords.latitude;
      const lon = position.coords.longitude;

      fetch(`?action=get_weather&lat=${lat}&lon=${lon}`)
        .then(response => response.json())
        .then(data => {
          updateWeatherUI(data);
        })
        .catch(error => {
          console.error('Error al obtener el clima del servidor:', error);
        });
    }

    function handleLocationError(error) {
      console.warn(`No se pudo obtener la ubicación: ${error.message}. Se mantendrá la ubicación por defecto.`);
    }

    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(handleLocationSuccess, handleLocationError);
    } else {
      console.log("La geolocalización no es soportada por este navegador.");
    }
  });
  </script>

</body>

</html>