<?php
include '../include/sqlsrv-debug.php';

// Verificar conexión a la base de datos
if (!$con) {
    die("<div class='alert alert-danger'>Error de conexión a la base de datos: " . print_r(sqlsrv_errors(), true) . "</div>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ubicacion = $_POST['ubicacion'] ?? '';
    $cuadrilla = $_POST['cuadrilla'] ?? '';
    $turno     = $_POST['turno'] ?? '';
    $numImg    = (int)($_POST['numImg'] ?? 0);
    $uploadDir = '../../uploads/';

    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            die("<script>alert('No se pudo crear el directorio de carga');</script>");
        }
    }

    $filePath      = '';
    $uploadSuccess = false;

    if (!empty($_FILES['archivo']['tmp_name']) && $_FILES['archivo']['error'] === 0) {
        $allowedTypes = [
            'image/jpeg', 'image/png', 'image/gif',
            'video/mp4', 'video/webm', 'video/ogg'
        ];

        $fileType = mime_content_type($_FILES['archivo']['tmp_name']);

        if (!in_array($fileType, $allowedTypes)) {
            echo "<script>alert('Solo se permiten imágenes (JPEG, PNG, GIF) o videos (MP4, WebM, OGG)');</script>";
        } else {
            $nombreArchivo = uniqid() . '_' . basename($_FILES['archivo']['name']);
            $rutaDestino   = $uploadDir . $nombreArchivo;

            if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaDestino)) {
                $filePath      = $rutaDestino;
                $uploadSuccess = true;
            } else {
                echo "<script>alert('Error al mover el archivo al destino');</script>";
            }
        }
    }

    if ($uploadSuccess && $ubicacion && $cuadrilla && $turno && $numImg) {
        $sql = "INSERT INTO EODTablero (Cuadrilla, Turno, NumImg, Imagen, UbicacionF) VALUES (?, ?, ?, ?, ?)";
        $params = [$cuadrilla, $turno, $numImg, $filePath, $ubicacion];
        $stmt = sqlsrv_query($con, $sql, $params);

        if ($stmt) {
            echo "<script>alert('Archivo cargado correctamente'); window.location.href='../pages/eod-administrator.php';</script>";
            exit;
        } else {
            $errors = sqlsrv_errors();
            error_log("Error SQL: " . print_r($errors, true));
            echo "<script>alert('Error al insertar en la base de datos: " . addslashes($errors[0]['message']) . "');</script>";
        }
    } else {
        echo "<script>alert('Faltan datos requeridos o hubo un error en la carga');</script>";
    }
}

// Obtener ubicaciones
$ubicaciones = [];
$resUb = sqlsrv_query($con, "SELECT IdUbicacion, Ubicacion FROM EODUbicaciones ORDER BY Ubicacion");
if ($resUb === false) {
    die("<div class='alert alert-danger'>Error al obtener ubicaciones: " . print_r(sqlsrv_errors(), true) . "</div>");
}
while ($row = sqlsrv_fetch_array($resUb, SQLSRV_FETCH_ASSOC)) {
    $ubicaciones[] = $row;
}

// Obtener turnos
$turnos = [];
$resTurno = sqlsrv_query($con, "SELECT IdTurno, Turno FROM EODTurnos ORDER BY Turno");
if ($resTurno === false) {
    die("<div class='alert alert-danger'>Error al obtener turnos: " . print_r(sqlsrv_errors(), true) . "</div>");
}
while ($row = sqlsrv_fetch_array($resTurno, SQLSRV_FETCH_ASSOC)) {
    $turnos[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Contenido - Tablero EOD</title>
</head>

<body>
  <div class="row">
    <div class="col-12">
      <div class="card shadow">
        <h5 class="card-header bg-primary text-white">
          <i class="fas fa-upload"></i> Registro de Imagen/Video para Tablero EOD
        </h5>
        <div class="card-body">
          <form id="eodForm" method="POST" enctype="multipart/form-data">
            <div class="form-row">
              <!-- Ubicación -->
              <div class="form-group col-md-6">
                <label>Ubicación</label>
                <select class="form-control" name="ubicacion" id="ubicacion" required>
                  <option value="">-- Selecciona --</option>
                  <?php foreach ($ubicaciones as $u): ?>
                  <option value="<?= $u['IdUbicacion'] ?>"><?= htmlspecialchars($u['Ubicacion']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Cuadrilla -->
              <div class="form-group col-md-6">
                <label>Cuadrilla</label>
                <select class="form-control" name="cuadrilla" id="cuadrilla" required>
                  <option value="">-- Selecciona ubicación primero --</option>
                </select>
              </div>

              <!-- Turno -->
              <div class="form-group col-md-6">
                <label>Turno</label>
                <select class="form-control" name="turno" id="turno" required>
                  <option value="">-- Selecciona --</option>
                  <?php foreach ($turnos as $t): ?>
                  <option value="<?= htmlspecialchars($t['IdTurno']) ?>"><?= htmlspecialchars($t['Turno']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- NumImg -->
              <div class="form-group col-md-6">
                <label>Número de Posición (1 a 9)</label>
                <select class="form-control" name="numImg" required>
                  <?php for ($i = 1; $i <= 9; $i++): ?>
                  <option value="<?= $i ?>"><?= $i ?></option>
                  <?php endfor; ?>
                </select>
              </div>

              <!-- Archivo -->
              <div class="form-group col-md-12">
                <label>Seleccionar Imagen o Video</label>
                <div class="custom-file">
                  <input type="file" class="custom-file-input" name="archivo" id="archivo" accept="image/*,video/*"
                    required>
                  <label class="custom-file-label" for="archivo">Elegir archivo...</label>
                </div>
              </div>
            </div>

            <div class="form-group text-right">
              <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Guardar
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>

  <script>
  $(document).ready(function() {
    // Mostrar el nombre del archivo
    $(".custom-file-input").on("change", function() {
      var fileName = $(this).val().split("\\").pop();
      $(this).next(".custom-file-label").addClass("selected").html(fileName);
    });

    // Cargar cuadrillas al cambiar ubicación
    $('#ubicacion').change(function() {
      const idUbicacion = $(this).val();
      const $cuadrillaSelect = $('#cuadrilla');

      if (idUbicacion) {
        $cuadrillaSelect.prop('disabled', true).html('<option>Cargando cuadrillas...</option>');

        $.post('../php/eod-get-cuadrillas.php', {
          idUbicacion
        }, function(data) {
          if (data && data.length > 0) {
            let options = '<option value="">-- Seleccione Cuadrilla --</option>';
            data.forEach(cuadrilla => {
              options += `<option value="${cuadrilla.IdCuadrilla}">${cuadrilla.Cuadrilla}</option>`;
            });
            $cuadrillaSelect.html(options).prop('disabled', false);
          } else {
            $cuadrillaSelect.html('<option>No hay cuadrillas para esta ubicación</option>');
          }
        }, 'json').fail(function() {
          $cuadrillaSelect.html('<option>Error al cargar cuadrillas</option>');
        });
      } else {
        $cuadrillaSelect.html('<option>-- Primero seleccione una Ubicación --</option>').prop('disabled', true);
      }
    });

    // Validación de archivo
    $('#eodForm').on('submit', function() {
      const fileInput = $('#archivo')[0];
      if (fileInput.files.length > 0) {
        const fileSize = fileInput.files[0].size / 1024 / 1024;
        if (fileSize > 50) { // límite aumentado a 50MB por los videos
          alert('El tamaño del archivo no debe exceder 50MB');
          return false;
        }
      }
      return true;
    });
  });
  </script>
</body>

</html>