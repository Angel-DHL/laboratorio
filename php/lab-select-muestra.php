<div class="card">
  <h5 class="card-header"><i class="fa-solid fa-hourglass-half"></i> Muestras en lista de espera</h5>
  <div class="card-body">
    <div class="table-responsive">
      <table id="example" class="table table-striped table-bordered second">
        <thead>
          <tr>
            <th>#</th>
            <th>Material</th>
            <th>Operador</th>
            <th>Ubicación</th>
            <th>Placa Tractor</th>
            <th>Placa Tolva</th>
            <th>Planta</th>
            <th>Proveedor</th>
            <th>Remisión</th>
            <th>Tonelaje</th>
            <th>Solicitante</th>
            <th>Área</th>
            <th>Identificación</th>
            <th>Analisis</th>
            <th>Fecha</th>
            <th>Proceso</th>
          </tr>
        </thead>
        <tbody>
          <?php
          include '../include/sqlsrv.php';
          include '../include/log-data.php';

          $sql = "SELECT 
    ISNULL(OPM.IdMuestra, 'N/A') AS IdMuestra,ISNULL(OPM.IdMaterial, 'N/A') AS IdMaterial, ISNULL(CTM.Material, 'N/A') AS Material, ISNULL(CEA.EstatusAnalisis, 'N/A') AS EstatusAnalisis,
    ISNULL(CTU.username, 'N/A') AS username, ISNULL(CTUB.Ubicacion, 'N/A') AS Ubicacion, ISNULL(OPM.PlacaTractor, 'N/A') AS PlacaTractor, ISNULL(CEA.IdEstatusAnalisis, 'N/A') AS IdEstatusAnalisis,
    ISNULL(OPM.PlacaTolva, 'N/A') AS PlacaTolva,ISNULL(OPM.PlantaHumos, 'N/A') AS PlantaHumos, ISNULL(OPM.Proveedor, 'N/A') AS Proveedor,
    ISNULL(OPM.Remision, 'N/A') AS Remision, ISNULL(OPM.Tonelaje, 'N/A') AS Tonelaje, ISNULL(OPM.Solicitante, 'N/A') AS Solicitante,
    ISNULL(OPM.Area, 'N/A') AS Area, ISNULL(OPM.Identificacion, 'N/A') AS Identificacion, ISNULL(OPM.Analisis, 'N/A') AS Analisis,
    OPM.FechaRegistro FROM 
    OperMuestras OPM WITH (NOLOCK) INNER JOIN CatEstatusAnalisis CEA WITH (NOLOCK) ON OPM.IdEstatusAnalisis = CEA.IdEstatusAnalisis
    INNER JOIN CatMateriales CTM WITH (NOLOCK) ON OPM.IdMaterial = CTM.IdMaterial INNER JOIN CatUsuarios CTU WITH (NOLOCK) ON OPM.IdUsuarioOper = CTU.IdUsuario
    INNER JOIN CatUbicaciones CTUB WITH (NOLOCK) ON CTU.IdUbicacion = CTUB.IdUbicacion WHERE CEA.IdEstatusAnalisis = '1' ORDER BY OPM.FechaRegistro ASC";

          $result = sqlsrv_query($con, $sql);
          while ($row = sqlsrv_fetch_array($result)) {
            ?>
          <tr>
            <td><?php echo $row['IdMuestra'] ?></td>
            <td><?php echo $row['Material'] ?></td>
            <td><?php echo $row['username'] ?></td>
            <td><?php echo $row['Ubicacion'] ?></td>
            <td><?php echo $row['PlacaTractor'] ?></td>
            <td><?php echo $row['PlacaTolva'] ?></td>
            <td><?php echo $row['PlantaHumos'] ?></td>
            <td><?php echo $row['Proveedor'] ?></td>
            <td><?php echo $row['Remision'] ?></td>
            <td><?php echo $row['Tonelaje'] ?></td>
            <td><?php echo $row['Solicitante'] ?></td>
            <td><?php echo $row['Area'] ?></td>
            <td><?php echo $row['Identificacion'] ?></td>
            <td><?php echo $row['Analisis'] ?></td>
            <td><?php echo $row['FechaRegistro']->format('Y/m/d H:i a'); ?></td>
            <td>
              <button type="button" class="btn btn-outline-danger btn-rechazar-muestra" data-id-muestra="<?php echo htmlspecialchars($row['IdMuestra']); ?>" data-material="<?php echo htmlspecialchars($row['Material']); ?>" title="Rechazar muestra">
                <i class="fa-solid fa-x"></i>
              </button>
              <a href="../pages/lab-muestra.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?php echo $row['IdMuestra']; ?>&Dir0CvU3r=<?php echo $row['IdMaterial']; ?>">
                <button type="button" class="btn btn-outline-info" title="Procesar muestra"><i class="fa-solid fa-flask-vial"></i></button>
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>

    </div>
  </div>
</div>
