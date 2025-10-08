<?php
/**
 * Vista de inicio - Página principal de Bibliotech
 * @author Edwin Juárez
 */

$titulo = "Inicio";
include __DIR__ . '/templates/header.php';
?>

<!-- Hero Section -->
<div class="hero-section text-center mb-4">
    <h1 class="umbreon-glow">🌙 Bienvenido a Bibliotech</h1>
    <p style="font-size: 1.2rem; color: var(--umbreon-text-muted); margin-bottom: 2rem;">
        Tu sistema de gestión de biblioteca con el poder de Umbreon Shiny
    </p>
</div>

<!-- Estadísticas rápidas -->
<div class="row mb-4">
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2.5rem; color: var(--umbreon-accent); margin-bottom: 1rem;">📚</div>
            <h3>Libros</h3>
            <p class="text-muted">Gestiona tu colección</p>
            <a href="<?php echo url('libros'); ?>" class="btn btn-primary">Ver Libros</a>
        </div>
    </div>
    
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2.5rem; color: var(--umbreon-glow); margin-bottom: 1rem;">✍️</div>
            <h3>Autores</h3>
            <p class="text-muted">Conoce a los escritores</p>
            <a href="<?php echo url('autores'); ?>" class="btn btn-secondary">Ver Autores</a>
        </div>
    </div>
    
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2.5rem; color: var(--umbreon-warning); margin-bottom: 1rem;">🏷️</div>
            <h3>Categorías</h3>
            <p class="text-muted">Organiza por temas</p>
            <a href="<?php echo url('categorias'); ?>" class="btn btn-outline">Ver Categorías</a>
        </div>
    </div>
    
    <div class="col-3">
        <div class="card text-center">
            <div style="font-size: 2.5rem; color: var(--umbreon-success); margin-bottom: 1rem;">📋</div>
            <h3>Préstamos</h3>
            <p class="text-muted">Controla los préstamos</p>
            <a href="<?php echo url('prestamos'); ?>" class="btn btn-success">Ver Préstamos</a>
        </div>
    </div>
</div>

<!-- Funcionalidades principales -->
<div class="row">
    <div class="col-8">
        <div class="card">
            <div class="card-header">
                <h2>🚀 Funcionalidades Principales</h2>
            </div>
            
            <div class="row">
                <div class="col-6">
                    <h4 style="color: var(--umbreon-glow); margin-bottom: 1rem;">📖 Gestión de Libros</h4>
                    <ul style="color: var(--umbreon-text-muted); line-height: 1.8;">
                        <li>Agregar, editar y eliminar libros</li>
                        <li>Búsqueda avanzada por título, autor, ISBN</li>
                        <li>Importación desde APIs públicas (BNE, OpenLibrary)</li>
                        <li>Gestión de portadas y metadatos</li>
                    </ul>
                </div>
                
                <div class="col-6">
                    <h4 style="color: var(--umbreon-accent); margin-bottom: 1rem;">👥 Sistema de Préstamos</h4>
                    <ul style="color: var(--umbreon-text-muted); line-height: 1.8;">
                        <li>Registro de préstamos y devoluciones</li>
                        <li>Control de fechas límite</li>
                        <li>Estados: activo, finalizado, vencido</li>
                        <li>Historial completo de préstamos</li>
                    </ul>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-6">
                    <h4 style="color: var(--umbreon-warning); margin-bottom: 1rem;">🔍 Búsqueda Inteligente</h4>
                    <ul style="color: var(--umbreon-text-muted); line-height: 1.8;">
                        <li>Filtros por categoría y autor</li>
                        <li>Búsqueda por disponibilidad</li>
                        <li>Resultados en tiempo real</li>
                        <li>Sugerencias automáticas</li>
                    </ul>
                </div>
                
                <div class="col-6">
                    <h4 style="color: var(--umbreon-success); margin-bottom: 1rem;">🌐 Integración APIs</h4>
                    <ul style="color: var(--umbreon-text-muted); line-height: 1.8;">
                        <li>Biblioteca Nacional de España (BNE)</li>
                        <li>OpenLibrary para metadatos</li>
                        <li>Google Books como respaldo</li>
                        <li>Cache inteligente de 24 horas</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-4">
        <div class="card">
            <div class="card-header">
                <h3>🌙 Umbreon Stats</h3>
            </div>
            
            <div class="text-center">
                <div style="font-size: 4rem; margin: 1rem 0;">🌙</div>
                <p style="color: var(--umbreon-glow); font-size: 1.1rem; margin-bottom: 1rem;">
                    <strong>Umbreon Shiny</strong><br>
                    Mascota oficial de Bibliotech
                </p>
                
                <div class="alert alert-info">
                    <strong>¿Sabías que...?</strong><br>
                    Umbreon evoluciona de Eevee con alta amistad durante la noche, 
                    ¡perfecto para las largas noches de lectura! 🌙📚
                </div>
                
                <div style="margin-top: 1.5rem;">
                    <h4 style="color: var(--umbreon-accent);">Estado del Sistema</h4>
                    <div class="alert alert-success">
                        ✅ Sistema operativo<br>
                        🌙 Umbreon vigilando<br>
                        📚 Listo para gestionar libros
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Acceso rápido -->
<div class="card mt-4">
    <div class="card-header">
        <h3>⚡ Acceso Rápido</h3>
    </div>
    
    <div class="text-center" style="padding: 2rem;">
        <a href="<?php echo url('libros/crear'); ?>" class="btn btn-primary" style="margin: 0.5rem;">➕ Agregar Libro</a>
        <a href="<?php echo url('prestamos/crear'); ?>" class="btn btn-secondary" style="margin: 0.5rem;">📋 Nuevo Préstamo</a>
        <a href="<?php echo url('api/buscar'); ?>" class="btn btn-outline" style="margin: 0.5rem;">🔍 Importar desde API</a>
        <a href="<?php echo url('libros/buscar'); ?>" class="btn btn-warning" style="margin: 0.5rem;">🔎 Buscar Libros</a>
    </div>
</div>

<?php include __DIR__ . '/templates/footer.php'; ?>