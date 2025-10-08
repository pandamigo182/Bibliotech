<?php
/**
 * Vista de detalle de libro
 * @author Edwin Juárez
 */

$titulo = htmlspecialchars($libro['titulo'] ?? 'Libro');
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <!-- Información principal del libro -->
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="margin: 0;"><?php echo htmlspecialchars($libro['titulo']); ?></h1>
                    
                    <!-- Estado del libro -->
                    <?php
                    $estadoColor = [
                        'disponible' => 'var(--umbreon-success)',
                        'prestado' => 'var(--umbreon-warning)',
                        'mantenimiento' => 'var(--umbreon-error)',
                        'perdido' => 'var(--umbreon-text-muted)'
                    ];
                    
                    $estadoIcono = [
                        'disponible' => '✅',
                        'prestado' => '📋',
                        'mantenimiento' => '🔧',
                        'perdido' => '❌'
                    ];
                    
                    $estadoTexto = [
                        'disponible' => 'Disponible',
                        'prestado' => 'Prestado',
                        'mantenimiento' => 'Mantenimiento',
                        'perdido' => 'Perdido'
                    ];
                    ?>
                    
                    <span class="badge" style="background-color: <?php echo $estadoColor[$libro['estado']] ?? 'var(--umbreon-text)'; ?>; color: white; padding: 0.5rem 1rem; font-size: 1rem;">
                        <?php echo $estadoIcono[$libro['estado']] ?? '❓'; ?>
                        <?php echo $estadoTexto[$libro['estado']] ?? 'Desconocido'; ?>
                    </span>
                </div>
            </div>
            
            <!-- Información detallada -->
            <div class="row">
                <div class="col-6">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información General</h3>
                    
                    <?php if (!empty($libro['autor_nombre'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">✍️ Autor:</strong><br>
                            <span style="color: var(--umbreon-text);"><?php echo htmlspecialchars($libro['autor_nombre']); ?></span>
                            <?php if (!empty($libro['autor_nacionalidad'])): ?>
                                <span style="color: var(--umbreon-text-muted); font-size: 0.875rem;">
                                    (<?php echo htmlspecialchars($libro['autor_nacionalidad']); ?>)
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($libro['categoria_nombre'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">🏷️ Categoría:</strong><br>
                            <span class="badge" style="background-color: <?php echo $libro['categoria_color'] ?? '#FFD700'; ?>; color: var(--umbreon-bg);">
                                <?php echo htmlspecialchars($libro['categoria_nombre']); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($libro['isbn'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">📖 ISBN:</strong><br>
                            <span style="color: var(--umbreon-text); font-family: monospace;"><?php echo htmlspecialchars($libro['isbn']); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($libro['editorial'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">🏢 Editorial:</strong><br>
                            <span style="color: var(--umbreon-text);"><?php echo htmlspecialchars($libro['editorial']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-6">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📊 Detalles Técnicos</h3>
                    
                    <?php if (!empty($libro['anio_publicacion'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">📅 Año de Publicación:</strong><br>
                            <span style="color: var(--umbreon-text);"><?php echo $libro['anio_publicacion']; ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($libro['numero_paginas'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">📄 Páginas:</strong><br>
                            <span style="color: var(--umbreon-text);"><?php echo number_format($libro['numero_paginas']); ?> páginas</span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($libro['idioma'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">🌐 Idioma:</strong><br>
                            <span style="color: var(--umbreon-text);">
                                <?php 
                                $idiomas = ['es' => 'Español', 'en' => 'Inglés', 'fr' => 'Francés', 'de' => 'Alemán', 'it' => 'Italiano'];
                                echo $idiomas[$libro['idioma']] ?? ucfirst($libro['idioma']);
                                ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($libro['ubicacion_fisica'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">📍 Ubicación:</strong><br>
                            <span style="color: var(--umbreon-text);"><?php echo htmlspecialchars($libro['ubicacion_fisica']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Descripción -->
            <?php if (!empty($libro['descripcion'])): ?>
                <div class="mt-4">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📝 Descripción</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 8px; line-height: 1.6;">
                        <?php echo nl2br(htmlspecialchars($libro['descripcion'])); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Información de registro -->
            <div class="mt-4" style="border-top: 1px solid var(--umbreon-border); padding-top: 1rem;">
                <div class="row">
                    <div class="col-6">
                        <small style="color: var(--umbreon-text-muted);">
                            <strong>📅 Registrado:</strong> 
                            <?php echo date('d/m/Y H:i', strtotime($libro['created_at'])); ?>
                        </small>
                    </div>
                    <?php if (!empty($libro['updated_at'])): ?>
                        <div class="col-6">
                            <small style="color: var(--umbreon-text-muted);">
                                <strong>🔄 Actualizado:</strong> 
                                <?php echo date('d/m/Y H:i', strtotime($libro['updated_at'])); ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar con portada y acciones -->
    <div class="col-4">
        <!-- Portada -->
        <div class="card mb-4">
            <div style="height: 400px; background: linear-gradient(135deg, var(--umbreon-card), var(--umbreon-hover)); display: flex; align-items: center; justify-content: center; border-radius: 12px;">
                <?php if (!empty($libro['portada_url'])): ?>
                    <img src="<?php echo htmlspecialchars($libro['portada_url']); ?>" 
                         alt="Portada de <?php echo htmlspecialchars($libro['titulo']); ?>"
                         style="max-height: 380px; max-width: 250px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                <?php else: ?>
                    <div style="text-align: center; color: var(--umbreon-accent);">
                        <div style="font-size: 6rem; margin-bottom: 1rem;">📖</div>
                        <p>Sin portada disponible</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Acciones -->
        <div class="card">
            <div class="card-header">
                <h3>⚡ Acciones Rápidas</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="<?php echo url('libros/editar/' . $libro['id']); ?>" class="btn btn-primary">
                    ✏️ Editar Libro
                </a>
                
                <?php if ($libro['estado'] === 'disponible'): ?>
                    <a href="<?php echo url('prestamos/crear?libro_id=' . $libro['id']); ?>" class="btn btn-success">
                        📋 Crear Préstamo
                    </a>
                <?php elseif ($libro['estado'] === 'prestado'): ?>
                    <a href="<?php echo url('prestamos?libro_id=' . $libro['id']); ?>" class="btn btn-warning">
                        👁️ Ver Préstamo Activo
                    </a>
                <?php endif; ?>
                
                <a href="<?php echo url('libros'); ?>" class="btn btn-outline">
                    ⬅️ Volver a la Lista
                </a>
                
                <button onclick="confirmarEliminacion()" class="btn btn-danger">
                    🗑️ Eliminar Libro
                </button>
            </div>
        </div>
        
        <!-- Información adicional -->
        <?php if (!empty($libro['origen_api'])): ?>
            <div class="card mt-4">
                <div class="card-header">
                    <h4>🌐 Información de API</h4>
                </div>
                <p style="color: var(--umbreon-text-muted);">
                    <strong>Origen:</strong> <?php echo htmlspecialchars($libro['origen_api']); ?>
                </p>
                <small style="color: var(--umbreon-text-muted);">
                    Este libro fue importado desde una API externa
                </small>
            </div>
        <?php endif; ?>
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

<script>
function confirmarEliminacion() {
    if (confirm('¿Estás seguro de que quieres eliminar este libro? Esta acción no se puede deshacer.')) {
        window.location.href = '/libros/eliminar/<?php echo $libro['id']; ?>';
    }
}
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>