<?php include '../include/log-data.php'; ?>

<?php if ($Analisis == '1'): ?>
    <?php
    // Consulta previa para verificar si hay registros con IdEstatusAnalisis = '1'
    $query_check = "SELECT COUNT(*) AS count FROM [dbo].[OperMuestras] WHERE IdEstatusAnalisis = '1'";
    $result_check = sqlsrv_query($con, $query_check);
    $row_check = sqlsrv_fetch_array($result_check);
    $has_notifications = $row_check['count'] > 0;
    ?>

    <li class="nav-item dropdown notification">
        <a class="nav-link nav-icons" href="#" id="navbarDropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false"><i class="fas fa-fw fa-bell"></i> 
            <?php if ($has_notifications): ?>
                <span class="indicator"></span>
            <?php endif; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-right notification-dropdown">
            <li>
                <div class="notification-title"><i class="fa-solid fa-bell"></i> Notificaciones</div>
                <div class="notification-list">
                    <div class="list-group">
                        <?php
                        // Consulta para obtener los documentos del usuario
                        $query_notifications = "SELECT OM.IdMuestra, CM.Material, CM.IdMaterial, CUO.username, CEA.EstatusAnalisis, CUB.Ubicacion,OM.FechaRegistro 
FROM [dbo].[OperMuestras] OM 
LEFT JOIN [dbo].[CatUsuarios] CUO ON OM.IdUsuarioOper = CUO.IdUsuario
LEFT JOIN [dbo].[CatUbicaciones] CUB ON CUO.IdUbicacion = CUB.IdUbicacion
LEFT JOIN [dbo].[CatEstatusAnalisis] CEA ON OM.IdEstatusAnalisis = CEA.IdEstatusAnalisis
LEFT JOIN [dbo].[CatMateriales] CM ON OM.IdMaterial = CM.IdMaterial
WHERE CEA.IdEstatusAnalisis = '1' ORDER BY OM.FechaRegistro DESC";
                        $result_notifications = sqlsrv_query($con, $query_notifications);
                        while ($row_noti = sqlsrv_fetch_array($result_notifications)) {
                            ?>
                            <a href="../pages/lab-muestra.php?C0pH3Mu/DIi3V2/2dXvb/pg=<?php echo $row_noti['IdMuestra']; ?>&Dir0CvU3r=<?php echo $row_noti['IdMaterial']; ?>"
                                class="list-group-item list-group-item-action active">
                                <div class="notification-info">
                                    <div class="notification-list-user-img"><img src="../assets/images/muestra-upl.png" alt=""
                                            class="user-avatar-md rounded-circle"></div>
                                    <div class="notification-list-user-block"><span class="notification-list-user-name">
                                            <?php

                                            // Última fecha de actualización
                                            echo $row_noti['username'];

                                            ?>
                                        </span>Cargo Muestra de <span class="notification-list-user-name"
                                            style="color:red;"><?php echo $row_noti['Material']; ?></span>
                                        <div class="notification-date"><?php echo $row_noti['FechaRegistro']->format('d/m/Y H:i a'); ?></div>
                                    </div>
                                </div>
                            </a>
                        <?php }
                        sqlsrv_close($con); ?>
                    </div>
                </div>
            </li>
        </ul>
    </li>
<?php endif; ?>