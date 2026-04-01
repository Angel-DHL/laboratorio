<?php include '../include/log-data.php'; ?>
<nav class="navbar navbar-expand-lg bg-white fixed-top">
  <img src="../assets/images/matraz.gif" height="40" style="margin-left:1%; margin-right: -1%;">
  <a class="navbar-brand" href="../pages">ADM Calidad Central | CELAYA</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse " id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto navbar-right-top">
      <?php include '../include/notification.php'; ?>
      <li class="nav-item dropdown nav-user">
        <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown"
          aria-haspopup="true" aria-expanded="false"><img src="../assets/images/perfil.gif" alt=""
            class="user-avatar-md rounded-circle"></a>
        <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
          <div class="nav-user-info">
            <h5 class="mb-0 text-white nav-user-name"><?php print ($Ubicacion); ?> /
              <?php print ($username); ?>
            </h5>
            <span class="status"></span><span class="ml-2">
              <p>Tiempo restante:&ensp;<span id="timer"></span>min</p>
            </span>
          </div>
          <a class="dropdown-item" href="../secure/logout.php"><i class="fas fa-power-off mr-2"></i>Cerrar
            sesión</a>
        </div>
      </li>
    </ul>
  </div>
</nav>