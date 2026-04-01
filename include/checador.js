const input = document.getElementById('escaneo');
const status = document.getElementById('status');
const tbody = document.querySelector('#tablaUltimos tbody');
const currentDateTime = document.getElementById('currentDateTime');

// Función para actualizar fecha y hora
function updateDateTime() {
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZone: 'America/Mexico_City'
    };
    currentDateTime.textContent = now.toLocaleDateString('es-MX', options);
}

// Función para actualizar el estado
function updateStatus(type, message) {
    status.className = '';
    status.innerHTML = '';

    const statusConfig = {
        waiting: { icon: 'fa-qrcode', class: 'status-waiting' },
        success: { icon: 'fa-check-circle', class: 'status-ok' },
        error: { icon: 'fa-exclamation-circle', class: 'status-fail' },
        scanning: { icon: 'fa-spinner fa-pulse', class: 'status-scanning' }
    };

    const config = statusConfig[type] || statusConfig.waiting;
    status.className = config.class;
    status.innerHTML = `<i class="fas ${config.icon}"></i> <span>${message}</span>`;
}

// Función para extraer idMuestra desde QR
function parseQRContent(qrValue) {
    const idMuestra = decodeURIComponent(qrValue.trim());

    if (!idMuestra) {
        throw new Error('El QR no contiene un ID válido');
    }

    // Validación adicional si es necesario (ejemplo: debe ser numérico)
    if (!/^\d+$/.test(idMuestra)) {
        throw new Error('El ID de muestra debe contener solo números');
    }

    return { idMuestra };
}

// Función para cargar los últimos registros
function cargarUltimos() {
    fetch('actualizar-recibo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'fetchOnly=1'
    })
        .then(response => {
            if (!response.ok) throw new Error('Error al conectar con el servidor');
            return response.json();
        })
        .then(data => {
            if (data.status === 'ok') {
                renderTabla(data.data);
            } else {
                throw new Error(data.msg || 'Error en los datos recibidos');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            updateStatus('error', error.message);
        });
}

// Función para renderizar la tabla
function renderTabla(data) {
    tbody.innerHTML = '';

    if (!data || data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" style="text-align: center;">No hay registros recientes</td>
            </tr>
        `;
        return;
    }

    data.forEach(item => {
        const horas = Math.floor(item.Minutos / 60);
        const minutos = item.Minutos % 60;
        const tiempo = `${horas > 0 ? horas + 'h ' : ''}${minutos}m`;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${item.IdMuestra}</td>
            <td>${item.Material}</td>
            <td>${item.FechaRegistro}</td>
            <td>${item.FechaRecibo}</td>
            <td>${tiempo}</td>
        `;
        tbody.appendChild(tr);
    });
}

// Evento para escanear QR
input.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        const qrValue = input.value.trim();
        if (!qrValue) {
            updateStatus('error', 'Por favor escanee un código QR');
            return;
        }

        updateStatus('scanning', 'Validando código QR...');

        setTimeout(() => {
            try {
                const { idMuestra } = parseQRContent(qrValue);

                fetch('actualizar-recibo.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `idMuestra=${encodeURIComponent(idMuestra)}`
                })
                    .then(response => {
                        if (!response.ok) throw new Error('Error del servidor');
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'ok') {
                            updateStatus('success', 'Muestra registrada exitosamente');
                            renderTabla(data.data);
                        } else {
                            throw new Error(data.msg || 'Error al procesar');
                        }
                    })
                    .catch(error => {
                        throw error;
                    });
            } catch (error) {
                updateStatus('error', error.message);
            } finally {
                input.value = '';
                input.focus();
            }
        }, 300);
    }
});

// Inicialización
document.addEventListener('DOMContentLoaded', () => {
    updateDateTime();
    setInterval(updateDateTime, 1000);
    
    updateStatus('waiting', 'Listo para escanear códigos QR');
    input.focus();
    cargarUltimos();

    document.addEventListener('click', () => input.focus());
});

// Actualizar tabla cada 30 segundos
setInterval(cargarUltimos, 30000);




// Configuración del auto-refresh
function setupAutoRefresh() {
    const refreshInterval = 5 * 60 * 1000; // 5 minutos en milisegundos
    let refreshTimer;
    let isUserActive = true;
    const activityTimeout = 30000; // 30 segundos de inactividad

    // Función para recargar la página
    function reloadPage() {
        if (isUserActive) {
            console.log('Recargando página...');
            window.location.reload();
        } else {
            console.log('Recarga pospuesta - usuario inactivo');
            // Reintentar en 1 minuto si el usuario está inactivo
            setTimeout(reloadPage, 60000);
        }
    }

    // Detectar actividad del usuario
    function resetActivityTimer() {
        isUserActive = true;
        clearTimeout(userActivityTimer);
        userActivityTimer = setTimeout(() => {
            isUserActive = false;
            console.log('Usuario inactivo - posponiendo recarga');
        }, activityTimeout);
    }

    // Iniciar temporizadores
    function startTimers() {
        refreshTimer = setTimeout(reloadPage, refreshInterval);
        resetActivityTimer();
    }

    // Eventos para detectar actividad
    let userActivityTimer;
    const activityEvents = ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'];
    
    activityEvents.forEach(event => {
        window.addEventListener(event, resetActivityTimer);
    });

    // Mostrar notificación antes de recargar
    function showRefreshNotification() {
        const notification = document.createElement('div');
        notification.style.position = 'fixed';
        notification.style.bottom = '20px';
        notification.style.right = '20px';
        notification.style.backgroundColor = '#333';
        notification.style.color = '#fff';
        notification.style.padding = '10px 20px';
        notification.style.borderRadius = '5px';
        notification.style.zIndex = '1000';
        notification.style.boxShadow = '0 2px 10px rgba(0,0,0,0.2)';
        notification.textContent = 'La página se recargará en 30 segundos...';
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 30000);
    }

    // Iniciar el sistema
    startTimers();

    // Opcional: Mostrar notificación 30 segundos antes de recargar
    setInterval(() => {
        showRefreshNotification();
    }, refreshInterval - 30000);

    console.log(`Auto-refresh configurado cada ${refreshInterval/60000} minutos`);
}

// Iniciar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', setupAutoRefresh);
