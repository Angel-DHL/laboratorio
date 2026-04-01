<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-mound"></i> Materiales</h5>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped table-bordered first">
    <thead>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Estatus</th>
            <th>Fecha de Registro</th>
            <th>Cambiar Estatus</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include '../include/sqlsrv.php';

        $sql = "SELECT MT.IdMaterial as DIi3V2 ,MT.Material,CE.Estatus, MT.FechaRegistro 
        FROM CatMateriales MT INNER JOIN CatEstatus CE on MT.IdEstatus = CE.IdEstatus
        ORDER BY MT.Material ASC";
        
        $result = sqlsrv_query($con, $sql);
        while ($row = sqlsrv_fetch_array($result)) {
            ?>
            <tr>
                <td><?php echo $row['DIi3V2'] ?></td>
                <td><?php echo $row['Material'] ?></td>
                <td><?php echo $row['Estatus'] ?></td>
                <td><?php echo $row['FechaRegistro']->format('d-m-y'); ?></td>
                <td>
                    <a href="../php/mt-upd-estatus.php?C0pH3Mu/DIi3V2/2dXvb/DIi3V2pg=<?php echo $row['DIi3V2']; ?>">
                        <button type="button" class="btn btn-outline-info">Cambiar Estatus</button>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

        </div>
    </div>
</div>