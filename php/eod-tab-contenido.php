<?php
include '../include/sqlsrv.php';

if (!$con) {
    die("Error de conexión: " . print_r(sqlsrv_errors(), true));
}

// Eliminar registro si se recibe POST con idEliminar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idEliminar'])) {
    $idEliminar = (int)$_POST['idEliminar'];

    $sqlDelete = "DELETE FROM EODTablero WHERE IdContenido = ?";
    $stmtDelete = sqlsrv_query($con, $sqlDelete, [$idEliminar]);

    if ($stmtDelete === false) {
        $errors = sqlsrv_errors();
        echo "<script>alert('Listo: " . addslashes($errors[0]['message']) . "'); window.location.href = window.location.href;</script>";
        exit;
    } else {
        echo "<script>alert('Registro eliminado correctamente'); window.location.href = window.location.href;</script>";
        exit;
    }
}

// Consulta de datos
$sql = "SELECT IdContenido, CD.Cuadrilla, TN.Turno, NumImg, Imagen, UB.Ubicacion, TAB.FechaRegistro 
        FROM EODTablero TAB
        INNER JOIN EODCuadrillas CD ON TAB.Cuadrilla = CD.IdCuadrilla
        INNER JOIN EODTurnos TN ON TAB.Turno = TN.IdTurno
        INNER JOIN EODUbicaciones UB ON TAB.UbicacionF = UB.IdUbicacion
        ORDER BY TAB.FechaRegistro DESC";

$result = sqlsrv_query($con, $sql);

if ($result === false) {
    die("Error en la consulta: " . print_r(sqlsrv_errors(), true));
}
?>

<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-images"></i> Contenido del Tablero EOD</h5>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Cuadrilla</th>
            <th>Turno</th>
            <th>Número Imagen</th>
            <th>Imagen / Video</th>
            <th>Ubicación</th>
            <th>Fecha de Registro</th>
            <th>Eliminar</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) : 
            $src = $row['Imagen'];
            $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
          ?>
          <tr>
            <td><?= htmlspecialchars($row['IdContenido']) ?></td>
            <td><?= htmlspecialchars($row['Cuadrilla']) ?></td>
            <td><?= htmlspecialchars($row['Turno']) ?></td>
            <td><?= htmlspecialchars($row['NumImg']) ?></td>
            <td>
              <?php if (in_array($ext, ['mp4', 'webm', 'ogg'])) : ?>
              <video width="120" height="70" controls muted preload="metadata" style="border-radius:5px;">
                <source src="<?= htmlspecialchars($src) ?>" type="video/<?= $ext ?>">
                Tu navegador no soporta video.
              </video>
              <?php elseif (!empty($src)) : ?>
              <img src="<?= htmlspecialchars($src) ?>" alt="Imagen <?= htmlspecialchars($row['NumImg']) ?>"
                style="max-width:120px; max-height:70px; border-radius:5px;">
              <?php else : ?>
              <span class="text-muted fst-italic">Sin contenido</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['Ubicacion']) ?></td>
            <td>
              <?= ($row['FechaRegistro'] instanceof DateTime) ? $row['FechaRegistro']->format('d-m-Y H:i:s') : htmlspecialchars($row['FechaRegistro']) ?>
            </td>
            <td>
              <form method="POST" onsubmit="return confirm('¿Estás seguro que deseas eliminar este registro?');"
                style="margin:0;">
                <input type="hidden" name="idEliminar" value="<?= htmlspecialchars($row['IdContenido']) ?>">
                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                  <i class="fa fa-trash"></i> Eliminar
                </button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>