<?php
/**
 * Vista de formulario para editar libro
 * @author Edwin Juárez
 */

$titulo = "Editar: " . htmlspecialchars($libro['titulo']);
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>✏️ Editar Libro</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Modifica la información del libro: <strong><?php echo htmlspecialchars($libro['titulo']); ?></strong>
                </p>
            </div>
            
            <form method="POST" action="/libros/editar/<?php echo $libro['id']; ?>">
                <!-- Información básica -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información Básica</h3>
                    </div>
                    
                    <div class="col-8">
                        <div class="form-group">
                            <label class="form-label">📖 Título *</label>
                            <input type="text" name="titulo" class="form-control" required
                                   value="<?php echo htmlspecialchars($libro['titulo']); ?>"
                                   placeholder="Ingresa el título del libro...">
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">📚 ISBN</label>
                            <input type="text" name="isbn" class="form-control"
                                   value="<?php echo htmlspecialchars($libro['isbn'] ?? ''); ?>"
                                   placeholder="978-84-376-0494-7">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">✍️ Autor</label>
                            <select name="autor_id" class="form-control">
                                <option value="">Seleccionar autor...</option>
                                <?php foreach ($autores as $autor): ?>
                                    <option value="<?php echo $autor['id']; ?>"
                                            <?php echo $libro['autor_id'] == $autor['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($autor['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">🏷️ Categoría</label>
                            <select name="categoria_id" class="form-control">
                                <option value="">Seleccionar categoría...</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option value="<?php echo $categoria['id']; ?>"
                                            <?php echo $libro['categoria_id'] == $categoria['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($categoria['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">📊 Estado</label>
                            <select name="estado" class="form-control">
                                <option value="disponible" <?php echo $libro['estado'] === 'disponible' ? 'selected' : ''; ?>>✅ Disponible</option>
                                <option value="prestado" <?php echo $libro['estado'] === 'prestado' ? 'selected' : ''; ?>>📋 Prestado</option>
                                <option value="mantenimiento" <?php echo $libro['estado'] === 'mantenimiento' ? 'selected' : ''; ?>>🔧 Mantenimiento</option>
                                <option value="perdido" <?php echo $libro['estado'] === 'perdido' ? 'selected' : ''; ?>>❌ Perdido</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">📝 Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="4"
                              placeholder="Descripción del libro, sinopsis, reseña..."><?php echo htmlspecialchars($libro['descripcion'] ?? ''); ?></textarea>
                </div>
                
                <!-- Detalles técnicos -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin: 2rem 0 1rem 0;">📊 Detalles Técnicos</h3>
                    </div>
                    
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-label">📅 Año de Publicación</label>
                            <input type="number" name="anio_publicacion" class="form-control"
                                   min="1000" max="<?php echo date('Y'); ?>"
                                   value="<?php echo $libro['anio_publicacion'] ?? ''; ?>"
                                   placeholder="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                    
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-label">📄 Número de Páginas</label>
                            <input type="number" name="numero_paginas" class="form-control"
                                   min="1" value="<?php echo $libro['numero_paginas'] ?? ''; ?>"
                                   placeholder="250">
                        </div>
                    </div>
                    
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-label">🌐 Idioma</label>
                            <select name="idioma" class="form-control">
                                <option value="es" <?php echo ($libro['idioma'] ?? 'es') === 'es' ? 'selected' : ''; ?>>Español</option>
                                <option value="en" <?php echo ($libro['idioma'] ?? '') === 'en' ? 'selected' : ''; ?>>Inglés</option>
                                <option value="fr" <?php echo ($libro['idioma'] ?? '') === 'fr' ? 'selected' : ''; ?>>Francés</option>
                                <option value="de" <?php echo ($libro['idioma'] ?? '') === 'de' ? 'selected' : ''; ?>>Alemán</option>
                                <option value="it" <?php echo ($libro['idioma'] ?? '') === 'it' ? 'selected' : ''; ?>>Italiano</option>
                                <option value="pt" <?php echo ($libro['idioma'] ?? '') === 'pt' ? 'selected' : ''; ?>>Portugués</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-label">📍 Ubicación Física</label>
                            <input type="text" name="ubicacion_fisica" class="form-control"
                                   value="<?php echo htmlspecialchars($libro['ubicacion_fisica'] ?? ''); ?>"
                                   placeholder="Estante A-1">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🏢 Editorial</label>
                            <input type="text" name="editorial" class="form-control"
                                   value="<?php echo htmlspecialchars($libro['editorial'] ?? ''); ?>"
                                   placeholder="Nombre de la editorial...">
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🖼️ URL de Portada</label>
                            <input type="url" name="portada_url" class="form-control"
                                   value="<?php echo htmlspecialchars($libro['portada_url'] ?? ''); ?>"
                                   placeholder="https://ejemplo.com/portada.jpg">
                        </div>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" style="margin: 0.5rem;">
                            ✅ Guardar Cambios
                        </button>
                        <a href="/libros/mostrar/<?php echo $libro['id']; ?>" class="btn btn-outline" style="margin: 0.5rem;">
                            ❌ Cancelar
                        </a>
                        <button type="reset" class="btn btn-secondary" style="margin: 0.5rem;">
                            🔄 Restaurar Valores
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar con información -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h3>📊 Información del Libro</h3>
            </div>
            
            <div style="text-align: center; margin-bottom: 1rem;">
                <?php if (!empty($libro['portada_url'])): ?>
                    <img src="<?php echo htmlspecialchars($libro['portada_url']); ?>" 
                         alt="Portada actual"
                         style="max-height: 200px; max-width: 150px; object-fit: cover; border-radius: 8px;">
                <?php else: ?>
                    <div style="font-size: 4rem; color: var(--umbreon-accent);">📖</div>
                    <p style="color: var(--umbreon-text-muted);">Sin portada</p>
                <?php endif; ?>
            </div>
            
            <div class="alert alert-info">
                <strong>📅 Creado:</strong><br>
                <?php echo date('d/m/Y H:i', strtotime($libro['created_at'])); ?>
            </div>
            
            <?php if (!empty($libro['updated_at'])): ?>
                <div class="alert alert-warning">
                    <strong>🔄 Última actualización:</strong><br>
                    <?php echo date('d/m/Y H:i', strtotime($libro['updated_at'])); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($libro['origen_api'])): ?>
                <div class="alert alert-success">
                    <strong>🌐 Importado desde:</strong><br>
                    <?php echo htmlspecialchars($libro['origen_api']); ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>⚠️ Advertencias</h4>
            </div>
            
            <?php if ($libro['estado'] === 'prestado'): ?>
                <div class="alert alert-warning">
                    <strong>📋 Libro Prestado:</strong><br>
                    Ten cuidado al cambiar el estado. Verifica que no haya préstamos activos.
                </div>
            <?php endif; ?>
            
            <div class="alert alert-error">
                <strong>🗑️ Eliminar:</strong><br>
                Si necesitas eliminar este libro, 
                <a href="javascript:confirmarEliminacion()" style="color: var(--umbreon-accent);">haz clic aquí</a>.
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
function confirmarEliminacion() {
    if (confirm('¿Estás seguro de que quieres eliminar este libro? Esta acción no se puede deshacer.')) {
        window.location.href = '/libros/eliminar/<?php echo $libro['id']; ?>';
    }
}

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const titulo = document.querySelector('input[name="titulo"]').value.trim();
    
    if (!titulo) {
        e.preventDefault();
        alert('El título del libro es obligatorio');
        return;
    }
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>