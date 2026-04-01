<div class="card">
    <h5 class="card-header"><i class="fa-solid fa-clipboard-check"></i> Muestras y Análisis (ALL)
        <div class="float-right">
            <button class="btn btn-success btn-sm" onclick="window.location.href='../php/export-excel-insumos-all.php'"><i class="fa-solid fa-file-excel"></i> Excel</button>
            <button class="btn btn-warning btn-sm" onclick="exportToCSV()" style="color: white;"><i class="fa-solid fa-file-csv"></i> CSV</button>
            <button class="btn btn-danger btn-sm" onclick="exportToPDF()"><i class="fa-solid fa-file-pdf"></i> PDF</button>
            <button class="btn btn-info btn-sm" onclick="printTable()"><i class="fa-solid fa-print"></i> Imprimir</button>
        </div>
    </h5>
    <div class="card-body">
        <div class="table-responsive">
        <table id="example" class="table table-striped table-bordered second" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Calificación</th>
                        <th>Material</th>
                        <th>Operario</th>
                        <th>Analista</th>
                        <th>Estatus Análisis</th>
                        <th>Comentarios</th>
                        <th>Fecha de Registro</th>
                        <th>Fecha de Análisis</th>
                        <?php
                        // Lista de elementos
                        $elementos = [
                            'H2O', 'Zn', 'Pb', 'Fe', 'Ins', 'CaO', 'S', 'Cd', 'Cl', 'Cu', 'Al', 
                            'Mg', 'Si', 'MgO', 'PPC', 'C', 'Cr', 'P', 'B', 'Mn', 'Nb', 'Ta', 
                            'Ti', 'V', 'CaF2', 'SiO2', 'CaC03', 'C_fijo', 'Mv', 'Cenizas', 
                            'Volátiles', 'CF', 'N', 'Al_ppm', 'Ni', 'Sn', 'Mo', 'B_ppm', 
                            'Pb_ppm', 'N_ppm', 'Fe2O3', 'NaO2', 'Al2O3', 'SO3', 'MnO', 'ZnO', 'Rendimiento'
                        ];

                        // Generar encabezados de columna para cada elemento
                        foreach ($elementos as $elemento) {
                            echo "<th>{$elemento}</th>";
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include '../include/sqlsrv.php';

                    // Consulta SQL para obtener los registros de muestras y sus análisis correspondientes
                    $sql = "SELECT 
                                OM.IdMuestra,
                                CM.Material,
                                ORA.IdElemento,
                                ORA.Valor,
                                CUO.username AS Operario,
                                CUA.username AS Analista,
                                CEA.EstatusAnalisis,
                                OM.FechaRegistro,
                                OM.FechaAnalisis,
                                CC.Calificacion,
                                ISNULL(OM.JustificacionRechazo, '') AS Comentarios
                            FROM 
                                OperMuestras OM
                            LEFT JOIN 
                                OperResultadoAnalisis ORA ON OM.IdMuestra = ORA.IdMuestra
                            LEFT JOIN 
                                CatUsuarios CUO ON OM.IdUsuarioAnal = CUO.IdUsuario
                            LEFT JOIN 
                                CatUsuarios CUA ON OM.IdUsuarioOper = CUA.IdUsuario
                            LEFT JOIN 
                                CatEstatusAnalisis CEA ON OM.IdEstatusAnalisis = CEA.IdEstatusAnalisis
                            LEFT JOIN 
                                CatMateriales CM ON OM.IdMaterial = CM.IdMaterial
                            LEFT JOIN 
                                CatCalificaciones CC ON OM.IdCalificacion = CC.IdCalificacion
                            WHERE OM.IdMaterial BETWEEN 0 AND 19
                            ORDER BY 
                                OM.FechaRegistro DESC";

                    $result = sqlsrv_query($con, $sql);
                    if ($result === false) {
                        die(print_r(sqlsrv_errors(), true));
                    }

                    // Array para almacenar los resultados pivotados
                    $muestras = [];

                    // Procesar resultados
                    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                        $idMuestra = $row['IdMuestra'];
                        if (!isset($muestras[$idMuestra])) {
                            $muestras[$idMuestra] = [
                              'IdMuestra' => $row['IdMuestra'],
                              'Calificacion' => $row['Calificacion'],
                                'Material' => $row['Material'],
                                'Operario' => $row['Operario'],
                                'Analista' => $row['Analista'],
                                'EstatusAnalisis' => $row['EstatusAnalisis'],
                                'Comentarios' => $row['Comentarios'],
                                'FechaRegistro' => $row['FechaRegistro']->format('d-m-Y'),
                                'FechaAnalisis' => isset($row['FechaAnalisis']) ? $row['FechaAnalisis']->format('d-m-Y') : ''
                            ];
                        }
                        $muestras[$idMuestra][$elementos[$row['IdElemento'] - 1]] = $row['Valor'];
                    }

                    $index = 1;
                    foreach ($muestras as $muestra) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($muestra['IdMuestra']) . " ";
                        echo "<button type=\"button\" class=\"btn btn-outline-danger btn-sm btn-rechazar-muestra\" data-id-muestra=\"" . htmlspecialchars($muestra['IdMuestra']) . "\" data-material=\"" . htmlspecialchars($muestra['Material']) . "\" title=\"Rechazar muestra\"><i class=\"fa-solid fa-x\"></i></button>";
                        echo "</td>";
                        echo "<td>{$muestra['Calificacion']}</td>";
                        echo "<td>{$muestra['Material']}</td>";
                        echo "<td>{$muestra['Operario']}</td>";
                        echo "<td>{$muestra['Analista']}</td>";
                        echo "<td>{$muestra['EstatusAnalisis']}</td>";
                        echo "<td>" . htmlspecialchars($muestra['Comentarios']) . "</td>";
                        echo "<td>{$muestra['FechaRegistro']}</td>";
                        echo "<td>{$muestra['FechaAnalisis']}</td>";
                        foreach ($elementos as $elemento) {
                            echo "<td>" . (isset($muestra[$elemento]) ? $muestra[$elemento] : '') . "</td>";
                        }
                        echo "</tr>";
                        $index++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

