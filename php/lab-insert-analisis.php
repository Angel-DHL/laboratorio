<?php
include '../include/sqlsrv.php';
include '../include/log-data.php';

function obtener_criterio($id_material, $id_elemento) {
    $criterios = [
        16 => [
            28 => ['min' => 92, 'max' => 100], 
            29 => ['min' => 0, 'max' => 3], 
            7  => ['min' => 0, 'max' => 2.5], 
            1 => ['min' => 0, 'max' => 1], 
            30 => ['min' => 0, 'max' => 4], 
        ],
        3 => [
            1 => ['min' => 0, 'max' => 1], 
        ],
        2 => [
            1 => ['min' => 0, 'max' => 1], 
        ],
        18 => [
            28 => ['min' => 92, 'max' => 100], 
            29 => ['min' => 0, 'max' => 3], 
            7  => ['min' => 0, 'max' => 2.5], 
            30 => ['min' => 0, 'max' => 4], 
            1 => ['min' => 0, 'max' => 1], 
        ],        
        17 => [
            28 => ['min' => 96, 'max' => 100], 
            29 => ['min' => 0, 'max' => 3], 
            7  => ['min' => 0, 'max' => 2.5], 
            30 => ['min' => 0, 'max' => 3], 
            1 => ['min' => 0, 'max' => 1],
            40 => ['min' => 0, 'max' => 850], 
        ],        
        14 => [
            25 => ['min' => 75, 'max' => 100], 
            26 => ['min' => 0, 'max' => 8], 
            27 => ['min' => 0, 'max' => 10], 
            7  => ['min' => 0, 'max' => 0.5], 
            1 => ['min' => 0, 'max' => 1], 
        ],      
        10 => [
            13 => ['min' => 75, 'max' => 100], 
            11 => ['min' => 0, 'max' => 1.5], 
            16 => ['min' => 0, 'max' => 0.10], 
            1 => ['min' => 0, 'max' => 0.5], 
        ],          
        19 => [
            20 => ['min' => 64, 'max' => 100], 
            13 => ['min' => 14, 'max' => 100], 
            16 => ['min' => 0, 'max' => 2.5], 
            7  => ['min' => 0, 'max' => 0.04],
            1 => ['min' => 0, 'max' => 0.5], 
        ],     
        4 => [
            13 => ['min' => 60, 'max' => 100], 
            16 => ['min' => 30, 'max' => 100], 
            41 => ['min' => 0, 'max' => 3], 
            26 => ['min' => 0, 'max' => 2],
            1 => ['min' => 0, 'max' => 0.5], 
        ],           
        5 => [
            17 => ['min' => 60, 'max' => 100], 
            16 => ['min' => 0, 'max' => 8.5], 
            13 => ['min' => 3.5, 'max' => 100], 
            18 => ['min' => 0, 'max' => 0.04], 
            7  => ['min' => 0, 'max' => 0.04],
            1 => ['min' => 0, 'max' => 1], 
        ],
        15 => [
            28 => ['min' => 85, 'max' => 100], 
            29 => ['min' => 0, 'max' => 5], 
            7  => ['min' => 0, 'max' => 2.5], 
            1 => ['min' => 0, 'max' => 1], 
            30 => ['min' => 0, 'max' => 10]
        ],
        1 => [
            11 => ['min' => 96, 'max' => 100], 
            4 => ['min' => 0, 'max' => 1.5], 
            14  => ['min' => 0, 'max' => 0.3], 
            2 => ['min' => 0, 'max' => 0.5], 
            13 => ['min' => 0, 'max' => 1]
        ],
        9 => [
            21 => ['min' => 63, 'max' => 100], 
            11 => ['min' => 0, 'max' => 2], 
            13  => ['min' => 0, 'max' => 2], 
            16 => ['min' => 0, 'max' => 0.2], 
            7 => ['min' => 0, 'max' => 0.1],
            22  => ['min' => 0, 'max' => 0.2], 
            4 => ['min' => 0, 'max' => 30], 
            1 => ['min' => 0, 'max' => 1]            
        ] ,
        12 => [
            23 => ['min' => 68, 'max' => 100], 
            11 => ['min' => 0, 'max' => 5], 
            13  => ['min' => 0, 'max' => 30], 
            18 => ['min' => 0, 'max' => 0.5],      
        ]                 
    ];
    return isset($criterios[$id_material][$id_elemento]) ? $criterios[$id_material][$id_elemento] : null;
}


