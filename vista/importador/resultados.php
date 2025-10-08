<?php
/**
 * Vista de resultados de búsqueda en APIs
 * @author Edwin Juárez
 */

$titulo = "Resultados de Importación";
include __DIR__ . '/../templates/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h1>🔍 Resultados de Búsqueda</h1>
                        <p style="color: var(--umbreon-text-muted);">
                            Búsqueda: "<strong><?php echo htmlspecialchars($termino); ?></strong>" en 
                            <span style="color: var(--umbreon-accent);"><?php echo strtoupper($api); ?></span>
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo url('api/buscar'); ?>" class="btn btn-outline">🔍 Nueva Búsqueda</a>
                    </div>
                </div>
            </div>
            
            <?php if (empty($resultados)): ?>
                <!-- Sin resultados -->
                <div style="text-align: center; padding: 4rem;">
                    <div style="font-size: 4rem; color: var(--umbreon-text-muted); margin-bottom: 2rem;">📚</div>
                    <h3>No se encontraron resultados</h3>
                    <p style="color: var(--umbreon-text-muted); margin-bottom: 2rem;">
                        No se encontraron libros para "<strong><?php echo htmlspecialchars($termino); ?></strong>" en <?php echo strtoupper($api); ?>.
                    </p>
                    
                    <div class="alert alert-info" style="max-width: 500px; margin: 0 auto;">
                        <strong>💡 Sugerencias:</strong><br>
                        • Intenta con términos más generales<br>
                        • Verifica la ortografía<br>
                        • Prueba con otra API<br>
                        • Busca por autor en lugar de título
                    </div>
                    
                    <div style="margin-top: 2rem;">
                        <a href="<?php echo url('api/buscar'); ?>" class="btn btn-primary">🔍 Intentar Nueva Búsqueda</a>
                        <a href="<?php echo url('libros/crear'); ?>" class="btn btn-secondary">➕ Agregar Manualmente</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Resultados encontrados -->
                <div style="padding: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <p style="color: var(--umbreon-glow); font-size: 1.1rem;">
                            <strong><?php echo count($resultados); ?> resultado(s) encontrado(s)</strong>
                        </p>
                        
                        <div style="display: flex; gap: 1rem;">
                            <span style="background-color: var(--umbreon-accent); color: var(--umbreon-bg); padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: bold;">
                                Fuente: <?php echo strtoupper($api); ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Lista de resultados -->
                    <div class="row">
                        <?php foreach ($resultados as $index => $libro): ?>
                            <div class="col-6 mb-4">
                                <div class="card" style="border-left: 4px solid var(--umbreon-glow);">
                                    <div class="row" style="padding: 1rem;">
                                        <!-- Portada -->
                                        <div class="col-4">
                                            <div style="height: 200px; background: var(--umbreon-gradient); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <?php if (!empty($libro['portada_url'])): ?>
                                                    <img src="<?php echo htmlspecialchars($libro['portada_url']); ?>" 
                                                         alt="Portada" 
                                                         style="max-height: 180px; max-width: 120px; object-fit: cover; border-radius: 4px;">
                                                <?php else: ?>
                                                    <div style="font-size: 3rem; color: var(--umbreon-accent);">📖</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Información del libro -->
                                        <div class="col-8">
                                            <h4 style="color: var(--umbreon-accent); margin-bottom: 1rem;">
                                                <?php echo htmlspecialchars($libro['titulo']); ?>
                                            </h4>
                                            
                                            <?php if (!empty($libro['autor'])): ?>
                                                <p style="color: var(--umbreon-glow); margin-bottom: 0.5rem;">
                                                    <strong>✍️ Autor:</strong> <?php echo htmlspecialchars($libro['autor']); ?>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($libro['isbn'])): ?>
                                                <p style="color: var(--umbreon-text); margin-bottom: 0.5rem;">
                                                    <strong>📚 ISBN:</strong> 
                                                    <span style="font-family: monospace;"><?php echo htmlspecialchars($libro['isbn']); ?></span>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($libro['anio_publicacion'])): ?>
                                                <p style="color: var(--umbreon-text); margin-bottom: 0.5rem;">
                                                    <strong>📅 Año:</strong> <?php echo $libro['anio_publicacion']; ?>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($libro['editorial'])): ?>
                                                <p style="color: var(--umbreon-text); margin-bottom: 0.5rem;">
                                                    <strong>🏢 Editorial:</strong> <?php echo htmlspecialchars($libro['editorial']); ?>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($libro['categoria'])): ?>
                                                <span class="badge" style="background-color: var(--umbreon-warning); color: var(--umbreon-bg); font-size: 0.75rem;">
                                                    🏷️ <?php echo htmlspecialchars($libro['categoria']); ?>
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($libro['numero_paginas'])): ?>
                                                <span class="badge" style="background-color: var(--umbreon-info); color: var(--umbreon-bg); font-size: 0.75rem; margin-left: 0.5rem;">
                                                    📄 <?php echo $libro['numero_paginas']; ?> págs.
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Descripción -->
                                    <?php if (!empty($libro['descripcion'])): ?>
                                        <div style="padding: 0 1rem 1rem;">
                                            <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px;">
                                                <p style="color: var(--umbreon-text-muted); font-size: 0.875rem; line-height: 1.4; margin: 0;">
                                                    <?php 
                                                    $descripcion = htmlspecialchars($libro['descripcion']);
                                                    echo strlen($descripcion) > 200 ? substr($descripcion, 0, 200) . '...' : $descripcion;
                                                    ?>
                                                </p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Acciones -->
                                    <div style="padding: 0 1rem 1rem;">
                                        <div style="display: flex; gap: 0.5rem; justify-content: space-between; align-items: center;">
                                            <div style="display: flex; gap: 0.5rem;">
                                                <form method="POST" action="<?php echo url('api/importar'); ?>" style="display: inline;">
                                                    <input type="hidden" name="datos_libro" value="<?php echo htmlspecialchars(json_encode($libro)); ?>">
                                                    <input type="hidden" name="api" value="<?php echo htmlspecialchars($api); ?>">
                                                    <button type="submit" class="btn btn-success" style="font-size: 0.875rem;">
                                                        ⬇️ Importar
                                                    </button>
                                                </form>
                                                
                                                <button onclick="verDetalles(<?php echo $index; ?>)" class="btn btn-outline" style="font-size: 0.875rem;">
                                                    👁️ Ver Más
                                                </button>
                                            </div>
                                            
                                            <div style="font-size: 0.75rem; color: var(--umbreon-text-muted);">
                                                Fuente: <?php echo $libro['fuente'] ?? strtoupper($api); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Modal de detalles (oculto inicialmente) -->
                            <div id="modal-<?php echo $index; ?>" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); z-index: 1000;">
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: var(--umbreon-card); border-radius: 12px; padding: 2rem; max-width: 600px; width: 90%; max-height: 80%; overflow-y: auto;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                        <h3 style="color: var(--umbreon-accent);">📖 Detalles Completos</h3>
                                        <button onclick="cerrarModal(<?php echo $index; ?>)" style="background: none; border: none; color: var(--umbreon-text); font-size: 1.5rem; cursor: pointer;">✕</button>
                                    </div>
                                    
                                    <div style="color: var(--umbreon-text); line-height: 1.6;">
                                        <p><strong>Título:</strong> <?php echo htmlspecialchars($libro['titulo']); ?></p>
                                        <?php if (!empty($libro['autor'])): ?>
                                            <p><strong>Autor:</strong> <?php echo htmlspecialchars($libro['autor']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($libro['isbn'])): ?>
                                            <p><strong>ISBN:</strong> <?php echo htmlspecialchars($libro['isbn']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($libro['anio_publicacion'])): ?>
                                            <p><strong>Año:</strong> <?php echo $libro['anio_publicacion']; ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($libro['editorial'])): ?>
                                            <p><strong>Editorial:</strong> <?php echo htmlspecialchars($libro['editorial']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($libro['idioma'])): ?>
                                            <p><strong>Idioma:</strong> <?php echo htmlspecialchars($libro['idioma']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($libro['numero_paginas'])): ?>
                                            <p><strong>Páginas:</strong> <?php echo $libro['numero_paginas']; ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($libro['categoria'])): ?>
                                            <p><strong>Categoría:</strong> <?php echo htmlspecialchars($libro['categoria']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($libro['descripcion'])): ?>
                                            <p><strong>Descripción:</strong></p>
                                            <div style="background-color: var(--umbreon-hover); padding: 1rem; border-radius: 8px; margin-top: 0.5rem;">
                                                <?php echo nl2br(htmlspecialchars($libro['descripcion'])); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div style="margin-top: 2rem; text-align: center;">
                                        <form method="POST" action="<?php echo url('api/importar'); ?>" style="display: inline;">
                                            <input type="hidden" name="datos_libro" value="<?php echo htmlspecialchars(json_encode($libro)); ?>">
                                            <input type="hidden" name="api" value="<?php echo htmlspecialchars($api); ?>">
                                            <button type="submit" class="btn btn-success">
                                                ⬇️ Importar este Libro
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Información sobre la fuente -->
<div class="card mt-4">
    <div class="card-header">
        <h3>ℹ️ Información sobre <?php echo strtoupper($api); ?></h3>
    </div>
    
    <div class="row">
        <div class="col-8">
            <?php if ($api === 'bne'): ?>
                <p style="color: var(--umbreon-text-muted);">
                    <strong>Biblioteca Nacional de España (BNE)</strong> - Fuente prioritaria para libros en español.
                    Los datos provienen del catálogo oficial de la BNE y incluyen información bibliográfica completa.
                </p>
            <?php elseif ($api === 'openlibrary'): ?>
                <p style="color: var(--umbreon-text-muted);">
                    <strong>OpenLibrary</strong> - Biblioteca digital abierta con millones de libros.
                    Excelente fuente para portadas y metadatos adicionales de libros internacionales.
                </p>
            <?php elseif ($api === 'googlebooks'): ?>
                <p style="color: var(--umbreon-text-muted);">
                    <strong>Google Books</strong> - Amplia base de datos de libros con descripciones detalladas.
                    Útil como fuente complementaria para información adicional y portadas.
                </p>
            <?php endif; ?>
        </div>
        
        <div class="col-4">
            <div class="alert alert-info">
                <strong>💡 Consejo:</strong><br>
                Revisa los datos antes de importar. Puedes editarlos después en la sección de libros.
            </div>
        </div>
    </div>
</div>

<script>
function verDetalles(index) {
    document.getElementById('modal-' + index).style.display = 'block';
}

function cerrarModal(index) {
    document.getElementById('modal-' + index).style.display = 'none';
}

// Cerrar modal al hacer clic fuera
document.addEventListener('click', function(e) {
    if (e.target.style.position === 'fixed') {
        e.target.style.display = 'none';
    }
});
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>