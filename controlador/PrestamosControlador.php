<?php
/**
 * BIBLIOTECH - Controlador de Préstamos
 * Maneja las operaciones CRUD para préstamos
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/../modelo/Prestamo.php';
require_once __DIR__ . '/../modelo/Libro.php';
require_once __DIR__ . '/../modelo/Usuario.php';

class PrestamosControlador 
{
    private $modeloPrestamo;
    private $modeloLibro;
    private $modeloUsuario;
    
    public function __construct() 
    {
        $this->modeloPrestamo = new Prestamo();
        $this->modeloLibro = new Libro();
        $this->modeloUsuario = new Usuario();
    }
    
    /**
     * Mostrar lista de préstamos
     */
    public function index() 
    {
        try {
            $pagina = (int) ($_GET['pagina'] ?? 1);
            $limite = 15;
            $offset = ($pagina - 1) * $limite;
            
            // Obtener filtros
            $filtros = [
                'estado' => $_GET['estado'] ?? '',
                'usuario_id' => $_GET['usuario_id'] ?? '',
                'vencidos' => $_GET['vencidos'] ?? ''
            ];
            
            // Obtener préstamos con información completa
            $prestamos = $this->modeloPrestamo->obtenerCompletos($filtros, $limite, $offset);
            
            // Obtener estadísticas
            $estadisticas = $this->modeloPrestamo->obtenerEstadisticas();
            
            // Obtener usuarios para filtro
            $usuarios = $this->modeloUsuario->obtenerActivos(100);
            
            cargarVista('prestamos/index', [
                'prestamos' => $prestamos,
                'estadisticas' => $estadisticas,
                'usuarios' => $usuarios,
                'filtros' => $filtros,
                'pagina' => $pagina
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::index: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar los préstamos']);
        }
    }
    
    /**
     * Mostrar un préstamo específico
     */
    public function mostrar($id) 
    {
        try {
            if (!$id) {
                redireccionar('/prestamos');
                return;
            }
            
            $prestamos = $this->modeloPrestamo->obtenerCompletos(['id' => $id], 1);
            $prestamo = $prestamos[0] ?? null;
            
            if (!$prestamo) {
                cargarVista('404');
                return;
            }
            
            cargarVista('prestamos/mostrar', [
                'prestamo' => $prestamo
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::mostrar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el préstamo']);
        }
    }
    
    /**
     * Mostrar formulario para crear préstamo
     */
    public function crear() 
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarCreacion();
            return;
        }
        
        try {
            // Obtener libros disponibles
            $libros = $this->modeloLibro->obtenerDisponibles(100);
            
            // Obtener usuarios activos
            $usuarios = $this->modeloUsuario->obtenerActivos(100);
            
            cargarVista('prestamos/crear', [
                'libros' => $libros,
                'usuarios' => $usuarios
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::crear: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el formulario']);
        }
    }
    
    /**
     * Procesar creación de préstamo
     */
    private function procesarCreacion() 
    {
        try {
            $datos = [
                'libro_id' => $_POST['libro_id'] ?? '',
                'usuario_id' => $_POST['usuario_id'] ?? '',
                'fecha_inicio' => $_POST['fecha_inicio'] ?? date('Y-m-d'),
                'fecha_limite' => $_POST['fecha_limite'] ?? '',
                'observaciones' => $_POST['observaciones'] ?? ''
            ];
            
            // Si no se proporciona fecha límite, calcular automáticamente
            if (empty($datos['fecha_limite'])) {
                $fechaInicio = new DateTime($datos['fecha_inicio']);
                $fechaLimite = $fechaInicio->add(new DateInterval('P14D')); // 14 días
                $datos['fecha_limite'] = $fechaLimite->format('Y-m-d');
            }
            
            $prestamoId = $this->modeloPrestamo->crearPrestamo($datos);
            
            if ($prestamoId) {
                $_SESSION['mensaje_exito'] = 'Préstamo creado exitosamente';
                redireccionar('/prestamos/mostrar/' . $prestamoId);
            } else {
                throw new Exception('Error al crear el préstamo');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/prestamos/crear');
        }
    }
    
    /**
     * Finalizar préstamo (devolución)
     */
    public function finalizar($id) 
    {
        if (!$id) {
            redireccionar('/prestamos');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarFinalizacion((int) $id);
            return;
        }
        
        try {
            $prestamos = $this->modeloPrestamo->obtenerCompletos(['id' => $id], 1);
            $prestamo = $prestamos[0] ?? null;
            
            if (!$prestamo) {
                cargarVista('404');
                return;
            }
            
            if ($prestamo['estado'] === 'finalizado') {
                $_SESSION['mensaje_error'] = 'Este préstamo ya está finalizado';
                redireccionar('/prestamos/mostrar/' . $id);
                return;
            }
            
            cargarVista('prestamos/finalizar', [
                'prestamo' => $prestamo
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::finalizar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el préstamo']);
        }
    }
    
    /**
     * Procesar finalización de préstamo
     */
    private function procesarFinalizacion(int $id) 
    {
        try {
            $fechaDevolucion = $_POST['fecha_devolucion'] ?? date('Y-m-d');
            $observaciones = $_POST['observaciones'] ?? '';
            
            $resultado = $this->modeloPrestamo->finalizarPrestamo($id, $fechaDevolucion, $observaciones);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Préstamo finalizado exitosamente';
                redireccionar('/prestamos/mostrar/' . $id);
            } else {
                throw new Exception('Error al finalizar el préstamo');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/prestamos/finalizar/' . $id);
        }
    }
    
    /**
     * Renovar préstamo
     */
    public function renovar($id) 
    {
        if (!$id) {
            redireccionar('/prestamos');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->procesarRenovacion((int) $id);
            return;
        }
        
        try {
            $prestamos = $this->modeloPrestamo->obtenerCompletos(['id' => $id], 1);
            $prestamo = $prestamos[0] ?? null;
            
            if (!$prestamo) {
                cargarVista('404');
                return;
            }
            
            if ($prestamo['estado'] !== 'activo') {
                $_SESSION['mensaje_error'] = 'Solo se pueden renovar préstamos activos';
                redireccionar('/prestamos/mostrar/' . $id);
                return;
            }
            
            cargarVista('prestamos/renovar', [
                'prestamo' => $prestamo
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::renovar: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar el préstamo']);
        }
    }
    
    /**
     * Procesar renovación de préstamo
     */
    private function procesarRenovacion(int $id) 
    {
        try {
            $diasExtension = (int) ($_POST['dias_extension'] ?? 14);
            
            $resultado = $this->modeloPrestamo->renovarPrestamo($id, $diasExtension);
            
            if ($resultado) {
                $_SESSION['mensaje_exito'] = 'Préstamo renovado exitosamente';
                redireccionar('/prestamos/mostrar/' . $id);
            } else {
                throw new Exception('Error al renovar el préstamo');
            }
            
        } catch (Exception $e) {
            $_SESSION['mensaje_error'] = $e->getMessage();
            redireccionar('/prestamos/renovar/' . $id);
        }
    }
    
    /**
     * Ver préstamos activos
     */
    public function activos() 
    {
        try {
            $limite = 50;
            $prestamos = $this->modeloPrestamo->obtenerCompletos(['estado' => 'activo'], $limite);
            
            cargarVista('prestamos/activos', [
                'prestamos' => $prestamos
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::activos: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar préstamos activos']);
        }
    }
    
    /**
     * Ver préstamos vencidos
     */
    public function vencidos() 
    {
        try {
            $limite = 50;
            $prestamos = $this->modeloPrestamo->obtenerCompletos(['vencidos' => true], $limite);
            
            // Marcar préstamos vencidos automáticamente
            $marcados = $this->modeloPrestamo->marcarVencidos();
            
            if ($marcados > 0) {
                $_SESSION['mensaje_info'] = "Se marcaron {$marcados} préstamos como vencidos";
            }
            
            cargarVista('prestamos/vencidos', [
                'prestamos' => $prestamos
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::vencidos: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar préstamos vencidos']);
        }
    }
    
    /**
     * Ver préstamos de un usuario específico
     */
    public function porUsuario($usuarioId) 
    {
        try {
            if (!$usuarioId) {
                redireccionar('/prestamos');
                return;
            }
            
            $usuario = $this->modeloUsuario->obtenerPorId((int) $usuarioId);
            
            if (!$usuario) {
                cargarVista('404');
                return;
            }
            
            $prestamos = $this->modeloPrestamo->obtenerCompletos(['usuario_id' => $usuarioId], 50);
            
            cargarVista('prestamos/por_usuario', [
                'prestamos' => $prestamos,
                'usuario' => $usuario
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::porUsuario: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al cargar préstamos del usuario']);
        }
    }
    
    /**
     * Generar reporte de préstamos
     */
    public function reporte() 
    {
        try {
            $fechaInicio = $_GET['fecha_inicio'] ?? date('Y-m-01'); // Primer día del mes
            $fechaFin = $_GET['fecha_fin'] ?? date('Y-m-d'); // Hoy
            
            // Obtener estadísticas del período
            $estadisticas = $this->modeloPrestamo->obtenerEstadisticas();
            
            // Obtener préstamos del período
            $prestamos = $this->modeloPrestamo->obtenerCompletos([], 100);
            
            cargarVista('prestamos/reporte', [
                'estadisticas' => $estadisticas,
                'prestamos' => $prestamos,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin
            ]);
            
        } catch (Exception $e) {
            error_log("Error en PrestamosControlador::reporte: " . $e->getMessage());
            cargarVista('error', ['mensaje' => 'Error al generar el reporte']);
        }
    }
}