// Función para verificar si un valor cumple con el criterio
function cumple_criterio($valor, $criterio) {
    $cumple = true;
    if (isset($criterio['min'])) {
        $cumple = $cumple && ($valor >= $criterio['min']);
    }
    if (isset($criterio['max'])) {
        $cumple = $cumple && ($valor <= $criterio['max']);
    }
    return $cumple;
}

// Verificar si se enviaron los datos esperados
if (isset($_POST['IdMuestra']) && isset($_POST['IdMaterial'])) {
    // Obtener IdMuestra y IdMaterial
    $IdMuestra = $_POST['IdMuestra'];
    $IdMaterial = $_POST['IdMaterial'];
    $IdUsuarioA = $IdUsuario; // Agregar el IdUsuario de la solicitud
    $fechaActualizacion = new DateTime('now', new DateTimeZone('America/Mexico_City'));
    $fechaFormateada = $fechaActualizacion->format('Y-m-d H:i:s');

    // Verificar la existencia de IdMuestra en OperMuestras
    $sqlCheckIdMuestra = "SELECT IdMuestra FROM dbo.[OperMuestras] WHERE IdMuestra = ?";
    $params = array($IdMuestra);
    $stmtCheck = sqlsrv_query($con, $sqlCheckIdMuestra, $params);

    if ($stmtCheck === false) {
        die('Error al verificar la existencia del Cv para la muestra: ' . print_r(sqlsrv_errors(), true));
    }

    // Obtener el resultado de la consulta
    $row = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
    if (!$row) {
        die("Error: El IdMuestra $IdMuestra no existe en la DB.");
    }

    // Lista de elementos del formulario
    $elementos = [
        'H2O', 'Zn', 'Pb', 'Fe', 'Ins', 'CaO', 'S', 'Cd', 'Cl', 'Cu', 'Al', 
        'Mg', 'Si', 'MgO', 'PPC', 'C', 'Cr', 'P', 'B', 'Mn', 'Nb', 'Ta', 
        'Ti', 'V', 'CaF2', 'SiO2', 'CaC03', 'C_fijo', 'Mv', 'Cenizas', 
        'Humedad', 'CF', 'N', 'Al_ppm', 'Ni', 'Sn', 'Mo', 'B_ppm', 
        'Pb_ppm', 'N_ppm', 'Fe2O3', 'NaO2', 'Al2O3', 'SO3', 'MnO', 'ZnO', 'Rendimiento'
    ];

    // Preparar la consulta de inserción
    $sqlInsert = "INSERT INTO [dbo].[OperResultadoAnalisis] (IdMuestra, IdElemento, Valor) VALUES (?, ?, ?)";
    $stmtInsert = sqlsrv_prepare($con, $sqlInsert, array(&$IdMuestra, &$IdElemento, &$Valor));

    if ($stmtInsert === false) {
        die('Error al preparar la consulta de inserción: ' . print_r(sqlsrv_errors(), true));
    }

    // Insertar cada elemento del formulario
    foreach ($elementos as $index => $elemento) {
        if (isset($_POST[$elemento])) {
            $valor = $_POST[$elemento]; // Obtener el valor del elemento

            // Realizar operaciones específicas para algunos elementos si IdMaterial es '20'
            if ($IdMaterial === '20') {
                switch ($elemento) {
                    case 'Zn':
                        $valor = round(floatval($valor) * 0.8, 3);
                        break;
                    case 'Pb':
                        $valor = round(floatval($valor) * 0.93, 3);
                        break;
                    case 'Fe':
                        $valor = round(floatval($valor) * 0.7, 3);
                        break;
                    case 'Cd':
                        $valor = round(floatval($valor) * 0.88, 3);
                        break;
                    case 'Cu':
                        $valor = round(floatval($valor) * 0.8, 3);
                        break;
                    // Puedes agregar más casos según sea necesario
                }
            }

            // Si el valor no está vacío, proceder con la inserción
            if (!empty($valor)) {
                $IdElemento = $index + 1; // El ID del elemento basado en el orden
                $Valor = $valor; // Asignar el valor actualizado del elemento
                if (!sqlsrv_execute($stmtInsert)) {
                    die('Error al ejecutar la consulta de inserción: ' . print_r(sqlsrv_errors(), true));
                }
            }
        }
    }

    // Verificar los criterios y actualizar IdCalificacion en la tabla OperMuestra
    $calificacion = 1; // Asumir que cumple con los criterios inicialmente
    foreach ($elementos as $index => $elemento) {
        if (isset($_POST[$elemento])) {
            $valor = $_POST[$elemento];
            if (!empty($valor)) {
                $IdElemento = $index + 1;
                $criterio = obtener_criterio($IdMaterial, $IdElemento);
                if ($criterio && !cumple_criterio($valor, $criterio)) {
                    $calificacion = 2; // No cumple con el criterio
                    break; // Salir del bucle si no cumple con algún criterio
                }
            }
        }
    }

    // Actualizar IdEstatusAnalisis e IdCalificacion en la tabla OperMuestras
    $sqlUpdate = "UPDATE dbo.[OperMuestras] SET IdEstatusAnalisis = 2, IdCalificacion = ?, IdUsuarioAnal = ?, FechaAnalisis = ? WHERE IdMuestra = ?";
    $paramsUpdate = array($calificacion, $IdUsuarioA, $fechaFormateada, $IdMuestra);
    $stmtUpdate = sqlsrv_prepare($con, $sqlUpdate, $paramsUpdate);

    if ($stmtUpdate === false) {
        die('Error al preparar la consulta de actualización: ' . print_r(sqlsrv_errors(), true));
    }

    if (!sqlsrv_execute($stmtUpdate)) {
        die('Error al ejecutar la consulta de actualización: ' . print_r(sqlsrv_errors(), true));
    }

    // Free resources
    sqlsrv_free_stmt($stmtInsert);
    sqlsrv_free_stmt($stmtUpdate);
    sqlsrv_free_stmt($stmtCheck);
    sqlsrv_close($con);

    // Display confirmation page with results and email option
    ?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Análisis</title>
  <style>
  body {
    font-family: Arial, sans-serif;
    margin: 20px;
  }

  .results {
    margin: 20px 0;
    border-collapse: collapse;
    width: 100%;
  }

  .results th,
  .results td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
  }

  .results th {
    background-color: #f2f2f2;
  }

  .buttons {
    margin-top: 20px;
  }

  button {
    padding: 10px 15px;
    margin-right: 10px;
    cursor: pointer;
  }
  </style>
