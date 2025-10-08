<?php
/**
 * Vista para crear nuevo préstamo
 * @author Edwin Juárez
 */

$titulo = "Nuevo Préstamo";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>➕ Crear Nuevo Préstamo</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Registra un nuevo préstamo de libro a un usuario
                </p>
            </div>
            
            <form method="POST" action="<?php echo url('prestamos/crear'); ?>">
                <!-- Selección de libro -->
                <div class="form-group">
                    <label class="form-label">📚 Libro a Prestar *</label>
                    <select name="libro_id" class="form-control" required onchange="actualizarInfoLibro()">
                        <option value="">Selecciona un libro disponible...</option>
                        <?php if (isset($libros)): ?>
                            <?php foreach ($libros as $libro): ?>
                                <option value="<?php echo $libro['id']; ?>" 
                                        data-titulo="<?php echo htmlspecialchars($libro['titulo']); ?>"
                                        data-autor="<?php echo htmlspecialchars($libro['autor_nombre'] ?? 'Autor desconocido'); ?>"
                                        data-isbn="<?php echo htmlspecialchars($libro['isbn'] ?? ''); ?>"
                                        <?php echo ($_POST['libro_id'] ?? '') == $libro['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($libro['titulo']); ?>
                                    <?php if (!empty($libro['autor_nombre'])): ?>
                                        - <?php echo htmlspecialchars($libro['autor_nombre']); ?>
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small style="color: var(--umbreon-text-muted);">
                        Solo se muestran libros con estado "disponible"
                    </small>
                </div>
                
                <!-- Información del libro seleccionado -->
                <div id="info-libro" style="display: none; background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <h4 style="color: var(--umbreon-accent); margin-bottom: 0.5rem;">📖 Información del Libro</h4>
                    <div class="row">
                        <div class="col-6">
                            <p><strong>Título:</strong> <span id="libro-titulo">-</span></p>
                            <p><strong>Autor:</strong> <span id="libro-autor">-</span></p>
                        </div>
                        <div class="col-6">
                            <p><strong>ISBN:</strong> <span id="libro-isbn">-</span></p>
                            <p><strong>Estado:</strong> <span style="color: var(--umbreon-success);">✅ Disponible</span></p>
                        </div>
                    </div>
                </div>
                
                <!-- Selección de usuario -->
                <div class="form-group">
                    <label class="form-label">👤 Usuario *</label>
                    <select name="usuario_id" class="form-control" required onchange="actualizarInfoUsuario()">
                        <option value="">Selecciona un usuario...</option>
                        <?php if (isset($usuarios)): ?>
                            <?php foreach ($usuarios as $usuario): ?>
                                <option value="<?php echo $usuario['id']; ?>"
                                        data-nombre="<?php echo htmlspecialchars($usuario['nombre'] . ' ' . ($usuario['apellidos'] ?? '')); ?>"
                                        data-email="<?php echo htmlspecialchars($usuario['email']); ?>"
                                        data-tipo="<?php echo htmlspecialchars($usuario['tipo'] ?? 'usuario'); ?>"
                                        <?php echo ($_POST['usuario_id'] ?? '') == $usuario['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($usuario['nombre'] . ' ' . ($usuario['apellidos'] ?? '')); ?>
                                    (<?php echo htmlspecialchars($usuario['email']); ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small style="color: var(--umbreon-text-muted);">
                        Solo se muestran usuarios con estado "activo"
                    </small>
                </div>
                
                <!-- Información del usuario seleccionado -->
                <div id="info-usuario" style="display: none; background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <h4 style="color: var(--umbreon-glow); margin-bottom: 0.5rem;">👤 Información del Usuario</h4>
                    <div class="row">
                        <div class="col-6">
                            <p><strong>Nombre:</strong> <span id="usuario-nombre">-</span></p>
                            <p><strong>Email:</strong> <span id="usuario-email">-</span></p>
                        </div>
                        <div class="col-6">
                            <p><strong>Tipo:</strong> <span id="usuario-tipo">-</span></p>
                            <p><strong>Estado:</strong> <span style="color: var(--umbreon-success);">✅ Activo</span></p>
                        </div>
                    </div>
                </div>
                
                <!-- Fechas del préstamo -->
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">📅 Fecha de Inicio *</label>
                            <input type="date" name="fecha_inicio" class="form-control" required
                                   value="<?php echo $_POST['fecha_inicio'] ?? date('Y-m-d'); ?>"
                                   min="<?php echo date('Y-m-d'); ?>"
                                   onchange="calcularFechaLimite()">
                            <small style="color: var(--umbreon-text-muted);">
                                Fecha en que se entrega el libro
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">⏰ Fecha Límite *</label>
                            <input type="date" name="fecha_limite" class="form-control" required
                                   value="<?php echo $_POST['fecha_limite'] ?? ''; ?>"
                                   min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                            <small style="color: var(--umbreon-text-muted);">
                                Fecha máxima para devolver el libro
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Configuración del préstamo -->
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">📊 Duración del Préstamo</label>
                            <select onchange="aplicarDuracion()" class="form-control">
                                <option value="7">1 semana (7 días)</option>
                                <option value="14" selected>2 semanas (14 días) - Estándar</option>
                                <option value="21">3 semanas (21 días)</option>
                                <option value="30">1 mes (30 días)</option>
                                <option value="custom">Personalizado</option>
                            </select>
                            <small style="color: var(--umbreon-text-muted);">
                                Duración estándar recomendada: 14 días
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🔄 Renovaciones Permitidas</label>
                            <select name="max_renovaciones" class="form-control">
                                <option value="0">Sin renovaciones</option>
                                <option value="1">1 renovación</option>
                                <option value="2" selected>2 renovaciones (estándar)</option>
                                <option value="3">3 renovaciones</option>
                            </select>
                            <small style="color: var(--umbreon-text-muted);">
                                Número máximo de veces que se puede renovar
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Observaciones -->
                <div class="form-group">
                    <label class="form-label">📝 Observaciones</label>
                    <textarea name="observaciones" class="form-control" rows="3"
                              placeholder="Observaciones adicionales sobre el préstamo (opcional)"><?php echo htmlspecialchars($_POST['observaciones'] ?? ''); ?></textarea>
                </div>
                
                <!-- Resumen del préstamo -->
                <div class="alert alert-info">
                    <strong>📋 Resumen del Préstamo:</strong><br>
                    • <strong>Libro:</strong> <span id="resumen-libro">Selecciona un libro</span><br>
                    • <strong>Usuario:</strong> <span id="resumen-usuario">Selecciona un usuario</span><br>
                    • <strong>Duración:</strong> <span id="resumen-duracion">14 días (estándar)</span><br>
                    • <strong>Multa por día de retraso:</strong> $1.00<br>
                    • <strong>Estado inicial:</strong> Activo
                </div>
                
                <!-- Términos y condiciones -->
                <div class="form-group">
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; border-left: 4px solid var(--umbreon-warning);">
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="aceptar_terminos" required>
                            <span>Confirmo que el usuario acepta los términos del préstamo</span>
                        </label>
                        <small style="color: var(--umbreon-text-muted); display: block; margin-top: 0.5rem;">
                            • Devolver el libro en la fecha límite establecida<br>
                            • Cuidar el libro y mantenerlo en buen estado<br>
                            • Pagar multa de $1.00 por cada día de retraso<br>
                            • Notificar cualquier daño o pérdida del libro
                        </small>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-success" style="margin: 0.5rem;">
                            ✅ Crear Préstamo
                        </button>
                        <a href="<?php echo url('prestamos'); ?>" class="btn btn-outline" style="margin: 0.5rem;">
                            ❌ Cancelar
                        </a>
                        <button type="button" onclick="limpiarFormulario()" class="btn btn-secondary" style="margin: 0.5rem;">
                            🔄 Limpiar Formulario
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar con información -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h3>💡 Información del Préstamo</h3>
            </div>
            
            <div class="alert alert-info">
                <strong>📋 Proceso de Préstamo:</strong><br>
                1. Seleccionar libro disponible<br>
                2. Elegir usuario activo<br>
                3. Establecer fechas<br>
                4. Confirmar términos<br>
                5. Crear préstamo
            </div>
            
            <div class="alert alert-success">
                <strong>⏰ Duración Estándar:</strong><br>
                14 días con hasta 2 renovaciones de 14 días cada una
            </div>
            
            <div class="alert alert-warning">
                <strong>💰 Política de Multas:</strong><br>
                $1.00 por cada día de retraso en la devolución
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>📊 Estadísticas Rápidas</h3>
            </div>
            
            <div style="text-align: center;">
                <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <div style="font-size: 1.5rem; color: var(--umbreon-success); font-weight: bold;">
                        <?php echo isset($libros) ? count($libros) : 0; ?>
                    </div>
                    <small style="color: var(--umbreon-text-muted);">Libros Disponibles</small>
                </div>
                
                <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px;">
                    <div style="font-size: 1.5rem; color: var(--umbreon-glow); font-weight: bold;">
                        <?php echo isset($usuarios) ? count($usuarios) : 0; ?>
                    </div>
                    <small style="color: var(--umbreon-text-muted);">Usuarios Activos</small>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "Cada préstamo es el comienzo de una nueva aventura literaria."
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Mensajes de error -->
<?php if (isset($_SESSION['mensaje_error'])): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($_SESSION['mensaje_error']); ?>
    </div>
    <?php unset($_SESSION['mensaje_error']); ?>
<?php endif; ?>

<script>
// Actualizar información del libro seleccionado
function actualizarInfoLibro() {
    const select = document.querySelector('select[name="libro_id"]');
    const option = select.selectedOptions[0];
    const infoDiv = document.getElementById('info-libro');
    
    if (option && option.value) {
        document.getElementById('libro-titulo').textContent = option.dataset.titulo || '-';
        document.getElementById('libro-autor').textContent = option.dataset.autor || '-';
        document.getElementById('libro-isbn').textContent = option.dataset.isbn || 'Sin ISBN';
        document.getElementById('resumen-libro').textContent = option.dataset.titulo || 'Selecciona un libro';
        
        infoDiv.style.display = 'block';
        calcularFechaLimite();
    } else {
        infoDiv.style.display = 'none';
        document.getElementById('resumen-libro').textContent = 'Selecciona un libro';
    }
}

// Actualizar información del usuario seleccionado
function actualizarInfoUsuario() {
    const select = document.querySelector('select[name="usuario_id"]');
    const option = select.selectedOptions[0];
    const infoDiv = document.getElementById('info-usuario');
    
    if (option && option.value) {
        document.getElementById('usuario-nombre').textContent = option.dataset.nombre || '-';
        document.getElementById('usuario-email').textContent = option.dataset.email || '-';
        document.getElementById('usuario-tipo').textContent = option.dataset.tipo || '-';
        document.getElementById('resumen-usuario').textContent = option.dataset.nombre || 'Selecciona un usuario';
        
        infoDiv.style.display = 'block';
    } else {
        infoDiv.style.display = 'none';
        document.getElementById('resumen-usuario').textContent = 'Selecciona un usuario';
    }
}

// Calcular fecha límite automáticamente
function calcularFechaLimite() {
    const fechaInicio = document.querySelector('input[name="fecha_inicio"]').value;
    const fechaLimiteInput = document.querySelector('input[name="fecha_limite"]');
    
    if (fechaInicio) {
        const fecha = new Date(fechaInicio);
        fecha.setDate(fecha.getDate() + 14); // 14 días por defecto
        
        const fechaLimite = fecha.toISOString().split('T')[0];
        fechaLimiteInput.value = fechaLimite;
        
        actualizarResumenDuracion();
    }
}

// Aplicar duración seleccionada
function aplicarDuracion() {
    const duracionSelect = event.target;
    const dias = parseInt(duracionSelect.value);
    const fechaInicio = document.querySelector('input[name="fecha_inicio"]').value;
    const fechaLimiteInput = document.querySelector('input[name="fecha_limite"]');
    
    if (fechaInicio && !isNaN(dias)) {
        const fecha = new Date(fechaInicio);
        fecha.setDate(fecha.getDate() + dias);
        
        const fechaLimite = fecha.toISOString().split('T')[0];
        fechaLimiteInput.value = fechaLimite;
        
        actualizarResumenDuracion();
    }
}

// Actualizar resumen de duración
function actualizarResumenDuracion() {
    const fechaInicio = document.querySelector('input[name="fecha_inicio"]').value;
    const fechaLimite = document.querySelector('input[name="fecha_limite"]').value;
    
    if (fechaInicio && fechaLimite) {
        const inicio = new Date(fechaInicio);
        const limite = new Date(fechaLimite);
        const diferencia = Math.ceil((limite - inicio) / (1000 * 60 * 60 * 24));
        
        document.getElementById('resumen-duracion').textContent = diferencia + ' días';
    }
}

// Limpiar formulario
function limpiarFormulario() {
    if (confirm('¿Estás seguro de que quieres limpiar el formulario? Se perderán todos los datos ingresados.')) {
        document.querySelector('form').reset();
        document.getElementById('info-libro').style.display = 'none';
        document.getElementById('info-usuario').style.display = 'none';
        document.getElementById('resumen-libro').textContent = 'Selecciona un libro';
        document.getElementById('resumen-usuario').textContent = 'Selecciona un usuario';
        document.getElementById('resumen-duracion').textContent = '14 días (estándar)';
    }
}

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const libroId = document.querySelector('select[name="libro_id"]').value;
    const usuarioId = document.querySelector('select[name="usuario_id"]').value;
    const fechaInicio = document.querySelector('input[name="fecha_inicio"]').value;
    const fechaLimite = document.querySelector('input[name="fecha_limite"]').value;
    const aceptarTerminos = document.querySelector('input[name="aceptar_terminos"]').checked;
    
    if (!libroId) {
        e.preventDefault();
        alert('Debes seleccionar un libro');
        return;
    }
    
    if (!usuarioId) {
        e.preventDefault();
        alert('Debes seleccionar un usuario');
        return;
    }
    
    if (!fechaInicio || !fechaLimite) {
        e.preventDefault();
        alert('Las fechas de inicio y límite son obligatorias');
        return;
    }
    
    if (new Date(fechaLimite) <= new Date(fechaInicio)) {
        e.preventDefault();
        alert('La fecha límite debe ser posterior a la fecha de inicio');
        return;
    }
    
    if (!aceptarTerminos) {
        e.preventDefault();
        alert('Debes confirmar que el usuario acepta los términos del préstamo');
        return;
    }
    
    // Confirmar creación
    const libro = document.querySelector('select[name="libro_id"] option:checked').dataset.titulo;
    const usuario = document.querySelector('select[name="usuario_id"] option:checked').dataset.nombre;
    
    if (!confirm(`¿Crear préstamo del libro "${libro}" para ${usuario}?`)) {
        e.preventDefault();
    }
});

// Inicializar fecha de inicio con hoy
document.addEventListener('DOMContentLoaded', function() {
    const fechaInicioInput = document.querySelector('input[name="fecha_inicio"]');
    if (!fechaInicioInput.value) {
        fechaInicioInput.value = new Date().toISOString().split('T')[0];
        calcularFechaLimite();
    }
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>