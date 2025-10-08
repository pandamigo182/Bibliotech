<?php
/**
 * Vista de detalle de categoría
 * @author Edwin Juárez
 */

$titulo = htmlspecialchars($categoria['nombre'] ?? 'Categoría');
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <!-- Información principal de la categoría -->
    <div class="col-8">
        <div class="card" style="border-left: 4px solid <?php echo $categoria['color'] ?? '#F4D03F'; ?>;">
            <div class="card-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="margin: 0; color: var(--umbreon-accent);">
                        🏷️ <?php echo htmlspecialchars($categoria['nombre']); ?>
                    </h1>
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span style="background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; color: var(--umbreon-bg); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: bold;">
                            <?php echo htmlspecialchars($categoria['slug']); ?>
                        </span>
                        <div style="width: 30px; height: 30px; background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; border-radius: 50%; border: 3px solid var(--umbreon-border);"></div>
                    </div>
                </div>
            </div>
            
            <!-- Estadísticas de libros -->
            <div class="row mb-4">
                <div class="col-4">
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 2.5rem; color: var(--umbreon-accent); font-weight: bold; margin-bottom: 0.5rem;">
                            <?php echo $categoria['total_libros'] ?? 0; ?>
                        </div>
                        <div style="color: var(--umbreon-text-muted);">Total de Libros</div>
                    </div>
                </div>
                
                <div class="col-4">
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 2.5rem; color: var(--umbreon-success); font-weight: bold; margin-bottom: 0.5rem;">
                            <?php echo substr_count($categoria['libros_titulos'] ?? '', ',') + (!empty($categoria['libros_titulos']) ? 1 : 0); ?>
                        </div>
                        <div style="color: var(--umbreon-text-muted);">Títulos Únicos</div>
                    </div>
                </div>
                
                <div class="col-4">
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 2.5rem; color: var(--umbreon-glow); font-weight: bold; margin-bottom: 0.5rem;">
                            <?php 
                            $totalLibros = $categoria['total_libros'] ?? 0;
                            $disponibles = $categoria['libros_disponibles'] ?? 0;
                            echo $totalLibros > 0 ? round(($disponibles / $totalLibros) * 100) : 0;
                            ?>%
                        </div>
                        <div style="color: var(--umbreon-text-muted);">Disponibilidad</div>
                    </div>
                </div>
            </div>
            
            <!-- Descripción -->
            <?php if (!empty($categoria['descripcion'])): ?>
                <div class="mb-4">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📝 Descripción</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px; line-height: 1.8;">
                        <?php echo nl2br(htmlspecialchars($categoria['descripcion'])); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Lista de libros de la categoría -->
            <?php if (!empty($categoria['libros_titulos'])): ?>
                <div class="mb-4">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📚 Libros en esta Categoría</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px;">
                        <?php 
                        $libros = explode(', ', $categoria['libros_titulos']);
                        $librosOrdenados = array_unique($libros);
                        sort($librosOrdenados);
                        
                        foreach ($librosOrdenados as $index => $libro): 
                        ?>
                            <div style="display: flex; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid var(--umbreon-border);">
                                <span style="color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; font-weight: bold; margin-right: 1rem; min-width: 30px;">
                                    <?php echo $index + 1; ?>.
                                </span>
                                <span style="color: var(--umbreon-text); flex: 1;">
                                    📖 <?php echo htmlspecialchars(trim($libro)); ?>
                                </span>
                                <a href="<?php echo url('libros?titulo=' . urlencode(trim($libro))); ?>" 
                                   style="color: var(--umbreon-glow); text-decoration: none; font-size: 0.875rem;">
                                    Ver detalles →
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="mb-4">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📚 Libros en esta Categoría</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 2rem; border-radius: 12px; text-align: center;">
                        <div style="font-size: 3rem; color: var(--umbreon-text-muted); margin-bottom: 1rem;">📚</div>
                        <h4 style="color: var(--umbreon-text-muted);">No hay libros en esta categoría</h4>
                        <p style="color: var(--umbreon-text-muted); margin: 1rem 0;">
                            Comienza agregando algunos libros a esta categoría.
                        </p>
                        <a href="<?php echo url('libros/crear?categoria_id=' . $categoria['id']); ?>" class="btn btn-primary">
                            ➕ Agregar Primer Libro
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Información de registro -->
            <div style="border-top: 1px solid var(--umbreon-border); padding-top: 1rem;">
                <div class="row">
                    <div class="col-6">
                        <small style="color: var(--umbreon-text-muted);">
                            <strong>📅 Creada:</strong> 
                            <?php echo date('d/m/Y H:i', strtotime($categoria['created_at'])); ?>
                        </small>
                    </div>
                    <?php if (!empty($categoria['updated_at'])): ?>
                        <div class="col-6">
                            <small style="color: var(--umbreon-text-muted);">
                                <strong>🔄 Actualizada:</strong> 
                                <?php echo date('d/m/Y H:i', strtotime($categoria['updated_at'])); ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar con acciones y estadísticas -->
    <div class="col-4">
        <!-- Vista previa del color -->
        <div class="card mb-4">
            <div style="height: 200px; background: linear-gradient(135deg, <?php echo $categoria['color'] ?? '#F4D03F'; ?>20, <?php echo $categoria['color'] ?? '#F4D03F'; ?>10); display: flex; align-items: center; justify-content: center; border-radius: 16px; position: relative;">
                <div style="font-size: 6rem; opacity: 0.3;">🏷️</div>
                <div style="position: absolute; bottom: 1rem; left: 1rem; right: 1rem; text-align: center;">
                    <div style="background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; color: var(--umbreon-bg); padding: 0.5rem 1rem; border-radius: 20px; font-weight: bold;">
                        <?php echo htmlspecialchars($categoria['nombre']); ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Acciones -->
        <div class="card mb-4">
            <div class="card-header">
                <h3>⚡ Acciones Rápidas</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="<?php echo url('categorias/editar/' . $categoria['id']); ?>" class="btn btn-primary">
                    ✏️ Editar Categoría
                </a>
                
                <?php if (($categoria['total_libros'] ?? 0) > 0): ?>
                    <a href="<?php echo url('libros?categoria_id=' . $categoria['id']); ?>" class="btn btn-success">
                        📚 Ver Todos los Libros (<?php echo $categoria['total_libros']; ?>)
                    </a>
                <?php else: ?>
                    <a href="<?php echo url('libros/crear?categoria_id=' . $categoria['id']); ?>" class="btn btn-success">
                        ➕ Agregar Primer Libro
                    </a>
                <?php endif; ?>
                
                <a href="<?php echo url('categorias'); ?>" class="btn btn-outline">
                    ⬅️ Volver a Categorías
                </a>
                
                <button onclick="confirmarEliminacion()" class="btn btn-danger">
                    🗑️ Eliminar Categoría
                </button>
            </div>
        </div>
        
        <!-- Estadísticas detalladas -->
        <div class="card mb-4">
            <div class="card-header">
                <h3>📊 Estadísticas Detalladas</h3>
            </div>
            
            <?php 
            $totalLibros = $categoria['total_libros'] ?? 0;
            $disponibles = $categoria['libros_disponibles'] ?? 0;
            $prestados = $categoria['libros_prestados'] ?? 0;
            ?>
            
            <div class="alert alert-info">
                <strong>📚 Distribución:</strong><br>
                <?php echo $disponibles; ?> disponibles, <?php echo $prestados; ?> prestados
            </div>
            
            <?php if ($totalLibros > 0): ?>
                <div class="alert alert-success">
                    <strong>📈 Popularidad:</strong><br>
                    <?php 
                    if ($totalLibros >= 20) echo "🌟 Muy popular";
                    elseif ($totalLibros >= 10) echo "📚 Popular";
                    elseif ($totalLibros >= 5) echo "📖 Moderada";
                    else echo "🌱 En crecimiento";
                    ?>
                </div>
                
                <div class="alert alert-warning">
                    <strong>🎯 Disponibilidad:</strong><br>
                    <?php 
                    $porcentajeDisponible = ($disponibles / $totalLibros) * 100;
                    if ($porcentajeDisponible >= 80) echo "✅ Excelente";
                    elseif ($porcentajeDisponible >= 60) echo "👍 Buena";
                    elseif ($porcentajeDisponible >= 40) echo "⚠️ Regular";
                    else echo "🔴 Baja";
                    ?>
                    (<?php echo round($porcentajeDisponible, 1); ?>%)
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Información del color -->
        <div class="card">
            <div class="card-header">
                <h4>🎨 Información del Color</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="width: 80px; height: 80px; background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; border-radius: 50%; margin: 0 auto 1rem; border: 3px solid var(--umbreon-border);"></div>
                
                <div class="alert alert-info">
                    <strong>Código de color:</strong><br>
                    <span style="font-family: monospace; font-size: 1.1rem;">
                        <?php echo $categoria['color'] ?? '#F4D03F'; ?>
                    </span>
                </div>
                
                <small style="color: var(--umbreon-text-muted);">
                    Este color identifica visualmente la categoría en toda la aplicación
                </small>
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

<script>
function confirmarEliminacion() {
    const totalLibros = <?php echo $categoria['total_libros'] ?? 0; ?>;
    
    if (totalLibros > 0) {
        alert('No se puede eliminar esta categoría porque tiene ' + totalLibros + ' libro(s) asociado(s).');
        return;
    }
    
    if (confirm('¿Estás seguro de que quieres eliminar esta categoría? Esta acción no se puede deshacer.')) {
        window.location.href = '<?php echo url('categorias/eliminar/' . $categoria['id']); ?>';
    }
}
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>