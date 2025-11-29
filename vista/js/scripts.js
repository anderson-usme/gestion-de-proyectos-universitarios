
// Funciones globales para manejo de modales
function mostrarFormulario(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Enfocar el primer campo del formulario
        const firstInput = modal.querySelector('input, select, textarea');
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 100);
        }
    }
}

function ocultarFormulario(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Cerrar modal al hacer clic fuera o presionar ESC
document.addEventListener('DOMContentLoaded', function() {
    // Cerrar modal al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('form-modal')) {
            e.target.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });

    // Cerrar modal con tecla ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.form-modal');
            modals.forEach(modal => {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            });
        }
    });

    // Auto-ocultar mensajes de alerta después de 5 segundos
    autoOcultarAlertas();
    
    // Inicializar dropdowns
    inicializarDropdowns();
});

// ===== DROPDOWNS - FUNCIONALIDAD AGREGADA =====
function inicializarDropdowns() {
    console.log('🔄 Inicializando dropdowns...');
    
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const menu = dropdown.querySelector('.dropdown-menu');
        
        if (!menu) return;
        
        // Ocultar inicialmente
        menu.style.display = 'none';
        menu.style.opacity = '0';
        menu.style.visibility = 'hidden';
        menu.style.transition = 'all 0.3s ease';
        
        // Mostrar al hover
        dropdown.addEventListener('mouseenter', function(e) {
            console.log('📂 Mostrando dropdown');
            menu.style.display = 'block';
            setTimeout(() => {
                menu.style.opacity = '1';
                menu.style.visibility = 'visible';
            }, 10);
            e.stopPropagation();
        });
        
        // Ocultar al salir
        dropdown.addEventListener('mouseleave', function(e) {
            console.log('📂 Ocultando dropdown');
            menu.style.opacity = '0';
            menu.style.visibility = 'hidden';
            setTimeout(() => {
                menu.style.display = 'none';
            }, 300);
            e.stopPropagation();
        });
        
        // Prevenir que el dropdown se cierre al hacer clic dentro
        menu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
}

// Mensajes de éxito/error
function mostrarMensaje(mensaje, tipo = 'success') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${tipo}`;
    alert.innerHTML = `
        <span>${mensaje}</span>
        <button type="button" class="alert-close" onclick="this.parentElement.remove()">&times;</button>
    `;
    
    const main = document.querySelector('main');
    if (main) {
        // Insertar después del h2 o al principio del main
        const h2 = main.querySelector('h2');
        if (h2) {
            h2.parentNode.insertBefore(alert, h2.nextSibling);
        } else {
            main.insertBefore(alert, main.firstChild);
        }
    }
    
    // Auto-remover después de 5 segundos
    setTimeout(() => {
        if (alert.parentNode) {
            alert.remove();
        }
    }, 5000);
}

// Auto-ocultar alertas existentes
function autoOcultarAlertas() {
    const alertas = document.querySelectorAll('.alert');
    alertas.forEach(alerta => {
        setTimeout(() => {
            if (alerta.parentNode) {
                alerta.remove();
            }
        }, 5000);
    });
}

// Validación de formularios
function validarFormulario(form) {
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let valido = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            marcarInvalido(input, 'Este campo es requerido');
            valido = false;
        } else {
            marcarValido(input);
        }
    });

    // Validación específica para emails
    const emailInputs = form.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        if (input.value && !validarEmail(input.value)) {
            marcarInvalido(input, 'Formato de email inválido');
            valido = false;
        }
    });

    // Validación de fechas
    const fechaInicio = form.querySelector('input[name="fecha_inicio"]');
    const fechaFin = form.querySelector('input[name="fecha_fin_prevista"]');
    if (fechaInicio && fechaFin && fechaInicio.value && fechaFin.value) {
        if (new Date(fechaInicio.value) > new Date(fechaFin.value)) {
            marcarInvalido(fechaFin, 'La fecha fin debe ser posterior a la fecha inicio');
            valido = false;
        }
    }

    return valido;
}

// Funciones auxiliares de validación
function marcarInvalido(input, mensaje) {
    input.style.borderColor = 'var(--danger-color)';
    input.title = mensaje;
    
    // Remover mensaje de error anterior
    const errorExistente = input.parentNode.querySelector('.error-message');
    if (errorExistente) {
        errorExistente.remove();
    }
    
    // Agregar mensaje de error
    const errorMsg = document.createElement('div');
    errorMsg.className = 'error-message';
    errorMsg.style.color = 'var(--danger-color)';
    errorMsg.style.fontSize = '0.8rem';
    errorMsg.style.marginTop = '0.25rem';
    errorMsg.textContent = mensaje;
    input.parentNode.appendChild(errorMsg);
}

function marcarValido(input) {
    input.style.borderColor = '';
    input.title = '';
    
    // Remover mensaje de error
    const errorExistente = input.parentNode.querySelector('.error-message');
    if (errorExistente) {
        errorExistente.remove();
    }
}

function validarEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Confirmación antes de eliminar
function confirmarEliminacion(mensaje = '¿Está seguro que desea eliminar este registro?') {
    return confirm(mensaje);
}

// Cargar datos via AJAX
async function cargarDatos(url, options = {}) {
    try {
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        });
        
        if (!response.ok) {
            throw new Error(`Error ${response.status}: ${response.statusText}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('Error cargando datos:', error);
        mostrarMensaje('Error al cargar los datos: ' + error.message, 'error');
        return null;
    }
}

