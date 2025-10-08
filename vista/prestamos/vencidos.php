<?php
/**
 * Vista de préstamos vencidos
 * @author Edwin Juárez
 */

$titulo = "Préstamos Vencidos";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h1 style="color: var(--umbreon-error);">⚠️ Préstamos Vencidos</h1>
                        <p style="color: var(--umbreon-text-muted);">
                            Préstamos que han superado su fecha límite y requieren atención inmediata
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo url('prestamos'); ?>" class="btn btn-outline">📋 Todos los Préstamos</a>
                        <a href="<?php echo url('prestamos/crear'); ?>" class="btn btn-primary">➕ Nuevo Préstamo</a>
                    </div>
                </div>
            </div>
            
            <?php if (empty($prestamos)): ?>
                <!-- Sin préstamos vencidos -->
                <div style="text-align: center; padding: 4rem;">
                    <div style="font-size: 4rem; color: var(--umbreon-success); margin-bottom: 2rem;">✅</div>
                    <h3 style="color: var(--umbreon-success);">¡Excelente! No hay préstamos vencidos</h3>
                    <p style="color: var(--umbreon-text-muted); margin-bottom: 2rem;">
                        Todos los préstamos están al día. ¡Umbreon está orgulloso del buen manejo de la biblioteca!
                    </p>
                    
                    <div class="alert alert-success" style="max-width: 500px; margin: 0 auto;">
                        <strong>🌟 ¡Biblioteca bien gestionada!</strong><br>
                        Mantén este excelente trabajo recordando a los usuarios sobre las fechas límite.
                    </div>
                    
                    <div style="margin-top: 2rem;">
                        <a href="<?php echo url('prestamos'); ?>" class="btn btn-primary">📋 Ver Todos los Préstamos</a>
                        <a href="<?php echo url('prestamos/crear'); ?>" class="btn btn-secondary">➕ Nuevo Préstamo</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Lista de préstamos vencidos -->
                <div style="padding: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <p style="color: var(--umbreon-error); font-size: 1.1rem;">
                            <strong>⚠️ <?php echo count($prestamos); ?> préstamo(s) vencido(s)</strong>
                        </p>
                        
                        <div class="alert alert-error" style="margin: 0; padding: 0.5rem 1rem;">
                            <strong>💰 Multas totales:</strong> 
                            $<?php 
                            $multaTotal = 0;
                            foreach ($prestamos as $p) {
                                $diasVencido = abs($p['dias_restantes'] ?? 0);
                                if ($diasVencido > 0) {
                                    $multaTotal += $diasVencido * 1.00;
                                }
                            }
                            echo number_format($multaTotal, 2);
                            ?>
                        </div>
                    </div>
                    
                    <!-- Tabla de préstamos vencidos -->
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: var(--umbreon-error); color: white;">
                                    <th style="padding: 1rem; text-align: left;">📚 Libro</th>
                                    <th style="padding: 1rem; text-align: left;">👤 Usuario</th>
                                    <th style="padding: 1rem; text-align: center;">📅 Fechas</th>
                                    <th style="padding: 1rem; text-align: center;">⚠️ Días Vencido</th>
                                    <th style="padding: 1rem; text-align: center;">💰 Multa</th>
                                    <th style="padding: 1rem; text-align: center;">⚡ Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prestamos as $prestamo): ?>
                                    <?php 
                                    $diasVencido = abs($prestamo['dias_restantes'] ?? 0);
                                    $multa = $diasVencido * 1.00;
                                    
                                    // Determinar nivel de urgencia
                                    $nivelUrgencia = 'normal';
                                    if ($diasVencido > 30) $nivelUrgencia = 'critico';
                                    elseif ($diasVencido > 14) $nivelUrgencia = 'alto';
                                    elseif ($diasVencido > 7) $nivelUrgencia = 'medio';
                                    
                                    $colorUrgencia = [
                                        'normal' => 'var(--umbreon-warning)',
                                        'medio' => 'var(--umbreon-error)',
                                        'alto' => '#DC143C',
                                        'critico' => '#8B0000'
                                    ];
                                    ?>
                                    
                                    <tr style="border-bottom: 1px solid var(--umbreon-border); background-color: <?php echo $nivelUrgencia === 'critico' ? 'rgba(139, 0, 0, 0.1)' : 'transparent'; ?>;">
                                        <!-- Información del libro -->
                                        <td style="padding: 1rem;">
                                            <div>
                                                <strong style="color: var(--umbreon-text);">
                                                    <?php echo htmlspecialchars($prestamo['libro_titulo']); ?>
                                                </strong>
                                                <?php if (!empty($prestamo['autor_nombre'])): ?>
                                                    <br><small style="color: var(--umbreon-text-muted);">
                                                        por <?php echo htmlspecialchars($prestamo['autor_nombre']); ?>
                                                    </small>
                                                <?php endif; ?>
                                                <?php if (!empty($prestamo['libro_isbn'])): ?>
                                                    <br><small style="color: var(--umbreon-text-muted); font-family: monospace;">
                                                        ISBN: <?php echo htmlspecialchars($prestamo['libro_isbn']); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        
                                        <!-- Información del usuario -->
                                        <td style="padding: 1rem;">
                                            <div>
                                                <strong style="color: var(--umbreon-text);">
                                                    <?php echo htmlspecialchars($prestamo['usuario_nombre'] . ' ' . $prestamo['usuario_apellidos']); ?>
                                                </strong>
                                                <br><small style="color: var(--umbreon-text-muted);">
                                                    <?php echo htmlspecialchars($prestamo['usuario_email']); ?>
                                                </small>
                                            </div>
                                        </td>
                                        
                                        <!-- Fechas -->
                                        <td style="padding: 1rem; text-align: center;">
                                            <div style="font-size: 0.875rem;">
                                                <div style="color: var(--umbreon-text);">
                                                    <strong>Inicio:</strong> <?php echo date('d/m/Y', strtotime($prestamo['fecha_inicio'])); ?>
                                                </div>
                                                <div style="color: var(--umbreon-error);">
                                                    <strong>Límite:</strong> <?php echo date('d/m/Y', strtotime($prestamo['fecha_limite'])); ?>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Días vencido -->
                                        <td style="padding: 1rem; text-align: center;">
                                            <div style="background-color: <?php echo $colorUrgencia[$nivelUrgencia]; ?>; color: white; padding: 0.5rem; border-radius: 8px; font-weight: bold;">
                                                <?php echo $diasVencido; ?> días
                                            </div>
                                            
                                            <?php if ($nivelUrgencia === 'critico'): ?>
                                                <small style="color: var(--umbreon-error); font-weight: bold;">¡CRÍTICO!</small>
                                            <?php elseif ($nivelUrgencia === 'alto'): ?>
                                                <small style="color: var(--umbreon-error); font-weight: bold;">¡URGENTE!</small>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <!-- Multa -->
                                        <td style="padding: 1rem; text-align: center;">
                                            <div style="color: var(--umbreon-error); font-weight: bold; font-size: 1.1rem;">
                                                $<?php echo number_format($multa, 2); ?>
                                            </div>
                                            <small style="color: var(--umbreon-text-muted);">
                                                ($1.00 × <?php echo $diasVencido; ?> días)
                                            </small>
                                        </td>
                                        
                                        <!-- Acciones -->
                                        <td style="padding: 1rem; text-align: center;">
                                            <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                                <a href="<?php echo url('prestamos/finalizar/' . $prestamo['id']); ?>" 
                                                   class="btn btn-success" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                                    ✔️ Finalizar
                                                </a>
                                                
                                                <a href="<?php echo url('prestamos/mostrar/' . $prestamo['id']); ?>" 
                                                   class="btn btn-outline" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                                    👁️ Ver Detalles
                                                </a>
                                                
                                                <button onclick="contactarUsuario('<?php echo htmlspecialchars($prestamo['usuario_email']); ?>', '<?php echo htmlspecialchars($prestamo['libro_titulo']); ?>')"
                                                        class="btn btn-warning" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                                    📧 Contactar
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Acciones masivas -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>⚡ Acciones Masivas</h3>
                    </div>
                    
                    <div style="padding: 1rem; text-align: center;">
                        <button onclick="enviarRecordatorios()" class="btn btn-warning" style="margin: 0.5rem;">
                            📧 Enviar Recordatorios Masivos
                        </button>
                        <button onclick="generarReporte()" class="btn btn-secondary" style="margin: 0.5rem;">
                            📊 Generar Reporte de Vencidos
                        </button>
                        <button onclick="marcarTodosVencidos()" class="btn btn-danger" style="margin: 0.5rem;">
                            ⚠️ Marcar Todos como Vencidos
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Estadísticas de urgencia -->
<?php if (!empty($prestamos)): ?>
    <div class="row mt-4">
        <?php 
        $contadores = ['normal' => 0, 'medio' => 0, 'alto' => 0, 'critico' => 0];
        foreach ($prestamos as $p) {
            $dias = abs($p['dias_restantes'] ?? 0);
            if ($dias > 30) $contadores['critico']++;
            elseif ($dias > 14) $contadores['alto']++;
            elseif ($dias > 7) $contadores['medio']++;
            else $contadores['normal']++;
        }
        ?>
        
        <div class="col-3">
            <div class="card text-center">
                <div style="font-size: 2rem; color: var(--umbreon-warning); margin-bottom: 0.5rem;">⚠️</div>
                <h3><?php echo $contadores['normal']; ?></h3>
                <p style="color: var(--umbreon-text-muted);">1-7 días vencido</p>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card text-center">
                <div style="font-size: 2rem; color: var(--umbreon-error); margin-bottom: 0.5rem;">🔴</div>
                <h3><?php echo $contadores['medio']; ?></h3>
                <p style="color: var(--umbreon-text-muted);">8-14 días vencido</p>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card text-center">
                <div style="font-size: 2rem; color: #DC143C; margin-bottom: 0.5rem;">🚨</div>
                <h3><?php echo $contadores['alto']; ?></h3>
                <p style="color: var(--umbreon-text-muted);">15-30 días vencido</p>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card text-center">
                <div style="font-size: 2rem; color: #8B0000; margin-bottom: 0.5rem;">💀</div>
                <h3><?php echo $contadores['critico']; ?></h3>
                <p style="color: var(--umbreon-text-muted);">+30 días vencido</p>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Mensajes de sesión -->
