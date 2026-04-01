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
        .date-filter-container {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .date-filter-container label {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="card">
    <h5 class="card-header">
        <i class="fa-solid fa-droplet"></i>
        Humedad por proveedor (filtro por día)
    </h5>    
    <div class="card-body">
        <div class="date-filter-container">
            <label for="fechaFiltro">Seleccionar fecha:</label>
            <input type="date" id="fechaFiltro" class="form-control" style="width: 200px;">
        </div>
        <div class="chart-container">
            <canvas id="HumedadDayFilter"></canvas>
        </div>
    </div>
    
    <h5 class="card-header">
        <i class="fa-solid fa-droplet"></i>
        Humedad por proveedor día actual
    </h5>    
    <div class="card-body">
        <div class="chart-container">
            <canvas id="HumedadDay"></canvas>
        </div>
    </div>   
    <h5 class="card-header">
        <i class="fa-solid fa-droplet"></i>
        Humedad por Año anterior vs Año actual desglose trimestral 
    </h5>    
    <div class="card-body">
        <div class="chart-container">
            <canvas id="AcumH2o"></canvas>
        </div>
    </div>       
    <h5 class="card-header">
        <i class="fa-solid fa-droplet"></i>
        Humedad por proveedor mes anterior
    </h5>    
    <div class="card-body">
        <div class="chart-container">
            <canvas id="HumedadMesAnt"></canvas>
        </div>
    </div>  
    <h5 class="card-header">
        <i class="fa-solid fa-droplet"></i>
        Humedad por proveedor Semana actual
    </h5>    
    <div class="card-body">
        <div class="chart-container">
            <canvas id="HumedadWeek"></canvas>
        </div>
    </div> 
    <h5 class="card-header">
        <i class="fa-solid fa-droplet"></i>
        Humedad por proveedor Semana anterior
    </h5>    
    <div class="card-body">
        <div class="chart-container">
            <canvas id="HumedadWeekant"></canvas>
        </div>
    </div>         
    <h5 class="card-header">
        <i class="fa-solid fa-droplet"></i>
        Humedad promedio en cales (Historico)
    </h5>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="graficaBarras"></canvas>
        </div>
    </div>
    
</div>

<!-- Incluir el archivo charts.js al final del body -->
<script src="../js/charts.js"></script>

<script>
// Configuración inicial de la fecha (puede ir en charts.js también)
document.addEventListener('DOMContentLoaded', function() {
    const fechaInput = document.getElementById('fechaFiltro');
    if (fechaInput) {
        fechaInput.value = new Date().toISOString().split('T')[0];
    }
});
</script>
</body>
</html>
