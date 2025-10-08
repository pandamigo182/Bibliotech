<?php
/**
 * Vista para renovar préstamo
 * @author Edwin Juárez
 */

$titulo = "Renovar Préstamo #" . $prestamo['id'];
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>🔄 Renovar Préstamo</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Extender el período de préstamo del libro: <strong><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></strong>
                </p>
            </div>
            
            <!-- Información actual del préstamo -->
            <div class="row mb-4">
                <div class="col-6">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📚 Información del Libro</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px;">
                        <h4 style="color: var(--umbreon-accent);"><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></h4>
                        <?php if (!empty($prestamo['autor_nombre'])): ?>
                            <p style="color: var(--umbreon-text);">✍️ <?php echo htmlspecialchars($prestamo['autor_nombre']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($prestamo['libro_isbn'])): ?>
                            <p style="color: var(--umbreon-text-muted); font-family: monospace;">ISBN: <?php echo htmlspecialchars($prestamo['libro_isbn']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-6">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">👤 Usuario</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px;">
                        <h4 style="color: var(--umbreon-accent);"><?php echo htmlspecialchars($prestamo['usuario_nombre'] . ' ' . $prestamo['usuario_apellidos']); ?></h4>
                        <p style="color: var(--umbreon-text);">📧 <?php echo htmlspecialchars($prestamo['usuario_email']); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Estado actual del préstamo -->
            <div class="row mb-4">
                <div class="col-4">
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                        <div style="color: var(--umbreon-success); font-size: 1.5rem; margin-bottom: 0.5rem;">📅</div>
                        <div style="color: var(--umbreon-text); font-weight: bold;">Fecha de Inicio</div>
                        <div style="color: var(--umbreon-accent);"><?php echo date('d/m/Y', strtotime($prestamo['fecha_inicio'])); ?></div>
                    </div>
                </div>
                
                <div class="col-4">
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                        <div style="color: var(--umbreon-warning); font-size: 1.5rem; margin-bottom: 0.5rem;">⏰</div>
                        <div style="color: var(--umbreon-text); font-weight: bold;">Fecha Límite Actual</div>
                        <div style="color: var(--umbreon-accent);"><?php echo date('d/m/Y', strtotime($prestamo['fecha_limite'])); ?></div>
                    </div>
                </div>
                
                <div class="col-4">
                    <?php 
                    $diasRestantes = $prestamo['dias_restantes'] ?? 0;
                    $renovacionesUsadas = $prestamo['renovaciones'] ?? 0;
                    $maxRenovaciones = $prestamo['max_renovaciones'] ?? 2;
                    ?>
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                        <div style="color: var(--umbreon-glow); font-size: 1.5rem; margin-bottom: 0.5rem;">🔄</div>
                        <div style="color: var(--umbreon-text); font-weight: bold;">Renovaciones</div>
                        <div style="color: var(--umbreon-accent);"><?php echo $renovacionesUsadas; ?> / <?php echo $maxRenovaciones; ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Verificaciones para renovación -->
            <?php 
            $puedeRenovar = true;
            $motivosNoRenovacion = [];
            
            if ($renovacionesUsadas >= $maxRenovaciones) {
                $puedeRenovar = false;
                $motivosNoRenovacion[] = "Se ha alcanzado el máximo de renovaciones permitidas ({$maxRenovaciones})";
            }
            
            if ($prestamo['estado'] !== 'activo') {
                $puedeRenovar = false;
                $motivosNoRenovacion[] = "Solo se pueden renovar préstamos con estado 'activo'";
            }
            
            // En una implementación real, aquí se verificarían las reservas
            // if (tieneReservasPendientes($prestamo['libro_id'])) {
            //     $puedeRenovar = false;
            //     $motivosNoRenovacion[] = "El libro tiene reservas pendientes";
            // }
            ?>
            
            <?php if (!$puedeRenovar): ?>
                <!-- No se puede renovar -->
                <div class="alert alert-error">
                    <strong>❌ No se puede renovar este préstamo</strong><br>
                    <?php foreach ($motivosNoRenovacion as $motivo): ?>
                        • <?php echo $motivo; ?><br>
                    <?php endforeach; ?>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="<?php echo url('prestamos/mostrar/' . $prestamo['id']); ?>" class="btn btn-primary">
                        👁️ Ver Detalles del Préstamo
                    </a>
                    <a href="<?php echo url('prestamos'); ?>" class="btn btn-outline">
                        📋 Volver a Préstamos
                    </a>
                </div>
            <?php else: ?>
                <!-- Formulario de renovación -->
                <form method="POST" action="<?php echo url('prestamos/renovar/' . $prestamo['id']); ?>">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">📅 Extensión del Préstamo</label>
                                <select name="dias_extension" class="form-control" onchange="calcularNuevaFecha()">
                                    <option value="7">1 semana (7 días)</option>
                                    <option value="14" selected>2 semanas (14 días) - Estándar</option>
                                    <option value="21">3 semanas (21 días)</option>
                                    <option value="30">1 mes (30 días)</option>
                                </select>
                                <small style="color: var(--umbreon-text-muted);">
                                    Tiempo adicional que se agregará al préstamo
                                </small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">⏰ Nueva Fecha Límite</label>
                                <input type="text" id="nueva_fecha_limite" class="form-control" readonly
                                       style="background-color: var(--umbreon-hover); color: var(--umbreon-accent); font-weight: bold;">
                                <small style="color: var(--umbreon-text-muted);">
                                    Se calcula automáticamente según la extensión
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Motivo de la renovación -->
                    <div class="form-group">
                        <label class="form-label">📝 Motivo de la Renovación</label>
                        <select name="motivo_renovacion" class="form-control">
                            <option value="solicitud_usuario">Solicitud del usuario</option>
                            <option value="necesita_mas_tiempo">Necesita más tiempo para leer</option>
                            <option value="libro_extenso">Libro muy extenso</option>
                            <option value="estudios">Para estudios o investigación</option>
                            <option value="otro">Otro motivo</option>
                        </select>
                    </div>
                    
                    <!-- Observaciones adicionales -->
                    <div class="form-group">
                        <label class="form-label">💬 Observaciones Adicionales</label>
                        <textarea name="observaciones_renovacion" class="form-control" rows="3"
                                  placeholder="Observaciones sobre la renovación (opcional)"></textarea>
                    </div>
                    
                    <!-- Resumen de la renovación -->
                    <div class="alert alert-info">
                        <strong>📋 Resumen de la Renovación:</strong><br>
                        • <strong>Préstamo #:</strong> <?php echo $prestamo['id']; ?><br>
                        • <strong>Fecha límite actual:</strong> <?php echo date('d/m/Y', strtotime($prestamo['fecha_limite'])); ?><br>
                        • <strong>Nueva fecha límite:</strong> <span id="resumen_nueva_fecha">-</span><br>
                        • <strong>Extensión:</strong> <span id="resumen_extension">14 días</span><br>
                        • <strong>Renovación #:</strong> <?php echo $renovacionesUsadas + 1; ?> de <?php echo $maxRenovaciones; ?>
                    </div>
                    
                    <!-- Términos de la renovación -->
                    <div class="form-group">
                        <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; border-left: 4px solid var(--umbreon-warning);">
                            <label style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" name="confirmar_renovacion" required>
                                <span>Confirmo que el usuario acepta la renovación y sus términos</span>
                            </label>
                            <small style="color: var(--umbreon-text-muted); display: block; margin-top: 0.5rem;">
                                • La nueva fecha límite será vinculante<br>
                                • Se aplicará multa de $1.00 por día de retraso<br>
                                • Esta renovación reduce las renovaciones disponibles<br>
                                • El usuario debe devolver el libro en la nueva fecha límite
                            </small>
                        </div>
                    </div>
                    
                    <!-- Botones de acción -->
                    <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                        <div class="text-center">
                            <button type="submit" class="btn btn-success" style="margin: 0.5rem;">
                                🔄 Renovar Préstamo
                            </button>
                            <a href="<?php echo url('prestamos/mostrar/' . $prestamo['id']); ?>" class="btn btn-outline" style="margin: 0.5rem;">
                                ❌ Cancelar
                            </a>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Sidebar con información -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h3>💡 Información de Renovación</h3>
            </div>
            
            <div class="alert alert-info">
                <strong>📋 Préstamo #<?php echo $prestamo['id']; ?></strong><br>
                Creado: <?php echo date('d/m/Y', strtotime($prestamo['created_at'])); ?>
            </div>
            
            <div class="alert alert-success">
                <strong>🔄 Renovaciones:</strong><br>
                Usadas: <?php echo $renovacionesUsadas; ?><br>
                Disponibles: <?php echo max(0, $maxRenovaciones - $renovacionesUsadas); ?><br>
                Máximo: <?php echo $maxRenovaciones; ?>
            </div>
            
            <?php if ($diasRestantes < 0): ?>
                <div class="alert alert-error">
                    <strong>⚠️ Préstamo Vencido:</strong><br>
                    <?php echo abs($diasRestantes); ?> día(s) de retraso<br>
                    Multa acumulada: $<?php echo number_format(abs($diasRestantes) * 1.00, 2); ?>
                </div>
            <?php elseif ($diasRestantes <= 3): ?>
                <div class="alert alert-warning">
                    <strong>⏰ Por Vencer:</strong><br>
                    <?php echo $diasRestantes; ?> día(s) restantes
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>📋 Proceso de Renovación</h3>
            </div>
            
            <ol style="color: var(--umbreon-text-muted); line-height: 1.6;">
                <li>Verificar elegibilidad para renovación</li>
                <li>Seleccionar período de extensión</li>
                <li>Confirmar nueva fecha límite</li>
                <li>Registrar motivo de renovación</li>
                <li>Confirmar términos y condiciones</li>
                <li>Procesar renovación</li>
            </ol>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>📊 Historial del Préstamo</h3>
            </div>
            
            <div style="font-size: 0.875rem; color: var(--umbreon-text-muted);">
                <p><strong>Fecha de inicio:</strong><br><?php echo date('d/m/Y H:i', strtotime($prestamo['created_at'])); ?></p>
                
                <?php if ($renovacionesUsadas > 0): ?>
                    <p><strong>Renovaciones anteriores:</strong><br><?php echo $renovacionesUsadas; ?> renovación(es)</p>
                <?php endif; ?>
                
                <p><strong>Estado actual:</strong><br>
                    <span style="color: var(--umbreon-success);">✅ <?php echo ucfirst($prestamo['estado']); ?></span>
                </p>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🔄</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "Renovar es dar una segunda oportunidad a la sabiduría."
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
// Calcular nueva fecha límite
function calcularNuevaFecha() {
    const diasExtension = parseInt(document.querySelector('select[name="dias_extension"]').value);
    const fechaLimiteActual = new Date('<?php echo $prestamo['fecha_limite']; ?>');
    
    // Agregar días de extensión
    const nuevaFecha = new Date(fechaLimiteActual);
    nuevaFecha.setDate(nuevaFecha.getDate() + diasExtension);
    
    // Formatear fecha
    const fechaFormateada = nuevaFecha.toLocaleDateString('es-ES', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    // Actualizar campos
    document.getElementById('nueva_fecha_limite').value = fechaFormateada;
    document.getElementById('resumen_nueva_fecha').textContent = nuevaFecha.toLocaleDateString('es-ES');
    document.getElementById('resumen_extension').textContent = diasExtension + ' días';
}

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const confirmarRenovacion = document.querySelector('input[name="confirmar_renovacion"]').checked;
    const diasExtension = document.querySelector('select[name="dias_extension"]').value;
    
    if (!confirmarRenovacion) {
        e.preventDefault();
        alert('Debes confirmar que el usuario acepta los términos de la renovación');
        return;
    }
    
    if (!diasExtension) {
        e.preventDefault();
        alert('Debes seleccionar el período de extensión');
        return;
    }
    
    // Confirmar renovación
    const libro = '<?php echo htmlspecialchars($prestamo['libro_titulo']); ?>';
    const usuario = '<?php echo htmlspecialchars($prestamo['usuario_nombre']); ?>';
    
    if (!confirm(`¿Renovar el préstamo del libro "${libro}" para ${usuario} por ${diasExtension} días adicionales?`)) {
        e.preventDefault();
    }
});

// Inicializar cálculo de fecha
document.addEventListener('DOMContentLoaded', function() {
    calcularNuevaFecha();
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>