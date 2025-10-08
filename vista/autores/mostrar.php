<?php
/**
 * Vista de detalle de autor
 * @author Edwin Juárez
 */

$titulo = htmlspecialchars($autor['nombre'] ?? 'Autor');
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <!-- Información principal del autor -->
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="margin: 0; color: var(--umbreon-accent);">
                        ✍️ <?php echo htmlspecialchars($autor['nombre']); ?>
                    </h1>
                    
                    <?php if (!empty($autor['nacionalidad'])): ?>
                        <span class="badge" style="background-color: var(--umbreon-glow); color: var(--umbreon-bg); padding: 0.5rem 1rem; font-size: 1rem;">
                            🌍 <?php echo htmlspecialchars($autor['nacionalidad']); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Información biográfica -->
            <div class="row">
                <div class="col-6">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📋 Información Personal</h3>
                    
                    <?php if (!empty($autor['fecha_nacimiento'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">🎂 Fecha de Nacimiento:</strong><br>
                            <span style="color: var(--umbreon-text);">
                                <?php echo date('d/m/Y', strtotime($autor['fecha_nacimiento'])); ?>
                            </span>
                            <?php if ($edad): ?>
                                <span style="color: var(--umbreon-text-muted); font-size: 0.875rem;">
                                    (<?php echo $edad; ?> años<?php echo !empty($autor['fecha_muerte']) ? ' al morir' : ''; ?>)
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($autor['fecha_muerte'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">🕊️ Fecha de Fallecimiento:</strong><br>
                            <span style="color: var(--umbreon-text);">
                                <?php echo date('d/m/Y', strtotime($autor['fecha_muerte'])); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($autor['nacionalidad'])): ?>
                        <div class="mb-3">
                            <strong style="color: var(--umbreon-accent);">🌍 Nacionalidad:</strong><br>
                            <span style="color: var(--umbreon-text);"><?php echo htmlspecialchars($autor['nacionalidad']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-6">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📊 Estadísticas de Libros</h3>
                    
                    <div class="row">
                        <div class="col-4 text-center">
                            <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; margin-bottom: 1rem;">
                                <div style="font-size: 2rem; color: var(--umbreon-accent); font-weight: bold;">
                                    <?php echo $autor['total_libros'] ?? 0; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Total Libros</small>
                            </div>
                        </div>
                        
                        <div class="col-4 text-center">
                            <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; margin-bottom: 1rem;">
                                <div style="font-size: 2rem; color: var(--umbreon-success); font-weight: bold;">
                                    <?php echo substr_count($autor['libros_titulos'] ?? '', ',') + (!empty($autor['libros_titulos']) ? 1 : 0); ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Obras</small>
                            </div>
                        </div>
                        
                        <div class="col-4 text-center">
                            <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 12px; margin-bottom: 1rem;">
                                <div style="font-size: 2rem; color: var(--umbreon-info); font-weight: bold;">
                                    <?php echo !empty($autor['fecha_muerte']) ? '🕊️' : '💚'; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">
                                    <?php echo !empty($autor['fecha_muerte']) ? 'Fallecido' : 'Vivo'; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Biografía -->
            <?php if (!empty($autor['bio'])): ?>
                <div class="mt-4">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📝 Biografía</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px; line-height: 1.8;">
                        <?php echo nl2br(htmlspecialchars($autor['bio'])); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Lista de libros -->
            <?php if (!empty($autor['libros_titulos'])): ?>
                <div class="mt-4">
                    <h3 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📚 Obras Publicadas</h3>
                    <div style="background-color: var(--umbreon-hover); padding: 1.5rem; border-radius: 12px;">
                        <?php 
                        $libros = explode(', ', $autor['libros_titulos']);
                        foreach ($libros as $index => $libro): 
                        ?>
                            <div style="display: flex; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--umbreon-border);">
                                <span style="color: var(--umbreon-accent); font-weight: bold; margin-right: 1rem;">
                                    <?php echo $index + 1; ?>.
                                </span>
                                <span style="color: var(--umbreon-text);">
                                    <?php echo htmlspecialchars(trim($libro)); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Información de registro -->
            <div class="mt-4" style="border-top: 1px solid var(--umbreon-border); padding-top: 1rem;">
                <div class="row">
                    <div class="col-6">
                        <small style="color: var(--umbreon-text-muted);">
                            <strong>📅 Registrado:</strong> 
                            <?php echo date('d/m/Y H:i', strtotime($autor['created_at'])); ?>
                        </small>
                    </div>
                    <?php if (!empty($autor['updated_at'])): ?>
                        <div class="col-6">
                            <small style="color: var(--umbreon-text-muted);">
                                <strong>🔄 Actualizado:</strong> 
                                <?php echo date('d/m/Y H:i', strtotime($autor['updated_at'])); ?>
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar con imagen y acciones -->
    <div class="col-4">
        <!-- Imagen del autor -->
        <div class="card mb-4">
            <div style="height: 400px; background: var(--umbreon-gradient); display: flex; align-items: center; justify-content: center; border-radius: 16px;">
                <?php if (!empty($autor['imagen_url'])): ?>
                    <img src="<?php echo htmlspecialchars($autor['imagen_url']); ?>" 
                         alt="Foto de <?php echo htmlspecialchars($autor['nombre']); ?>"
                         style="max-height: 380px; max-width: 280px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
                <?php else: ?>
                    <div style="text-align: center; color: var(--umbreon-accent);">
                        <div style="font-size: 6rem; margin-bottom: 1rem;">✍️</div>
                        <p>Sin imagen disponible</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Acciones -->
        <div class="card">
            <div class="card-header">
                <h3>⚡ Acciones Rápidas</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="/autores/editar/<?php echo $autor['id']; ?>" class="btn btn-primary">
                    ✏️ Editar Autor
                </a>
                
                <?php if (($autor['total_libros'] ?? 0) > 0): ?>
                    <a href="/libros?autor=<?php echo urlencode($autor['nombre']); ?>" class="btn btn-success">
                        📚 Ver Libros (<?php echo $autor['total_libros']; ?>)
                    </a>
                <?php else: ?>
                    <a href="/libros/crear?autor_id=<?php echo $autor['id']; ?>" class="btn btn-success">
                        ➕ Agregar Primer Libro
                    </a>
                <?php endif; ?>
                
                <a href="/autores" class="btn btn-outline">
                    ⬅️ Volver a la Lista
                </a>
                
                <button onclick="confirmarEliminacion()" class="btn btn-danger">
                    🗑️ Eliminar Autor
                </button>
            </div>
        </div>
        
        <!-- Información adicional -->
        <div class="card mt-4">
            <div class="card-header">
                <h4>🌙 Umbreon Stats</h4>
            </div>
            
            <div style="text-align: center; padding: 1rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">
                    <?php echo !empty($autor['fecha_muerte']) ? '🕊️' : '💚'; ?>
                </div>
                
                <?php if ($edad): ?>
                    <div class="alert alert-info">
                        <strong>Edad:</strong> <?php echo $edad; ?> años
                        <?php echo !empty($autor['fecha_muerte']) ? ' (al fallecer)' : ' (actual)'; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (($autor['total_libros'] ?? 0) > 0): ?>
                    <div class="alert alert-success">
                        <strong>Productividad:</strong><br>
                        <?php 
                        $productividad = $autor['total_libros'];
                        if ($productividad >= 10) echo "🌟 Muy prolífico";
                        elseif ($productividad >= 5) echo "📚 Prolífico";
                        elseif ($productividad >= 2) echo "✍️ Activo";
                        else echo "🌱 Emergente";
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Mensajes de sesión -->
<?php if (isset($_SESSION['mensaje_exito'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_SESSION['mensaje_exito']); ?>
    </div>
    <?php unset($_SESSION['mensaje_exito']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['mensaje_error'])): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($_SESSION['mensaje_error']); ?>
    </div>
    <?php unset($_SESSION['mensaje_error']); ?>
<?php endif; ?>

<script>
function confirmarEliminacion() {
    const totalLibros = <?php echo $autor['total_libros'] ?? 0; ?>;
    
    if (totalLibros > 0) {
        alert('No se puede eliminar este autor porque tiene ' + totalLibros + ' libro(s) asociado(s).');
        return;
    }
    
    if (confirm('¿Estás seguro de que quieres eliminar este autor? Esta acción no se puede deshacer.')) {
        window.location.href = '/autores/eliminar/<?php echo $autor['id']; ?>';
    }
}
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>