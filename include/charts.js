Chart.register(ChartDataLabels, window['chartjs-plugin-annotation']);

document.addEventListener('DOMContentLoaded', async function () {

    // ---------- GRAFICA 1: cumplimientoChart ----------
    const cumplimientoCanvas = document.getElementById('cumplimientoChart');
    if (cumplimientoCanvas) {
        try {
            const response = await fetch('../php/rp-charts-pt1.php');
            const result = await response.json();

            if (!result.success) {
                console.error('Error:', result.message);
                alert('Error al cargar los datos: ' + result.message);
                return;
            }

            const data = result.data;
            const umbral = result.meta.umbral_cumplimiento;

            const años = data.map(item => item.Anio.toString());
            const promedios = data.map(item => item.Promedio_Cumplimiento);
            const muestras = data.map(item => item.Muestras);

            new Chart(cumplimientoCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: años,
                    datasets: [
                        {
                            data: promedios,
                            backgroundColor: context => {
                                const value = context.dataset.data[context.dataIndex];
                                return value >= umbral ?  'rgba(40, 167, 69, 0.7)' :'rgba(220, 53, 69, 0.7)' ;
                            },
                            borderColor: context => {
                                const value = context.dataset.data[context.dataIndex];
                                return value >= umbral ?   'rgba(40, 167, 69, 1)': 'rgba(220, 53, 69, 1)';
                            },
                            borderWidth: 2,
                            borderRadius: 4,
                            datalabels: {
                                anchor: 'center',
                                align: 'center',
                                color: '#fff',
                                font: {
                                    weight: 'bold',
                                    size: 19.6
                                },
                                 formatter: value => `${value}%`  // también sin redondeo
                            }
                        },
                        {
                            label: `Meta (${umbral}%)`,
                            data: Array(años.length).fill(umbral),
                            type: 'line',
                            borderColor: 'rgba(253, 125, 20, 0)',
                            borderWidth: 3,
                            borderDash: [8, 4],
                            pointRadius: 0,
                            fill: false,
                            datalabels: {
                                display: false
                            }
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: context => {
                                    let label = context.datasetIndex === 0 ? 'Cumplimiento' : 'Meta';
                                    label += ': ';
                                    if (context.parsed.y !== null) {
                                        label += `${context.parsed.y.toFixed(2)}%`;
                                        if (context.datasetIndex === 0) {
                                            label += ` (${muestras[context.dataIndex]} muestras)`;
                                        }
                                    }
                                    return label;
                                }
                            }
                        },
                        datalabels: { display: true },
                        annotation: {
                            annotations: {
                                line1: {
                                    type: 'line',
                                    yMin: umbral,
                                    yMax: umbral,
                                    borderColor: 'rgba(253, 126, 20, 0.8)',
                                    borderWidth: 3,
                                    borderDash: [8, 4],
                                    label: {
                                        content: `META ${umbral}%`,
                                        enabled: true,
                                        position: 'right',
                                        backgroundColor: 'rgba(253, 126, 20, 0.8)',
                                        color: '#fff',
                                        font: {
                                            weight: 'bold',
                                            size: 14
                                        },
                                        padding: { top: 5, bottom: 5, left: 10, right: 10 }
                                    }
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            title: {
                                display: true,
                                text: 'Porcentaje de Cumplimiento',
                                font: { weight: 'bold', size: 14 }
                            },
                            grid: {
                                color: context =>
                                    context.tick.value === umbral
                                        ? 'rgba(253, 126, 20, 0.3)'
                                        : 'rgba(0, 0, 0, 0.1)'
                            },
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 12 }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Año',
                                font: { weight: 'bold', size: 14 }
                            },
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        } catch (error) {
            console.error('Error al cargar cumplimientoChart:', error);
        }
    }

    // ---------- GRAFICA 2: HumedadCales ----------
    const barrasCanvas = document.getElementById('graficaBarras');
    if (barrasCanvas) {
        try {
            const response = await fetch('../php/rp-charts-pt2.php');
            const datos = await response.json();

            const labels = datos.map(item => item.anio);
            const valores = datos.map(item => item.promedio);
            const umbralHumedad = 1; // 1%

            new Chart(barrasCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Promedio Anual de H2O (%)',
                        data: valores,
backgroundColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 0.7)' : 'rgba(40, 167, 69, 0.7)';
},
borderColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 1)' : 'rgba(40, 167, 69, 1)';
},

                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                             formatter: value => `${value}%`  // también sin redondeo
                        }
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: context => {
                                    return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
                                }
                            }
                        },
                        datalabels: { display: true },
                        annotation: {
                            annotations: {
                                lineaUmbral: {
                                    type: 'line',
                                    yMin: umbralHumedad,
                                    yMax: umbralHumedad,
                                    borderColor: 'rgba(255, 123, 0, 0.8)',
                                    borderWidth: 2,
                                    borderDash: [6, 6],
                                    label: {
                                        content: '1% H2O',
                                        enabled: true,
                                        position: 'end',
                                        backgroundColor: 'rgba(255, 123, 0, 0.8)',
                                        color: '#fff',
                                        font: { weight: 'bold', size: 12 },
                                        padding: { top: 4, bottom: 4, left: 8, right: 8 }
                                    }
                                }
                            }
                        }
                    },
                    
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Porcentaje H2O (%)',
                                font: { weight: 'bold', size: 14 }
                            },
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 12 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Año/Mes',
                                font: { weight: 'bold', size: 14 }
                            },
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        } catch (error) {
            console.error('Error al cargar graficaBarras:', error);
        }
    }
    

    // ---------- GRAFICA 3: HumedadCales ----------
    const barrasCanvas2 = document.getElementById('HumedadMesAnt');
    if (barrasCanvas2) {
        try {
            const response = await fetch('../php/rp-charts-pt3.php');
            const datos = await response.json();

            const labels = datos.map(item => item.anio);
            const valores = datos.map(item => item.promedio);
            const umbralHumedad = 1; // 1%

            new Chart(barrasCanvas2.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Promedio % H2O por proveedor',
                        data: valores,
backgroundColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 0.7)' : 'rgba(40, 167, 69, 0.7)';
},
borderColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 1)' : 'rgba(40, 167, 69, 1)';
},

                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                             formatter: value => `${value}%`  // también sin redondeo
                        }
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: context => {
                                    return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
                                }
                            }
                        },
                        datalabels: { display: true },
                        annotation: {
                            annotations: {
                                lineaUmbral: {
                                    type: 'line',
                                    yMin: umbralHumedad,
                                    yMax: umbralHumedad,
                                    borderColor: 'rgba(255, 123, 0, 0.8)',
                                    borderWidth: 2,
                                    borderDash: [6, 6],
                                    label: {
                                        content: '1% H2O',
                                        enabled: true,
                                        position: 'end',
                                        backgroundColor: 'rgba(255, 123, 0, 0.8)',
                                        color: '#fff',
                                        font: { weight: 'bold', size: 12 },
                                        padding: { top: 4, bottom: 4, left: 8, right: 8 }
                                    }
                                }
                            }
                        }
                    },
                    
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Porcentaje H2O (%)',
                                font: { weight: 'bold', size: 14 }
                            },
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 12 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Proveedor',
                                font: { weight: 'bold', size: 14 }
                            },
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        } catch (error) {
            console.error('Error al cargar graficaBarras:', error);
        }
    }    

    // ---------- GRAFICA 3: HumedadCales ----------
    const barrasCanvas3 = document.getElementById('HumedadWeek');
    if (barrasCanvas3) {
        try {
            const response = await fetch('../php/rp-charts-pt4.php');
            const datos = await response.json();

            const labels = datos.map(item => item.anio);
            const valores = datos.map(item => item.promedio);
            const umbralHumedad = 1; // 1%

            new Chart(barrasCanvas3.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Promedio % H2O por proveedor',
                        data: valores,
backgroundColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 0.7)' : 'rgba(40, 167, 69, 0.7)';
},
borderColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 1)' : 'rgba(40, 167, 69, 1)';
},

                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                             formatter: value => `${value}%`  // también sin redondeo
                        }
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: context => {
                                    return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
                                }
                            }
                        },
                        datalabels: { display: true },
                        annotation: {
                            annotations: {
                                lineaUmbral: {
                                    type: 'line',
                                    yMin: umbralHumedad,
                                    yMax: umbralHumedad,
                                    borderColor: 'rgba(255, 123, 0, 0.8)',
                                    borderWidth: 2,
                                    borderDash: [6, 6],
                                    label: {
                                        content: '1% H2O',
                                        enabled: true,
                                        position: 'end',
                                        backgroundColor: 'rgba(255, 123, 0, 0.8)',
                                        color: '#fff',
                                        font: { weight: 'bold', size: 12 },
                                        padding: { top: 4, bottom: 4, left: 8, right: 8 }
                                    }
                                }
                            }
                        }
                    },
                    
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Porcentaje H2O (%)',
                                font: { weight: 'bold', size: 14 }
                            },
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 12 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Proveedor',
                                font: { weight: 'bold', size: 14 }
                            },
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        } catch (error) {
            console.error('Error al cargar graficaBarras:', error);
        }
    }    


    // ---------- GRAFICA 3: HumedadCalesant ----------
    const barrasCanvas13 = document.getElementById('HumedadWeekant');
    if (barrasCanvas13) {
        try {
            const response = await fetch('../php/rp-charts-pt14.php');
            const datos = await response.json();

            const labels = datos.map(item => item.anio);
            const valores = datos.map(item => item.promedio);
            const umbralHumedad = 1; // 1%

            new Chart(barrasCanvas13.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Promedio % H2O por proveedor',
                        data: valores,
backgroundColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 0.7)' : 'rgba(40, 167, 69, 0.7)';
},
borderColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 1)' : 'rgba(40, 167, 69, 1)';
},

                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                             formatter: value => `${value}%`  // también sin redondeo
                        }
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: context => {
                                    return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
                                }
                            }
                        },
                        datalabels: { display: true },
                        annotation: {
                            annotations: {
                                lineaUmbral: {
                                    type: 'line',
                                    yMin: umbralHumedad,
                                    yMax: umbralHumedad,
                                    borderColor: 'rgba(255, 123, 0, 0.8)',
                                    borderWidth: 2,
                                    borderDash: [6, 6],
                                    label: {
                                        content: '1% H2O',
                                        enabled: true,
                                        position: 'end',
                                        backgroundColor: 'rgba(255, 123, 0, 0.8)',
                                        color: '#fff',
                                        font: { weight: 'bold', size: 12 },
                                        padding: { top: 4, bottom: 4, left: 8, right: 8 }
                                    }
                                }
                            }
                        }
                    },
                    
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Porcentaje H2O (%)',
                                font: { weight: 'bold', size: 14 }
                            },
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 12 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Proveedor',
                                font: { weight: 'bold', size: 14 }
                            },
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        } catch (error) {
            console.error('Error al cargar graficaBarras:', error);
        }
    }    