// Enviar datos via AJAX
async function enviarDatos(url, datos, options = {}) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                ...options.headers
            },
            body: new URLSearchParams(datos),
            ...options
        });
        
        if (!response.ok) {
            throw new Error(`Error ${response.status}: ${response.statusText}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('Error enviando datos:', error);
        mostrarMensaje('Error al enviar los datos: ' + error.message, 'error');
        return null;
    }
}

// Formatear moneda
function formatearMoneda(monto) {
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 2
    }).format(monto);
}

// Formatear fecha
function formatearFecha(fecha, incluirHora = false) {
    const opciones = { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit' 
    };
    
    if (incluirHora) {
        opciones.hour = '2-digit';
        opciones.minute = '2-digit';
    }
    
    return new Date(fecha + 'T00:00:00').toLocaleDateString('es-CO', opciones);
}

// Manejo de filtros en tiempo real
function inicializarFiltros() {
    const filtros = document.querySelectorAll('input[data-filtro]');
    filtros.forEach(filtro => {
        filtro.addEventListener('input', function() {
            filtrarTabla(this.value, this.getAttribute('data-filtro'));
        });
    });
}

function filtrarTabla(texto, columna) {
    const tabla = document.querySelector('.table-container table');
    if (!tabla) return;
    
    const filas = tabla.querySelectorAll('tbody tr');
    const indiceColumna = Array.from(tabla.querySelectorAll('thead th')).findIndex(th => 
        th.textContent.trim().toLowerCase() === columna.toLowerCase()
    );
    
    filas.forEach(fila => {
        const celda = indiceColumna >= 0 ? fila.cells[indiceColumna] : fila;
        const textoCelda = celda.textContent.toLowerCase();
        const coincide = textoCelda.includes(texto.toLowerCase());
        fila.style.display = coincide ? '' : 'none';
    });
}

// Manejo de ordenamiento de tablas
function inicializarOrdenamiento() {
    const encabezados = document.querySelectorAll('th[data-ordenable]');
    encabezados.forEach(encabezado => {
        encabezado.style.cursor = 'pointer';
        encabezado.addEventListener('click', function() {
            ordenarTabla(this.cellIndex, this.getAttribute('data-ordenable'));
        });
    });
}

function ordenarTabla(indiceColumna, tipo = 'texto') {
    const tabla = document.querySelector('.table-container table');
    if (!tabla) return;
    
    const tbody = tabla.querySelector('tbody');
    const filas = Array.from(tbody.querySelectorAll('tr'));
    const direccion = tabla.getAttribute('data-orden-direccion') === 'asc' ? 'desc' : 'asc';
    
    filas.sort((a, b) => {
        let valorA = a.cells[indiceColumna].textContent.trim();
        let valorB = b.cells[indiceColumna].textContent.trim();
        
        if (tipo === 'numero') {
            valorA = parseFloat(valorA.replace(/[^\d.-]/g, '')) || 0;
            valorB = parseFloat(valorB.replace(/[^\d.-]/g, '')) || 0;
        } else if (tipo === 'fecha') {
            valorA = new Date(valorA);
            valorB = new Date(valorB);
        } else {
            valorA = valorA.toLowerCase();
            valorB = valorB.toLowerCase();
        }
        
        if (direccion === 'asc') {
            return valorA > valorB ? 1 : -1;
        } else {
            return valorA < valorB ? 1 : -1;
        }
    });
    
    // Remover filas existentes
    while (tbody.firstChild) {
        tbody.removeChild(tbody.firstChild);
    }
    
    // Agregar filas ordenadas
    filas.forEach(fila => tbody.appendChild(fila));
    
    // Actualizar indicador de ordenamiento
    tabla.setAttribute('data-orden-direccion', direccion);
    
    // Remover indicadores anteriores
    document.querySelectorAll('.orden-indicador').forEach(ind => ind.remove());
    
    // Agregar nuevo indicador
    const encabezado = tabla.querySelector(`th:nth-child(${indiceColumna + 1})`);
    const indicador = document.createElement('span');
    indicador.className = 'orden-indicador';
    indicador.textContent = direccion === 'asc' ? ' ↑' : ' ↓';
    indicador.style.marginLeft = '5px';
    encabezado.appendChild(indicador);
}

// Funciones para progreso y estados
function actualizarProgreso(elementoId, porcentaje) {
    const elemento = document.getElementById(elementoId);
    if (elemento) {
        elemento.style.width = porcentaje + '%';
        elemento.textContent = porcentaje + '%';
        
        // Cambiar color según el porcentaje
        if (porcentaje < 25) {
            elemento.style.backgroundColor = 'var(--danger-color)';
        } else if (porcentaje < 75) {
            elemento.style.backgroundColor = 'var(--warning-color)';
        } else {
            elemento.style.backgroundColor = 'var(--success-color)';
        }
    }
}

function actualizarEstado(elementoId, estado) {
    const elemento = document.getElementById(elementoId);
    if (elemento) {
        elemento.className = 'estado-badge estado-' + estado.toLowerCase();
        elemento.textContent = estado;
    }
}

// Utilidades para formularios
function limpiarFormulario(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.reset();
        
        // Limpiar mensajes de error
        form.querySelectorAll('.error-message').forEach(msg => msg.remove());
        form.querySelectorAll('input, select, textarea').forEach(input => {
            input.style.borderColor = '';
            input.title = '';
        });
    }
}

function cargarSelect(url, selectId, valorCampo = 'id', textoCampo = 'nombre') {
    cargarDatos(url).then(datos => {
        if (datos && Array.isArray(datos)) {
            const select = document.getElementById(selectId);
            if (select) {
                // Limpiar opciones existentes (excepto la primera)
                while (select.options.length > 1) {
                    select.remove(1);
                }
                
                // Agregar nuevas opciones
                datos.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item[valorCampo];
                    option.textContent = item[textoCampo];
                    select.appendChild(option);
                });
            }
        }
    });
}

// Manejo de pestañas/tabs
function mostrarTab(tabId) {
    // Ocultar todos los contenidos de pestañas
    document.querySelectorAll('.tab-content').forEach(content => {
        content.style.display = 'none';
    });
    
    // Remover clase activa de todas las pestañas
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active');
    });
    
    // Mostrar contenido de la pestaña seleccionada
    const tabContent = document.getElementById(tabId + '-content');
    if (tabContent) {
        tabContent.style.display = 'block';
    }
    
    // Activar botón de la pestaña
    const tabButton = document.querySelector(`[onclick="mostrarTab('${tabId}')"]`);
    if (tabButton) {
        tabButton.classList.add('active');
    }
}

// Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    inicializarFiltros();
    inicializarOrdenamiento();
    inicializarDropdowns(); // ← DROPDOWNS INICIALIZADOS
    
    // Agregar estilos para elementos dinámicos
    const style = document.createElement('style');
    style.textContent = `
        .alert-close {
            float: right;
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0;
            margin-left: 1rem;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .tab-button.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .orden-indicador {
            font-weight: bold;
        }
        
        /* Estilos para dropdowns */
        .dropdown-menu {
            transition: all 0.3s ease !important;
        }
    `;
    document.head.appendChild(style);
});

// También inicializar dropdowns después de un tiempo por si hay carga dinámica
setTimeout(inicializarDropdowns, 500);

// Re-inicializar si se agregan dropdowns dinámicamente
const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.addedNodes.length) {
            setTimeout(inicializarDropdowns, 100);
        }
    });
});

observer.observe(document.body, {
    childList: true,
    subtree: true
});

// Exportar funciones para uso global
window.mostrarFormulario = mostrarFormulario;
window.ocultarFormulario = ocultarFormulario;
window.mostrarMensaje = mostrarMensaje;
window.validarFormulario = validarFormulario;
window.confirmarEliminacion = confirmarEliminacion;
window.cargarDatos = cargarDatos;
window.enviarDatos = enviarDatos;
window.formatearMoneda = formatearMoneda;
window.formatearFecha = formatearFecha;
window.mostrarTab = mostrarTab;
window.inicializarDropdowns = inicializarDropdowns; // ← EXPORTADA