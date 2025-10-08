<?php
/**
 * BIBLIOTECH - Sistema de Gestión de Biblioteca
 * Enrutador principal (raíz)
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

// Iniciar sesión
session_start();

// Configuración inicial del sistema
// El sistema funciona de forma independiente sin archivos de documentación

// Autoload (si usas Composer)
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
}

// Cargar configuración de la aplicación
if (file_exists(__DIR__ . '/config/app.php')) {
    require __DIR__ . '/config/app.php';
}

// Cargar configuración de base de datos
if (file_exists(__DIR__ . '/config/conexion.php')) {
    require __DIR__ . '/config/conexion.php';
}

// Configuración de errores para desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Función helper para cargar vistas
function cargarVista($vista, $datos = []) {
    extract($datos);
    $rutaVista = __DIR__ . '/vista/' . $vista . '.php';
    
    if (file_exists($rutaVista)) {
        include $rutaVista;
    } else {
        http_response_code(404);
        include __DIR__ . '/vista/404.php';
    }
}

// Función helper para redireccionar
function redireccionar($url) {
    // Si la URL no es absoluta, convertirla usando la función url()
    if (!preg_match('/^https?:\/\//', $url)) {
        $url = url($url);
    }
    header("Location: $url");
    exit;
}

// Función para detectar si las URLs limpias funcionan
function urlsLimpiasFuncionan() {
    // Si ya estamos usando parámetros GET, las URLs limpias no funcionan
    if (isset($_GET['route'])) {
        return false;
    }
    
    // Si la URI contiene index.php, las URLs limpias no funcionan
    if (strpos($_SERVER['REQUEST_URI'], 'index.php') !== false) {
        return false;
    }
    
    // Por defecto, asumir que funcionan
    return true;
}

// Función helper para generar URLs
function url($path = '') {
    // Usar la configuración automática si está disponible
    if (function_exists('app_url')) {
        return app_url($path);
    }
    
    // Fallback manual para KodigoBibliotech
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . '://' . $host . '/KodigoBibliotech';
    
    if (empty($path)) {
        return $baseUrl . '/';
    }
    
    return $baseUrl . '/' . ltrim($path, '/');
}

// Router mejorado para el subdirectorio KodigoBibliotech
$uri = '';

// Obtener la ruta desde parámetros GET o URI directa
if (isset($_GET['route'])) {
    $uri = trim($_GET['route'], '/');
} else {
    // Parsear URI directa para el subdirectorio KodigoBibliotech
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    // Remover el prefijo /KodigoBibliotech/
    if (strpos($requestUri, '/KodigoBibliotech/') === 0) {
        $requestUri = substr($requestUri, 17); // Longitud de '/KodigoBibliotech/'
    } elseif (strpos($requestUri, '/KodigoBibliotech') === 0) {
        $requestUri = substr($requestUri, 16); // Longitud de '/KodigoBibliotech'
    }
    
    // Remover index.php si está presente
    if (strpos($requestUri, 'index.php') === 0) {
        $requestUri = substr($requestUri, 9);
    }
    
    $uri = trim($requestUri, '/');
}

// Rutas básicas
if ($uri === '' || $uri === 'inicio' || $uri === 'home') {
    cargarVista('inicio');
    exit;
}

// Parsear segmentos de la URL
$segmentos = explode('/', $uri);
$controlador = $segmentos[0] ?? '';
$accion = $segmentos[1] ?? 'index';
$id = $segmentos[2] ?? null;

// Enrutamiento por controladores
switch ($controlador) {
    case 'libros':
        if (file_exists(__DIR__ . '/controlador/LibrosControlador.php')) {
            require __DIR__ . '/controlador/LibrosControlador.php';
            $librosControlador = new LibrosControlador();
            
            switch ($accion) {
                case 'index':
                case 'listar':
                    $librosControlador->index();
                    break;
                case 'mostrar':
                case 'ver':
                    $librosControlador->mostrar($id);
                    break;
                case 'crear':
                case 'nuevo':
                    $librosControlador->crear();
                    break;
                case 'editar':
                    $librosControlador->editar($id);
                    break;
                case 'eliminar':
                    $librosControlador->eliminar($id);
                    break;
                case 'buscar':
                    $librosControlador->buscar();
                    break;
                case 'cambiar-estado':
                    $librosControlador->cambiarEstado();
                    break;
                default:
                    http_response_code(404);
                    cargarVista('404');
                    break;
            }
        } else {
            cargarVista('construccion', ['modulo' => 'Libros']);
        }
        break;
        
    case 'autores':
        if (file_exists(__DIR__ . '/controlador/AutoresControlador.php')) {
            require __DIR__ . '/controlador/AutoresControlador.php';
            $autoresControlador = new AutoresControlador();
            
            switch ($accion) {
                case 'index':
                case 'listar':
                    $autoresControlador->index();
                    break;
                case 'mostrar':
                case 'ver':
                    $autoresControlador->mostrar($id);
                    break;
                case 'crear':
                case 'nuevo':
                    $autoresControlador->crear();
                    break;
                case 'editar':
                    $autoresControlador->editar($id);
                    break;
                case 'eliminar':
                    $autoresControlador->eliminar($id);
                    break;
                case 'populares':
                    $autoresControlador->populares();
                    break;
                case 'buscar':
                    $autoresControlador->buscar();
                    break;
                default:
                    http_response_code(404);
                    cargarVista('404');
                    break;
            }
        } else {
            cargarVista('construccion', ['modulo' => 'Autores']);
        }
        break;
        
    case 'categorias':
        if (file_exists(__DIR__ . '/controlador/CategoriasControlador.php')) {
            require __DIR__ . '/controlador/CategoriasControlador.php';
            $categoriasControlador = new CategoriasControlador();
            
            switch ($accion) {
                case 'index':
                case 'listar':
                    $categoriasControlador->index();
                    break;
                case 'mostrar':
                case 'ver':
                    $categoriasControlador->mostrar($id);
                    break;
                case 'crear':
                case 'nuevo':
                    $categoriasControlador->crear();
                    break;
                case 'editar':
                    $categoriasControlador->editar($id);
                    break;
                case 'eliminar':
                    $categoriasControlador->eliminar($id);
                    break;
                default:
                    http_response_code(404);
                    cargarVista('404');
                    break;
            }
        } else {
            cargarVista('construccion', ['modulo' => 'Categorías']);
        }
        break;
        
    case 'prestamos':
        if (file_exists(__DIR__ . '/controlador/PrestamosControlador.php')) {
            require __DIR__ . '/controlador/PrestamosControlador.php';
            $prestamosControlador = new PrestamosControlador();
            
            switch ($accion) {
                case 'index':
                case 'listar':
                    $prestamosControlador->index();
                    break;
                case 'mostrar':
                case 'ver':
                    $prestamosControlador->mostrar($id);
                    break;
                case 'crear':
                case 'nuevo':
                    $prestamosControlador->crear();
                    break;
                case 'finalizar':
                    $prestamosControlador->finalizar($id);
                    break;
                case 'renovar':
                    $prestamosControlador->renovar($id);
                    break;
                case 'vencidos':
                    $prestamosControlador->vencidos();
                    break;
                case 'activos':
                    $prestamosControlador->activos();
                    break;
                default:
                    http_response_code(404);
                    cargarVista('404');
                    break;
            }
        } else {
            cargarVista('construccion', ['modulo' => 'Préstamos']);
        }
        break;
        
    case 'api':
        // Rutas para importación de APIs
        if (file_exists(__DIR__ . '/controlador/ImportadorControlador.php')) {
            require __DIR__ . '/controlador/ImportadorControlador.php';
            $importadorControlador = new ImportadorControlador();
            
            switch ($accion) {
                case 'buscar':
                    $importadorControlador->buscar();
                    break;
                case 'importar':
                    $importadorControlador->importar();
                    break;
                default:
                    http_response_code(404);
                    cargarVista('404');
                    break;
            }
        } else {
            cargarVista('construccion', ['modulo' => 'Importador API']);
        }
        break;
        
    default:
        // Página 404
        http_response_code(404);
        cargarVista('404');
        break;
}