<?php if (isset($_SESSION['mensaje_info'])): ?>
    <div class="alert alert-info">
        <?php echo htmlspecialchars($_SESSION['mensaje_info']); ?>
    </div>
    <?php unset($_SESSION['mensaje_info']); ?>
<?php endif; ?>

<script>
function contactarUsuario(email, libroTitulo) {
    const asunto = encodeURIComponent('Recordatorio: Devolución de libro vencida - ' + libroTitulo);
    const cuerpo = encodeURIComponent(
        'Estimado usuario,\n\n' +
        'Le recordamos que el préstamo del libro "' + libroTitulo + '" ha vencido.\n' +
        'Por favor, devuelva el libro a la brevedad posible para evitar multas adicionales.\n\n' +
        'Gracias por su comprensión.\n\n' +
        'Bibliotech - Sistema de Gestión de Biblioteca'
    );
    
    window.open('mailto:' + email + '?subject=' + asunto + '&body=' + cuerpo);
}

function enviarRecordatorios() {
    if (confirm('¿Enviar recordatorios por email a todos los usuarios con préstamos vencidos?')) {
        // En una implementación real, esto haría una petición AJAX
        alert('Funcionalidad de envío masivo de emails pendiente de implementar');
    }
}

function generarReporte() {
    // En una implementación real, esto generaría un PDF o Excel
    window.open('<?php echo url('prestamos/reporte?tipo=vencidos'); ?>', '_blank');
}

function marcarTodosVencidos() {
    if (confirm('¿Marcar todos los préstamos como vencidos en el sistema? Esta acción actualizará el estado en la base de datos.')) {
        // En una implementación real, esto haría una petición AJAX
        window.location.href = '<?php echo url('prestamos/marcar-vencidos'); ?>';
    }
}

// Resaltar préstamos críticos
document.addEventListener('DOMContentLoaded', function() {
    const filas = document.querySelectorAll('tbody tr');
    filas.forEach(fila => {
        const diasVencido = parseInt(fila.querySelector('td:nth-child(4) div').textContent);
        
        if (diasVencido > 30) {
            fila.style.backgroundColor = 'rgba(139, 0, 0, 0.1)';
            fila.style.borderLeft = '4px solid #8B0000';
        } else if (diasVencido > 14) {
            fila.style.borderLeft = '4px solid #DC143C';
        }
    });
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>