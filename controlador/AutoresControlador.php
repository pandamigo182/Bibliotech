<?php
/**
 * BIBLIOTECH - Controlador de Autores
 * Maneja las operaciones CRUD para autores
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/../modelo/Autor.php';

class AutoresControlador 
{
    private $modeloAutor;
    
    public function __construct() 
    {
        $this->modeloAutor = new Autor();
    }
    
    /**
     * Mostrar lista de autores
     */
    public function index() 
    {
        try {
            $pagina = (int) ($_GET['pagina'] ?? 1);
            $limite = 15;
            $offset = ($pagina - 1) * $limite;
            
            // Obtener autores con estadísticas
            $autores = $this->modeloAutor->obtenerConEstadisticas($limite, $offset);
            
            // Obtener estadísticas generales
            $estadisticas = $this->modeloAutor->obtenerEstadisticas();
            
            // Obtener nacionalidades para filtro
            $nacionalidades = $this->modeloAutor->obtenerNacionalidades();
            
            cargarVista('autores/index', [
                'autores' => $autores,
                'estadisticas' => $estadisticas,
                'nacionalidades' => $nacionalidades,
                'pagina' => $pagina
            ]);
            
        } catch (Exception $e) {
            error_log("Error en AutoresControlador::index: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar los autores']);
        }
    }
    
    /**
     * Mostrar un autor específico
     */
    public function mostrar($id) 
    {
        try {
            if (!$id) {
                redireccionar('/autores');
                return;
            }
            
            $autor = $this->modeloAutor->obtenerConLibros((int) $id);
            
            if (!$autor) {
                cargarVista('404');
                return;
            }
            
            // Calcular edad si es posible
            $edad = $this->modeloAutor->calcularEdad($autor);
            
            cargarVista('autores/mostrar', [
                'autor' => $autor,
                'edad' => $edad
            ]);
            
        } catch (Exception $e) {
            error_log("Error en AutoresControlador::mostrar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el autor']);
        }
    }
    
    /**
     * Mostrar formulario para crear autor
     */
    public function crear() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarCreacion();
            return;
        }
        
        cargarVista('autores/crear');
    }
    
    /**
     * Procesar creación de autor
     */
    private function procesarCreacion() 
    {
        try {
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'bio' => $_POST['bio'] ?? '',
                'nacionalidad' => $_POST['nacionalidad'] ?? '',
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
                'fecha_muerte' => $_POST['fecha_muerte'] ?? null,
                'imagen_url' => $_POST['imagen_url'] ?? ''
            ];
            
            // Limpiar fechas vacías
            if (empty($datos['fecha_nacimiento'])) {
                $datos['fecha_nacimiento'] = null;
            }
            if (empty($datos['fecha_muerte'])) {
                $datos['fecha_muerte'] = null;
            }
            
            $autorId = $this->modeloAutor->crearAutor($datos);
            
            if ($autorId) {
                $_SESSION['mensaje_exito'] = 'Autor creado exitosamente';
                redireccionar('/autores/mostrar/' . $autorId);
            } else {
                throw new Exception('Error al crear el autor');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/autores/crear');
        }
    }
    
    /**
     * Mostrar formulario para editar autor
     */
    public function editar($id) 
    {
        if (!$id) {
            redireccionar('/autores');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarEdicion((int) $id);
            return;
        }
        
        try {
            $autor = $this->modeloAutor->obtenerPorId((int) $id);
            
            if (!$autor) {
                cargarVista('404');
                return;
            }
            
            cargarVista('autores/editar', [
                'autor' => $autor
            ]);
            
        } catch (Exception $e) {
            error_log("Error en AutoresControlador::editar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el autor para editar']);
        }
    }
    
    /**
     * Procesar edición de autor
     */
    private function procesarEdicion(int $id) 
    {
        try {
            $datos = [
                'nombre' => $_POST['nombre'] ?? '',
                'bio' => $_POST['bio'] ?? '',
                'nacionalidad' => $_POST['nacionalidad'] ?? '',
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? null,
                'fecha_muerte' => $_POST['fecha_muerte'] ?? null,
                'imagen_url' => $_POST['imagen_url'] ?? ''
            ];
            
            // Limpiar fechas vacías
            if (empty($datos['fecha_nacimiento'])) {
                $datos['fecha_nacimiento'] = null;
            }
            if (empty($datos['fecha_muerte'])) {
                $datos['fecha_muerte'] = null;
            }
            
            $resultado = $this->modeloAutor->actualizarAutor($id, $datos);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Autor actualizado exitosamente';
                redireccionar('/autores/mostrar/' . $id);
            } else {
                throw new Exception('Error al actualizar el autor');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/autores/editar/' . $id);
        }
    }
    
    /**
     * Eliminar autor
     */
    public function eliminar($id) 
    {
        if (!$id) {
            redireccionar('/autores');
            return;
        }
        
        try {
            $autor = $this->modeloAutor->obtenerPorId((int) $id);
            
            if (!$autor) {
                $_SESSION['mensaje_error'] = 'El autor no existe';
                redireccionar('/autores');
                return;
            }
            
            $resultado = $this->modeloAutor->eliminarAutor((int) $id);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Autor eliminado exitosamente';
            } else {
                $_SESSION['mensaje_error'] = 'Error al eliminar el autor';
            }
            
            redireccionar('/autores');
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/autores');
        }
    }
    
    /**
     * Buscar autores por nombre
     */
    public function buscar() 
    {
        try {
            $termino = $_GET['q'] ?? '';
            $limite = 20;
            
            if (empty($termino)) {
                redireccionar('/autores');
                return;
            }
            
            $autores = $this->modeloAutor->buscarPorNombre($termino, $limite);
            
            cargarVista('autores/buscar', [
                'autores' => $autores,
                'termino' => $termino
            ]);
            
        } catch (Exception $e) {
            error_log("Error en AutoresControlador::buscar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error en la búsqueda']);
        }
    }
    
    /**
     * Obtener autores más populares
     */
    public function populares() 
    {
        try {
            $limite = (int) ($_GET['limite'] ?? 10);
            $autores = $this->modeloAutor->obtenerMasPopulares($limite);
            
            cargarVista('autores/populares', [
                'autores' => $autores,
                'limite' => $limite
            ]);
            
        } catch (Exception $e) {
            error_log("Error en AutoresControlador::populares: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar autores populares']);
        }
    }
    
    /**
     * Filtrar autores por nacionalidad
     */
    public function porNacionalidad($nacionalidad) 
    {
        try {
            if (!$nacionalidad) {
                redireccionar('/autores');
                return;
            }
            
            $nacionalidad = urldecode($nacionalidad);
            $limite = 20;
            
            $autores = $this->modeloAutor->obtenerPorNacionalidad($nacionalidad, $limite);
            
            cargarVista('autores/por_nacionalidad', [
                'autores' => $autores,
                'nacionalidad' => $nacionalidad
            ]);
            
        } catch (Exception $e) {
            error_log("Error en AutoresControlador::porNacionalidad: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al filtrar por nacionalidad']);
        }
    }
}