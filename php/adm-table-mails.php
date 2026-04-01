<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-users"></i> Usuarios</h5>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped table-bordered first">
    <thead>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Contraseña</th>
            <th>Tipo de Usuario</th>
            <th>Fecha de Alta</th>
            <th>Actualizar Permisos</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include '../include/sqlsrv.php';

        $sql = "SELECT 
            CU.IdUsuario,
            CU.username,
            CU.email,
            CU.Password as DIi3V2,
            CU.FechaRegistro,
            CU.Pista,
            CTU.TipoUsuario, 
            CU.IdTipoUsuario
        FROM 
            dbo.CatUsuarios CU 
        INNER JOIN 
            dbo.CatTipoUsuarios CTU 
            ON CU.IdTipoUsuario = CTU.IdTipoUsuario 
		WHERE ctu.IdTipoUsuario !='5'
        ORDER BY 
            CU.username ASC";
        
        $result = sqlsrv_query($con, $sql);
        while ($row = sqlsrv_fetch_array($result)) {
            ?>
            <tr>
                <td><?php echo $row['IdUsuario'] ?></td>
                <td><?php echo $row['username'] ?></td>
                <td><?php echo $row['email'] ?></td>
                <td><?php echo $row['Pista'] ?></td>
                <td><?php echo $row['TipoUsuario'] ?></td>
                <td><?php echo $row['FechaRegistro']->format('d-m-y'); ?></td>
                <td>
                        <a href="../pages/sec-access-users.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?php echo $row['DIi3V2']; ?>&Dir0CvU3r=<?php echo $row['IdUsuario']; ?>">
                            <button type="button" class="btn btn-outline-info">Permisos</button>
                        </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

        </div>
    </div>
</div>