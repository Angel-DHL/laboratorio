<?php
session_start();

include '../include/sqlsrv.php'; // Asegúrate de incluir tu archivo de conexión SQL Server aquí

if (isset($_SESSION['IdUsuario'])) {
    header("Location: ../secure/securecheck.php");
    exit();
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Consulta para contar el número de usuarios con el correo y contraseña proporcionados
    $sql = "SELECT COUNT(*) as Numero FROM [dbo].[CatUsuarios] WHERE email=? AND password=?";
    $params = array($email, md5($password)); // md5 es inseguro, considera usar password_hash() en su lugar
    $result = sqlsrv_query($con, $sql, $params);
    
    if ($result === false) {
        echo "<script>alert('Error en la consulta SQL.')</script>";
    } else {
        $row = sqlsrv_fetch_array($result);
        $numero = intval($row['Numero']);
        
        if ($numero > 0) {
            // Usuario encontrado, obtener los detalles del usuario
            $sql = "SELECT * FROM [dbo].[CatUsuarios] WHERE email=? AND password=?";
            $params = array($email, md5($password)); // md5 es inseguro, considera usar password_hash() en su lugar
            $result = sqlsrv_query($con, $sql, $params);
            
            if ($result === false) {
                echo "<script>alert('Error en la consulta SQL para obtener detalles del usuario.')</script>";
            } else {
                $row = sqlsrv_fetch_array($result);
                $_SESSION['IdUsuario'] = $row['IdUsuario'];
                $idTipoUsuario = $row['IdTipoUsuario'];

                // Redirigir según el tipo de usuario
                if ($idTipoUsuario >= 1 && $idTipoUsuario <= 5) {
                    header("Location: ../secure/securecheck.php");
                    exit(); // Salir después de redirigir para evitar ejecución adicional
                }
            }
        } else {
            echo "<script>alert('El correo o la contraseña son incorrectos, volver a intentar.')</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="../assets/images/favicon.png" type="image/png" />
  <title>ADM Calidad Central | Ingresar</title>
  <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css" />
  <link rel="stylesheet" href="../assets/vendor/fonts/circular-std/style.css" />
  <link rel="stylesheet" href="../assets/libs/css/style.css" />
  <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome/css/fontawesome-all.css" />
  <style>
  html,
  body {
    height: 100%;
    margin: 0;
    overflow: hidden;
  }

  body {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #000;
  }

  /* Fondo con gradiente y pelotas rebotando */
  .background {
    position: fixed;
    width: 100%;
    height: 100%;
    background: linear-gradient(-125deg, #9293f0ff 0%, #ebc294ff 100%);
    overflow: hidden;
    z-index: -2;
  }

  .ball {
    position: absolute;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: radial-gradient(circle, #ff0000ff, #ffffffff);
    mix-blend-mode: screen;
    opacity: 1.8;
  }

  .glass {
    position: fixed;
    width: 120%;
    height: 100%;
    backdrop-filter: blur(25px);
    background: rgba(255, 255, 255, 0.05);
    z-index: -1;
  }

  .splash-container {
    z-index: 10;
  }

  /* Card estilos */
  .card {
    background: rgba(255, 255, 255, 0.8);
    border-radius: 20px;
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
  }
  </style>
</head>

<body>
  <div class="background">
    <div class="ball" style="left: 10%; top: 10%;" data-x="3" data-y="2.5"></div>
    <div class="ball" style="left: 30%; top: 20%;" data-x="2" data-y="1.5"></div>
    <div class="ball" style="left: 50%; top: 60%;" data-x="2.5" data-y="2"></div>
    <div class="ball" style="left: 70%; top: 40%;" data-x="1.5" data-y="2.8"></div>
    <div class="ball" style="left: 80%; top: 70%;" data-x="2.2" data-y="1.8"></div>
    <div class="ball" style="left: 20%; top: 80%;" data-x="3" data-y="2.3"></div>
    <div class="ball" style="left: 60%; top: 30%;" data-x="1.8" data-y="2.6"></div>
  </div>
  <div class="glass"></div>

  <center class="splash-container">
    <div class="card">
      <div class="card-header text-center">
        <a href="../secure/">
          <img class="logo-img" src="../assets/images/matraz.gif" height="50" alt="logo" />
        </a>
        <span class="splash-description" style="font-size:1.3rem;">ADM Calidad Central</span>
        <span class="splash-description" style="font-size:0.70rem; margin-top:-3%; margin-bottom:-5%;">
          Designed by TI Operaciones Acería Celaya.
        </span>
      </div>
      <div class="card-body">
        <form action="" method="POST">
          <div class="form-group">
            <input class="form-control form-control-lg" id="email" name="email" type="email" placeholder="Correo"
              autocomplete="off" required>
          </div>
          <div class="form-group">
            <input class="form-control form-control-lg" id="password" name="password" type="password"
              placeholder="Contraseña" required>
          </div>
          <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block">Entrar</button>
        </form>
      </div>
      <div class="card-footer bg-white p-3 d-flex justify-content-around">
        <!-- Botón 1 -->
        <a href="../pages/rp-dashboard-public.php" target="_blank"
          class="btn btn-primary shadow-sm btn-modern btn-sm-custom">
          <i class="fas fa-chart-line me-2"></i> Dashboard Público
        </a>

        <!-- Botón 2 -->
        <a href="../pages/eod-tableros.php" target="_blank" class="btn btn-success shadow-sm btn-modern btn-sm-custom">
          <i class="fa-regular fa-star"></i> Tablero EOD
        </a>
      </div>

      <style>
      /* Estilo moderno reducido */
      .btn-modern {
        border-radius: 8px;
        transition: all 0.3s ease;
        font-weight: 600;
      }

      /* Tamaño personalizado 30% más pequeño */
      .btn-sm-custom {
        padding: 0.4rem 0.4rem;
        /* Menos padding */
        font-size: 0.85rem;
        /* Texto más pequeño */
      }

      /* Efecto hover */
      .btn-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
      }

      /* Íconos */
      .btn-modern i {
        font-size: 1em;
      }

      /* Espacio entre botones */
      .card-footer a {
        flex: 1;
        margin: 0 5px;
        text-align: center;
      }
      </style>

      <!-- FontAwesome para iconos -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

      <div class="card-footer bg-white p-0">
        <div class="card-footer-item card-footer-item-bordered">
          <a href="mailto:lalfaro@deacero.com&subject=Solicitud%20de%20Acceso%20al%20ADM-Laboratorio&body=Por%20favor%20complete%20la%20siguiente%20informaci%C3%B3n:%0A%0A-%20Correo%20del%20solicitante:%20%0A-%20Motivo%20de%20acceso:%20%0A-%20Acciones%20a%20realizar:%20%0A-%20Fecha%20requerida:%20%0A%0AGracias.%0A%0A"
            style="display: inline-block; background: #0066cc; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">
            📩 Solicitar Acceso al Sistema
          </a>
        </div>

      </div>
    </div>
  </center>

  <script>
  // Animación tipo DVD de rebote al 60% de velocidad
  const balls = document.querySelectorAll('.ball');
  const bounds = {
    width: window.innerWidth,
    height: window.innerHeight
  };

  const positions = Array.from(balls).map(ball => {
    return {
      el: ball,
      x: parseFloat(ball.style.left),
      y: parseFloat(ball.style.top),
      vx: parseFloat(ball.dataset.x) * 0.4, // REDUCCIÓN DE VELOCIDAD
      vy: parseFloat(ball.dataset.y) * 0.4 // REDUCCIÓN DE VELOCIDAD
    };
  });

  function animate() {
    positions.forEach(pos => {
      pos.x += pos.vx;
      pos.y += pos.vy;

      if (pos.x <= 0 || pos.x >= 100) pos.vx *= -1;
      if (pos.y <= 0 || pos.y >= 100) pos.vy *= -1;

      pos.el.style.left = `${pos.x}%`;
      pos.el.style.top = `${pos.y}%`;
    });

    requestAnimationFrame(animate);
  }

  animate();
  </script>


  <script src="../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
  <script src="../include/includes.js"></script>
</body>

</html>