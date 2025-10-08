<?php
/**
 * Vista de búsqueda de libros
 * @author Edwin Juárez
 */

$titulo = "Buscar Libros";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>🔍 Búsqueda Avanzada de Libros</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Encuentra libros por título, autor, categoría, ISBN o cualquier combinación
                </p>
            </div>
            
            <!-- Formulario de búsqueda -->
            <form method="GET" action="<?php echo url('libros/buscar'); ?>">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">📖 Título del Libro</label>
                            <input type="text" name="titulo" class="form-control" 
                                   value="<?php echo htmlspecialchars($_GET['titulo'] ?? ''); ?>"
                                   placeholder="Buscar por título...">
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">✍️ Autor</label>
                            <input type="text" name="autor" class="form-control" 
                                   value="<?php echo htmlspecialchars($_GET['autor'] ?? ''); ?>"
                                   placeholder="Buscar por autor...">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">📚 ISBN</label>
                            <input type="text" name="isbn" class="form-control" 
                                   value="<?php echo htmlspecialchars($_GET['isbn'] ?? ''); ?>"
                                   placeholder="ISBN del libro...">
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">🏷️ Categoría</label>
                            <select name="categoria" class="form-control">
                                <option value="">Todas las categorías</option>
                                <?php if (isset($categorias)): ?>
                                    <?php foreach ($categorias as $categoria): ?>
                                        <option value="<?php echo $categoria['id']; ?>" 
                                                <?php echo ($_GET['categoria'] ?? '') == $categoria['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">📊 Estado</label>
                            <select name="estado" class="form-control">
                                <option value="">Todos los estados</option>
                                <option value="disponible" <?php echo ($_GET['estado'] ?? '') === 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                                <option value="prestado" <?php echo ($_GET['estado'] ?? '') === 'prestado' ? 'selected' : ''; ?>>Prestado</option>
                                <option value="mantenimiento" <?php echo ($_GET['estado'] ?? '') === 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="text-center" style="margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="margin: 0.5rem;">
                        🔍 Buscar Libros
                    </button>
                    <a href="<?php echo url('libros/buscar'); ?>" class="btn btn-outline" style="margin: 0.5rem;">
                        🔄 Limpiar Búsqueda
                    </a>
                    <a href="<?php echo url('libros'); ?>" class="btn btn-secondary" style="margin: 0.5rem;">
                        📚 Ver Todos los Libros
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Resultados de búsqueda -->
        <?php if (!empty($termino) || !empty(array_filter($_GET))): ?>
            <div class="card mt-4">
                <div class="card-header">
                    <h3>📋 Resultados de Búsqueda</h3>
                    <?php if (!empty($termino)): ?>
                        <p style="color: var(--umbreon-text-muted);">
                            Búsqueda: "<strong><?php echo htmlspecialchars($termino); ?></strong>"
                        </p>
                    <?php endif; ?>
                </div>
                
                <?php if (empty($libros)): ?>
                    <div style="text-align: center; padding: 3rem;">
                        <div style="font-size: 4rem; color: var(--umbreon-text-muted); margin-bottom: 1rem;">🔍</div>
                        <h3>No se encontraron libros</h3>
                        <p style="color: var(--umbreon-text-muted);">
                            Intenta ajustar los criterios de búsqueda o usar términos más generales.
                        </p>
                    </div>
                <?php else: ?>
                    <div style="padding: 1rem;">
                        <p style="color: var(--umbreon-glow); margin-bottom: 1rem;">
                            <strong><?php echo count($libros); ?> libro(s) encontrado(s)</strong>
                        </p>
                        
                        <div class="row">
                            <?php foreach ($libros as $libro): ?>
                                <div class="col-6 mb-3">
                                    <div class="card" style="border-left: 4px solid var(--umbreon-accent);">
                                        <div style="padding: 1rem;">
                                            <h4 style="color: var(--umbreon-accent); margin-bottom: 0.5rem;">
                                                <a href="<?php echo url('libros/mostrar/' . $libro['id']); ?>" 
                                                   style="color: var(--umbreon-accent); text-decoration: none;">
                                                    📖 <?php echo htmlspecialchars($libro['titulo']); ?>
                                                </a>
                                            </h4>
                                            
                                            <?php if (!empty($libro['autor_nombre'])): ?>
                                                <p style="color: var(--umbreon-glow); margin-bottom: 0.5rem;">
                                                    ✍️ <?php echo htmlspecialchars($libro['autor_nombre']); ?>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($libro['categoria_nombre'])): ?>
                                                <span class="badge" style="background-color: <?php echo $libro['categoria_color'] ?? '#F4D03F'; ?>; color: var(--umbreon-bg); font-size: 0.75rem;">
                                                    <?php echo htmlspecialchars($libro['categoria_nombre']); ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <div style="margin-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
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
                                                ?>
                                                
                                                <span style="color: <?php echo $estadoColor[$libro['estado']] ?? 'var(--umbreon-text)'; ?>;">
                                                    <?php echo $estadoIcono[$libro['estado']] ?? '❓'; ?>
                                                    <?php echo ucfirst($libro['estado']); ?>
                                                </span>
                                                
                                                <a href="<?php echo url('libros/mostrar/' . $libro['id']); ?>" 
                                                   class="btn btn-primary" style="font-size: 0.875rem; padding: 0.25rem 0.75rem;">
                                                    Ver Detalles
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Sidebar con ayuda -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h3>💡 Consejos de Búsqueda</h3>
            </div>
            
            <div class="alert alert-info">
                <strong>🔍 Búsqueda por título:</strong><br>
                Puedes usar palabras parciales. Ej: "cien años" encontrará "Cien años de soledad"
            </div>
            
            <div class="alert alert-success">
                <strong>✍️ Búsqueda por autor:</strong><br>
                Busca por nombre o apellido. Ej: "García" o "Márquez"
            </div>
            
            <div class="alert alert-warning">
                <strong>📚 Búsqueda por ISBN:</strong><br>
                Usa el código completo o parcial. Funciona con ISBN-10 e ISBN-13
            </div>
            
            <div class="alert alert-error">
                <strong>🎯 Búsqueda combinada:</strong><br>
                Combina varios criterios para resultados más precisos
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>🔥 Búsquedas Populares</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="<?php echo url('libros/buscar?estado=disponible'); ?>" class="btn btn-outline">
                    ✅ Libros Disponibles
                </a>
                <a href="<?php echo url('libros/buscar?estado=prestado'); ?>" class="btn btn-outline">
                    📋 Libros Prestados
                </a>
                <?php if (isset($categorias) && !empty($categorias)): ?>
                    <?php foreach (array_slice($categorias, 0, 3) as $categoria): ?>
                        <a href="<?php echo url('libros/buscar?categoria=' . $categoria['id']); ?>" class="btn btn-outline">
                            🏷️ <?php echo htmlspecialchars($categoria['nombre']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "La búsqueda perfecta es como encontrar una estrella en la noche: requiere paciencia y precisión."
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>