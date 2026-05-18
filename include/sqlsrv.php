<?php
$servername = "SRVACECELIMP";
$conexion = array(
    "Database" => "OPERLABORATORIO",
    "UID" => "consulta",
    "PWD" => "Password@123",
    "CharacterSet" => "UTF-8",
    "TrustServerCertificate" => true
);
$con = sqlsrv_connect($servername, $conexion);

error_reporting(0);

?>

 