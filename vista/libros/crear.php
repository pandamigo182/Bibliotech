<?php
/**
 * Vista de formulario para crear libro
 * @author Edwin Juárez
 */

$titulo = "Agregar Nuevo Libro";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h1>➕ Agregar Nuevo Libro</h1>
                <p style="color: var(--umbreon-text-muted);">
                    Completa la información del libro para agregarlo a la biblioteca
                </p>
            </div>
            
            <form method="POST" action="/libros/crear">
                <!-- Información básica -->
                <div class="row">
                    <div class="col-12">
                        <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información Básica</h3>
                    </div>
                    
                    <div class="col-8">
                        <div class="form-group">
                            <label class="form-label">📖 Título *</label>
                            <input type="text" name="titulo" class="form-control" required
                                   placeholder="Ingresa el título del libro...">
                        </div>
                    </div>
                    
                    <div class="col-4">
                        <div class="form-group">
                            <label class="form-label">📚 ISBN</label>
                            <input type="text" name="isbn" class="form-control"
                                   placeholder="978-84-376-0494-7">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">✍️ Autor</label>
                            <select name="autor_id" class="form-control">
                                <option value="">Seleccionar autor...</option>
                                <?php foreach ($autores as $autor): ?>
                                    <option value="<?php echo $autor['id']; ?>">
                                        <?php echo htmlspecialchars($autor['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🏷️ Categoría</label>
                            <select name="categoria_id" class="form-control">
                                <option value="">Seleccionar categoría...</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option value="<?php echo $categoria['id']; ?>">
                                        <?php echo htmlspecialchars($categoria['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">📝 Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="4"
                              placeholder="Descripción del libro, sinopsis, reseña..."></textarea>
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
                                   placeholder="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                    
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-label">📄 Número de Páginas</label>
                            <input type="number" name="numero_paginas" class="form-control"
                                   min="1" placeholder="250">
                        </div>
                    </div>
                    
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-label">🌐 Idioma</label>
                            <select name="idioma" class="form-control">
                                <option value="es" selected>Español</option>
                                <option value="en">Inglés</option>
                                <option value="fr">Francés</option>
                                <option value="de">Alemán</option>
                                <option value="it">Italiano</option>
                                <option value="pt">Portugués</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-label">📍 Ubicación Física</label>
                            <input type="text" name="ubicacion_fisica" class="form-control"
                                   placeholder="Estante A-1">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🏢 Editorial</label>
                            <input type="text" name="editorial" class="form-control"
                                   placeholder="Nombre de la editorial...">
                        </div>
                    </div>
                    
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">🖼️ URL de Portada</label>
                            <input type="url" name="portada_url" class="form-control"
                                   placeholder="https://ejemplo.com/portada.jpg">
                        </div>
                    </div>
                </div>
                
                <!-- Botones de acción -->
                <div style="border-top: 1px solid var(--umbreon-border); padding-top: 2rem; margin-top: 2rem;">
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" style="margin: 0.5rem;">
                            ✅ Guardar Libro
                        </button>
                        <a href="<?php echo url('libros'); ?>" class="btn btn-outline" style="margin: 0.5rem;">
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
                <strong>📖 Título:</strong><br>
                Campo obligatorio. Ingresa el título completo del libro.
            </div>
            
            <div class="alert alert-success">
                <strong>📚 ISBN:</strong><br>
                Código único del libro. Puede ser ISBN-10 o ISBN-13.
            </div>
            
            <div class="alert alert-warning">
                <strong>✍️ Autor:</strong><br>
                Si no encuentras el autor, puedes <a href="<?php echo url('autores/crear'); ?>" style="color: var(--umbreon-accent);">crearlo aquí</a>.
            </div>
            
            <div class="alert alert-error">
                <strong>🏷️ Categoría:</strong><br>
                Ayuda a organizar los libros. <a href="<?php echo url('categorias/crear'); ?>" style="color: var(--umbreon-accent);">Crear nueva categoría</a>.
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h3>🔍 Importar desde API</h3>
            </div>
            
            <p style="color: var(--umbreon-text-muted);">
                ¿Ya tienes el ISBN? Puedes importar automáticamente la información desde APIs externas.
            </p>
            
            <a href="<?php echo url('api/buscar'); ?>" class="btn btn-secondary" style="width: 100%;">
                🌐 Buscar en APIs
            </a>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon dice...</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🌙</div>
                <p style="color: var(--umbreon-glow); font-style: italic;">
                    "¡Cada libro es una nueva aventura esperando ser descubierta!"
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
    const titulo = document.querySelector('input[name="titulo"]').value.trim();
    
    if (!titulo) {
        e.preventDefault();
        alert('El título del libro es obligatorio');
        return;
    }
    
    // Validar ISBN si se proporciona
    const isbn = document.querySelector('input[name="isbn"]').value.trim();
    if (isbn && !validarISBN(isbn)) {
        e.preventDefault();
        alert('El formato del ISBN no es válido');
        return;
    }
});

function validarISBN(isbn) {
    // Remover guiones y espacios
    isbn = isbn.replace(/[\s-]/g, '');
    
    // Validar longitud
    if (isbn.length !== 10 && isbn.length !== 13) {
        return false;
    }
    
    // Validar que sean números (excepto X en ISBN-10)
    if (isbn.length === 10) {
        return /^\d{9}[\dX]$/.test(isbn);
    } else {
        return /^\d{13}$/.test(isbn);
    }
}
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>