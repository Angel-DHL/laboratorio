<?php
include '../include/sqlsrv.php';

// Obtener el año seleccionado (si existe)
$anioSeleccionado = isset($_GET['anio']) ? $_GET['anio'] : date('Y');

// Ejecutar el stored procedure
$query = "EXEC sp_ReporteCumplimientoMateriales";
$result = sqlsrv_query($con, $query);

if ($result === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Procesar resultados para extraer años únicos
$years = array();
while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    if (isset($row['FechaAnalisis'])) {
        $fecha = $row['FechaAnalisis'];
        $year = ($fecha instanceof DateTime) ? $fecha->format('Y') : date('Y', strtotime($fecha));
        
        if (!in_array($year, $years)) {
            $years[] = $year;
        }
    }
}

// Ordenar años descendentemente
rsort($years);

// Cerrar cursor
sqlsrv_free_stmt($result);

// Generar interfaz de filtro
echo '<div class="year-filter-container">';
echo '<form id="filtroAniosForm" method="GET" action="">';
echo '<div class="btn-group year-buttons" role="group">';

// Botón "Todos"
$todosActive = ($anioSeleccionado === 'todos' || !isset($_GET['anio'])) ? 'btn-primary' : 'btn-outline-secondary';
echo '<button type="submit" name="anio" value="todos" class="btn '.$todosActive.'">
        <i class="fas fa-calendar-alt"></i> Todos
      </button>';

// Botones por año
foreach ($years as $year) {
    $activeClass = ($anioSeleccionado == $year) ? 'btn-primary' : 'btn-outline-secondary';
    echo '<button type="submit" name="anio" value="'.$year.'" class="btn '.$activeClass.'">
            <i class="fas fa-calendar-day"></i> '.$year.'
          </button>';
}

echo '</div>';
echo '</form>';
echo '</div>';

// Estilos e interacción
echo '<style>
.year-filter-container {
    margin: 1rem 0;
    padding: 0.5rem;
    background: rgba(0,0,0,0.03);
    border-radius: 10px;
}
.year-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.year-buttons .btn {
    border-radius: 20px;
    padding: 0.375rem 1rem;
    font-weight: 500;
    transition: all 0.2s;
}
.year-buttons .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.year-buttons .btn-primary {
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}
</style>';

echo '<script>
document.addEventListener("DOMContentLoaded", function() {
    // Actualizar gráfico al cambiar año
    document.getElementById("filtroAniosForm").addEventListener("submit", function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const params = new URLSearchParams(formData);
        
        // Navegar con el nuevo parámetro
        window.location.href = window.location.pathname + "?" + params.toString();
    });
});
</script>';
?>