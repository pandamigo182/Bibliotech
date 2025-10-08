<?php
/**
 * BIBLIOTECH - Modelo Prestamo
 * Representa la entidad préstamo en la biblioteca
 * 
 * @author Edwin Juárez
 * @version 1.0
 * @php 7.4.33
 */

require_once __DIR__ . '/ModeloBase.php';

class Prestamo extends ModeloBase 
{
    protected $tabla = 'prestamos';
    
    // Estados posibles del préstamo
    const ESTADO_ACTIVO = 'activo';
    const ESTADO_FINALIZADO = 'finalizado';
    const ESTADO_VENCIDO = 'vencido';
    const ESTADO_RENOVADO = 'renovado';
    
    // Configuración de préstamos
    const DIAS_PRESTAMO_DEFAULT = 14;
    const MAX_RENOVACIONES_DEFAULT = 2;
    const MULTA_POR_DIA = 1.00;
    
    // Campos permitidos para inserción/actualización
    private $camposPermitidos = [
        'libro_id', 'usuario_id', 'fecha_inicio', 'fecha_limite', 
        'fecha_devolucion', 'estado', 'observaciones', 'multa', 
        'renovaciones', 'max_renovaciones'
    ];
    
    // Campos requeridos
    private $camposRequeridos = ['libro_id', 'usuario_id', 'fecha_inicio', 'fecha_limite'];
    
    /**
     * Crear un nuevo préstamo
     * 
     * @param array $datos
     * @return int|false ID del préstamo creado o false si hay error
     */
    public function crearPrestamo(array $datos) 
    {
        // Sanitizar datos
        $datosSanitizados = $this->sanitizarDatos($datos, $this->camposPermitidos);
        
        // Validar campos requeridos
        $errores = $this->validarRequeridos($datosSanitizados, $this->camposRequeridos);
        if (!empty($errores)) {
            throw new InvalidArgumentException(implode(', ', $errores));
        }
        
        // Verificar que el libro existe y está disponible
        if (!$this->libroDisponible($datosSanitizados['libro_id'])) {
            throw new InvalidArgumentException('El libro no está disponible para préstamo');
        }
        
        // Verificar que el usuario puede realizar préstamos
        if (!$this->usuarioPuedePrestar($datosSanitizados['usuario_id'])) {
            throw new InvalidArgumentException('El usuario no puede realizar préstamos en este momento');
        }
        
        // Establecer valores por defecto
        $datosSanitizados['estado'] = $datosSanitizados['estado'] ?? self::ESTADO_ACTIVO;
        $datosSanitizados['renovaciones'] = $datosSanitizados['renovaciones'] ?? 0;
        $datosSanitizados['max_renovaciones'] = $datosSanitizados['max_renovaciones'] ?? self::MAX_RENOVACIONES_DEFAULT;
        $datosSanitizados['multa'] = $datosSanitizados['multa'] ?? 0.00;
        
        // Si no se proporciona fecha límite, calcularla
        if (empty($datosSanitizados['fecha_limite'])) {
            $fechaInicio = new DateTime($datosSanitizados['fecha_inicio']);
            $fechaLimite = $fechaInicio->add(new DateInterval('P' . self::DIAS_PRESTAMO_DEFAULT . 'D'));
            $datosSanitizados['fecha_limite'] = $fechaLimite->format('Y-m-d');
        }
        
        // Validar fechas
        if (!$this->validarFechasPrestamo($datosSanitizados['fecha_inicio'], $datosSanitizados['fecha_limite'])) {
            throw new InvalidArgumentException('Las fechas del préstamo no son válidas');
        }
        
        return $this->crear($datosSanitizados);
    }
    
    /**
     * Finalizar un préstamo (devolución)
     * 
     * @param int $id
     * @param string $fechaDevolucion
     * @param string $observaciones
     * @return bool
     */
    public function finalizarPrestamo(int $id, string $fechaDevolucion = null, string $observaciones = ''): bool 
    {
        $prestamo = $this->obtenerPorId($id);
        
        if (!$prestamo) {
            throw new InvalidArgumentException('El préstamo no existe');
        }
        
        if ($prestamo['estado'] === self::ESTADO_FINALIZADO) {
            throw new InvalidArgumentException('El préstamo ya está finalizado');
        }
        
        $fechaDevolucion = $fechaDevolucion ?? date('Y-m-d');
        
        // Calcular multa si hay retraso
        $multa = $this->calcularMulta($prestamo['fecha_limite'], $fechaDevolucion);
        
        $datosActualizacion = [
            'fecha_devolucion' => $fechaDevolucion,
            'estado' => self::ESTADO_FINALIZADO,
            'multa' => $multa,
            'observaciones' => $observaciones
        ];
        
        return $this->actualizar($id, $datosActualizacion);
    }
    
