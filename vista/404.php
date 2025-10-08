<?php
/**
 * Vista 404 - Página no encontrada
 * @author Edwin Juárez
 */

$titulo = "Página no encontrada";
include __DIR__ . '/templates/header.php';
?>

<div class="text-center" style="padding: 4rem 2rem;">
    <div style="font-size: 8rem; color: var(--umbreon-glow); margin-bottom: 2rem;">🌙</div>
    
    <h1 style="color: var(--umbreon-accent); margin-bottom: 1rem;">404 - Página no encontrada</h1>
    
    <p style="font-size: 1.2rem; color: var(--umbreon-text-muted); margin-bottom: 2rem;">
        ¡Oops! Parece que Umbreon no puede encontrar esta página en la biblioteca.
    </p>
    
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div style="font-size: 3rem; color: var(--umbreon-warning); margin-bottom: 1rem;">😴</div>
        <h3 style="color: var(--umbreon-glow);">Umbreon está confundido...</h3>
        <p style="color: var(--umbreon-text-muted); margin: 1rem 0;">
            La página que buscas no existe o ha sido movida. 
            ¿Quizás quieras explorar alguna de estas opciones?
        </p>
        
        <div style="margin-top: 2rem;">
            <a href="<?php echo url(''); ?>" class="btn btn-primary" style="margin: 0.5rem;">🏠 Volver al Inicio</a>
            <a href="<?php echo url('libros'); ?>" class="btn btn-secondary" style="margin: 0.5rem;">📚 Ver Libros</a>
            <a href="<?php echo url('prestamos'); ?>" class="btn btn-outline" style="margin: 0.5rem;">📋 Préstamos</a>
        </div>
    </div>
    
    <div class="alert alert-info" style="max-width: 500px; margin: 2rem auto;">
        <strong>💡 Consejo:</strong> Verifica que la URL esté escrita correctamente o 
        usa la navegación principal para encontrar lo que buscas.
    </div>
</div>

<?php include __DIR__ . '/templates/footer.php'; ?>