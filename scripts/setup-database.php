<?php
/**
 * Script para configurar la base de datos
 * Ubicación: /scripts/setup-database.php
 */

echo "🗄️ CONFIGURANDO BASE DE DATOS\n";
echo str_repeat("=", 50) . "\n\n";

// Cargar configuración
if (file_exists(__DIR__ . '/../config/conexion.php')) {
    require __DIR__ . '/../config/conexion.php';
} else {
    echo "❌ No se encontró config/conexion.php\n";
    exit(1);
}

try {
    $db = obtenerDB();
    echo "✅ Conexión a base de datos establecida\n\n";
    
    // Verificar si existe la vista vista_libros_completa
    $sql = "SHOW TABLES LIKE 'vista_libros_completa'";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $vistaExiste = $stmt->fetch();
    
    if (!$vistaExiste) {
        echo "⚠️ Vista 'vista_libros_completa' no existe, creándola...\n";
        
        // Crear la vista
        $sqlVista = "
        CREATE VIEW vista_libros_completa AS
        SELECT 
            l.id,
            l.titulo,
            l.isbn,
            l.descripcion,
            l.anio_publicacion,
            l.numero_paginas,
            l.idioma,
            l.editorial,
            l.estado,
            l.portada_url,
            l.origen_api,
            l.ubicacion_fisica,
            l.created_at,
            l.updated_at,
            a.id as autor_id,
            a.nombre as autor_nombre,
            a.bio as autor_bio,
            a.nacionalidad as autor_nacionalidad,
            c.id as categoria_id,
            c.nombre as categoria_nombre,
            c.slug as categoria_slug,
            c.color as categoria_color
        FROM libros l
        LEFT JOIN autores a ON l.autor_id = a.id
        LEFT JOIN categorias c ON l.categoria_id = c.id
        ";
        
        $db->exec($sqlVista);
        echo "✅ Vista 'vista_libros_completa' creada exitosamente\n";
    } else {
        echo "✅ Vista 'vista_libros_completa' ya existe\n";
    }
    
    // Verificar tablas principales
    $tablas = ['libros', 'autores', 'categorias', 'usuarios', 'prestamos'];
    
    echo "\n📊 Verificando tablas principales:\n";
    foreach ($tablas as $tabla) {
        $sql = "SELECT COUNT(*) as count FROM $tabla";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch();
        echo "• $tabla: {$result['count']} registros\n";
    }
    
    echo "\n✅ Base de datos configurada correctamente\n";
    echo "\n🎯 Para ejecutar este script desde el navegador:\n";
    echo "http://localhost/KodigoBibliotech/scripts/setup-database.php\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>