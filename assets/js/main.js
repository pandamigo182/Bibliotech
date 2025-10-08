/**
 * BIBLIOTECH - JavaScript principal
 * @author Edwin Juárez
 * @version 1.0
 */

// Esperar a que el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
    
    // Inicializar componentes
    inicializarNavegacion();
    inicializarFormularios();
    inicializarEfectosUmbreon();
    
    console.log('🌙 Bibliotech cargado - Umbreon está listo!');
});

/**
 * Inicializar navegación activa
 */
function inicializarNavegacion() {
    const enlaces = document.querySelectorAll('.nav-link');
    const rutaActual = window.location.pathname;
    
    enlaces.forEach(enlace => {
        if (enlace.getAttribute('href') === rutaActual) {
            enlace.classList.add('active');
        }
    });
}

/**
 * Mejorar formularios con validación
 */
function inicializarFormularios() {
    const formularios = document.querySelectorAll('form');
    
    formularios.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validarFormulario(this)) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Validar formulario básico
 */
function validarFormulario(form) {
    const camposRequeridos = form.querySelectorAll('[required]');
    let valido = true;
    
    camposRequeridos.forEach(campo => {
        if (!campo.value.trim()) {
            mostrarError(campo, 'Este campo es requerido');
            valido = false;
        } else {
            limpiarError(campo);
        }
    });
    
    return valido;
}

/**
 * Mostrar error en campo
 */
function mostrarError(campo, mensaje) {
    campo.style.borderColor = 'var(--umbreon-error)';
    
    // Remover mensaje anterior si existe
    const errorAnterior = campo.parentNode.querySelector('.error-message');
    if (errorAnterior) {
        errorAnterior.remove();
    }
    
    // Crear nuevo mensaje de error
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.style.color = 'var(--umbreon-error)';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '0.25rem';
    errorDiv.textContent = mensaje;
    
    campo.parentNode.appendChild(errorDiv);
}

/**
 * Limpiar error de campo
 */
function limpiarError(campo) {
    campo.style.borderColor = 'var(--umbreon-border)';
    
    const errorMessage = campo.parentNode.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
}

/**
 * Efectos especiales de Umbreon
 */
function inicializarEfectosUmbreon() {
    // Efecto glow en hover para tarjetas
    const tarjetas = document.querySelectorAll('.card');
    
    tarjetas.forEach(tarjeta => {
        tarjeta.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 8px 25px var(--umbreon-shadow)';
        });
        
        tarjeta.addEventListener('mouseleave', function() {
            this.style.boxShadow = '0 4px 15px rgba(0, 0, 0, 0.3)';
        });
    });
    
    // Animación del icono Umbreon
    const umbreonIcon = document.querySelector('.umbreon-icon');
    if (umbreonIcon) {
        umbreonIcon.addEventListener('click', function() {
            this.style.animation = 'glow 0.5s ease-in-out';
            setTimeout(() => {
                this.style.animation = '';
            }, 500);
        });
    }
}

/**
 * Mostrar notificación
 */
function mostrarNotificacion(mensaje, tipo = 'info') {
    const notificacion = document.createElement('div');
    notificacion.className = `alert alert-${tipo}`;
    notificacion.textContent = mensaje;
    notificacion.style.position = 'fixed';
    notificacion.style.top = '20px';
    notificacion.style.right = '20px';
    notificacion.style.zIndex = '9999';
    notificacion.style.minWidth = '300px';
    
    document.body.appendChild(notificacion);
    
    // Remover después de 5 segundos
    setTimeout(() => {
        notificacion.remove();
    }, 5000);
}

/**
 * Confirmar acción
 */
function confirmarAccion(mensaje, callback) {
    if (confirm(mensaje)) {
        callback();
    }
}

/**
 * Formatear fecha
 */
function formatearFecha(fecha) {
    const opciones = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    return new Date(fecha).toLocaleDateString('es-ES', opciones);
}