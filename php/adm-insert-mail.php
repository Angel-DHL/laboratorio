z<?php
include '../include/sqlsrv.php';

// session_start(); // Si es necesario iniciar sesión, descomenta esta línea

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $cpassword = md5($_POST['cpassword']);
    $Pista = $_POST['password'];
    $IdUbicacion = $_POST['IdUbicacion'];
    $IdTipoUsuario = $_POST['IdTipoUsuario'];
    $IdEstatus = '1';
    $Default = '0';

    if ($password == $cpassword) {
        // Insertar usuario en CatUsuarios
        $sql_insert_usuario = "INSERT INTO [dbo].[CatUsuarios] (username, email, password, Pista, IdUbicacion, IdTipoUsuario, IdEstatus)
                               VALUES ('$username', '$email', '$password', '$Pista', '$IdUbicacion', '$IdTipoUsuario','$IdEstatus')";
        $stmt_usuario = sqlsrv_query($con, $sql_insert_usuario);

        if ($stmt_usuario === false) {
            echo "<script>alert('¡Ups! Algo salió mal al insertar usuario: " . print_r(sqlsrv_errors(), true) . "');</script>";
        } else {
            // Obtener el idUsuario generado
            $sql_get_id = "SELECT SCOPE_IDENTITY() AS IdUsuario";
            $stmt_id = sqlsrv_query($con, $sql_get_id);
            if ($stmt_id === false) {
                echo "<script>alert('¡Ups! Algo salió mal al obtener el idUsuario: " . print_r(sqlsrv_errors(), true) . "');</script>";
            } else {
                $row = sqlsrv_fetch_array($stmt_id, SQLSRV_FETCH_ASSOC);
                $IdUsuario = $row['IdUsuario'];

                // Insertar permisos en CatPermisos usando el idUsuario
                $IdEstatus = 1; 
                $sql_insert_permisos = "INSERT INTO [dbo].[CatPermisos] (IdEstatus, IdUsuario,Administrador,Analisis, Muestreo, Insumos, PolvoZn, Chatarra, CqElementos, CqOxidos,Metrologia,Eads)
                                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $params_permisos = array($IdEstatus, $IdUsuario,$Default,$Default,$Default,$Default,$Default,$Default,$Default,$Default,$Default,$Default);
                $stmt_permisos = sqlsrv_query($con, $sql_insert_permisos, $params_permisos);

                if ($stmt_permisos === false) {
                    echo "<script>alert('¡Ups! Algo salió mal al insertar permisos: " . print_r(sqlsrv_errors(), true) . "');</script>";
                } else {
                    echo "<script>alert('¡Excelente! Registro de usuario completado.'); window.location.href = document.referrer;</script>";
                    exit;
                }
            }
        }
    } else {
        echo "<script>alert('¡Ups! La contraseña no coincide.');</script>";
    }
}