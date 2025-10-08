<?php
/**
 * Vista de formulario para editar categoría
 * @author Edwin Juárez
 */

$titulo = "Editar: " . htmlspecialchars($categoria['nombre']);
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>✏️ Editar Categoría</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Modifica la información de la categoría: <strong><?php echo htmlspecialchars($categoria['nombre']); ?></strong>
                </p>
            </div>
            
            <form method="POST" action="<?php echo url('categorias/editar/' . $categoria['id']); ?>">
                <!-- Información básica -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información Básica</h3>
                    </div>
                    
                    <div class="col-8">
                        <div class="form-group">
                            <label class="form-label">🏷️ Nombre de la Categoría *</label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?php echo htmlspecialchars($categoria['nombre']); ?>"
                                   placeholder="Ej: Ficción, Ciencia, Historia..."
                                   onkeyup="generarSlug(this.value)">
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">🔗 Slug (URL amigable)</label>
                            <input type="text" name="slug" id="slug" class="form-control"
                                   value="<?php echo htmlspecialchars($categoria['slug']); ?>"
                                   placeholder="ficcion, ciencia, historia..."
                                   style="font-family: monospace;">
                            <small style="color: var(--umbreon-text-muted);">
                                Se genera automáticamente
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Descripción -->
                <div class="form-group">
                    <label class="form-label">📝 Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="4"
                              placeholder="Describe qué tipo de libros incluye esta categoría..."><?php echo htmlspecialchars($categoria['descripcion'] ?? ''); ?></textarea>
                </div>
                
                <!-- Color de la categoría -->
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🎨 Color de la Categoría</label>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <input type="color" name="color" id="colorPicker" class="form-control" 
                                       value="<?php echo $categoria['color'] ?? '#F4D03F'; ?>" 
                                       style="width: 80px; height: 50px; padding: 0; border-radius: 8px;">
                                <input type="text" id="colorText" class="form-control" 
                                       value="<?php echo $categoria['color'] ?? '#F4D03F'; ?>" 
                                       placeholder="#RRGGBB"
                                       style="font-family: monospace;">
                            </div>
                            <small style="color: var(--umbreon-text-muted);">
                                Este color se usará para identificar visualmente la categoría
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">👁️ Vista Previa</label>
                            <div id="colorPreview" style="height: 50px; background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; border-radius: 8px; border: 2px solid var(--umbreon-border); display: flex; align-items: center; justify-content: center; color: var(--umbreon-bg); font-weight: bold;">
                                <?php echo htmlspecialchars($categoria['nombre']); ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Colores predefinidos -->
                <div class="form-group">
                    <label class="form-label">🎨 Colores Sugeridos</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        <?php 
                        $coloresSugeridos = [
                            '#F4D03F' => 'Dorado',
                            '#5DADE2' => 'Azul',
                            '#58D68D' => 'Verde',
                            '#F39C12' => 'Naranja',
                            '#EC7063' => 'Rojo',
                            '#AF7AC5' => 'Púrpura',
                            '#85C1E9' => 'Azul Claro',
                            '#F8C471' => 'Amarillo',
                            '#82E0AA' => 'Verde Claro',
                            '#F1948A' => 'Rosa'
                        ];
                        
                        foreach ($coloresSugeridos as $color => $nombre): 
                        ?>
                            <button type="button" onclick="seleccionarColor('<?php echo $color; ?>')"
                                    style="width: 40px; height: 40px; background-color: <?php echo $color; ?>; border: 2px solid <?php echo $categoria['color'] === $color ? 'var(--umbreon-accent)' : 'var(--umbreon-border)'; ?>; border-radius: 50%; cursor: pointer; transition: transform 0.2s;"
                                    title="<?php echo $nombre; ?>"
                                    onmouseover="this.style.transform='scale(1.1)'"
                                    onmouseout="this.style.transform='scale(1)'">
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" style="margin: 0.5rem;">
                            ✅ Guardar Cambios
                        </button>
                        <a href="<?php echo url('categorias/mostrar/' . $categoria['id']); ?>" class="btn btn-outline" style="margin: 0.5rem;">
                            ❌ Cancelar
                        </a>
                        <button type="reset" class="btn btn-secondary" style="margin: 0.5rem;" onclick="resetearFormulario()">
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
                <h3>📊 Información de la Categoría</h3>
            </div>
            
            <div style="text-align: center; margin-bottom: 1rem;">
                <div style="width: 100px; height: 100px; background-color: <?php echo $categoria['color'] ?? '#F4D03F'; ?>; border-radius: 50%; margin: 0 auto; border: 3px solid var(--umbreon-border); display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                    🏷️
                </div>
                <p style="color: var(--umbreon-text-muted); margin-top: 1rem;">
                    Color actual de la categoría
                </p>
            </div>
            
            <div class="alert alert-info">
                <strong>📅 Creada:</strong><br>
                <?php echo date('d/m/Y H:i', strtotime($categoria['created_at'])); ?>
            </div>
            
            <?php if (!empty($categoria['updated_at'])): ?>
                <div class="alert alert-warning">
                    <strong>🔄 Última actualización:</strong><br>
                    <?php echo date('d/m/Y H:i', strtotime($categoria['updated_at'])); ?>
                </div>
            <?php endif; ?>
            
            <!-- Estadísticas si las hay -->
            <?php if (isset($categoria['total_libros'])): ?>
                <div class="alert alert-success">
                    <strong>📚 Libros asociados:</strong><br>
                    <?php echo $categoria['total_libros']; ?> libro(s)
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>⚠️ Advertencias</h4>
            </div>
            
            <div class="alert alert-warning">
                <strong>🏷️ Cambio de nombre:</strong><br>
                Si cambias el nombre, puede afectar las búsquedas y filtros existentes.
            </div>
            
            <div class="alert alert-info">
                <strong>🎨 Cambio de color:</strong><br>
                El nuevo color se aplicará inmediatamente en toda la aplicación.
            </div>
            
            <div class="alert alert-error">
                <strong>🗑️ Eliminar:</strong><br>
                Si necesitas eliminar esta categoría, 
                <a href="javascript:confirmarEliminacion()" style="color: var(--umbreon-accent);">haz clic aquí</a>.
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🔗 Enlaces Rápidos</h4>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="<?php echo url('categorias/mostrar/' . $categoria['id']); ?>" class="btn btn-outline">
                    👁️ Ver Categoría Completa
                </a>
                <a href="<?php echo url('libros?categoria_id=' . $categoria['id']); ?>" class="btn btn-secondary">
                    📚 Ver Libros de la Categoría
                </a>
                <a href="<?php echo url('libros/crear?categoria_id=' . $categoria['id']); ?>" class="btn btn-success">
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
// Generar slug automáticamente
function generarSlug(nombre) {
    let slug = nombre.toLowerCase()
        .replace(/[áàäâ]/g, 'a')
        .replace(/[éèëê]/g, 'e')
        .replace(/[íìïî]/g, 'i')
        .replace(/[óòöô]/g, 'o')
        .replace(/[úùüû]/g, 'u')
        .replace(/ñ/g, 'n')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    
    document.getElementById('slug').value = slug;
}

