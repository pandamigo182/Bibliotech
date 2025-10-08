<?php
/**
 * Vista de formulario para crear autor
 * @author Edwin Juárez
 */

$titulo = "Agregar Nuevo Autor";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>➕ Agregar Nuevo Autor</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Completa la información del autor para agregarlo a la biblioteca
                </p>
            </div>
            
            <form method="POST" action="/autores/crear">
                <!-- Información básica -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información Básica</h3>
                    </div>
                    
                    <div class="col-8">
                        <div class="form-group">
                            <label class="form-label">✍️ Nombre Completo *</label>
                            <input type="text" name="nombre" class="form-control" required
                                   placeholder="Ingresa el nombre completo del autor...">
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">🌍 Nacionalidad</label>
                            <input type="text" name="nacionalidad" class="form-control"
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
                                   max="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🕊️ Fecha de Fallecimiento</label>
                            <input type="date" name="fecha_muerte" class="form-control"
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
                              placeholder="Biografía del autor, logros, obras destacadas, información relevante..."></textarea>
                </div>
                
                <!-- Imagen -->
                <div class="form-group">
                    <label class="form-label">🖼️ URL de Imagen</label>
                    <input type="url" name="imagen_url" class="form-control"
                           placeholder="https://ejemplo.com/foto-autor.jpg">
                    <small style="color: var(--umbreon-text-muted);">
                        URL de una imagen del autor (opcional)
                    </small>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" style="margin: 0.5rem;">
                            ✅ Guardar Autor
                        </button>
                        <a href="/autores" class="btn btn-outline" style="margin: 0.5rem;">
                            ❌ Cancelar
                        </a>
                        <button type="reset" class="btn btn-secondary" style="margin: 0.5rem;">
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
                <strong>✍️ Nombre:</strong><br>
                Campo obligatorio. Ingresa el nombre completo del autor.
            </div>
            
            <div class="alert alert-success">
                <strong>🌍 Nacionalidad:</strong><br>
                Ayuda a organizar y filtrar autores por país de origen.
            </div>
            
            <div class="alert alert-warning">
                <strong>📅 Fechas:</strong><br>
                Las fechas ayudan a calcular la edad y contextualizar la obra del autor.
            </div>
            
            <div class="alert alert-error">
                <strong>📝 Biografía:</strong><br>
                Información valiosa para los lectores. Incluye logros y obras destacadas.
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>📚 Después de crear</h3>
            </div>
            
            <p style="color: var(--umbreon-text-muted);">
                Una vez creado el autor, podrás:
            </p>
            
            <ul style="color: var(--umbreon-text-muted); line-height: 1.6;">
                <li>Asociar libros existentes</li>
                <li>Crear nuevos libros del autor</li>
                <li>Editar la información</li>
                <li>Ver estadísticas de sus obras</li>
            </ul>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">✍️</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "Cada autor es una ventana a mundos infinitos de conocimiento y creatividad."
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

// Validación en tiempo real de fechas
document.querySelector('input[name="fecha_nacimiento"]').addEventListener('change', function() {
    const fechaMuerte = document.querySelector('input[name="fecha_muerte"]');
    if (this.value) {
        fechaMuerte.min = this.value;
    }
});

document.querySelector('input[name="fecha_muerte"]').addEventListener('change', function() {
    const fechaNacimiento = document.querySelector('input[name="fecha_nacimiento"]');
    if (this.value) {
        fechaNacimiento.max = this.value;
    }
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>