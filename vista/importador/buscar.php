<?php
/**
 * Vista de búsqueda en APIs externas
 * @author Edwin Juárez
 */

$titulo = "Importar desde APIs";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>🌐 Importar Libros desde APIs</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Busca e importa libros automáticamente desde fuentes externas confiables
                </p>
            </div>
            
            <form method="POST" action="<?php echo url('api/buscar'); ?>">
                <!-- Término de búsqueda -->
                <div class="form-group">
                    <label class="form-label">🔍 Término de Búsqueda *</label>
                    <input type="text" name="termino" class="form-control" required
                           value="<?php echo htmlspecialchars($_POST['termino'] ?? ''); ?>"
                           placeholder="Título del libro, autor, ISBN...">
                    <small style="color: var(--umbreon-text-muted);">
                        Puedes buscar por título, autor, ISBN o palabras clave
                    </small>
                </div>
                
                <!-- Selección de API -->
                <div class="form-group">
                    <label class="form-label">🌐 Fuente de Datos</label>
                    <div class="row">
                        <div class="col-4">
                            <label style="display: flex; align-items: center; padding: 1rem; background-color: var(--umbreon-hover); border-radius: 8px; cursor: pointer; border: 2px solid transparent;">
                                <input type="radio" name="api" value="bne" 
                                       <?php echo ($_POST['api'] ?? 'bne') === 'bne' ? 'checked' : ''; ?>
                                       style="margin-right: 0.5rem;">
                                <div>
                                    <div style="font-weight: bold; color: var(--umbreon-accent);">📚 BNE</div>
                                    <small style="color: var(--umbreon-text-muted);">Biblioteca Nacional de España</small>
                                </div>
                            </label>
                        </div>
                        
                        <div class="col-4">
                            <label style="display: flex; align-items: center; padding: 1rem; background-color: var(--umbreon-hover); border-radius: 8px; cursor: pointer; border: 2px solid transparent;">
                                <input type="radio" name="api" value="openlibrary" 
                                       <?php echo ($_POST['api'] ?? '') === 'openlibrary' ? 'checked' : ''; ?>
                                       style="margin-right: 0.5rem;">
                                <div>
                                    <div style="font-weight: bold; color: var(--umbreon-glow);">🌍 OpenLibrary</div>
                                    <small style="color: var(--umbreon-text-muted);">Biblioteca Digital Abierta</small>
                                </div>
                            </label>
                        </div>
                        
                        <div class="col-4">
                            <label style="display: flex; align-items: center; padding: 1rem; background-color: var(--umbreon-hover); border-radius: 8px; cursor: pointer; border: 2px solid transparent;">
                                <input type="radio" name="api" value="googlebooks" 
                                       <?php echo ($_POST['api'] ?? '') === 'googlebooks' ? 'checked' : ''; ?>
                                       style="margin-right: 0.5rem;">
                                <div>
                                    <div style="font-weight: bold; color: var(--umbreon-warning);">📖 Google Books</div>
                                    <small style="color: var(--umbreon-text-muted);">Base de Datos Google</small>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Opciones avanzadas -->
                <div class="form-group">
                    <label class="form-label">⚙️ Opciones Avanzadas</label>
                    <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px;">
                        <div class="row">
                            <div class="col-6">
                                <label style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="checkbox" name="incluir_portadas" value="1" checked>
                                    <span>Incluir portadas de libros</span>
                                </label>
                            </div>
                            <div class="col-6">
                                <label style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="checkbox" name="crear_autores" value="1" checked>
                                    <span>Crear autores automáticamente</span>
                                </label>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6">
                                <label style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="checkbox" name="crear_categorias" value="1" checked>
                                    <span>Crear categorías automáticamente</span>
                                </label>
                            </div>
                            <div class="col-6">
                                <label style="display: flex; align-items: center; gap: 0.5rem;">
                                    <input type="checkbox" name="verificar_duplicados" value="1" checked>
                                    <span>Verificar libros duplicados</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" style="margin: 0.5rem;">
                            🔍 Buscar en API
                        </button>
                        <a href="<?php echo url('libros'); ?>" class="btn btn-outline" style="margin: 0.5rem;">
                            📚 Ver Libros Existentes
                        </a>
                        <a href="<?php echo url('libros/crear'); ?>" class="btn btn-secondary" style="margin: 0.5rem;">
                            ➕ Agregar Manualmente
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar con información -->
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h3>💡 Fuentes de Datos</h3>
            </div>
            
            <div class="alert alert-info">
                <strong>📚 BNE (Recomendado)</strong><br>
                Biblioteca Nacional de España. Ideal para libros en español con información completa y confiable.
            </div>
            
            <div class="alert alert-success">
                <strong>🌍 OpenLibrary</strong><br>
                Biblioteca digital abierta con millones de libros. Excelente para portadas y metadatos.
            </div>
            
            <div class="alert alert-warning">
                <strong>📖 Google Books</strong><br>
                Amplia base de datos con descripciones detalladas. Útil como fuente complementaria.
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>🔍 Consejos de Búsqueda</h3>
            </div>
            
            <ul style="color: var(--umbreon-text-muted); line-height: 1.6;">
                <li><strong>Por título:</strong> "Cien años de soledad"</li>
                <li><strong>Por autor:</strong> "Gabriel García Márquez"</li>
                <li><strong>Por ISBN:</strong> "978-84-376-0494-7"</li>
                <li><strong>Por tema:</strong> "realismo mágico"</li>
                <li><strong>Combinado:</strong> "Borges ficciones"</li>
            </ul>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>📊 Estadísticas de Importación</h3>
            </div>
            
            <div style="text-align: center;">
                <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                    <div style="font-size: 1.5rem; color: var(--umbreon-accent); font-weight: bold;">0</div>
                    <small style="color: var(--umbreon-text-muted);">Libros Importados Hoy</small>
                </div>
                
                <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px;">
                    <div style="font-size: 1.5rem; color: var(--umbreon-glow); font-weight: bold;">24h</div>
                    <small style="color: var(--umbreon-text-muted);">Cache de Resultados</small>
                </div>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🌐</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "El conocimiento del mundo está al alcance de una búsqueda."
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
// Mejorar la selección visual de APIs
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="api"]');
    const labels = document.querySelectorAll('label');
    
    function updateSelection() {
        labels.forEach(label => {
            const radio = label.querySelector('input[name="api"]');
            if (radio && radio.checked) {
                label.style.borderColor = 'var(--umbreon-accent)';
                label.style.backgroundColor = 'var(--umbreon-card)';
            } else if (radio) {
                label.style.borderColor = 'transparent';
                label.style.backgroundColor = 'var(--umbreon-hover)';
            }
        });
    }
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', updateSelection);
    });
    
    updateSelection();
});

// Validación del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const termino = document.querySelector('input[name="termino"]').value.trim();
    const api = document.querySelector('input[name="api"]:checked');
    
    if (!termino) {
        e.preventDefault();
        alert('Por favor ingresa un término de búsqueda');
        return;
    }
    
    if (!api) {
        e.preventDefault();
        alert('Por favor selecciona una fuente de datos');
        return;
    }
    
    // Mostrar indicador de carga
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '🔄 Buscando...';
    submitBtn.disabled = true;
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>