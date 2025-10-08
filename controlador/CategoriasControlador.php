<?php
/**
 * BIBLIOTECH - Controlador de Categorías
 * Maneja las operaciones CRUD para categorías
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/../modelo/Categoria.php';

class CategoriasControlador 
{
    private $modeloCategoria;
    
    public function __construct() 
    {
        $this->modeloCategoria = new Categoria();
    }
    
    /**
     * Mostrar lista de categorías
     */
    public function index() 
    {
        try {
            $pagina = (int) ($_GET['pagina'] ?? 1);
            $limite = 12;
            $offset = ($pagina - 1) * $limite;
            
            // Obtener categorías con estadísticas
            $categorias = $this->modeloCategoria->obtenerConEstadisticas($limite, $offset);
            
            // Obtener estadísticas generales
            $estadisticas = $this->modeloCategoria->obtenerEstadisticas();
            
            cargarVista('categorias/index', [
                'categorias' => $categorias,
                'estadisticas' => $estadisticas,
                'pagina' => $pagina
            ]);
            
        } catch (Exception $e) {
            error_log("Error en CategoriasControlador::index: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar las categorías']);
        }
    }
    
    /**
     * Mostrar una categoría específica
     */
    public function mostrar($id) 
    {
        try {
            if (!$id) {
                redireccionar('/categorias');
                return;
            }
            
            $categoria = $this->modeloCategoria->obtenerConLibros((int) $id);
            
            if (!$categoria) {
                cargarVista('404');
                return;
            }
            
            cargarVista('categorias/mostrar', [
                'categoria' => $categoria
            ]);
            
        } catch (Exception $e) {
            error_log("Error en CategoriasControlador::mostrar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar la categoría']);
        }
    }
    
    /**
     * Mostrar formulario para crear categoría
     */
    public function crear() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarCreacion();
            return;
        }
        
        cargarVista('categorias/crear');
    }
    
    /**
     * Procesar creación de categoría
     */
    private function procesarCreacion() 
    {
        try {
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'slug' => $_POST['slug'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'color' => $_POST['color'] ?? '#FFD700'
            ];
            
            $categoriaId = $this->modeloCategoria->crearCategoria($datos);
            
            if ($categoriaId) {
                $_SESSION['mensaje_exito'] = 'Categoría creada exitosamente';
                redireccionar('/categorias/mostrar/' . $categoriaId);
            } else {
                throw new Exception('Error al crear la categoría');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/categorias/crear');
        }
    }
    
    /**
     * Mostrar formulario para editar categoría
     */
    public function editar($id) 
    {
        if (!$id) {
            redireccionar('/categorias');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarEdicion((int) $id);
            return;
        }
        
        try {
            $categoria = $this->modeloCategoria->obtenerPorId((int) $id);
            
            if (!$categoria) {
                cargarVista('404');
                return;
            }
            
            cargarVista('categorias/editar', [
                'categoria' => $categoria
            ]);
            
        } catch (Exception $e) {
            error_log("Error en CategoriasControlador::editar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar la categoría para editar']);
        }
    }
    
    /**
     * Procesar edición de categoría
     */
    private function procesarEdicion(int $id) 
    {
        try {
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'slug' => $_POST['slug'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'color' => $_POST['color'] ?? '#FFD700'
            ];
            
            $resultado = $this->modeloCategoria->actualizarCategoria($id, $datos);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Categoría actualizada exitosamente';
                redireccionar('/categorias/mostrar/' . $id);
            } else {
                throw new Exception('Error al actualizar la categoría');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/categorias/editar/' . $id);
        }
    }
    
    /**
     * Eliminar categoría
     */
    public function eliminar($id) 
    {
        if (!$id) {
            redireccionar('/categorias');
            return;
        }
        
        try {
            $categoria = $this->modeloCategoria->obtenerPorId((int) $id);
            
            if (!$categoria) {
                $_SESSION['mensaje_error'] = 'La categoría no existe';
                redireccionar('/categorias');
                return;
            }
            
            $resultado = $this->modeloCategoria->eliminarCategoria((int) $id);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Categoría eliminada exitosamente';
            } else {
                $_SESSION['mensaje_error'] = 'Error al eliminar la categoría';
            }
            
            redireccionar('/categorias');
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/categorias');
        }
    }
    
    /**
     * Buscar categorías por nombre
     */
    public function buscar() 
    {
        try {
            $termino = $_GET['q'] ?? '';
            $limite = 20;
            
            if (empty($termino)) {
                redireccionar('/categorias');
                return;
            }
            
            $categorias = $this->modeloCategoria->buscarPorNombre($termino, $limite);
            
            cargarVista('categorias/buscar', [
                'categorias' => $categorias,
                'termino' => $termino
            ]);
            
        } catch (Exception $e) {
            error_log("Error en CategoriasControlador::buscar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error en la búsqueda']);
        }
    }
    
    /**
     * Obtener categorías más populares
     */
    public function populares() 
    {
        try {
            $limite = (int) ($_GET['limite'] ?? 10);
            $categorias = $this->modeloCategoria->obtenerMasPopulares($limite);
            
            cargarVista('categorias/populares', [
                'categorias' => $categorias,
                'limite' => $limite
            ]);
            
        } catch (Exception $e) {
            error_log("Error en CategoriasControlador::populares: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar categorías populares']);
        }
    }
    
    /**
     * Ver libros de una categoría por slug
     */
    public function verPorSlug($slug) 
    {
        try {
            if (!$slug) {
                redireccionar('/categorias');
                return;
            }
            
            $slug = urldecode($slug);
            $categoria = $this->modeloCategoria->obtenerPorSlug($slug);
            
            if (!$categoria) {
                cargarVista('404');
                return;
            }
            
            // Obtener información completa con libros
            $categoriaCompleta = $this->modeloCategoria->obtenerConLibros($categoria['id']);
            
            cargarVista('categorias/mostrar', [
                'categoria' => $categoriaCompleta
            ]);
            
        } catch (Exception $e) {
            error_log("Error en CategoriasControlador::verPorSlug: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar la categoría']);
        }
    }
}