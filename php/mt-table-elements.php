<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-vial-virus"></i> Elementos</h5>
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

        $sql = "SELECT CS.IdElemento AS DIi3V2, CS.Nombre, CE.Estatus, CS.FechaRegistro 
        FROM CatElementos CS INNER JOIN CatEstatus CE ON CS.IdEstatus = CE.IdEstatus
         order by CS.Nombre ASC";
        
        $result = sqlsrv_query($con, $sql);
        while ($row = sqlsrv_fetch_array($result)) {
            ?>
            <tr>
                <td><?php echo $row['DIi3V2'] ?></td>
                <td><?php echo $row['Nombre'] ?></td>
                <td><?php echo $row['Estatus'] ?></td>
                <td><?php echo $row['FechaRegistro']->format('d-m-y'); ?></td>
                <td>
                    <a href="../php/mt-upd-estatus-elements.php?C0pH3Mu/DIi3V2/2dXvb/DIi3V2pg=<?php echo $row['DIi3V2']; ?>">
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