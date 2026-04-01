<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <link href="../assets/images/matraz.png" rel="icon">
  <link href="../assets/images/matraz.png" rel="apple-touch-icon">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
  <link href="../assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/libs/css/style.css">
  <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
  <link rel="stylesheet" href="../assets/vendor/charts/chartist-bundle/chartist.css">
  <link rel="stylesheet" href="../assets/vendor/charts/morris-bundle/morris.css">
  <link rel="stylesheet" href="../assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../assets/vendor/charts/c3charts/c3.css">
  <link rel="stylesheet" href="../assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/dataTables.bootstrap4.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/buttons.bootstrap4.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/select.bootstrap4.css">
  <link rel="stylesheet" type="text/css" href="../assets/vendor/datatables/css/fixedHeader.bootstrap4.css">

  <!-- FontAwesome Kit -->
  <script src="https://kit.fontawesome.com/9d1bcc908a.js" crossorigin="anonymous"></script>

  <title>ADM Calidad Central | Verificaciones</title>
</head>

<body>
  <div class="dashboard-main-wrapper">
    <div class="dashboard-header">
      <?php include '../include/navbar.php'; ?>
    </div>
    <div class="nav-left-sidebar sidebar-dark">
      <div class="menu-list">
        <?php include '../include/sidebar.php'; ?>
      </div>
    </div>

    <div class="dashboard-wrapper">
      <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content">
          <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
              <div class="page-header">
                <h2 class="pageheader-title">ADM Calidad Central | Verificaciones</h2>
                <p class="pageheader-text">Panel de control Administrativo de calidad central.</p>
                <div class="page-breadcrumb">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">ControlPanel</a></li>
                      <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Inicio</a></li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>
          <?php if ($Metrologia == '1'): ?>

          <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
              <div class="card">
                <div class="card-header pills-regular">
                  <ul class="nav nav-pills card-header-pills" id="myTab2" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active" id="card-pills-1" data-toggle="tab" href="#card-pill-1" role="tab"
                        aria-controls="card-1" aria-selected="true">Equipos Activos</a>
                    </li>

                    <li class="nav-item">
                      <a class="nav-link" id="card-pills-2" data-toggle="tab" href="#card-pill-2" role="tab"
                        aria-controls="card-2" aria-selected="false">Bajas Logicas</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="card-pills-3" data-toggle="tab" href="#card-pill-3" role="tab"
                        aria-controls="card-3" aria-selected="false">Registrar Equipos</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="card-pills-6" data-toggle="tab" href="#card-pill-6" role="tab"
                        aria-controls="card-6" aria-selected="false">Citas</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="card-pills-4" data-toggle="tab" href="#card-pill-4" role="tab"
                        aria-controls="card-4" aria-selected="false">Dashboard</a>
                    </li>
                  </ul>
                </div>
                <div class="card-body">
                  <div class="tab-content" id="myTabContent2">
                    <div class="tab-pane fade show active" id="card-pill-1" style="min-height: 600px;" role="tabpanel"
                      aria-labelledby="card-tab-1">
                      <?php include '../php/mto-table-calibraciones.php'; ?>
                    </div>
                    <div class="tab-pane fade" id="card-pill-6" role="tabpanel" aria-labelledby="card-tab-6">
                      <?php include '../php/mto-calibraciones-cita-form.php'; ?>
                      <?php include '../php/mto-calibracion-agenda.php'; ?>
                    </div>
                    <div class="tab-pane fade" id="card-pill-2" role="tabpanel" aria-labelledby="card-tab-2">
                      <?php include '../php/mto-table-calibraciones-bl.php'; ?>
                    </div>
                    <div class="tab-pane fade" id="card-pill-3" role="tabpanel" aria-labelledby="card-tab-3">
                      <?php include '../php/mto-form-calibraciones.php'; ?>

                    </div>
                    <div class="tab-pane fade" id="card-pill-4" role="tabpanel" aria-labelledby="card-tab-4">
                      <?php include '../php/mto-dash-calb.php'; ?>

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
              Copyright © <?php print($DatetoPage); ?> DEACERO Acería Celaya. | Designed by TI
              Operaciones Acería Celaya.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Optional JavaScript -->
  <!-- jQuery 3.3.1 -->
  <script src="../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
  <!-- Bootstrap Bundle JS -->
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
  <!-- Slimscroll JS -->
  <script src="../assets/vendor/slimscroll/jquery.slimscroll.js"></script>
  <!-- Main JS -->
  <script src="../assets/libs/js/main-js.js"></script>
  <!-- Chartist JS -->
  <script src="../assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
  <!-- Sparkline JS -->
  <script src="../assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
  <!-- Morris JS -->
  <script src="../assets/vendor/charts/morris-bundle/raphael.min.js"></script>
  <script src="../assets/vendor/charts/morris-bundle/morris.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <!-- C3 Charts JS -->
  <script src="../assets/vendor/charts/c3charts/c3.min.js"></script>
  <script src="../assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
  <script src="../assets/vendor/charts/c3charts/C3chartjs.js"></script>
  <script src="../include/form-muestra.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  <script src="../assets/vendor/datatables/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
  <script src="../assets/vendor/datatables/js/buttons.bootstrap4.min.js"></script>
  <script src="../assets/vendor/datatables/js/data-table.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
  <script src="https://cdn.datatables.net/rowgroup/1.0.4/js/dataTables.rowGroup.min.js"></script>
  <script src="https://cdn.datatables.net/select/1.2.7/js/dataTables.select.min.js"></script>
  <script src="https://cdn.datatables.net/fixedHeader/3.1.5/js/dataTables.fixedHeader.min.js"></script>
</body>

</html>