    /**
     * Renovar un préstamo
     * 
     * @param int $id
     * @param int $diasExtension
     * @return bool
     */
    public function renovarPrestamo(int $id, int $diasExtension = null): bool 
    {
        $prestamo = $this->obtenerPorId($id);
        
        if (!$prestamo) {
            throw new InvalidArgumentException('El préstamo no existe');
        }
        
        if ($prestamo['estado'] !== self::ESTADO_ACTIVO) {
            throw new InvalidArgumentException('Solo se pueden renovar préstamos activos');
        }
        
        if ($prestamo['renovaciones'] >= $prestamo['max_renovaciones']) {
            throw new InvalidArgumentException('Se ha alcanzado el máximo de renovaciones permitidas');
        }
        
        // Verificar que no haya reservas pendientes para este libro
        if ($this->libroTieneReservas($prestamo['libro_id'])) {
            throw new InvalidArgumentException('No se puede renovar porque hay reservas pendientes para este libro');
        }
        
        $diasExtension = $diasExtension ?? self::DIAS_PRESTAMO_DEFAULT;
        
        // Calcular nueva fecha límite
        $fechaLimiteActual = new DateTime($prestamo['fecha_limite']);
        $nuevaFechaLimite = $fechaLimiteActual->add(new DateInterval('P' . $diasExtension . 'D'));
        
        $datosActualizacion = [
            'fecha_limite' => $nuevaFechaLimite->format('Y-m-d'),
            'renovaciones' => $prestamo['renovaciones'] + 1,
            'estado' => self::ESTADO_RENOVADO
        ];
        
        return $this->actualizar($id, $datosActualizacion);
    }
    
    /**
     * Obtener préstamos activos
     * 
     * @param int $limite
     * @return array
     */
    public function obtenerActivos(int $limite = 50): array 
    {
        return $this->obtenerTodos(['estado' => self::ESTADO_ACTIVO], 'fecha_limite ASC', $limite);
    }
    
    /**
     * Obtener préstamos vencidos
     * 
     * @param int $limite
     * @return array
     */
    public function obtenerVencidos(int $limite = 50): array 
    {
        $sql = "SELECT * FROM {$this->tabla} 
                WHERE estado = :estado_activo 
                AND fecha_limite < CURDATE()
                ORDER BY fecha_limite ASC
                LIMIT {$limite}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['estado_activo' => self::ESTADO_ACTIVO]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Obtener préstamos por usuario
     * 
     * @param int $usuarioId
     * @param string $estado
     * @param int $limite
     * @return array
     */
    public function obtenerPorUsuario(int $usuarioId, string $estado = null, int $limite = 20): array 
    {
        $condiciones = ['usuario_id' => $usuarioId];
        
        if ($estado) {
            $condiciones['estado'] = $estado;
        }
        
        return $this->obtenerTodos($condiciones, 'created_at DESC', $limite);
    }
    
    /**
     * Obtener préstamos con información completa
     * 
     * @param array $filtros
     * @param int $limite
     * @param int $offset
     * @return array
     */
    public function obtenerCompletos(array $filtros = [], int $limite = 20, int $offset = 0): array 
    {
        $sql = "SELECT 
                    p.*,
                    l.titulo as libro_titulo,
                    l.isbn as libro_isbn,
                    l.portada_url as libro_portada,
                    u.nombre as usuario_nombre,
                    u.apellidos as usuario_apellidos,
                    u.email as usuario_email,
                    a.nombre as autor_nombre,
                    DATEDIFF(p.fecha_limite, CURDATE()) as dias_restantes,
                    CASE 
                        WHEN p.estado = 'finalizado' THEN 'FINALIZADO'
                        WHEN CURDATE() > p.fecha_limite THEN 'VENCIDO'
                        WHEN DATEDIFF(p.fecha_limite, CURDATE()) <= 3 THEN 'POR_VENCER'
                        ELSE 'NORMAL'
                    END as alerta
                FROM {$this->tabla} p
                JOIN libros l ON p.libro_id = l.id
                JOIN usuarios u ON p.usuario_id = u.id
                LEFT JOIN autores a ON l.autor_id = a.id";
        
        $parametros = [];
        $condiciones = [];
        
        // Aplicar filtros
        if (!empty($filtros['estado'])) {
            $condiciones[] = "p.estado = :estado";
            $parametros['estado'] = $filtros['estado'];
        }
        
        if (!empty($filtros['usuario_id'])) {
            $condiciones[] = "p.usuario_id = :usuario_id";
            $parametros['usuario_id'] = $filtros['usuario_id'];
        }
        
        if (!empty($filtros['libro_id'])) {
            $condiciones[] = "p.libro_id = :libro_id";
            $parametros['libro_id'] = $filtros['libro_id'];
        }
        
        if (!empty($filtros['vencidos'])) {
            $condiciones[] = "p.fecha_limite < CURDATE() AND p.estado = 'activo'";
        }
        
        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(' AND ', $condiciones);
        }
        
        $sql .= " ORDER BY p.fecha_limite ASC LIMIT {$limite} OFFSET {$offset}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($parametros);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Marcar préstamos vencidos
     * 
     * @return int Número de préstamos marcados como vencidos
     */
    public function marcarVencidos(): int 
    {
        $sql = "UPDATE {$this->tabla} 
                SET estado = :estado_vencido 
                WHERE estado = :estado_activo 
                AND fecha_limite < CURDATE()";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'estado_vencido' => self::ESTADO_VENCIDO,
            'estado_activo' => self::ESTADO_ACTIVO
        ]);
        
