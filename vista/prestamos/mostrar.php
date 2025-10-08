<?php
/**
 * Vista de detalle de préstamo
 * @author Edwin Juárez
 */

$titulo = "Préstamo #" . $prestamo['id'];
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <!-- Información principal del préstamo -->
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="margin: 0;">📋 Préstamo #<?php echo $prestamo['id']; ?></h1>
                    
                    <!-- Estado del préstamo -->
                    <?php
                    $estadoColor = [
                        'activo' => 'var(--umbreon-success)',
                        'finalizado' => 'var(--umbreon-glow)',
                        'vencido' => 'var(--umbreon-error)',
                        'renovado' => 'var(--umbreon-warning)'
                    ];
                    
                    $estadoIcono = [
                        'activo' => '✅',
                        'finalizado' => '✔️',
                        'vencido' => '⚠️',
                        'renovado' => '🔄'
                    ];
                    
                    $estadoTexto = [
                        'activo' => 'Activo',
                        'finalizado' => 'Finalizado',
                        'vencido' => 'Vencido',
                        'renovado' => 'Renovado'
                    ];
                    ?>
                    
                    <span class="badge" style="background-color: <?php echo $estadoColor[$prestamo['estado']] ?? 'var(--umbreon-text)'; ?>; color: white; padding: 0.5rem 1rem; font-size: 1rem;">
                        <?php echo $estadoIcono[$prestamo['estado']] ?? '❓'; ?>
                        <?php echo $estadoTexto[$prestamo['estado']] ?? 'Desconocido'; ?>
                    </span>
                </div>
            </div>
            
            <!-- Información del libro -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📚 Información del Libro</h3>
                </div>
                
                <div class="col-8">
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px;">
                        <h4 style="color: var(--umbreon-accent); margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($prestamo['libro_titulo']); ?>
                        </h4>
                        
                        <?php if (!empty($prestamo['autor_nombre'])): ?>
                            <p style="color: var(--umbreon-text); margin-bottom: 0.5rem;">
                                <strong>✍️ Autor:</strong> <?php echo htmlspecialchars($prestamo['autor_nombre']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($prestamo['libro_isbn'])): ?>
                            <p style="color: var(--umbreon-text); margin-bottom: 0.5rem;">
                                <strong>📚 ISBN:</strong> <?php echo htmlspecialchars($prestamo['libro_isbn']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <div style="margin-top: 1rem;">
                            <a href="<?php echo url('libros/mostrar/' . $prestamo['libro_id']); ?>" 
                               class="btn btn-outline">
                                👁️ Ver Detalles del Libro
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-4">
                    <?php if (!empty($prestamo['libro_portada'])): ?>
                        <img src="<?php echo htmlspecialchars($prestamo['libro_portada']); ?>" 
                             alt="Portada" 
                             style="width: 100%; max-width: 150px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                    <?php else: ?>
                        <div style="width: 150px; height: 200px; background: var(--umbreon-gradient); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--umbreon-accent);">
                            📖
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Información del usuario -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">👤 Información del Usuario</h3>
                </div>
                
                <div class="col-12">
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px;">
                        <h4 style="color: var(--umbreon-accent); margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($prestamo['usuario_nombre'] . ' ' . $prestamo['usuario_apellidos']); ?>
                        </h4>
                        
                        <p style="color: var(--umbreon-text); margin-bottom: 0.5rem;">
                            <strong>📧 Email:</strong> <?php echo htmlspecialchars($prestamo['usuario_email']); ?>
                        </p>
                        
                        <div style="margin-top: 1rem;">
                            <a href="<?php echo url('prestamos?usuario_id=' . $prestamo['usuario_id']); ?>" 
                               class="btn btn-outline">
                                📋 Ver Otros Préstamos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Fechas del préstamo -->
            <div class="row mb-4">
                <div class="col-12">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📅 Fechas del Préstamo</h3>
                </div>
                
                <div class="col-4">
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 1.5rem; color: var(--umbreon-success); margin-bottom: 0.5rem;">📅</div>
                        <div style="color: var(--umbreon-text); font-weight: bold;">Fecha de Inicio</div>
                        <div style="color: var(--umbreon-accent); font-size: 1.1rem;">
                            <?php echo date('d/m/Y', strtotime($prestamo['fecha_inicio'])); ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-4">
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 1.5rem; color: var(--umbreon-warning); margin-bottom: 0.5rem;">⏰</div>
                        <div style="color: var(--umbreon-text); font-weight: bold;">Fecha Límite</div>
                        <div style="color: var(--umbreon-accent); font-size: 1.1rem;">
                            <?php echo date('d/m/Y', strtotime($prestamo['fecha_limite'])); ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-4">
                    <?php if (!empty($prestamo['fecha_devolucion'])): ?>
                        <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                            <div style="font-size: 1.5rem; color: var(--umbreon-glow); margin-bottom: 0.5rem;">✔️</div>
                            <div style="color: var(--umbreon-text); font-weight: bold;">Fecha de Devolución</div>
                            <div style="color: var(--umbreon-accent); font-size: 1.1rem;">
                                <?php echo date('d/m/Y', strtotime($prestamo['fecha_devolucion'])); ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; text-align: center;">
                            <div style="font-size: 1.5rem; color: var(--umbreon-text-muted); margin-bottom: 0.5rem;">⏳</div>
                            <div style="color: var(--umbreon-text); font-weight: bold;">Días Restantes</div>
                            <div style="color: <?php echo ($prestamo['dias_restantes'] ?? 0) < 0 ? 'var(--umbreon-error)' : 'var(--umbreon-accent)'; ?>; font-size: 1.1rem;">
                                <?php 
                                $diasRestantes = $prestamo['dias_restantes'] ?? 0;
                                if ($diasRestantes < 0) {
                                    echo abs($diasRestantes) . ' días vencido';
                                } elseif ($diasRestantes == 0) {
                                    echo 'Vence hoy';
                                } else {
                                    echo $diasRestantes . ' días';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Observaciones y multa -->
            <?php if (!empty($prestamo['observaciones']) || ($prestamo['multa'] ?? 0) > 0): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📝 Información Adicional</h3>
                    </div>
                    
                    <?php if (!empty($prestamo['observaciones'])): ?>
                        <div class="col-8">
                            <div class="alert alert-info">
                                <strong>📝 Observaciones:</strong><br>
                                <?php echo nl2br(htmlspecialchars($prestamo['observaciones'])); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (($prestamo['multa'] ?? 0) > 0): ?>
                        <div class="col-4">
                            <div class="alert alert-error">
                                <strong>💰 Multa:</strong><br>
                                $<?php echo number_format($prestamo['multa'], 2); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <!-- Información de renovaciones -->
            <?php if (($prestamo['renovaciones'] ?? 0) > 0): ?>
                <div class="alert alert-warning">
                    <strong>🔄 Renovaciones:</strong> 
                    Este préstamo ha sido renovado <?php echo $prestamo['renovaciones']; ?> vez(es)
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Sidebar con acciones -->
    <div class="col-4">
        <!-- Acciones -->
        <div class="card mb-4">
            <div class="card-header">
                <h3>⚡ Acciones</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php if ($prestamo['estado'] === 'activo'): ?>
                    <a href="<?php echo url('prestamos/finalizar/' . $prestamo['id']); ?>" class="btn btn-success">
                        ✔️ Finalizar Préstamo
                    </a>
                    
                    <?php if (($prestamo['renovaciones'] ?? 0) < 2): ?>
                        <a href="<?php echo url('prestamos/renovar/' . $prestamo['id']); ?>" class="btn btn-warning">
                            🔄 Renovar Préstamo
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
                
                <a href="<?php echo url('prestamos'); ?>" class="btn btn-outline">
                    ⬅️ Volver a Préstamos
                </a>
                
                <a href="<?php echo url('prestamos/crear?libro_id=' . $prestamo['libro_id']); ?>" class="btn btn-secondary">
                    ➕ Nuevo Préstamo del Libro
                </a>
            </div>
        </div>
        
        <!-- Información del sistema -->
        <div class="card">
            <div class="card-header">
                <h4>📊 Información del Sistema</h4>
            </div>
            
            <div class="alert alert-info">
                <strong>📅 Creado:</strong><br>
                <?php echo date('d/m/Y H:i', strtotime($prestamo['created_at'])); ?>
            </div>
            
            <?php if (!empty($prestamo['updated_at'])): ?>
                <div class="alert alert-warning">
                    <strong>🔄 Actualizado:</strong><br>
                    <?php echo date('d/m/Y H:i', strtotime($prestamo['updated_at'])); ?>
                </div>
            <?php endif; ?>
            
            <div class="alert alert-success">
                <strong>📋 ID del Préstamo:</strong><br>
                #<?php echo $prestamo['id']; ?>
            </div>
        </div>
    </div>
</div>

<!-- Mensajes de sesión -->
<?php if (isset($_SESSION['mensaje_exito'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_SESSION['mensaje_exito']); ?>
    </div>
    <?php unset($_SESSION['mensaje_exito']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['mensaje_error'])): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($_SESSION['mensaje_error']); ?>
    </div>
    <?php unset($_SESSION['mensaje_error']); ?>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>