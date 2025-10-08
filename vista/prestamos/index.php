<?php
/**
 * Vista de lista de préstamos
 * @author Edwin Juárez
 */

$titulo = "Gestión de Préstamos";
include __DIR__ . '/../templates/header.php';
?>

<!-- Encabezado -->
<div class="row mb-4">
    <div class="col-8">
        <h1>📋 Gestión de Préstamos</h1>
        <p style="color: var(--umbreon-text-muted);">
            Administra los préstamos de libros de la biblioteca
        </p>
    </div>
    <div class="col-4 text-right">
        <a href="<?php echo url('prestamos/crear'); ?>" class="btn btn-primary">➕ Nuevo Préstamo</a>
        <a href="<?php echo url('prestamos/vencidos'); ?>" class="btn btn-danger">⚠️ Vencidos</a>
    </div>
</div>

<!-- Estadísticas -->
<div class="row mb-4">
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-accent); margin-bottom: 0.5rem;">📋</div>
            <h3><?php echo $estadisticas['total_prestamos'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Total Préstamos</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-success); margin-bottom: 0.5rem;">✅</div>
            <h3><?php echo $estadisticas['prestamos_activos'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Activos</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-error); margin-bottom: 0.5rem;">⚠️</div>
            <h3><?php echo $estadisticas['prestamos_vencidos'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Vencidos</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-glow); margin-bottom: 0.5rem;">💰</div>
            <h3>$<?php echo number_format($estadisticas['total_multas'] ?? 0, 2); ?></h3>
            <p style="color: var(--umbreon-text-muted);">Total Multas</p>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header">
        <h3>🔍 Filtros</h3>
    </div>
    
    <form method="GET" action="/prestamos">
        <div class="row">
            <div class="col-3">
                <div class="form-group">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="activo" <?php echo $filtros['estado'] === 'activo' ? 'selected' : ''; ?>>✅ Activo</option>
                        <option value="finalizado" <?php echo $filtros['estado'] === 'finalizado' ? 'selected' : ''; ?>>✔️ Finalizado</option>
                        <option value="vencido" <?php echo $filtros['estado'] === 'vencido' ? 'selected' : ''; ?>>⚠️ Vencido</option>
                        <option value="renovado" <?php echo $filtros['estado'] === 'renovado' ? 'selected' : ''; ?>>🔄 Renovado</option>
                    </select>
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">Usuario</label>
                    <select name="usuario_id" class="form-control">
                        <option value="">Todos los usuarios</option>
                        <?php foreach ($usuarios as $usuario): ?>
                            <option value="<?php echo $usuario['id']; ?>" 
                                    <?php echo $filtros['usuario_id'] == $usuario['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label class="form-label">Mostrar vencidos</label>
                    <select name="vencidos" class="form-control">
                        <option value="">No</option>
                        <option value="1" <?php echo $filtros['vencidos'] ? 'selected' : ''; ?>>Sí</option>
                    </select>
                </div>
            </div>
            <div class="col-2">
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">🔍 Filtrar</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Lista de préstamos -->
<?php if (empty($prestamos)): ?>
    <div class="card text-center">
        <div style="font-size: 4rem; color: var(--umbreon-text-muted); margin: 2rem 0;">📋</div>
        <h3>No se encontraron préstamos</h3>
        <p style="color: var(--umbreon-text-muted);">
            <?php if (!empty(array_filter($filtros))): ?>
                Intenta ajustar los filtros de búsqueda.
            <?php else: ?>
                Comienza creando algunos préstamos.
            <?php endif; ?>
        </p>
        <div class="mt-3">
            <a href="<?php echo url('prestamos/crear'); ?>" class="btn btn-primary">➕ Crear Primer Préstamo</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-header">
            <h3>📋 Lista de Préstamos</h3>
        </div>
        
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: var(--umbreon-hover); border-bottom: 2px solid var(--umbreon-border);">
                        <th style="padding: 1rem; text-align: left; color: var(--umbreon-accent);">📚 Libro</th>
                        <th style="padding: 1rem; text-align: left; color: var(--umbreon-accent);">👤 Usuario</th>
                        <th style="padding: 1rem; text-align: center; color: var(--umbreon-accent);">📅 Fechas</th>
                        <th style="padding: 1rem; text-align: center; color: var(--umbreon-accent);">📊 Estado</th>
                        <th style="padding: 1rem; text-align: center; color: var(--umbreon-accent);">⚡ Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prestamos as $prestamo): ?>
                        <tr style="border-bottom: 1px solid var(--umbreon-border);">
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
                                    <div style="color: var(--umbreon-text);">
                                        <strong>Límite:</strong> <?php echo date('d/m/Y', strtotime($prestamo['fecha_limite'])); ?>
                                    </div>
                                    <?php if (!empty($prestamo['fecha_devolucion'])): ?>
                                        <div style="color: var(--umbreon-success);">
                                            <strong>Devuelto:</strong> <?php echo date('d/m/Y', strtotime($prestamo['fecha_devolucion'])); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Días restantes -->
                                    <?php if ($prestamo['estado'] === 'activo'): ?>
                                        <div style="margin-top: 0.5rem;">
                                            <?php
                                            $diasRestantes = $prestamo['dias_restantes'] ?? 0;
                                            $colorDias = $diasRestantes < 0 ? 'var(--umbreon-error)' : 
                                                        ($diasRestantes <= 3 ? 'var(--umbreon-warning)' : 'var(--umbreon-success)');
                                            ?>
                                            <span style="color: <?php echo $colorDias; ?>; font-weight: bold;">
                                                <?php if ($diasRestantes < 0): ?>
                                                    <?php echo abs($diasRestantes); ?> días vencido
                                                <?php elseif ($diasRestantes == 0): ?>
                                                    Vence hoy
                                                <?php else: ?>
                                                    <?php echo $diasRestantes; ?> días restantes
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            
                            <!-- Estado -->
                            <td style="padding: 1rem; text-align: center;">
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
                                
                                <span style="color: <?php echo $estadoColor[$prestamo['estado']] ?? 'var(--umbreon-text)'; ?>; font-weight: bold;">
                                    <?php echo $estadoIcono[$prestamo['estado']] ?? '❓'; ?>
                                    <?php echo $estadoTexto[$prestamo['estado']] ?? 'Desconocido'; ?>
                                </span>
                                
                                <!-- Alerta visual -->
                                <?php if (($prestamo['alerta'] ?? '') === 'VENCIDO'): ?>
                                    <br><small style="color: var(--umbreon-error); font-weight: bold;">¡VENCIDO!</small>
                                <?php elseif (($prestamo['alerta'] ?? '') === 'POR_VENCER'): ?>
                                    <br><small style="color: var(--umbreon-warning); font-weight: bold;">Por vencer</small>
                                <?php endif; ?>
                                
                                <!-- Renovaciones -->
                                <?php if ($prestamo['renovaciones'] > 0): ?>
                                    <br><small style="color: var(--umbreon-text-muted);">
                                        Renovado <?php echo $prestamo['renovaciones']; ?> vez(es)
                                    </small>
                                <?php endif; ?>
                                
                                <!-- Multa -->
                                <?php if (($prestamo['multa'] ?? 0) > 0): ?>
                                    <br><small style="color: var(--umbreon-error); font-weight: bold;">
                                        Multa: $<?php echo number_format($prestamo['multa'], 2); ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Acciones -->
                            <td style="padding: 1rem; text-align: center;">
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <a href="<?php echo url('prestamos/mostrar/' . $prestamo['id']); ?>" 
                                       class="btn btn-primary" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                        👁️ Ver
                                    </a>
                                    
                                    <?php if ($prestamo['estado'] === 'activo'): ?>
                                        <a href="<?php echo url('prestamos/finalizar/' . $prestamo['id']); ?>" 
                                           class="btn btn-success" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                            ✔️ Devolver
                                        </a>
                                        
                                        <?php if (($prestamo['renovaciones'] ?? 0) < 2): ?>
                                            <a href="<?php echo url('prestamos/renovar/' . $prestamo['id']); ?>" 
                                               class="btn btn-warning" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                                🔄 Renovar
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- Paginación -->
<?php if (!empty($prestamos)): ?>
    <div class="text-center mt-4">
        <div class="alert alert-info">
            Mostrando página <?php echo $pagina; ?> de resultados
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>