<?php
session_start();
include '../include/sqlsrv.php';

// Establecer el tiempo de inicio de sesión si no está ya establecido
if (!isset($_SESSION['login_time'])) {
    $_SESSION['login_time'] = time();
}

if (!isset($_SESSION['IdUsuario'])) {
    header("Location: ../secure/");
    exit(); // Detiene la ejecución después de redirigir
}

// Duración máxima de la sesión en segundos 
$max_session_duration = 19800;

// Tiempo restante de la sesión
$remaining_time = $max_session_duration - (time() - $_SESSION['login_time']);

// Verificar la duración de la sesión
if ($remaining_time <= 0) {
    // Destruir la sesión y redirigir al usuario a la página de inicio de sesión
    session_destroy();
    header("Location: ../secure/");
    exit();
}

// Asumiendo que $ClvUs está definido en algún lugar antes de estas consultas
$ClvUs = $_SESSION['IdUsuario'];

// Consulta para obtener información del usuario
$sql = "SELECT IdUsuario, CUB.IdUbicacion, CTU.IdTipoUsuario, CTU.TipoUsuario, EST.IdEstatus, username, CUB.Ubicacion, EST.Estatus 
        FROM CatUsuarios CU 
        INNER JOIN CatUbicaciones CUB ON CU.IdUbicacion = CUB.IdUbicacion 
        INNER JOIN CatTipoUsuarios CTU ON CU.IdTipoUsuario = CTU.IdTipoUsuario
        INNER JOIN CatEstatus EST ON CU.IdEstatus = EST.IdEstatus
        WHERE IdUsuario = ?";

$params = array($ClvUs);
$stmt = sqlsrv_query($con, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$userInfo = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($userInfo) {
    $IdUsuario = $userInfo['IdUsuario'];
    $IdUbicacionUs = $userInfo['IdUbicacion'];
    $IdTipoUsuario = $userInfo['IdTipoUsuario'];
    $TipoUsuario = $userInfo['TipoUsuario'];
    $IdEstatus = $userInfo['IdEstatus'];
    $username = $userInfo['username'];
    $Ubicacion = $userInfo['Ubicacion'];
    $Estatus = $userInfo['Estatus'];
} else {
    echo "Usuario no encontrado.";
    exit();
}

// Consulta para obtener permisos del usuario
$sql = "SELECT IdEstatus, IdUsuario, Administrador, Analisis, Muestreo, Insumos, PolvoZn, Chatarra, CqElementos, CqOxidos, Metrologia, Eads
        FROM CatPermisos WHERE IdUsuario = ?";

$stmt = sqlsrv_query($con, $sql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$permissions = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($permissions) {
    $Administrator = $permissions['Administrador'];
    $Administrador = $permissions['Administrador']; // Definir ambas para evitar problemas de compatibilidad
    $Analisis = $permissions['Analisis'];
    $Muestreo = $permissions['Muestreo'];
    $Insumos = $permissions['Insumos'];
    $PolvoZn = $permissions['PolvoZn'];
    $Chatarra = $permissions['Chatarra'];
    $CqElementos = $permissions['CqElementos'];
    $CqOxidos = $permissions['CqOxidos'];
    $Metrologia = $permissions['Metrologia'];
    $Eads = $permissions['Eads'];
} else {
    echo "Permisos no encontrados.";
    exit();
}

// Verificación de permisos (AHORA SÍ, después de haber cargado los datos de la base de datos)
$hasPermission = $Administrador == '1' || $Administrator == '1' || $Analisis == '1' || $Muestreo == '1' || $Insumos == '1' 
|| $PolvoZn == '1' || $Chatarra == '1' || $CqElementos == '1' || $CqOxidos == '1' || $Metrologia == '1'|| $Eads == '1';
?>

<?php
// Guardar el bloque HTML/JS para que se imprima EXACTAMENTE UNA VEZ, sin importar cuántas veces se incluya el archivo.
if (!defined('LOG_DATA_JS_RENDERED')) {
    define('LOG_DATA_JS_RENDERED', true);
?>
<script>
// Validación de permisos en JavaScript
var hasPermission = <?php echo json_encode($hasPermission); ?>;

window.onload = function() {
  if (!hasPermission) {
    document.body.innerHTML =
      '<div style="color: red; text-align: center; margin-top: 20px;">No cuentas con permisos para ver el contenido</div>';
  }
}

var remainingTime = <?php echo $remaining_time; ?>;

function startTimer() {
  const timerElement = document.getElementById('timer');
  if (!timerElement) return; // Evita errores si el elemento no existe en la vista actual
  
  setInterval(function() {
    if (remainingTime <= 0) {
      // Actualiza la página si el tiempo se ha agotado
      location.reload();
    } else {
      // Calcula minutos y segundos
      let minutes = Math.floor(remainingTime / 60);
      let seconds = remainingTime % 60;

      // Agrega ceros a los minutos y segundos si son menores a 10
      minutes = minutes < 10 ? '0' + minutes : minutes;
      seconds = seconds < 10 ? '0' + seconds : seconds;

      // Muestra el temporizador en el elemento HTML
      timerElement.textContent = minutes + ':' + seconds;

      // Decrementa el tiempo restante
      remainingTime--;
    }
  }, 1000);
}

// Inicializar el timer de forma segura al cargar la página
if (window.addEventListener) {
  window.addEventListener('load', startTimer);
} else {
  window.onload = startTimer;
}
</script>
<?php
}
?>