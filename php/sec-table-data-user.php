<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-user"></i> Información del Usuario</h5>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped table-bordered ">
    <thead>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Contraseña</th>
            <th>Tipo de Usuario</th>
            <th>Fecha de Alta</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include '../include/sqlsrv.php';

        $sql = "SELECT 
            CU.IdUsuario,
            CU.username,
            CU.email,
            CU.Password,
            CU.FechaRegistro,
            CU.Pista,
            CTU.TipoUsuario, 
            CU.IdTipoUsuario,
            CASE 
                WHEN CU.IdTipoUsuario IN ('1', '2') THEN CU.Pista
                WHEN CU.IdTipoUsuario = '5' THEN '************'
                ELSE '************' 
            END AS Pista
        FROM 
            dbo.CatUsuarios CU 
        INNER JOIN 
            dbo.CatTipoUsuarios CTU 
            ON CU.IdTipoUsuario = CTU.IdTipoUsuario 
            Where Password = '$Id' AND CU.IdUsuario = '$Cl'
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

            </tr>
        <?php } ?>
    </tbody>
</table>

        </div>
    </div>
</div>