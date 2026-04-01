<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Cumplimiento</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
    <style>

        .date-filter-container {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .date-filter-container label {
            font-weight: bold;
            margin-right: 5px;
        }
        #example {
            width: 100% !important;
            margin-top: 20px;
        }
        #example th {
            background-color: #34495e;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 10px;
        }
        #example td {
            padding: 8px;
            border: 1px solid #ddd;
            vertical-align: middle;
        }
        #example tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        #example tr:hover {
            background-color: #e9ecef;
        }
        .progress-container {
            width: 100%;
            background-color: #f0f0f0;
            border-radius: 4px;
            height: 20px;
            position: relative;
            overflow: hidden;
        }
        .progress-bar {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        .progress-text {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            text-align: center;
            line-height: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .btn-filter {
            background-color: #28B463;
            color: white;
            cursor: pointer;
            padding: 5px 15px;
            border: none;
            border-radius: 4px;
        }
        .btn-filter:hover {
            background-color: #239B56;
        }
        .dt-buttons {
            margin-bottom: 15px;
        }
        .dt-buttons .dt-button {
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 15px;
            margin-right: 5px;
            cursor: pointer;
        }
        .dt-buttons .dt-button:hover {
            background-color: #2980b9;
        }
        .dataTables_wrapper .dataTables_info {
            padding-top: 15px !important;
        }
    </style>
</head>
<body>

<div class="card">
    <h5 class="card-header"><i class="fas fa-vial-circle-check"></i> Reporte semana actual</h5>    
    <div class="card-body">
        <h2>Resumen Semanal de Muestras</h2>

        <div class="date-filter-container">
            <form method="GET" id="filterForm" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <div>
                    <label for="semana">Semana:</label>
                    <input type="number" id="semana" name="semana" min="1" max="53" 
                           value="<?= htmlspecialchars($_GET['semana'] ?? '') ?>" style="width: 60px;">
                </div>
                <div>
                    <label for="anio">Año:</label>
                    <input type="number" id="anio" name="anio" min="2020" max="2100" 
                           value="<?= htmlspecialchars($_GET['anio'] ?? '') ?>" style="width: 80px;">
                </div>
                <button type="submit" class="btn-filter">
                    Filtrar
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table id="example" class="display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Proveedores</th>
                        <th>Muestras Requeridas</th>
                        <th>Análisis Realizados</th>
                        <th>Total Cumplen</th>
                        <th>% Cumplimiento</th>
                        <th>Visualización</th>
                        <th>Lunes</th>
                        <th>Martes</th>
                        <th>Miércoles</th>
                        <th>Jueves</th>
                        <th>Viernes</th>
                        <th>Sábado</th>
                        <th>Domingo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include '../include/sqlsrv.php'; // conexión SQL Server

                    // Inicializar variables y parámetros
                    $where = "";
                    $params = [];

                    // Filtro por fechas
                    if (!empty($_GET['fecha_inicio']) && !empty($_GET['fecha_fin'])) {
                        $where = "OM.FechaAnalisis BETWEEN ? AND ?";
                        $params[] = $_GET['fecha_inicio'];
                        $params[] = $_GET['fecha_fin'];
                    }
                    // Filtro por semana y año
                    elseif (!empty($_GET['semana']) && !empty($_GET['anio'])) {
                        $anio = intval($_GET['anio']);
                        $semana = str_pad(intval($_GET['semana']), 2, "0", STR_PAD_LEFT);
                        $inicioSemana = date("Y-m-d", strtotime($anio . "W" . $semana));
                        $finSemana = date("Y-m-d", strtotime($inicioSemana . " +6 days"));
                        $where = "OM.FechaAnalisis BETWEEN ? AND ?";
                        $params[] = $inicioSemana;
                        $params[] = $finSemana;
                    }
                    // Por defecto: semana actual
                    else {
                        $where = "OM.FechaAnalisis BETWEEN DATEADD(WEEK, DATEDIFF(WEEK, 0, GETDATE()), 0) 
                                AND DATEADD(DAY, 6, DATEADD(WEEK, DATEDIFF(WEEK, 0, GETDATE()), 0))";
                    }

                    $sql = "SELECT 
                        Material,
                        CASE 
                            WHEN cp.Proveedor IN ('23 HF-1', '24 HF-1') THEN '23 HF-1, 24 HF-1'
                            WHEN cp.Proveedor IN ('12 HF-2', '14 HF-2') THEN '12 HF-2, 14 HF-2'
                            WHEN cp.Proveedor IN ('4 Vaciada-1', '13 HA-1', '15 HA-1') THEN '4 Vaciada-1, 13 HA-1, 15 HA-1'
                            WHEN cp.Proveedor IN ('6 Vaciada-2', '7 HA-2') THEN '6 Vaciada-2, 7 HA-2'
                            ELSE cp.Proveedor
                        END AS GrupoProveedor,
                        CASE 
                            WHEN cp.Proveedor IN ('23 HF-1', '24 HF-1') THEN 1
                            WHEN cp.Proveedor IN ('12 HF-2', '14 HF-2') THEN 1
                            WHEN cp.Proveedor IN ('4 Vaciada-1', '13 HA-1', '15 HA-1') THEN 14
                            WHEN cp.Proveedor IN ('6 Vaciada-2', '7 HA-2') THEN 14
                            ELSE 1
                        END AS Muestras_Requeridas,
                        COUNT(DISTINCT OM.IdMuestra) AS TotalMuestras,
                        
                        COUNT(DISTINCT CASE WHEN OM.IdCalificacion = 1 THEN OM.IdMuestra END) AS TotalMuestrasCumplen,
                        
                        CAST(
                            100.0 * COUNT(DISTINCT CASE WHEN OM.IdCalificacion = 1 THEN OM.IdMuestra END) 
                            / NULLIF(COUNT(DISTINCT OM.IdMuestra), 0)
                            AS DECIMAL(5,2)
                        ) AS PorcentajeCumplimiento,

                        COUNT(DISTINCT CASE WHEN DATENAME(WEEKDAY, OM.FechaAnalisis) = 'Monday' THEN OM.IdMuestra END) AS Lunes,
                        COUNT(DISTINCT CASE WHEN DATENAME(WEEKDAY, OM.FechaAnalisis) = 'Tuesday' THEN OM.IdMuestra END) AS Martes,
                        COUNT(DISTINCT CASE WHEN DATENAME(WEEKDAY, OM.FechaAnalisis) = 'Wednesday' THEN OM.IdMuestra END) AS Miercoles,
                        COUNT(DISTINCT CASE WHEN DATENAME(WEEKDAY, OM.FechaAnalisis) = 'Thursday' THEN OM.IdMuestra END) AS Jueves,
                        COUNT(DISTINCT CASE WHEN DATENAME(WEEKDAY, OM.FechaAnalisis) = 'Friday' THEN OM.IdMuestra END) AS Viernes,
                        COUNT(DISTINCT CASE WHEN DATENAME(WEEKDAY, OM.FechaAnalisis) = 'Saturday' THEN OM.IdMuestra END) AS Sabado,
                        COUNT(DISTINCT CASE WHEN DATENAME(WEEKDAY, OM.FechaAnalisis) = 'Sunday' THEN OM.IdMuestra END) AS Domingo
                    FROM 
                        OperMuestras OM 
                    INNER JOIN 
                        [dbo].[CatMateriales] cm ON OM.IdMaterial = cm.IdMaterial
                    INNER JOIN 
                        [dbo].[CatProveedores] CP ON OM.Proveedor = cp.Proveedor
                    WHERE 
                        $where
                    GROUP BY 
                        Material,
                        CASE 
                            WHEN cp.Proveedor IN ('23 HF-1', '24 HF-1') THEN '23 HF-1, 24 HF-1'
                            WHEN cp.Proveedor IN ('12 HF-2', '14 HF-2') THEN '12 HF-2, 14 HF-2'
                            WHEN cp.Proveedor IN ('4 Vaciada-1', '13 HA-1', '15 HA-1') THEN '4 Vaciada-1, 13 HA-1, 15 HA-1'
                            WHEN cp.Proveedor IN ('6 Vaciada-2', '7 HA-2') THEN '6 Vaciada-2, 7 HA-2'
                            ELSE cp.Proveedor
                        END,
                        CASE 
                            WHEN cp.Proveedor IN ('23 HF-1', '24 HF-1') THEN 1
                            WHEN cp.Proveedor IN ('12 HF-2', '14 HF-2') THEN 1
                            WHEN cp.Proveedor IN ('4 Vaciada-1', '13 HA-1', '15 HA-1') THEN 14
                            WHEN cp.Proveedor IN ('6 Vaciada-2', '7 HA-2') THEN 14
                            ELSE 1
                        END
                    ORDER BY 
                        Material, GrupoProveedor;";

                    $stmt = sqlsrv_query($con, $sql, $params);

                    while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) { 
                        $porcentaje = $row['PorcentajeCumplimiento'];
                        $color = '';
                        if ($porcentaje == 100) {
                            $color = '#2ecc71';
                        } elseif ($porcentaje == 0) {
                            $color = '#e74c3c';
                        } else {
                            $color = '#f39c12';
                        }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Material']) ?></td>
                            <td style="color: <?= $color ?>"><?= htmlspecialchars($row['GrupoProveedor']) ?></td>
                            <td><?= $row['Muestras_Requeridas'] ?></td>
                            <td><?= $row['TotalMuestras'] ?></td>
                            <td><?= $row['TotalMuestrasCumplen'] ?></td>
                            <td style="font-weight: bold; color: <?= $color ?>">
                                <?= number_format($row['PorcentajeCumplimiento'], 1) ?>%
                            </td>
                            <td>
                                <div class="progress-container">
                                    <div class="progress-bar" style="width: <?= $porcentaje ?>%; background-color: <?= $color ?>;"></div>
                                    <div class="progress-text" style="color: <?= $porcentaje > 50 ? '#fff' : '#000' ?>">
                                        <?= number_format($row['PorcentajeCumplimiento'], 1) ?>%
                                    </div>
                                </div>
                            </td>
                            <td><?= $row['Lunes'] ?></td>
                            <td><?= $row['Martes'] ?></td>
                            <td><?= $row['Miercoles'] ?></td>
                            <td><?= $row['Jueves'] ?></td>
                            <td><?= $row['Viernes'] ?></td>
                            <td><?= $row['Sabado'] ?></td>
                            <td><?= $row['Domingo'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Variable global para la instancia de DataTable
    var dataTableInstance = null;

    $(document).ready(function() {
        initializeDataTable();
        
        // Configuración del filtro por fecha (si existe)
        if (document.getElementById('fecha_inicio')) {
            document.getElementById('fecha_inicio').addEventListener('change', function() {
                const fecha = new Date(this.value);
                const primerDia = new Date(fecha.getFullYear(), 0, 1);
                const dias = Math.floor((fecha - primerDia) / (24 * 60 * 60 * 1000));
                const semana = Math.ceil((dias + primerDia.getDay() + 1) / 7);
                document.getElementById('semana').value = semana;
                document.getElementById('anio').value = fecha.getFullYear();
            });
        }

        // Manejar el envío del formulario para evitar recarga completa
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            // Aquí podrías agregar lógica para recargar solo los datos si es necesario
            this.submit(); // Envía el formulario normalmente
        });
    });

    function initializeDataTable() {
        // Destruir la instancia existente si hay una
        if (dataTableInstance !== null) {
            dataTableInstance.destroy();
            $('#example').empty(); // Limpiar la tabla
        }

        // Inicializar DataTable con configuración completa
        dataTableInstance = $('#example').DataTable({
            dom: '<"top"Bfl>rt<"bottom"ip>',
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                search: "Buscar:",
                lengthMenu: "Mostrar _MENU_ registros",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoEmpty: "Mostrando 0 a 0 de 0 registros",
                infoFiltered: "(filtrado de _MAX_ registros totales)",
                paginate: {
                    first: "Primero",
                    last: "Último",
                    next: "Siguiente",
                    previous: "Anterior"
                }
            },
            lengthChange: true,
            buttons: [
                {
                    extend: 'copy',
                    text: '<i class="fas fa-copy"></i> Copiar',
                    title: 'Cumplimiento Quimico ADM Calidad Central',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    title: 'Cumplimiento Quimico ADM Calidad Central',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: 'Cumplimiento Quimico ADM Calidad Central',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function (doc) {
                        doc.defaultStyle.fontSize = 8;
                        doc.styles.tableHeader.fontSize = 9;
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Imprimir',
                    orientation: 'landscape',
                    title: 'Cumplimiento Quimico ADM Calidad Central',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function (win) {
                        $(win.document.body).css('font-size', '10pt');
                        $(win.document.body).find('table')
                            .addClass('compact')
                            .css('font-size', 'inherit');
                    }
                }
            ],
            columnDefs: [
                { width: '10%', targets: 0 },
                { width: '12%', targets: 1 },
                { width: '8%', targets: 2 },
                { width: '8%', targets: 3 },
                { width: '8%', targets: 4 },
                { width: '8%', targets: 5 },
                { width: '12%', targets: 6 },
                { width: '5%', targets: [7,8,9,10,11,12,13] }
            ],
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            responsive: true,
            autoWidth: false,
            initComplete: function() {
                console.log('DataTable inicializado correctamente');
            }
        });

        // Añadir los botones al contenedor
        dataTableInstance.buttons().container()
            .appendTo('#example_wrapper .col-md-6:eq(0)');
    }
</script>

</body>
</html>