</head>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Análisis Registrado</title>
  <style>
  body {
    font-family: Arial, sans-serif;
    margin: 20px;
    text-align: center;
  }

  .results {
    margin: 20px auto;
    border-collapse: collapse;
    width: 80%;
    max-width: 600px;
  }

  .results th,
  .results td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
  }

  .results th {
    background-color: #f2f2f2;
  }

  .buttons {
    margin-top: 30px;
  }

  .countdown {
    margin-top: 20px;
    font-size: 14px;
    color: #666;
  }

  #manual-send {
    margin-top: 15px;
    display: none;
  }
  </style>
</head>

<body>
  <h1>Análisis Registrado Exitosamente</h1>
  <p>ID de Muestra: <?php echo htmlspecialchars($IdMuestra); ?></p>
  <p>Calificación: <?php echo $calificacion == 1 ? 'Cumple' : 'No Cumple'; ?></p>

  <h2>Resultados del Análisis:</h2>

  <div class="buttons">
    <form id="autoForm" action="send-analysis-email.php" method="post">
      <input type="hidden" name="IdMuestra" value="<?php echo htmlspecialchars($IdMuestra); ?>">
      <div class="countdown">Enviando resultados automáticamente en <span id="count">1</span> segundos...</div>
      <div id="manual-send">
        <button type="submit">Enviar resultados ahora</button>
      </div>
    </form>
  </div>

  <script>
  // Contador regresivo
  let seconds = 1;
  const countElement = document.getElementById('count');
  const manualSend = document.getElementById('manual-send');
  const form = document.getElementById('autoForm');

  const countdown = setInterval(() => {
    seconds--;
    countElement.textContent = seconds;

    if (seconds <= 0) {
      clearInterval(countdown);
      form.submit();
    }
  }, 1000);

  // Mostrar botón manual si el usuario quiere enviar antes
  setTimeout(() => {
    manualSend.style.display = 'block';
  }, 500);
  </script>
</body>

</html>
<?php
} else {
    echo "Error: No se recibieron los parámetros esperados (IdMuestra e IdMaterial).";
}
?>