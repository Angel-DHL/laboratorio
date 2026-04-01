<?php 
include '../include/sqlsrv.php';
$query = "SELECT Administrador, Analisis, Muestreo, Insumos, PolvoZn, Chatarra, CqElementos, CqOxidos, Metrologia, Eads 
          FROM CatPermisos 
          WHERE IdUsuario = '$Cl' AND IdEstatus = '1'";
$result = sqlsrv_query($con, $query);

if ($result) {
    $row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
    // Obtener los valores de los permisos
    $isAdmin = $row['Administrador'];
    $isAnalisis = $row['Analisis'];
    $isMuestreo = $row['Muestreo'];
    $isInsumos = $row['Insumos'];
    $isPolvoZn = $row['PolvoZn'];
    $isChatarra = $row['Chatarra'];
    $isCqElementos = $row['CqElementos'];
    $isCqOxidos = $row['CqOxidos'];
    $isMetro = $row['Metrologia'];
    $isEads = $row['Eads'];
} else {
    // Si hay algún error en la consulta, por defecto todos los permisos son 0 (desactivados)
    $isAdmin = $isAnalisis = $isMuestreo = $isInsumos = $isPolvoZn = $isChatarra = $isCqElementos = $isCqOxidos = $isMetro = $isEads = 0;
}

// Función para determinar si un checkbox debe estar marcado
function isChecked($value) {
    return $value == 1 ? 'checked' : '';
}