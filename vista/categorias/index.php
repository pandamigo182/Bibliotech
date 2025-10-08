<?php
/**
 * Vista de lista de categorías
 * @author Edwin Juárez
 */

$titulo = "Gestión de Categorías";
include __DIR__ . '/../templates/header.php';
?>

<!-- Encabezado -->
<div class="row mb-4">
    <div class="col-8">
        <h1>🏷️ Gestión de Categorías</h1>
        <p style="color: var(--umbreon-text-muted);">
            Organiza los libros por categorías temáticas
        </p>
    </div>
    <div class="col-4 text-right">
        <a href="/categorias/crear" class="btn btn-primary">➕ Nueva Categoría</a>
        <a href="/categorias/populares" class="btn btn-secondary">🌟 Más Populares</a>
    </div>
</div>

<!-- Estadísticas -->
<div class="row mb-4">
    <div class="col-4">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-accent); margin-bottom: 0.5rem;">🏷️</div>
            <h3><?php echo $estadisticas['total_categorias'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Total Categorías</p>
        </div>
    </div>
    <div class="col-4">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-success); margin-bottom: 0.5rem;">📚</div>
            <h3><?php echo round($estadisticas['promedio_libros_por_categoria'] ?? 0, 1); ?></h3>
            <p style="color: var(--umbreon-text-muted);">Promedio Libros</p>
        </div>
    </div>
    <div class="col-4">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-glow); margin-bottom: 0.5rem;">🎨</div>
            <h3><?php echo count(array_unique(array_column($categorias, 'color'))); ?></h3>
            <p style="color: var(--umbreon-text-muted);">Colores Únicos</p>
        </div>
    </div>
</div>

<!-- Búsqueda rápida -->
<div class="card mb-4">
    <div class="card-header">
        <h3>🔍 Buscar Categorías</h3>
    </div>
    
    <form method="GET" action="/categorias">
        <div class="row">
            <div class="col-8">
                <div class="form-group">
                    <input type="text" name="q" class="form-control" 
                           value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>" 
                           placeholder="Buscar por nombre de categoría...">
                </div>
            </div>
            <div class="col-4">
                <button type="submit" class="btn btn-primary" style="width: 100%;">🔍 Buscar</button>
            </div>
        </div>
    </form>
</div>

<!-- Lista de categorías -->
<div class="row">
    <?php if (empty($categorias)): ?>
        <div class="col-12">
            <div class="card text-center">
                <div style="font-size: 4rem; color: var(--umbreon-text-muted); margin: 2rem 0;">🏷️</div>
                <h3>No se encontraron categorías</h3>
                <p style="color: var(--umbreon-text-muted);">
                    Comienza creando algunas categorías para organizar los libros.
                </p>
                <div class="mt-3">
                    <a href="/categorias/crear" class="btn btn-primary">➕ Crear Primera Categoría</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($categorias as $categoria): ?>
            <div class="col-4 mb-4">
                <div class="card" style="border-left: 4px solid <?php echo $categoria['color'] ?? '#F4D03F'; ?>;">
                    <!-- Header con color de categoría -->
                    <div style="height: 80px; background: linear-gradient(135deg, <?php echo $categoria['color'] ?? '#F4D03F'; ?>20, <?php echo $categoria['color'] ?? '#F4D03F'; ?>10); display: flex; align-items: center; justify-content: center; border-radius: 16px 16px 0 0;">
                        <div style="font-size: 3rem;">🏷️</div>
                    </div>
                    
                    <div class="card-header">
                        <h4 class="card-title">
                            <a href="/categorias/mostrar/<?php echo $categoria['id']; ?>" 
                               style="color: var(--umbreon-accent); text-decoration: none;">
                                <?php echo htmlspecialchars($categoria['nombre']); ?>
                            </a>
                        </h4>
                        
                        <div style="display: flex; align-items: center; gap: 1rem; margin-top: 0.5rem;">
                            <span style="background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; color: var(--umbreon-bg); padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.75rem; font-weight: bold;">
                                <?php echo htmlspecialchars($categoria['slug']); ?>
                            </span>
                            
                            <div style="width: 20px; height: 20px; background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; border-radius: 50%; border: 2px solid var(--umbreon-border);"></div>
                        </div>
                    </div>
                    
                    <!-- Estadísticas de libros -->
                    <div style="padding: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <div style="text-align: center;">
                                <div style="font-size: 1.5rem; color: var(--umbreon-accent); font-weight: bold;">
                                    <?php echo $categoria['total_libros'] ?? 0; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Total Libros</small>
                            </div>
                            
                            <div style="text-align: center;">
                                <div style="font-size: 1.5rem; color: var(--umbreon-success); font-weight: bold;">
                                    <?php echo $categoria['libros_disponibles'] ?? 0; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Disponibles</small>
                            </div>
                            
                            <div style="text-align: center;">
                                <div style="font-size: 1.5rem; color: var(--umbreon-warning); font-weight: bold;">
                                    <?php echo $categoria['libros_prestados'] ?? 0; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Prestados</small>
                            </div>
                        </div>
                        
                        <!-- Descripción corta -->
                        <?php if (!empty($categoria['descripcion'])): ?>
                            <div style="margin-bottom: 1rem;">
                                <p style="color: var(--umbreon-text-muted); font-size: 0.875rem; line-height: 1.4;">
                                    <?php echo htmlspecialchars(substr($categoria['descripcion'], 0, 80)); ?>
                                    <?php if (strlen($categoria['descripcion']) > 80): ?>...<?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Barra de progreso visual -->
                        <?php 
                        $totalLibros = $categoria['total_libros'] ?? 0;
                        $disponibles = $categoria['libros_disponibles'] ?? 0;
                        $prestados = $categoria['libros_prestados'] ?? 0;
                        
                        if ($totalLibros > 0):
                            $porcentajeDisponible = ($disponibles / $totalLibros) * 100;
                            $porcentajePrestado = ($prestados / $totalLibros) * 100;
                        ?>
                            <div style="margin-bottom: 1rem;">
                                <div style="background-color: var(--umbreon-hover); height: 8px; border-radius: 4px; overflow: hidden;">
                                    <div style="display: flex; height: 100%;">
                                        <div style="background-color: var(--umbreon-success); width: <?php echo $porcentajeDisponible; ?>%;"></div>
                                        <div style="background-color: var(--umbreon-warning); width: <?php echo $porcentajePrestado; ?>%;"></div>
                                    </div>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">
                                    <?php echo round($porcentajeDisponible, 1); ?>% disponible, 
                                    <?php echo round($porcentajePrestado, 1); ?>% prestado
                                </small>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Acciones -->
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/categorias/mostrar/<?php echo $categoria['id']; ?>" 
                               class="btn btn-primary" style="flex: 1; font-size: 0.875rem;">
                                👁️ Ver
                            </a>
                            <a href="/categorias/editar/<?php echo $categoria['id']; ?>" 
                               class="btn btn-secondary" style="flex: 1; font-size: 0.875rem;">
                                ✏️ Editar
                            </a>
                            
                            <?php if (($categoria['total_libros'] ?? 0) > 0): ?>
                                <a href="/libros?categoria_id=<?php echo $categoria['id']; ?>" 
                                   class="btn btn-outline" style="flex: 1; font-size: 0.875rem;">
                                    📚 Libros
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Paginación -->
<?php if (!empty($categorias)): ?>
    <div class="text-center mt-4">
        <div class="alert alert-info">
            Mostrando página <?php echo $pagina; ?> de resultados
        </div>
    </div>
<?php endif; ?>

<!-- Paleta de colores sugeridos -->
<?php if (!empty($categorias)): ?>

<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>