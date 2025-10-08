<?php
/**
 * Vista de formulario para crear categoría
 * @author Edwin Juárez
 */

$titulo = "Nueva Categoría";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>➕ Nueva Categoría</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Crea una nueva categoría para organizar los libros de la biblioteca
                </p>
            </div>
            
            <form method="POST" action="<?php echo url('categorias/crear'); ?>">
                <!-- Información básica -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información Básica</h3>
                    </div>
                    
                    <div class="col-8">
                        <div class="form-group">
                            <label class="form-label">🏷️ Nombre de la Categoría *</label>
                            <input type="text" name="nombre" class="form-control" required
                                   placeholder="Ej: Ficción, Ciencia, Historia..."
                                   onkeyup="generarSlug(this.value)">
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">🔗 Slug (URL amigable)</label>
                            <input type="text" name="slug" id="slug" class="form-control"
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
                              placeholder="Describe qué tipo de libros incluye esta categoría..."></textarea>
                </div>
                
                <!-- Color de la categoría -->
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🎨 Color de la Categoría</label>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <input type="color" name="color" id="colorPicker" class="form-control" 
                                       value="#F4D03F" style="width: 80px; height: 50px; padding: 0; border-radius: 8px;">
                                <input type="text" id="colorText" class="form-control" 
                                       value="#F4D03F" placeholder="#RRGGBB"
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
                            <div id="colorPreview" style="height: 50px; background-color: #F4D03F; border-radius: 8px; border: 2px solid var(--umbreon-border); display: flex; align-items: center; justify-content: center; color: var(--umbreon-bg); font-weight: bold;">
                                Ejemplo de Categoría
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
                                    style="width: 40px; height: 40px; background-color: <?php echo $color; ?>; border: 2px solid var(--umbreon-border); border-radius: 50%; cursor: pointer; transition: transform 0.2s;"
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
                            ✅ Crear Categoría
                        </button>
                        <a href="<?php echo url('categorias'); ?>" class="btn btn-outline" style="margin: 0.5rem;">
                            ❌ Cancelar
                        </a>
                        <button type="reset" class="btn btn-secondary" style="margin: 0.5rem;" onclick="resetearFormulario()">
                            🔄 Limpiar Formulario
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar con ayuda -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h3>💡 Consejos</h3>
            </div>
            
            <div class="alert alert-info">
                <strong>🏷️ Nombre:</strong><br>
                Usa nombres claros y descriptivos como "Ficción", "Ciencia", "Historia".
            </div>
            
            <div class="alert alert-success">
                <strong>🔗 Slug:</strong><br>
                Se genera automáticamente para URLs amigables. Puedes editarlo si es necesario.
            </div>
            
            <div class="alert alert-warning">
                <strong>🎨 Color:</strong><br>
                Elige un color que represente visualmente la categoría. Evita colores muy similares.
            </div>
            
            <div class="alert alert-error">
                <strong>📝 Descripción:</strong><br>
                Ayuda a los usuarios a entender qué tipo de libros incluye la categoría.
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>📚 Ejemplos de Categorías</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background-color: var(--umbreon-hover); border-radius: 8px;">
                    <div style="width: 20px; height: 20px; background-color: #F4D03F; border-radius: 50%;"></div>
                    <span>Ficción</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background-color: var(--umbreon-hover); border-radius: 8px;">
                    <div style="width: 20px; height: 20px; background-color: #5DADE2; border-radius: 50%;"></div>
                    <span>Ciencia</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background-color: var(--umbreon-hover); border-radius: 8px;">
                    <div style="width: 20px; height: 20px; background-color: #58D68D; border-radius: 50%;"></div>
                    <span>Historia</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background-color: var(--umbreon-hover); border-radius: 8px;">
                    <div style="width: 20px; height: 20px; background-color: #AF7AC5; border-radius: 50%;"></div>
                    <span>Literatura Clásica</span>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏷️</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "Una buena organización es la clave para encontrar el conocimiento que buscas."
                </p>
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
    document.getElementById('slug').value = '';
    seleccionarColor('#F4D03F');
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
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>