<script>

function exportToCSV() {
    const table = $('#example').DataTable();
    
    const headers = [];
    $(table.table().header()).find('th').each(function() {
        headers.push('"' + $(this).text().trim().replace(/"/g, '""') + '"');
    });
    
    let csvContent = headers.join(',') + '\n';
    
    const nodes = table.rows({ search: 'applied' }).nodes();
    for (let i = 0; i < nodes.length; i++) {
        const rowData = [];
        $(nodes[i]).find('td').each(function() {
            let text = $(this).text().trim();
            rowData.push('"' + text.replace(/"/g, '""') + '"');
        });
        csvContent += rowData.join(',') + '\n';
    }
    
    const blob = new Blob(["\uFEFF" + csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    if (link.download !== undefined) {
        const url = URL.createObjectURL(blob);
        link.setAttribute("href", url);
        link.setAttribute("download", "Reporte_Insumos_All.csv");
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

function exportToPDF() {
    const { jsPDF } = window.jspdf;
    const table = $('#example').DataTable();
    
    const doc = new jsPDF('l', 'mm', 'a4');
    doc.text('Muestras y Análisis (ALL)', 14, 10);
    
    const headers = [];
    $(table.table().header()).find('th').each(function() {
        headers.push($(this).text().trim());
    });
    
    const pdfData = [];
    const nodes = table.rows({ search: 'applied' }).nodes();
    for (let i = 0; i < nodes.length; i++) {
        const rowArray = [];
        $(nodes[i]).find('td').each(function() {
            rowArray.push($(this).text().trim());
        });
        pdfData.push(rowArray);
    }
    
    doc.autoTable({
        head: [headers],
        body: pdfData,
        startY: 15,
        styles: { fontSize: 5 },
        headStyles: { fillColor: [41, 128, 185] },
        tableWidth: 'auto'
    });
    
    doc.save('Reporte_Insumos_All.pdf');
}

function printTable() {
    const table = $('#example').DataTable();
    
    const headers = [];
    $(table.table().header()).find('th').each(function() {
        headers.push($(this).text().trim());
    });
    
    let printWindow = window.open('', '_blank');
    let html = '<html><head><title>Imprimir Tabla</title>';
    html += '<style>';
    html += 'body { font-family: Arial, sans-serif; font-size: 10px; }';
    html += 'table { width: 100%; border-collapse: collapse; margin-top: 20px; }';
    html += 'th, td { border: 1px solid #ddd; padding: 4px; text-align: center; }';
    html += 'th { background-color: #f2f2f2; font-weight: bold; }';
    html += 'h2 { text-align: center; }';
    html += '</style></head><body>';
    
    html += '<h2>Reporte Muestras y Análisis (ALL)</h2>';
    html += '<table><thead><tr>';
    
    headers.forEach(h => {
        html += '<th>' + h + '</th>';
    });
    html += '</tr></thead><tbody>';
    
    const nodes = table.rows({ search: 'applied' }).nodes();
    for (let i = 0; i < nodes.length; i++) {
        html += '<tr>';
        $(nodes[i]).find('td').each(function() {
            html += '<td>' + $(this).text().trim() + '</td>';
        });
        html += '</tr>';
    }
    
    html += '</tbody></table></body></html>';
    
    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
    
    setTimeout(function() {
        printWindow.print();
        printWindow.close();
    }, 250);
}
</script>
