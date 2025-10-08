<?php
/**
 * Configuración de la aplicación Bibliotech
 * @author Edwin Juárez
 */

// Detectar automáticamente la configuración del proyecto
function detectarConfiguracion() {
    $config = [];
    
    // Detectar el directorio base
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    $config['base_path'] = $scriptDir;
    
    // Detectar si estamos en KodigoBibliotech
    if (strpos($scriptDir, 'KodigoBibliotech') !== false) {
        $config['project_name'] = 'KodigoBibliotech';
        $config['base_url'] = '/KodigoBibliotech';
    } else {
        $config['project_name'] = 'Bibliotech';
        $config['base_url'] = $scriptDir !== '/' ? $scriptDir : '';
    }
    
    // URL completa
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $config['full_base_url'] = $protocol . '://' . $_SERVER['HTTP_HOST'] . $config['base_url'];
    
    return $config;
}

// Configuración global
$APP_CONFIG = detectarConfiguracion();

// Función mejorada para generar URLs
function app_url($path = '') {
    global $APP_CONFIG;
    
    if (empty($path)) {
        return $APP_CONFIG['full_base_url'] . '/';
    }
    
    return $APP_CONFIG['full_base_url'] . '/' . ltrim($path, '/');
}

// Función para obtener la configuración
function getAppConfig($key = null) {
    global $APP_CONFIG;
    
    if ($key === null) {
        return $APP_CONFIG;
    }
    
    return $APP_CONFIG[$key] ?? null;
}
?>