// Seleccionar color predefinido
function seleccionarColor(color) {
    document.getElementById('colorPicker').value = color;
    document.getElementById('colorText').value = color;
    actualizarVistaPrevia(color);
}

// Actualizar vista previa del color
function actualizarVistaPrevia(color) {
    const preview = document.getElementById('colorPreview');
    preview.style.backgroundColor = color;
    
    // Calcular si usar texto blanco o negro basado en el brillo del color
    const r = parseInt(color.substr(1, 2), 16);
    const g = parseInt(color.substr(3, 2), 16);
    const b = parseInt(color.substr(5, 2), 16);
    const brightness = (r * 299 + g * 587 + b * 114) / 1000;
    
    preview.style.color = brightness > 128 ? '#000000' : '#FFFFFF';
}

// Sincronizar color picker con input de texto
document.getElementById('colorPicker').addEventListener('change', function() {
    document.getElementById('colorText').value = this.value;
    actualizarVistaPrevia(this.value);
});

document.getElementById('colorText').addEventListener('input', function() {
    if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
        document.getElementById('colorPicker').value = this.value;
        actualizarVistaPrevia(this.value);
    }
});

// Resetear formulario
function resetearFormulario() {
    const colorOriginal = '<?php echo $categoria['color'] ?? '#F4D03F'; ?>';
    const nombreOriginal = '<?php echo htmlspecialchars($categoria['nombre']); ?>';
    const slugOriginal = '<?php echo htmlspecialchars($categoria['slug']); ?>';
    
    document.querySelector('input[name="nombre"]').value = nombreOriginal;
    document.getElementById('slug').value = slugOriginal;
    seleccionarColor(colorOriginal);
    document.getElementById('colorPreview').textContent = nombreOriginal;
}

function confirmarEliminacion() {
    if (confirm('¿Estás seguro de que quieres eliminar esta categoría? Esta acción no se puede deshacer.')) {
        window.location.href = '<?php echo url('categorias/eliminar/' . $categoria['id']); ?>';
    }
}

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const nombre = document.querySelector('input[name="nombre"]').value.trim();
    const color = document.querySelector('input[name="color"]').value;
    
    if (!nombre) {
        e.preventDefault();
        alert('El nombre de la categoría es obligatorio');
        return;
    }
    
    if (!/^#[0-9A-Fa-f]{6}$/.test(color)) {
        e.preventDefault();
        alert('El color debe estar en formato hexadecimal válido (#RRGGBB)');
        return;
    }
});

// Inicializar vista previa
document.addEventListener('DOMContentLoaded', function() {
    const colorActual = '<?php echo $categoria['color'] ?? '#F4D03F'; ?>';
    actualizarVistaPrevia(colorActual);
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>