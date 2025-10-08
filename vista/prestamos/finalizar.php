<?php
/**
 * Vista para finalizar préstamo (devolución)
 * @author Edwin Juárez
 */

$titulo = "Finalizar Préstamo #" . $prestamo['id'];
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>✔️ Finalizar Préstamo</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Registra la devolución del libro: <strong><?php echo htmlspecialchars($prestamo['libro_titulo']); ?></strong>
                </p>
            </div>
            
            <!-- Información del préstamo -->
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
            
            <!-- Estado del préstamo -->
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
                        <div style="color: var(--umbreon-text); font-weight: bold;">Fecha Límite</div>
                        <div style="color: var(--umbreon-accent);"><?php echo date('d/m/Y', strtotime($prestamo['fecha_limite'])); ?></div>
                    </div>
                </div>
                
                <div class="col-4">
                    <?php 
                    $diasRestantes = $prestamo['dias_restantes'] ?? 0;
                    $esVencido = $diasRestantes < 0;
                    $multa = 0;
                    
                    // Calcular multa si está vencido
                    if ($esVencido) {
                        $diasVencido = abs($diasRestantes);
                        $multa = $diasVencido * 1.00; // $1.00 por día
                    }
                    ?>
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                        <div style="color: <?php echo $esVencido ? 'var(--umbreon-error)' : 'var(--umbreon-glow)'; ?>; font-size: 1.5rem; margin-bottom: 0.5rem;">
                            <?php echo $esVencido ? '⚠️' : '✅'; ?>
                        </div>
                        <div style="color: var(--umbreon-text); font-weight: bold;">Estado</div>
                        <div style="color: <?php echo $esVencido ? 'var(--umbreon-error)' : 'var(--umbreon-accent)'; ?>;">
                            <?php echo $esVencido ? abs($diasRestantes) . ' días vencido' : ($diasRestantes == 0 ? 'Vence hoy' : $diasRestantes . ' días restantes'); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Alerta de multa si aplica -->
            <?php if ($multa > 0): ?>
                <div class="alert alert-error mb-4">
                    <strong>💰 Multa por Retraso:</strong><br>
                    El préstamo está vencido por <?php echo abs($diasRestantes); ?> día(s).
                    Se aplicará una multa de <strong>$<?php echo number_format($multa, 2); ?></strong>
                    (<?php echo abs($diasRestantes); ?> días × $1.00 por día).
                </div>
            <?php endif; ?>
            
            <!-- Formulario de finalización -->
            <form method="POST" action="<?php echo url('prestamos/finalizar/' . $prestamo['id']); ?>">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">📅 Fecha de Devolución *</label>
                            <input type="date" name="fecha_devolucion" class="form-control" required
                                   value="<?php echo date('Y-m-d'); ?>"
                                   max="<?php echo date('Y-m-d'); ?>"
                                   onchange="calcularMulta()">
                            <small style="color: var(--umbreon-text-muted);">
                                Fecha en que se devuelve el libro
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">💰 Multa Calculada</label>
                            <input type="text" id="multa_calculada" class="form-control" readonly
                                   value="$<?php echo number_format($multa, 2); ?>"
                                   style="background-color: var(--umbreon-hover); color: var(--umbreon-error); font-weight: bold;">
                            <small style="color: var(--umbreon-text-muted);">
                                Se calcula automáticamente según los días de retraso
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Estado del libro después de la devolución -->
                <div class="form-group">
                    <label class="form-label">📊 Estado del Libro tras Devolución</label>
                    <select name="nuevo_estado_libro" class="form-control">
                        <option value="disponible" selected>✅ Disponible (listo para nuevo préstamo)</option>
                        <option value="mantenimiento">🔧 Mantenimiento (requiere revisión)</option>
                    </select>
                </div>
                
                <!-- Observaciones -->
                <div class="form-group">
                    <label class="form-label">📝 Observaciones de la Devolución</label>
                    <textarea name="observaciones" class="form-control" rows="4"
                              placeholder="Observaciones sobre el estado del libro, incidencias durante el préstamo, etc. (opcional)"></textarea>
                </div>
                
                <!-- Resumen de la finalización -->
                <div class="alert alert-info">
                    <strong>📋 Resumen de la Finalización:</strong><br>
                    • <strong>Préstamo #:</strong> <?php echo $prestamo['id']; ?><br>
                    • <strong>Duración total:</strong> <span id="duracion_total">-</span><br>
                    • <strong>Multa total:</strong> <span id="multa_total">$<?php echo number_format($multa, 2); ?></span><br>
                    • <strong>Estado final del libro:</strong> <span id="estado_final">Disponible</span>
                </div>
                
                <!-- Confirmación -->
                <div class="form-group">
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; border-left: 4px solid var(--umbreon-success);">
                        <label style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="confirmar_devolucion" required>
                            <span>Confirmo que el libro ha sido devuelto y revisado</span>
                        </label>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-success" style="margin: 0.5rem;">
                            ✔️ Finalizar Préstamo
                        </button>
                        <a href="<?php echo url('prestamos/mostrar/' . $prestamo['id']); ?>" class="btn btn-outline" style="margin: 0.5rem;">
                            ❌ Cancelar
                        </a>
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
                <strong>📋 Préstamo #<?php echo $prestamo['id']; ?></strong><br>
                Creado: <?php echo date('d/m/Y', strtotime($prestamo['created_at'])); ?>
            </div>
            
            <?php if (($prestamo['renovaciones'] ?? 0) > 0): ?>
                <div class="alert alert-warning">
                    <strong>🔄 Renovaciones:</strong><br>
                    Este préstamo fue renovado <?php echo $prestamo['renovaciones']; ?> vez(es)
                </div>
            <?php endif; ?>
            
            <div class="alert alert-success">
                <strong>💰 Política de Multas:</strong><br>
                $1.00 por cada día de retraso
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>📋 Proceso de Devolución</h3>
            </div>
            
            <ol style="color: var(--umbreon-text-muted); line-height: 1.6;">
                <li>Verificar el estado físico del libro</li>
                <li>Confirmar la fecha de devolución</li>
                <li>Calcular multa si hay retraso</li>
                <li>Registrar observaciones si es necesario</li>
                <li>Finalizar el préstamo</li>
                <li>El libro queda disponible para nuevo préstamo</li>
            </ol>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">✔️</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "Cada devolución es el final de una aventura y el comienzo de otra."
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
// Calcular multa automáticamente
function calcularMulta() {
    const fechaDevolucion = new Date(document.querySelector('input[name="fecha_devolucion"]').value);
    const fechaLimite = new Date('<?php echo $prestamo['fecha_limite']; ?>');
    const fechaInicio = new Date('<?php echo $prestamo['fecha_inicio']; ?>');
    
    // Calcular días de diferencia
    const diffTime = fechaDevolucion - fechaLimite;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    // Calcular multa
    let multa = 0;
    if (diffDays > 0) {
        multa = diffDays * 1.00;
    }
    
    // Actualizar campo de multa
    document.getElementById('multa_calculada').value = '$' + multa.toFixed(2);
    document.getElementById('multa_total').textContent = '$' + multa.toFixed(2);
    
    // Calcular duración total
    const duracionTotal = Math.ceil((fechaDevolucion - fechaInicio) / (1000 * 60 * 60 * 24));
    document.getElementById('duracion_total').textContent = duracionTotal + ' días';
}

// Actualizar estado final del libro
document.querySelector('select[name="nuevo_estado_libro"]').addEventListener('change', function() {
    const estadoTexto = {
        'disponible': 'Disponible',
        'mantenimiento': 'Mantenimiento'
    };
    document.getElementById('estado_final').textContent = estadoTexto[this.value] || this.value;
});

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const fechaDevolucion = document.querySelector('input[name="fecha_devolucion"]').value;
    const confirmar = document.querySelector('input[name="confirmar_devolucion"]').checked;
    
    if (!fechaDevolucion) {
        e.preventDefault();
        alert('La fecha de devolución es obligatoria');
        return;
    }
    
    if (!confirmar) {
        e.preventDefault();
        alert('Debes confirmar que el libro ha sido devuelto');
        return;
    }
    
    // Confirmar finalización
    if (!confirm('¿Estás seguro de que quieres finalizar este préstamo? Esta acción no se puede deshacer.')) {
        e.preventDefault();
    }
});

// Inicializar cálculos
document.addEventListener('DOMContentLoaded', function() {
    calcularMulta();
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>