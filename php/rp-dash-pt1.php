<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Cumplimiento</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@2.1.0"></script>
    <style>
        .chart-container {
            position: relative;
            height: 50vh;
            width: 100%;
        }

    </style>
</head>
<body>

<div class="card">
    <h5 class="card-header">
        <i class="fa-solid fa-magnifying-glass-chart"></i> 
        Cumplimiento de especificaciones quimicas por proveedor (día actual)
    </h5>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="CumMens4"></canvas>
        </div>
    </div>  
    <h5 class="card-header">
        <i class="fa-solid fa-magnifying-glass-chart"></i> 
        Promedio de cumplimiento especificaciones quimicas
    </h5>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="cumplimientoChart"></canvas>
        </div>
    </div>
    <h5 class="card-header">
        <i class="fa-solid fa-magnifying-glass-chart"></i> 
        Porcentaje de cumplimiento especificaciones quimicas
    </h5>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="CumMens"></canvas>
        </div>
    </div>
    <h5 class="card-header">
        <i class="fa-solid fa-magnifying-glass-chart"></i> 
        Cumplimiento de especificaciones quimicas por material (Año actual)
    </h5>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="CumMens3"></canvas>
        </div>
    </div>         
    <h5 class="card-header">
        <i class="fa-solid fa-magnifying-glass-chart"></i> 
        Cumplimiento de especificaciones quimicas por proveedor (Año actual)
    </h5>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="CumMens2"></canvas>
        </div>
    </div>         
 


</div>
</body>
</html>