        return $stmt->rowCount();
    }
    
    /**
     * Obtener estadísticas de préstamos
     * 
     * @return array
     */
    public function obtenerEstadisticas(): array 
    {
        $sql = "SELECT 
                    COUNT(*) as total_prestamos,
                    SUM(CASE WHEN estado = 'activo' THEN 1 ELSE 0 END) as prestamos_activos,
                    SUM(CASE WHEN estado = 'finalizado' THEN 1 ELSE 0 END) as prestamos_finalizados,
                    SUM(CASE WHEN estado = 'vencido' THEN 1 ELSE 0 END) as prestamos_vencidos,
                    SUM(CASE WHEN estado = 'renovado' THEN 1 ELSE 0 END) as prestamos_renovados,
                    AVG(DATEDIFF(fecha_devolucion, fecha_inicio)) as promedio_dias_prestamo,
                    SUM(multa) as total_multas
                FROM {$this->tabla}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Verificar si un libro está disponible para préstamo
     * 
     * @param int $libroId
     * @return bool
     */
    private function libroDisponible(int $libroId): bool 
    {
        $sql = "SELECT estado FROM libros WHERE id = :libro_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['libro_id' => $libroId]);
        
        $estado = $stmt->fetchColumn();
        return $estado === 'disponible';
    }
    
    /**
     * Verificar si un usuario puede realizar préstamos
     * 
     * @param int $usuarioId
     * @return bool
     */
    private function usuarioPuedePrestar(int $usuarioId): bool 
    {
        // Verificar estado del usuario
        $sql = "SELECT estado FROM usuarios WHERE id = :usuario_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['usuario_id' => $usuarioId]);
        
        $estadoUsuario = $stmt->fetchColumn();
        if ($estadoUsuario !== 'activo') {
            return false;
        }
        
        // Verificar si tiene préstamos vencidos
        $sql = "SELECT COUNT(*) FROM {$this->tabla} 
                WHERE usuario_id = :usuario_id 
                AND estado = :estado_vencido";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'usuario_id' => $usuarioId,
            'estado_vencido' => self::ESTADO_VENCIDO
        ]);
        
        return (int) $stmt->fetchColumn() === 0;
    }
    
    /**
     * Verificar si un libro tiene reservas pendientes
     * 
     * @param int $libroId
     * @return bool
     */
    private function libroTieneReservas(int $libroId): bool 
    {
        $sql = "SELECT COUNT(*) FROM reservas 
                WHERE libro_id = :libro_id 
                AND estado = 'activa'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['libro_id' => $libroId]);
        
        return (int) $stmt->fetchColumn() > 0;
    }
    
    /**
     * Calcular multa por retraso
     * 
     * @param string $fechaLimite
     * @param string $fechaDevolucion
     * @return float
     */
    private function calcularMulta(string $fechaLimite, string $fechaDevolucion): float 
    {
        $fechaLimiteObj = new DateTime($fechaLimite);
        $fechaDevolucionObj = new DateTime($fechaDevolucion);
        
        if ($fechaDevolucionObj <= $fechaLimiteObj) {
            return 0.00;
        }
        
        $diasRetraso = $fechaLimiteObj->diff($fechaDevolucionObj)->days;
        return $diasRetraso * self::MULTA_POR_DIA;
    }
    
    /**
     * Validar fechas del préstamo
     * 
     * @param string $fechaInicio
     * @param string $fechaLimite
     * @return bool
     */
    private function validarFechasPrestamo(string $fechaInicio, string $fechaLimite): bool 
    {
        $fechaInicioObj = DateTime::createFromFormat('Y-m-d', $fechaInicio);
        $fechaLimiteObj = DateTime::createFromFormat('Y-m-d', $fechaLimite);
        
        if (!$fechaInicioObj || !$fechaLimiteObj) {
            return false;
        }
        
        return $fechaLimiteObj > $fechaInicioObj;
    }
}