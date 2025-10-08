<?php
/**
 * Vista de construcción - Módulos en desarrollo
 * @author Edwin Juárez
 */

$titulo = "En construcción";
$modulo = $modulo ?? 'Módulo';
include __DIR__ . '/templates/header.php';
?>

<div class="construccion">
    <div class="construccion-icon">🚧</div>
    
    <h1>Módulo en Construcción</h1>
    
    <div class="card" style="max-width: 600px; margin: 2rem auto;">
        <div style="font-size: 3rem; color: var(--umbreon-glow); margin-bottom: 1rem;">🌙</div>
        
        <h2 style="color: var(--umbreon-accent);"><?php echo htmlspecialchars($modulo); ?></h2>
        
        <p style="color: var(--umbreon-text-muted); margin: 1.5rem 0;">
            Umbreon está trabajando duro para completar este módulo. 
            ¡Pronto estará disponible con todas sus funcionalidades!
        </p>
        
        <div class="alert alert-info">
            <strong>🔨 En desarrollo:</strong><br>
            Este módulo está siendo implementado siguiendo los estándares de 
            Bibliotech y las mejores prácticas de PHP 7.4.33.
        </div>
        
        <div style="margin-top: 2rem;">
            <a href="<?php echo url(''); ?>" class="btn btn-primary">🏠 Volver al Inicio</a>
            <a href="javascript:history.back()" class="btn btn-outline">⬅️ Regresar</a>
        </div>
    </div>
    
    <div style="margin-top: 3rem; color: var(--umbreon-text-muted);">
        <p>
            <strong>Estado del proyecto:</strong> En desarrollo activo<br>
            <strong>Próxima actualización:</strong> Próximamente<br>
            <strong>Desarrollador:</strong> Edwin Juárez
        </p>
    </div>
</div>

<?php include __DIR__ . '/templates/footer.php'; ?>