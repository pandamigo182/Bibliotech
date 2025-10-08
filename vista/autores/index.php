<?php
/**
 * Vista de lista de autores
 * @author Edwin Juárez
 */

$titulo = "Gestión de Autores";
include __DIR__ . '/../templates/header.php';
?>

<!-- Encabezado -->
<div class="row mb-4">
    <div class="col-8">
        <h1>✍️ Gestión de Autores</h1>
        <p style="color: var(--umbreon-text-muted);">
            Administra los autores de la biblioteca
        </p>
    </div>
    <div class="col-4 text-right">
        <a href="<?php echo url('autores/crear'); ?>" class="btn btn-primary">➕ Agregar Autor</a>
        <a href="<?php echo url('autores/populares'); ?>" class="btn btn-secondary">🌟 Más Populares</a>
    </div>
</div>

<!-- Estadísticas -->
<div class="row mb-4">
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-accent); margin-bottom: 0.5rem;">✍️</div>
            <h3><?php echo $estadisticas['total_autores'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Total de Autores</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-success); margin-bottom: 0.5rem;">💚</div>
            <h3><?php echo $estadisticas['autores_vivos'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Autores Vivos</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-text-muted); margin-bottom: 0.5rem;">🕊️</div>
            <h3><?php echo $estadisticas['autores_fallecidos'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Autores Fallecidos</p>
        </div>
    </div>
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2rem; color: var(--umbreon-glow); margin-bottom: 0.5rem;">🌍</div>
            <h3><?php echo $estadisticas['nacionalidades_diferentes'] ?? 0; ?></h3>
            <p style="color: var(--umbreon-text-muted);">Nacionalidades</p>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header">
        <h3>🔍 Filtros</h3>
    </div>
    
    <form method="GET" action="<?php echo url('autores'); ?>">
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Buscar por nombre</label>
                    <input type="text" name="q" class="form-control" 
                           value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>" 
                           placeholder="Nombre del autor...">
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label class="form-label">Nacionalidad</label>
                    <select name="nacionalidad" class="form-control">
                        <option value="">Todas las nacionalidades</option>
                        <?php foreach ($nacionalidades as $nacionalidad): ?>
                            <option value="<?php echo htmlspecialchars($nacionalidad); ?>" 
                                    <?php echo ($_GET['nacionalidad'] ?? '') === $nacionalidad ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($nacionalidad); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="col-2">
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">🔍 Buscar</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Lista de autores -->
<div class="row">
    <?php if (empty($autores)): ?>
        <div class="col-12">
            <div class="card text-center">
                <div style="font-size: 4rem; color: var(--umbreon-text-muted); margin: 2rem 0;">✍️</div>
                <h3>No se encontraron autores</h3>
                <p style="color: var(--umbreon-text-muted);">
                    Comienza agregando algunos autores a la biblioteca.
                </p>
                <div class="mt-3">
                    <a href="<?php echo url('autores/crear'); ?>" class="btn btn-primary">➕ Agregar Primer Autor</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($autores as $autor): ?>
            <div class="col-4 mb-4">
                <div class="card">
                    <!-- Imagen del autor -->
                    <div style="height: 150px; background: linear-gradient(135deg, var(--umbreon-card), var(--umbreon-hover)); display: flex; align-items: center; justify-content: center; border-radius: 12px 12px 0 0;">
                        <?php if (!empty($autor['imagen_url'])): ?>
                            <img src="<?php echo htmlspecialchars($autor['imagen_url']); ?>" 
                                 alt="Foto de <?php echo htmlspecialchars($autor['nombre']); ?>"
                                 style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 3px solid var(--umbreon-accent);">
                        <?php else: ?>
                            <div style="font-size: 4rem; color: var(--umbreon-accent);">✍️</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-header">
                        <h4 class="card-title">
                            <a href="<?php echo url('autores/mostrar/' . $autor['id']); ?>" 
                               style="color: var(--umbreon-accent); text-decoration: none;">
                                <?php echo htmlspecialchars($autor['nombre']); ?>
                            </a>
                        </h4>
                        
                        <?php if (!empty($autor['nacionalidad'])): ?>
                            <p style="color: var(--umbreon-glow); margin-bottom: 0.5rem;">
                                🌍 <?php echo htmlspecialchars($autor['nacionalidad']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <!-- Fechas de vida -->
                        <?php if (!empty($autor['fecha_nacimiento'])): ?>
                            <p style="color: var(--umbreon-text-muted); font-size: 0.875rem;">
                                📅 <?php echo date('Y', strtotime($autor['fecha_nacimiento'])); ?>
                                <?php if (!empty($autor['fecha_muerte'])): ?>
                                    - <?php echo date('Y', strtotime($autor['fecha_muerte'])); ?>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Estadísticas de libros -->
                    <div style="padding: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <div style="text-align: center;">
                                <div style="font-size: 1.5rem; color: var(--umbreon-accent); font-weight: bold;">
                                    <?php echo $autor['total_libros'] ?? 0; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Total Libros</small>
                            </div>
                            
                            <div style="text-align: center;">
                                <div style="font-size: 1.5rem; color: var(--umbreon-success); font-weight: bold;">
                                    <?php echo $autor['libros_disponibles'] ?? 0; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Disponibles</small>
                            </div>
                            
                            <div style="text-align: center;">
                                <div style="font-size: 1.5rem; color: var(--umbreon-warning); font-weight: bold;">
                                    <?php echo $autor['libros_prestados'] ?? 0; ?>
                                </div>
                                <small style="color: var(--umbreon-text-muted);">Prestados</small>
                            </div>
                        </div>
                        
                        <!-- Biografía corta -->
                        <?php if (!empty($autor['bio'])): ?>
                            <div style="margin-bottom: 1rem;">
                                <p style="color: var(--umbreon-text-muted); font-size: 0.875rem; line-height: 1.4;">
                                    <?php echo htmlspecialchars(substr($autor['bio'], 0, 100)); ?>
                                    <?php if (strlen($autor['bio']) > 100): ?>...<?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Acciones -->
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="<?php echo url('autores/mostrar/' . $autor['id']); ?>" 
                               class="btn btn-primary" style="flex: 1; font-size: 0.875rem;">
                                👁️ Ver
                            </a>
                            <a href="<?php echo url('autores/editar/' . $autor['id']); ?>" 
                               class="btn btn-secondary" style="flex: 1; font-size: 0.875rem;">
                                ✏️ Editar
                            </a>
                            
                            <?php if (($autor['total_libros'] ?? 0) > 0): ?>
                                <a href="<?php echo url('libros?autor=' . urlencode($autor['nombre'])); ?>" 
                                   class="btn btn-outline" style="flex: 1; font-size: 0.875rem;">
                                    📚 Libros
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Paginación -->
<?php if (!empty($autores)): ?>
    <div class="text-center mt-4">
        <div class="alert alert-info">
            Mostrando página <?php echo $pagina; ?> de resultados
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>