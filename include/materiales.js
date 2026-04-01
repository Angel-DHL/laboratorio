
    function ocultarElementosPorMaterial(materialAct) {
        // Mapeo de materiales a elementos visibles
        const elementosPorMaterial = {
            '1': [11, 4, 12, 2, 13],
            '2': [1],
            '3': [1],
            '4': [13,16],
            '5': [17,16,13,18,7],
            '6': [19,16,11,13,18,7,1],
            '7': [19,16,11,13,18,7,1],
            '8': [20,16],
            '9': [21,11,13,16,7,22,4,1],
            '10': [13,11],
            '11': [13,11],
            '12': [23,11,13,18],
            '13': [24,11,13,16,7,18,1],
            '14': [25,26,27,31],
            '15': [48,29,28,7,30],
            '16': [28,29,7,30,1],
            '17': [32,48,30,40,7,29],
            '18': [32,29,7,30,1],
            '19': [20,13],
            '20': [2,3,4,5,6,7,8,9,10,16],
            '21': [2,3,4,7,8,10,12,13,16,17,18,20,23,24,36,37,38,39,40],
            '22': [41,42,43,6,43,44,14,45,16,7,46],
            '23': [10,17,35,36,37,39,34,18,20,47],
            '24': [16]
        };

        // Verificar si el material existe en el mapeo
        if (!elementosPorMaterial.hasOwnProperty(materialAct)) {
            console.warn(`Material ${materialAct} no definido en el mapeo de elementos`);
            // Opción 1: Mostrar todos los campos
            // for (let i = 1; i <= 48; i++) {
            //     const element = document.getElementById(i.toString());
            //     if (element) element.classList.remove('hidden');
            // }
            // Opción 2: Ocultar todos los campos
            return;
        }

        // Ocultar todos los elementos primero
        for (let i = 1; i <= 48; i++) {
            const element = document.getElementById(i.toString());
            if (element) element.classList.add('hidden');
        }

        // Mostrar elementos correspondientes al material
        const elementosAMostrar = elementosPorMaterial[materialAct];
        elementosAMostrar.forEach(id => {
            const element = document.getElementById(id.toString());
            if (element) element.classList.remove('hidden');
        });
    }

    // Ejecutar al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        const materialAct = '<?php print($Material_Act); ?>';
        if (materialAct) {
            ocultarElementosPorMaterial(materialAct);
        } else {
            console.error('No se recibió el material activo');
        }
    });