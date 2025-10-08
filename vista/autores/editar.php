<?php
/**
 * Vista de formulario para editar autor
 * @author Edwin Juárez
 */

$titulo = "Editar: " . htmlspecialchars($autor['nombre']);
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>✏️ Editar Autor</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Modifica la información del autor: <strong><?php echo htmlspecialchars($autor['nombre']); ?></strong>
                </p>
            </div>
            
            <form method="POST" action="/autores/editar/<?php echo $autor['id']; ?>">
                <!-- Información básica -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información Básica</h3>
                    </div>
                    
                    <div class="col-8">
                        <div class="form-group">
                            <label class="form-label">✍️ Nombre Completo *</label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?php echo htmlspecialchars($autor['nombre']); ?>"
                                   placeholder="Ingresa el nombre completo del autor...">
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">🌍 Nacionalidad</label>
                            <input type="text" name="nacionalidad" class="form-control"
                                   value="<?php echo htmlspecialchars($autor['nacionalidad'] ?? ''); ?>"
                                   placeholder="País de origen...">
                        </div>
                    </div>
                </div>
                
                <!-- Fechas importantes -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin: 2rem 0 1rem 0;">📅 Fechas Importantes</h3>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🎂 Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control"
                                   value="<?php echo $autor['fecha_nacimiento'] ?? ''; ?>"
                                   max="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🕊️ Fecha de Fallecimiento</label>
                            <input type="date" name="fecha_muerte" class="form-control"
                                   value="<?php echo $autor['fecha_muerte'] ?? ''; ?>"
                                   max="<?php echo date('Y-m-d'); ?>">
                            <small style="color: var(--umbreon-text-muted);">
                                Dejar vacío si el autor está vivo
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Biografía -->
                <div class="form-group">
                    <label class="form-label">📝 Biografía</label>
                    <textarea name="bio" class="form-control" rows="6"
                              placeholder="Biografía del autor, logros, obras destacadas, información relevante..."><?php echo htmlspecialchars($autor['bio'] ?? ''); ?></textarea>
                </div>
                
                <!-- Imagen -->
                <div class="form-group">
                    <label class="form-label">🖼️ URL de Imagen</label>
                    <input type="url" name="imagen_url" class="form-control"
                           value="<?php echo htmlspecialchars($autor['imagen_url'] ?? ''); ?>"
                           placeholder="https://ejemplo.com/foto-autor.jpg">
                    <small style="color: var(--umbreon-text-muted);">
                        URL de una imagen del autor (opcional)
                    </small>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" style="margin: 0.5rem;">
                            ✅ Guardar Cambios
                        </button>
                        <a href="/autores/mostrar/<?php echo $autor['id']; ?>" class="btn btn-outline" style="margin: 0.5rem;">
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
                <h3>📊 Información del Autor</h3>
            </div>
            
            <div style="text-align: center; margin-bottom: 1rem;">
                <?php if (!empty($autor['imagen_url'])): ?>
                    <img src="<?php echo htmlspecialchars($autor['imagen_url']); ?>" 
                         alt="Imagen actual"
                         style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 3px solid var(--umbreon-accent);">
                <?php else: ?>
                    <div style="font-size: 4rem; color: var(--umbreon-accent);">✍️</div>
                    <p style="color: var(--umbreon-text-muted);">Sin imagen</p>
                <?php endif; ?>
            </div>
            
            <div class="alert alert-info">
                <strong>📅 Creado:</strong><br>
                <?php echo date('d/m/Y H:i', strtotime($autor['created_at'])); ?>
            </div>
            
            <?php if (!empty($autor['updated_at'])): ?>
                <div class="alert alert-warning">
                    <strong>🔄 Última actualización:</strong><br>
                    <?php echo date('d/m/Y H:i', strtotime($autor['updated_at'])); ?>
                </div>
            <?php endif; ?>
            
            <!-- Estadísticas si las hay -->
            <?php if (isset($autor['total_libros'])): ?>
                <div class="alert alert-success">
                    <strong>📚 Libros asociados:</strong><br>
                    <?php echo $autor['total_libros']; ?> libro(s)
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>⚠️ Advertencias</h4>
            </div>
            
            <div class="alert alert-warning">
                <strong>✍️ Cambio de nombre:</strong><br>
                Si cambias el nombre, puede afectar las búsquedas existentes.
            </div>
            
            <div class="alert alert-error">
                <strong>🗑️ Eliminar:</strong><br>
                Si necesitas eliminar este autor, 
                <a href="javascript:confirmarEliminacion()" style="color: var(--umbreon-accent);">haz clic aquí</a>.
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🔗 Enlaces Rápidos</h4>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="/autores/mostrar/<?php echo $autor['id']; ?>" class="btn btn-outline">
                    👁️ Ver Perfil Completo
                </a>
                <a href="/libros?autor=<?php echo urlencode($autor['nombre']); ?>" class="btn btn-secondary">
                    📚 Ver Libros del Autor
                </a>
                <a href="/libros/crear?autor_id=<?php echo $autor['id']; ?>" class="btn btn-success">
                    ➕ Agregar Nuevo Libro
                </a>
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
    if (confirm('¿Estás seguro de que quieres eliminar este autor? Esta acción no se puede deshacer.')) {
        window.location.href = '/autores/eliminar/<?php echo $autor['id']; ?>';
    }
}

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const nombre = document.querySelector('input[name="nombre"]').value.trim();
    
    if (!nombre) {
        e.preventDefault();
        alert('El nombre del autor es obligatorio');
        return;
    }
    
    // Validar fechas
    const fechaNacimiento = document.querySelector('input[name="fecha_nacimiento"]').value;
    const fechaMuerte = document.querySelector('input[name="fecha_muerte"]').value;
    
    if (fechaNacimiento && fechaMuerte) {
        if (new Date(fechaMuerte) <= new Date(fechaNacimiento)) {
            e.preventDefault();
            alert('La fecha de fallecimiento debe ser posterior a la fecha de nacimiento');
            return;
        }
    }
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>