<?php
/**
 * Vista de lista de libros
 * @author Edwin Juárez
 */

$titulo = "Gestión de Libros";
include __DIR__ . '/../templates/header.php';
?>

<!-- Encabezado con estadísticas -->
<div class="row mb-4">
    <div class="col-8">
        <h1>📚 Gestión de Libros</h1>
        <p style="color: var(--umbreon-text-muted);">
            Administra la colección de libros de la biblioteca
        </p>
    </div>
    <div class="col-4 text-right">
        <a href="<?php echo url('libros/crear'); ?>" class="btn btn-primary">➕ Agregar Libro</a>
        <a href="<?php echo url('api/buscar'); ?>" class="btn btn-secondary">🔍 Importar API</a>
    </div>
</div>

<!-- Estadísticas rápidas -->
<div class="row mb-4">
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-accent); margin-bottom: 0.5rem;">📚</div>
            <h3><?php echo $estadisticas['total'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Total de Libros</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-success); margin-bottom: 0.5rem;">✅</div>
            <h3><?php echo $estadisticas['disponibles'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Disponibles</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-warning); margin-bottom: 0.5rem;">📋</div>
            <h3><?php echo $estadisticas['prestados'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Prestados</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-error); margin-bottom: 0.5rem;">🔧</div>
            <h3><?php echo ($estadisticas['mantenimiento'] ?? 0) + ($estadisticas['perdidos'] ?? 0); ?></h3>
            <p style="color: var(--umbreon-text-muted);">Mantenimiento</p>
        </div>
    </div>
</div>

<!-- Filtros de búsqueda -->
<div class="card mb-4">
    <div class="card-header">
        <h3>🔍 Filtros de Búsqueda</h3>
    </div>
    
    <form method="GET" action="<?php echo url('libros'); ?>">
        <div class="row">
            <div class="col-3">
                <div class="form-group">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" 
                           value="<?php echo htmlspecialchars($filtros['titulo']); ?>" 
                           placeholder="Buscar por título...">
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label class="form-label">Autor</label>
                    <input type="text" name="autor" class="form-control" 
                           value="<?php echo htmlspecialchars($filtros['autor']); ?>" 
                           placeholder="Buscar por autor...">
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label class="form-label">Categoría</label>
                    <select name="categoria_id" class="form-control">
                        <option value="">Todas las categorías</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria['id']; ?>" 
                                    <?php echo $filtros['categoria_id'] == $categoria['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categoria['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-3">
                <div class="form-group">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="disponible" <?php echo $filtros['estado'] === 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                        <option value="prestado" <?php echo $filtros['estado'] === 'prestado' ? 'selected' : ''; ?>>Prestado</option>
                        <option value="mantenimiento" <?php echo $filtros['estado'] === 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
                        <option value="perdido" <?php echo $filtros['estado'] === 'perdido' ? 'selected' : ''; ?>>Perdido</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <button type="submit" class="btn btn-primary">🔍 Buscar</button>
            <a href="<?php echo url('libros'); ?>" class="btn btn-outline">🔄 Limpiar Filtros</a>
        </div>
    </form>
</div>

<!-- Lista de libros -->
<div class="row">
    <?php if (empty($libros)): ?>
        <div class="col-12">
            <div class="card text-center">
                <div style="font-size: 4rem; color: var(--umbreon-text-muted); margin: 2rem 0;">📚</div>
                <h3>No se encontraron libros</h3>
                <p style="color: var(--umbreon-text-muted);">
                    <?php if (!empty(array_filter($filtros))): ?>
                        Intenta ajustar los filtros de búsqueda.
                    <?php else: ?>
                        Comienza agregando algunos libros a la biblioteca.
                    <?php endif; ?>
                </p>
                <div class="mt-3">
                    <a href="<?php echo url('libros/crear'); ?>" class="btn btn-primary">➕ Agregar Primer Libro</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($libros as $libro): ?>
            <div class="col-4 mb-4">
                <div class="card">
                    <!-- Portada del libro -->
                    <div style="height: 200px; background: linear-gradient(135deg, var(--umbreon-card), var(--umbreon-hover)); display: flex; align-items: center; justify-content: center; border-radius: 12px 12px 0 0;">
                        <?php if (!empty($libro['portada_url'])): ?>
                            <img src="<?php echo htmlspecialchars($libro['portada_url']); ?>" 
                                 alt="Portada de <?php echo htmlspecialchars($libro['titulo']); ?>"
                                 style="max-height: 180px; max-width: 120px; object-fit: cover; border-radius: 8px;">
                        <?php else: ?>
                            <div style="font-size: 4rem; color: var(--umbreon-accent);">📖</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-header">
                        <h4 class="card-title" style="margin-bottom: 0.5rem;">
                            <a href="<?php echo url('libros/mostrar/' . $libro['id']); ?>" 
                               style="color: var(--umbreon-accent); text-decoration: none;">
                                <?php echo htmlspecialchars($libro['titulo']); ?>
                            </a>
                        </h4>
                        
                        <?php if (!empty($libro['autor_nombre'])): ?>
                            <p style="color: var(--umbreon-glow); margin-bottom: 0.5rem;">
                                ✍️ <?php echo htmlspecialchars($libro['autor_nombre']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($libro['categoria_nombre'])): ?>
                            <span class="badge" style="background-color: <?php echo $libro['categoria_color'] ?? '#FFD700'; ?>; color: var(--umbreon-bg); font-size: 0.75rem;">
                                <?php echo htmlspecialchars($libro['categoria_nombre']); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Estado del libro -->
                    <div style="padding: 1rem;">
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
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <span style="color: <?php echo $estadoColor[$libro['estado']] ?? 'var(--umbreon-text)'; ?>;">
                                <?php echo $estadoIcono[$libro['estado']] ?? '❓'; ?>
                                <?php echo $estadoTexto[$libro['estado']] ?? 'Desconocido'; ?>
                            </span>
                            
                            <?php if (!empty($libro['anio_publicacion'])): ?>
                                <span style="color: var(--umbreon-text-muted); font-size: 0.875rem;">
                                    📅 <?php echo $libro['anio_publicacion']; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Acciones -->
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="<?php echo url('libros/mostrar/' . $libro['id']); ?>" 
                               class="btn btn-primary" style="flex: 1; font-size: 0.875rem;">
                                👁️ Ver
                            </a>
                            <a href="<?php echo url('libros/editar/' . $libro['id']); ?>" 
                               class="btn btn-secondary" style="flex: 1; font-size: 0.875rem;">
                                ✏️ Editar
                            </a>
                            
                            <?php if ($libro['estado'] === 'disponible'): ?>
                                <a href="<?php echo url('prestamos/crear?libro_id=' . $libro['id']); ?>" 
                                   class="btn btn-success" style="flex: 1; font-size: 0.875rem;">
                                    📋 Prestar
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Paginación (placeholder) -->
<?php if (!empty($libros)): ?>
    <div class="text-center mt-4">
        <div class="alert alert-info">
            Mostrando página <?php echo $pagina; ?> de resultados
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>