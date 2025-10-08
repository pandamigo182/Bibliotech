<?php
/**
 * BIBLIOTECH - Controlador de Libros
 * Maneja las operaciones CRUD para libros
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/../modelo/Libro.php';
require_once __DIR__ . '/../modelo/Autor.php';
require_once __DIR__ . '/../modelo/Categoria.php';

class LibrosControlador 
{
    private $modeloLibro;
    private $modeloAutor;
    private $modeloCategoria;
    
    public function __construct() 
    {
        $this->modeloLibro = new Libro();
        $this->modeloAutor = new Autor();
        $this->modeloCategoria = new Categoria();
    }
    
    /**
     * Mostrar lista de libros
     */
    public function index() 
    {
        try {
            $pagina = (int) ($_GET['pagina'] ?? 1);
            $limite = 12;
            $offset = ($pagina - 1) * $limite;
            
            // Obtener filtros
            $filtros = [
                'titulo' => $_GET['titulo'] ?? '',
                'autor' => $_GET['autor'] ?? '',
                'categoria_id' => $_GET['categoria_id'] ?? '',
                'estado' => $_GET['estado'] ?? ''
            ];
            
            // Obtener libros con filtros
            $libros = $this->modeloLibro->obtenerLibrosCompletos($filtros, $limite, $offset);
            
            // Obtener datos para filtros
            $autores = $this->modeloAutor->obtenerTodos([], 'nombre ASC');
            $categorias = $this->modeloCategoria->obtenerTodos([], 'nombre ASC');
            
            // Obtener estadísticas
            $estadisticas = $this->modeloLibro->obtenerEstadisticas();
            
            cargarVista('libros/index', [
                'libros' => $libros,
                'autores' => $autores,
                'categorias' => $categorias,
                'estadisticas' => $estadisticas,
                'filtros' => $filtros,
                'pagina' => $pagina
            ]);
            
        } catch (Exception $e) {
            error_log("Error en LibrosControlador::index: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar los libros']);
        }
    }
    
    /**
     * Mostrar un libro específico
     */
    public function mostrar($id) 
    {
        try {
            if (!$id) {
                redireccionar('/libros');
                return;
            }
            
            $libro = $this->modeloLibro->obtenerPorId((int) $id);
            
            if (!$libro) {
                cargarVista('404');
                return;
            }
            
            // Obtener información completa del libro
            $librosCompletos = $this->modeloLibro->obtenerLibrosCompletos(['id' => $id], 1);
            $libroCompleto = $librosCompletos[0] ?? $libro;
            
            cargarVista('libros/mostrar', [
                'libro' => $libroCompleto
            ]);
            
        } catch (Exception $e) {
            error_log("Error en LibrosControlador::mostrar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el libro']);
        }
    }
    
    /**
     * Mostrar formulario para crear libro
     */
    public function crear() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarCreacion();
            return;
        }
        
        try {
            // Obtener datos para el formulario
            $autores = $this->modeloAutor->obtenerTodos([], 'nombre ASC');
            $categorias = $this->modeloCategoria->obtenerTodos([], 'nombre ASC');
            
            cargarVista('libros/crear', [
                'autores' => $autores,
                'categorias' => $categorias
            ]);
            
        } catch (Exception $e) {
            error_log("Error en LibrosControlador::crear: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el formulario']);
        }
    }
    
    /**
     * Procesar creación de libro
     */
    private function procesarCreacion() 
    {
        try {
            $datos = [
                'titulo' => $_POST['titulo'] ?? '',
                'isbn' => $_POST['isbn'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'anio_publicacion' => $_POST['anio_publicacion'] ?? null,
                'numero_paginas' => $_POST['numero_paginas'] ?? null,
                'idioma' => $_POST['idioma'] ?? 'es',
                'editorial' => $_POST['editorial'] ?? '',
                'autor_id' => $_POST['autor_id'] ?? null,
                'categoria_id' => $_POST['categoria_id'] ?? null,
                'portada_url' => $_POST['portada_url'] ?? '',
                'ubicacion_fisica' => $_POST['ubicacion_fisica'] ?? ''
            ];
            
            $libroId = $this->modeloLibro->crearLibro($datos);
            
            if ($libroId) {
                $_SESSION['mensaje_exito'] = 'Libro creado exitosamente';
                redireccionar('/libros/mostrar/' . $libroId);
            } else {
                throw new Exception('Error al crear el libro');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/libros/crear');
        }
    }
    
    /**
     * Mostrar formulario para editar libro
     */
    public function editar($id) 
    {
        if (!$id) {
            redireccionar('/libros');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarEdicion((int) $id);
            return;
        }
        
        try {
            $libro = $this->modeloLibro->obtenerPorId((int) $id);
            
            if (!$libro) {
                cargarVista('404');
                return;
            }
            
            // Obtener datos para el formulario
            $autores = $this->modeloAutor->obtenerTodos([], 'nombre ASC');
            $categorias = $this->modeloCategoria->obtenerTodos([], 'nombre ASC');
            
            cargarVista('libros/editar', [
                'libro' => $libro,
                'autores' => $autores,
                'categorias' => $categorias
            ]);
            
        } catch (Exception $e) {
            error_log("Error en LibrosControlador::editar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el libro para editar']);
        }
    }
    
    /**
     * Procesar edición de libro
     */
    private function procesarEdicion(int $id) 
    {
        try {
            $datos = [
                'titulo' => $_POST['titulo'] ?? '',
                'isbn' => $_POST['isbn'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'anio_publicacion' => $_POST['anio_publicacion'] ?? null,
                'numero_paginas' => $_POST['numero_paginas'] ?? null,
                'idioma' => $_POST['idioma'] ?? 'es',
                'editorial' => $_POST['editorial'] ?? '',
                'autor_id' => $_POST['autor_id'] ?? null,
                'categoria_id' => $_POST['categoria_id'] ?? null,
                'estado' => $_POST['estado'] ?? 'disponible',
                'portada_url' => $_POST['portada_url'] ?? '',
                'ubicacion_fisica' => $_POST['ubicacion_fisica'] ?? ''
            ];
            
            $resultado = $this->modeloLibro->actualizarLibro($id, $datos);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Libro actualizado exitosamente';
                redireccionar('/libros/mostrar/' . $id);
            } else {
                throw new Exception('Error al actualizar el libro');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/libros/editar/' . $id);
        }
    }
    
    /**
     * Eliminar libro
     */
    public function eliminar($id) 
    {
        if (!$id) {
            redireccionar('/libros');
            return;
        }
        
        try {
            $libro = $this->modeloLibro->obtenerPorId((int) $id);
            
            if (!$libro) {
                $_SESSION['mensaje_error'] = 'El libro no existe';
                redireccionar('/libros');
                return;
            }
            
            // Verificar que no esté prestado
            if ($libro['estado'] === 'prestado') {
                $_SESSION['mensaje_error'] = 'No se puede eliminar un libro que está prestado';
                redireccionar('/libros/mostrar/' . $id);
                return;
            }
            
            $resultado = $this->modeloLibro->eliminar((int) $id);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Libro eliminado exitosamente';
            } else {
                $_SESSION['mensaje_error'] = 'Error al eliminar el libro';
            }
            
            redireccionar('/libros');
            
        } catch (Exception $e) {
            error_log("Error en LibrosControlador::eliminar: " . $e->getMessage());
            $_SESSION['mensaje_error'] = 'Error al eliminar el libro';
            redireccionar('/libros');
        }
    }
    
    /**
     * Buscar libros
     */
    public function buscar() 
    {
        try {
            // Obtener parámetros de búsqueda
            $filtros = [
                'titulo' => $_GET['titulo'] ?? '',
                'autor' => $_GET['autor'] ?? '',
                'isbn' => $_GET['isbn'] ?? '',
                'categoria_id' => $_GET['categoria'] ?? '',
                'estado' => $_GET['estado'] ?? ''
            ];
            
            // Término de búsqueda general (para compatibilidad)
            $termino = $_GET['q'] ?? '';
            
            $limite = 50;
            $libros = [];
            
            // Si hay término general, usar búsqueda simple
            if (!empty($termino)) {
                $libros = $this->modeloLibro->buscarLibros($termino, $limite);
            } 
            // Si hay filtros específicos, usar búsqueda avanzada
            elseif (!empty(array_filter($filtros))) {
                $libros = $this->modeloLibro->busquedaAvanzada($filtros, $limite);
            }
            // Si no hay parámetros, mostrar formulario vacío
            else {
                $libros = [];
            }
            
            // Obtener datos para los filtros
            $autores = $this->modeloAutor->obtenerTodos([], 'nombre ASC');
            $categorias = $this->modeloCategoria->obtenerTodos([], 'nombre ASC');
            
            cargarVista('libros/buscar', [
                'libros' => $libros,
                'termino' => $termino,
                'filtros' => $filtros,
                'autores' => $autores,
                'categorias' => $categorias
            ]);
            
        } catch (Exception $e) {
            error_log("Error en LibrosControlador::buscar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error en la búsqueda']);
        }
    }
    
    /**
     * Cambiar estado del libro (AJAX)
     */
    public function cambiarEstado() 
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            return;
        }
        
        try {
            $id = (int) ($_POST['id'] ?? 0);
            $nuevoEstado = $_POST['estado'] ?? '';
            
            if (!$id || !$nuevoEstado) {
                echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
                return;
            }
            
            $resultado = $this->modeloLibro->cambiarEstado($id, $nuevoEstado);
            
            if ($resultado) {
                echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}