// ---------- GRAFICA: Humedad por día con filtro ----------
const barrasCanvasFilter = document.getElementById('HumedadDayFilter');
const inputFecha = document.getElementById('fechaFiltro');

let chartInstanceFilter = null;

async function cargarGraficaFiltrada(fecha = null) {
    try {
        let url = '../php/rp-charts-pt5-filter.php';
        if (fecha) {
            url += `?fecha=${fecha}`;
        }

        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        const datos = await response.json();

        const labels = datos.map(item => item.anio);
        const valores = datos.map(item => Number(parseFloat(item.promedio).toFixed(2)));
        const umbralHumedad = 1;

        // Destruir gráfico anterior si existe
        if (chartInstanceFilter) {
            chartInstanceFilter.destroy();
        }

        chartInstanceFilter = new Chart(barrasCanvasFilter.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Promedio % H2O por proveedor',
                    data: valores,
                    backgroundColor: context => {
                        const valor = context.dataset.data[context.dataIndex];
                        return valor >= umbralHumedad ? 'rgba(220, 53, 69, 0.7)' : 'rgba(40, 167, 69, 0.7)';
                    },
                    borderColor: context => {
                        const valor = context.dataset.data[context.dataIndex];
                        return valor >= umbralHumedad ? 'rgba(220, 53, 69, 1)' : 'rgba(40, 167, 69, 1)';
                    },
                    borderWidth: 2,
                    borderRadius: 4,
                    datalabels: {
                        anchor: 'center',
                        align: 'center',
                        color: '#fff',
                        font: { weight: 'bold', size: 11.6 },
                        formatter: value => `${value.toFixed(2)}%`
                    }
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: context => `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`
                        }
                    },
                    datalabels: { display: true },
                    annotation: {
                        annotations: {
                            lineaUmbral: {
                                type: 'line',
                                yMin: umbralHumedad,
                                yMax: umbralHumedad,
                                borderColor: 'rgba(255, 123, 0, 0.8)',
                                borderWidth: 2,
                                borderDash: [6, 6],
                                label: {
                                    content: '1% H2O',
                                    enabled: true,
                                    position: 'end',
                                    backgroundColor: 'rgba(255, 123, 0, 0.8)',
                                    color: '#fff',
                                    font: { weight: 'bold', size: 12 },
                                    padding: { top: 4, bottom: 4, left: 8, right: 8 }
                                }
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Porcentaje H2O (%)',
                            font: { weight: 'bold', size: 14 }
                        },
                        ticks: {
                            callback: value => value + '%',
                            font: { size: 12 }
                        },
                        grid: { color: 'rgba(0, 0, 0, 0.1)' }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Proveedor',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: { display: false },
                        ticks: { font: { size: 12 } }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

    } catch (error) {
        console.error('Error al cargar gráfica filtrada:', error);
        if (barrasCanvasFilter) {
            barrasCanvasFilter.closest('.chart-container').innerHTML = 
                `<div class="alert alert-danger">Error al cargar los datos: ${error.message}</div>`;
        }
    }
}

// Cargar la gráfica con la fecha de hoy por defecto
if (barrasCanvasFilter) {
    cargarGraficaFiltrada();
}

// Escuchar cambios del calendario
if (inputFecha) {
    inputFecha.addEventListener('change', (e) => {
        const fechaSeleccionada = e.target.value;
        cargarGraficaFiltrada(fechaSeleccionada);
    });
}


// ---------- GRAFICA 4: HumedadCales ----------
const barrasCanvas4 = document.getElementById('HumedadDay');
if (barrasCanvas4) {
    try {
        const response = await fetch('../php/rp-charts-pt5.php');
        const datos = await response.json();

        const labels = datos.map(item => item.anio);
        // Redondear valores a 2 decimales
        const valores = datos.map(item => Number(parseFloat(item.promedio).toFixed(2)));
        const umbralHumedad = 1; // 1%

        new Chart(barrasCanvas4.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Promedio % H2O por proveedor',
                    data: valores,
                    backgroundColor: context => {
                        const valor = context.dataset.data[context.dataIndex];
                        return valor >= umbralHumedad ? 'rgba(220, 53, 69, 0.7)' : 'rgba(40, 167, 69, 0.7)';
                    },
                    borderColor: context => {
                        const valor = context.dataset.data[context.dataIndex];
                        return valor >= umbralHumedad ? 'rgba(220, 53, 69, 1)' : 'rgba(40, 167, 69, 1)';
                    },
                    borderWidth: 2,
                    borderRadius: 4,
                    datalabels: {
                        anchor: 'center',
                        align: 'center',
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: 11.6
                        },
                        formatter: value => `${value.toFixed(2)}%`  // Forzar 2 decimales aquí
                    }
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: context => {
                                return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
                            }
                        }
                    },
                    datalabels: { display: true },
                    annotation: {
                        annotations: {
                            lineaUmbral: {
                                type: 'line',
                                yMin: umbralHumedad,
                                yMax: umbralHumedad,
                                borderColor: 'rgba(255, 123, 0, 0.8)',
                                borderWidth: 2,
                                borderDash: [6, 6],
                                label: {
                                    content: '1% H2O',
                                    enabled: true,
                                    position: 'end',
                                    backgroundColor: 'rgba(255, 123, 0, 0.8)',
                                    color: '#fff',
                                    font: { weight: 'bold', size: 12 },
                                    padding: { top: 4, bottom: 4, left: 8, right: 8 }
                                }
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Porcentaje H2O (%)',
                            font: { weight: 'bold', size: 14 }
                        },
                        ticks: {
                            callback: value => value + '%',
                            font: { size: 12 }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Proveedor',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: { display: false },
                        ticks: { font: { size: 12 } }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });
    } catch (error) {
        console.error('Error al cargar graficaBarras:', error);
    }
}


    // ---------- GRAFICA 5: HumedadCales ----------
    const barrasCanvas5 = document.getElementById('AcumH2o');
    if (barrasCanvas5) {
        try {
            const response = await fetch('../php/rp-charts-pt0.php');
            const datos = await response.json();

            const labels = datos.map(item => item.anio);
            const valores = datos.map(item => item.promedio);
            const umbralHumedad = 1; // 1%

            new Chart(barrasCanvas5.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Promedio % H2O',
                        data: valores,
backgroundColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 0.7)' : 'rgba(40, 167, 69, 0.7)';
},
borderColor: context => {
    const valor = context.dataset.data[context.dataIndex];
    return valor >= umbralHumedad ? 'rgba(220, 53, 69, 1)' : 'rgba(40, 167, 69, 1)';
},

                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                             formatter: value => `${value}%`  // también sin redondeo
                        }
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                        tooltip: {
                            callbacks: {
                                label: context => {
                                    return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
                                }
                            }
                        },
                        datalabels: { display: true },
                        annotation: {
                            annotations: {
                                lineaUmbral: {
                                    type: 'line',
                                    yMin: umbralHumedad,
                                    yMax: umbralHumedad,
                                    borderColor: 'rgba(255, 123, 0, 0.8)',
                                    borderWidth: 2,
                                    borderDash: [6, 6],
                                    label: {
                                        content: '1% H2O',
                                        enabled: true,
                                        position: 'end',
                                        backgroundColor: 'rgba(255, 123, 0, 0.8)',
                                        color: '#fff',
                                        font: { weight: 'bold', size: 12 },
                                        padding: { top: 4, bottom: 4, left: 8, right: 8 }
                                    }
                                }
                            }
                        }
                    },
                    
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Porcentaje H2O (%)',
                                font: { weight: 'bold', size: 14 }
                            },
                            ticks: {
                                callback: value => value + '%',
                                font: { size: 12 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Proveedor',
                                font: { weight: 'bold', size: 14 }
                            },
                            grid: { display: false },
                            ticks: { font: { size: 12 } }
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        } catch (error) {
            console.error('Error al cargar graficaBarras:', error);
        }
    }        
