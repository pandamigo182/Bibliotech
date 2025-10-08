<?php
/**
 * Vista de error general
 * @author Edwin Juárez
 */

$titulo = "Error";
$mensaje = $mensaje ?? 'Ha ocurrido un error inesperado';
include __DIR__ . '/templates/header.php';
?>

<div class="text-center" style="padding: 4rem 2rem;">
    <div style="font-size: 6rem; color: var(--umbreon-error); margin-bottom: 2rem;">⚠️</div>
    
    <h1 style="color: var(--umbreon-error); margin-bottom: 1rem;">Error del Sistema</h1>
    
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div style="font-size: 3rem; color: var(--umbreon-text-muted); margin-bottom: 1rem;">🌙</div>
        <h3 style="color: var(--umbreon-glow);">Umbreon detectó un problema...</h3>
        
        <div class="alert alert-error" style="margin: 1.5rem 0;">
            <strong>Mensaje de error:</strong><br>
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
        
        <p style="color: var(--umbreon-text-muted); margin: 1rem 0;">
            No te preocupes, estos errores nos ayudan a mejorar el sistema.
            Puedes intentar las siguientes opciones:
        </p>
        
        <div style="margin-top: 2rem;">
            <a href="javascript:history.back()" class="btn btn-primary" style="margin: 0.5rem;">⬅️ Volver Atrás</a>
            <a href="<?php echo url(''); ?>" class="btn btn-secondary" style="margin: 0.5rem;">🏠 Ir al Inicio</a>
            <a href="javascript:location.reload()" class="btn btn-outline" style="margin: 0.5rem;">🔄 Recargar Página</a>
        </div>
    </div>
    
    <div style="margin-top: 3rem; color: var(--umbreon-text-muted);">
        <p>
            <strong>Código de error:</strong> <?php echo date('YmdHis'); ?><br>
            <strong>Hora:</strong> <?php echo date('d/m/Y H:i:s'); ?><br>
            <strong>Sistema:</strong> Bibliotech v1.0
        </p>
    </div>
</div>

<?php include __DIR__ . '/templates/footer.php'; ?>