// ---------- GRAFICA: Cumplimiento Químico ----------
const cumplimientoCanvas6 = document.getElementById('CumMens');
if (cumplimientoCanvas6) {
    try {
        const response = await fetch('../php/rp-charts-pt6.php');
        const result = await response.json();

        if (!result.success) {
            console.error('Error:', result.message);
            alert('Error al cargar los datos: ' + result.message);
            return;
        }

        const data = result.data;
        const umbral = result.meta.umbral_cumplimiento;

        const periodos = data.map(item => item.Periodo); // Formato "YYYY-MM"
        const porcentajes = data.map(item => item.PorcentajeCumplimiento);

        new Chart(cumplimientoCanvas6.getContext('2d'), {
            type: 'bar',
            data: {
                labels: periodos,
                datasets: [
                    {
                        label: 'Cumplimiento Químico',
                        data: porcentajes,
                        backgroundColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)';
                        },
                        borderColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 1)' : 'rgba(220, 53, 69, 1)';
                        },
                        borderWidth: 2,
                        borderRadius: 4,
datalabels: {
    anchor: 'center',
    align: 'center',
    color: '#fff',
    font: {
        weight: 'bold',
        size: 11.6
    },
    formatter: value => `${Math.round(value)}%`
}

                    },
                    {
                        label: `Meta (${umbral}%)`,
                        data: Array(periodos.length).fill(umbral),
                        type: 'line',
                        borderColor: 'rgba(253, 126, 20, 0.8)',
                        borderWidth: 3,
                        borderDash: [8, 4],
                        pointRadius: 0,
                        fill: false,
                        datalabels: {
                            display: false
                        }
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: context => {
                                let label = context.datasetIndex === 0 ? 'Cumplimiento' : 'Meta';
                                label += ': ';
                                if (context.parsed.y !== null) {
                                    label += `${context.parsed.y.toFixed(2)}%`;
                                }
                                return label;
                            },
                            title: context => `Periodo: ${context[0].label}`
                        }
                    },
                    datalabels: { display: true },
                    annotation: {
                        annotations: {
                            line1: {
                                type: 'line',
                                yMin: umbral,
                                yMax: umbral,
                                borderColor: 'rgba(253, 125, 20, 0)',
                                borderWidth: 3,
                                borderDash: [8, 4],
                                label: {
                                    content: `META ${umbral}%`,
                                    enabled: true,
                                    position: 'right',
                                    backgroundColor: 'rgba(253, 125, 20, 0)',
                                    color: '#fff',
                                    font: {
                                        weight: 'bold',
                                        size: 14
                                    },
                                    padding: { top: 5, bottom: 5, left: 10, right: 10 }
                                }
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Porcentaje de Cumplimiento',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: {
                            color: context =>
                                context.tick.value === umbral
                                    ? 'rgba(253, 126, 20, 0.3)'
                                    : 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            callback: value => value + '%',
                            font: { size: 12 }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Periodo (Año-Mes)',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: { display: false },
                        ticks: { 
                            font: { size: 12 },
                            callback: function(value) {
                                // Mostrar formato más legible (Mes Año)
                                const [year, month] = this.getLabelForValue(value).split('-');
                                const monthNames = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
                                return `${monthNames[parseInt(month)-1]} ${year}`;
                            }
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

    } catch (error) {
        console.error('Error al cargar la gráfica de cumplimiento:', error);
        cumplimientoCanvas6.closest('.chart-container').innerHTML = 
            `<div class="alert alert-danger">Error al cargar los datos: ${error.message}</div>`;
    }
}

// ---------- GRAFICA: Cumplimiento Químico ----------
const cumplimientoCanvas7 = document.getElementById('CumMens2');
if (cumplimientoCanvas7) {
    try {
        const response = await fetch('../php/rp-charts-pt7.php');
        const result = await response.json();

        if (!result.success) {
            console.error('Error:', result.message);
            alert('Error al cargar los datos: ' + result.message);
            return;
        }

        const data = result.data;
        const umbral = result.meta.umbral_cumplimiento;

        const proveedores = data.map(item => item.Proveedor);
        const porcentajes = data.map(item => item.PorcentajeCumplimiento);

        new Chart(cumplimientoCanvas7.getContext('2d'), {
            type: 'bar',
            data: {
                labels: proveedores,
                datasets: [
                    {
                        label: 'Cumplimiento Químico',
                        data: porcentajes,
                        backgroundColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)';
                        },
                        borderColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 1)' : 'rgba(220, 53, 69, 1)';
                        },
                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                            formatter: value => `${value}%`
                        }
                    },
                    {
                        label: `Meta (${umbral}%)`,
                        data: Array(proveedores.length).fill(umbral),
                        type: 'line',
                        borderColor: 'rgba(253, 126, 20, 0.8)',
                        borderWidth: 3,
                        borderDash: [8, 4],
                        pointRadius: 0,
                        fill: false,
                        datalabels: {
                            display: false
                        }
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: context => {
                                let label = context.datasetIndex === 0 ? 'Cumplimiento' : 'Meta';
                                label += ': ';
                                if (context.parsed.y !== null) {
                                    label += `${context.parsed.y.toFixed(2)}%`;
                                }
                                return label;
                            },
                            title: context => `Proveedor: ${context[0].label}`
                        }
                    },
                    datalabels: { display: true },
                    annotation: {
                        annotations: {
                            line1: {
                                type: 'line',
                                yMin: umbral,
                                yMax: umbral,
                                borderColor: 'rgba(253, 125, 20, 0)',
                                borderWidth: 3,
                                borderDash: [8, 4],
                                label: {
                                    content: `META ${umbral}%`,
                                    enabled: true,
                                    position: 'right',
                                    backgroundColor: 'rgba(253, 125, 20, 0)',
                                    color: '#fff',
                                    font: {
                                        weight: 'bold',
                                        size: 14
                                    },
                                    padding: { top: 5, bottom: 5, left: 10, right: 10 }
                                }
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Porcentaje de Cumplimiento',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: {
                            color: context =>
                                context.tick.value === umbral
                                    ? 'rgba(253, 126, 20, 0.3)'
                                    : 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            callback: value => value + '%',
                            font: { size: 12 }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Proveedor',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: { display: false },
                        ticks: { font: { size: 12 } }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

    } catch (error) {
        console.error('Error al cargar la gráfica de cumplimiento:', error);
        cumplimientoCanvas7.closest('.chart-container').innerHTML = 
            `<div class="alert alert-danger">Error al cargar los datos: ${error.message}</div>`;
    }
}

// ---------- GRAFICA: Cumplimiento Químico ----------
const cumplimientoCanvas8 = document.getElementById('CumMens3');
if (cumplimientoCanvas8) {
    try {
        const response = await fetch('../php/rp-charts-pt8.php');
        const result = await response.json();

        if (!result.success) {
            console.error('Error:', result.message);
            alert('Error al cargar los datos: ' + result.message);
            return;
        }

        const data = result.data;
        const umbral = result.meta.umbral_cumplimiento;

        const proveedores = data.map(item => item.Material);
        const porcentajes = data.map(item => item.PorcentajeCumplimiento);

        new Chart(cumplimientoCanvas8.getContext('2d'), {
            type: 'bar',
            data: {
                labels: proveedores,
                datasets: [
                    {
                        label: 'Cumplimiento Químico',
                        data: porcentajes,
                        backgroundColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)';
                        },
                        borderColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 1)' : 'rgba(220, 53, 69, 1)';
                        },
                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                            formatter: value => `${value}%`
                        }
                    },
                    {
                        label: `Meta (${umbral}%)`,
                        data: Array(proveedores.length).fill(umbral),
                        type: 'line',
                        borderColor: 'rgba(253, 126, 20, 0.8)',
                        borderWidth: 3,
                        borderDash: [8, 4],
                        pointRadius: 0,
                        fill: false,
                        datalabels: {
                            display: false
                        }
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: context => {
                                let label = context.datasetIndex === 0 ? 'Cumplimiento' : 'Meta';
                                label += ': ';
                                if (context.parsed.y !== null) {
                                    label += `${context.parsed.y.toFixed(2)}%`;
                                }
                                return label;
                            },
                            title: context => `Proveedor: ${context[0].label}`
                        }
                    },
                    datalabels: { display: true },
                    annotation: {
                        annotations: {
                            line1: {
                                type: 'line',
                                yMin: umbral,
                                yMax: umbral,
                                borderColor: 'rgba(253, 125, 20, 0)',
                                borderWidth: 3,
                                borderDash: [8, 4],
                                label: {
                                    content: `META ${umbral}%`,
                                    enabled: true,
                                    position: 'right',
                                    backgroundColor: 'rgba(253, 125, 20, 0)',
                                    color: '#fff',
                                    font: {
                                        weight: 'bold',
                                        size: 14
                                    },
                                    padding: { top: 5, bottom: 5, left: 10, right: 10 }
                                }
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Porcentaje de Cumplimiento',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: {
                            color: context =>
                                context.tick.value === umbral
                                    ? 'rgba(253, 126, 20, 0.3)'
                                    : 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            callback: value => value + '%',
                            font: { size: 12 }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Insumos',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: { display: false },
                        ticks: { font: { size: 12 } }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

    } catch (error) {
        console.error('Error al cargar la gráfica de cumplimiento:', error);
        cumplimientoCanvas7.closest('.chart-container').innerHTML = 
            `<div class="alert alert-danger">Error al cargar los datos: ${error.message}</div>`;
    }
}

// ---------- GRAFICA: Cumplimiento Químico ----------
const cumplimientoCanvas9 = document.getElementById('CumMens4');
if (cumplimientoCanvas9) {
    try {
        const response = await fetch('../php/rp-charts-pt9.php');
        const result = await response.json();

        if (!result.success) {
            console.error('Error:', result.message);
            alert('Error al cargar los datos: ' + result.message);
            return;
        }

        const data = result.data;
        const umbral = result.meta.umbral_cumplimiento;

        const proveedores = data.map(item => item.Material);
        const porcentajes = data.map(item => item.PorcentajeCumplimiento);

        new Chart(cumplimientoCanvas9.getContext('2d'), {
            type: 'bar',
            data: {
                labels: proveedores,
                datasets: [
                    {
                        label: 'Cumplimiento Químico',
                        data: porcentajes,
                        backgroundColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)';
                        },
                        borderColor: context => {
                            const value = context.dataset.data[context.dataIndex];
                            return value >= umbral ? 'rgba(40, 167, 69, 1)' : 'rgba(220, 53, 69, 1)';
                        },
                        borderWidth: 2,
                        borderRadius: 4,
                        datalabels: {
                            anchor: 'center',
                            align: 'center',
                            color: '#fff',
                            font: {
                                weight: 'bold',
                                size: 11.6
                            },
                            formatter: value => `${value}%`
                        }
                    },
                    {
                        label: `Meta (${umbral}%)`,
                        data: Array(proveedores.length).fill(umbral),
                        type: 'line',
                        borderColor: 'rgba(253, 126, 20, 0.8)',
                        borderWidth: 3,
                        borderDash: [8, 4],
                        pointRadius: 0,
                        fill: false,
                        datalabels: {
                            display: false
                        }
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: context => {
                                let label = context.datasetIndex === 0 ? 'Cumplimiento' : 'Meta';
                                label += ': ';
                                if (context.parsed.y !== null) {
                                    label += `${context.parsed.y.toFixed(2)}%`;
                                }
                                return label;
                            },
                            title: context => `Proveedor: ${context[0].label}`
                        }
                    },
                    datalabels: { display: true },
                    annotation: {
                        annotations: {
                            line1: {
                                type: 'line',
                                yMin: umbral,
                                yMax: umbral,
                                borderColor: 'rgba(253, 125, 20, 0)',
                                borderWidth: 3,
                                borderDash: [8, 4],
                                label: {
                                    content: `META ${umbral}%`,
                                    enabled: true,
                                    position: 'right',
                                    backgroundColor: 'rgba(253, 125, 20, 0)',
                                    color: '#fff',
                                    font: {
                                        weight: 'bold',
                                        size: 14
                                    },
                                    padding: { top: 5, bottom: 5, left: 10, right: 10 }
                                }
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Porcentaje de Cumplimiento',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: {
                            color: context =>
                                context.tick.value === umbral
                                    ? 'rgba(253, 126, 20, 0.3)'
                                    : 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            callback: value => value + '%',
                            font: { size: 12 }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Insumos',
                            font: { weight: 'bold', size: 14 }
                        },
                        grid: { display: false },
                        ticks: { font: { size: 12 } }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

    } catch (error) {
        console.error('Error al cargar la gráfica de cumplimiento:', error);
        cumplimientoCanvas7.closest('.chart-container').innerHTML = 
            `<div class="alert alert-danger">Error al cargar los datos: ${error.message}</div>`;
    }
}



});
